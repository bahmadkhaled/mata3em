@props(['title' => null])

@php
    $pageTitle = $title ?? trim($__env->yieldContent('page-title')) ?: 'Dashboard';
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', $pageTitle) — {{ tenant('name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="bg-gray-50 text-gray-900 antialiased" x-data="{ sidebarOpen: false }">
    @if (session('impersonating_tenant'))
        <div class="flex items-center justify-between bg-yellow-400 px-6 py-2.5 text-sm font-medium text-yellow-900">
            <span>⚠️ Admin mode — You are viewing this restaurant as an impersonator</span>
            <form method="POST" action="{{ route('impersonation.stop') }}">
                @csrf
                <button type="submit" class="rounded bg-yellow-900/20 px-3 py-1 text-xs font-bold hover:bg-yellow-900/30">Stop & Return to Admin</button>
            </form>
        </div>
    @endif

    @php
        $trialEndsAt = tenant()->trial_ends_at;
        $onTrial = $trialEndsAt && $trialEndsAt->isFuture() && ! tenant()->subscribed('default');
        $daysLeft = $onTrial ? (int) now()->diffInDays($trialEndsAt, false) : 0;
    @endphp
    @if ($onTrial)
        <div class="flex items-center justify-center gap-4 bg-orange-500 px-6 py-2.5 text-center text-sm text-white">
            <span>⚡ <strong>{{ $daysLeft }} days</strong> left in your free trial</span>
            <a href="{{ route('tenant.billing.index') }}" class="rounded-full bg-white px-3 py-1 text-xs font-bold text-orange-500 hover:bg-orange-50">Upgrade now →</a>
        </div>
    @endif

    <div class="flex min-h-screen">
        <div class="fixed inset-0 z-40 bg-black/50 lg:hidden" x-show="sidebarOpen" x-cloak @click="sidebarOpen = false" x-transition></div>

        <aside
            class="fixed inset-y-0 start-0 z-50 flex w-64 flex-col bg-gray-900 text-gray-100 transition-transform duration-200 lg:translate-x-0"
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full rtl:translate-x-full lg:translate-x-0'"
        >
            <a href="{{ route('tenant.dashboard') }}" class="flex h-16 items-center gap-2 border-b border-gray-800 px-4">
                <svg width="22" height="22" viewBox="0 0 28 28" fill="none" class="shrink-0">
                    <circle cx="14" cy="14" r="14" fill="#f97316"/>
                    <path d="M8 10h12M10 14h8M12 18h4" stroke="white" stroke-width="2" stroke-linecap="round"/>
                </svg>
                <span class="text-lg font-bold"><span class="text-gray-100">movi</span><span class="text-orange-500">yum</span></span>
            </a>

            @inject('planLimits', 'App\Services\PlanLimits')

            <nav class="flex-1 space-y-1 p-3">
                @php
                    $links = [
                        ['tenant.dashboard', __('tenant.nav.dashboard'), '/dashboard', 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-4 0a1 1 0 01-1-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 01-1 1'],
                        ['tenant.menu', __('tenant.nav.menu'), '/menu', 'M4 6h16M4 12h16M4 18h16'],
                        ['tenant.branches', __('tenant.nav.branches'), '/branches', 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5'],
                        ['tenant.qr-codes', __('tenant.nav.qr_codes'), '/qr-codes', 'M3 7h6v6H3V7zm12 0h6v6h-6V7zM3 17h6v6H3v-6zm12 0h6v6h-6v-6z'],
                        ['tenant.analytics', __('tenant.nav.analytics'), '/analytics', 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14'],
                        ['tenant.settings', __('tenant.nav.settings'), '/settings', 'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z'],
                        ['tenant.billing.index', __('tenant.nav.billing'), '/billing', 'M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z'],
                    ];
                    $maxLangs = $planLimits->getMaxLanguages();
                    $localeOptions = ['en'];
                    if ($maxLangs >= 2) {
                        $localeOptions[] = 'ar';
                    }
                    if ($maxLangs >= 3) {
                        $localeOptions[] = 'fr';
                    }
                    $branchPct = $planLimits->maxBranches() > 0 ? min(100, ($planLimits->branchCount() / $planLimits->maxBranches()) * 100) : 0;
                    $itemPct = $planLimits->maxItems() > 0 ? min(100, ($planLimits->itemCount() / $planLimits->maxItems()) * 100) : 0;
                @endphp
                @foreach ($links as [$route, $label, $path, $icon])
                    <a href="{{ url($path) }}"
                       class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition {{ request()->routeIs($route) ? 'bg-orange-500 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                        <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $icon }}"/></svg>
                        {{ $label }}
                    </a>
                @endforeach

                <div class="mt-4 space-y-3 border-t border-gray-800 pt-4">
                    <div>
                        <p class="text-xs text-gray-400">Branches: {{ $planLimits->branchCount() }} / {{ $planLimits->maxBranches() }}</p>
                        <div class="mt-1 h-1.5 overflow-hidden rounded-full bg-gray-700">
                            <div class="h-full rounded-full bg-orange-500" style="width: {{ $branchPct }}%"></div>
                        </div>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400">Items: {{ $planLimits->itemCount() }} / {{ $planLimits->maxItems() }}</p>
                        <div class="mt-1 h-1.5 overflow-hidden rounded-full bg-gray-700">
                            <div class="h-full rounded-full bg-orange-500" style="width: {{ $itemPct }}%"></div>
                        </div>
                    </div>
                </div>
            </nav>

            <div class="border-t border-gray-800 p-4">
                <div class="mb-2 rounded-lg bg-gray-800 px-3 py-2 text-xs">
                    <span class="text-gray-400">Plan</span>
                    <p class="font-medium text-white">{{ tenant()->plan?->name ?? 'Trial' }}</p>
                </div>
                @if ((tenant()->plan?->slug ?? '') !== 'enterprise')
                    <a href="{{ route('tenant.billing.index') }}" class="flex items-center gap-2 px-4 py-2 text-xs text-orange-400 hover:text-orange-300">↑ Upgrade plan</a>
                @endif
            </div>
        </aside>

        <div class="flex min-w-0 flex-1 flex-col lg:ml-64">
            <header class="sticky top-0 z-30 flex h-16 items-center justify-between border-b border-gray-200 bg-white px-4 lg:px-6">
                <div class="flex items-center gap-3">
                    <button type="button" class="rounded-lg p-2 hover:bg-gray-100 lg:hidden" @click="sidebarOpen = true">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                    <h1 class="text-lg font-semibold text-gray-900">{{ $pageTitle }}</h1>
                </div>
                <div class="flex items-center gap-3">
                    <form method="POST" action="{{ route('tenant.settings.locale') }}" class="flex items-center gap-1">
                        @csrf
                        @foreach ($localeOptions as $loc)
                            <button type="submit" name="locale" value="{{ $loc }}" class="rounded-lg px-2 py-1 text-xs font-medium {{ app()->getLocale() === $loc ? 'bg-orange-500 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                                {{ strtoupper($loc) }}
                            </button>
                        @endforeach
                    </form>
                    <livewire:tenant.notification-bell />
                    <span class="hidden text-sm text-gray-600 sm:inline">{{ auth()->user()?->name }}</span>
                    <div class="flex h-8 w-8 items-center justify-center rounded-full bg-orange-100 text-sm font-semibold text-orange-600">
                        {{ strtoupper(substr(auth()->user()?->name ?? 'U', 0, 1)) }}
                    </div>
                    <form method="POST" action="{{ route('tenant.logout') }}">
                        @csrf
                        <button type="submit" class="rounded-lg p-2 text-gray-500 hover:bg-gray-100" title="Log out">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                        </button>
                    </form>
                </div>
            </header>

            <main class="min-h-screen flex-1 bg-gray-50 p-6 lg:p-8">
                @if (session('error'))
                    <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">{{ session('error') }}</div>
                @endif
                {{ $slot ?? '' }}
                @yield('content')
            </main>
        </div>
    </div>

    <x-toast />
    @livewireScripts
</body>
</html>



