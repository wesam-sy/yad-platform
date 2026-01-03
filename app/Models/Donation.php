<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Donation extends Model
{
    protected $fillable = [
        'donor_id',
        'donation_type_id',
        'project_id',
        'amount',
        'is_recurring',
        'status',
        'payment_method',
        'gateway',
        'paid_at',
        'wallet_provider',
        'wallet_phone',
        'payment_reference',
        'stripe_session_id',
        'stripe_payment_intent',
        'donation_date',
    ];

    protected $casts = [
        'paid_at' => 'datetime',
        'donation_date' => 'datetime',
        'is_recurring' => 'boolean',
    ];

    // ❌ احذفها لو ما عندك user_id فعلاً في جدول donations
    // public function user() { return $this->belongsTo(User::class); }

    public function project()
    {
        return $this->belongsTo(Project::class, 'project_id');
    }

    public function donor()
    {
        return $this->belongsTo(Donor::class, 'donor_id');
    }

    public function donationType()
    {
        return $this->belongsTo(DonationType::class, 'donation_type_id');
    }
}