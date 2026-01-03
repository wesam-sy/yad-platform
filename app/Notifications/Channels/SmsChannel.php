<?php

namespace App\Notifications\Channels;

use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Log;

class SmsChannel
{
    public function send($notifiable, Notification $notification)
    {
        if (!method_exists($notification, 'toSms')) return;

        $payload = $notification->toSms($notifiable);
        if (empty($payload['to']) || empty($payload['message'])) return;

        // ✅ حالياً: نسجل في اللوج فقط حتى تركب مزود SMS
        Log::info('SMS OUTGOING (stub)', $payload);

        // لاحقاً: هنا تربط Twilio/Vonage/… وترسل فعلياً
    }
}