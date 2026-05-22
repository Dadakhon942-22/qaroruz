<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Alternative extends Model
{
    protected $fillable = [
        'title_uz','title_ru','title_en',
        'description_uz','description_ru','description_en',
        'type','country','region','year','source_url','is_active','created_by'
    ];
    protected $casts = ['is_active' => 'boolean'];

    public function getLocalizedTitle(): string
    {
        $locale = app()->getLocale();
        return $this->{"title_$locale"} ?? $this->title_uz;
    }

    public function getLocalizedDescription(): ?string
    {
        $locale = app()->getLocale();
        return $this->{"description_$locale"} ?? $this->description_uz ?? null;
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function scores()
    {
        return $this->hasMany(AlternativeScore::class);
    }

    public function sessions()
    {
        return $this->belongsToMany(DecisionSession::class, 'session_alternatives')
            ->withPivot('final_score', 'rank');
    }
}