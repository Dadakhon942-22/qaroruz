<?php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = ['name', 'email', 'password', 'role', 'locale', 'is_active'];
    protected $hidden   = ['password', 'remember_token'];
    protected $casts    = ['is_active' => 'boolean'];

    public function isAdmin(): bool  { return $this->role === 'admin'; }
    public function isExpert(): bool { return $this->role === 'expert'; }
    public function isViewer(): bool { return $this->role === 'viewer'; }
    public function canEdit(): bool  { return in_array($this->role, ['admin', 'expert']); }

    public function createdSessions()
    {
        return $this->hasMany(DecisionSession::class, 'created_by');
    }

    public function approvedSessions()
    {
        return $this->hasMany(DecisionSession::class, 'approved_by');
    }

    public function workflowLogs()
    {
        return $this->hasMany(WorkflowLog::class);
    }
}