<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use App\Models\Tenant;
use App\Services\Admin\TenantStatsCollector;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AnalyticsController extends Controller
{
    public function tenants(Request $request): View
    {
        $stats = TenantStatsCollector::collect();
        $tenants = Tenant::query()->with('plan')->orderBy('name')->get();

        $rows = $tenants->map(function (Tenant $tenant) use ($stats) {
            $s = $stats[$tenant->id] ?? null;

            return [
                'tenant' => $tenant,
                'stats' => $s,
            ];
        });

        if ($request->filled('plan') && $request->plan !== 'all') {
            $rows = $rows->filter(fn ($r) => (string) $r['tenant']->plan_id === (string) $request->plan);
        }

        if ($request->filled('status') && $request->status !== 'all') {
            $rows = $rows->filter(function ($r) use ($request) {
                $tenant = $r['tenant'];
                if ($request->status === 'active') {
                    return $tenant->is_active;
                }
                if ($request->status === 'inactive') {
                    return ! $tenant->is_active;
                }
                if ($request->status === 'trial') {
                    return $tenant->onTrial();
                }

                return true;
            });
        }

        if ($request->filled('registered_from')) {
            $rows = $rows->filter(fn ($r) => $r['tenant']->created_at?->gte($request->date('registered_from')));
        }

        if ($request->filled('registered_to')) {
            $rows = $rows->filter(fn ($r) => $r['tenant']->created_at?->lte($request->date('registered_to')->endOfDay()));
        }

        $sortBy = $request->get('sort', 'scans_30d');
        $sortDir = $request->get('dir', 'desc') === 'asc' ? 'asc' : 'desc';

        $rows = $rows->sortBy(function ($r) use ($sortBy) {
            $s = $r['stats'] ?? [];

            return match ($sortBy) {
                'name' => $r['tenant']->name,
                'branches' => $s['branches'] ?? 0,
                'items' => $s['items'] ?? 0,
                'total_scans' => $s['total_scans'] ?? 0,
                'wa_clicks' => $s['wa_clicks'] ?? 0,
                'registered' => $r['tenant']->created_at?->timestamp ?? 0,
                default => $s['scans_30d'] ?? 0,
            };
        }, SORT_REGULAR, $sortDir === 'desc');

        $page = max(1, (int) $request->get('page', 1));
        $perPage = 25;
        $paginated = new \Illuminate\Pagination\LengthAwarePaginator(
            $rows->forPage($page, $perPage)->values(),
            $rows->count(),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return view('admin.analytics.tenants', [
            'rows' => $paginated,
            'plans' => Plan::query()->orderBy('name')->get(),
        ]);
    }

    public function revenue(): View
    {
        $activeSubscriptions = DB::table('subscriptions')
            ->whereIn('stripe_status', ['active', 'trialing'])
            ->whereNull('ends_at')
            ->get();

        $tenants = Tenant::query()->with('plan')->get()->keyBy('id');

        $mrr = 0;
        $byPlan = [];
        foreach ($activeSubscriptions as $sub) {
            $tenant = $tenants->get($sub->tenant_id);
            $monthly = (float) ($tenant?->plan?->price_monthly ?? 0);
            $mrr += $monthly;
            $planName = $tenant?->plan?->name ?? 'Unknown';
            $byPlan[$planName] = ($byPlan[$planName] ?? 0) + $monthly;
        }

        $newByMonth = [];
        $churnByMonth = [];
        for ($i = 11; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $key = $month->format('Y-m');
            $newByMonth[$key] = [
                'label' => $month->format('M Y'),
                'count' => DB::table('subscriptions')
                    ->whereYear('created_at', $month->year)
                    ->whereMonth('created_at', $month->month)
                    ->count(),
            ];
            $churnByMonth[$key] = [
                'label' => $month->format('M Y'),
                'count' => DB::table('subscriptions')
                    ->whereNotNull('ends_at')
                    ->whereYear('ends_at', $month->year)
                    ->whereMonth('ends_at', $month->month)
                    ->count(),
            ];
        }

        $recent = DB::table('subscriptions')
            ->orderByDesc('created_at')
            ->limit(20)
            ->get()
            ->map(function ($sub) use ($tenants) {
                $tenant = $tenants->get($sub->tenant_id);

                return [
                    'tenant' => $tenant,
                    'plan' => $tenant?->plan?->name ?? '—',
                    'status' => $sub->stripe_status,
                    'started' => $sub->created_at,
                    'amount' => $tenant?->plan?->price_monthly ?? 0,
                ];
            });

        return view('admin.analytics.revenue', [
            'mrr' => $mrr,
            'arr' => $mrr * 12,
            'byPlan' => $byPlan,
            'newByMonth' => array_values($newByMonth),
            'churnByMonth' => array_values($churnByMonth),
            'recent' => $recent,
        ]);
    }

    public function export(): StreamedResponse
    {
        $stats = TenantStatsCollector::collect();
        $tenants = Tenant::query()->with('plan')->orderBy('name')->get();
        $filename = 'moviyum-analytics-'.now()->format('Y-m-d').'.csv';

        return response()->streamDownload(function () use ($tenants, $stats) {
            $out = fopen('php://output', 'w');
            fputcsv($out, [
                'Tenant', 'Slug', 'Plan', 'Branches', 'Items', 'Total scans',
                'Scans 30d', 'WA clicks', 'Registered', 'Status',
            ]);

            foreach ($tenants as $tenant) {
                $s = $stats[$tenant->id] ?? [];
                fputcsv($out, [
                    $tenant->name,
                    $tenant->slug,
                    $tenant->plan?->name ?? '',
                    $s['branches'] ?? '',
                    $s['items'] ?? '',
                    $s['total_scans'] ?? '',
                    $s['scans_30d'] ?? '',
                    $s['wa_clicks'] ?? '',
                    $tenant->created_at?->toDateString(),
                    $tenant->is_active ? 'active' : 'inactive',
                ]);
            }

            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv',
        ]);
    }
}
