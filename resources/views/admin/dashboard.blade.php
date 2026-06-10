@extends('layouts.app')
@section('title', 'Admin Dashboard')
@section('content')
<div class="container-fluid px-4 py-4">
    <h2 class="fw-bold mb-1"><i class="bi bi-gear-fill me-2 text-warning"></i>Admin Panel</h2>
    <p class="text-muted mb-4">CrappyWeb Lab Management</p>

    <div class="row g-3 mb-4">
        <div class="col-sm-3">
            <div class="card border-0 shadow-sm text-center p-3">
                <div class="display-6 fw-bold text-primary">{{ $userCount }}</div>
                <div class="text-muted small">Users</div>
            </div>
        </div>
        <div class="col-sm-3">
            <div class="card border-0 shadow-sm text-center p-3">
                <div class="display-6 fw-bold text-danger">{{ $challengeCount }}</div>
                <div class="text-muted small">Challenges</div>
            </div>
        </div>
        <div class="col-sm-3">
            <div class="card border-0 shadow-sm text-center p-3">
                <div class="display-6 fw-bold text-success">{{ $ticketCount }}</div>
                <div class="text-muted small">Tickets</div>
            </div>
        </div>
        <div class="col-sm-3">
            <div class="card border-0 shadow-sm text-center p-3">
                <div class="display-6 fw-bold text-secondary">{{ $categories->count() }}</div>
                <div class="text-muted small">Categories</div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-md-3">
            <div class="list-group">
                <a href="{{ route('admin.users') }}" class="list-group-item list-group-item-action">
                    <i class="bi bi-people me-2"></i>Manage Users
                </a>
                <a href="{{ route('admin.challenges') }}" class="list-group-item list-group-item-action">
                    <i class="bi bi-puzzle me-2"></i>Manage Challenges
                </a>
                <a href="{{ route('admin.tickets') }}" class="list-group-item list-group-item-action">
                    <i class="bi bi-ticket-detailed me-2"></i>View All Tickets
                </a>
                <a href="{{ route('admin.reset') }}" class="list-group-item list-group-item-action text-danger">
                    <i class="bi bi-arrow-counterclockwise me-2"></i>Reset Lab
                </a>
            </div>
        </div>
        <div class="col-md-9">
            <div class="card border-0 shadow-sm">
                <div class="card-header fw-bold">Challenge Status by Category</div>
                <div class="table-responsive">
                    <table class="table table-sm mb-0">
                        <thead class="table-light">
                            <tr><th>Category</th><th>OWASP ID</th><th>Challenges</th><th>Actions</th></tr>
                        </thead>
                        <tbody>
                            @foreach($categories as $cat)
                            <tr>
                                <td>{{ $cat->name }}</td>
                                <td><span class="badge bg-{{ $cat->color }}">{{ $cat->owasp_id }}</span></td>
                                <td>{{ $cat->challenges_count }}</td>
                                <td>
                                    <a href="{{ route('challenges.index') }}#{{ $cat->slug }}" class="btn btn-xs btn-outline-secondary btn-sm py-0">View</a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
