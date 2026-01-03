<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DonorProfile extends Model
{
    protected $fillable = [
        'user_id',
        'phone',
        'national_id',
        'address',
        'preferred_donation_type',
        'is_recurring_donor',
        'notes',
    ];

    protected $casts = [
        'is_recurring_donor' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}