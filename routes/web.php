<?php

use App\Http\Controllers\Admin\AnalyticsController;
use App\Http\Controllers\Admin\BlogController as AdminBlogController;
use App\Http\Controllers\Admin\ImpersonationController;
use App\Http\Controllers\Admin\SettingsController as AdminSettingsController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\MarketingController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PlanController;
use App\Http\Controllers\Admin\TenantController;
use App\Livewire\Admin\Analytics as AdminAnalyticsLivewire;
use App\Http\Controllers\TenantRegistrationController;
use App\Http\Controllers\WebhookController;
use Illuminate\Support\Facades\Route;

Route::post('/stripe/webhook', [WebhookController::class, 'handleWebhook'])
    ->name('cashier.webhook');

Route::get('/api/domain-check', \App\Http\Controllers\Api\DomainCheckController::class)
    ->name('api.domain-check');

Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');

foreach (config('tenancy.central_domains') as $domain) {
    Route::domain($domain)->middleware('web')->group(function () {
        Route::get('/', [MarketingController::class, 'home'])->name('home');
        Route::get('/features', [MarketingController::class, 'features'])->name('marketing.features');
        Route::get('/pricing', [MarketingController::class, 'pricing'])->name('marketing.pricing');
        Route::get('/about', [MarketingController::class, 'about'])->name('marketing.about');
        Route::get('/contact', [MarketingController::class, 'contact'])->name('marketing.contact');
        Route::post('/contact', [MarketingController::class, 'sendContact'])
            ->middleware('throttle:contact-form')
            ->name('marketing.contact.send');
        Route::get('/demo', [MarketingController::class, 'demo'])->name('marketing.demo');
        Route::get('/menu-demo', [MarketingController::class, 'demo'])->name('marketing.menu-demo');
        Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
        Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');

        Route::get('/register', [TenantRegistrationController::class, 'showForm'])->name('register');
        Route::post('/register', [TenantRegistrationController::class, 'store']);

        Route::get('/login', [\App\Http\Controllers\Auth\LoginController::class, 'showLoginForm'])->name('login');
        Route::post('/login', [\App\Http\Controllers\Auth\LoginController::class, 'login']);
        Route::post('/logout', [\App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('logout');

        Route::prefix('admin')->name('admin.')->group(function () {
            Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
            Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
            Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        });

        Route::prefix('admin')->name('admin.')->middleware('auth:admin')->group(function () {
            Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
            Route::get('/tenants', [TenantController::class, 'index'])->name('tenants');
            Route::get('/tenants/create', [TenantController::class, 'create'])->name('tenants.create');
            Route::post('/tenants', [TenantController::class, 'store'])->name('tenants.store');
            Route::get('/tenants/{tenant}', [TenantController::class, 'show'])->name('tenants.show');
            Route::post('/tenants/{tenant}/suspend', [TenantController::class, 'suspend'])->name('tenants.suspend');
            Route::post('/tenants/{tenant}/unsuspend', [TenantController::class, 'unsuspend'])->name('tenants.unsuspend');
            Route::delete('/tenants/{tenant}', [TenantController::class, 'destroy'])->name('tenants.destroy');
            Route::get('/plans', [PlanController::class, 'index'])->name('plans');
            Route::post('/plans', [PlanController::class, 'store'])->name('plans.store');
            Route::patch('/plans/{plan}', [PlanController::class, 'update'])->name('plans.update');
            Route::get('/analytics', AdminAnalyticsLivewire::class)->name('analytics');
            Route::get('/analytics/tenants', [AnalyticsController::class, 'tenants'])->name('analytics.tenants');
            Route::get('/analytics/revenue', [AnalyticsController::class, 'revenue'])->name('analytics.revenue');
            Route::get('/analytics/export', [AnalyticsController::class, 'export'])->name('analytics.export');

            Route::post('/tenants/{tenant}/impersonate', [ImpersonationController::class, 'start'])
                ->name('tenants.impersonate');

            Route::get('/settings', [AdminSettingsController::class, 'index'])->name('settings');
            Route::post('/settings', [AdminSettingsController::class, 'update'])->name('settings.update');

            Route::get('/blog', [AdminBlogController::class, 'index'])->name('blog.index');
            Route::get('/blog/create', [AdminBlogController::class, 'create'])->name('blog.create');
            Route::post('/blog', [AdminBlogController::class, 'store'])->name('blog.store');
            Route::get('/blog/{blog}/edit', [AdminBlogController::class, 'edit'])->name('blog.edit');
            Route::patch('/blog/{blog}', [AdminBlogController::class, 'update'])->name('blog.update');
            Route::delete('/blog/{blog}', [AdminBlogController::class, 'destroy'])->name('blog.destroy');
            Route::patch('/blog/{blog}/toggle-publish', [AdminBlogController::class, 'togglePublish'])->name('blog.toggle-publish');
        });
    });
}
