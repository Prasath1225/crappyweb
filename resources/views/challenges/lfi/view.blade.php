@extends('layouts.app')
@section('title', 'Article Viewer — LFI')
@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-9">
            <h3 class="fw-bold mb-2"><i class="bi bi-file-earmark-code me-2 text-danger"></i>A03 — Article Viewer: Local File Inclusion</h3>
            <div class="alert alert-danger small">
                <strong>⚠ Deliberately Vulnerable:</strong> The <code>page</code> parameter is passed directly to <code>include()</code> without sanitisation.
            </div>
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <a href="{{ route('challenges.show', 'a03-lfi') }}" class="btn btn-sm btn-outline-secondary mb-3">
                        <i class="bi bi-arrow-left me-1"></i>Back to Challenge
                    </a>

                    <h5 class="fw-semibold">Article Viewer</h5>
                    <p class="text-muted small">Base path: <code>resources/articles/</code> — available articles: <code>welcome</code>, <code>about</code></p>

                    <form method="GET" action="{{ route('challenges.lfi.view') }}" class="row g-2 mb-3">
                        <div class="col-sm-9">
                            <input type="text" name="page" class="form-control form-control-sm font-monospace"
                                   value="{{ htmlspecialchars($page ?? 'welcome') }}" placeholder="welcome">
                        </div>
                        <div class="col-sm-3">
                            <button type="submit" class="btn btn-sm btn-primary w-100">Load</button>
                        </div>
                    </form>

                    @if(isset($error) && $error)
                        <div class="alert alert-warning small">{{ $error }}</div>
                    @endif

                    @if(isset($output) && $output)
                        <h6 class="fw-semibold mt-3">Rendered Article:</h6>
                        <div class="p-3 bg-light border rounded small">{!! $output !!}</div>
                    @endif

                    @if(isset($flag) && $flag)
                    <div class="alert alert-success mt-3">
                        <i class="bi bi-trophy-fill me-2"></i><strong>LFI confirmed! You traversed outside the articles directory.</strong><br>
                        Your flag: <code class="fs-6">{{ $flag }}</code>
                    </div>
                    @endif

                    <hr class="my-3">
                    <p class="text-muted small"><strong>Hint:</strong> Try using <code>../</code> traversal sequences or PHP wrappers like <code>php://filter/read=convert.base64-encode/resource=../routes/web</code>.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
