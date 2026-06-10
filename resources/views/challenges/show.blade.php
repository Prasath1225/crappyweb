@extends('layouts.app')

@section('title', $challenge->title)

@section('content')
<div class="container-fluid px-4 py-4">
    <div class="row">
        {{-- Left sidebar --}}
        <div class="col-lg-2 d-none d-lg-block">
            @include('partials.sidebar')
        </div>

        {{-- Main content --}}
        <div class="col-lg-8">

            {{-- Header --}}
            <nav aria-label="breadcrumb" class="mb-3">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('challenges.index') }}">Challenges</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('challenges.index') }}#{{ $challenge->category->slug }}">{{ $challenge->category->owasp_id }}</a></li>
                    <li class="breadcrumb-item active">{{ $challenge->title }}</li>
                </ol>
            </nav>

            <div class="d-flex align-items-start gap-3 mb-4 flex-wrap">
                <div>
                    <span class="badge bg-{{ $challenge->category->color }} me-2">{{ $challenge->category->owasp_id }}</span>
                    <span class="badge badge-{{ $challenge->difficulty }}">{{ ucfirst($challenge->difficulty) }}</span>
                    @if($isSolved)
                        <span class="badge bg-success ms-2"><i class="bi bi-check-lg me-1"></i>Solved</span>
                    @endif
                </div>
                <h2 class="fw-bold mb-0">{{ $challenge->title }}</h2>
            </div>


            {{-- ══════════════════════════════════════════════════════════
                 § 1 LEARN – Vulnerability overview
                 ══════════════════════════════════════════════════════════ --}}
            <div class="challenge-section section-learn">
                <h4><i class="bi bi-book me-2 text-info"></i>1. Learn — Vulnerability Overview</h4>
                <div class="prose">
                    {!! Str::markdown($challenge->learn_content ?? '') !!}
                </div>
            </div>

            {{-- § 2 WHY TEST THIS --}}
            <div class="challenge-section section-why">
                <h4><i class="bi bi-question-circle me-2 text-purple"></i>2. Why Am I Testing This?</h4>
                <div class="prose">
                    {!! Str::markdown($challenge->why_test_content ?? '') !!}
                </div>
            </div>

            {{-- § 3 SCENARIO --}}
            <div class="challenge-section section-scenario">
                <h4><i class="bi bi-map me-2 text-warning"></i>3. Scenario</h4>
                <div class="card bg-light border-0 p-3">
                    {!! Str::markdown($challenge->scenario ?? '') !!}
                </div>
            </div>

            {{-- § 4 INVESTIGATION GUIDE --}}
            <div class="challenge-section section-guide">
                <h4><i class="bi bi-compass me-2 text-primary"></i>4. Investigation Guide</h4>

                @include('challenges.partials.investigation-guide', ['challenge' => $challenge, 'securityLevel' => $securityLevel])
            </div>

            {{-- § 5 FLAG CHECK --}}
            <div class="challenge-section">
                <h4><i class="bi bi-flag me-2 text-success"></i>5. Flag Check</h4>
                <div class="flag-submit-area {{ $isSolved ? 'solved' : '' }}">
                    @if($isSolved)
                        <div class="text-success fw-bold mb-2">
                            <i class="bi bi-trophy-fill me-2"></i>Challenge solved!
                        </div>
                        <div class="d-flex align-items-center gap-3 mt-2">
                            <span class="text-muted small">Want to try again?</span>
                            <form method="POST" action="{{ route('challenges.reset', $challenge->slug) }}"
                                  onsubmit="return confirm('Reset your progress for this challenge?')">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-warning">
                                    <i class="bi bi-arrow-counterclockwise me-1"></i>Reset &amp; Retry
                                </button>
                            </form>
                        </div>
                    @else
                    <form method="POST" action="{{ route('challenges.flag', $challenge->slug) }}" class="mt-3">
                        @csrf
                        <div class="input-group">
                            <span class="input-group-text bg-dark text-light"><i class="bi bi-key-fill"></i></span>
                            <input type="text" name="flag" class="form-control font-monospace"
                                   placeholder="CW-XXXX-YYYY-ZZZZ">
                            <button type="submit" class="btn btn-success">
                                Submit Flag
                            </button>
                        </div>
                        <div class="form-text">This is a self-check only — it confirms you found the flag but does not affect any scoring.</div>
                    </form>
                    @endif

                    {{-- Walkthrough toggle --}}
                    <div class="mt-3">
                        <button class="btn btn-sm btn-outline-secondary" type="button" data-bs-toggle="collapse" data-bs-target="#walkthrough">
                            <i class="bi bi-eye me-1"></i> Reveal Walkthrough / Solution
                        </button>
                        <div class="collapse mt-2" id="walkthrough">
                            <div class="alert alert-secondary mb-0">
                                <strong>Solution Flag:</strong>
                                <code class="ms-2">{{ $flag }}</code>
                                <div class="mt-2 text-muted small">
                                    The step-by-step solution is embedded in the Hint Tier 3 above.
                                    Try solving it yourself first — refer here only if stuck.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- § 6 EXPLANATION (gated until solved) --}}
            <div class="challenge-section section-explanation">
                <h4>
                    <i class="bi bi-mortarboard me-2 text-danger"></i>6. Explanation
                    @if(!$isSolved)
                        <span class="badge bg-secondary ms-2"><i class="bi bi-lock me-1"></i>Unlocked after solving</span>
                    @endif
                </h4>

                @if($isSolved && $challenge->explanation)
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="card border-danger border-opacity-25 h-100">
                                <div class="card-header bg-danger bg-opacity-10 text-danger fw-bold small">Root Cause</div>
                                <div class="card-body small">{{ $challenge->explanation->root_cause }}</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card border-warning border-opacity-25 h-100">
                                <div class="card-header bg-warning bg-opacity-10 text-warning fw-bold small">Business Impact</div>
                                <div class="card-body small">{{ $challenge->explanation->impact }}</div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="card border-info border-opacity-25">
                                <div class="card-header bg-info bg-opacity-10 text-info fw-bold small">Technical Detail</div>
                                <div class="card-body small">{!! Str::markdown($challenge->explanation->technical_detail ?? '') !!}</div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="card border-secondary border-opacity-25">
                                <div class="card-header fw-bold small">Detection Methodology</div>
                                <div class="card-body small">{{ $challenge->explanation->detection_methodology }}</div>
                            </div>
                        </div>
                    </div>
                @elseif(!$isSolved)
                    <div class="alert alert-secondary">
                        <i class="bi bi-lock me-2"></i>Submit the correct flag to unlock the explanation.
                    </div>
                @endif
            </div>

            {{-- § 7 VAPT METHODOLOGY --}}
            <div class="challenge-section section-vapt">
                <h4><i class="bi bi-diagram-3 me-2 text-teal"></i>7. VAPT Methodology</h4>
                <div class="prose">
                    {!! Str::markdown($challenge->vapt_methodology ?? '') !!}
                </div>
            </div>

            {{-- § 8 EVIDENCE COLLECTION --}}
            <div class="challenge-section section-evidence">
                <h4><i class="bi bi-camera me-2 text-secondary"></i>8. Evidence Collection Guidance</h4>
                <div class="prose">
                    {!! Str::markdown($challenge->evidence_guidance ?? '') !!}
                </div>
            </div>

            {{-- § 9 REMEDIATION --}}
            <div class="challenge-section section-remediation">
                <h4><i class="bi bi-bandaid me-2 text-success"></i>9. Remediation</h4>

                @if($challenge->remediation)
                <div class="row g-3">
                    <div class="col-md-6">
                        <h6 class="text-danger fw-bold"><i class="bi bi-x-circle me-1"></i>Vulnerable Code</h6>
                        <div class="code-block">
                            <pre class="mb-0">{{ $challenge->remediation->vulnerable_code }}</pre>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-success fw-bold"><i class="bi bi-check-circle me-1"></i>Secure Code</h6>
                        <div class="code-block">
                            <pre class="mb-0">{{ $challenge->remediation->secure_code }}</pre>
                        </div>
                    </div>
                    <div class="col-12">
                        <h6 class="fw-bold"><i class="bi bi-shield-check me-1 text-success"></i>Secure Coding Practices</h6>
                        <div class="prose">
                            {!! Str::markdown($challenge->remediation->secure_practices ?? '') !!}
                        </div>
                    </div>
                </div>
                @endif
            </div>

            {{-- External references --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <h6 class="fw-bold mb-3"><i class="bi bi-link-45deg me-1"></i>Further Reading</h6>
                    <div class="d-flex flex-wrap gap-2">
                        @if($challenge->owasp_cheatsheet_url)
                        <a href="{{ $challenge->owasp_cheatsheet_url }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-dark">
                            <i class="bi bi-shield-check me-1"></i>OWASP Cheat Sheet
                        </a>
                        @endif
                        @if($challenge->cwe_url)
                        <a href="{{ $challenge->cwe_url }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-secondary">
                            <i class="bi bi-journal-code me-1"></i>CWE Entry
                        </a>
                        @endif
                        @if($challenge->portswigger_url)
                        <a href="{{ $challenge->portswigger_url }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-mortarboard me-1"></i>PortSwigger Academy
                        </a>
                        @endif
                    </div>
                </div>
            </div>


        </div>

        {{-- Right panel – quick nav --}}
        <div class="col-lg-2 d-none d-lg-block">
            <div class="sticky-top" style="top: 80px;">
                <div class="card border-0 shadow-sm">
                    <div class="card-header fw-bold small">On This Page</div>
                    <div class="card-body p-0">
                        <ul class="list-unstyled mb-0 small">
                            @foreach([
                                ['icon'=>'bi-book','label'=>'1. Learn'],
                                ['icon'=>'bi-question-circle','label'=>'2. Why Test'],
                                ['icon'=>'bi-map','label'=>'3. Scenario'],
                                ['icon'=>'bi-compass','label'=>'4. Guide'],
                                ['icon'=>'bi-flag','label'=>'5. Flag Check'],
                                ['icon'=>'bi-mortarboard','label'=>'6. Explanation'],
                                ['icon'=>'bi-diagram-3','label'=>'7. VAPT'],
                                ['icon'=>'bi-camera','label'=>'8. Evidence'],
                                ['icon'=>'bi-bandaid','label'=>'9. Remediation'],
                            ] as $nav)
                            <li class="border-bottom">
                                <a href="#" class="d-flex align-items-center gap-2 px-3 py-2 text-decoration-none text-muted">
                                    <i class="bi {{ $nav['icon'] }} flex-shrink-0"></i>
                                    <span>{{ $nav['label'] }}</span>
                                </a>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
