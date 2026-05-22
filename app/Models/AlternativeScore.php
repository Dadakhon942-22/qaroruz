<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AlternativeScore extends Model
{
    protected $fillable = ['alternative_id', 'criteria_id', 'score', 'justification', 'scored_by'];
    protected $casts    = ['score' => 'float'];

    public function alternative()
    {
        return $this->belongsTo(Alternative::class);
    }

    public function criteria()
    {
        return $this->belongsTo(Criteria::class);
    }

    public function scorer()
    {
        return $this->belongsTo(User::class, 'scored_by');
    }
}