<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Challenge;
use App\Models\ChallengeCategory;
use App\Models\ChallengeHint;
use App\Models\ChallengeExplanation;
use App\Models\ChallengeRemediation;
use App\Models\Ticket;
use Illuminate\Support\Facades\Artisan;

class AdminController extends Controller
{
    public function dashboard()
    {
        return view('admin.dashboard', [
            'userCount'      => User::count(),
            'challengeCount' => Challenge::count(),
            'ticketCount'    => Ticket::count(),
            'categories'     => ChallengeCategory::withCount('challenges')->orderBy('sort_order')->get(),
        ]);
    }

    public function users()
    {
        return view('admin.users', [
            'users' => User::with('roles')->latest()->paginate(20),
        ]);
    }

    public function challenges()
    {
        return view('admin.challenges', [
            'challenges' => Challenge::with('category')->orderBy('category_id')->orderBy('sort_order')->paginate(20),
        ]);
    }

    public function editChallenge(int $id)
    {
        $challenge = Challenge::with(['hints', 'explanation', 'remediation'])->findOrFail($id);
        $categories = ChallengeCategory::orderBy('sort_order')->get();
        return view('admin.challenge-edit', compact('challenge', 'categories'));
    }

    public function updateChallenge(Request $request, int $id)
    {
        $challenge = Challenge::findOrFail($id);
        $challenge->update($request->except(['_token', '_method']));

        // Update hints
        if ($request->has('hints')) {
            foreach ($request->hints as $tier => $content) {
                ChallengeHint::updateOrCreate(
                    ['challenge_id' => $id, 'tier' => $tier],
                    ['content' => $content]
                );
            }
        }

        // Update explanation
        if ($request->has('explanation')) {
            ChallengeExplanation::updateOrCreate(
                ['challenge_id' => $id],
                $request->explanation
            );
        }

        // Update remediation
        if ($request->has('remediation')) {
            ChallengeRemediation::updateOrCreate(
                ['challenge_id' => $id],
                $request->remediation
            );
        }

        return back()->with('status', 'Challenge updated.');
    }

    public function tickets()
    {
        return view('admin.tickets', [
            'tickets' => Ticket::with(['user', 'assignee'])->latest()->paginate(20),
        ]);
    }

    /**
     * Reset the lab to a clean seed state.
     * Truncates progress, tickets, comments, then re-runs seeders.
     */
    public function resetLab(Request $request)
    {
        if ($request->method() === 'GET') {
            return view('admin.reset-lab');
        }

        // Confirm intent
        if ($request->input('confirm') !== 'RESET') {
            return back()->withErrors(['confirm' => 'Type RESET to confirm.']);
        }

        try {
            Artisan::call('db:seed', ['--force' => true, '--no-interaction' => true]);
            \App\Models\ChallengeProgress::truncate();
            \App\Models\TicketComment::truncate();

            return redirect()->route('admin.dashboard')
                ->with('status', 'Lab reset to clean state. All progress cleared.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Reset failed: ' . $e->getMessage()]);
        }
    }
}
