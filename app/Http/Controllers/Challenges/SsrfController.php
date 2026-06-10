<?php

namespace App\Http\Controllers\Challenges;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Services\SsrfGuard;

class SsrfController extends Controller
{
    public function __construct(private SsrfGuard $guard) {}

    public function index()
    {
        return view('challenges.ssrf.index');
    }

    /**
     * DELIBERATELY VULNERABLE – A10 SSRF challenge target.
     *
     * This endpoint fetches URLs on behalf of the user. It is intentionally
     * vulnerable to SSRF, but egress is limited to the Docker-internal mock
     * services via the SsrfGuard allowlist.
     *
     * The guard prevents reaching the real internet or real cloud metadata.
     * Only http://internal-api and http://metadata.internal are reachable.
     */
    public function fetch(Request $request)
    {
        $request->validate(['url' => 'required|string|max:500']);

        $url = $request->input('url');
        $response = null;
        $error = null;
        $blocked = false;

        // Check against the allowlist (only mocked internal services allowed)
        if (!$this->guard->isAllowed($url)) {
            $blocked = true;
            $error = 'URL blocked: only internal mock services are reachable from this challenge endpoint. Try: http://internal-api/ or http://metadata.internal/';
        } else {
            try {
                $resp = Http::timeout(5)->get($url);
                $response = $resp->body();
            } catch (\Exception $e) {
                $error = 'Request failed: ' . $e->getMessage();
            }
        }

        return view('challenges.ssrf.index', compact('url', 'response', 'error', 'blocked'));
    }
}
