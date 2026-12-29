<?php

namespace App\Services\AI;

use App\Models\Book;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;

class LibraryDataService
{
    /**
     * Build a permission-filtered context from the database.
     * Borrowing statistics are always calculated by SQL, never by Qwen.
     */
    public function buildFor(User $user, ?string $question = null): array
    {
        if (! $user->is_active || ! $user->isStaff()) {
            throw new AuthorizationException(
                'You are not allowed to access library AI.'
            );
        }

        $user->loadMissing('employeePermissions');

        $canManageBooks = $user->hasPermission('books');
        $canManageCategories = $user->hasPermission('categories');
        $canManageOrders = $user->hasPermission('orders');

        $context = [
            'generated_at' => now()->toIso8601String(),
            'language' => app()->getLocale(),
            'available_sections' => [],
        ];

        if ($canManageBooks) {
            $context['books'] = $this->getBooksSummary();
            $context['books']['requested_book_lookup'] =
                $this->findBookMentionedInQuestion($question);
            $context['available_sections'][] = 'books';
        }

        if ($canManageCategories) {
            $context['categories'] = $this->getCategoriesSummary(
                $canManageBooks
            );
            $context['available_sections'][] = 'categories';
        }

        if ($canManageOrders) {
            $context['orders'] = $this->getOrdersSummary(
                $canManageCategories,
                $question,
                $canManageBooks
            );
            $context['available_sections'][] = 'orders';
        }

        if ($user->isAdmin()) {
            $context['users'] = $this->getUsersSummary();
            $context['available_sections'][] = 'users';
        }

        return $context;
    }

    /** Get exact catalog and stock statistics. */
    private function getBooksSummary(): array
    {
        $threshold = max(0, (int) config('ollama.low_stock_threshold', 3));

        $lowStockQuery = Book::query()
            ->where('quantity', '>', 0)
            ->where('quantity', '<=', $threshold);

        $lowStockBooks = (clone $lowStockQuery)
            ->with('category:id,name_ar,name_en')
            ->orderBy('quantity')
            ->limit(10)
            ->get(['id', 'category_id', 'title', 'author', 'quantity']);

        $inventoryValue = Book::query()
            ->selectRaw('COALESCE(SUM(price * quantity), 0) as inventory_value')
            ->value('inventory_value');

        return [
            'total_titles' => (int) Book::query()->count(),
            'quantity_recorded_total' => (int) Book::sum('quantity'),
            'available_titles_count' => (int) Book::query()
                ->where('quantity', '>', 0)
                ->count(),
            'out_of_stock_titles' => (int) Book::query()
                ->where('quantity', 0)
                ->count(),
            'low_stock_titles' => (int) (clone $lowStockQuery)->count(),
            'low_stock_threshold' => $threshold,
            'average_book_price' => round((float) Book::avg('price'), 2),
            'recorded_inventory_value' => round((float) $inventoryValue, 2),
            'low_stock_books' => $lowStockBooks
                ->map(fn (Book $book) => [
                    'id' => (int) $book->id,
                    'title' => $book->title,
                    'author' => $book->author,
                    'quantity' => (int) $book->quantity,
                    'category' => $this->localizedCategoryName($book->category),
                ])
                ->values()
                ->all(),
        ];
    }

    /** Get category statistics. */
    private function getCategoriesSummary(bool $includeBookCounts): array
    {
        $query = Category::query()->select([
            'id',
            'name_ar',
            'name_en',
            'description',
        ]);

        if ($includeBookCounts) {
            $query->withCount('books');
        }

        $categories = $query
            ->orderBy('name_ar')
            ->limit(30)
            ->get();

        return [
            'total_categories' => (int) Category::query()->count(),
            'categories' => $categories
                ->map(function (Category $category) use ($includeBookCounts) {
                    $row = [
                        'name_ar' => $category->name_ar,
                        'name_en' => $category->name_en,
                        'description' => $category->description,
                    ];

                    if ($includeBookCounts) {
                        $row['books_count'] = (int) $category->books_count;
                    }

                    return $row;
                })
                ->values()
                ->all(),
        ];
    }

    /**
     * Return authoritative order counts and only the detailed records relevant
     * to the current question. Status counts count distinct orders, while item
     * counts count order_items rows. These two measures are never mixed.
     */
    private function getOrdersSummary(
        bool $includeCategoryAnalysis,
        ?string $question,
        bool $includeAllBooks
    ): array {
        $statusCounts = Order::query()
            ->select('status')
            ->selectRaw('COUNT(*) as aggregate')
            ->groupBy('status')
            ->pluck('aggregate', 'status');

        $pending = (int) $statusCounts->get(Order::STATUS_PENDING, 0);
        $sent = (int) $statusCounts->get(Order::STATUS_SENT, 0);
        $received = (int) $statusCounts->get(Order::STATUS_RECEIVED, 0);
        $totalOrders = (int) Order::query()->count();
        $sentOrReceived = $sent + $received;

        $orders = [
            // The total counts order records, not book rows/order items.
            'total_orders_count' => $totalOrders,
            'orders_today' => (int) Order::query()
                ->whereDate('created_at', today())
                ->count(),

            'orders_by_status' => [
                Order::STATUS_PENDING => $pending,
                Order::STATUS_SENT => $sent,
                Order::STATUS_RECEIVED => $received,
            ],

            // Explicit fields consumed by deterministic response formatters.
            'pending_orders_count' => $pending,
            'sent_orders_count' => $sent,
            'received_orders_count' => $received,
            'sent_or_received_orders_count' => $sentOrReceived,

            'return_confirmation_status_exists' => false,

            'payments' => [
                'paid_orders' => (int) Order::query()
                    ->where('payment_status', Order::PAYMENT_PAID)
                    ->count(),
                'unpaid_orders' => (int) Order::query()
                    ->where('payment_status', Order::PAYMENT_UNPAID)
                    ->count(),
                'paid_value' => (float) Order::query()
                    ->where('payment_status', Order::PAYMENT_PAID)
                    ->sum('total_price'),
                'unpaid_value' => (float) Order::query()
                    ->where('payment_status', Order::PAYMENT_UNPAID)
                    ->sum('total_price'),
            ],

            'order_items_by_status' => [
                'pending' => $this->countOrderItemsForStatus(Order::STATUS_PENDING),
                'sent' => $this->countOrderItemsForStatus(Order::STATUS_SENT),
                'received' => $this->countOrderItemsForStatus(Order::STATUS_RECEIVED),
            ],

            'items_in_sent_or_received_orders' => $this->countOrderItemsForStatuses([
                Order::STATUS_SENT,
                Order::STATUS_RECEIVED,
            ]),

            'items_past_return_date_in_sent_or_received_orders' => OrderItem::query()
                ->whereDate('return_date', '<', today())
                ->whereHas('order', fn ($query) => $query->whereIn('status', [
                    Order::STATUS_SENT,
                    Order::STATUS_RECEIVED,
                ]))
                ->count(),

            'items_due_today_in_sent_or_received_orders' => OrderItem::query()
                ->whereDate('return_date', today())
                ->whereHas('order', fn ($query) => $query->whereIn('status', [
                    Order::STATUS_SENT,
                    Order::STATUS_RECEIVED,
                ]))
                ->count(),

            'most_requested_books' => DB::table('order_items')
                ->select('book_id', 'book_title')
                ->selectRaw('COUNT(DISTINCT order_id) as request_orders_count')
                ->selectRaw('COUNT(*) as request_items_count')
                ->groupBy('book_id', 'book_title')
                ->orderByDesc('request_orders_count')
                ->limit(10)
                ->get()
                ->map(fn ($row) => [
                    'book_id' => $row->book_id === null ? null : (int) $row->book_id,
                    'title' => $row->book_title,
                    'request_orders_count' => (int) $row->request_orders_count,
                    'request_items_count' => (int) $row->request_items_count,
                ])
                ->all(),

            'most_sent_or_received_books' => DB::table('order_items')
                ->join('orders', 'orders.id', '=', 'order_items.order_id')
                ->whereIn('orders.status', [Order::STATUS_SENT, Order::STATUS_RECEIVED])
                ->select('order_items.book_id', 'order_items.book_title')
                ->selectRaw('COUNT(DISTINCT orders.id) as borrowing_orders_count')
                ->selectRaw('COUNT(order_items.id) as borrowing_items_count')
                ->groupBy('order_items.book_id', 'order_items.book_title')
                ->orderByDesc('borrowing_orders_count')
                ->limit(10)
                ->get()
                ->map(fn ($row) => [
                    'book_id' => $row->book_id === null ? null : (int) $row->book_id,
                    'title' => $row->book_title,
                    'borrowing_orders_count' => (int) $row->borrowing_orders_count,
                    'borrowing_items_count' => (int) $row->borrowing_items_count,
                ])
                ->all(),
        ];

        // A large per-book table is fetched only when the current question asks
        // for it; it is not needlessly added to every Qwen prompt.
        if ($this->isOrdersByBookQuestion($question)) {
            $orders['order_counts_by_book'] = $this->getOrderCountsByBook(
                $includeAllBooks
            );
        }

        // When discussing orders, match any title actually present in the
        // question. An unmatched generic question is ignored by the formatter.
        if ($question && $this->isSpecificBookOrderQuestion($question)) {
            $orders['book_order_search'] = $this->findBookOrdersMentionedInQuestion(
                $question,
                $includeAllBooks
            );
        }

        // When one or more status names are mentioned in a non-count question,
        // include a small, clearly-labelled sample of the matching order rows.
        $mentionedStatuses = $this->getMentionedOrderStatuses($question);
        if ($mentionedStatuses !== []) {
            $orders['orders_by_requested_status'] = $this->getOrdersForStatuses(
                $mentionedStatuses,
                $statusCounts
            );
        }

        // An explicit order number is resolved against the orders table.
        $orderLookup = $this->findOrderMentionedInQuestion($question);
        if ($orderLookup !== null) {
            $orders['order_lookup'] = $orderLookup;
        }

        if ($includeCategoryAnalysis) {
            $orders['most_requested_categories'] = DB::table('order_items')
                ->join('books', 'books.id', '=', 'order_items.book_id')
                ->join('categories', 'categories.id', '=', 'books.category_id')
                ->select('categories.id', 'categories.name_ar', 'categories.name_en')
                ->selectRaw('COUNT(DISTINCT order_items.order_id) as request_orders_count')
                ->selectRaw('COUNT(order_items.id) as request_items_count')
                ->groupBy('categories.id', 'categories.name_ar', 'categories.name_en')
                ->orderByDesc('request_orders_count')
                ->limit(5)
                ->get()
                ->map(fn ($row) => [
                    'name_ar' => $row->name_ar,
                    'name_en' => $row->name_en,
                    'request_orders_count' => (int) $row->request_orders_count,
                    'request_items_count' => (int) $row->request_items_count,
                ])
                ->all();
        }

        return $orders;
    }

    private function getMentionedOrderStatuses(?string $question): array
    {
        if (! is_string($question) || trim($question) === '') {
            return [];
        }

        $normalized = $this->normalizeSearchText($question);
        $statuses = [];

        if ($this->containsAny($normalized, [
            'pending', 'قيد التحضير', 'قيد التجهيز', 'قيد المعالجة',
            'معلق', 'معلقة', 'بانتظار', 'الانتظار', 'منتظر', 'جديد', 'جديدة',
        ])) {
            $statuses[] = Order::STATUS_PENDING;
        }

        if ($this->containsAny($normalized, [
            'sent', 'dispatched', 'shipped', 'تم الارسال', 'الارسال', 'ارسال', 'مرسل', 'مرسلة', 'شحن', 'مشحون', 'تم الشحن', 'المشحونة',
        ])) {
            $statuses[] = Order::STATUS_SENT;
        }

        if ($this->containsAny($normalized, [
            'received', 'تم الاستلام', 'الاستلام', 'استلم', 'مستلم', 'مستلمة',
        ])) {
            $statuses[] = Order::STATUS_RECEIVED;
        }

        return array_values(array_unique($statuses));
    }

    /**
     * Fetch a bounded sample of actual orders for each requested status.
     * The total_count is always the full SQL count, not the sample size.
     */
    private function getOrdersForStatuses(array $statuses, $statusCounts): array
    {
        $result = [];

        foreach ($statuses as $status) {
            $rows = Order::query()
                ->with(['items:id,order_id,book_title,return_date'])
                ->where('status', $status)
                ->latest('created_at')
                ->latest('id')
                ->limit(15)
                ->get();

            $result[$status] = [
                'total_count' => (int) $statusCounts->get($status, 0),
                'sample_limit' => 15,
                'has_more' => (int) $statusCounts->get($status, 0) > $rows->count(),
                'orders' => $rows->map(fn (Order $order) => [
                    'order_id' => (int) $order->id,
                    'status' => $order->status,
                    'payment_status' => $order->payment_status,
                    'total_price' => (float) $order->total_price,
                    'created_at' => $order->created_at?->toDateTimeString(),
                    'items' => $order->items->map(fn (OrderItem $item) => [
                        'book_title' => $item->book_title,
                        'return_date' => $item->return_date?->toDateString(),
                    ])->values()->all(),
                ])->values()->all(),
            ];
        }

        return $result;
    }

    /** Resolve only an explicitly labelled order number, never an arbitrary number in prose. */
    private function findOrderMentionedInQuestion(?string $question): ?array
    {
        if (! is_string($question) || trim($question) === '') {
            return null;
        }

        $orderId = null;
        if (preg_match('/(?:الطلب|طلب)\s*(?:رقم|#|no\.?)\s*#?\s*(\d{1,10})/iu', $question, $matches) === 1) {
            $orderId = (int) $matches[1];
        } elseif (preg_match('/رقم\s*(?:الطلب|طلب)\s*#?\s*(\d{1,10})/iu', $question, $matches) === 1) {
            $orderId = (int) $matches[1];
        } elseif (preg_match('/\border\s*(?:number|no\.?|#)\s*#?\s*(\d{1,10})/iu', $question, $matches) === 1) {
            $orderId = (int) $matches[1];
        }

        if (! $orderId || $orderId < 1) {
            return null;
        }

        $order = Order::query()
            ->with(['items:id,order_id,book_title,return_date,price'])
            ->find($orderId);

        if (! $order) {
            return [
                'searched' => true,
                'found' => false,
                'order_id' => $orderId,
            ];
        }

        return [
            'searched' => true,
            'found' => true,
            'order_id' => (int) $order->id,
            'status' => $order->status,
            'payment_status' => $order->payment_status,
            'total_price' => (float) $order->total_price,
            'created_at' => $order->created_at?->toDateTimeString(),
            'items' => $order->items->map(fn (OrderItem $item) => [
                'book_title' => $item->book_title,
                'return_date' => $item->return_date?->toDateString(),
                'price' => (float) $item->price,
            ])->values()->all(),
        ];
    }

    private function countOrderItemsForStatus(string $status): int
    {
        return OrderItem::query()
            ->whereHas('order', fn ($query) => $query->where('status', $status))
            ->count();
    }

    private function countOrderItemsForStatuses(array $statuses): int
    {
        return OrderItem::query()
            ->whereHas('order', fn ($query) => $query->whereIn('status', $statuses))
            ->count();
    }

    /**
     * Per-book counts are distinct order counts, not counts of order_items.
     * pending is shown separately; sent + received are the two recorded
     * post-preparation states. These do NOT prove that books remain unreturned.
     */
    private function getOrderCountsByBook(bool $includeAllBooks): array
    {
        if ($includeAllBooks) {
            $rows = Book::query()
                ->leftJoin('order_items', 'order_items.book_id', '=', 'books.id')
                ->leftJoin('orders', 'orders.id', '=', 'order_items.order_id')
                ->select('books.id as book_id', 'books.title')
                ->selectRaw(
                    'COUNT(DISTINCT CASE WHEN orders.status = ? THEN orders.id END) as pending_orders_count',
                    [Order::STATUS_PENDING]
                )
                ->selectRaw(
                    'COUNT(DISTINCT CASE WHEN orders.status = ? THEN orders.id END) as sent_orders_count',
                    [Order::STATUS_SENT]
                )
                ->selectRaw(
                    'COUNT(DISTINCT CASE WHEN orders.status = ? THEN orders.id END) as received_orders_count',
                    [Order::STATUS_RECEIVED]
                )
                ->selectRaw(
                    'COUNT(DISTINCT CASE WHEN orders.status IN (?, ?) THEN orders.id END) as sent_or_received_orders_count',
                    [Order::STATUS_SENT, Order::STATUS_RECEIVED]
                )
                ->selectRaw(
                    'COUNT(DISTINCT orders.id) as total_orders_count'
                )
                ->groupBy('books.id', 'books.title')
                ->orderByDesc('total_orders_count')
                ->orderBy('books.title')
                ->get();
            // Preserve historical order-item title snapshots whose book record
            // was deleted later (book_id becomes NULL via nullOnDelete).
            $orphanRows = DB::table('order_items')
                ->join('orders', 'orders.id', '=', 'order_items.order_id')
                ->whereNull('order_items.book_id')
                ->selectRaw('NULL as book_id')
                ->addSelect('order_items.book_title as title')
                ->selectRaw(
                    'COUNT(DISTINCT CASE WHEN orders.status = ? THEN orders.id END) as pending_orders_count',
                    [Order::STATUS_PENDING]
                )
                ->selectRaw(
                    'COUNT(DISTINCT CASE WHEN orders.status = ? THEN orders.id END) as sent_orders_count',
                    [Order::STATUS_SENT]
                )
                ->selectRaw(
                    'COUNT(DISTINCT CASE WHEN orders.status = ? THEN orders.id END) as received_orders_count',
                    [Order::STATUS_RECEIVED]
                )
                ->selectRaw(
                    'COUNT(DISTINCT CASE WHEN orders.status IN (?, ?) THEN orders.id END) as sent_or_received_orders_count',
                    [Order::STATUS_SENT, Order::STATUS_RECEIVED]
                )
                ->selectRaw('COUNT(DISTINCT orders.id) as total_orders_count')
                ->groupBy('order_items.book_title')
                ->get();

            $rows = $rows->concat($orphanRows);
        } else {
            // Employees with order permission but without book permission can
            // still see titles already present on orders, as in the Orders UI.
            $rows = DB::table('order_items')
                ->join('orders', 'orders.id', '=', 'order_items.order_id')
                ->select('order_items.book_id', 'order_items.book_title as title')
                ->selectRaw(
                    'COUNT(DISTINCT CASE WHEN orders.status = ? THEN orders.id END) as pending_orders_count',
                    [Order::STATUS_PENDING]
                )
                ->selectRaw(
                    'COUNT(DISTINCT CASE WHEN orders.status = ? THEN orders.id END) as sent_orders_count',
                    [Order::STATUS_SENT]
                )
                ->selectRaw(
                    'COUNT(DISTINCT CASE WHEN orders.status = ? THEN orders.id END) as received_orders_count',
                    [Order::STATUS_RECEIVED]
                )
                ->selectRaw(
                    'COUNT(DISTINCT CASE WHEN orders.status IN (?, ?) THEN orders.id END) as sent_or_received_orders_count',
                    [Order::STATUS_SENT, Order::STATUS_RECEIVED]
                )
                ->selectRaw('COUNT(DISTINCT orders.id) as total_orders_count')
                ->groupBy('order_items.book_id', 'order_items.book_title')
                ->orderByDesc('total_orders_count')
                ->orderBy('order_items.book_title')
                ->get();
        }

        return $rows->map(function ($row) {
            $pending = (int) $row->pending_orders_count;
            $sent = (int) $row->sent_orders_count;
            $received = (int) $row->received_orders_count;

            return [
                'book_id' => $row->book_id === null ? null : (int) $row->book_id,
                'title' => $row->title,
                'pending_orders_count' => $pending,
                'sent_orders_count' => $sent,
                'received_orders_count' => $received,
                'sent_or_received_orders_count' => $sent + $received,
                'total_orders_count' => (int) $row->total_orders_count,
                ];
        })->values()->all();
    }

    /** Search book order history using the exact catalog ID whenever possible. */
    private function findBookOrdersMentionedInQuestion(
        string $question,
        bool $includeCatalogBooks
    ): array {
        $normalizedQuestion = $this->normalizeSearchText($question);

        if ($includeCatalogBooks) {
            $candidates = Book::query()
                ->select(['id', 'title'])
                ->whereNotNull('title')
                ->get()
                ->map(fn (Book $book) => [
                    'book_id' => (int) $book->id,
                    'title' => (string) $book->title,
                ]);
        } else {
            // An employee who only has Orders permission may search titles
            // already visible in order_items, but must not query the full catalog.
            $candidates = OrderItem::query()
                ->whereNotNull('book_title')
                ->where('book_title', '<>', '')
                ->distinct()
                ->pluck('book_title')
                ->map(fn (string $title) => [
                    'book_id' => null,
                    'title' => $title,
                ]);
        }

        $matches = $candidates
            ->filter(function (array $candidate) use ($normalizedQuestion) {
                $title = $this->normalizeSearchText($candidate['title']);
                return $title !== '' && $this->containsWholePhrase(
                    $normalizedQuestion,
                    $title
                );
            })
            ->sortByDesc(fn (array $candidate) => mb_strlen($candidate['title'], 'UTF-8'))
            ->values();

        if ($matches->count() > 1) {
            $longestLength = mb_strlen((string) $matches->first()['title'], 'UTF-8');
            $sameLength = $matches->filter(
                fn (array $candidate) => mb_strlen($candidate['title'], 'UTF-8') === $longestLength
            );

            if ($sameLength->count() > 1) {
                return [
                    'matched' => false,
                    'ambiguous' => true,
                    'candidate_titles' => $sameLength->pluck('title')->values()->all(),
                    'message' => 'More than one registered book title matches the question. Ask the user to choose the exact title.',
                ];
            }
        }

        $matchedCandidate = $matches->first();
        $matchedTitle = $matchedCandidate['title'] ?? null;
        $matchedBookId = $matchedCandidate['book_id'] ?? null;

        // If full catalog access is allowed but the title is no longer present,
        // an unlinked historical order item may preserve its old title snapshot.
        if (! $matchedCandidate && $includeCatalogBooks) {
            $historicalTitles = OrderItem::query()
                ->whereNull('book_id')
                ->whereNotNull('book_title')
                ->where('book_title', '<>', '')
                ->distinct()
                ->pluck('book_title');

            $historicalMatches = $historicalTitles
                ->filter(function (string $title) use ($normalizedQuestion) {
                    $normalizedTitle = $this->normalizeSearchText($title);
                    return $normalizedTitle !== '' && $this->containsWholePhrase(
                        $normalizedQuestion,
                        $normalizedTitle
                    );
                })
                ->sortByDesc(fn (string $title) => mb_strlen($title, 'UTF-8'))
                ->values();

            if ($historicalMatches->isEmpty()) {
                return [
                    'matched' => false,
                    'ambiguous' => false,
                    'message' => 'No exact book title could be identified. Do not report zero orders; ask for the registered book title.',
                ];
            }

            $matchedTitle = $historicalMatches->first();
        }

        $baseQuery = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id');

        if ($matchedBookId !== null) {
            // An exact catalog match is queried by its foreign key only.
            // Do not merge unlinked historical rows by title: an old deleted
            // book could share its title with a different current book.
            $baseQuery->where('order_items.book_id', $matchedBookId);
        } elseif (! $includeCatalogBooks) {
            $baseQuery->where('order_items.book_title', $matchedTitle);
        } else {
            $baseQuery->whereNull('order_items.book_id')
                ->where('order_items.book_title', $matchedTitle);
        }

        $ordersCount = (int) (clone $baseQuery)
            ->distinct()
            ->count('orders.id');

        $itemsCount = (int) (clone $baseQuery)->count('order_items.id');

        $statusCounts = (clone $baseQuery)
            ->select('orders.status')
            ->selectRaw('COUNT(DISTINCT orders.id) as aggregate')
            ->groupBy('orders.status')
            ->pluck('aggregate', 'status');

        $matchingOrders = (clone $baseQuery)
            ->select([
                'orders.id as order_id',
                'orders.status',
                'orders.payment_status',
                'orders.total_price',
                'orders.created_at',
                'order_items.book_title',
                'order_items.return_date',
            ])
            ->orderByDesc('orders.created_at')
            ->orderByDesc('orders.id')
            ->limit(20)
            ->get()
            ->map(fn ($row) => [
                'order_id' => (int) $row->order_id,
                'book_title' => $row->book_title,
                'status' => $row->status,
                'payment_status' => $row->payment_status,
                'total_price' => (float) $row->total_price,
                'return_date' => $row->return_date,
                'created_at' => $row->created_at,
            ])
            ->values()
            ->all();

        return [
            'matched' => true,
            'ambiguous' => false,
            'book_id' => $matchedBookId === null ? null : (int) $matchedBookId,
            'book_title' => $matchedTitle,
            'matching_orders_count' => $ordersCount,
            'matching_items_count' => $itemsCount,
            'orders_by_status' => [
                Order::STATUS_PENDING => (int) $statusCounts->get(Order::STATUS_PENDING, 0),
                Order::STATUS_SENT => (int) $statusCounts->get(Order::STATUS_SENT, 0),
                Order::STATUS_RECEIVED => (int) $statusCounts->get(Order::STATUS_RECEIVED, 0),
            ],
            'orders' => $matchingOrders,
            'sample_limit' => 20,
            'has_more' => $ordersCount > 20,
        ];
    }

    private function isOrdersByBookQuestion(?string $question): bool
    {
        if (! $question || ! $this->looksLikeOrderQuestion($question)) {
            return false;
        }

        return $this->containsAny($this->normalizeSearchText($question), [
            'لكل كتاب',
            'كل كتاب',
            'لكل الكتب',
            'حسب الكتاب',
            'حسب كل كتاب',
            'كل الكتب',
            'each book',
            'every book',
            'by book',
        ]);
    }

    private function isSpecificBookOrderQuestion(?string $question): bool
    {
        if (! $question || ! $this->looksLikeOrderQuestion($question)) {
            return false;
        }

        return $this->containsAny($this->normalizeSearchText($question), [
            'كتاب',
            'الكتاب',
            'للكتاب',
            'book',
            'title',
        ]);
    }

    private function looksLikeOrderQuestion(string $question): bool
    {
        return $this->containsAny($this->normalizeSearchText($question), [
            'استعارة',
            'استعارات',
            'استعار',
            'المستعارة',
            'مستعارة',
            'اعارة',
            'اعارات',
            'الاعارات',
            'طلب',
            'طلبات',
            'اقتراض',
            'borrow',
            'borrowing',
            'loan',
            'loans',
            'order',
            'orders',
        ]);
    }

    private function findBookMentionedInQuestion(?string $question): array
    {
        if (blank($question)) {
            return ['searched' => false];
        }

        $normalizedQuestion = $this->normalizeSearchText($question);

        $matches = Book::query()
            ->select(['id', 'title', 'author', 'quantity', 'price'])
            ->whereNotNull('title')
            ->get()
            ->filter(function (Book $book) use ($normalizedQuestion) {
                $title = $this->normalizeSearchText((string) $book->title);
                return $title !== '' && $this->containsWholePhrase(
                    $normalizedQuestion,
                    $title
                );
            })
            ->sortByDesc(fn (Book $book) => mb_strlen((string) $book->title, 'UTF-8'))
            ->values();

        if ($matches->isEmpty()) {
            return [
                'searched' => true,
                'found' => false,
                'message' => 'No exact catalog title match was identified. This is not proof that the book does not exist.',
            ];
        }

        $longestLength = mb_strlen((string) $matches->first()->title, 'UTF-8');
        $bestMatches = $matches->filter(
            fn (Book $book) => mb_strlen((string) $book->title, 'UTF-8') === $longestLength
        );

        if ($bestMatches->count() > 1) {
            return [
                'searched' => true,
                'found' => false,
                'ambiguous' => true,
                'candidate_titles' => $bestMatches->pluck('title')->values()->all(),
                'message' => 'Multiple catalog titles match. Ask the user to identify the exact title.',
            ];
        }

        $book = $bestMatches->first();

        return [
            'searched' => true,
            'found' => true,
            'book' => [
                'id' => (int) $book->id,
                'title' => $book->title,
                'author' => $book->author,
                'quantity' => (int) $book->quantity,
                'price' => (float) $book->price,
                'available' => (int) $book->quantity > 0,
            ],
        ];
    }

    private function getUsersSummary(): array
    {
        return [
            'total_customers' => (int) User::query()
                ->where('role', User::ROLE_CUSTOMER)
                ->count(),
            'total_employees' => (int) User::query()
                ->where('role', User::ROLE_EMPLOYEE)
                ->count(),
            'active_employees' => (int) User::query()
                ->where('role', User::ROLE_EMPLOYEE)
                ->where('is_active', true)
                ->count(),
            'inactive_employees' => (int) User::query()
                ->where('role', User::ROLE_EMPLOYEE)
                ->where('is_active', false)
                ->count(),
        ];
    }

    private function localizedCategoryName(?Category $category): ?string
    {
        if (! $category) {
            return null;
        }

        return app()->getLocale() === 'ar'
            ? $category->name_ar
            : $category->name_en;
    }

    private function normalizeSearchText(string $value): string
    {
        $value = mb_strtolower(trim($value), 'UTF-8');
        $value = str_replace(
            ['أ', 'إ', 'آ', 'ٱ', 'ى', 'ـ'],
            ['ا', 'ا', 'ا', 'ا', 'ي', ''],
            $value
        );
        $value = preg_replace('/[\x{064B}-\x{065F}\x{0670}]/u', '', $value) ?? $value;
        $value = preg_replace('/[^\p{L}\p{N}]+/u', ' ', $value) ?? $value;
        $value = preg_replace('/\s+/u', ' ', $value) ?? $value;

        return trim($value);
    }

    private function containsWholePhrase(string $normalizedText, string $normalizedPhrase): bool
    {
        if ($normalizedText === '' || $normalizedPhrase === '') {
            return false;
        }

        return str_contains(
            ' ' . $normalizedText . ' ',
            ' ' . $normalizedPhrase . ' '
        );
    }

    private function containsAny(string $text, array $phrases): bool
    {
        foreach ($phrases as $phrase) {
            if (str_contains($text, $phrase)) {
                return true;
            }
        }

        return false;
    }
}
