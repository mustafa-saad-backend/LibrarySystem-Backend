<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreOrderRequest;
use App\Http\Resources\OrderResource;
use App\Models\Order;
use App\Models\User;
use App\Notifications\NewOrderNotification;
use App\Services\OrderService;
use Illuminate\Http\Request;

class OrderController extends Controller
{

    public function index(Request $request)
    {
        $orders = $request->user()
        ->orders()
        ->with('items')
        ->latest()
        ->paginate(10);

        return response()->json([
            'message' => __('app.order_books'),
            'data' => OrderResource::collection($orders),
        ],200);
    }


    public function store(StoreOrderRequest $request, OrderService $orderService)
    {
        $order = $orderService->createOrder($request->user(),$request->validated());

        $admins = User::where('role', 'admin')->get();
        foreach ($admins as $admin) {
        $admin->notify(new NewOrderNotification($order));
        }

         return response()->json([
            'message' => __('app.order_created'),
            'data' => new OrderResource($order->load('items')),
        ], 201);


    }


    public function show(Order $order)
    {
        $this->authorize('view', $order);

        return new OrderResource($order->load('items'));
    }
<<<<<<< HEAD
=======


    public function markReceived(Order $order){
        $this->authorize('markReceived',$order);

        $order->update(['status' => Order::STATUS_RECEIVED]);

        return response()->json([
            'message' => __('app.order_status_updated'),
            'data' => new OrderResource($order)
        ]);
    }

>>>>>>> main
}

