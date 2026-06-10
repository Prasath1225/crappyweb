<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChallengeProgress extends Model
{
    protected $fillable = [
        'user_id',
        'challenge_id',
        'flag_submitted',
        'solved_at',
        'security_level',   // low | medium | high
    ];

    protected $casts = [
        'solved_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function challenge()
    {
        return $this->belongsTo(Challenge::class);
    }
}
