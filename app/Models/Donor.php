<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Donor extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'preferred_donation_type',
        'is_recurring_donor',
        'notes',
    ];

    protected $casts = [
        'is_recurring_donor' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function donations()
    {
        return $this->hasMany(Donation::class, 'donor_id');
    }
    public function suggestions()
    {
        return $this->hasMany(\App\Models\DonorSuggestion::class, 'donor_id');
    }

    public function reviews()
    {
        return $this->hasMany(\App\Models\ProjectReview::class, 'donor_id');
    }
}