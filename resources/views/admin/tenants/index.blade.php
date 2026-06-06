@extends('layouts.admin')

@section('title', 'Tenants')
@section('content')
    <div class="mb-6 flex items-center justify-between">
        <h1 class="text-xl font-bold text-slate-900">Tenants</h1>
        <a href="{{ route('admin.tenants.create') }}"
           class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">
            + Add Tenant
        </a>
    </div>

    @if (session('success'))
        <div class="mb-5 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    <form method="GET" class="mb-6 flex flex-wrap gap-3">
        <input type="search" name="search" value="{{ request('search') }}" placeholder="Search name or slug"
               class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
        <select name="plan" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="">All plans</option>
            @foreach ($plans as $plan)
                <option value="{{ $plan->id }}" @selected(request('plan') == $plan->id)>{{ $plan->name }}</option>
            @endforeach
        </select>
        <select name="status" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="">All statuses</option>
            <option value="active" @selected(request('status') === 'active')>Active</option>
            <option value="inactive" @selected(request('status') === 'inactive')>Inactive</option>
            <option value="trial" @selected(request('status') === 'trial')>Trial</option>
        </select>
        <button type="submit" class="rounded-lg bg-indigo-500 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-600">Filter</button>
    </form>

    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-4 py-3 text-start">Name</th>
                    <th class="px-4 py-3 text-start">Slug</th>
                    <th class="px-4 py-3 text-start">Plan</th>
                    <th class="px-4 py-3 text-start">Branches</th>
                    <th class="px-4 py-3 text-start">Status</th>
                    <th class="px-4 py-3 text-start">Trial ends</th>
                    <th class="px-4 py-3 text-end">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ($tenants as $tenant)
                    <tr>
                        <td class="px-4 py-3 font-medium">{{ $tenant->name }}</td>
                        <td class="px-4 py-3 text-slate-600">{{ $tenant->slug }}</td>
                        <td class="px-4 py-3">{{ $tenant->plan?->name ?? '—' }}</td>
                        <td class="px-4 py-3">{{ $branchCounts[$tenant->id] ?? 0 }}</td>
                        <td class="px-4 py-3">
                            <span class="rounded-full px-2 py-0.5 text-xs {{ $tenant->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ $tenant->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-slate-600">{{ $tenant->trial_ends_at?->format('M j, Y') ?? '—' }}</td>
                        <td class="px-4 py-3 text-end space-x-2">
                            <a href="{{ route('admin.tenants.show', $tenant) }}" class="font-medium text-indigo-600 hover:text-indigo-500">View</a>
                            @if (config('moviyum.impersonation_enabled'))
                                <form method="POST" action="{{ route('admin.tenants.impersonate', $tenant) }}" class="inline">
                                    @csrf
                                    <button type="submit" class="text-sm text-indigo-600 hover:underline">Impersonate</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $tenants->links() }}</div>
@endsection


