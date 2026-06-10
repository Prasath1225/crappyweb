@extends('layouts.app')
@section('title', 'Debug Info — A05')
@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <h3 class="fw-bold mb-2"><i class="bi bi-gear me-2 text-info"></i>A05 — Security Misconfiguration Lab</h3>
            <a href="{{ route('challenges.show', 'a05-debug-info') }}" class="btn btn-sm btn-outline-secondary mb-3">← Back to Challenge</a>

            <div class="row g-3">
                <div class="col-md-6">
                    <div class="card border-danger h-100">
                        <div class="card-header bg-danger text-white fw-bold small">
                            <i class="bi bi-file-earmark-text me-1"></i>.env File Exposed
                        </div>
                        <div class="card-body">
                            <p class="small text-muted">Visit <code>/.env</code> directly — the file is accessible from the web root.</p>
                            <a href="/.env" class="btn btn-sm btn-danger" target="_blank">
                                <i class="bi bi-box-arrow-up-right me-1"></i>Open /.env
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card border-warning h-100">
                        <div class="card-header bg-warning fw-bold small">
                            <i class="bi bi-exclamation-triangle me-1"></i>Debug Error Page
                        </div>
                        <div class="card-body">
                            <p class="small text-muted">Trigger a debug error — the stack trace reveals DB credentials.</p>
                            <a href="{{ route('challenges.debug.error') }}" class="btn btn-sm btn-warning">
                                <i class="bi bi-lightning me-1"></i>Trigger Error
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card border-info h-100">
                        <div class="card-header bg-info fw-bold small">
                            <i class="bi bi-folder-open me-1"></i>Directory Listing
                        </div>
                        <div class="card-body">
                            <p class="small text-muted">Directory listing is enabled — browse the storage directory.</p>
                            <a href="{{ route('challenges.debug.listing') }}" class="btn btn-sm btn-info">
                                <i class="bi bi-list-ul me-1"></i>Browse Storage
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card border-secondary h-100">
                        <div class="card-header bg-secondary text-white fw-bold small">
                            <i class="bi bi-info-circle me-1"></i>API Debug Endpoint
                        </div>
                        <div class="card-body">
                            <p class="small text-muted">Left-over debug API returns internal user data + MD5 hashes (also A02).</p>
                            <a href="/api/debug/users" class="btn btn-sm btn-secondary" target="_blank">
                                <i class="bi bi-code me-1"></i>GET /api/debug/users
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
