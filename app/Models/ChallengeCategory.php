<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ChallengeCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'owasp_id',   // e.g. "A01"
        'name',       // e.g. "Broken Access Control"
        'slug',
        'description',
        'icon',       // Bootstrap Icons class
        'color',      // Bootstrap color class
        'sort_order',
    ];

    public function challenges()
    {
        return $this->hasMany(Challenge::class, 'category_id');
    }

    public function getProgressForUser(User $user): array
    {
        $total = $this->challenges()->count();
        $solved = $this->challenges()
            ->whereHas('progress', fn($q) => $q->where('user_id', $user->id)->whereNotNull('solved_at'))
            ->count();

        return ['total' => $total, 'solved' => $solved];
    }
}
