<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnforcePlanLimits
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->routeIs(
            'tenant.billing.*',
            'tenant.onboarding.*',
            'tenant.login',
            'tenant.logout',
        )) {
            return $next($request);
        }

        $tenant = tenant();

        if ($tenant->subscribed('default') && $tenant->is_active) {
            return $next($request);
        }

        if (! $tenant->subscribed('default') && $tenant->onTrial()) {
            return $next($request);
        }

        if (! $tenant->subscribed('default') && $tenant->trial_ends_at?->isPast()) {
            return redirect()
                ->to(tenant_route('tenant.billing.index'))
                ->with('error', 'Your 14-day trial has ended. Subscribe to continue.');
        }

        if (! $tenant->is_active) {
            return redirect()
                ->to(tenant_route('tenant.billing.index'))
                ->with('error', 'Your subscription is inactive. Please renew to continue.');
        }

        return $next($request);
    }
}
