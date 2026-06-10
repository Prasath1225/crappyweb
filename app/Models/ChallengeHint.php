<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChallengeHint extends Model
{
    protected $fillable = [
        'challenge_id',
        'tier',     // 1 = nudge, 2 = bigger hint, 3 = near-solution
        'content',
    ];

    public function challenge()
    {
        return $this->belongsTo(Challenge::class);
    }
}
