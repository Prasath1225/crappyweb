@extends('layouts.app')
@section('title', 'Debug Error — A05')
@section('content')
<div class="container py-4">
    <div class="alert alert-danger">
        <h4 class="alert-heading"><i class="bi bi-exclamation-triangle me-2"></i>Application Error (Debug Mode ON)</h4>
        <hr>
        <p class="font-monospace small">
            <strong>Exception:</strong> Illuminate\Database\QueryException: SQLSTATE[42000] Syntax error in debug query<br>
            <strong>File:</strong> /var/www/app/Http/Controllers/Challenges/DebugController.php:42
        </p>
        <div class="mt-3 p-3 bg-dark text-light rounded font-monospace small">
            <div class="text-warning"># Environment Variables (APP_DEBUG=true reveals these)</div>
            <div class="mt-2">
                APP_NAME = <span class="text-success">CrappyWeb</span><br>
                APP_ENV = <span class="text-success">production</span><br>
                APP_DEBUG = <span class="text-danger">true</span><br>
                APP_KEY = <span class="text-success">base64:aBcDeFgHiJkLmNoPqRsTuVwXyZ0123456789abcd==</span><br>
                <br>
                DB_HOST = <span class="text-success">{{ $dbConfig['host'] }}</span><br>
                DB_DATABASE = <span class="text-success">{{ $dbConfig['database'] }}</span><br>
                DB_USERNAME = <span class="text-success">{{ $dbConfig['username'] }}</span><br>
                DB_PASSWORD = <span class="text-danger">{{ $dbConfig['password'] }}</span>
                <span class="text-warning">  ← exposed!</span><br>
            </div>
            <div class="mt-3 text-warning">
                # Flag: <span class="text-success">{{ $flag }}</span>
            </div>
        </div>
        <div class="mt-3 small text-muted">
            This simulates what an attacker sees when <code>APP_DEBUG=true</code> is set in production.
            Laravel's Ignition debug page reveals configuration including database credentials.
        </div>
    </div>
</div>
@endsection
