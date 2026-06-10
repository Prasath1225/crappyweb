@extends('layouts.app')
@section('title', 'Manage Users')
@section('content')
<div class="container-fluid px-4 py-4">
    <h3 class="fw-bold mb-4"><i class="bi bi-people me-2"></i>Users</h3>
    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>ID</th><th>Name</th><th>Email</th><th>Roles</th><th>Created</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                    <tr>
                        <td class="font-monospace small">{{ $user->id }}</td>
                        <td>{{ $user->name }}</td>
                        <td class="small">{{ $user->email }}</td>
                        <td>
                            @foreach($user->roles as $role)
                            <span class="badge bg-{{ $role->name === 'admin' ? 'warning text-dark' : 'secondary' }}">{{ $role->name }}</span>
                            @endforeach
                        </td>
                        <td class="small text-muted">{{ $user->created_at->format('Y-m-d') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="card-footer">{{ $users->links() }}</div>
    </div>
</div>
@endsection
