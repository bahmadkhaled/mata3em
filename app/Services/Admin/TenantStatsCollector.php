<?php

namespace App\Services\Admin;

use App\Models\Tenant;
use App\Models\Tenant\Analytic;
use App\Models\Tenant\Branch;
use App\Models\Tenant\Category;
use App\Models\Tenant\MenuItem;
use App\Models\Tenant\QrCode;
use Illuminate\Support\Facades\Cache;

class TenantStatsCollector
{
    public const CACHE_KEY = 'admin.tenant_stats';

    public const CACHE_TTL = 3600;

    /**
     * @return array<string, array<string, mixed>|null>
     */
    public static function collect(bool $fresh = false): array
    {
        if ($fresh) {
            Cache::forget(self::CACHE_KEY);
        }

        return Cache::remember(self::CACHE_KEY, self::CACHE_TTL, function () {
            $stats = [];

            foreach (Tenant::query()->where('is_active', true)->with('plan')->get() as $tenant) {
                try {
                    tenancy()->initialize($tenant);

                    $stats[$tenant->id] = [
                        'branches' => Branch::query()->count(),
                        'categories' => Category::query()->count(),
                        'items' => MenuItem::query()->count(),
                        'qr_codes' => QrCode::query()->count(),
                        'total_scans' => Analytic::query()->where('event', 'scan')->count(),
                        'scans_today' => Analytic::query()->where('event', 'scan')
                            ->whereDate('created_at', today())->count(),
                        'scans_30d' => Analytic::query()->where('event', 'scan')
                            ->where('created_at', '>=', now()->subDays(30))->count(),
                        'wa_clicks' => Analytic::query()->where('event', 'whatsapp_click')->count(),
                    ];

                    tenancy()->end();
                } catch (\Throwable) {
                    if (tenancy()->initialized) {
                        tenancy()->end();
                    }
                    $stats[$tenant->id] = null;
                }
            }

            return $stats;
        });
    }

    public static function bust(): void
    {
        Cache::forget(self::CACHE_KEY);
    }
}
