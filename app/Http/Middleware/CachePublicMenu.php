<?php

namespace App\Http\Middleware;

use App\Services\MenuCache;
use App\Support\MenuLocale;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

class CachePublicMenu
{
    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->route('branch_token');
        $locale = MenuLocale::resolve($request);

        if (! is_string($token) || ! in_array($locale, ['en', 'ar', 'fr'], true)) {
            return $next($request);
        }

        $key = MenuCache::key($token, $locale);

        if ($cached = Cache::get($key)) {
            return response($cached, 200)->header('Content-Type', 'text/html; charset=UTF-8');
        }

        $response = $next($request);

        if ($response->getStatusCode() === 200 && is_string($response->getContent())) {
            Cache::put($key, $response->getContent(), 300);
        }

        return $response;
    }
}
