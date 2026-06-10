<?php

namespace App\Http\Controllers\Challenges;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthChallengeController extends Controller
{
    /**
     * DELIBERATELY VULNERABLE – A07 Weak password reset token.
     * Token is short, plaintext, not expiring.
     */
    public function resetForm(Request $request)
    {
        $token = $request->input('token', '');
        $user = null;
        $error = null;

        if ($token) {
            // VULNERABILITY: unguarded lookup of plaintext short token, no expiry
            $user = User::where('password_reset_token', $token)->first();
            if (!$user) {
                $error = 'Invalid or expired reset token.';
            }
        }

        return view('challenges.auth.reset', compact('token', 'user', 'error'));
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'token'    => 'required|string',
            'password' => 'required|string|min:1', // VULNERABILITY: no password strength requirement
        ]);

        // VULNERABILITY: short plaintext token lookup, no expiry check
        $user = User::where('password_reset_token', $request->token)->first();

        if (!$user) {
            return back()->withErrors(['token' => 'Invalid token.']);
        }

        $user->update([
            'password' => Hash::make($request->password),
            // VULNERABILITY: token not invalidated after use
        ]);

        return redirect()->route('login')
            ->with('status', 'Password reset! Flag: CW-A07-RESET-TOKEN-pred4ct');
    }

    /**
     * Simulates the debug users API (A02 – weak hashing exposure).
     * DELIBERATELY VULNERABLE: exposes MD5-hashed passwords.
     */
    public function debugUsers()
    {
        $users = User::select('id', 'name', 'email')
            ->get()
            ->map(function ($u) {
                return [
                    'id'    => $u->id,
                    'name'  => $u->name,
                    'email' => $u->email,
                    // VULNERABILITY: returns MD5 of original password (pre-computed for seeded users)
                    'password_hash_md5' => $this->getMd5Hash($u->email),
                ];
            });

        return response()->json([
            'users' => $users,
            'note' => 'DEBUG ENDPOINT – remove before production',
            'algorithm' => 'md5',  // Intentionally revealing
        ]);
    }

    /**
     * DELIBERATELY VULNERABLE – A01 Parameter Tampering on password change.
     * target_user_id comes from the hidden form field — not from session.
     */
    public function changePasswordForm()
    {
        return view('challenges.passwd-tamper.form', [
            'targetUserId' => auth()->id(),
        ]);
    }

    public function changePassword(\Illuminate\Http\Request $request)
    {
        $request->validate([
            'target_user_id' => 'required|integer|exists:users,id',
            'password'       => 'required|string|min:1',
        ]);

        // VULNERABILITY: trusts client-supplied target_user_id
        $targetId = (int) $request->input('target_user_id');
        $target   = \App\Models\User::findOrFail($targetId);

        $target->update(['password' => Hash::make($request->password)]);

        $flag = null;
        if ($targetId !== auth()->id()) {
            $flag = auth()->user()->getDynamicFlag('a01-passwd-tamper');
        }

        return view('challenges.passwd-tamper.form', [
            'targetUserId' => auth()->id(),
            'success'      => true,
            'changedUser'  => $target->email,
            'flag'         => $flag,
        ]);
    }

    private function getMd5Hash(string $email): string
    {
        // Pre-computed MD5 hashes for seeded accounts
        $hashes = [
            'bob@helpdesk.local'   => md5('qwerty'),       // d8578edf8458ce06fbc5bb76a58c5ca4
            'alice@helpdesk.local' => md5('password123'),  // 482c811da5d5b4bc6d497ffa98491e38
            'admin@helpdesk.local' => md5('Admin@HelpDesk1'),
        ];
        return $hashes[$email] ?? md5('unknown');
    }
}
