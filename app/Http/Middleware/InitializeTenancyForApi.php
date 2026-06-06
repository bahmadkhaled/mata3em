<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Stancl\Tenancy\Database\Models\Domain;
use Symfony\Component\HttpFoundation\Response;

class InitializeTenancyForApi
{
    public function handle(Request $request, Closure $next): Response
    {
        auth()->shouldUse('tenant');

        $slug = $request->header('X-Tenant');

        if (! $slug) {
            return response()->json([
                'success' => false,
                'message' => 'X-Tenant header is required',
            ], 400);
        }

        $centralDomain = config('moviyum.central_domain', 'localhost');
        $domain = Domain::query()
            ->where('domain', $slug.'.'.$centralDomain)
            ->first();

        if (! $domain) {
            return response()->json([
                'success' => false,
                'message' => 'Tenant not found',
            ], 404);
        }

        $initializedHere = false;

        if (! tenancy()->initialized) {
            tenancy()->initialize($domain->tenant);
            $initializedHere = true;
        } elseif ((string) tenant('id') !== (string) $domain->tenant_id) {
            tenancy()->end();
            tenancy()->initialize($domain->tenant);
            $initializedHere = true;
        }

        $response = $next($request);

        if ($initializedHere) {
            tenancy()->end();
        }

        return $response;
    }
}
