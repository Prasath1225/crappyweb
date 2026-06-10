<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChallengeExplanation extends Model
{
    protected $fillable = [
        'challenge_id',
        'root_cause',
        'technical_detail',
        'impact',
        'detection_methodology',
    ];

    public function challenge()
    {
        return $this->belongsTo(Challenge::class);
    }
}
