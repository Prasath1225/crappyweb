@extends('layouts.app')
@section('title', 'All Tickets — Admin')
@section('content')
<div class="container-fluid px-4 py-4">
    <h3 class="fw-bold mb-4"><i class="bi bi-ticket-detailed me-2"></i>All Tickets</h3>
    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr><th>#</th><th>Title</th><th>User</th><th>Status</th><th>Priority</th><th>Internal Notes</th><th></th></tr>
                </thead>
                <tbody>
                    @foreach($tickets as $t)
                    <tr>
                        <td class="font-monospace small">{{ $t->id }}</td>
                        <td>{{ $t->title }}</td>
                        <td class="small">{{ $t->user->name }}</td>
                        <td><span class="badge bg-secondary">{{ $t->status }}</span></td>
                        <td>
                            <span class="badge bg-{{ $t->priority === 'critical' ? 'danger' : ($t->priority === 'high' ? 'warning' : 'light text-dark') }}">
                                {{ $t->priority }}
                            </span>
                        </td>
                        <td class="small text-warning">{{ Str::limit($t->internal_notes, 50) }}</td>
                        <td><a href="{{ route('tickets.show', $t->id) }}" class="btn btn-sm btn-outline-secondary py-0">View</a></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="card-footer">{{ $tickets->links() }}</div>
    </div>
</div>
@endsection
