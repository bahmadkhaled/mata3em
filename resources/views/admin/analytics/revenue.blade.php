@extends('layouts.admin')
@section('title', 'Revenue')
@section('content')
    <a href="{{ route('admin.analytics') }}" class="text-sm text-indigo-600">← Analytics</a>
    <div class="mt-6 grid gap-4 sm:grid-cols-3">
        <div class="rounded-xl border bg-white p-6"><p class="text-sm text-slate-500">MRR</p><p class="text-3xl font-bold">${{ number_format($mrr, 2) }}</p></div>
        <div class="rounded-xl border bg-white p-6"><p class="text-sm text-slate-500">ARR</p><p class="text-3xl font-bold">${{ number_format($arr, 2) }}</p></div>
    </div>
    <div class="mt-8 grid gap-6 lg:grid-cols-2">
        <div class="rounded-xl border bg-white p-6">
            <h3 class="font-semibold">New subscriptions</h3>
            <canvas id="newSubs" class="mt-4 h-64"></canvas>
        </div>
        <div class="rounded-xl border bg-white p-6">
            <h3 class="font-semibold">Revenue by plan</h3>
            <canvas id="planPie" class="mt-4 h-64"></canvas>
        </div>
    </div>
    <div class="mt-8 rounded-xl border bg-white p-6">
        <h3 class="font-semibold">Recent subscriptions</h3>
        <table class="mt-4 min-w-full text-sm">
            <thead><tr class="text-slate-500"><th class="py-2 text-start">Tenant</th><th>Plan</th><th>Amount</th><th>Status</th><th>Started</th></tr></thead>
            <tbody>
                @foreach ($recent as $row)
                    <tr class="border-t"><td class="py-2">{{ $row['tenant']?->name ?? '—' }}</td><td>{{ $row['plan'] }}</td><td>${{ number_format($row['amount'], 2) }}</td><td>{{ $row['status'] }}</td><td>{{ $row['started'] }}</td></tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        new Chart(document.getElementById('newSubs'), { type: 'line', data: { labels: @json(collect($newByMonth)->pluck('label')), datasets: [{ data: @json(collect($newByMonth)->pluck('count')), borderColor: '#6366f1' }] } });
        new Chart(document.getElementById('planPie'), { type: 'pie', data: { labels: @json(array_keys($byPlan)), datasets: [{ data: @json(array_values($byPlan)) }] } });
    </script>
@endsection

