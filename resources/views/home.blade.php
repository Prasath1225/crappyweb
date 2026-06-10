@extends('layouts.app')

@section('title', 'CrappyWeb')

@section('content')
{{-- Hero section --}}
<div class="py-5" style="background: linear-gradient(135deg, #1a1a2e, #16213e);">
    <div class="container text-center text-white">
        <div class="mb-3">
            <i class="bi bi-bug-fill text-danger" style="font-size: 4rem;"></i>
        </div>
        <h1 class="display-4 fw-bold">CrappyWeb</h1>
        <p class="lead text-light mb-4">Learn. Break. Secure.</p>
        <p class="text-secondary col-md-8 mx-auto">
            A self-hosted, deliberately vulnerable cybersecurity practice lab covering all
            <strong class="text-light">9 OWASP Top 10 categories</strong> — with guided investigation,
            teaching content, VAPT methodology, and remediation for every challenge.
        </p>
        <div class="mt-4 d-flex justify-content-center gap-3 flex-wrap">
            @auth
                <a href="{{ route('challenges.index') }}" class="btn btn-danger btn-lg px-4">
                    <i class="bi bi-play-fill me-1"></i> Start Hacking
                </a>
                <a href="{{ route('dashboard') }}" class="btn btn-outline-light btn-lg px-4">
                    <i class="bi bi-speedometer2 me-1"></i> Dashboard
                </a>
            @else
                <a href="{{ route('register') }}" class="btn btn-danger btn-lg px-4">
                    <i class="bi bi-person-plus me-1"></i> Get Started
                </a>
                <a href="{{ route('login') }}" class="btn btn-outline-light btn-lg px-4">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Sign In
                </a>
            @endauth
        </div>
    </div>
</div>

{{-- Safety notice --}}
<div class="container my-4">
    <div class="alert alert-danger border-danger d-flex align-items-start gap-3" role="alert">
        <i class="bi bi-exclamation-triangle-fill fs-4 flex-shrink-0 mt-1"></i>
        <div>
            <strong>⚠ Safety Notice — Local Use Only</strong><br>
            <strong>CrappyWeb must NEVER be exposed to the public internet or deployed on a shared/production network.</strong>
            Run it exclusively on your local machine or a completely isolated lab environment.
            It contains intentionally exploitable vulnerabilities designed for authorized training only.
        </div>
    </div>
</div>

{{-- Features --}}
<div class="container my-5">
    <div class="row g-4">
        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body text-center p-4">
                    <i class="bi bi-journal-text text-primary fs-1 mb-3 d-block"></i>
                    <h5 class="fw-bold">Deep Teaching Content</h5>
                    <p class="text-muted">Every challenge includes vulnerability overview, business impact, VAPT methodology, evidence collection, and remediation code samples.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body text-center p-4">
                    <i class="bi bi-building text-success fs-1 mb-3 d-block"></i>
                    <h5 class="fw-bold">Realistic Portal Context</h5>
                    <p class="text-muted">All vulnerabilities live inside a coherent HelpDesk support portal — so practice feels like a real pentest engagement, not isolated toy forms.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body text-center p-4">
                    <i class="bi bi-sliders text-warning fs-1 mb-3 d-block"></i>
                    <h5 class="fw-bold">Difficulty Levels</h5>
                    <p class="text-muted">Low / Medium / High security levels per challenge — progressively stronger defenses so you learn why each defense works.</p>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- OWASP Categories --}}
<div class="container my-5">
    <h2 class="fw-bold mb-4 text-center">9 OWASP Top 10 Categories</h2>
    <div class="row g-3">
        @foreach($categories as $cat)
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100 vuln-card">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <span class="badge bg-{{ $cat->color }}">{{ $cat->owasp_id }}</span>
                        <i class="bi {{ $cat->icon }} text-{{ $cat->color }}"></i>
                        <strong class="small">{{ $cat->name }}</strong>
                    </div>
                    <p class="text-muted small mb-2" style="display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden;">{{ $cat->description }}</p>
                    <div class="text-muted small">
                        <i class="bi bi-puzzle me-1"></i>{{ $cat->challenges->count() }} challenge(s)
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>

{{-- Quick Start --}}
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h4 class="fw-bold mb-3"><i class="bi bi-terminal me-2 text-success"></i>Quick Start (2 minutes)</h4>
                    <div class="code-block">
<pre class="text-white mb-0">git clone https://github.com/your-org/crappyweb.git
cd crappyweb
cp .env.example .env
docker compose up --build</pre>
                    </div>
                    <p class="text-muted mt-3 mb-0">
                        Then open <strong>http://localhost:8080</strong> in your browser.
                        The lab seeds automatically on first start.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
