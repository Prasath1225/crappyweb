<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ChallengeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Challenges\SqliController;
use App\Http\Controllers\Challenges\XssController;
use App\Http\Controllers\Challenges\SsrfController;
use App\Http\Controllers\Challenges\DebugController;
use App\Http\Controllers\Challenges\AuthChallengeController;
use App\Http\Controllers\Challenges\ComponentsController;
use App\Http\Controllers\Challenges\DeserializationController;
use App\Http\Controllers\Challenges\JwtController;
use App\Http\Controllers\Challenges\InjectionController;
use App\Http\Controllers\Challenges\CsrfController;
use App\Http\Controllers\Challenges\PathTraversalController;
use App\Http\Controllers\Challenges\SstiController;
use App\Http\Controllers\Challenges\LfiController;
use App\Http\Controllers\Challenges\RfiController;
use App\Http\Controllers\Challenges\RceController;
use App\Http\Controllers\Challenges\DirListingController;
use App\Http\Controllers\Challenges\CrlfController;
use App\Http\Controllers\Challenges\SmugglingController;

// ── Public ────────────────────────────────────────────────────────────────────
Route::get('/', [HomeController::class, 'index'])->name('home');

// Auth
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
});
Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// ── Challenge-specific deliberately vulnerable endpoints (public / auth) ──────

// A05 – Debug/misconfiguration (public – that's the point)
Route::get('/.env', [DebugController::class, 'envExposure']);
Route::get('/challenges/debug', [DebugController::class, 'info'])->name('challenges.debug');
Route::get('/challenges/debug/trigger-error', [DebugController::class, 'triggerError'])->name('challenges.debug.error');
Route::get('/challenges/debug/storage-listing', [DebugController::class, 'storageListing'])->name('challenges.debug.listing');

// A06 – Outdated components page (public)
Route::get('/challenges/components', [ComponentsController::class, 'index'])->name('challenges.components');
Route::post('/challenges/components/verify', [ComponentsController::class, 'verify'])->name('challenges.components.verify');

// A07 – Weak reset (public – simulates unauthenticated reset flow)
Route::get('/challenges/auth/reset', [AuthChallengeController::class, 'resetForm'])->name('challenges.auth.reset');
Route::post('/challenges/auth/reset', [AuthChallengeController::class, 'resetPassword'])->name('challenges.auth.reset.post');

// A02 – Debug users API (no auth – that's the vulnerability)
Route::get('/api/debug/users', [AuthChallengeController::class, 'debugUsers']);

// ── Authenticated ─────────────────────────────────────────────────────────────
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [HomeController::class, 'dashboard'])->name('dashboard');

    // Profile (A01 IDOR target)
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile/update', [ProfileController::class, 'update'])->name('profile.update');

    // Tickets (HelpDesk portal)
    Route::get('/tickets', [TicketController::class, 'index'])->name('tickets.index');
    Route::get('/tickets/create', [TicketController::class, 'create'])->name('tickets.create');
    Route::post('/tickets', [TicketController::class, 'store'])->name('tickets.store');
    Route::get('/tickets/{id}', [TicketController::class, 'show'])->name('tickets.show');
    Route::post('/tickets/{id}/comments', [TicketController::class, 'addComment'])->name('tickets.comment');

    // Challenge browser & engine
    Route::get('/challenges', [ChallengeController::class, 'index'])->name('challenges.index');
    Route::get('/challenges/{slug}', [ChallengeController::class, 'show'])->name('challenges.show');
    Route::post('/challenges/{slug}/flag', [ChallengeController::class, 'submitFlag'])->name('challenges.flag');
    Route::post('/challenges/{slug}/level', [ChallengeController::class, 'setLevel'])->name('challenges.level');
    Route::post('/challenges/{slug}/reset', [ChallengeController::class, 'resetProgress'])->name('challenges.reset');

    // A03 – SQLi challenge endpoint
    Route::get('/challenges/sqli/search', [SqliController::class, 'search'])->name('challenges.sqli.search');

    // A03 – Command Injection challenge endpoint
    Route::get('/challenges/cmd/ping', [InjectionController::class, 'ping'])->name('challenges.cmd.ping');

    // A03 – XSS challenge endpoints
    Route::get('/challenges/xss/search', [XssController::class, 'reflectedSearch'])->name('challenges.xss.reflected');
    Route::get('/challenges/xss-stored/capture', [XssController::class, 'capture'])->name('challenges.xss.capture');

    // A10 – SSRF challenge endpoint
    Route::get('/challenges/ssrf', [SsrfController::class, 'index'])->name('challenges.ssrf');
    Route::post('/challenges/ssrf/fetch', [SsrfController::class, 'fetch'])->name('challenges.ssrf.fetch');

    // A08 – Deserialization
    Route::get('/challenges/deserialization', [DeserializationController::class, 'index'])->name('challenges.deserialization');

    // A02 – JWT challenge
    Route::get('/api/token', [JwtController::class, 'token'])->name('challenges.jwt.token');
    Route::get('/api/profile', [JwtController::class, 'profile'])->name('challenges.jwt.profile');

    // A01 – CSRF challenge (POST has CSRF protection removed)
    Route::get('/challenges/csrf/form', [CsrfController::class, 'form'])->name('challenges.csrf.form');
    Route::post('/challenges/csrf/update', [CsrfController::class, 'update'])
        ->name('challenges.csrf.update')
        ->withoutMiddleware(\App\Http\Middleware\VerifyCsrfToken::class);

    // A01 – Path Traversal
    Route::get('/challenges/path-traversal/download', [PathTraversalController::class, 'download'])->name('challenges.path-traversal.download');

    // A01 – Password Parameter Tampering
    Route::get('/challenges/auth/change-password', [AuthChallengeController::class, 'changePasswordForm'])->name('challenges.passwd-tamper.form');
    Route::post('/challenges/auth/change-password', [AuthChallengeController::class, 'changePassword'])->name('challenges.passwd-tamper.post');

    // A03 – SSTI
    Route::get('/challenges/ssti/preview', [SstiController::class, 'preview'])->name('challenges.ssti.preview');

    // A03 – LFI
    Route::get('/challenges/lfi/view', [LfiController::class, 'view'])->name('challenges.lfi.view');

    // A03 – RFI
    Route::get('/challenges/rfi/include', [RfiController::class, 'include'])->name('challenges.rfi.include');

    // A03 – RCE
    Route::get('/challenges/rce/exec', [RceController::class, 'exec'])->name('challenges.rce.exec');

    // A05 – Directory Listing
    Route::get('/challenges/dirlist/browse', [DirListingController::class, 'browse'])->name('challenges.dirlist.browse');

    // A05 – CRLF Injection
    Route::get('/challenges/crlf/redirect', [CrlfController::class, 'redirect'])->name('challenges.crlf.redirect');

    // A05 – HTTP Request Smuggling (educational)
    Route::get('/challenges/smuggling', [SmugglingController::class, 'index'])->name('challenges.smuggling');

    // ── Admin ─────────────────────────────────────────────────────────────────
    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/users', [AdminController::class, 'users'])->name('users');
        Route::get('/challenges', [AdminController::class, 'challenges'])->name('challenges');
        Route::get('/challenges/{id}/edit', [AdminController::class, 'editChallenge'])->name('challenge.edit');
        Route::put('/challenges/{id}', [AdminController::class, 'updateChallenge'])->name('challenge.update');
        Route::get('/tickets', [AdminController::class, 'tickets'])->name('tickets');
        Route::match(['GET', 'POST'], '/reset-lab', [AdminController::class, 'resetLab'])->name('reset');
    });
});
