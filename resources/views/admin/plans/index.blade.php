@extends('layouts.admin')

@section('title', 'Plans')
@section('content')
    <div class="mb-8 rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        <h2 class="font-semibold">Create plan</h2>
        <form method="POST" action="{{ route('admin.plans.store') }}" class="mt-4 grid gap-3 sm:grid-cols-2">
            @csrf
            <input name="name" placeholder="Name" required class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <input name="slug" placeholder="slug" required class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <input name="max_branches" type="number" placeholder="Max branches" required class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <input name="max_items" type="number" placeholder="Max items" required class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <input name="price_monthly" type="number" step="0.01" placeholder="Monthly price" required class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <input name="price_yearly" type="number" step="0.01" placeholder="Yearly price" required class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <input name="features" placeholder="Features (comma-separated)" class="sm:col-span-2 rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <button type="submit" class="rounded-lg bg-indigo-500 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-600 sm:col-span-2">Create plan</button>
        </form>
    </div>

    <div class="space-y-6">
        @foreach ($plans as $plan)
            <form method="POST" action="{{ route('admin.plans.update', $plan) }}" class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                @csrf
                @method('PATCH')
                <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                    <input name="name" value="{{ $plan->name }}" required class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <input name="slug" value="{{ $plan->slug }}" required class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <input name="max_branches" type="number" value="{{ $plan->max_branches }}" required class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <input name="max_items" type="number" value="{{ $plan->max_items }}" required class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <input name="price_monthly" type="number" step="0.01" value="{{ $plan->price_monthly }}" required class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <input name="price_yearly" type="number" step="0.01" value="{{ $plan->price_yearly }}" required class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <input name="features" value="{{ implode(', ', $plan->features ?? []) }}" class="lg:col-span-2 rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <label class="flex items-center gap-2 text-sm">
                        <input type="checkbox" name="is_active" value="1" @checked($plan->is_active)>
                        Active
                    </label>
                    <button type="submit" class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-medium text-white hover:bg-slate-900">Save</button>
                </div>
            </form>
        @endforeach
    </div>
@endsection


