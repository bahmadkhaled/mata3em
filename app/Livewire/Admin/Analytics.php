<?php

namespace App\Livewire\Admin;

use App\Models\Plan;
use App\Models\Tenant;
use App\Services\Admin\TenantStatsCollector;
use Livewire\Component;

class Analytics extends Component
{
    public string $dateRange = '30';

    public string $planFilter = 'all';

    public string $sortBy = 'scans_30d';

    public string $sortDir = 'desc';

    public function refreshStats(): void
    {
        TenantStatsCollector::bust();
        TenantStatsCollector::collect(fresh: true);
        session()->flash('success', 'Analytics cache refreshed.');
    }

    public function updatedDateRange(): void
    {
        //
    }

    public function updatedPlanFilter(): void
    {
        //
    }

    public function sort(string $column): void
    {
        if ($this->sortBy === $column) {
            $this->sortDir = $this->sortDir === 'desc' ? 'asc' : 'desc';
        } else {
            $this->sortBy = $column;
            $this->sortDir = 'desc';
        }
    }

    public function getChartDataProperty(): array
    {
        return [
            'registrations' => $this->registrationsChart,
            'plans' => $this->plansChart,
            'topTenants' => $this->topTenantsChart,
        ];
    }

    public function getRegistrationsChartProperty(): array
    {
        $labels = [];
        $data = [];

        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $labels[] = $month->format('M Y');
            $data[] = Tenant::query()
                ->whereYear('created_at', $month->year)
                ->whereMonth('created_at', $month->month)
                ->count();
        }

        return ['labels' => $labels, 'data' => $data];
    }

    public function getPlansChartProperty(): array
    {
        $counts = Tenant::query()
            ->selectRaw('plan_id, count(*) as total')
            ->groupBy('plan_id')
            ->pluck('total', 'plan_id');

        $plans = Plan::query()->whereIn('id', $counts->keys())->get()->keyBy('id');
        $labels = [];
        $data = [];

        foreach ($counts as $planId => $total) {
            $labels[] = $plans->get($planId)?->name ?? 'No plan';
            $data[] = $total;
        }

        return ['labels' => $labels, 'data' => $data];
    }

    public function getTopTenantsChartProperty(): array
    {
        $rows = collect($this->tableRows)->sortByDesc('scans_30d')->take(10);

        return [
            'labels' => $rows->pluck('name')->all(),
            'data' => $rows->pluck('scans_30d')->all(),
        ];
    }

    public function getTableRowsProperty(): array
    {
        $stats = TenantStatsCollector::collect();
        $days = (int) $this->dateRange;

        $rows = [];
        foreach (Tenant::query()->with('plan')->orderBy('name')->get() as $tenant) {
            $s = $stats[$tenant->id] ?? null;
            if ($this->planFilter !== 'all' && (string) $tenant->plan_id !== $this->planFilter) {
                continue;
            }

            $scansPeriod = $s ? ($days <= 7 ? ($s['scans_today'] ?? 0) : ($s['scans_30d'] ?? 0)) : 0;

            $rows[] = [
                'id' => $tenant->id,
                'name' => $tenant->name,
                'plan' => $tenant->plan?->name ?? '—',
                'branches' => $s['branches'] ?? 0,
                'items' => $s['items'] ?? 0,
                'total_scans' => $s['total_scans'] ?? 0,
                'scans_30d' => $s['scans_30d'] ?? 0,
                'wa_clicks' => $s['wa_clicks'] ?? 0,
                'is_active' => $tenant->is_active,
                'url' => route('admin.tenants.show', $tenant),
            ];
        }

        usort($rows, function ($a, $b) {
            $cmp = ($a[$this->sortBy] ?? 0) <=> ($b[$this->sortBy] ?? 0);
            if (is_string($a[$this->sortBy] ?? null)) {
                $cmp = strcmp((string) ($a[$this->sortBy] ?? ''), (string) ($b[$this->sortBy] ?? ''));
            }

            return $this->sortDir === 'desc' ? -$cmp : $cmp;
        });

        return $rows;
    }

    public function getSummaryProperty(): array
    {
        $stats = TenantStatsCollector::collect();
        $totals = [
            'branches' => 0,
            'items' => 0,
            'scans_today' => 0,
            'scans_30d' => 0,
            'wa_clicks' => 0,
        ];

        foreach ($stats as $s) {
            if (! $s) {
                continue;
            }
            foreach ($totals as $key => $val) {
                $totals[$key] += $s[$key] ?? 0;
            }
        }

        return [
            'total_tenants' => Tenant::query()->count(),
            'active_tenants' => Tenant::query()->where('is_active', true)->count(),
            'trial_tenants' => Tenant::query()->whereNotNull('trial_ends_at')->where('trial_ends_at', '>', now())->count(),
            'total_scans_today' => $totals['scans_today'],
            'total_scans_30d' => $totals['scans_30d'],
            'total_wa_clicks' => $totals['wa_clicks'],
        ];
    }

    public function render()
    {
        return view('livewire.admin.analytics', [
            'summary' => $this->summary,
            'tableRows' => $this->tableRows,
            'plans' => Plan::query()->orderBy('name')->get(),
        ])->layout('layouts.admin', ['title' => 'Analytics']);
    }
}
