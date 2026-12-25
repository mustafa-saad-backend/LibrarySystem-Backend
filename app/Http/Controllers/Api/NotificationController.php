<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\NotificationResource;
use App\Models\User;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    /**
     * 1. جلب جميع إشعارات المستخدم الحالي مع عدد غير المقروءة
     */
    public function index(User $user)
    {
        $notifications = $user->notifications()->latest()->get();

        return response()->json([
        'unread_count' => $user->unreadNotifications()->count(),
        'notifications' => NotificationResource::collection($notifications),
    ]);
    }

    /**
     * 2. تحديد إشعار معين كمقروء عند الضغط عليه
     */
    public function markAsRead(User $user, string $id)
    {
        $notification = $user->notifications()->findOrFail($id);
        $notification->markAsRead();

        return response()->json([
            'message' => __('app.notification_marked_read'),
        ]);
    }

    /**
     * 3. تحديد جميع الإشعارات كمقروءة دفعة واحدة
     */
    public function markAllAsRead(User $user)
    {
        $user->unreadNotifications->markAsRead();

        return response()->json([
            'message' => __('app.notifications_all_read'),
        ]);
    }
}
