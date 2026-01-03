<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

// ✅ استيراد الموديلات المرتبطة
use App\Models\Donor;
use App\Models\Partner;
use App\Models\DonorProfile;
use App\Models\DonorFeedback;
use App\Models\Donation;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles; // ⭐ مهم

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',        // ✨ إضافة
        'national_id',  // ✨ إضافة
        'address',      // ✨ إضافة
        'status',       // ✨ إضافة
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // ======================
    // العلاقات (Relationships)
    // ======================

    public function donor()
    {
        return $this->hasOne(Donor::class);
    }

    public function partner()
    {
        return $this->hasOne(Partner::class);
    }

    public function donorProfile()
    {
        return $this->hasOne(DonorProfile::class);
    }

    public function donorFeedback()
    {
        return $this->hasMany(DonorFeedback::class);
    }

    public function donations()
    {
        return $this->hasMany(Donation::class);
    }
}
