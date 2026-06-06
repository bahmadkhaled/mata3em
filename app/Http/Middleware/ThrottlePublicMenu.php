<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Symfony\Component\HttpFoundation\Response;

class ThrottlePublicMenu
{
    public function handle(Request $request, Closure $next): Response
    {
        $key = 'public-menu:'.$request->ip();

        if (RateLimiter::tooManyAttempts($key, 60)) {
            return response('Too Many Requests', 429);
        }

        RateLimiter::hit($key, 60);

        return $next($request);
    }
}
