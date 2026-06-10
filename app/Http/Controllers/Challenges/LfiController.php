<?php

namespace App\Http\Controllers\Challenges;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class LfiController extends Controller
{
    /**
     * DELIBERATELY VULNERABLE – A03 Local File Inclusion.
     * User-supplied page name is passed directly to include().
     */
    public function view(Request $request)
    {
        $page   = $request->input('page', 'welcome');
        $flag   = null;
        $output = null;
        $error  = null;

        // VULNERABILITY: no sanitisation — directory traversal + wrapper abuse possible
        ob_start();
        @include(resource_path('articles/' . $page));
        $output = ob_get_clean();

        if (
            str_contains($page, '..') ||
            str_contains($page, 'php://') ||
            str_contains($page, 'data:') ||
            str_contains($page, 'file://')
        ) {
            $flag = auth()->user()->getDynamicFlag('a03-lfi');
        }

        if ($output === '' || $output === false) {
            $error = 'Page not found or empty.';
            $output = null;
        }

        return view('challenges.lfi.view', compact('page', 'output', 'flag', 'error'));
    }
}
