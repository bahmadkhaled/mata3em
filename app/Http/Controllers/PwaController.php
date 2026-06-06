<?php

namespace App\Http\Controllers;

use App\Models\Tenant\QrCode;
use App\Services\PlanLimits;
use Illuminate\Http\JsonResponse;

class PwaController extends Controller
{
    public function manifest(string $token): JsonResponse
    {
        $qrCode = QrCode::query()->with('branch')->where('token', $token)->firstOrFail();
        $branch = $qrCode->branch;
        $locale = request()->get('lang', tenant('default_locale') ?? 'en');
        if (! in_array($locale, ['en', 'ar', 'fr'], true)) {
            $locale = 'en';
        }

        $branchName = $branch->getTranslation('name', $locale) ?: $branch->getTranslation('name', 'en');
        $brandColor = tenant('brand_color') ?? '#f97316';

        $whiteLabel = false;
        try {
            $whiteLabel = app(PlanLimits::class)->canWhiteLabel();
        } catch (\Throwable) {
            //
        }

        $manifest = [
            'name' => $whiteLabel ? $branchName : "{$branchName} Menu",
            'short_name' => $whiteLabel ? mb_substr($branchName, 0, 12) : 'Menu',
            'description' => 'Scan, browse and order',
            'start_url' => "/m/{$token}",
            'display' => 'standalone',
            'orientation' => 'portrait',
            'background_color' => $brandColor,
            'theme_color' => $brandColor,
            'icons' => [
                ['src' => '/pwa/icon-192.png', 'sizes' => '192x192', 'type' => 'image/png'],
                ['src' => '/pwa/icon-512.png', 'sizes' => '512x512', 'type' => 'image/png'],
                ['src' => '/pwa/icon-512.png', 'sizes' => '512x512', 'type' => 'image/png', 'purpose' => 'maskable'],
            ],
        ];

        return response()->json($manifest, 200, [
            'Content-Type' => 'application/manifest+json',
        ]);
    }
}
