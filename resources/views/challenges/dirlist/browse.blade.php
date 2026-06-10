@extends('layouts.app')
@section('title', 'Open Drawer — Directory Listing')
@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-9">
            <h3 class="fw-bold mb-2"><i class="bi bi-folder-open me-2 text-danger"></i>A05 — Open Drawer: Directory Listing</h3>
            <div class="alert alert-danger small">
                <strong>⚠ Deliberately Vulnerable:</strong> The <code>path</code> parameter is passed to <code>scandir()</code> without validation — any directory on the server can be listed.
            </div>
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <a href="{{ route('challenges.show', 'a05-dir-listing') }}" class="btn btn-sm btn-outline-secondary mb-3">
                        <i class="bi bi-arrow-left me-1"></i>Back to Challenge
                    </a>

                    <h5 class="fw-semibold">Directory Browser</h5>
                    <p class="text-muted small">Base: <code>public/</code> — default path: <code>uploads</code></p>

                    <form method="GET" action="{{ route('challenges.dirlist.browse') }}" class="row g-2 mb-3">
                        <div class="col-sm-9">
                            <input type="text" name="path" class="form-control form-control-sm font-monospace"
                                   value="{{ htmlspecialchars($path ?? 'uploads') }}" placeholder="uploads">
                        </div>
                        <div class="col-sm-3">
                            <button type="submit" class="btn btn-sm btn-primary w-100">Browse</button>
                        </div>
                    </form>

                    @if(isset($error) && $error)
                        <div class="alert alert-warning small">{{ $error }}</div>
                    @endif

                    @if(isset($files) && $files !== null)
                        <h6 class="fw-semibold mt-3">Files in <code>{{ htmlspecialchars($path) }}</code>:</h6>
                        <ul class="list-group list-group-flush">
                            @foreach($files as $f)
                                <li class="list-group-item py-1 small font-monospace
                                    {{ $f === 'secret_backup.sql' ? 'text-danger fw-bold' : '' }}">
                                    {{ $f }}
                                </li>
                            @endforeach
                        </ul>
                    @endif

                    @if(isset($flag) && $flag)
                    <div class="alert alert-success mt-3">
                        <i class="bi bi-trophy-fill me-2"></i><strong>Directory listing exploit confirmed!</strong><br>
                        Your flag: <code class="fs-6">{{ $flag }}</code>
                    </div>
                    @endif

                    <hr class="my-3">
                    <p class="text-muted small"><strong>Hint:</strong> The <code>uploads</code> folder contains a sensitive backup file. Look carefully at the listing, or try traversing to other directories.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
