@extends('layouts.app')
@section('title', 'SQLi — Ticket Search')
@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <h3 class="fw-bold mb-2"><i class="bi bi-terminal me-2 text-danger"></i>A03 — SQL Injection Lab</h3>
            <div class="alert alert-danger small">
                <strong>⚠ Deliberately Vulnerable:</strong> This search passes your input directly into a SQL query.
                Use it to practice SQL injection techniques. Only attack this lab — never use these techniques without authorization.
            </div>

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <a href="{{ route('challenges.show', 'a03-sqli-basic') }}" class="btn btn-sm btn-outline-danger mb-3">
                        <i class="bi bi-arrow-left me-1"></i>Back to Challenge
                    </a>
                    <h5 class="fw-bold">HelpDesk Ticket Search</h5>
                    <form method="GET" class="d-flex gap-2">
                        <input type="text" name="q" class="form-control font-monospace"
                               value="{{ $query }}"
                               placeholder="Search tickets… or inject SQL here">
                        <button type="submit" class="btn btn-danger px-4">Search</button>
                    </form>
                    @if($query)
                    <div class="mt-2 text-muted small">
                        Executed query: <code>SELECT id, title, status, priority FROM tickets WHERE title LIKE '%{{ $query }}%'</code>
                    </div>
                    @endif
                </div>
            </div>

            @if($error)
            <div class="alert alert-danger font-monospace small">
                <strong>Database Error (intentionally exposed):</strong><br>
                {{ $error }}
            </div>
            @endif

            @if($query !== '' && !$error)
            <div class="card border-0 shadow-sm">
                <div class="card-header fw-bold small">Results ({{ count($results) }} rows)</div>
                @if(count($results) > 0)
                <div class="table-responsive">
                    <table class="table table-sm table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                @foreach(array_keys((array)$results[0]) as $col)
                                <th class="small">{{ $col }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($results as $row)
                            <tr>
                                @foreach((array)$row as $val)
                                <td class="small font-monospace">{{ $val }}</td>
                                @endforeach
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="card-body text-muted small">No results found.</div>
                @endif
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
