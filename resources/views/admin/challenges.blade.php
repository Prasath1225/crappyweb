@extends('layouts.app')
@section('title', 'Manage Challenges')
@section('content')
<div class="container-fluid px-4 py-4">
    <h3 class="fw-bold mb-4"><i class="bi bi-puzzle me-2"></i>Challenges</h3>
    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr><th>Category</th><th>Title</th><th>Difficulty</th><th>Active</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    @foreach($challenges as $ch)
                    <tr>
                        <td><span class="badge bg-{{ $ch->category->color }}">{{ $ch->category->owasp_id }}</span></td>
                        <td>{{ $ch->title }}</td>
                        <td><span class="badge badge-{{ $ch->difficulty }}">{{ ucfirst($ch->difficulty) }}</span></td>
                        <td>
                            @if($ch->is_active)
                            <span class="badge bg-success">Active</span>
                            @else
                            <span class="badge bg-secondary">Disabled</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('challenges.show', $ch->slug) }}" class="btn btn-xs btn-sm btn-outline-primary py-0">View</a>
                            <a href="{{ route('admin.challenge.edit', $ch->id) }}" class="btn btn-xs btn-sm btn-outline-secondary py-0">Edit</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="card-footer">{{ $challenges->links() }}</div>
    </div>
</div>
@endsection
