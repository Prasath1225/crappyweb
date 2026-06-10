@extends('layouts.app')
@section('title', 'Ticket #' . $ticket->id)
@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-9">
            <a href="{{ route('tickets.index') }}" class="btn btn-sm btn-outline-secondary mb-3">← Back to tickets</a>

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold">#{{ $ticket->id }} — {{ $ticket->title }}</h5>
                    @if(auth()->user()->hasRole('admin'))
                    <span class="badge bg-warning text-dark">Admin View</span>
                    @endif
                </div>
                <div class="card-body">
                    <div class="row g-2 mb-3 small text-muted">
                        <div class="col-auto"><strong>Status:</strong> {{ ucfirst($ticket->status) }}</div>
                        <div class="col-auto"><strong>Priority:</strong> {{ ucfirst($ticket->priority) }}</div>
                        <div class="col-auto"><strong>Submitted by:</strong> {{ $ticket->user->name }}</div>
                        <div class="col-auto"><strong>Created:</strong> {{ $ticket->created_at->format('Y-m-d H:i') }}</div>
                    </div>

                    <div class="border rounded p-3 bg-light mb-3">
                        <strong class="small text-muted d-block mb-1">Description</strong>
                        {{ $ticket->description }}
                    </div>

                    @if(auth()->user()->hasRole('admin') && $ticket->internal_notes)
                    <div class="border border-warning rounded p-3 bg-warning bg-opacity-10">
                        <strong class="small text-warning d-block mb-1">
                            <i class="bi bi-eye-slash me-1"></i>Internal Notes (Admin Only)
                        </strong>
                        {{ $ticket->internal_notes }}
                    </div>
                    @endif
                </div>
            </div>

            {{-- Comments --}}
            <h6 class="fw-bold mb-3">Comments ({{ $ticket->comments->count() }})</h6>

            @foreach($ticket->comments as $comment)
            <div class="card border-0 shadow-sm mb-3 {{ $comment->is_internal ? 'border-start border-4 border-warning' : '' }}">
                <div class="card-body py-2 px-3">
                    <div class="d-flex justify-content-between mb-1">
                        <strong class="small">{{ $comment->user->name }}</strong>
                        <small class="text-muted">{{ $comment->created_at->diffForHumans() }}</small>
                    </div>
                    {{-- VULNERABILITY (A03 Stored XSS): body rendered unescaped --}}
                    <div class="small">{!! $comment->body !!}</div>
                </div>
            </div>
            @endforeach

            {{-- Add comment form --}}
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h6 class="fw-bold mb-2">Add Comment</h6>
                    <div class="alert alert-danger py-1 small">
                        <i class="bi bi-bug me-1"></i><strong>Vulnerability hint:</strong> This comment form stores input without sanitization and renders it unescaped. Try <code>&lt;script&gt;alert(1)&lt;/script&gt;</code>
                    </div>
                    <form method="POST" action="{{ route('tickets.comment', $ticket->id) }}">
                        @csrf
                        <div class="mb-2">
                            <textarea name="body" class="form-control" rows="3" placeholder="Add a comment…" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-sm btn-primary">Post Comment</button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
