<?php

namespace App\Http\Middleware;

use Carbon\Carbon;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

class SetTenantLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $locale = session('tenant_locale')
            ?? tenant('default_locale')
            ?? 'en';

        if (! in_array($locale, ['en', 'ar', 'fr'], true)) {
            $locale = 'en';
        }

        App::setLocale($locale);
        Carbon::setLocale($locale);

        session(['tenant_rtl' => $locale === 'ar']);

        return $next($request);
    }
}
