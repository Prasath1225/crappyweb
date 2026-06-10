<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles;

    protected $fillable = [
        'name',
        'email',
        'password',
        'bio',
        'avatar',
        'secret_flag',          // A01 IDOR target – admin user has flag here
        'password_reset_token', // A07 – deliberately weak reset token
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'password_reset_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'is_active' => 'boolean',
    ];

    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }

    public function progress()
    {
        return $this->hasMany(ChallengeProgress::class);
    }

    public function solvedChallenges()
    {
        return $this->belongsToMany(Challenge::class, 'challenge_progress')
            ->withPivot('solved_at', 'flag_submitted')
            ->wherePivotNotNull('solved_at');
    }

    public function hasSolved(Challenge $challenge): bool
    {
        return $this->progress()
            ->where('challenge_id', $challenge->id)
            ->whereNotNull('solved_at')
            ->exists();
    }

    public function getDynamicFlag(string $challengeSlug): string
    {
        $seed = hash('sha256', $challengeSlug . $this->id . config('app.key'));
        return 'CW-' . strtoupper(substr($seed, 0, 6)) . '-' . $this->id;
    }
}
