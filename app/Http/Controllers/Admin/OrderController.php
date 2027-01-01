<?php

namespace App\Http\Controllers\Admin;

use App\Exceptions\BookNotAvailableException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateOrderStatusRequest;
use App\Http\Requests\Admin\UpdatePaymentStatusRequest;
use App\Models\Order;
use App\Notifications\OrderStatusChangedNotification;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $orders = Order::query()
            ->with('user', 'items')
            ->when($request->query('status'), fn($q, $status) => $q->where('status', $status))
            ->when($request->query('payment_status'), fn($q, $ps) => $q->where('payment_status', $ps))
            ->when($request->query('from'), fn($q, $from) => $q->whereDate('created_at', '>=', $from))
            ->when($request->query('to'), fn($q, $to) => $q->whereDate('created_at', '<=', $to))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('orders.index', compact('orders'));
    }

    public function show(Order $order): View
    {
        $this->authorize('view', $order);

        return view('orders.show', [
            'order' => $order->load('user', 'items'),
        ]);
    }

    public function updateStatus(
        UpdateOrderStatusRequest $request,
        Order $order,
        OrderService $orderService
    ): RedirectResponse {
        $newStatus = $request->input('status');

        try {
            if ($newStatus === Order::STATUS_SENT) {
                $orderService->markAsSent($order);
            } elseif ($newStatus === Order::STATUS_RECEIVED) {
                $order->update(['status' => Order::STATUS_RECEIVED]);
            }
        } catch (BookNotAvailableException $e) {
            return back()->with('error', $e->getMessage());
        }

        // إرسال إشعار للعميل (في قاعدة البيانات + Firebase Push) بالحالة المحدثة
        $order->user->notify(new OrderStatusChangedNotification($order->fresh()));

        return back()->with('success', __('app.order_status_updated'));
    }

    public function updatePayment(UpdatePaymentStatusRequest $request, Order $order): RedirectResponse
    {
        $order->update(['payment_status' => $request->input('payment_status')]);

        return back()->with('success', __('app.payment_status_updated'));
    }
}
