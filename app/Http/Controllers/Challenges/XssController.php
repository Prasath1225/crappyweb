<?php

namespace App\Http\Controllers\Challenges;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class XssController extends Controller
{
    /**
     * DELIBERATELY VULNERABLE – A03 Reflected XSS challenge.
     * Search query is reflected into the page without encoding.
     */
    public function reflectedSearch(Request $request)
    {
        $query = $request->input('q', '');
        // VULNERABILITY: $query is passed to view and rendered with {!! !!}
        return view('challenges.xss.reflected', compact('query'));
    }

    /**
     * Capture endpoint for XSS cookie theft demo.
     * Records the captured cookie from a self-targeting XSS payload.
     */
    public function capture(Request $request)
    {
        $captured = $request->input('c', '');
        $decoded = base64_decode($captured) ?: $captured;

        session(['xss_capture' => $decoded]);

        return response()->json([
            'captured' => true,
            'flag' => 'CW-A03-XSS-COOKIE-CAPTURED-' . auth()->id(),
            'note' => 'XSS cookie capture demonstrated. In a real attack this cookie would be sent to an attacker-controlled server.',
        ]);
    }
}
