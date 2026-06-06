@extends('layouts.admin')

@section('title', 'Analytics')
@section('content')
    <div class="grid gap-6 lg:grid-cols-2">
        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <p class="text-sm text-slate-500">Total QR scans (all tenants)</p>
            <p class="mt-2 text-4xl font-bold text-slate-900">{{ number_format($totalScans) }}</p>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="font-semibold">New registrations (6 months)</h2>
            <canvas id="registrationsChart" class="mt-4 h-64 w-full"></canvas>
        </div>
    </div>

    <div class="mt-8 rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        <h2 class="font-semibold">Top tenants by scans</h2>
        <table class="mt-4 min-w-full text-sm">
            <thead>
                <tr class="border-b border-slate-200 text-slate-500">
                    <th class="py-2 text-start">Tenant</th>
                    <th class="py-2 text-end">Scans</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($topTenants as $row)
                    <tr class="border-b border-slate-100">
                        <td class="py-2 font-medium">{{ $row['tenant']->name }}</td>
                        <td class="py-2 text-end">{{ number_format($row['scans']) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        new Chart(document.getElementById('registrationsChart'), {
            type: 'bar',
            data: {
                labels: @json(collect($registrations)->pluck('label')),
                datasets: [{
                    label: 'Registrations',
                    data: @json(collect($registrations)->pluck('count')),
                    backgroundColor: '#6366f1',
                    borderRadius: 6,
                }],
            },
            options: { responsive: true, maintainAspectRatio: false, scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } } },
        });
    </script>
@endsection


