@extends('layouts.app')
@section('title', 'Reset Lab')
@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card border-danger">
                <div class="card-header bg-danger text-white fw-bold">
                    <i class="bi bi-arrow-counterclockwise me-2"></i>Reset Lab to Clean State
                </div>
                <div class="card-body">
                    <div class="alert alert-warning">
                        <strong>This will:</strong>
                        <ul class="mb-0 mt-2">
                            <li>Clear all user challenge progress</li>
                            <li>Delete all ticket comments</li>
                            <li>Re-run database seeders</li>
                            <li>Restore all seeded users and tickets</li>
                        </ul>
                    </div>
                    <p class="text-muted small">This is useful after SQLi or access-control challenges have mangled the database.</p>

                    @if($errors->any())
                    <div class="alert alert-danger">{{ $errors->first() }}</div>
                    @endif

                    <form method="POST" action="{{ route('admin.reset') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Type <strong>RESET</strong> to confirm:</label>
                            <input type="text" name="confirm" class="form-control" placeholder="RESET" required>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-danger">
                                <i class="bi bi-arrow-counterclockwise me-1"></i>Reset Lab
                            </button>
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
