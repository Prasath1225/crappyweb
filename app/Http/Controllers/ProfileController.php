<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class ProfileController extends Controller
{
    /**
     * DELIBERATELY VULNERABLE – A01 IDOR challenge target.
     * No authorization check on user_id parameter.
     */
    public function show(Request $request)
    {
        // VULNERABILITY: server fetches any user by the supplied ID with no ownership check
        $userId = $request->integer('user_id', auth()->id());
        $user = User::findOrFail($userId);

        $isOwn = ($userId === auth()->id());

        return view('profile.show', compact('user', 'isOwn'));
    }

    public function edit()
    {
        return view('profile.edit', ['user' => auth()->user()]);
    }

    /**
     * DELIBERATELY VULNERABLE – A01 Privilege Escalation (mass assignment).
     * $fillable is overly permissive.
     */
    public function update(Request $request)
    {
        $user = auth()->user();

        // VULNERABILITY: accepts role and is_admin from client without validation
        $data = $request->only(['name', 'bio', 'role', 'is_admin']);
        $user->update($data);

        return back()->with('status', 'Profile updated.');
    }
}
