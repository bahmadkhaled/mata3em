<?php

use App\Http\Controllers\Api\V1;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->name('api.v1.')->group(function () {
    Route::get('/', fn () => response()->json([
        'name' => 'MoviYum API',
        'version' => 'v1',
        'endpoints' => [
            'POST /api/v1/auth/login',
            'POST /api/v1/auth/logout',
            'GET  /api/v1/auth/me',
            'GET  /api/v1/menu/{token}',
            'POST /api/v1/track',
            'GET  /api/v1/dashboard/summary',
            'GET|POST /api/v1/branches',
            'GET|PUT|DELETE /api/v1/branches/{id}',
            'PATCH /api/v1/branches/{id}/toggle',
            'GET|POST /api/v1/categories',
            'GET|PUT|DELETE /api/v1/categories/{id}',
            'PATCH /api/v1/categories/reorder',
            'GET|POST /api/v1/items',
            'GET|PUT|DELETE /api/v1/items/{id}',
            'PATCH /api/v1/items/{id}/toggle',
            'PATCH /api/v1/items/reorder',
            'POST /api/v1/items/{id}/images',
            'DELETE /api/v1/items/{id}/images/{mediaId}',
            'GET|POST /api/v1/qr-codes',
            'GET|DELETE /api/v1/qr-codes/{id}',
            'GET /api/v1/analytics/summary',
            'GET|PUT /api/v1/settings',
            'POST /api/v1/settings/logo',
        ],
    ]))->name('index');

    Route::post('auth/login', [V1\AuthController::class, 'login'])
        ->middleware(['tenant.api', 'throttle:10,1']);

    Route::middleware(['tenant.api', 'throttle:60,1'])->group(function () {
        Route::get('menu/{token}', [V1\PublicMenuController::class, 'show']);
        Route::post('track', [V1\TrackController::class, 'store']);
    });

    Route::middleware(['tenant.api', 'auth:sanctum', 'throttle:120,1'])->group(function () {
        Route::post('auth/logout', [V1\AuthController::class, 'logout']);
        Route::get('auth/me', [V1\AuthController::class, 'me']);

        Route::get('dashboard/summary', [V1\DashboardController::class, 'summary']);

        Route::get('branches', [V1\BranchController::class, 'index']);
        Route::post('branches', [V1\BranchController::class, 'store']);
        Route::get('branches/{id}', [V1\BranchController::class, 'show']);
        Route::put('branches/{id}', [V1\BranchController::class, 'update']);
        Route::delete('branches/{id}', [V1\BranchController::class, 'destroy']);
        Route::patch('branches/{id}/toggle', [V1\BranchController::class, 'toggle']);

        Route::get('categories', [V1\CategoryController::class, 'index']);
        Route::post('categories', [V1\CategoryController::class, 'store']);
        Route::get('categories/{id}', [V1\CategoryController::class, 'show']);
        Route::put('categories/{id}', [V1\CategoryController::class, 'update']);
        Route::delete('categories/{id}', [V1\CategoryController::class, 'destroy']);
        Route::patch('categories/reorder', [V1\CategoryController::class, 'reorder']);

        Route::get('items', [V1\MenuItemController::class, 'index']);
        Route::post('items', [V1\MenuItemController::class, 'store']);
        Route::get('items/{id}', [V1\MenuItemController::class, 'show']);
        Route::put('items/{id}', [V1\MenuItemController::class, 'update']);
        Route::delete('items/{id}', [V1\MenuItemController::class, 'destroy']);
        Route::patch('items/{id}/toggle', [V1\MenuItemController::class, 'toggle']);
        Route::patch('items/reorder', [V1\MenuItemController::class, 'reorder']);
        Route::post('items/{id}/images', [V1\MenuItemController::class, 'addImage']);
        Route::delete('items/{id}/images/{mediaId}', [V1\MenuItemController::class, 'removeImage']);

        Route::get('qr-codes', [V1\QrCodeController::class, 'index']);
        Route::post('qr-codes', [V1\QrCodeController::class, 'store']);
        Route::get('qr-codes/{id}', [V1\QrCodeController::class, 'show']);
        Route::delete('qr-codes/{id}', [V1\QrCodeController::class, 'destroy']);

        Route::get('analytics/summary', [V1\AnalyticsController::class, 'summary']);

        Route::get('settings', [V1\SettingsController::class, 'index']);
        Route::put('settings', [V1\SettingsController::class, 'update']);
        Route::post('settings/logo', [V1\SettingsController::class, 'uploadLogo']);
    });
});
