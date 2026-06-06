@extends('layouts.onboarding', ['step' => 4])

@section('content')
    <h2 class="text-lg font-semibold">Generate QR code</h2>
    <p class="text-sm text-gray-500">Your menu is ready! Generate your first QR code.</p>

    <livewire:tenant.onboarding-qr />

    <form method="POST" action="{{ route('tenant.onboarding.skip') }}" class="mt-6">
        @csrf
        <button type="submit" class="w-full rounded-lg bg-orange-500 py-3 text-sm font-semibold text-white hover:bg-orange-600">
            Go to my dashboard →
        </button>
    </form>
@endsection

