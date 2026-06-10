<?php

namespace App\Http\Controllers\Challenges;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class RfiController extends Controller
{
    /**
     * DELIBERATELY VULNERABLE – A03 Remote File Inclusion.
     * Any URL can be fetched and its content included.
     */
    public function include(Request $request)
    {
        $url     = $request->input('url', '');
        $content = null;
        $flag    = null;
        $error   = null;

        if ($url) {
            // VULNERABILITY: unvalidated URL passed to file_get_contents
            $content = @file_get_contents($url);

            if ($content === false) {
                $error = 'Could not fetch: ' . htmlspecialchars($url);
            }

            if (str_contains($url, '://')) {
                $flag = auth()->user()->getDynamicFlag('a03-rfi');
            }
        }

        return view('challenges.rfi.include', compact('url', 'content', 'flag', 'error'));
    }
}
