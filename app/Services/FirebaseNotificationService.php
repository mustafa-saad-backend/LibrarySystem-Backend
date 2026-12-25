<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Kreait\Firebase\Factory;
use Kreait\Firebase\Messaging\AndroidConfig;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification;

class FirebaseNotificationService
{
    protected $messaging;

    public function __construct()
    {
        $factory = (new Factory)->withServiceAccount(base_path(env('FIREBASE_CREDENTIALS')));
        $this->messaging = $factory->createMessaging();
    }

    public function sendToToken(?string $fcmToken, string $title, string $body, array $data = [])
    {
        if (empty($fcmToken)) {
            return false;
        }

        // تحويل كل القيم داخل $data إلى نصوص لأن Firebase يرفض الأرقام هنا
        $stringData = array_map(fn($value) => (string) $value, $data);

        $notification = Notification::create($title, $body);

        $androidConfig = AndroidConfig::fromArray([
            'notification' => [
                'channel_id' => 'high_importance_channel',
                'sound' => 'default',
            ],
        ]);

        // الطريقة الحديثة المتوافقة تماماً مع الإصدار المثبت لديك
        $message = CloudMessage::new()
            ->toToken($fcmToken)
            ->withNotification($notification)
            ->withAndroidConfig($androidConfig)
            ->withData($stringData);

        try {
            return $this->messaging->send($message);
        } catch (\Exception $e) {
            Log::error('FCM Send Error: ' . $e->getMessage());
            return false;
        }
    }
}
