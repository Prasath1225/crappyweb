<?php

namespace App\Http\Controllers\Challenges;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SstiController extends Controller
{
    /**
     * DELIBERATELY VULNERABLE – A03 Server-Side Template Injection.
     * User-supplied template string is evaluated via eval() inside preg_replace_callback.
     */
    public function preview(Request $request)
    {
        $template = $request->input('template', 'Hello World');
        $flag     = null;
        $output   = null;

        // VULNERABILITY: arbitrary PHP expressions inside {{ }} are eval()'d
        $output = preg_replace_callback(
            '/\{\{(.+?)\}\}/s',
            function ($m) {
                $result = @eval('return (' . trim($m[1]) . ');');
                return $result ?? '';
            },
            $template
        );

        if ($output !== null && (
            str_contains((string)$output, 'uid=') ||
            str_contains((string)$output, 'www-data') ||
            str_contains((string)$output, 'root')
        )) {
            $flag = auth()->user()->getDynamicFlag('a03-ssti');
        }

        return view('challenges.ssti.preview', compact('template', 'output', 'flag'));
    }
}
