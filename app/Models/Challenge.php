<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Challenge extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'title',
        'slug',
        'difficulty',       // easy | medium | hard
        'scenario',
        'learn_content',    // vulnerability overview + business impact
        'why_test_content', // why security pros test this
        'vapt_methodology', // VAPT section content
        'evidence_guidance',
        'flag_static',      // static flag (if not dynamic)
        'flag_dynamic',     // boolean – derive from user ID
        'is_active',
        'sort_order',
        'owasp_cheatsheet_url',
        'cwe_url',
        'portswigger_url',
    ];

    protected $casts = [
        'flag_dynamic' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(ChallengeCategory::class, 'category_id');
    }

    public function hints()
    {
        return $this->hasMany(ChallengeHint::class)->orderBy('tier');
    }

    public function explanation()
    {
        return $this->hasOne(ChallengeExplanation::class);
    }

    public function remediation()
    {
        return $this->hasOne(ChallengeRemediation::class);
    }

    public function progress()
    {
        return $this->hasMany(ChallengeProgress::class);
    }

    public function getFlagForUser(User $user): string
    {
        if ($this->flag_dynamic) {
            return $user->getDynamicFlag($this->slug);
        }
        return $this->flag_static ?? 'CW-FLAG-NOT-SET';
    }

    public function isSolvedByUser(User $user): bool
    {
        return $this->progress()
            ->where('user_id', $user->id)
            ->whereNotNull('solved_at')
            ->exists();
    }
}
