<?php

namespace App\Notifications;

use App\Models\OrderItem;
use App\Services\FirebaseNotificationService;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ReturnReminderNotification extends Notification
{
    use Queueable;

    public function __construct(public OrderItem $item)
    {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

   public function toArray(object $notifiable): array
{
    $locale = $notifiable->locale ?? 'en'; // يأخذ لغة المستعير تلقائياً

    $title = __('app.notification_return_reminder_title', [], $locale);
    $message = __('app.notification_return_reminder', [
        'title' => $this->item->book_title,
        'days' => $this->item->daysLeft(),
    ], $locale);

    $data = [
        'type' => 'return_reminder',
        'title' => $title,
        'order_id' => $this->item->order_id,
        'book_title' => $this->item->book_title,
        'return_date' => $this->item->return_date->toDateString(),
        'days_left' => $this->item->daysLeft(),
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
