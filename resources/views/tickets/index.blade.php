@extends('layouts.app')
@section('title', 'HelpDesk Tickets')
@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold mb-0"><i class="bi bi-ticket-detailed me-2 text-primary"></i>HelpDesk Portal</h2>
        <a href="{{ route('tickets.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i>New Ticket
        </a>
    </div>

    <div class="alert alert-info small">
        <i class="bi bi-info-circle me-2"></i>
        <strong>Training context:</strong> This HelpDesk portal contains several intentional vulnerabilities.
        Try visiting tickets by ID (e.g. <a href="{{ route('tickets.show', 1) }}">/tickets/1</a>) — can you view tickets that aren't yours?
    </div>

    @forelse($tickets as $ticket)
    <div class="card border-0 shadow-sm mb-3">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <h6 class="fw-bold mb-1">
                        <a href="{{ route('tickets.show', $ticket->id) }}" class="text-decoration-none">#{{ $ticket->id }} — {{ $ticket->title }}</a>
                    </h6>
                    <div class="d-flex gap-2 flex-wrap">
                        <span class="badge bg-{{ $ticket->status === 'open' ? 'success' : ($ticket->status === 'in_progress' ? 'warning' : 'secondary') }}">
                            {{ ucfirst(str_replace('_', ' ', $ticket->status)) }}
                        </span>
                        <span class="badge bg-{{ $ticket->priority === 'critical' ? 'danger' : ($ticket->priority === 'high' ? 'warning' : 'light text-dark') }}">
                            {{ ucfirst($ticket->priority) }}
                        </span>
                        @if($ticket->category)
                        <span class="badge bg-light text-dark">{{ $ticket->category }}</span>
                        @endif
                    </div>
                </div>
                <small class="text-muted">{{ $ticket->created_at->diffForHumans() }}</small>
            </div>
        </div>
    </div>
    @empty
    <div class="text-center py-5 text-muted">
        <i class="bi bi-inbox fs-1 d-block mb-3"></i>
        No tickets yet. <a href="{{ route('tickets.create') }}">Create your first ticket</a>
    </div>
    @endforelse

    {{ $tickets->links() }}
</div>
@endsection
