@extends('layouts.admin')

@section('title', 'Add Tenant')

@section('content')
<div class="mb-6 flex items-center justify-between">
    <div>
        <h1 class="text-xl font-bold text-slate-900">Add Tenant</h1>
        <p class="mt-1 text-sm text-slate-500">Create a new restaurant account and provision its database.</p>
    </div>
    <a href="{{ route('admin.tenants') }}"
       class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">
        ← Back to tenants
    </a>
</div>

@if ($errors->any())
<div class="mb-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
    <p class="font-semibold mb-1">Please fix the following errors:</p>
    <ul class="list-disc list-inside space-y-0.5">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<form method="POST" action="{{ route('admin.tenants.store') }}" class="space-y-6">
    @csrf

    <div class="rounded-xl border border-slate-200 bg-white shadow-sm divide-y divide-slate-100">

        {{-- Restaurant info --}}
        <div class="px-6 py-5">
            <h2 class="text-sm font-semibold text-slate-700 uppercase tracking-wider mb-5">Restaurant Info</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                <div>
                    <label for="name" class="block text-sm font-medium text-slate-700 mb-1.5">Restaurant name <span class="text-red-500">*</span></label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required
                           class="w-full rounded-lg border @error('name') border-red-400 bg-red-50 @else border-slate-300 @enderror px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    @error('name')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="slug" class="block text-sm font-medium text-slate-700 mb-1.5">
                        Subdomain / slug <span class="text-red-500">*</span>
                        <span class="ml-1 font-normal text-slate-400 text-xs">(e.g. burger-palace)</span>
                    </label>
                    <div class="flex rounded-lg border @error('slug') border-red-400 bg-red-50 @else border-slate-300 @enderror overflow-hidden focus-within:ring-2 focus-within:ring-indigo-500">
                        <input type="text" id="slug" name="slug" value="{{ old('slug') }}" required
                               pattern="[a-z0-9]+(?:-[a-z0-9]+)*"
                               class="flex-1 px-3 py-2 text-sm bg-transparent outline-none">
                        <span class="flex items-center px-3 text-xs text-slate-400 bg-slate-50 border-l border-slate-200 whitespace-nowrap">
                            .{{ config('Mata3em.tenant_domain_suffix') }}
                        </span>
                    </div>
                    @error('slug')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="phone" class="block text-sm font-medium text-slate-700 mb-1.5">Phone <span class="text-red-500">*</span></label>
                    <input type="text" id="phone" name="phone" value="{{ old('phone') }}" required
                           placeholder="+961 70 000 000"
                           class="w-full rounded-lg border @error('phone') border-red-400 bg-red-50 @else border-slate-300 @enderror px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    @error('phone')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="whatsapp_number" class="block text-sm font-medium text-slate-700 mb-1.5">
                        WhatsApp number
                        <span class="ml-1 font-normal text-slate-400 text-xs">(optional, if different)</span>
                    </label>
                    <input type="text" id="whatsapp_number" name="whatsapp_number" value="{{ old('whatsapp_number') }}"
                           placeholder="+961 70 000 000"
                           class="w-full rounded-lg border @error('whatsapp_number') border-red-400 bg-red-50 @else border-slate-300 @enderror px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    @error('whatsapp_number')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="plan_id" class="block text-sm font-medium text-slate-700 mb-1.5">Plan <span class="text-red-500">*</span></label>
                    <select id="plan_id" name="plan_id" required
                            class="w-full rounded-lg border @error('plan_id') border-red-400 bg-red-50 @else border-slate-300 @enderror px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <option value="">Select a plan…</option>
                        @foreach ($plans as $plan)
                            <option value="{{ $plan->id }}" @selected(old('plan_id') == $plan->id)>
                                {{ $plan->name }} — ${{ $plan->price_monthly }}/mo
                            </option>
                        @endforeach
                    </select>
                    @error('plan_id')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="trial_days" class="block text-sm font-medium text-slate-700 mb-1.5">
                        Trial days
                        <span class="ml-1 font-normal text-slate-400 text-xs">(default: {{ config('Mata3em.trial_days', 14) }})</span>
                    </label>
                    <input type="number" id="trial_days" name="trial_days" value="{{ old('trial_days', config('Mata3em.trial_days', 14)) }}"
                           min="0" max="365"
                           class="w-full rounded-lg border @error('trial_days') border-red-400 bg-red-50 @else border-slate-300 @enderror px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    @error('trial_days')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>

            </div>
        </div>

        {{-- Owner account --}}
        <div class="px-6 py-5">
            <h2 class="text-sm font-semibold text-slate-700 uppercase tracking-wider mb-1">Owner Account</h2>
            <p class="text-xs text-slate-400 mb-5">These credentials are used to log in to the restaurant's dashboard.</p>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                <div class="sm:col-span-2">
                    <label for="email" class="block text-sm font-medium text-slate-700 mb-1.5">Owner email <span class="text-red-500">*</span></label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required
                           class="w-full rounded-lg border @error('email') border-red-400 bg-red-50 @else border-slate-300 @enderror px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    @error('email')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-slate-700 mb-1.5">Password <span class="text-red-500">*</span></label>
                    <input type="password" id="password" name="password" required minlength="8"
                           class="w-full rounded-lg border @error('password') border-red-400 bg-red-50 @else border-slate-300 @enderror px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    @error('password')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-slate-700 mb-1.5">Confirm password <span class="text-red-500">*</span></label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required minlength="8"
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>

            </div>
        </div>

        {{-- What happens next --}}
        <div class="px-6 py-4 bg-slate-50 rounded-b-xl">
            <p class="text-xs text-slate-500 flex items-start gap-2">
                <svg class="w-4 h-4 text-indigo-400 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M12 2a10 10 0 110 20A10 10 0 0112 2z"/>
                </svg>
                Submitting this form will create the tenant record, provision a new database, run migrations, create the owner account, and send a welcome email.
            </p>
        </div>

    </div>

    <div class="flex items-center gap-3">
        <button type="submit"
                class="rounded-lg bg-indigo-600 px-6 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
            Create tenant
        </button>
        <a href="{{ route('admin.tenants') }}"
           class="rounded-lg px-5 py-2.5 text-sm font-medium text-slate-600 hover:bg-slate-100">
            Cancel
        </a>
    </div>
</form>
@endsection
