@php
    $day = strtolower(now()->format('l'));
    $hours = $branch->opening_hours[$day] ?? null;
    $isOpen = false;
    if ($hours && ($hours['open'] ?? false)) {
        $now = now()->format('H:i');
        $isOpen = $now >= ($hours['from'] ?? '00:00') && $now <= ($hours['to'] ?? '23:59');
    }
    $waRaw = $branch->whatsapp_number ?: (tenant('whatsapp') ?? '');
    $waNumber = preg_replace('/\D/', '', $waRaw);
    $tenantName = $tenant->name ?? 'Menu';
    $tableLabel = $qrCode->label;
    $branchName = $branch->getTranslation('name', $locale) ?: $branch->getTranslation('name', 'en');
    $qrToken = $qrToken ?? $qrCode->token;
    $isWhiteLabel = $isWhiteLabel ?? false;
    $logoUrl = $logoUrl ?? null;
    $availableLocales = $availableLocales ?? ['en'];
@endphp
<!DOCTYPE html>
<html lang="{{ $locale }}" dir="{{ $locale === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @if ($isWhiteLabel)
        <title>{{ $branchName }}</title>
    @else
        <title>{{ $branchName }} | MoviYum</title>
    @endif
    <meta name="description" content="{{ $branch->getTranslation('address', $locale) ?: $branchName }} — Digital menu">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="{{ request()->url() }}">
    <meta property="og:title" content="{{ $branchName }}">
    <meta property="og:description" content="View our digital menu and order via WhatsApp">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ request()->url() }}">
    <meta property="og:image" content="{{ $logoUrl ?: asset('pwa/icon-512.png') }}">
    <meta property="og:locale" content="{{ $locale === 'ar' ? 'ar_AR' : ($locale === 'fr' ? 'fr_FR' : 'en_US') }}">
    <meta name="twitter:card" content="summary">
    <meta name="twitter:title" content="{{ $branchName }}">
    <meta name="twitter:image" content="{{ $logoUrl ?: asset('pwa/icon-512.png') }}">
    <link rel="manifest" href="{{ url('/pwa/manifest/'.$qrToken) }}?lang={{ $locale }}">
    <meta name="theme-color" content="{{ $brandColor }}">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="apple-mobile-web-app-title" content="{{ $branchName }}">
    <link rel="apple-touch-icon" href="{{ asset('pwa/icon-192.png') }}">
    @if ($isWhiteLabel && $logoUrl)
        <link rel="icon" type="image/png" href="{{ $logoUrl }}">
    @else
        <link rel="icon" href="{{ asset('favicon.ico') }}">
    @endif
    @vite(['resources/css/app.css', 'resources/js/alpine.js'])
    <style>
        :root { --brand: {{ $brandColor }}; }
    </style>
</head>
<body
    class="bg-gray-50 pb-28 text-gray-900 antialiased"
    x-data="{
        activeCategory: {{ $branch->categories->first()?->id ?? 'null' }},
        cartOpen: false,
        cart: [],
        trackWhatsapp() {
            fetch(@js(route('api.track')), {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ token: @js($qrCode->token), event: 'whatsapp_click' }),
            });
        },
        addToCart(item) {
            const existing = this.cart.find(i => i.id === item.id);
            if (existing) {
                existing.qty++;
            } else {
                this.cart.push({ ...item, qty: 1 });
            }
        },
        removeFromCart(id) {
            this.cart = this.cart.filter(i => i.id !== id);
        },
        updateQty(id, delta) {
            const item = this.cart.find(i => i.id === id);
            if (!item) return;
            item.qty += delta;
            if (item.qty <= 0) this.removeFromCart(id);
        },
        cartTotal() {
            return this.cart.reduce((sum, i) => sum + (parseFloat(i.price) * i.qty), 0);
        },
        cartCount() {
            return this.cart.reduce((sum, i) => sum + i.qty, 0);
        },
        orderMessage() {
            const lines = this.cart.map(i => `• ${i.qty}x ${i.name} — $${(parseFloat(i.price) * i.qty).toFixed(2)}`);
            return `Hi! I'd like to order from ${@js($tableLabel)}:\n\n` + lines.join('\n') + `\n\nTotal: $${this.cartTotal().toFixed(2)}`;
        },
        whatsappOrderUrl() {
            return 'https://wa.me/{{ $waNumber }}?text=' + encodeURIComponent(this.orderMessage());
        },
        init() {
            try {
                const saved = localStorage.getItem('moviyum_cart');
                if (saved) this.cart = JSON.parse(saved);
            } catch (e) {}
            this.$watch('cart', (value) => {
                localStorage.setItem('moviyum_cart', JSON.stringify(value));
            }, { deep: true });
        }
    }"
>
    <div class="fixed start-4 top-4 z-40" x-data="{ langOpen: false }">
        <button type="button" @click="langOpen = !langOpen" class="flex h-10 w-10 items-center justify-center rounded-full bg-white shadow-md ring-1 ring-gray-200" aria-label="Language">
            <svg class="h-5 w-5 text-gray-700" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9"/></svg>
        </button>
        <div x-show="langOpen" @click.outside="langOpen = false" x-cloak class="mt-2 overflow-hidden rounded-lg bg-white shadow-lg ring-1 ring-gray-200">
            @foreach ($availableLocales as $loc)
                <a href="{{ request()->url() }}?lang={{ $loc }}" class="block px-4 py-2 text-sm font-medium {{ $locale === $loc ? 'bg-orange-50 text-orange-600' : 'text-gray-700 hover:bg-gray-50' }}">{{ strtoupper($loc) }}</a>
            @endforeach
        </div>
    </div>

    <header class="sticky top-0 z-30 border-b border-gray-200 bg-white shadow-sm">
        <div class="flex items-center gap-3 px-4 py-3" style="border-top: 3px solid var(--brand)">
            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full text-sm font-bold text-white" style="background-color: var(--brand)">
                {{ strtoupper(substr($tenantName, 0, 1)) }}
            </div>
            <div class="min-w-0 flex-1">
                <h1 class="truncate text-base font-bold text-gray-900">{{ $tenantName }}</h1>
                <p class="truncate text-xs text-gray-500">{{ $branch->getTranslation('name', $locale) ?: $branch->getTranslation('name', 'en') }}</p>
            </div>
            <span class="shrink-0 rounded-full px-2.5 py-1 text-xs font-semibold {{ $isOpen ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">
                {{ $isOpen ? ($locale === 'ar' ? 'مفتوح' : ($locale === 'fr' ? 'Ouvert' : 'Open')) : ($locale === 'ar' ? 'مغلق' : ($locale === 'fr' ? 'Fermé' : 'Closed')) }}
            </span>
            @if ($waNumber)
                <a
                    href="https://wa.me/{{ $waNumber }}"
                    @click="trackWhatsapp()"
                    target="_blank"
                    rel="noopener"
                    class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-green-500 text-white hover:bg-green-600"
                    aria-label="WhatsApp"
                >
                    <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/><path d="M12 0C5.373 0 0 5.373 0 12c0 2.625.846 5.059 2.284 7.034L.789 23.492a.5.5 0 00.616.616l4.458-1.495A11.95 11.95 0 0012 24c6.627 0 12-5.373 12-12S18.627 0 12 0zm0 22c-2.34 0-4.52-.641-6.393-1.758l-.458-.271-4.605 1.546 1.546-4.605-.271-.458A9.96 9.96 0 012 12C2 6.477 6.477 2 12 2s10 4.477 10 10-4.477 10-10 10z"/></svg>
                </a>
            @endif
        </div>
    </header>

    @if ($branch->categories->isNotEmpty())
        <nav class="sticky top-[68px] z-20 border-b border-gray-200 bg-white/95 backdrop-blur">
            <div class="flex gap-2 overflow-x-auto px-4 py-2 scrollbar-hide">
                @foreach ($branch->categories as $category)
                    <button
                        type="button"
                        @click="activeCategory = {{ $category->id }}; document.getElementById('cat-{{ $category->id }}')?.scrollIntoView({ behavior: 'smooth', block: 'start' })"
                        :class="activeCategory === {{ $category->id }} ? 'text-white shadow-sm' : 'bg-gray-100 text-gray-700'"
                        :style="activeCategory === {{ $category->id }} ? 'background-color: var(--brand)' : ''"
                        class="shrink-0 rounded-full px-4 py-1.5 text-sm font-medium transition"
                    >
                        {{ $category->getTranslation('name', $locale) ?: $category->getTranslation('name', 'en') }}
                    </button>
                @endforeach
            </div>
        </nav>
    @endif

    @php
        $featuredItems = $branch->categories
            ->flatMap(fn ($category) => $category->menuItems)
            ->where('is_available', true)
            ->where('is_featured', true)
            ->take(6);
    @endphp
    @if ($featuredItems->isNotEmpty())
        <div class="px-4 py-6" style="background: linear-gradient(135deg, rgba(249,115,22,0.08), rgba(249,115,22,0.03))">
            <div class="mb-4 flex items-center gap-2">
                <span class="text-sm font-bold text-orange-500">⭐ {{ $locale === 'ar' ? 'عروض اليوم' : ($locale === 'fr' ? 'Spéciaux du jour' : "Today's Specials") }}</span>
            </div>
            <div class="scrollbar-hide flex gap-4 overflow-x-auto pb-2">
                @foreach ($featuredItems as $item)
                    @php
                        $specialName = $item->getTranslation('name', $locale) ?: $item->getTranslation('name', 'en');
                        $specialImg = $item->getFirstMediaUrl('images', 'card') ?: $item->getFirstMediaUrl('images');
                    @endphp
                    <div class="w-48 shrink-0 overflow-hidden rounded-2xl border border-orange-100 bg-white shadow-sm">
                        <div class="relative h-28 bg-gray-100">
                            @if ($specialImg)
                                <img src="{{ $specialImg }}" alt="{{ $specialName }}" class="h-full w-full object-cover" loading="lazy">
                            @endif
                            <span class="absolute left-2 top-2 rounded-full bg-orange-500 px-2 py-0.5 text-xs font-bold text-white">Special</span>
                        </div>
                        <div class="p-3">
                            <p class="truncate text-sm font-semibold text-gray-900">{{ $specialName }}</p>
                            <p class="mt-1 text-sm font-bold text-orange-500">${{ number_format($item->price, 2) }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <main class="space-y-8 p-4">
        @foreach ($branch->categories as $categoryIndex => $category)
            <section
                id="cat-{{ $category->id }}"
                x-intersect:enter.margin.-40%.0px.-60%.0px="activeCategory = {{ $category->id }}"
                x-data="{ imagesLoaded: {{ $categoryIndex === 0 ? 'true' : 'false' }} }"
                x-intersect.once="imagesLoaded = true"
                class="scroll-mt-36"
            >
                <h2 class="mb-3 text-lg font-bold text-gray-900">
                    {{ $category->getTranslation('name', $locale) ?: $category->getTranslation('name', 'en') }}
                </h2>
                <div class="space-y-3">
                    @foreach ($category->menuItems as $item)
                        @php
                            $itemName = $item->getTranslation('name', $locale) ?: $item->getTranslation('name', 'en');
                            $itemDesc = $item->getTranslation('description', $locale);
                            $itemPayload = [
                                'id' => $item->id,
                                'name' => $itemName,
                                'price' => (float) $item->price,
                            ];
                        @endphp
                        <article class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
                            <div class="flex gap-0 sm:gap-3">
                                @php $imgUrl = $item->getFirstMediaUrl('images', 'card') ?: $item->getFirstMediaUrl('images'); @endphp
                                @if ($imgUrl)
                                    <img
                                        :src="imagesLoaded ? @js($imgUrl) : ''"
                                        data-src="{{ $imgUrl }}"
                                        alt="{{ $itemName }}"
                                        loading="{{ $categoryIndex === 0 ? 'eager' : 'lazy' }}"
                                        class="h-28 w-28 shrink-0 object-cover sm:h-32 sm:w-32"
                                    >
                                @endif
                                <div class="flex min-w-0 flex-1 flex-col p-3 sm:p-4">
                                    <div class="flex items-start justify-between gap-2">
                                        <h3 class="font-semibold text-gray-900">{{ $itemName }}</h3>
                                        @if ($item->is_featured)
                                            <span class="shrink-0 rounded bg-orange-100 px-1.5 py-0.5 text-[10px] font-semibold uppercase text-orange-700">★</span>
                                        @endif
                                    </div>
                                    @if ($itemDesc)
                                        <p class="mt-1 line-clamp-2 text-sm text-gray-500">{{ $itemDesc }}</p>
                                    @endif
                                    @if ($item->allergens)
                                        <div class="mt-2 flex flex-wrap gap-1">
                                            @foreach ($item->allergens as $allergen)
                                                <span class="rounded bg-gray-100 px-1.5 py-0.5 text-[10px] text-gray-600">{{ ucfirst($allergen) }}</span>
                                            @endforeach
                                        </div>
                                    @endif
                                    <div class="mt-auto flex items-center justify-between gap-2 pt-3">
                                        <div>
                                            <span class="text-lg font-bold" style="color: var(--brand)">${{ number_format($item->price, 2) }}</span>
                                            @if ($item->compare_price)
                                                <span class="ms-2 text-sm text-gray-400 line-through">${{ number_format($item->compare_price, 2) }}</span>
                                            @endif
                                        </div>
                                        <button
                                            type="button"
                                            @click="addToCart(@js($itemPayload))"
                                            class="rounded-full px-4 py-1.5 text-sm font-semibold text-white"
                                            style="background-color: var(--brand)"
                                        >
                                            {{ $locale === 'ar' ? 'أضف' : ($locale === 'fr' ? 'Ajouter' : 'Add') }}
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
        @endforeach
    </main>

    <button
        type="button"
        x-show="cartCount() > 0"
        @click="cartOpen = true"
        class="fixed bottom-5 end-5 z-40 flex h-14 w-14 items-center justify-center rounded-full text-white shadow-lg"
        style="background-color: var(--brand)"
        x-cloak
    >
        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
        <span class="absolute -end-1 -top-1 flex h-5 w-5 items-center justify-center rounded-full bg-gray-900 text-xs font-bold text-white" x-text="cartCount()"></span>
    </button>

    <div x-show="cartOpen" x-cloak class="fixed inset-0 z-50" @keydown.escape.window="cartOpen = false">
        <div class="absolute inset-0 bg-black/40" @click="cartOpen = false"></div>
        <div
            class="absolute bottom-0 end-0 start-0 flex max-h-[85vh] flex-col rounded-t-2xl bg-white shadow-xl sm:end-0 sm:start-auto sm:top-0 sm:max-h-full sm:w-96 sm:rounded-none sm:rounded-s-2xl"
            x-show="cartOpen"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="translate-y-full sm:translate-y-0 sm:translate-x-full rtl:sm:-translate-x-full"
            x-transition:enter-end="translate-y-0 sm:translate-x-0"
        >
            <div class="flex items-center justify-between border-b border-gray-100 px-4 py-4">
                <h2 class="text-lg font-bold">{{ $locale === 'ar' ? 'سلة الطلب' : ($locale === 'fr' ? 'Panier' : 'Your order') }}</h2>
                <button type="button" @click="cartOpen = false" class="rounded-lg p-2 hover:bg-gray-100">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <div class="flex-1 overflow-y-auto px-4 py-3">
                <template x-if="cart.length === 0">
                    <p class="py-8 text-center text-sm text-gray-500">{{ $locale === 'ar' ? 'السلة فارغة' : 'Your cart is empty' }}</p>
                </template>
                <template x-for="item in cart" :key="item.id">
                    <div class="mb-3 flex items-center justify-between gap-3 rounded-xl border border-gray-100 p-3">
                        <div class="min-w-0 flex-1">
                            <p class="truncate font-medium text-gray-900" x-text="item.name"></p>
                            <p class="text-sm text-gray-500">$<span x-text="(item.price * item.qty).toFixed(2)"></span></p>
                        </div>
                        <div class="flex items-center gap-2">
                            <button type="button" @click="updateQty(item.id, -1)" class="flex h-8 w-8 items-center justify-center rounded-full bg-gray-100 text-gray-700">−</button>
                            <span class="w-6 text-center text-sm font-medium" x-text="item.qty"></span>
                            <button type="button" @click="updateQty(item.id, 1)" class="flex h-8 w-8 items-center justify-center rounded-full bg-gray-100 text-gray-700">+</button>
                        </div>
                    </div>
                </template>
            </div>
            <div class="border-t border-gray-100 p-4">
                <div class="mb-3 flex justify-between text-sm">
                    <span class="text-gray-500">{{ $locale === 'ar' ? 'المجموع' : 'Total' }}</span>
                    <span class="font-bold text-gray-900">$<span x-text="cartTotal().toFixed(2)"></span></span>
                </div>
                @if ($waNumber)
                    <a
                        :href="whatsappOrderUrl()"
                        @click="trackWhatsapp()"
                        target="_blank"
                        rel="noopener"
                        class="flex w-full items-center justify-center gap-2 rounded-xl py-3 text-sm font-semibold text-white"
                        style="background-color: #22c55e"
                        x-show="cart.length > 0"
                    >
                        <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/></svg>
                        {{ $locale === 'ar' ? 'اطلب عبر واتساب' : ($locale === 'fr' ? 'Commander sur WhatsApp' : 'Order on WhatsApp') }}
                    </a>
                @endif
            </div>
        </div>
    </div>

    @unless($isWhiteLabel)
        <footer class="py-4 text-center text-xs text-gray-400">
            Powered by <a href="https://moviyum.com" class="underline">MoviYum</a>
        </footer>
    @endunless

    <div x-data="pwaInstall()" x-show="showBanner" x-cloak
         class="fixed bottom-20 start-4 end-4 z-40 rounded-xl bg-white p-4 shadow-lg">
        <p class="mb-3 text-sm text-gray-800">📱 Add this menu to your home screen for quick access</p>
        <div class="flex gap-2">
            <button type="button" @click="install()" class="flex-1 rounded-lg bg-orange-500 px-3 py-2 text-sm font-medium text-white">Add to Home Screen</button>
            <button type="button" @click="dismiss()" class="rounded-lg px-3 py-2 text-sm text-gray-600 hover:bg-gray-100">Not now</button>
        </div>
    </div>

    <script>
        function pwaInstall() {
            return {
                deferredPrompt: null,
                showBanner: false,
                init() {
                    if (localStorage.getItem('pwa_dismissed')) return;
                    window.addEventListener('beforeinstallprompt', (e) => {
                        e.preventDefault();
                        this.deferredPrompt = e;
                        setTimeout(() => { this.showBanner = true; }, 10000);
                    });
                },
                install() {
                    if (!this.deferredPrompt) return;
                    this.deferredPrompt.prompt();
                    this.deferredPrompt.userChoice.then(() => {
                        this.showBanner = false;
                        this.deferredPrompt = null;
                    });
                },
                dismiss() {
                    this.showBanner = false;
                    localStorage.setItem('pwa_dismissed', '1');
                }
            };
        }
        if ('serviceWorker' in navigator) {
            navigator.serviceWorker.register('/sw.js', { scope: '/' })
                .then(() => console.log('SW registered'))
                .catch((err) => console.error('SW failed', err));
        }
        localStorage.setItem('moviyum_last_visit', new Date().toISOString());
        localStorage.setItem('moviyum_branch', @js($branchName));
        localStorage.setItem('moviyum_lang', @js($locale));
    </script>
</body>
</html>

