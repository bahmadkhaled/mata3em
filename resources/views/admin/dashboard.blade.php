@extends('layouts.admin')

@section('title', 'Dashboard')
@section('content')
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        @foreach ([
            ['Total tenants', $totalTenants],
            ['Active tenants', $activeTenants],
            ['Revenue (MRR est.)', '$' . number_format($totalRevenue, 0)],
            ['New this month', $newTenantsThisMonth],
        ] as [$label, $value])
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-slate-500">{{ $label }}</p>
                <p class="mt-1 text-3xl font-bold text-slate-900">{{ $value }}</p>
            </div>
        @endforeach
    </div>

    <h2 class="mt-8 text-lg font-semibold text-slate-900">System status</h2>
    <div class="mt-3 grid gap-4 md:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Last central backup</p>
            <p class="mt-1 font-semibold">{{ $lastCentralBackup ?? 'Never' }}</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Last tenant backup</p>
            <p class="mt-1 font-semibold">{{ $lastTenantBackup ?? 'Never' }}</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Disk free</p>
            <p class="mt-1 font-semibold">{{ $diskFree }}</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Failed queue jobs</p>
            <p class="mt-1 font-semibold {{ $failedJobs > 0 ? 'text-red-600' : '' }}">{{ $failedJobs }}</p>
        </div>
    </div>

    <div class="mt-8 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-200 px-5 py-4">
            <h2 class="font-semibold text-slate-900">Recent tenants</h2>
        </div>
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-4 py-3 text-start font-medium text-slate-600">Name</th>
                    <th class="px-4 py-3 text-start font-medium text-slate-600">Slug</th>
                    <th class="px-4 py-3 text-start font-medium text-slate-600">Plan</th>
                    <th class="px-4 py-3 text-start font-medium text-slate-600">Status</th>
                    <th class="px-4 py-3 text-start font-medium text-slate-600">Created</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ($recentTenants as $tenant)
                    <tr>
                        <td class="px-4 py-3 font-medium">{{ $tenant->name }}</td>
                        <td class="px-4 py-3 text-slate-600">{{ $tenant->slug }}</td>
                        <td class="px-4 py-3">{{ $tenant->plan?->name ?? '—' }}</td>
                        <td class="px-4 py-3">
                            <span class="rounded-full px-2 py-0.5 text-xs {{ $tenant->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ $tenant->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-slate-600">{{ $tenant->created_at->format('M j, Y') }}</td>
                        <td class="px-4 py-3 text-end">
                            <a href="{{ route('admin.tenants.show', $tenant) }}" class="font-medium text-indigo-600 hover:text-indigo-500">View</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection


