<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'CrappyWeb') – Cybersecurity Practice Lab</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

{{-- ═══════════════════════════════════════════════════════
     SAFETY BANNER — always visible
     ═══════════════════════════════════════════════════════ --}}
<div class="safety-banner py-1 text-center">
    <i class="bi bi-shield-exclamation me-1"></i>
    <strong>CrappyWeb contains intentionally vulnerable applications designed exclusively for educational and authorized cybersecurity training purposes. Do not deploy on a public or production network.</strong>
    <i class="bi bi-shield-exclamation ms-1"></i>
</div>

{{-- ── Navbar ─────────────────────────────────────────── --}}
<nav class="navbar navbar-expand-lg navbar-dark navbar-cw">
    <div class="container-fluid px-4">
        <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('home') }}">
            <i class="bi bi-bug-fill fs-4 text-danger"></i>
            <span class="brand-name">Crappy<span>Web</span></span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarMain">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a>
                </li>
                @auth
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('challenges.*') ? 'active' : '' }}" href="{{ route('challenges.index') }}">Challenges</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('tickets.*') ? 'active' : '' }}" href="{{ route('tickets.index') }}">HelpDesk</a>
                </li>
                @endauth
            </ul>
            <ul class="navbar-nav">
                @auth
                    @if(auth()->user()->hasRole('admin'))
                    <li class="nav-item">
                        <a class="nav-link text-warning" href="{{ route('admin.dashboard') }}"><i class="bi bi-gear-fill me-1"></i>Admin</a>
                    </li>
                    @endif
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle me-1"></i>{{ auth()->user()->name }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="{{ route('profile.show') }}"><i class="bi bi-person me-2"></i>Profile</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i>Logout</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @else
                    <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Login</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('register') }}">Register</a></li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

{{-- ── Flash messages ──────────────────────────────────── --}}
@if(session('status') || session('flag_correct') || session('flag_incorrect'))
<div class="container-fluid px-4 pt-3">
    @if(session('status'))
        <div class="alert alert-info alert-dismissible auto-dismiss fade show" role="alert">
            <i class="bi bi-info-circle me-2"></i>{{ session('status') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('flag_correct'))
        <div class="alert alert-success alert-dismissible auto-dismiss fade show" role="alert">
            <i class="bi bi-trophy-fill me-2"></i>{{ session('flag_message') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('flag_incorrect'))
        <div class="alert alert-warning alert-dismissible auto-dismiss fade show" role="alert">
            <i class="bi bi-exclamation-triangle me-2"></i>{{ session('flag_message') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
</div>
@endif

{{-- ── Main content ─────────────────────────────────────── --}}
<main>
    @yield('content')
</main>

{{-- ── Footer ───────────────────────────────────────────── --}}
<footer class="py-4 mt-5 border-top bg-dark text-light">
    <div class="container-fluid px-4">
        <div class="row align-items-center">
            <div class="col-md-6">
                <strong class="text-danger"><i class="bi bi-bug-fill me-1"></i>CrappyWeb</strong>
                <span class="text-muted ms-2">Cybersecurity Practice Lab</span>
                <div class="text-muted small mt-1">MIT License — For local/isolated use only</div>
            </div>
            <div class="col-md-6 text-md-end">
                <a href="https://owasp.org/www-project-top-ten/" target="_blank" rel="noopener" class="text-muted small me-3">OWASP Top 10</a>
                <a href="https://cwe.mitre.org/" target="_blank" rel="noopener" class="text-muted small me-3">CWE</a>
                <a href="https://portswigger.net/web-security" target="_blank" rel="noopener" class="text-muted small">PortSwigger Academy</a>
            </div>
        </div>
    </div>
</footer>

</body>
</html>
