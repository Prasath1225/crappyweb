@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="container-fluid px-4 py-4">
    <div class="row">
        {{-- Sidebar --}}
        <div class="col-lg-2 d-none d-lg-block">
            @include('partials.sidebar')
        </div>

        {{-- Main --}}
        <div class="col-lg-10">
            <h2 class="fw-bold mb-1">Dashboard</h2>
            <p class="text-muted mb-4">Welcome back, <strong>{{ auth()->user()->name }}</strong></p>

            {{-- Summary stats --}}
            <div class="row g-3 mb-4">
                <div class="col-sm-4">
                    <div class="card border-0 shadow-sm text-center p-3">
                        <div class="display-6 fw-bold text-primary">{{ $totalChallenges }}</div>
                        <div class="text-muted small">Total Challenges</div>
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="card border-0 shadow-sm text-center p-3">
                        <div class="display-6 fw-bold text-success">{{ $solvedCount }}</div>
                        <div class="text-muted small">Solved</div>
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="card border-0 shadow-sm text-center p-3">
                        <div class="display-6 fw-bold text-secondary">{{ $totalChallenges - $solvedCount }}</div>
                        <div class="text-muted small">Remaining</div>
                    </div>
                </div>
            </div>

            {{-- Per-category progress --}}
            <h5 class="fw-bold mb-3">Progress by Category</h5>
            <div class="row g-3">
                @foreach($categoryProgress as $item)
                <div class="col-md-6 col-xl-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body p-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="flex-shrink-0">
                                    <canvas class="progress-chart"
                                            width="60" height="60"
                                            data-solved="{{ $item['solved'] }}"
                                            data-total="{{ $item['total'] }}"></canvas>
                                </div>
                                <div class="flex-grow-1 min-width-0">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <span class="badge bg-{{ $item['category']->color }} mb-1">{{ $item['category']->owasp_id }}</span>
                                            <div class="fw-semibold small text-truncate">{{ $item['category']->name }}</div>
                                        </div>
                                        <div class="text-end ms-2">
                                            <div class="fw-bold text-success">{{ $item['percent'] }}%</div>
                                            <div class="text-muted small">{{ $item['solved'] }}/{{ $item['total'] }}</div>
                                        </div>
                                    </div>
                                    <div class="progress mt-2" style="height: 6px;">
                                        <div class="progress-bar bg-success" style="width: {{ $item['percent'] }}%"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer bg-transparent border-0 pt-0 pb-2 px-3">
                            <a href="{{ route('challenges.index') }}#{{ $item['category']->slug }}" class="btn btn-sm btn-outline-secondary">
                                View Challenges <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            {{-- Quick links --}}
            <div class="row g-3 mt-2">
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-3">
                            <h6 class="fw-bold mb-2"><i class="bi bi-ticket-detailed me-2 text-primary"></i>HelpDesk Portal</h6>
                            <p class="text-muted small mb-2">The fictional support system where most vulnerabilities live. Start here for IDOR, SQLi, XSS, and more.</p>
                            <a href="{{ route('tickets.index') }}" class="btn btn-sm btn-primary">Open HelpDesk</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-3">
                            <h6 class="fw-bold mb-2"><i class="bi bi-puzzle me-2 text-danger"></i>All Challenges</h6>
                            <p class="text-muted small mb-2">Browse all 9 OWASP categories with their challenges, difficulty levels, and solved status.</p>
                            <a href="{{ route('challenges.index') }}" class="btn btn-sm btn-danger">Browse Challenges</a>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
