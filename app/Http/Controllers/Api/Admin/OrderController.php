<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateOrderStatusRequest;
use App\Http\Requests\Admin\UpdatePaymentStatusRequest;
use App\Http\Resources\OrderResource;
use App\Models\Order;
use App\Notifications\OrderStatusChangedNotification;
use App\Services\OrderService;
use Illuminate\Http\Request;

class OrderController extends Controller
{

    public function index(Request $request)
    {
        $orders = Order::query()
            ->with('user', 'items')
            ->when($request->query('status'), fn($q, $status) => $q->where('status', $status))
            ->when($request->query('payment_status'), fn($q, $ps) => $q->where('payment_status', $ps))
            ->when($request->query('from'), fn($q, $from) => $q->whereDate('created_at', '>=', $from))
            ->when($request->query('to'), fn($q, $to) => $q->whereDate('created_at', '<=', $to))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return response()->json([
            'message' => __('app.order_books'),
            'data' => OrderResource::collection($orders)
        ], 200);
    }


    public function show(Order $order)
    {
        $this->authorize('view', $order);
        return new OrderResource($order->load('items'));
    }


    public function updateStatus(
        UpdateOrderStatusRequest $request,
        Order $order,
        OrderService $orderService,

    ) {
        $newStatus = $request->input('status');

        if($newStatus === Order::STATUS_SENT){
            $orderService->markAsSent($order) ;
        }
        elseif($newStatus === Order::STATUS_RECEIVED){
            $order->update(['status' => Order::STATUS_RECEIVED]);
        }

        $order->user->notify(new OrderStatusChangedNotification($order));

        return response()->json([
            'message' => __('app.order_status_updated'),
            'data' => new OrderResource($order->fresh()->load('user', 'items')),
        ]);
    }

    public function updatePayment(UpdatePaymentStatusRequest $request , Order $order){
        $order-> update(['payment_status' => $request->input('payment_status')]);

        $order->user->notify(new OrderStatusChangedNotification($order));

         return response()->json([
            'message' => __('app.payment_status_updated'),
            'data' => new OrderResource($order->fresh()->load('user', 'items')),
        ]);
    }
}
