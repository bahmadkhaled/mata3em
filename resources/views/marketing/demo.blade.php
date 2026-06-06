@extends('layouts.marketing')

@section('title', 'Try MoviYum Live')

@section('content')
<section class="bg-white py-20">
    <div class="mx-auto max-w-3xl px-4 text-center">
        <h1 class="text-4xl font-black text-gray-900 lg:text-5xl">Try MoviYum Live</h1>
        <p class="mx-auto mt-4 max-w-xl text-lg text-gray-600">
            Explore a fully loaded demo restaurant — digital menu, owner dashboard, and analytics.
        </p>

        <div class="mt-10 flex flex-col items-center justify-center gap-4 sm:flex-row">
            <a href="{{ $menuUrl }}" target="_blank" rel="noopener"
               class="orange-glow inline-flex items-center rounded-xl bg-orange-500 px-8 py-4 text-lg font-bold text-white hover:bg-orange-600">
                View Demo Menu →
            </a>
            <a href="{{ $dashboardUrl }}" target="_blank" rel="noopener"
               class="inline-flex items-center rounded-xl border-2 border-gray-900 px-8 py-4 text-lg font-bold text-gray-900 hover:bg-gray-50">
                Owner Dashboard →
            </a>
        </div>

        <div class="mt-10 rounded-2xl border border-orange-100 bg-orange-50 p-6 text-left">
            <p class="text-sm font-semibold text-gray-900">Demo credentials</p>
            <p class="mt-2 text-sm text-gray-600">
                Email: <span class="font-mono font-medium text-gray-900">{{ $demoEmail }}</span>
                &nbsp;|&nbsp;
                Password: <span class="font-mono font-medium text-gray-900">{{ $demoPassword }}</span>
            </p>
        </div>

        <p class="mt-8 text-sm text-gray-500">
            This is a shared demo environment. Data resets every 24 hours.
        </p>
        <p class="mt-2 text-xs text-gray-400">
            Add <span class="font-mono">127.0.0.1 demo.localhost</span> to your hosts file for local testing.
        </p>
    </div>
</section>
@endsection
