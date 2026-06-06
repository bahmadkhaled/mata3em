<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RedirectIfNotOnboarded
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->routeIs(
            'tenant.onboarding.*',
            'tenant.billing.*',
            'tenant.logout',
            'tenant.login',
        )) {
            return $next($request);
        }

        if (tenant('onboarding_completed') ?? false) {
            return $next($request);
        }

        return redirect()->route('tenant.onboarding.step', ['step' => 1]);
    }
}
