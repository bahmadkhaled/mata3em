<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Setup — Mata3em</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="min-h-screen bg-gray-50">
    <div class="mx-auto max-w-2xl px-4 py-10">
        <p class="text-center text-2xl font-bold text-orange-500">Mata3em</p>

        @php
            $steps = ['Restaurant info', 'First branch', 'First menu item', 'Generate QR'];
            $current = $step ?? 1;
        @endphp
        <div class="mt-8 flex justify-between gap-2">
            @foreach ($steps as $i => $label)
                @php $n = $i + 1; @endphp
                <div class="flex-1 text-center">
                    <div class="mx-auto flex h-8 w-8 items-center justify-center rounded-full text-sm font-bold {{ $n <= $current ? 'bg-orange-500 text-white' : 'bg-gray-200 text-gray-500' }}">{{ $n }}</div>
                    <p class="mt-1 hidden text-xs text-gray-600 sm:block">{{ $label }}</p>
                </div>
            @endforeach
        </div>

        <div class="mt-8 rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
            @yield('content')
        </div>

        <div class="mt-6 flex items-center justify-between text-sm">
            @if (($step ?? 1) > 1)
                <a href="{{ route('tenant.onboarding.step', ['step' => ($step ?? 1) - 1]) }}" class="text-gray-600 hover:text-gray-900">← Back</a>
            @else
                <span></span>
            @endif
            <form method="POST" action="{{ route('tenant.onboarding.skip') }}">
                @csrf
                <button type="submit" class="text-gray-500 hover:text-gray-700">Skip setup</button>
            </form>
        </div>
    </div>
    @livewireScripts
</body>
</html>

