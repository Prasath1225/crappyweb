<?php

namespace App\Http\Controllers\Challenges;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CrlfController extends Controller
{
    /**
     * DELIBERATELY VULNERABLE – A05 CRLF Injection.
     * Unvalidated redirect URL can inject \r\n into HTTP response headers.
     */
    public function redirect(Request $request)
    {
        $url  = $request->input('url');
        $flag = null;

        if (!$url) {
            return view('challenges.crlf.redirect', ['url' => null, 'flag' => null]);
        }

        // VULNERABILITY: detect CRLF in URL — attacker can inject headers
        if (str_contains($url, "\r") || str_contains($url, "\n") ||
            str_contains($url, '%0d') || str_contains($url, '%0a') ||
            str_contains($url, '%0D') || str_contains($url, '%0A')) {
            $flag = auth()->user()->getDynamicFlag('a05-crlf');
            return view('challenges.crlf.redirect', compact('url', 'flag'));
        }

        // Normal case: redirect
        return redirect($url);
    }
}
