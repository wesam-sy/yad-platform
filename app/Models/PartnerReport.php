<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PartnerReport extends Model
{
    protected $fillable = [
        'partner_id',
        'project_id',
        'title',
        'summary',
        'status',
        'admin_notes',
        'reviewed_by',
        'reviewed_at',
    ];
      protected $casts = [
        'reviewed_at' => 'datetime',
    ];

    public function partner()
    {
        return $this->belongsTo(Partner::class);
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
}