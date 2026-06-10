@extends('layouts.app')
@section('title', 'Login')
@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="text-center mb-4">
                <i class="bi bi-bug-fill text-danger fs-1"></i>
                <h3 class="fw-bold mt-2">CrappyWeb HelpDesk</h3>
                <p class="text-muted">Sign in to start your training</p>
            </div>
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('login') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Email</label>
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                   value="{{ old('email') }}" autofocus required>
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <div class="mb-3 form-check">
                            <input type="checkbox" name="remember" class="form-check-input" id="remember">
                            <label class="form-check-label" for="remember">Remember me</label>
                        </div>
                        <button type="submit" class="btn btn-danger w-100 fw-bold">
                            <i class="bi bi-box-arrow-in-right me-1"></i>Sign In
                        </button>
                    </form>
                    <hr>
                    <div class="text-center small text-muted">
                        No account? <a href="{{ route('register') }}">Register here</a>
                    </div>
                </div>
            </div>
            <div class="mt-3 text-center">
                <div class="card border-warning bg-warning bg-opacity-10">
                    <div class="card-body py-2 px-3 small">
                        <strong>Training Accounts</strong><br>
                        <code>alice@helpdesk.local</code> / <code>password123</code><br>
                        <code>bob@helpdesk.local</code> / <code>qwerty</code>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
