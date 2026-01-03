<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CaseEvaluation extends Model
{
    protected $table = 'case_evaluations';

    protected $fillable = [
        'case_id',
        'evaluator_id',
        'economic_score',
        'social_score',
        'urgency_level',
        'final_recommendation',
        'notes',
    ];

    public function caseModel()
    {
        return $this->belongsTo(CaseModel::class, 'case_id');
    }

    public function evaluator()
    {
        return $this->belongsTo(User::class, 'evaluator_id');
    }
}