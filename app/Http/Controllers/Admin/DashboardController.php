<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tenant;
use App\Support\SystemStatus;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $mrr = 0;
        $activeSubs = DB::table('subscriptions')
            ->whereIn('stripe_status', ['active', 'trialing'])
            ->whereNull('ends_at')
            ->pluck('tenant_id');

        $tenantsById = Tenant::query()->with('plan')->whereIn('id', $activeSubs)->get()->keyBy('id');
        foreach ($activeSubs as $tenantId) {
            $mrr += (float) ($tenantsById->get($tenantId)?->plan?->price_monthly ?? 0);
        }

        return view('admin.dashboard', [
            'totalTenants' => Tenant::query()->count(),
            'activeTenants' => Tenant::query()->where('is_active', true)->count(),
            'totalRevenue' => $mrr,
            'newTenantsThisMonth' => Tenant::query()
                ->whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->count(),
            'recentTenants' => Tenant::query()->with('plan')->latest()->take(5)->get(),
            'lastCentralBackup' => SystemStatus::lastCentralBackup(),
            'lastTenantBackup' => SystemStatus::lastTenantBackup(),
            'diskFree' => SystemStatus::diskFreeGb(),
            'failedJobs' => SystemStatus::failedJobsCount(),
        ]);
    }
}
