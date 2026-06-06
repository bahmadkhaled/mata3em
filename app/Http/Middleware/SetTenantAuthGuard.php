<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetTenantAuthGuard
{
    public function handle(Request $request, Closure $next): Response
    {
        auth()->shouldUse('tenant');

        return $next($request);
    }
}
