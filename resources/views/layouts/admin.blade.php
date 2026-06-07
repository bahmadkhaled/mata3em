<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin') — Mata3em Admin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100 text-slate-900 antialiased">
    <div class="flex min-h-screen">
        <aside class="flex w-64 flex-col bg-slate-800 text-slate-100">
            <div class="border-b border-slate-700 px-4 py-5">
                @php $adminLogo = \App\Models\AppSetting::get('platform_logo'); @endphp
                @if($adminLogo)
                    <img src="{{ asset('storage/'.$adminLogo) }}" alt="{{ \App\Models\AppSetting::get('platform_name', 'Admin') }}"
                         class="h-8 w-auto max-w-[140px] object-contain brightness-0 invert">
                @else
                    <p class="text-lg font-bold text-white">{{ \App\Models\AppSetting::get('platform_name', 'Mata3em') }} Admin</p>
                @endif
            </div>
            <nav class="flex-1 space-y-1 p-3">
                @foreach ([
                    ['admin.dashboard', 'Dashboard'],
                    ['admin.tenants', 'Tenants'],
                    ['admin.plans', 'Plans'],
                    ['admin.analytics', 'Analytics'],
                    ['admin.blog.index', 'Blog'],
                    ['admin.settings', 'Settings'],
                ] as [$route, $label])
                    <a href="{{ route($route) }}"
                       class="block rounded-lg px-3 py-2 text-sm font-medium {{ request()->routeIs($route.'*') ? 'bg-indigo-500 text-white' : 'text-slate-300 hover:bg-slate-700 hover:text-white' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </nav>
            <div class="border-t border-slate-700 p-4">
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="w-full rounded-lg border border-slate-600 px-3 py-2 text-sm text-slate-200 hover:bg-slate-700">Logout</button>
                </form>
            </div>
        </aside>
        <div class="flex min-w-0 flex-1 flex-col">
            <header class="border-b border-slate-200 bg-white px-6 py-4">
                <h1 class="text-lg font-semibold">@yield('title', 'Dashboard')</h1>
            </header>
            <main class="flex-1 p-6">
                @if (session('success'))
                    <div class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">{{ session('success') }}</div>
                @endif
                @isset($slot)
                    {{ $slot }}
                @else
                    @yield('content')
                @endisset
            </main>
        </div>
    </div>
</body>
</html>


