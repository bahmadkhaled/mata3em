<div>
    <div class="mb-6 flex flex-wrap gap-2">
        @foreach ([
            '7' => '7 days',
            '30' => '30 days',
            'month' => 'This month',
        ] as $value => $label)
            <button
                type="button"
                wire:click="$set('range', '{{ $value }}')"
                class="rounded-lg px-4 py-2 text-sm font-medium transition {{ $range === $value ? 'bg-orange-500 text-white' : 'bg-white text-gray-700 ring-1 ring-gray-200 hover:bg-gray-50' }}"
            >
                {{ $label }}
            </button>
        @endforeach
    </div>

    <div class="mb-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-gray-500">Scans</p>
            <p class="mt-1 text-3xl font-bold text-gray-900">{{ number_format($scans) }}</p>
        </div>
        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-gray-500">Menu views</p>
            <p class="mt-1 text-3xl font-bold text-gray-900">{{ number_format($views) }}</p>
        </div>
        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-gray-500">WhatsApp clicks</p>
            <p class="mt-1 text-3xl font-bold text-gray-900">{{ number_format($whatsappClicks) }}</p>
        </div>
        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-gray-500">Click rate</p>
            <p class="mt-1 text-3xl font-bold text-gray-900">{{ $whatsappRate }}%</p>
        </div>
    </div>

    <div class="mb-8 grid gap-6 lg:grid-cols-3">
        <div class="lg:col-span-2 rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
            <h2 class="mb-4 font-semibold text-gray-900">Scan activity</h2>
            <div class="relative h-64 w-full">
                <canvas id="analyticsChart" wire:ignore></canvas>
            </div>
        </div>
        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
            <h2 class="mb-4 font-semibold text-gray-900">Top QR codes</h2>
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead>
                        <tr class="border-b border-gray-100 text-start text-gray-500">
                            <th class="pb-2 font-medium">Label</th>
                            <th class="pb-2 text-end font-medium">Scans</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse ($topQr as $qr)
                            <tr>
                                <td class="py-2 text-gray-900">{{ $qr->label }}</td>
                                <td class="py-2 text-end font-medium text-gray-700">{{ number_format($qr->scans_count) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="py-4 text-center text-gray-500">No data yet</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    @script
    <script>
        let analyticsChart = null;

        function renderAnalyticsChart(payload) {
            if (!payload?.labels) return;

            const ctx = document.getElementById('analyticsChart');
            if (!ctx || typeof Chart === 'undefined') return;

            if (analyticsChart) {
                analyticsChart.destroy();
            }

            analyticsChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: payload.labels,
                    datasets: [{
                        label: 'Scans',
                        data: payload.data,
                        borderColor: '#f97316',
                        backgroundColor: 'rgba(249, 115, 22, 0.1)',
                        fill: true,
                        tension: 0.35,
                    }],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } },
                },
            });
        }

        renderAnalyticsChart(@json($chartData));

        $wire.on('chart-updated', (payload) => {
            renderAnalyticsChart(payload.chart ?? payload);
        });
    </script>
    @endscript
</div>
