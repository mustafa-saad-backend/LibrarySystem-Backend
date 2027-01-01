<?php

namespace App\Services;

use App\Exceptions\BookNotAvailableException;
use App\Models\Book;
use App\Models\Order;
use App\Models\User;
use App\Notifications\NewOrderNotification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;

class OrderService
{
    public function calculateTotal(iterable $books): float
    {
        $total = 0;

        foreach ($books as $book) {
            $total += (float) $book->price;
        }

        return $total;
    }

    public function createOrder(User $customer, array $data): Order
    {
               $order = DB::transaction(function () use ($customer, $data) {
            $bookId = collect($data['books'])->pluck('book_id');
            $books = Book::whereIn('id', $bookId)->get()->keyBy('id');

            // تحديد ما إذا كان الدفع بالبطاقة (إما عبر payment_method أو محتوى payment_info)
            $isCard = ($data['payment_method'] ?? null) === 'card'
            || str_contains(mb_strtolower($data['payment_info'] ?? ''), 'بطاقة')
            || str_contains(mb_strtolower($data['payment_info'] ?? ''), 'card');

            $order = $customer->orders()->create([
                'status' => Order::STATUS_PENDING,
                'payment_status' => $isCard ? Order::PAYMENT_PAID : Order::PAYMENT_UNPAID,
                'location' => $data['location'],
                'payment_info' => $data['payment_info'],
                'total_price' => $this->calculateTotal($books),
            ]);

            foreach ($data['books'] as $row) {
                $book = $books[$row['book_id']];

                $order->items()->create([
                    'book_id' => $book->id,
                    'book_title' => $book->title,
                    'price' => $book->price,
                    'return_date' => $row['return_date'],
                ]);
            }

            return $order;
        });


        $staff = User::query()
            ->where('is_active', true)
            ->where(function ($query) {
                $query->where(function ($ownerQuery) {
                    $ownerQuery->where('role', User::ROLE_ADMIN)
                        ->where('admin_slot', 1);
                })->orWhere(function ($employeeQuery) {
                    $employeeQuery->where('role', User::ROLE_EMPLOYEE)
                        ->whereHas('employeePermissions', function ($permissions) {
                            $permissions->where('can_manage_orders', true);
                        });
                });
            })
            ->get();

        Notification::send($staff, new NewOrderNotification($order));

        return $order;
    }

    public function markAsSent(Order $order): void
    {
        DB::transaction(function () use ($order) {
            $items = $order->items()->with('book')->lockForUpdate()->get();

            foreach ($items as $item) {
                if (! $item->book || $item->book->quantity < 1) {
                    throw new BookNotAvailableException($item->book_title);
                }
            }

            foreach ($items as $item) {
                $item->book->decrement('quantity');
            }

            $order->update(['status' => Order::STATUS_SENT]);
        });
    }
}
