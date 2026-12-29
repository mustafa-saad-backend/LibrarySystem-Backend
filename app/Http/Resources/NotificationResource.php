<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class NotificationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $type = $this->data['type'] ?? 'general';

        // توليد العنوان والرسالة ديناميكياً بناءً على لغة التطبيق الحالية (ar أو en)
        [$title, $message] = match ($type) {
            'new_order' => [
                __('app.notification_new_order_title'),
                __('app.notification_new_order', [
                    'name' => $this->data['customer_name'] ?? '',
                    'id' => $this->data['order_id'] ?? '',
                ]),
            ],
            'order_status' => [
                __('app.notification_order_status_title'),
                __('app.notification_order_status', [
                    'id' => $this->data['order_id'] ?? '',
                    'status' => __('app.status_' . ($this->data['status'] ?? '')),
                ]),
            ],
            'return_reminder' => [
                __('app.notification_return_reminder_title'),
                __('app.notification_return_reminder', [
                    'title' => $this->data['book_title'] ?? '',
                    'days' => $this->data['days_left'] ?? '',
                ]),
            ],
            default => [
                $this->data['title'] ?? '',
                $this->data['message'] ?? '',
            ],
        };

        // تحديث title و message داخل كائن data المرسل للفرونت أيضاً
        $translatedData = array_merge($this->data, [
            'title' => $title,
            'message' => $message,
        ]);

        return [
            'id' => $this->id,
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'data' => $translatedData,
            'is_read' => !is_null($this->read_at),
            'created_at' => $this->created_at?->diffForHumans(),
        ];
    }
}
