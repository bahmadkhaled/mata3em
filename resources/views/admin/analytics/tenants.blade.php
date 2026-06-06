@extends('layouts.admin')
@section('title', 'Tenant analytics')
@section('content')
    <div class="mb-4 flex gap-2">
        <a href="{{ route('admin.analytics') }}" class="text-sm text-indigo-600">← Analytics</a>
    </div>
    <form method="GET" class="mb-6 flex flex-wrap gap-3">
        <select name="plan" class="rounded-lg border px-3 py-2 text-sm">
            <option value="all">All plans</option>
            @foreach ($plans as $plan)
                <option value="{{ $plan->id }}" @selected(request('plan') == $plan->id)>{{ $plan->name }}</option>
            @endforeach
        </select>
        <select name="status" class="rounded-lg border px-3 py-2 text-sm">
            <option value="all">All statuses</option>
            <option value="active" @selected(request('status') === 'active')>Active</option>
            <option value="inactive" @selected(request('status') === 'inactive')>Inactive</option>
            <option value="trial" @selected(request('status') === 'trial')>Trial</option>
        </select>
        <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm text-white">Filter</button>
    </form>
    <table class="min-w-full rounded-xl border bg-white text-sm">
        <thead class="bg-slate-50">
            <tr>
                <th class="px-4 py-3 text-start">Tenant</th>
                <th class="px-4 py-3">Plan</th>
                <th class="px-4 py-3">Branches</th>
                <th class="px-4 py-3">Items</th>
                <th class="px-4 py-3">Scans</th>
                <th class="px-4 py-3">30d</th>
                <th class="px-4 py-3">WA</th>
                <th class="px-4 py-3">Registered</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($rows as $row)
                @php $t = $row['tenant']; $s = $row['stats'] ?? []; @endphp
                <tr class="border-t">
                    <td class="px-4 py-2"><a href="{{ route('admin.tenants.show', $t) }}" class="font-medium text-indigo-600">{{ $t->name }}</a></td>
                    <td class="px-4 py-2">{{ $t->plan?->name ?? '—' }}</td>
                    <td class="px-4 py-2 text-center">{{ $s['branches'] ?? '—' }}</td>
                    <td class="px-4 py-2 text-center">{{ $s['items'] ?? '—' }}</td>
                    <td class="px-4 py-2 text-center">{{ $s['total_scans'] ?? '—' }}</td>
                    <td class="px-4 py-2 text-center">{{ $s['scans_30d'] ?? '—' }}</td>
                    <td class="px-4 py-2 text-center">{{ $s['wa_clicks'] ?? '—' }}</td>
                    <td class="px-4 py-2">{{ $t->created_at?->format('Y-m-d') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <div class="mt-4">{{ $rows->links() }}</div>
@endsection

