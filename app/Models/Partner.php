<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Partner extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'logo',
        'type',
        'website',
        'phone',
        'email',
        'contact_person',
        'whatsapp',
        'address',
        'description',
        'admin_notes',
        'is_active',
        'is_approved',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // التقارير اللي يرفعها الشريك
    public function reports()
    {
        return $this->hasMany(PartnerReport::class);
    }
}