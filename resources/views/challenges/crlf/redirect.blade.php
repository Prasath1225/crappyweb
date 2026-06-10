@extends('layouts.app')
@section('title', 'Header Hijack — CRLF Injection')
@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-9">
            <h3 class="fw-bold mb-2"><i class="bi bi-signpost-split me-2 text-danger"></i>A05 — Header Hijack: CRLF Injection</h3>
            <div class="alert alert-danger small">
                <strong>⚠ Deliberately Vulnerable:</strong> The redirect URL is not stripped of carriage-return / line-feed characters, allowing injection of arbitrary HTTP response headers.
            </div>
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <a href="{{ route('challenges.show', 'a05-crlf') }}" class="btn btn-sm btn-outline-secondary mb-3">
                        <i class="bi bi-arrow-left me-1"></i>Back to Challenge
                    </a>

                    <h5 class="fw-semibold">Redirect Service</h5>
                    <p class="text-muted small">Enter a URL to redirect to. The server uses the raw value in a <code>Location:</code> header.</p>

                    <form method="GET" action="{{ route('challenges.crlf.redirect') }}" class="row g-2 mb-3">
                        <div class="col-sm-9">
                            <input type="text" name="url" class="form-control form-control-sm font-monospace"
                                   value="{{ htmlspecialchars($url ?? '') }}" placeholder="https://owasp.org">
                        </div>
                        <div class="col-sm-3">
                            <button type="submit" class="btn btn-sm btn-primary w-100">Redirect</button>
                        </div>
                    </form>

                    @if(isset($flag) && $flag)
                    <div class="alert alert-success mt-3">
                        <i class="bi bi-trophy-fill me-2"></i><strong>CRLF injection detected! Header splitting confirmed.</strong><br>
                        Your flag: <code class="fs-6">{{ $flag }}</code>
                    </div>
                    @endif

                    <hr class="my-3">
                    <h6 class="fw-semibold text-warning"><i class="bi bi-info-circle me-1"></i>How CRLF Header Injection Works</h6>
                    <p class="text-muted small">HTTP headers are separated by <code>\r\n</code> (CRLF). If a redirect URL contains <code>%0d%0a</code>, an attacker can inject additional headers or even split the HTTP response body.</p>
                    <p class="text-muted small"><strong>Example payload:</strong> <code>https://owasp.org%0d%0aX-Injected: evil</code></p>
                    <p class="text-muted small"><strong>Hint:</strong> Append <code>%0d%0a</code> to any URL and submit it using the form above or directly via the URL bar.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
