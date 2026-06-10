@extends('layouts.app')
@section('title', 'Code Runner — RCE')
@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-9">
            <h3 class="fw-bold mb-2"><i class="bi bi-terminal-fill me-2 text-danger"></i>A03 — Code Runner: Remote Code Execution via eval()</h3>
            <div class="alert alert-danger small">
                <strong>⚠ Deliberately Vulnerable:</strong> The <code>code</code> parameter is passed directly to <code>eval()</code>. Any PHP code you submit is executed on the server.
            </div>
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <a href="{{ route('challenges.show', 'a03-rce') }}" class="btn btn-sm btn-outline-secondary mb-3">
                        <i class="bi bi-arrow-left me-1"></i>Back to Challenge
                    </a>

                    <h5 class="fw-semibold">PHP Code Runner</h5>
                    <p class="text-muted small">Enter PHP code to execute (without opening <code>&lt;?php</code> tag). Flag unlocks when output contains OS identity.</p>

                    <form method="GET" action="{{ route('challenges.rce.exec') }}" class="mb-3">
                        <div class="mb-2">
                            <textarea name="code" class="form-control font-monospace" rows="3" placeholder="phpinfo()">{{ $code ?? 'phpinfo()' }}</textarea>
                        </div>
                        <button type="submit" class="btn btn-sm btn-primary">Execute</button>
                    </form>

                    @if(isset($output) && $output !== null)
                        <h6 class="fw-semibold mt-3">Output:</h6>
                        <pre class="bg-dark text-light p-3 rounded small" style="max-height:400px;overflow:auto;">{{ $output }}</pre>
                    @endif

                    @if(isset($flag) && $flag)
                    <div class="alert alert-success mt-3">
                        <i class="bi bi-trophy-fill me-2"></i><strong>RCE confirmed! OS identity detected in output.</strong><br>
                        Your flag: <code class="fs-6">{{ $flag }}</code>
                    </div>
                    @endif

                    <hr class="my-3">
                    <p class="text-muted small"><strong>Hint:</strong> Try <code>echo shell_exec('id')</code> or <code>system('id')</code> to get the flag.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
