@extends('layouts.app')
@section('title', 'Password Reset — A07')
@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <h4 class="fw-bold mb-3"><i class="bi bi-key me-2 text-warning"></i>A07 — Password Reset Lab</h4>
            <div class="alert alert-warning small">
                <strong>⚠ Deliberately Vulnerable:</strong> Reset tokens are short and predictable.
                Try <code>?token=abc123</code> or <code>?token=resetme</code> in the URL.
            </div>

            @if($error)
            <div class="alert alert-danger">{{ $error }}</div>
            @endif

            @if($user)
            <div class="alert alert-success small">Token valid! Resetting password for: <strong>{{ $user->email }}</strong></div>
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <form method="POST" action="{{ route('challenges.auth.reset.post') }}">
                        @csrf
                        <input type="hidden" name="token" value="{{ $token }}">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">New Password</label>
                            {{-- A07: no password complexity enforcement --}}
                            <input type="password" name="password" class="form-control" placeholder="Any password — no complexity required" required>
                        </div>
                        <button type="submit" class="btn btn-warning w-100">Reset Password</button>
                    </form>
                </div>
            </div>
            @else
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <p class="text-muted small">Enter a token in the URL: <code>?token=abc123</code></p>
                    <p class="text-muted small">Alice's token: <code>abc123</code> | Bob's token: <code>resetme</code></p>
                    <a href="{{ route('challenges.auth.reset') }}?token=abc123" class="btn btn-warning">
                        Try Alice's Token
                    </a>
                </div>
            </div>
            @endif

            <a href="{{ route('challenges.show', 'a07-weak-reset') }}" class="btn btn-sm btn-outline-secondary mt-3">
                ← Back to Challenge
            </a>
        </div>
    </div>
</div>
@endsection
