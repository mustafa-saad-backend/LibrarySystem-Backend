<?php

namespace App\Notifications;

use App\Models\Order;
use App\Services\FirebaseNotificationService;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class OrderStatusChangedNotification extends Notification
{
    use Queueable;

    public function __construct(public Order $order)
    {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
{
    $locale = $notifiable->locale ?? 'en'; // يأخذ لغة المستعير صاحب الطلب

    $title = __('app.notification_order_status_title', [], $locale);
    $message = __('app.notification_order_status', [
        'id' => $this->order->id,
        'status' => __('app.status_' . $this->order->status, [], $locale),
    ], $locale);

    $data = [
        'type' => 'order_status',
        'title' => $title,
        'order_id' => $this->order->id,
        'status' => $this->order->status,
        'payment_status' => $this->order->payment_status,
        'message' => $message,
    ];

    app(FirebaseNotificationService::class)->sendToToken(
        $notifiable->fcm_token,
        $title,
        $message,
        $data
    );

    return $data;
}
}
