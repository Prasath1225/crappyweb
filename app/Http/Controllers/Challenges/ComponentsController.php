<?php

namespace App\Http\Controllers\Challenges;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ComponentsController extends Controller
{
    public function index()
    {
        return view('challenges.components.index');
    }

    public function verify(Request $request)
    {
        $cve = strtoupper(trim($request->input('cve', '')));
        $validCves = ['CVE-2015-9251', 'CVE-2019-11358', 'CVE-2020-11022', 'CVE-2020-11023'];

        if (in_array($cve, $validCves)) {
            return back()->with('flag', 'CW-A06-CVE-IDENTIFIED-vuln77')
                ->with('cve_correct', true)
                ->with('message', "Correct! {$cve} is indeed a known vulnerability in jQuery 1.11.0.");
        }

        return back()->with('cve_incorrect', true)
            ->with('message', 'Incorrect CVE. Research the jQuery version shown on the page.');
    }
}
