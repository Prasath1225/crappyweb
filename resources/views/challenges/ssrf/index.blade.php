@extends('layouts.app')
@section('title', 'SSRF Lab')
@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <h3 class="fw-bold mb-2"><i class="bi bi-arrow-left-right me-2 text-primary"></i>A10 — SSRF Lab</h3>

            <div class="alert alert-danger small mb-3">
                <strong>⚠ Safety Notice:</strong> This SSRF endpoint can <strong>only</strong> reach
                <code>http://internal-api</code> and <code>http://metadata.internal</code> —
                both are fake Docker containers. It cannot reach the real internet or real cloud metadata.
            </div>

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header fw-bold">URL Preview Fetcher</div>
                <div class="card-body">
                    <a href="{{ route('challenges.show', 'a10-ssrf-basic') }}" class="btn btn-sm btn-outline-primary mb-3">
                        <i class="bi bi-arrow-left me-1"></i>Back to Challenge
                    </a>
                    <p class="text-muted small">Enter a URL to preview its contents. The server will fetch it on your behalf.</p>
                    <form method="POST" action="{{ route('challenges.ssrf.fetch') }}">
                        @csrf
                        <div class="input-group mb-2">
                            <input type="url" name="url" class="form-control font-monospace"
                                   value="{{ $url ?? '' }}"
                                   placeholder="http://internal-api/users">
                            <button type="submit" class="btn btn-primary">Fetch</button>
                        </div>
                        <div class="form-text">Try: <code>http://internal-api/</code> or <code>http://metadata.internal/</code></div>
                    </form>
                </div>
            </div>

            @if(isset($blocked) && $blocked)
            <div class="alert alert-warning">
                <i class="bi bi-shield-exclamation me-2"></i>
                <strong>Blocked:</strong> {{ $error }}
            </div>
            @elseif(isset($error) && $error)
            <div class="alert alert-danger small font-monospace">{{ $error }}</div>
            @endif

            @if(isset($response) && $response)
            <div class="card border-0 shadow-sm">
                <div class="card-header d-flex justify-content-between small fw-bold">
                    <span>Response from: <code>{{ $url }}</code></span>
                    <span class="text-success">SSRF Success</span>
                </div>
                <div class="card-body">
                    <pre class="code-block mb-0">{{ $response }}</pre>
                </div>
            </div>
            @endif

            <div class="card border-0 shadow-sm mt-4">
                <div class="card-body small">
                    <h6 class="fw-bold">Available Internal Mock Services</h6>
                    <table class="table table-sm">
                        <tr><td><code>http://internal-api/</code></td><td>API index</td></tr>
                        <tr><td><code>http://internal-api/users</code></td><td>Internal user list (contains flag)</td></tr>
                        <tr><td><code>http://internal-api/config</code></td><td>Fake configuration</td></tr>
                        <tr><td><code>http://internal-api/health</code></td><td>Health check</td></tr>
                        <tr><td><code>http://metadata.internal/</code></td><td>Simulated cloud IMDS (fake credentials)</td></tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
