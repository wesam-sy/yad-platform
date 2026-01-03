<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Beneficiary extends Model
{
    use HasFactory;

    // 👈 الحقول المسموح تعبئتها بالـ create / update
    protected $fillable = [
        'user_id',
        'beneficiary_request_id',
        'family_members_count',
        'monthly_income',
        'employment_status',
        'priority_score',
        'created_by',
        'created_at',
    ];

    // لأن جدول beneficiaries ما فيه updated_at
    public $timestamps = false;

    // علاقات (اختياري لكنها مفيدة)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function request()
    {
        return $this->belongsTo(BeneficiaryRequest::class, 'beneficiary_request_id');
    }
}