<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Services\SsrfGuard;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(SsrfGuard::class);
    }

    public function boot(): void
    {
        //
    }
}
