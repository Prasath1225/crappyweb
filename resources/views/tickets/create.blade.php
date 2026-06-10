@extends('layouts.app')
@section('title', 'New Ticket')
@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <h3 class="fw-bold mb-4">Submit New Ticket</h3>
            <div class="alert alert-warning small">
                <i class="bi bi-bug me-1"></i><strong>Vulnerability hint (A04):</strong>
                The UI limits priority to Low/Medium, but does the server enforce this?
                Try intercepting the request and setting <code>priority=critical</code>.
            </div>
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <form method="POST" action="{{ route('tickets.store') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Title</label>
                            <input type="text" name="title" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Description</label>
                            <textarea name="description" class="form-control" rows="4" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Category</label>
                            <input type="text" name="category" class="form-control" placeholder="e.g. network, email, hardware">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Priority</label>
                            {{-- A04: UI only allows low/medium — but server doesn't validate --}}
                            <select name="priority" class="form-select">
                                <option value="low">Low</option>
                                <option value="medium" selected>Medium</option>
                                {{-- critical/urgent options exist server-side but not here --}}
                            </select>
                            <div class="form-text">Users can only select Low or Medium. (Or can they?)</div>
                        </div>
                        <button type="submit" class="btn btn-primary">Submit Ticket</button>
                        <a href="{{ route('tickets.index') }}" class="btn btn-outline-secondary ms-2">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
