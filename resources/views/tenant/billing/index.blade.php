@extends('layouts.tenant')

@section('title', 'Billing')
@section('content')
    @if (session('error'))
        <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
            {{ session('error') }}
        </div>
    @endif
    @if (session('success'))
        <div class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
            {{ session('success') }}
        </div>
    @endif

    <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <p class="text-sm text-gray-500">Current plan</p>
                <h2 class="mt-1 text-2xl font-bold text-gray-900">{{ $currentPlan?->name ?? 'Trial' }}</h2>
                <span @class([
                    'mt-2 inline-flex rounded-full px-3 py-1 text-xs font-semibold',
                    'bg-green-100 text-green-800' => $status === 'Active',
                    'bg-blue-100 text-blue-800' => $status === 'Trialing',
                    'bg-amber-100 text-amber-800' => $status === 'Past Due',
                    'bg-gray-100 text-gray-700' => $status === 'Canceled',
                ])>{{ $status }}</span>
            </div>
            <a href="{{ route('tenant.billing.portal') }}"
               class="rounded-lg bg-gray-900 px-4 py-2 text-sm font-medium text-white hover:bg-gray-800">
                Manage billing
            </a>
        </div>

        <div class="mt-6 grid gap-4 sm:grid-cols-2">
            <div class="rounded-lg bg-gray-50 p-4">
                <p class="text-xs font-medium uppercase tracking-wide text-gray-500">Next payment</p>
                <p class="mt-1 text-sm text-gray-900">
                    @if ($nextPaymentDate && $nextPaymentAmount)
                        {{ $nextPaymentDate->format('M j, Y') }} — ${{ number_format((float) $nextPaymentAmount, 2) }}
                    @else
                        —
                    @endif
                </p>
            </div>
            <div class="rounded-lg bg-gray-50 p-4">
                <p class="text-xs font-medium uppercase tracking-wide text-gray-500">Payment method</p>
                <p class="mt-1 text-sm text-gray-900">
                    @if (tenant()->pm_last_four)
                        {{ ucfirst(tenant()->pm_type ?? 'Card') }} ending in {{ tenant()->pm_last_four }}
                    @else
                        No card on file
                    @endif
                </p>
            </div>
        </div>
    </div>

    <div class="mt-10" x-data="{ cycle: 'monthly' }">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <h3 class="text-lg font-semibold text-gray-900">Change plan</h3>
            <div class="inline-flex rounded-lg border border-gray-200 bg-white p-1">
                <button type="button" @click="cycle = 'monthly'"
                        :class="cycle === 'monthly' ? 'bg-orange-500 text-white' : 'text-gray-600'"
                        class="rounded-md px-4 py-1.5 text-sm font-medium">Monthly</button>
                <button type="button" @click="cycle = 'yearly'"
                        :class="cycle === 'yearly' ? 'bg-orange-500 text-white' : 'text-gray-600'"
                        class="rounded-md px-4 py-1.5 text-sm font-medium">Yearly</button>
            </div>
        </div>

        <div class="mt-6 grid gap-6 lg:grid-cols-3">
            @foreach ($plans as $plan)
                @php
                    $monthly = (float) $plan->price_monthly;
                    $yearly = (float) $plan->price_yearly;
                    $yearlySavings = $monthly > 0 ? max(0, (int) round((1 - ($yearly / 12) / $monthly) * 100)) : 0;
                    $isCurrent = $currentPlan?->id === $plan->id;
                    $isPro = $plan->slug === 'pro';
                @endphp
                <div @class([
                    'relative flex flex-col rounded-xl border bg-white p-6 shadow-sm',
                    'border-orange-500 ring-2 ring-orange-500/20' => $isPro,
                    'border-gray-200' => ! $isPro,
                ])>
                    @if ($isPro)
                        <span class="absolute -top-3 left-1/2 -translate-x-1/2 rounded-full bg-orange-500 px-3 py-0.5 text-xs font-semibold text-white">Recommended</span>
                    @endif
                    <h4 class="text-lg font-bold text-gray-900">{{ $plan->name }}</h4>
                    <p class="mt-2 text-3xl font-extrabold text-gray-900">
                        <span x-show="cycle === 'monthly'">${{ number_format($monthly, 0) }}<span class="text-sm font-normal text-gray-500">/mo</span></span>
                        <span x-show="cycle === 'yearly'" x-cloak>${{ number_format($yearly, 0) }}<span class="text-sm font-normal text-gray-500">/yr</span></span>
                    </p>
                    @if ($yearlySavings > 0)
                        <p x-show="cycle === 'yearly'" x-cloak class="mt-1 text-xs font-medium text-green-600">Save {{ $yearlySavings }}% vs monthly</p>
                    @endif
                    <ul class="mt-4 flex-1 space-y-2 text-sm text-gray-600">
                        <li>{{ $plan->max_branches }} branches</li>
                        <li>{{ number_format($plan->max_items) }} menu items</li>
                        @foreach ($plan->features ?? [] as $feature)
                            <li class="capitalize">{{ $feature }}</li>
                        @endforeach
                    </ul>
                    <div class="mt-6">
                        @if ($isCurrent)
                            <span class="block w-full rounded-lg border border-gray-200 py-2 text-center text-sm font-medium text-gray-500">Current plan</span>
                        @else
                            <form method="POST" action="{{ route('tenant.billing.checkout') }}">
                                @csrf
                                <input type="hidden" name="plan_id" value="{{ $plan->id }}">
                                <input type="hidden" name="billing_cycle" :value="cycle">
                                <button type="submit" class="w-full rounded-lg bg-orange-500 py-2 text-sm font-semibold text-white hover:bg-orange-600">
                                    Switch to this plan
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection


