<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use App\Models\User;

class BeneficiaryRequest extends Model
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'phone',
        'email',
        'national_id',
        'city',
        'address',
        'family_members_count',
        'monthly_income',
        'employment_status',
        'request_type',
        'description',
        'status',
        'admin_notes',
        'handled_by',
        'handled_at',
    ];

    /*
    |--------------------------------------------------------------------------
    | العلاقات
    |--------------------------------------------------------------------------
    */
    public function handler()
    {
        return $this->belongsTo(User::class, 'handled_by');
    }

    /*
    |--------------------------------------------------------------------------
    | قنوات الإشعارات
    |--------------------------------------------------------------------------
    */

    // 📧 البريد الإلكتروني (إن وُجد)
    public function routeNotificationForMail()
    {
        return $this->email ?: null;
    }

    // 📱 SMS (سنربطه لاحقًا بـ Twilio / Vonage / مزود محلي)
    public function routeNotificationForSms()
    {
        return $this->phone;
    }

    // 🟢 واتساب (Placeholder – لاحقًا API)
    public function routeNotificationForWhatsapp()
    {
        return $this->phone;
    }
}