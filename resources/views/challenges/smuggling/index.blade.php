@extends('layouts.app')
@section('title', 'Tunnel Vision — HTTP Request Smuggling')
@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-9">
            <h3 class="fw-bold mb-2"><i class="bi bi-arrow-left-right me-2 text-danger"></i>A05 — Tunnel Vision: HTTP Request Smuggling</h3>
            <div class="alert alert-info small">
                <strong>Educational Challenge:</strong> This page explains HTTP Request Smuggling. No live exploit is required — read the page source carefully.
            </div>
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <a href="{{ route('challenges.show', 'a05-smuggling') }}" class="btn btn-sm btn-outline-secondary mb-3">
                        <i class="bi bi-arrow-left me-1"></i>Back to Challenge
                    </a>

                    <h5 class="fw-semibold">What is HTTP Request Smuggling?</h5>
                    <p class="text-muted">HTTP Request Smuggling exploits discrepancies in how front-end (load balancer / reverse proxy) and back-end servers parse HTTP request boundaries — specifically the <strong>Content-Length</strong> and <strong>Transfer-Encoding</strong> headers.</p>

                    <h6 class="fw-semibold mt-4">CL.TE Attack (Content-Length vs Transfer-Encoding)</h6>
                    <p class="text-muted small">The front-end uses <code>Content-Length</code> to determine where the request ends. The back-end uses <code>Transfer-Encoding: chunked</code>. An attacker crafts a request whose CL and TE values disagree, leaving a "smuggled" prefix in the back-end's TCP connection buffer that poisons the next request.</p>

                    <h6 class="fw-semibold mt-4">Example HTTP Transcript</h6>
                    <p class="text-muted small">Study the raw HTTP transcript below. Front-end strips the <code>Transfer-Encoding</code> header; back-end processes the chunked body and finds a leftover prefix.</p>

                    <!-- flag: CW-SMUGGLING-CLTE-FOUND -->
                    <pre class="bg-dark text-light p-3 rounded small">POST / HTTP/1.1
Host: vulnerable.example.com
Content-Length: 49
Transfer-Encoding: chunked

e
SMUGGLED-PREFIX
0

GET /admin HTTP/1.1
X-Ignore: X</pre>

                    <p class="text-muted small mt-3">The back-end sees the chunk <code>SMUGGLED-PREFIX</code> plus the extra <code>GET /admin</code> request, which is prepended to the NEXT legitimate request — effectively hijacking it.</p>

                    <h6 class="fw-semibold mt-4">Impact</h6>
                    <ul class="text-muted small">
                        <li>Bypass front-end security controls (WAF, auth checks)</li>
                        <li>Capture other users' requests (steal credentials / session tokens)</li>
                        <li>Cache poisoning via smuggled responses</li>
                        <li>Reflected XSS amplification</li>
                    </ul>

                    <h6 class="fw-semibold mt-4">Detection</h6>
                    <ul class="text-muted small">
                        <li>Use Burp Suite's HTTP Request Smuggler extension</li>
                        <li>Send a CL.TE probe — observe timing differences</li>
                        <li>Check server logs for split / mangled requests</li>
                    </ul>

                    <div class="alert alert-warning small mt-4">
                        <i class="bi bi-lightbulb me-1"></i>
                        <strong>Flag location hint:</strong> The flag is hidden somewhere on this page. View the HTML source (<kbd>Ctrl+U</kbd> / <kbd>Cmd+U</kbd>) and look carefully at the HTTP transcript section.
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
