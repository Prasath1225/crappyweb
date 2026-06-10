<?php

namespace App\Http\Controllers\Challenges;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class InjectionController extends Controller
{
    /**
     * DELIBERATELY VULNERABLE – A03 Command Injection challenge.
     * HelpDesk "Network Diagnostics" tool — host parameter injected into shell command.
     */
    public function ping(Request $request)
    {
        $host = $request->input('host', '');
        $output = null;
        $flag = null;

        if ($host !== '') {
            // VULNERABILITY: user input appended directly to shell command
            $output = shell_exec("ping -c 2 {$host} 2>&1");

            // Detect successful OS command injection
            if ($output && preg_match('/uid=\d+|root:x:|total \d+\n|Linux/m', $output)) {
                $flag = auth()->user()->getDynamicFlag('a03-cmd-injection');
            }
        }

        return view('challenges.cmd.ping', compact('host', 'output', 'flag'));
    }
}
