<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DonorSuggestion extends Model
{
    use HasFactory;

    protected $fillable = [
        'donor_id',
        'subject',
        'message',
        'status',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function donor()
    {
        return $this->belongsTo(Donor::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Scopes (للاستخدام في لوحة الإدارة)
    |--------------------------------------------------------------------------
    */

    public function scopeNew($query)
    {
        return $query->where('status', 'new');
    }

    public function scopeReviewing($query)
    {
        return $query->where('status', 'reviewing');
    }

    public function scopeDone($query)
    {
        return $query->where('status', 'done');
    }

    /*
    |--------------------------------------------------------------------------
    | Helpers
    |--------------------------------------------------------------------------
    */

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'new'       => 'جديد',
            'reviewing' => 'قيد المراجعة',
            'done'      => 'تم التنفيذ',
            default     => $this->status,
        };
    }
}