@extends('layouts.app')
@section('title', 'Template Trap — SSTI')
@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-9">
            <h3 class="fw-bold mb-2"><i class="bi bi-braces me-2 text-danger"></i>A03 — Template Trap: Server-Side Template Injection</h3>
            <div class="alert alert-danger small">
                <strong>⚠ Deliberately Vulnerable:</strong> Content inside <code>{{ }}</code> in your template string is evaluated as PHP code.
            </div>
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <a href="{{ route('challenges.show', 'a03-ssti') }}" class="btn btn-sm btn-outline-secondary mb-3">
                        <i class="bi bi-arrow-left me-1"></i>Back to Challenge
                    </a>

                    <h5 class="fw-semibold">Template Preview</h5>
                    <p class="text-muted small">Type a template string. Expressions inside <code>&#123;&#123; &#125;&#125;</code> will be evaluated.</p>

                    <form method="GET" action="{{ route('challenges.ssti.preview') }}" class="mb-3">
                        <div class="mb-2">
                            <textarea name="template" class="form-control font-monospace" rows="3" placeholder="Hello {{ 1+1 }}">{{ $template ?? 'Hello World' }}</textarea>
                        </div>
                        <button type="submit" class="btn btn-sm btn-primary">Render</button>
                    </form>

                    @if(isset($output) && $output !== null)
                        <h6 class="fw-semibold">Output:</h6>
                        <pre class="bg-light p-3 rounded border small" style="max-height:300px;overflow:auto;">{{ $output }}</pre>
                    @endif

                    @if(isset($flag) && $flag)
                    <div class="alert alert-success mt-3">
                        <i class="bi bi-trophy-fill me-2"></i><strong>RCE via SSTI confirmed!</strong><br>
                        Your flag: <code class="fs-6">{{ $flag }}</code>
                    </div>
                    @endif

                    <hr class="my-3">
                    <p class="text-muted small"><strong>Hint:</strong> Try <code>&#123;&#123; shell_exec('id') &#125;&#125;</code> to confirm OS command execution.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
