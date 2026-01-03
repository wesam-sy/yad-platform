<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\Log;

class BeneficiaryRequestApproved extends Notification
{
    use Queueable;

    /**
     * الطلب المرتبط بالإشعار
     */
    public $requestModel;

    public function __construct($requestModel)
    {
        $this->requestModel = $requestModel;
    }

    /**
     * القنوات المستخدمة
     * - SMS دائماً
     * - Email فقط إذا البريد مفعّل + يوجد Email + ليس local (اختياري)
     */
    public function via($notifiable)
    {
        $channels = ['sms'];

        // ✅ شغّل mail فقط إذا:
        // 1) يوجد ايميل
        // 2) MAIL_MAILER ليس log/array/null
        // 3) (اختياري) ليس local لتتفادى مشكلة 127.0.0.1:1025
        $mailer = config('mail.default'); // مثل: smtp, log, array...

        $mailEnabled =
            !empty($notifiable->email) &&
            !empty($mailer) &&
            !in_array($mailer, ['log', 'array', 'null'], true) &&
            !app()->environment('local'); // ← إذا تبغاه يرسل mail حتى في local احذف هذا السطر

        if ($mailEnabled) {
            $channels[] = 'mail';
        }

        return $channels;
    }

    /**
     * محتوى الإيميل
     */
    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('تم قبول طلب الدعم')
            ->greeting('مرحباً ' . ($this->requestModel->name ?? ''))
            ->line('يسرنا إبلاغك أنه تم قبول طلب الدعم الخاص بك.')
            ->line('رقم الطلب: #' . ($this->requestModel->id ?? ''))
            ->line('سيقوم فريق العمل بالتواصل معك في أقرب وقت ممكن.')
            ->action('متابعة حالة الطلب', route('beneficiary.request.track'))
            ->line('شكراً لثقتك بمنصة "يد تعطي ويد تبني".');
    }

    /**
     * محتوى رسالة SMS
     * (تُرسل عبر SmsChannel — حالياً تُسجل في اللوج)
     */
    public function toSms($notifiable)
    {
        return [
            'to'      => method_exists($notifiable, 'routeNotificationForSms')
                ? $notifiable->routeNotificationForSms()
                : ($notifiable->phone ?? null),

            'message' => 'تم قبول طلب الدعم الخاص بك. '
                . 'رقم الطلب #' . ($this->requestModel->id ?? '')
                . '. سيتواصل معك فريق العمل قريباً. '
                . 'منصة يد تعطي ويد تبني',
        ];
    }

    /**
     * ✅ احتياط: لو حصل خطأ في mail داخل النظام لأي سبب، نخليه يتسجل فقط (بدون كسر الصفحة)
     */
    public function failed(\Throwable $exception)
    {
        Log::warning('BeneficiaryRequestApproved notification failed', [
            'request_id' => $this->requestModel->id ?? null,
            'error'      => $exception->getMessage(),
        ]);
    }
}