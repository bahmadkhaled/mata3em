<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withSchedule(function (\Illuminate\Console\Scheduling\Schedule $schedule) {
        $schedule->command('moviyum:trial-ending-emails')->dailyAt('09:00');
        $schedule->command('moviyum:suspend-expired-trials')->dailyAt('00:00');
        $schedule->command('backup:run')->dailyAt('02:00');
        $schedule->command('moviyum:backup-tenants')->dailyAt('03:00');
        $schedule->command('moviyum:reset-demo')->dailyAt('04:00');
    })
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->append(\App\Http\Middleware\SecurityHeaders::class);
        $middleware->redirectGuestsTo(function (\Illuminate\Http\Request $request) {
            if ($request->is('admin', 'admin/*')) {
                return route('admin.login');
            }

            return route('login');
        });
        $middleware->priority([
            \App\Http\Middleware\InitializeTenancyForApi::class,
            \Illuminate\Auth\Middleware\Authenticate::class,
        ]);
        $middleware->alias([
            'track.qr' => \App\Http\Middleware\TrackQrScan::class,
            'tenant.guard' => \App\Http\Middleware\SetTenantAuthGuard::class,
            'tenant.locale' => \App\Http\Middleware\SetTenantLocale::class,
            'cache.public-menu' => \App\Http\Middleware\CachePublicMenu::class,
            'enforce.plan' => \App\Http\Middleware\EnforcePlanLimits::class,
            'onboarding' => \App\Http\Middleware\RedirectIfNotOnboarded::class,
            'tenant.api' => \App\Http\Middleware\InitializeTenancyForApi::class,
        ]);
        $middleware->validateCsrfTokens(except: [
            'api/*',
            'api/track',
            'api/domain-check',
            'stripe/webhook',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        if (class_exists(\Sentry\Laravel\Integration::class)) {
            \Sentry\Laravel\Integration::handles($exceptions);
        }

        $exceptions->render(function (\Symfony\Component\HttpKernel\Exception\NotFoundHttpException $e, \Illuminate\Http\Request $request) {
            if ($request->routeIs('public.menu')) {
                return response()->view('errors.menu-404', [], 404);
            }
        });

        $exceptions->render(function (\Throwable $e, \Illuminate\Http\Request $request) {
            if (! $request->expectsJson() && ! str_starts_with($request->path(), 'api/')) {
                return null;
            }

            if ($e instanceof \Illuminate\Database\Eloquent\ModelNotFoundException) {
                return response()->json(['success' => false, 'message' => 'Not found'], 404);
            }

            if ($e instanceof \Illuminate\Auth\AuthenticationException) {
                return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);
            }

            if ($e instanceof \Illuminate\Validation\ValidationException) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $e->errors(),
                ], 422);
            }

            if ($e instanceof \Illuminate\Http\Exceptions\ThrottleRequestsException) {
                return response()->json(['success' => false, 'message' => 'Too many requests. Slow down.'], 429);
            }

            if (app()->environment('production')) {
                return response()->json(['success' => false, 'message' => 'Server error'], 500);
            }

            return null;
        });
    })->create();
