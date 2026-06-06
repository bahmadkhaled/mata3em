@extends('layouts.tenant')

@section('title', 'Subscription active')
@section('content')
    <div class="mx-auto max-w-lg rounded-xl border border-green-200 bg-green-50 p-8 text-center">
        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-green-100 text-green-600">
            <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
        </div>
        <h2 class="mt-4 text-2xl font-bold text-gray-900">You're now on the {{ $plan?->name ?? 'new' }} plan!</h2>
        <p class="mt-2 text-sm text-gray-600">Your subscription is active. You can manage billing anytime from settings.</p>
        <a href="{{ route('tenant.dashboard') }}" class="mt-6 inline-flex rounded-lg bg-orange-500 px-5 py-2.5 text-sm font-semibold text-white hover:bg-orange-600">
            Go to dashboard
        </a>
    </div>
@endsection


