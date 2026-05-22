<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Criteria extends Model
{
    protected $table = 'criteria';
    protected $fillable = [
        'name_uz','name_ru','name_en',
        'description_uz','description_ru','description_en',
        'category','type','weight','is_active','created_by'
    ];
    protected $casts = ['weight' => 'float', 'is_active' => 'boolean'];

    public function getLocalizedName(): string
    {
        $locale = app()->getLocale();
        return $this->{"name_$locale"} ?? $this->name_uz;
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
}