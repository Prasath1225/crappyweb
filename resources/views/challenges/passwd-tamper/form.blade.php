@extends('layouts.app')
@section('title', 'Password Override — Parameter Tampering')
@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-9">
            <h3 class="fw-bold mb-2"><i class="bi bi-key me-2 text-danger"></i>A01 — Password Override: Parameter Tampering</h3>
            <div class="alert alert-danger small">
                <strong>⚠ Deliberately Vulnerable:</strong> The <code>target_user_id</code> field comes from the form body — change it to any user ID to reset their password.
            </div>
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <a href="{{ route('challenges.show', 'a01-passwd-tamper') }}" class="btn btn-sm btn-outline-secondary mb-3">
                        <i class="bi bi-arrow-left me-1"></i>Back to Challenge
                    </a>

                    <h5 class="fw-semibold">Change Password</h5>
                    <p class="text-muted small">The hidden <code>target_user_id</code> field controls whose password is changed.</p>

                    <form method="POST" action="{{ route('challenges.passwd-tamper.post') }}">
                        @csrf
                        <input type="hidden" name="target_user_id" value="{{ $targetUserId }}">
                        <div class="mb-3">
                            <label class="form-label">New Password</label>
                            <input type="password" name="password" class="form-control" placeholder="new password" required>
                        </div>
                        <button type="submit" class="btn btn-primary">Change Password</button>
                    </form>

                    @if(isset($success) && $success)
                    <div class="alert alert-info mt-3">
                        Password changed for: <code>{{ $changedUser ?? '' }}</code>
                    </div>
                    @endif

                    @if(isset($flag) && $flag)
                    <div class="alert alert-success mt-3">
                        <i class="bi bi-trophy-fill me-2"></i><strong>Parameter tampering confirmed! You changed another user's password.</strong><br>
                        Your flag: <code class="fs-6">{{ $flag }}</code>
                    </div>
                    @endif

                    <hr class="my-3">
                    <p class="text-muted small"><strong>Hint:</strong> Intercept the form POST in Burp Suite and change <code>target_user_id</code> to a different user's ID (e.g. <code>1</code> for admin).</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
