<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SafetyBanner
{
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        // Safety banner is rendered in the layout view — this middleware
        // exists as a hook for future response-level safety enforcement.

        return $response;
    }
}
