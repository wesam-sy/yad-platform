<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CaseModel extends Model
{
    // ربط الموديل بالجدول cases
    protected $table = 'cases';

    protected $fillable = [
        'beneficiary_id',
        'title',
        'description',
        'requested_type',
        'estimated_cost',
        'status',
        'reviewed_by',
        'reviewed_at',
    ];

    // المستفيد صاحب الحالة
    public function beneficiary()
    {
        return $this->belongsTo(Beneficiary::class);
    }

    // التقييمات المرتبطة بهذه الحالة
    public function evaluations()
    {
        return $this->hasMany(CaseEvaluation::class, 'case_id');
    }

    // المشروع المرتبط بهذه الحالة (إن وجد)
    public function project()
    {
        return $this->hasOne(Project::class, 'case_id');
    }
}