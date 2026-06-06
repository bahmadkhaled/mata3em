<?php

namespace App\Providers;

use App\Events\TenantPlanUpdated;
use App\Listeners\SyncTenantPlanFromSubscription;
use App\Models\Plan;
use App\Models\Tenant;
use App\Models\Tenant\MenuItem;
use App\Observers\MenuItemObserver;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Laravel\Cashier\Cashier;
use Laravel\Sanctum\Sanctum;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Sanctum::usePersonalAccessTokenModel(\App\Models\Tenant\PersonalAccessToken::class);

        if ($this->app->environment('testing')) {
            config(['sanctum.guard' => []]);
        }

        Cashier::useCustomerModel(Tenant::class);

        Event::listen(TenantPlanUpdated::class, SyncTenantPlanFromSubscription::class);

        RateLimiter::for('public-menu', function (Request $request) {
            return Limit::perMinute(60)->by($request->ip());
        });

        RateLimiter::for('contact-form', function (Request $request) {
            return Limit::perMinute(3)->by($request->ip());
        });

        RateLimiter::for('api-track', function (Request $request) {
            return Limit::perMinute(120)->by($request->ip());
        });

        MenuItem::observe(MenuItemObserver::class);

        View::composer('marketing.*', function ($view) {
            if (! array_key_exists('plans', $view->getData())) {
                $view->with('plans', Plan::query()->where('is_active', true)->orderBy('price_monthly')->get());
            }
        });
    }
}
