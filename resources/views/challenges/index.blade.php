@extends('layouts.app')

@section('title', 'Challenges')

@section('content')
<div class="container-fluid px-4 py-4">
    <div class="row">
        <div class="col-lg-2 d-none d-lg-block">
            @include('partials.sidebar')
        </div>
        <div class="col-lg-10">
            <h2 class="fw-bold mb-1">Challenge Browser</h2>
            <p class="text-muted mb-4">9 OWASP Top 10 categories — click a challenge to start</p>

            @foreach($categories as $category)
            <div id="{{ $category->slug }}" class="mb-5">
                <div class="category-header">
                    <span class="owasp-badge">{{ $category->owasp_id }}</span>
                    <i class="bi {{ $category->icon }} fs-5"></i>
                    <div>
                        <div class="fw-bold">{{ $category->name }}</div>
                        <div class="small text-white-50">{{ $category->challenges->count() }} challenge(s)</div>
                    </div>
                </div>

                @php
                    $grouped = $category->challenges->groupBy('difficulty');
                    $difficultyOrder = ['easy' => ['label' => 'Easy', 'color' => 'success'], 'medium' => ['label' => 'Medium', 'color' => 'warning']];
                @endphp

                @foreach($difficultyOrder as $diff => $meta)
                    @if($grouped->has($diff))
                        <div class="d-flex align-items-center gap-2 mb-3 mt-3">
                            <span class="badge bg-{{ $meta['color'] }} px-3 py-2 fs-6">
                                {{ $meta['label'] }}
                            </span>
                            <hr class="flex-grow-1 my-0 opacity-25">
                        </div>
                        <div class="row g-3">
                            @foreach($grouped[$diff] as $challenge)
                            <div class="col-md-6 col-xl-4">
                                <div class="card challenge-card position-relative {{ in_array($challenge->id, $solvedIds) ? 'solved' : '' }}">
                                    @if(in_array($challenge->id, $solvedIds))
                                    <div class="solved-overlay">
                                        <i class="bi bi-check-lg"></i>
                                    </div>
                                    @endif
                                    <div class="card-header bg-{{ $category->color }} bg-opacity-10">
                                        <span class="text-{{ $category->color }} fw-bold small text-uppercase">
                                            <i class="bi {{ $category->icon }} me-1"></i>{{ $category->owasp_id }}
                                        </span>
                                    </div>
                                    <div class="card-body">
                                        <h6 class="card-title fw-bold mb-2">{{ $challenge->title }}</h6>
                                        <p class="card-text text-muted small" style="display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden;">
                                            {{ Str::limit(strip_tags($challenge->scenario), 120) }}
                                        </p>
                                    </div>
                                    <div class="card-footer bg-transparent border-0">
                                        <a href="{{ route('challenges.show', $challenge->slug) }}" class="btn btn-sm {{ in_array($challenge->id, $solvedIds) ? 'btn-success' : 'btn-outline-' . $category->color }} w-100">
                                            @if(in_array($challenge->id, $solvedIds))
                                                <i class="bi bi-check-lg me-1"></i> Review
                                            @else
                                                <i class="bi bi-play-fill me-1"></i> Start Challenge
                                            @endif
                                        </a>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @endif
                @endforeach

                @if($category->challenges->isEmpty())
                <div class="col-12">
                    <p class="text-muted fst-italic">No challenges in this category yet.</p>
                </div>
                @endif
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
