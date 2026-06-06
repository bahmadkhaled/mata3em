<?php

declare(strict_types=1);

use App\Http\Controllers\Auth\EmailVerificationController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\Auth\TenantLoginController;
use App\Http\Controllers\ImpersonationController;
use App\Http\Controllers\PublicMenuController;
use App\Http\Controllers\PwaController;
use App\Http\Controllers\Tenant\BillingController;
use App\Http\Controllers\Tenant\DashboardController;
use App\Http\Controllers\Tenant\MenuPdfController;
use App\Http\Controllers\Tenant\OnboardingController;
use App\Http\Controllers\Tenant\QrCodeDownloadController;
use App\Http\Controllers\Tenant\SettingsController;
use App\Livewire\Tenant\Settings;
use App\Http\Middleware\SetTenantAuthGuard;
use App\Http\Middleware\TrackQrScan;
use App\Livewire\Tenant\Analytics;
use App\Livewire\Tenant\BranchManager;
use App\Livewire\Tenant\MenuBuilder;
use App\Livewire\Tenant\QrManager;
use Illuminate\Support\Facades\Route;
use Stancl\Tenancy\Middleware\InitializeTenancyByDomain;
use Stancl\Tenancy\Middleware\PreventAccessFromCentralDomains;
use Stancl\Tenancy\Middleware\ScopeSessions;

Route::middleware([
    'web',
    InitializeTenancyByDomain::class,
    PreventAccessFromCentralDomains::class,
    ScopeSessions::class,
])->group(function () {
    Route::get('/pwa/manifest/{token}', [PwaController::class, 'manifest'])->name('pwa.manifest');

    Route::get('/m/{branch_token}', [PublicMenuController::class, 'show'])
        ->middleware(['throttle:public-menu', TrackQrScan::class, 'cache.public-menu'])
        ->name('public.menu');

    Route::post('/m/{branch_token}/whatsapp-click', [PublicMenuController::class, 'trackWhatsapp'])
        ->name('public.menu.whatsapp');

    Route::post('/api/track', \App\Http\Controllers\Api\TrackController::class)
        ->middleware('throttle:api-track')
        ->name('api.track');

    Route::get('/', [PublicMenuController::class, 'showDefault'])->name('public.menu.default');

    Route::get('/impersonation/authenticate', [ImpersonationController::class, 'authenticate'])
        ->name('impersonation.authenticate');
    Route::post('/impersonation/stop', [ImpersonationController::class, 'stop'])
        ->name('impersonation.stop');

    Route::get('/login', [TenantLoginController::class, 'showLoginForm'])->name('tenant.login');
    Route::post('/login', [TenantLoginController::class, 'login']);
    Route::post('/logout', [TenantLoginController::class, 'logout'])->name('tenant.logout');

    Route::get('/forgot-password', [PasswordResetController::class, 'showForgotForm'])->name('tenant.password.forgot');
    Route::post('/forgot-password', [PasswordResetController::class, 'sendResetLink'])->name('tenant.password.email');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'showResetForm'])->name('tenant.password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'resetPassword'])->name('tenant.password.update');

    Route::middleware([SetTenantAuthGuard::class, 'auth:tenant', 'tenant.locale'])->group(function () {
        Route::get('/email/verify', [EmailVerificationController::class, 'notice'])->name('verification.notice');
        Route::get('/email/verify/{id}/{hash}', [EmailVerificationController::class, 'verify'])
            ->middleware(['signed', 'throttle:6,1'])
            ->name('verification.verify');
        Route::post('/email/verification-notification', [EmailVerificationController::class, 'send'])
            ->middleware('throttle:6,1')
            ->name('verification.send');

        Route::get('/billing', [BillingController::class, 'index'])->name('tenant.billing.index');
        Route::post('/billing/checkout', [BillingController::class, 'checkout'])->name('tenant.billing.checkout');
        Route::get('/billing/success', [BillingController::class, 'success'])->name('tenant.billing.success');
        Route::get('/billing/portal', [BillingController::class, 'portal'])->name('tenant.billing.portal');

        Route::post('/onboarding/skip', [OnboardingController::class, 'skip'])->name('tenant.onboarding.skip');
        Route::get('/onboarding/{step}', [OnboardingController::class, 'show'])->whereNumber('step')->name('tenant.onboarding.step');
        Route::post('/onboarding/{step}', [OnboardingController::class, 'store'])->whereNumber('step')->name('tenant.onboarding.store');
    });

    Route::middleware([SetTenantAuthGuard::class, 'auth:tenant', 'tenant.locale', 'verified', 'enforce.plan', 'onboarding'])->group(function () {
        Route::post('/settings/locale', [SettingsController::class, 'setLocale'])->name('tenant.settings.locale');

        Route::get('/menu/export-pdf', [MenuPdfController::class, 'export'])->name('tenant.menu.export-pdf');
        Route::get('/menu/export-pdf/{branch_id}', [MenuPdfController::class, 'export'])->name('tenant.menu.export-pdf.branch');
        Route::get('/menu/preview-pdf/{branch_id}', [MenuPdfController::class, 'preview'])->name('tenant.menu.preview-pdf');
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('tenant.dashboard');
        Route::get('/dashboard/chart-data', [DashboardController::class, 'chartData'])->name('tenant.dashboard.chart');
        Route::get('/qr-codes/{qrCode}/download', QrCodeDownloadController::class)->name('tenant.qr.download');

        Route::get('/menu', MenuBuilder::class)->name('tenant.menu');
        Route::get('/branches', BranchManager::class)->name('tenant.branches');
        Route::get('/qr-codes', QrManager::class)->name('tenant.qr-codes');
        Route::get('/analytics', Analytics::class)->name('tenant.analytics');

        Route::get('/settings', Settings::class)->name('tenant.settings');
    });
});
