<?php

namespace App\Http\Controllers\Challenges;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class RceController extends Controller
{
    /**
     * DELIBERATELY VULNERABLE – A03 Remote Code Execution via eval().
     * User-supplied PHP code is executed directly.
     */
    public function exec(Request $request)
    {
        $code   = $request->input('code', 'phpinfo()');
        $output = null;
        $flag   = null;

        // VULNERABILITY: arbitrary PHP code executed via eval()
        ob_start();
        @eval($code . ';');
        $output = ob_get_clean();

        if (
            str_contains((string)$output, 'uid=') ||
            str_contains((string)$output, 'www-data') ||
            str_contains((string)$output, 'root')
        ) {
            $flag = auth()->user()->getDynamicFlag('a03-rce');
        }

        return view('challenges.rce.exec', compact('code', 'output', 'flag'));
    }
}
