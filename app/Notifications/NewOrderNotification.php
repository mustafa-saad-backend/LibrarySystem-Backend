<?php

namespace App\Notifications;

use App\Models\Order;
use App\Services\FirebaseNotificationService;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NewOrderNotification extends Notification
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
    $locale = $notifiable->locale ?? 'en'; // يأخذ لغة الأدمن المستلم للإشعار

    $title = __('app.notification_new_order_title', [], $locale);
    $message = __('app.notification_new_order', [
        'name' => $this->order->user->name,
        'id' => $this->order->id,
    ], $locale);

    $data = [
        'type' => 'new_order',
        'title' => $title,
        'order_id' => $this->order->id,
        'customer_name' => $this->order->user->name,
        'total_price' => $this->order->total_price,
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
