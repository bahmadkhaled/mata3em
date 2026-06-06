@extends('layouts.tenant', ['title' => 'Dashboard'])

@section('page-title', 'Dashboard')

@section('content')
    @inject('planLimits', 'App\Services\PlanLimits')

    @if (! $onboardingComplete)
        <div
            x-data="{ dismissed: localStorage.getItem('onboarding_checklist_dismissed') === '1' }"
            x-show="!dismissed"
            x-cloak
            class="mb-6 rounded-2xl border border-orange-200 bg-orange-50 p-5"
        >
            <div class="flex items-start justify-between gap-4">
                <div>
                    <h2 class="font-semibold text-gray-900">Complete your setup</h2>
                    <ul class="mt-3 space-y-2 text-sm text-gray-700">
                        <li>✅ Account created</li>
                        <li>{!! $hasBranch ? '✅' : '☐' !!} <a href="{{ route('tenant.branches') }}" class="underline">Add a branch</a></li>
                        <li>{!! $hasItem ? '✅' : '☐' !!} <a href="{{ route('tenant.menu') }}" class="underline">Add menu items</a></li>
                        <li>{!! $hasQr ? '✅' : '☐' !!} <a href="{{ route('tenant.qr-codes') }}" class="underline">Generate a QR code</a></li>
                    </ul>
                </div>
                <button type="button" @click="dismissed = true; localStorage.setItem('onboarding_checklist_dismissed', '1')" class="text-gray-500 hover:text-gray-700">Dismiss</button>
            </div>
        </div>
    @endif

    <div class="grid grid-cols-2 gap-5 lg:grid-cols-4">
        @foreach ([
            ['Total Branches', $branchesCount, $planLimits->maxBranches(), 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5'],
            ['Menu Items', $itemsCount, $planLimits->maxItems(), 'M4 6h16M4 10h16M4 14h16M4 18h16'],
            ['QR Codes', $qrCodesCount, null, 'M3 7h6v6H3V7zm12 0h6v6h-6V7z'],
            ['Scans Today', $scansToday, null, 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10'],
        ] as [$label, $value, $max, $icon])
            <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="mb-1 text-sm font-medium text-gray-500">{{ $label }}</p>
                        <p class="text-3xl font-black text-gray-900">{{ $value }}</p>
                        @if ($max)
                            <p class="mt-1 text-xs text-gray-400">of {{ $max }} allowed</p>
                        @endif
                    </div>
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-orange-50">
                        <svg class="h-6 w-6 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $icon }}"/></svg>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-8 grid gap-5 lg:grid-cols-3">
        <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm lg:col-span-2">
            <h2 class="font-semibold text-gray-900">Scans — Last 7 days</h2>
            <div class="relative mt-4 h-64 w-full">
                <canvas id="scansChart"></canvas>
            </div>
        </div>
        <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">
            <h2 class="font-semibold text-gray-900">Quick actions</h2>
            <div class="mt-4 space-y-2">
                <a href="{{ route('tenant.menu') }}" class="flex items-center gap-3 rounded-xl border border-gray-200 px-4 py-3 text-sm transition-colors hover:border-orange-500 hover:text-orange-500">+ Add menu item</a>
                <a href="{{ route('tenant.branches') }}" class="flex items-center gap-3 rounded-xl border border-gray-200 px-4 py-3 text-sm transition-colors hover:border-orange-500 hover:text-orange-500">+ Add branch</a>
                <a href="{{ route('tenant.qr-codes') }}" class="flex items-center gap-3 rounded-xl border border-gray-200 px-4 py-3 text-sm transition-colors hover:border-orange-500 hover:text-orange-500">⬇ Download QR</a>
                <a href="{{ route('tenant.menu.export-pdf') }}" class="flex items-center gap-3 rounded-xl border border-gray-200 px-4 py-3 text-sm transition-colors hover:border-orange-500 hover:text-orange-500">📄 Export PDF</a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        (function () {
            const canvas = document.getElementById('scansChart');
            if (!canvas) return;

            fetch(@json(route('tenant.dashboard.chart')))
                .then((r) => r.json())
                .then(({ labels, data }) => {
                    new Chart(canvas, {
                        type: 'line',
                        data: {
                            labels,
                            datasets: [{
                                label: 'Scans',
                                data,
                                borderColor: '#f97316',
                                backgroundColor: 'rgba(249,115,22,0.08)',
                                fill: true,
                                tension: 0.4,
                                pointRadius: 3,
                            }],
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            scales: {
                                x: { grid: { display: false } },
                                y: { beginAtZero: true, ticks: { stepSize: 1 }, grid: { display: false } },
                            },
                        },
                    });
                })
                .catch(() => {});
        })();
    </script>
@endsection
