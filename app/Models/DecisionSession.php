<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class DecisionSession extends Model
{
    protected $fillable = [
        'title_uz','title_ru','title_en','description',
        'method','status','ahp_matrix','topsis_results',
        'final_rankings','consistency_ratio',
        'created_by','approved_by','approved_at'
    ];
    protected $casts = [
        'ahp_matrix'     => 'array',
        'topsis_results' => 'array',
        'final_rankings' => 'array',
        'approved_at'    => 'datetime',
    ];

    public function getLocalizedTitle(): string
    {
        $locale = app()->getLocale();
        return $this->{"title_$locale"} ?? $this->title_uz;
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function alternatives()
    {
        return $this->belongsToMany(
            Alternative::class,
            'session_alternatives',
            'session_id',        // 🔥 bu MUHIM
            'alternative_id'
        )->withPivot(['final_score', 'rank']);
    }

    public function workflowLogs()
    {
        return $this->hasMany(WorkflowLog::class, 'session_id')->orderBy('created_at');
    }

    // Bootstrap 5 badge klasslari (text-bg-*)
    public function getStatusBadgeClass(): string
    {
        return match($this->status) {
            'draft'         => 'text-bg-secondary',
            'in_progress'   => 'text-bg-info',
            'expert_review' => 'text-bg-warning',
            'approved'      => 'text-bg-success',
            'rejected'      => 'text-bg-danger',
            default         => 'text-bg-secondary',
        };
    }

    public function getStatusLabel(): string
    {
        return match($this->status) {
            'draft'         => 'Qoralama',
            'in_progress'   => 'Jarayonda',
            'expert_review' => 'Ko\'rib chiqilmoqda',
            'approved'      => 'Tasdiqlandi',
            'rejected'      => 'Rad etildi',
            default         => $this->status,
        };
    }
}