@extends('layouts.tenant')

@section('content')
    <h1 class="mb-6 text-2xl font-bold">Settings</h1>
    <div class="rounded-xl border bg-white p-6 shadow-sm">
        <dl class="space-y-3 text-sm">
            <div><dt class="text-zinc-500">Restaurant</dt><dd class="font-medium">{{ $tenant->name }}</dd></div>
            <div><dt class="text-zinc-500">Slug</dt><dd class="font-medium">{{ $tenant->slug }}</dd></div>
            <div><dt class="text-zinc-500">Phone</dt><dd class="font-medium">{{ $tenant->phone }}</dd></div>
            <div><dt class="text-zinc-500">Plan</dt><dd class="font-medium">{{ $tenant->plan?->name ?? '—' }}</dd></div>
        </dl>
    </div>
@endsection

