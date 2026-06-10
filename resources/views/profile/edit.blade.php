@extends('layouts.app')
@section('title', 'Edit Profile')
@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card border-0 shadow-sm">
                <div class="card-header fw-bold">Edit Profile</div>
                <div class="card-body">
                    {{-- A01/A04: hidden role field – mass assignment vulnerability --}}
                    <div class="alert alert-warning small">
                        <strong>Dev note (intentional):</strong> This form accepts additional parameters.
                        Try intercepting the request and adding <code>role=admin</code>.
                    </div>
                    <form method="POST" action="{{ route('profile.update') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Name</label>
                            <input type="text" name="name" class="form-control" value="{{ $user->name }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Bio</label>
                            <textarea name="bio" class="form-control" rows="3">{{ $user->bio }}</textarea>
                        </div>
                        {{-- VULNERABILITY: hidden is_admin field visible in source --}}
                        <input type="hidden" name="is_admin" value="0">
                        <button type="submit" class="btn btn-primary">Save Changes</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
