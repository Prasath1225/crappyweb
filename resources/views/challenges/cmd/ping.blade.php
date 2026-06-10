@extends('layouts.app')
@section('title', 'Network Diagnostics — Command Injection')
@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <h3 class="fw-bold mb-2"><i class="bi bi-terminal me-2 text-danger"></i>A03 — Command Injection Lab</h3>
            <div class="alert alert-danger small">
                <strong>⚠ Deliberately Vulnerable:</strong> The host field is passed directly to a shell command without sanitisation.
            </div>

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <a href="{{ route('challenges.show', 'a03-cmd-injection') }}" class="btn btn-sm btn-outline-danger mb-3">
                        <i class="bi bi-arrow-left me-1"></i>Back to Challenge
                    </a>

                    <h5 class="fw-bold"><i class="bi bi-wifi me-2"></i>HelpDesk Network Diagnostics</h5>
                    <p class="text-muted small">Enter a hostname or IP address to check connectivity from the server.</p>

                    <form method="GET">
                        <div class="input-group">
                            <span class="input-group-text bg-dark text-light font-monospace">ping -c 2</span>
                            <input type="text" name="host" class="form-control font-monospace"
                                   value="{{ htmlspecialchars($host) }}"
                                   placeholder="8.8.8.8 or helpdesk.local">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-play-fill me-1"></i>Run
                            </button>
                        </div>
                    </form>

                    @if($output !== null)
                    <div class="mt-3">
                        <h6 class="fw-bold text-muted">Output:</h6>
                        <pre class="bg-dark text-success p-3 rounded small font-monospace" style="white-space: pre-wrap; word-break: break-all;">{{ $output ?: '(no output)' }}</pre>
                    </div>
                    @endif

                    @if($flag)
                    <div class="alert alert-success mt-3">
                        <i class="bi bi-trophy-fill me-2"></i><strong>Command injection confirmed!</strong><br>
                        Your flag: <code class="fs-6">{{ $flag }}</code>
                        <div class="small text-muted mt-1">Copy this and submit it on the challenge page.</div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
