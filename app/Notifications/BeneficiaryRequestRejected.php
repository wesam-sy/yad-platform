<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class BeneficiaryRequestRejected extends Notification
{
    use Queueable;

    public function __construct(public $req) {}

    public function via($notifiable)
    {
        $channels = [];

        // ✅ أولاً SMS دائماً
        $channels[] = 'sms';

        // ✅ Mail فقط إذا فيه ايميل + (ليس Local) أو أنت مفعّل البريد
        // لأن عندك local بيروح 127.0.0.1:1025 ويكسر الاختبار
        if (!empty($notifiable->email) && app()->environment() !== 'local') {
            $channels[] = 'mail';
        }

        return $channels;
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('تحديث حالة طلب الدعم')
            ->greeting('مرحباً ' . ($this->req->name ?? ''))
            ->line('نأسف لإبلاغك أنه تم رفض طلبك رقم #' . $this->req->id . '.')
            ->line('يمكنك تقديم طلب جديد لاحقاً أو التواصل معنا لمزيد من التفاصيل.');
    }

    public function toSms($notifiable)
    {
        return [
            'to'      => $notifiable->routeNotificationForSms(),
            'message' => 'تحديث: تم رفض طلبك رقم #' . $this->req->id . '. يمكنك التقديم مرة أخرى لاحقاً. منصة يد تعطي ويد تبني',
        ];
    }
}