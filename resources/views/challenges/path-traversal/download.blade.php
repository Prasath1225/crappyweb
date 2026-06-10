@extends('layouts.app')
@section('title', 'File Fetch — Path Traversal')
@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-9">
            <h3 class="fw-bold mb-2"><i class="bi bi-folder2-open me-2 text-danger"></i>A01 — File Fetch: Path Traversal</h3>
            <div class="alert alert-danger small">
                <strong>⚠ Deliberately Vulnerable:</strong> The <code>file</code> parameter is appended to the base directory without sanitisation.
            </div>
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <a href="{{ route('challenges.show', 'a01-path-traversal') }}" class="btn btn-sm btn-outline-secondary mb-3">
                        <i class="bi bi-arrow-left me-1"></i>Back to Challenge
                    </a>

                    <h5 class="fw-semibold">Download a Challenge File</h5>
                    <p class="text-muted small">Base directory: <code>storage/app/challenge-files/</code></p>

                    <form method="GET" action="{{ route('challenges.path-traversal.download') }}" class="row g-2 mb-3">
                        <div class="col-sm-9">
                            <input type="text" name="file" class="form-control form-control-sm font-monospace"
                                   value="{{ htmlspecialchars($file ?? 'readme.txt') }}" placeholder="readme.txt">
                        </div>
                        <div class="col-sm-3">
                            <button type="submit" class="btn btn-sm btn-primary w-100">Fetch</button>
                        </div>
                    </form>

                    @if(isset($error) && $error)
                        <div class="alert alert-warning small">{{ $error }}</div>
                    @endif

                    @if(isset($content) && $content !== null)
                        <h6 class="fw-semibold mt-3">File Contents:</h6>
                        <pre class="bg-light p-3 rounded border small" style="max-height:300px;overflow:auto;">{{ $content }}</pre>
                    @endif

                    @if(isset($flag) && $flag)
                    <div class="alert alert-success mt-3">
                        <i class="bi bi-trophy-fill me-2"></i><strong>Path traversal confirmed! You escaped the base directory.</strong><br>
                        Your flag: <code class="fs-6">{{ $flag }}</code>
                    </div>
                    @endif

                    <hr class="my-3">
                    <p class="text-muted small"><strong>Hint:</strong> Available files: <code>readme.txt</code>, <code>notes.txt</code>. Try using <code>../</code> sequences to escape.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
