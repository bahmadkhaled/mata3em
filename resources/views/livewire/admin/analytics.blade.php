<div>
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <div class="flex flex-wrap gap-3">
            <select wire:model.live="dateRange" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                <option value="7">Last 7 days</option>
                <option value="30">Last 30 days</option>
                <option value="90">Last 90 days</option>
                <option value="365">Last year</option>
            </select>
            <select wire:model.live="planFilter" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                <option value="all">All plans</option>
                @foreach ($plans as $plan)
                    <option value="{{ $plan->id }}">{{ $plan->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex gap-2">
            <button type="button" wire:click="refreshStats" class="rounded-lg border border-slate-300 px-4 py-2 text-sm hover:bg-slate-50">Refresh stats</button>
            <a href="{{ route('admin.analytics.export') }}" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white">Export CSV</a>
            <a href="{{ route('admin.analytics.tenants') }}" class="rounded-lg border px-4 py-2 text-sm">All tenants</a>
            <a href="{{ route('admin.analytics.revenue') }}" class="rounded-lg border px-4 py-2 text-sm">Revenue</a>
        </div>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ([
            ['Total tenants', $summary['total_tenants']],
            ['Active tenants', $summary['active_tenants']],
            ['Trial tenants', $summary['trial_tenants']],
            ['Scans today', number_format($summary['total_scans_today'])],
            ['Scans (30d)', number_format($summary['total_scans_30d'])],
            ['WA clicks', number_format($summary['total_wa_clicks'])],
        ] as [$label, $value])
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-slate-500">{{ $label }}</p>
                <p class="mt-1 text-2xl font-bold">{{ $value }}</p>
            </div>
        @endforeach
    </div>

    <div class="mt-8 grid gap-6 lg:grid-cols-2" x-data="{
        init() {
            const d = @js($this->chartData);
            if (typeof Chart === 'undefined') return;
            new Chart(this.$refs.reg, { type: 'line', data: { labels: d.registrations.labels, datasets: [{ label: 'Registrations', data: d.registrations.data, borderColor: '#6366f1', tension: .3 }] }, options: { responsive: true } });
            new Chart(this.$refs.plans, { type: 'doughnut', data: { labels: d.plans.labels, datasets: [{ data: d.plans.data, backgroundColor: ['#f97316','#6366f1','#22c55e','#eab308'] }] }, options: { responsive: true } });
            new Chart(this.$refs.top, { type: 'bar', data: { labels: d.topTenants.labels, datasets: [{ label: 'Scans 30d', data: d.topTenants.data, backgroundColor: '#f97316' }] }, options: { responsive: true, indexAxis: 'y' } });
        }
    }">
        <div class="rounded-xl border bg-white p-6 lg:col-span-1">
            <h3 class="font-semibold">New registrations</h3>
            <canvas x-ref="reg" class="mt-4 h-64"></canvas>
        </div>
        <div class="rounded-xl border bg-white p-6">
            <h3 class="font-semibold">Tenants by plan</h3>
            <canvas x-ref="plans" class="mt-4 h-64"></canvas>
        </div>
        <div class="rounded-xl border bg-white p-6 lg:col-span-2">
            <h3 class="font-semibold">Top tenants by scans (30d)</h3>
            <canvas x-ref="top" class="mt-4 h-72"></canvas>
        </div>
    </div>

    <div class="mt-8 overflow-x-auto rounded-xl border bg-white">
        <table class="min-w-full text-sm">
            <thead class="bg-slate-50">
                <tr>
                    @foreach (['name' => 'Name', 'plan' => 'Plan', 'branches' => 'Branches', 'items' => 'Items', 'total_scans' => 'Total scans', 'scans_30d' => '30d scans', 'wa_clicks' => 'WA clicks'] as $col => $label)
                        <th class="cursor-pointer px-4 py-3 text-start" wire:click="sort('{{ $col }}')">{{ $label }}</th>
                    @endforeach
                    <th class="px-4 py-3">Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($tableRows as $row)
                    <tr class="border-t">
                        <td class="px-4 py-2"><a href="{{ $row['url'] }}" class="font-medium text-indigo-600">{{ $row['name'] }}</a></td>
                        <td class="px-4 py-2">{{ $row['plan'] }}</td>
                        <td class="px-4 py-2">{{ $row['branches'] }}</td>
                        <td class="px-4 py-2">{{ $row['items'] }}</td>
                        <td class="px-4 py-2">{{ number_format($row['total_scans']) }}</td>
                        <td class="px-4 py-2">{{ number_format($row['scans_30d']) }}</td>
                        <td class="px-4 py-2">{{ number_format($row['wa_clicks']) }}</td>
                        <td class="px-4 py-2">{{ $row['is_active'] ? 'Active' : 'Inactive' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</div>

