<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkflowLog extends Model
{
    protected $fillable = ['session_id', 'user_id', 'from_status', 'to_status', 'comment'];

    public function session()
    {
        return $this->belongsTo(DecisionSession::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getStatusLabel(string $status): string
    {
        return match($status) {
            'draft'         => 'Qoralama',
            'in_progress'   => 'Jarayonda',
            'expert_review' => 'Ekspert ko\'rib chiqmoqda',
            'approved'      => 'Tasdiqlandi',
            'rejected'      => 'Rad etildi',
            default         => $status,
        };
    }
}