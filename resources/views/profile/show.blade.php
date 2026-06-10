@extends('layouts.app')
@section('title', 'Profile — ' . $user->name)
@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card border-0 shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-person-circle me-2"></i>User Profile</h5>
                    @if(!$isOwn)
                    <span class="badge bg-danger">⚠ Viewing another user's profile</span>
                    @endif
                </div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-4">ID</dt>
                        <dd class="col-8"><code>{{ $user->id }}</code></dd>
                        <dt class="col-4">Name</dt>
                        <dd class="col-8">{{ $user->name }}</dd>
                        <dt class="col-4">Email</dt>
                        <dd class="col-8">{{ $user->email }}</dd>
                        <dt class="col-4">Bio</dt>
                        <dd class="col-8">{{ $user->bio ?? '—' }}</dd>
                        @if($user->secret_flag)
                        <dt class="col-4 text-success fw-bold">Secret Flag</dt>
                        <dd class="col-8"><code class="text-success">{{ $user->secret_flag }}</code></dd>
                        @endif
                    </dl>
                </div>
                <div class="card-footer bg-transparent">
                    @if($isOwn)
                    <a href="{{ route('profile.edit') }}" class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-pencil me-1"></i>Edit Profile
                    </a>
                    @endif
                    <a href="{{ route('dashboard') }}" class="btn btn-sm btn-outline-secondary ms-2">← Dashboard</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
