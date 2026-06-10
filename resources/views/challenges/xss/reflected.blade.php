@extends('layouts.app')
@section('title', 'XSS — Reflected Search')
@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <h3 class="fw-bold mb-2"><i class="bi bi-terminal me-2 text-danger"></i>A03 — Reflected XSS Lab</h3>
            <div class="alert alert-danger small">
                <strong>⚠ Deliberately Vulnerable:</strong> The search query is reflected into the page without HTML encoding.
            </div>

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <a href="{{ route('challenges.show', 'a03-xss-reflected') }}" class="btn btn-sm btn-outline-danger mb-3">
                        <i class="bi bi-arrow-left me-1"></i>Back to Challenge
                    </a>
                    <h5 class="fw-bold">Knowledge Base Search</h5>
                    <form method="GET">
                        <div class="input-group">
                            <input type="text" name="q" class="form-control" value="{{ $query }}" placeholder="Search articles…">
                            <button type="submit" class="btn btn-danger">Search</button>
                        </div>
                    </form>

                    @if($query)
                    <div class="mt-3 p-3 bg-light rounded">
                        {{-- VULNERABILITY: $query rendered unescaped --}}
                        <p>You searched for: {!! $query !!}</p>
                        <p class="text-muted small">No results found for "{!! $query !!}"</p>
                    </div>
                    @endif

                    {{-- Hidden flag — readable via XSS --}}
                    <span id="xss-flag" data-flag="{{ auth()->user()->getDynamicFlag('a03-xss-reflected') }}" style="display:none"></span>
                    <div class="mt-3 p-2 bg-dark text-success rounded small font-monospace">
                        <div class="text-muted mb-1"># Payload to reveal your flag:</div>
                        <code>&lt;script&gt;alert(document.getElementById('xss-flag').dataset.flag)&lt;/script&gt;</code>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
