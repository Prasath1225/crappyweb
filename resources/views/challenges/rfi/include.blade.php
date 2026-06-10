@extends('layouts.app')
@section('title', 'Remote Pull — RFI')
@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-9">
            <h3 class="fw-bold mb-2"><i class="bi bi-cloud-arrow-down me-2 text-danger"></i>A03 — Remote Pull: Remote File Inclusion</h3>
            <div class="alert alert-danger small">
                <strong>⚠ Deliberately Vulnerable:</strong> The <code>url</code> parameter is passed directly to <code>file_get_contents()</code> and the result is included in the page.
            </div>
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <a href="{{ route('challenges.show', 'a03-rfi') }}" class="btn btn-sm btn-outline-secondary mb-3">
                        <i class="bi bi-arrow-left me-1"></i>Back to Challenge
                    </a>

                    <h5 class="fw-semibold">Remote Content Fetcher</h5>
                    <p class="text-muted small">Enter any URL — the server will fetch it and display the response.</p>

                    <form method="GET" action="{{ route('challenges.rfi.include') }}" class="row g-2 mb-3">
                        <div class="col-sm-9">
                            <input type="text" name="url" class="form-control form-control-sm font-monospace"
                                   value="{{ htmlspecialchars($url ?? '') }}" placeholder="http://internal-api/">
                        </div>
                        <div class="col-sm-3">
                            <button type="submit" class="btn btn-sm btn-primary w-100">Fetch</button>
                        </div>
                    </form>

                    @if(isset($error) && $error)
                        <div class="alert alert-warning small">{{ $error }}</div>
                    @endif

                    @if(isset($content) && $content !== null)
                        <h6 class="fw-semibold mt-3">Fetched Content:</h6>
                        <pre class="bg-light p-3 rounded border small" style="max-height:300px;overflow:auto;">{{ $content }}</pre>
                    @endif

                    @if(isset($flag) && $flag)
                    <div class="alert alert-success mt-3">
                        <i class="bi bi-trophy-fill me-2"></i><strong>RFI confirmed! Server fetched an external URL.</strong><br>
                        Your flag: <code class="fs-6">{{ $flag }}</code>
                    </div>
                    @endif

                    <hr class="my-3">
                    <p class="text-muted small"><strong>Note:</strong> <code>allow_url_include</code> is enabled in this lab environment. Try internal URLs like <code>http://internal-api/</code> or your own server.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
