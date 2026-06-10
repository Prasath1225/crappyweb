<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChallengeRemediation extends Model
{
    protected $fillable = [
        'challenge_id',
        'vulnerable_code',
        'secure_code',
        'secure_practices',
    ];

    public function challenge()
    {
        return $this->belongsTo(Challenge::class);
    }
}
