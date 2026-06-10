<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Challenge;
use App\Models\ChallengeCategory;
use App\Models\ChallengeProgress;

class ChallengeController extends Controller
{
    public function index()
    {
        $categories = ChallengeCategory::with([
            'challenges' => fn($q) => $q->where('is_active', true)->orderBy('sort_order'),
        ])->orderBy('sort_order')->get();

        $solvedIds = auth()->user()
            ->progress()
            ->whereNotNull('solved_at')
            ->pluck('challenge_id')
            ->toArray();

        return view('challenges.index', compact('categories', 'solvedIds'));
    }

    public function show(string $slug, Request $request)
    {
        $challenge = Challenge::where('slug', $slug)
            ->where('is_active', true)
            ->with(['category', 'hints', 'explanation', 'remediation'])
            ->firstOrFail();

        $user = auth()->user();
        $securityLevel = $request->session()->get("level_{$slug}", 'low');
        $isSolved = $challenge->isSolvedByUser($user);
        $flag = $challenge->getFlagForUser($user);

        $progress = ChallengeProgress::firstOrCreate(
            ['user_id' => $user->id, 'challenge_id' => $challenge->id],
            ['security_level' => $securityLevel]
        );

        return view('challenges.show', compact(
            'challenge', 'isSolved', 'flag', 'securityLevel', 'progress'
        ));
    }

    public function submitFlag(Request $request, string $slug)
    {
        $challenge = Challenge::where('slug', $slug)->where('is_active', true)->firstOrFail();
        $user = auth()->user();
        $submitted = trim($request->input('flag'));
        $expected = $challenge->getFlagForUser($user);

        $progress = ChallengeProgress::firstOrCreate(
            ['user_id' => $user->id, 'challenge_id' => $challenge->id]
        );

        if (hash_equals($expected, $submitted)) {
            if (!$progress->solved_at) {
                $progress->update([
                    'flag_submitted' => $submitted,
                    'solved_at' => now(),
                ]);
            }
            return back()->with('flag_correct', true)->with('flag_message', 'Flag confirmed! Challenge marked as solved.');
        }

        return back()->with('flag_incorrect', true)->with('flag_message', 'Incorrect flag. Keep investigating!');
    }

    public function setLevel(Request $request, string $slug)
    {
        $request->validate(['level' => 'required|in:low,medium,high']);
        $request->session()->put("level_{$slug}", $request->level);
        return back()->with('status', 'Security level updated.');
    }

    public function resetProgress(Request $request, string $slug)
    {
        $challenge = Challenge::where('slug', $slug)->firstOrFail();
        ChallengeProgress::where('user_id', auth()->id())
            ->where('challenge_id', $challenge->id)
            ->delete();

        return back()->with('status', 'Challenge progress reset.');
    }
}
