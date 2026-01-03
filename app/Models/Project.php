<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\CaseModel;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'beneficiary_id',
        'case_id',
        'project_type_id',
        'name',
        'description',
        'category',      // ✅ تصنيف المشروع (صغير/متوسط/..)
        'main_image',    // ✅ صور متعددة (JSON)
        'location',
        'total_budget',
        'status',
        'start_date',
        'end_date',
    ];

    // نخلي Laravel يرجّع main_image كـ array تلقائياً
    protected $casts = [
        'main_image' => 'array',
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    // نوع المشروع
    public function projectType()
    {
        return $this->belongsTo(ProjectType::class);
    }

    // المستفيد
    public function beneficiary()
    {
        return $this->belongsTo(Beneficiary::class);
    }

    // الحالة (case) المرتبطة بالمشروع
    public function caseModel()
    {
        return $this->belongsTo(CaseModel::class, 'case_id');
    }

    // التبرعات على هذا المشروع
    public function donations()
    {
        return $this->hasMany(Donation::class);
    }
    public function reviews()
    {
        return $this->hasMany(\App\Models\ProjectReview::class, 'project_id');
    }
    

}