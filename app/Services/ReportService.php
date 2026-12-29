<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use Carbon\Carbon;

class ReportService
{
    public function getBorrowerActivityReport(User $user, string $period = '1y'): array
    {
        $startDate = $this->resolveStartDate($period);

        // 1. جلب طلبات المستخدم ضمن الفترة الزمنية المحددة
        $ordersQuery = Order::where('user_id', $user->id)
            ->when($startDate, fn($q) => $q->where('created_at', '>=', $startDate));

        $totalOrders = (clone $ordersQuery)->count();

        // 2. جلب عناصر الكتب المستعارة ضمن نفس الطلبات مع علاقة الكتاب (للمؤلف) والطلب (للحالة والتاريخ)
        $items = OrderItem::with(['order', 'book'])
            ->whereHas('order', function ($query) use ($user, $startDate) {
                $query->where('user_id', $user->id)
                    ->when($startDate, fn($q) => $q->where('created_at', '>=', $startDate));
            })
            ->latest()
            ->get();

        // 3. حساب ملخص الاستعارات وحالة الكتب
        $totalBooks = $items->count();
        $receivedCount = $items->filter(fn($item) => $item->order->isReceived())->count();
        $sentCount = $items->filter(fn($item) => $item->order->isSent())->count();
        $pendingCount = $items->filter(fn($item) => $item->order->isPending())->count();

        // 4. تجهيز بيانات المخطط البياني الشهري (من شهر 1 إلى 12)
        $monthlyChart = [];
        for ($month = 1; $month <= 12; $month++) {
            $count = $items->filter(function ($item) use ($month) {
                return $item->created_at && (int) $item->created_at->format('n') === $month;
            })->count();

            $monthlyChart[] = [
                'month' => $month,
                'count' => $count,
            ];
        }

        // 5. تجهيز قائمة آخر الاستعارات لتطابق BorrowerReportModel في Flutter
        $recentBorrows = $items->map(function ($item) {
            return [
                'book_title'  => $item->book_title,
                'author'      => $item->book?->author ?? __('app.unknown_author'),
                'order_id'    => (string) $item->order_id,
                'borrow_date' => $item->order->created_at->toDateString(),
                'return_date' => $item->return_date->toDateString(),
                'status'      => $item->order->status,
            ];
        })->values();

        return [
            'period' => $period,
            'summary' => [
                'total_books'    => $totalBooks,
                'total_orders'   => $totalOrders,
                'received_books' => $receivedCount,
            ],
            'status_breakdown' => [
                'received' => $receivedCount,
                'sent'     => $sentCount,
                'pending'  => $pendingCount,
            ],
            'monthly_activity' => $monthlyChart,
            'recent_borrows'   => $recentBorrows,
        ];
    }

    /**
     * تحديد تاريخ البداية بناءً على الفلتر المختار من الواجهة
     */
    private function resolveStartDate(string $period): ?Carbon
    {
        return match ($period) {
            '1m'  => now()->subMonth(),
            '3m'  => now()->subMonths(3),
            '6m'  => now()->subMonths(6),
            '1y'  => now()->subYear(),
            default => now()->subYear(),
        };
    }
}
