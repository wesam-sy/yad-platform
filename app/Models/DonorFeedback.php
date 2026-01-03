<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DonorFeedback extends Model
{
    protected $table = 'donor_feedback';

    protected $fillable = [
        'user_id',
        'rating',
        'message',
        'project_id',
        'donation_id',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function donation()
    {
        return $this->belongsTo(Donation::class);
    }
}