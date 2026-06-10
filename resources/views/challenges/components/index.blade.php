@extends('layouts.app')
@section('title', 'Vulnerable Components — A06')
@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <h4 class="fw-bold mb-2"><i class="bi bi-boxes me-2 text-secondary"></i>A06 — Vulnerable Components Lab</h4>
            <div class="alert alert-info small">
                <strong>Task:</strong> Identify the vulnerable JavaScript library included on this page,
                look up its CVE number, and submit it below.
            </div>

            {{-- VULNERABILITY: old jQuery pinned --}}
            <script src="https://code.jquery.com/jquery-1.11.0.min.js"></script>

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header fw-bold small">HelpDesk Knowledge Base — Article Viewer</div>
                <div class="card-body">
                    <div class="alert alert-secondary small">
                        <strong>Hint:</strong> View the page source (<kbd>Ctrl+U</kbd>) or the Network tab in DevTools.
                        Look for JavaScript library includes with version numbers. What version of jQuery is loaded?
                    </div>
                    <div id="article-content">
                        <h5>How to Reset Your Password</h5>
                        <p class="text-muted">This page uses a pinned jQuery version. Check the source to find it.</p>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-header fw-bold small">Submit CVE Number</div>
                <div class="card-body">
                    @if(session('flag'))
                    <div class="alert alert-success">
                        <strong>Correct!</strong> {{ session('message') }}<br>
                        <strong>Flag:</strong> <code>{{ session('flag') }}</code>
                    </div>
                    @elseif(session('cve_incorrect'))
                    <div class="alert alert-warning small">{{ session('message') }}</div>
                    @endif

                    <form method="POST" action="{{ route('challenges.components.verify') }}">
                        @csrf
                        <div class="input-group">
                            <span class="input-group-text font-monospace small">CVE-</span>
                            <input type="text" name="cve" class="form-control font-monospace"
                                   placeholder="YYYY-NNNNN" required>
                            <button type="submit" class="btn btn-secondary">Submit</button>
                        </div>
                        <div class="form-text">Format: CVE-YYYY-NNNNN (e.g. CVE-2019-11358)</div>
                    </form>
                </div>
            </div>

            <a href="{{ route('challenges.show', 'a06-outdated-component') }}" class="btn btn-sm btn-outline-secondary mt-3">← Back to Challenge</a>
        </div>
    </div>
</div>
@endsection
