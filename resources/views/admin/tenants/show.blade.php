@extends('layouts.admin')

@section('title', $tenant->name)
@section('content')
    <div class="grid gap-6 lg:grid-cols-2">
        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-semibold">{{ $tenant->name }}</h2>
            <dl class="mt-4 space-y-2 text-sm">
                <div class="flex justify-between"><dt class="text-slate-500">Slug</dt><dd>{{ $tenant->slug }}</dd></div>
                <div class="flex justify-between"><dt class="text-slate-500">Domain</dt><dd>{{ $tenant->domains->first()?->domain ?? '—' }}</dd></div>
                <div class="flex justify-between"><dt class="text-slate-500">Plan</dt><dd>{{ $tenant->plan?->name ?? '—' }}</dd></div>
                <div class="flex justify-between"><dt class="text-slate-500">Status</dt><dd>{{ $tenant->is_active ? 'Active' : 'Inactive' }}</dd></div>
                <div class="flex justify-between"><dt class="text-slate-500">Trial ends</dt><dd>{{ $tenant->trial_ends_at?->format('M j, Y') ?? '—' }}</dd></div>
            </dl>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-semibold">Tenant stats</h2>
            <dl class="mt-4 grid grid-cols-2 gap-3 text-sm">
                @foreach ($stats as $key => $value)
                    <div class="rounded-lg bg-slate-50 p-3">
                        <dt class="text-slate-500 capitalize">{{ str_replace('_', ' ', $key) }}</dt>
                        <dd class="text-xl font-bold">{{ $value }}</dd>
                    </div>
                @endforeach
            </dl>
        </div>
    </div>

    @if (config('moviyum.impersonation_enabled'))
        <div class="mt-8 rounded-xl border border-indigo-200 bg-indigo-50 p-6">
            <h3 class="font-semibold text-indigo-900">Support</h3>
            <form method="POST" action="{{ route('admin.tenants.impersonate', $tenant) }}" class="mt-3">
                @csrf
                <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">Impersonate tenant</button>
            </form>
        </div>
    @endif

    <div class="mt-8 rounded-xl border border-red-200 bg-red-50 p-6">
        <h3 class="font-semibold text-red-900">Danger zone</h3>
        <div class="mt-4 flex flex-wrap gap-3">
            @if ($tenant->is_active)
                <form method="POST" action="{{ route('admin.tenants.suspend', $tenant) }}">
                    @csrf
                    <button type="submit" class="rounded-lg border border-red-300 bg-white px-4 py-2 text-sm font-medium text-red-700 hover:bg-red-100">Suspend</button>
                </form>
            @else
                <form method="POST" action="{{ route('admin.tenants.unsuspend', $tenant) }}">
                    @csrf
                    <button type="submit" class="rounded-lg border border-green-300 bg-white px-4 py-2 text-sm font-medium text-green-700 hover:bg-green-100">Unsuspend</button>
                </form>
            @endif
            <form method="POST" action="{{ route('admin.tenants.destroy', $tenant) }}" onsubmit="return confirm('Delete this tenant permanently?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="rounded-lg bg-red-600 px-4 py-2 text-sm font-medium text-white hover:bg-red-700">Delete tenant</button>
            </form>
        </div>
    </div>
@endsection


