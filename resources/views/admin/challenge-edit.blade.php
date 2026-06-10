@extends('layouts.app')
@section('title', 'Edit Challenge')
@section('content')
<div class="container-fluid px-4 py-4">
    <h3 class="fw-bold mb-4">Edit: {{ $challenge->title }}</h3>
    <form method="POST" action="{{ route('admin.challenge.update', $challenge->id) }}">
        @csrf
        @method('PUT')

        <div class="row g-3 mb-3">
            <div class="col-md-8">
                <label class="form-label fw-semibold">Title</label>
                <input type="text" name="title" class="form-control" value="{{ $challenge->title }}" required>
            </div>
            <div class="col-md-2">
                <label class="form-label fw-semibold">Difficulty</label>
                <select name="difficulty" class="form-select">
                    @foreach(['easy','medium','hard'] as $d)
                    <option value="{{ $d }}" {{ $challenge->difficulty === $d ? 'selected' : '' }}>{{ ucfirst($d) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label fw-semibold">Active</label>
                <select name="is_active" class="form-select">
                    <option value="1" {{ $challenge->is_active ? 'selected' : '' }}>Yes</option>
                    <option value="0" {{ !$challenge->is_active ? 'selected' : '' }}>No</option>
                </select>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Scenario</label>
            <textarea name="scenario" class="form-control font-monospace" rows="4">{{ $challenge->scenario }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Learn Content (Markdown)</label>
            <textarea name="learn_content" class="form-control font-monospace small" rows="8">{{ $challenge->learn_content }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Static Flag</label>
            <input type="text" name="flag_static" class="form-control font-monospace" value="{{ $challenge->flag_static }}">
        </div>

        <h5 class="fw-bold mt-4 mb-3">Hints</h5>
        @foreach([1 => 'Tier 1 – Nudge', 2 => 'Tier 2 – Bigger Hint', 3 => 'Tier 3 – Near-Solution'] as $tier => $label)
        <div class="mb-3">
            <label class="form-label small fw-semibold">{{ $label }}</label>
            <textarea name="hints[{{ $tier }}]" class="form-control small" rows="2">{{ $challenge->hints->firstWhere('tier', $tier)?->content }}</textarea>
        </div>
        @endforeach

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">Save Changes</button>
            <a href="{{ route('admin.challenges') }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
