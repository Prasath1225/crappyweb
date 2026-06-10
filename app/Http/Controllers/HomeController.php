<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ChallengeCategory;
use App\Models\Challenge;

class HomeController extends Controller
{
    public function index()
    {
        $categories = ChallengeCategory::with(['challenges' => fn($q) => $q->where('is_active', true)])
            ->orderBy('sort_order')
            ->get();

        return view('home', compact('categories'));
    }

    public function dashboard()
    {
        $user = auth()->user();
        $categories = ChallengeCategory::with(['challenges' => fn($q) => $q->where('is_active', true)])
            ->orderBy('sort_order')
            ->get();

        $totalChallenges = Challenge::where('is_active', true)->count();
        $solvedCount = $user->progress()->whereNotNull('solved_at')->count();

        $categoryProgress = $categories->map(function ($cat) use ($user) {
            $progress = $cat->getProgressForUser($user);
            return [
                'category' => $cat,
                'total' => $progress['total'],
                'solved' => $progress['solved'],
                'percent' => $progress['total'] > 0
                    ? round(($progress['solved'] / $progress['total']) * 100)
                    : 0,
            ];
        });

        return view('dashboard', compact(
            'categories', 'totalChallenges', 'solvedCount', 'categoryProgress'
        ));
    }
}
