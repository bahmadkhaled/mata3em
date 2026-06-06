<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MoviYum — Digital restaurant menus</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white text-gray-900 antialiased">
    <nav class="border-b border-gray-200 bg-white">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-4">
            <a href="{{ route('home') }}" class="text-xl font-bold text-orange-500">MoviYum</a>
            <div class="flex items-center gap-3">
                <a href="{{ route('login') }}" class="text-sm font-medium text-gray-600 hover:text-gray-900">Sign in</a>
                <a href="{{ route('register') }}" class="rounded-lg bg-orange-500 px-4 py-2 text-sm font-medium text-white hover:bg-orange-600">Start free</a>
            </div>
        </div>
    </nav>

    <section class="mx-auto max-w-6xl px-4 py-16 lg:py-24">
        <div class="grid items-center gap-12 lg:grid-cols-2">
            <div>
                <h1 class="text-4xl font-extrabold tracking-tight text-gray-900 sm:text-5xl">
                    Your restaurant menu, one QR scan away
                </h1>
                <p class="mt-4 text-lg text-gray-600">
                    Digital menus, WhatsApp ordering, zero app downloads.
                </p>
                <a href="{{ route('register') }}" class="mt-8 inline-flex rounded-lg bg-orange-500 px-6 py-3 text-base font-semibold text-white shadow hover:bg-orange-600">
                    Create your menu free
                </a>
            </div>
            <div class="flex justify-center">
                <svg viewBox="0 0 280 520" class="h-auto w-56 drop-shadow-xl sm:w-64" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect x="20" y="10" width="240" height="500" rx="32" fill="#111827" stroke="#374151"/>
                    <rect x="35" y="40" width="210" height="440" rx="16" fill="#f9fafb"/>
                    <rect x="50" y="60" width="180" height="24" rx="6" fill="#f97316"/>
                    <rect x="50" y="100" width="80" height="12" rx="4" fill="#e5e7eb"/>
                    <rect x="140" y="100" width="80" height="12" rx="4" fill="#fed7aa"/>
                    <rect x="50" y="130" width="180" height="80" rx="8" fill="#fff" stroke="#e5e7eb"/>
                    <rect x="50" y="220" width="180" height="80" rx="8" fill="#fff" stroke="#e5e7eb"/>
                    <rect x="50" y="310" width="180" height="80" rx="8" fill="#fff" stroke="#e5e7eb"/>
                    <circle cx="220" cy="460" r="28" fill="#22c55e"/>
                </svg>
            </div>
        </div>
    </section>

    <section class="bg-gray-50 py-16">
        <div class="mx-auto max-w-6xl px-4">
            <h2 class="text-center text-3xl font-bold">Everything you need to go digital</h2>
            <div class="mt-12 grid gap-8 md:grid-cols-3">
                <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
                    <div> class="mb-4 flex h-12 w-12 items-center justify-center rounded-xl bg-orange-100 text-orange-600">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-width="2" d="M3 7h6v6H3V7zm12 0h6v6h-6V7z"/></svg>
                    </div>
                    <h3 class="text-lg font-semibold">QR Code Menu</h3>
                    <p class="mt-2 text-gray-600">Print one QR, customers scan and browse instantly.</p>
                </div>
                <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
                    <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-xl bg-green-100 text-green-600">
                        <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/></svg>
                    </div>
                    <h3 class="text-lg font-semibold">WhatsApp Orders</h3>
                    <p class="mt-2 text-gray-600">Customers order directly to your WhatsApp Business.</p>
                </div>
                <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
                    <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-xl bg-blue-100 text-blue-600">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16"/></svg>
                    </div>
                    <h3 class="text-lg font-semibold">Multi-branch</h3>
                    <p class="mt-2 text-gray-600">Manage all your locations from one dashboard.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="py-16" id="pricing">
        <div class="mx-auto max-w-6xl px-4">
            <h2 class="text-center text-3xl font-bold">Simple pricing</h2>
            <p class="mt-2 text-center text-gray-600">Start free, upgrade when you grow</p>
            <div class="mt-12 grid gap-8 md:grid-cols-3">
                @foreach ($plans as $plan)
                    <div class="relative flex flex-col rounded-2xl border p-6 shadow-sm {{ $plan->slug === 'pro' ? 'border-orange-500 ring-2 ring-orange-500' : 'border-gray-200 bg-white' }}">
                        @if ($plan->slug === 'pro')
                            <span class="absolute -top-3 start-1/2 -translate-x-1/2 rounded-full bg-orange-500 px-3 py-1 text-xs font-semibold text-white">Popular</span>
                        @endif
                        <h3 class="text-xl font-bold">{{ $plan->name }}</h3>
                        <p class="mt-2 text-3xl font-extrabold">${{ number_format($plan->price_monthly, 0) }}<span class="text-sm font-normal text-gray-500">/mo</span></p>
                        <ul class="mt-6 flex-1 space-y-2 text-sm text-gray-600">
                            <li>{{ $plan->max_branches }} branch{{ $plan->max_branches > 1 ? 'es' : '' }}</li>
                            <li>Up to {{ $plan->max_items }} menu items</li>
                            @if ($plan->features)
                                @foreach ($plan->features as $feature)
                                    <li class="capitalize">{{ str_replace('_', ' ', $feature) }}</li>
                                @endforeach
                            @endif
                        </ul>
                        <a href="{{ route('register', ['plan' => $plan->slug]) }}" class="mt-6 block rounded-lg py-2.5 text-center text-sm font-semibold {{ $plan->slug === 'pro' ? 'bg-orange-500 text-white hover:bg-orange-600' : 'border border-gray-300 hover:bg-gray-50' }}">
                            Get started
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <footer class="border-t border-gray-200 bg-gray-50 py-8">
        <div class="mx-auto flex max-w-6xl flex-col items-center justify-between gap-4 px-4 sm:flex-row">
            <p class="text-sm text-gray-500">© {{ date('Y') }} MoviYum. All rights reserved.</p>
            <div class="flex gap-6 text-sm text-gray-500">
                <a href="#" class="hover:text-gray-900">Terms</a>
                <a href="#" class="hover:text-gray-900">Privacy</a>
            </div>
        </div>
    </footer>
</body>
</html>

