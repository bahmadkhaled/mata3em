<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $platformName ?? 'Mata3em' }} — {{ $platformTagline ?? 'Digital QR Menus for MENA Restaurants' }}</title>
  <meta name="description" content="The all-in-one QR menu and WhatsApp ordering platform built for MENA restaurants. Live in 10 minutes.">
  <meta property="og:title" content="{{ $platformName ?? 'Mata3em' }} — Digital QR Menus">
  <meta property="og:image" content="{{ asset('images/mata3em_chef.png') }}">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
  @vite(['resources/css/app.css','resources/js/app.js'])

  <style>
    @font-face {
      font-family: "tabler-icons";
      font-style: normal;
      font-weight: 400;
      src: url("{{ asset('vendor/tabler-icons/fonts/tabler-icons.woff2') }}") format("woff2"),
           url("{{ asset('vendor/tabler-icons/fonts/tabler-icons.woff') }}") format("woff");
    }
    body { font-family: 'Inter', sans-serif; background: #FDFDFD; }
    [x-cloak] { display: none !important; }
    :root { --brand: {{ $platformColor ?? '#e8470a' }}; }
    ::selection { background: var(--brand); color: #fff; }
    .no-scrollbar::-webkit-scrollbar { display: none; }
    .marquee-track { animation: marquee 28s linear infinite; }
    @keyframes marquee { from { transform: translateX(0); } to { transform: translateX(-50%); } }
    @keyframes fadeUp { from { opacity:0; transform:translateY(20px); } to { opacity:1; transform:translateY(0); } }
    .fade-up { animation: fadeUp .55s ease both; }
    .delay-1 { animation-delay:.1s; }
    .delay-2 { animation-delay:.22s; }
    .delay-3 { animation-delay:.38s; }
    .delay-4 { animation-delay:.52s; }
  </style>
</head>

<body class="text-slate-900 antialiased" x-data>

{{-- ══════════════════════════════════════
     NAV (transparent → glass on scroll)
══════════════════════════════════════ --}}
<nav
  x-data="{ scrolled: false, open: false }"
  x-init="window.addEventListener('scroll', () => scrolled = window.scrollY > 20)"
  :class="scrolled ? 'bg-white/80 backdrop-blur-xl border-b border-slate-100 py-4 shadow-sm' : 'bg-transparent py-6'"
  class="fixed top-0 w-full z-50 transition-all duration-500">
  <div class="max-w-7xl mx-auto px-6 flex items-center justify-between">

    {{-- Logo --}}
    <a href="/" class="flex items-center gap-2 hover:opacity-90 transition-opacity">
      @if(!empty($platformLogo))
        <img src="{{ asset('storage/'.$platformLogo) }}" alt="{{ $platformName ?? 'Mata3em' }}"
             class="h-9 w-auto max-w-[160px] object-contain">
      @else
        <div class="w-8 h-8 rounded-xl flex items-center justify-center rotate-3 hover:rotate-6 transition-transform shadow-md"
             style="background:{{ $platformColor ?? '#e8470a' }};box-shadow:0 4px 12px color-mix(in srgb, {{ $platformColor ?? '#e8470a' }} 30%, transparent)">
          <x-ti name="qrcode" class="text-white text-sm"/>
        </div>
        <span class="font-extrabold text-xl tracking-tight text-slate-900">
          {{ $platformName ?? 'Mata3em' }}
        </span>
      @endif
    </a>

    {{-- Desktop links --}}
    <div class="hidden md:flex items-center gap-8">
      @foreach([['Features','#features'],['How It Works','#how-it-works'],['Pricing','#pricing'],['Demo','/menu-demo']] as [$label,$href])
      <a href="{{ $href }}" class="text-sm font-medium text-slate-600 hover:text-[#e8470a] transition-colors">{{ $label }}</a>
      @endforeach
    </div>

    {{-- Desktop CTAs --}}
    <div class="hidden md:flex items-center gap-4">
      <a href="{{ route('admin.login') }}" class="text-sm font-medium text-slate-600 hover:text-slate-900 px-4 py-2">Sign in</a>
      <a href="{{ route('register') }}" class="bg-slate-900 hover:bg-slate-800 text-white px-5 py-2.5 rounded-full text-sm font-semibold transition-all hover:shadow-lg hover:shadow-slate-900/20">
        Get Started
      </a>
    </div>

    {{-- Mobile hamburger --}}
    <button @click="open = !open" class="md:hidden p-2 text-slate-900" aria-label="Toggle menu">
      <span x-show="!open"><x-ti name="menu-2" class="text-xl"/></span>
      <span x-show="open" x-cloak><x-ti name="x" class="text-xl"/></span>
    </button>
  </div>

  {{-- Mobile menu --}}
  <div x-show="open" x-cloak x-transition class="md:hidden bg-white/95 backdrop-blur-xl border-t border-slate-100">
    <nav class="max-w-7xl mx-auto px-6 py-4 flex flex-col gap-1">
      @foreach([['Features','#features'],['How It Works','#how-it-works'],['Pricing','#pricing'],['Demo','/menu-demo']] as [$label,$href])
      <a href="{{ $href }}" @click="open=false" class="px-3 py-3 rounded-xl text-slate-700 hover:bg-slate-50 font-medium text-sm">{{ $label }}</a>
      @endforeach
      <div class="pt-3 mt-2 border-t border-slate-100 flex flex-col gap-2">
        <a href="{{ route('admin.login') }}" class="block text-center py-3 rounded-xl border border-slate-200 text-sm font-medium">Sign in</a>
        <a href="{{ route('register') }}" class="block text-center py-3 rounded-xl bg-[#e8470a] text-white text-sm font-semibold">Start free — 14 day trial</a>
      </div>
    </nav>
  </div>
</nav>

{{-- ══════════════════════════════════════
     HERO — Dashboard Reveal
══════════════════════════════════════ --}}
<section class="relative pt-36 pb-16 overflow-hidden bg-[#FDFDFD]">
  {{-- Soft gradient bg --}}
  <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[700px] h-[500px] bg-gradient-to-b from-orange-50 to-transparent blur-3xl -z-10 rounded-full opacity-80 pointer-events-none"></div>

  <div class="max-w-5xl mx-auto px-6 text-center relative z-10">
    <div class="fade-up delay-1 inline-flex items-center gap-2 px-4 py-2 rounded-full bg-orange-50 border border-orange-100 text-[#c03d08] text-sm font-semibold mb-8 cursor-pointer hover:bg-orange-100 transition-colors">
      <span class="flex h-2 w-2 rounded-full bg-[#e8470a] animate-pulse"></span>
      Now live across MENA <x-ti name="chevron-right" class="text-sm"/>
    </div>

    <h1 class="fade-up delay-2 text-5xl md:text-7xl font-extrabold text-slate-900 tracking-tight leading-[1.05] mb-6">
      Your menu, digital &amp;<br class="hidden md:block">
      <span class="text-transparent bg-clip-text bg-gradient-to-r from-[#e8470a] to-orange-400">live in minutes.</span>
    </h1>

    <p class="fade-up delay-3 text-xl text-slate-500 mb-10 max-w-2xl mx-auto leading-relaxed">
      QR menus, WhatsApp ordering, and analytics — built for MENA restaurants. No app downloads. No reprinting. Live in under 10 minutes.
    </p>

    <div class="fade-up delay-4 flex flex-col sm:flex-row gap-4 justify-center items-center mb-20">
      <a href="{{ route('register') }}"
         class="w-full sm:w-auto bg-[#e8470a] hover:bg-[#c93d08] text-white px-8 py-4 rounded-full text-lg font-semibold transition-all shadow-[0_8px_30px_rgba(232,71,10,0.35)] hover:-translate-y-0.5">
        Start your free trial
      </a>
      <span class="text-slate-400 text-sm font-medium">No credit card required.</span>
    </div>
  </div>

  {{-- Dashboard mockup --}}
  <div class="max-w-6xl mx-auto px-6 relative z-10">
    <div class="bg-white rounded-t-[2.5rem] border border-slate-200 shadow-[0_0_60px_-15px_rgba(0,0,0,0.12)] h-[500px] flex overflow-hidden text-left relative">

      {{-- Sidebar --}}
      <div class="w-60 bg-slate-50 border-r border-slate-200 p-4 hidden md:flex flex-col gap-1 shrink-0">
        <div class="flex items-center gap-2 px-3 py-4 mb-3 border-b border-slate-200/60">
          <div class="w-6 h-6 bg-[#e8470a] rounded flex items-center justify-center shadow-sm">
            <x-ti name="qrcode" class="text-white text-xs"/>
          </div>
          <span class="font-bold text-slate-900 tracking-tight text-sm">Mata3em</span>
        </div>
        @foreach([
          ['ti-layout-dashboard','Overview',true, null],
          ['ti-receipt','Orders',false,'12'],
          ['ti-chart-bar','Analytics',false, null],
          ['ti-menu-2','Menu Builder',false, null],
          ['ti-brand-whatsapp','WhatsApp',false, null],
        ] as [$icon,$label,$active,$badge])
        <div class="flex items-center gap-3 p-3 rounded-xl text-sm font-medium cursor-pointer
          {{ $active ? 'bg-white border border-slate-200 shadow-sm text-[#e8470a]' : 'text-slate-500 hover:bg-slate-200/50 hover:text-slate-900' }}">
          <x-ti :name="$icon" class="text-base"/>
          {{ $label }}
          @if($badge)
          <span class="ml-auto bg-orange-100 text-[#e8470a] py-0.5 px-2 rounded-full text-[10px] font-bold">{{ $badge }}</span>
          @endif
        </div>
        @endforeach
        <div class="mt-auto mb-6">
          <div class="flex items-center gap-3 p-3 rounded-xl text-slate-500 hover:bg-slate-200/50 hover:text-slate-900 font-medium text-sm cursor-pointer">
            <x-ti name="settings" class="text-base"/> Settings
          </div>
        </div>
      </div>

      {{-- Main content --}}
      <div class="flex-1 p-7 bg-white flex flex-col min-w-0">
        <div class="flex justify-between items-start mb-7">
          <div>
            <h2 class="text-xl font-bold text-slate-900 mb-0.5">Today's Overview</h2>
            <p class="text-sm text-slate-400">{{ now()->format('l, M j, Y') }}</p>
          </div>
          <div class="flex gap-3 items-center">
            <div class="relative hidden lg:block">
              <x-ti name="search" class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm"/>
              <input type="text" placeholder="Search orders…" readonly
                class="pl-9 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm w-52 focus:outline-none shadow-inner">
            </div>
            <div class="w-9 h-9 rounded-full border border-slate-200 flex items-center justify-center text-slate-500 cursor-pointer relative">
              <x-ti name="bell" class="text-base"/>
              <div class="absolute top-2 right-2 w-1.5 h-1.5 bg-[#e8470a] rounded-full border-2 border-white"></div>
            </div>
          </div>
        </div>

        {{-- Stats row --}}
        <div class="grid grid-cols-3 gap-4 mb-6">
          <div class="bg-white border border-slate-200 shadow-sm p-4 rounded-2xl">
            <div class="flex justify-between items-start mb-1.5">
              <p class="text-xs font-medium text-slate-500">QR Scans Today</p>
              <div class="p-1.5 bg-orange-50 text-[#e8470a] rounded-lg"><x-ti name="trending-up" class="text-sm"/></div>
            </div>
            <h3 class="text-2xl font-black text-slate-900 mb-1">248</h3>
            <p class="text-xs font-semibold text-emerald-600 bg-emerald-50 inline-block px-2 py-0.5 rounded-md">+14.2% vs yesterday</p>
          </div>
          <div class="bg-white border border-slate-200 shadow-sm p-4 rounded-2xl">
            <div class="flex justify-between items-start mb-1.5">
              <p class="text-xs font-medium text-slate-500">WhatsApp Orders</p>
              <div class="p-1.5 bg-green-50 text-green-600 rounded-lg"><x-ti name="brand-whatsapp" class="text-sm"/></div>
            </div>
            <h3 class="text-2xl font-black text-slate-900 mb-1">37</h3>
            <div class="flex gap-1.5 mt-1">
              <span class="text-[10px] font-bold text-slate-500 bg-slate-100 px-2 py-0.5 rounded">TABLE: 24</span>
              <span class="text-[10px] font-bold text-[#e8470a] bg-orange-50 px-2 py-0.5 rounded">TAKEAWAY: 13</span>
            </div>
          </div>
          <div class="bg-white border border-slate-200 shadow-sm p-4 rounded-2xl">
            <div class="flex justify-between items-start mb-1.5">
              <p class="text-xs font-medium text-slate-500">Active Branches</p>
              <div class="p-1.5 bg-blue-50 text-blue-600 rounded-lg"><x-ti name="building-store" class="text-sm"/></div>
            </div>
            <h3 class="text-2xl font-black text-slate-900 mb-1">4</h3>
            <p class="text-xs font-semibold text-emerald-600 bg-emerald-50 inline-block px-2 py-0.5 rounded-md">All online</p>
          </div>
        </div>

        {{-- Orders table --}}
        <div class="flex-1 border border-slate-200 rounded-2xl overflow-hidden flex flex-col shadow-sm">
          <div class="px-5 py-3 bg-slate-50 border-b border-slate-200 flex justify-between items-center">
            <h3 class="font-bold text-slate-900 text-sm">Live Orders</h3>
            <button class="text-xs font-bold text-[#e8470a] hover:text-[#c93d08]">View All</button>
          </div>
          <div class="flex-1 overflow-hidden flex flex-col bg-white">
            <div class="grid grid-cols-12 gap-3 px-5 py-2.5 border-b border-slate-100 text-[10px] font-semibold text-slate-400 uppercase tracking-wider">
              <div class="col-span-2">Order</div>
              <div class="col-span-3">Customer</div>
              <div class="col-span-2">Amount</div>
              <div class="col-span-3">Status</div>
              <div class="col-span-2 text-right">Action</div>
            </div>
            @foreach([
              ['#1042','Rami T.','Table 7 · QR','$28.50','Cooking','bg-amber-100 text-amber-700'],
              ['#1041','Sara J.','Hamra Branch','$55.00','WhatsApp Sent','bg-green-100 text-green-700'],
              ['#1040','Karim N.','Table 3 · QR','$19.00','Served','bg-slate-100 text-slate-600'],
            ] as [$ord,$cust,$src,$amt,$status,$badge])
            <div class="grid grid-cols-12 gap-3 px-5 py-3.5 border-b border-slate-50 items-center hover:bg-slate-50/50 transition-colors">
              <div class="col-span-2 font-bold text-slate-900 text-sm">{{ $ord }}</div>
              <div class="col-span-3">
                <div class="font-semibold text-slate-900 text-sm">{{ $cust }}</div>
                <div class="text-[10px] text-slate-400">{{ $src }}</div>
              </div>
              <div class="col-span-2 font-bold text-slate-900 text-sm">{{ $amt }}</div>
              <div class="col-span-3">
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-bold {{ $badge }}">
                  @if($status === 'Cooking')<span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>@endif
                  {{ $status }}
                </span>
              </div>
              <div class="col-span-2 text-right text-slate-400 cursor-pointer"><x-ti name="dots" class="text-lg"/></div>
            </div>
            @endforeach
          </div>
        </div>
      </div>

      {{-- Fade-out gradient --}}
      <div class="absolute bottom-0 left-0 w-full h-28 bg-gradient-to-t from-[#FDFDFD] to-transparent pointer-events-none"></div>
    </div>
  </div>
</section>

{{-- ══════════════════════════════════════
     MARQUEE
══════════════════════════════════════ --}}
<div class="py-8 border-y border-slate-100 bg-white overflow-hidden">
  <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider text-center mb-6">Powering restaurants across the MENA region</p>
  <div class="flex whitespace-nowrap">
    <div class="marquee-track flex items-center gap-16 pr-16 text-sm font-semibold text-slate-400">
      @php $brands = ['Burger Lab · Beirut 🇱🇧','Levant Kitchen · Amman 🇯🇴','Nour Bistro · Cairo 🇪🇬','Saffron · Dubai 🇦🇪','Tawlet · Beirut 🇱🇧','Mashawi House · Irbid 🇯🇴','Sea View · Alexandria 🇪🇬','Al Baik · Abu Dhabi 🇦🇪']; @endphp
      @foreach(array_merge($brands, $brands) as $b)
      <span class="inline-block">{{ $b }}</span>
      @endforeach
    </div>
  </div>
</div>

{{-- ══════════════════════════════════════
     HOW IT WORKS
══════════════════════════════════════ --}}
<section id="how-it-works" class="py-32 bg-[#FDFDFD]">
  <div class="max-w-7xl mx-auto px-6">
    <div class="text-center mb-16">
      <h2 class="text-xs font-bold text-[#e8470a] uppercase tracking-[.2em] mb-3">Setup Process</h2>
      <h3 class="text-3xl md:text-4xl font-extrabold text-slate-900">From sign-up to first order in 10 minutes.</h3>
    </div>

    <div class="grid md:grid-cols-3 gap-12 relative max-w-5xl mx-auto">
      <div class="hidden md:block absolute top-10 left-[20%] right-[20%] h-px bg-slate-200 -z-10"></div>
      @foreach([
        ['ti-user-plus','1. Create Account','Register your restaurant and get your branded QR menu URL in under 2 minutes.','hover:border-orange-200'],
        ['ti-file-text','2. Build Your Menu','Add items, photos, and prices. Arabic, English & French built in — no tech skills needed.','hover:border-orange-200'],
        ['ti-qrcode','3. Print &amp; Go Live','QR codes per table. Customers scan and order via WhatsApp instantly.','hover:border-orange-200'],
      ] as [$icon,$title,$desc,$hover])
      <div class="text-center group">
        <div class="w-20 h-20 mx-auto bg-white border-2 border-slate-100 rounded-[1.5rem] flex items-center justify-center mb-6 shadow-sm {{ $hover }} group-hover:-translate-y-1 transition-all">
          <x-ti :name="$icon" class="text-3xl text-[#e8470a]"/>
        </div>
        <h4 class="text-xl font-bold mb-3 text-slate-900">{!! $title !!}</h4>
        <p class="text-slate-500 leading-relaxed">{{ $desc }}</p>
      </div>
      @endforeach
    </div>
  </div>
</section>

{{-- ══════════════════════════════════════
     ZIG-ZAG FEATURES
══════════════════════════════════════ --}}
<section id="features" class="py-32 bg-white">
  <div class="max-w-7xl mx-auto px-6 flex flex-col gap-32">

    {{-- Feature 1: QR Menus --}}
    <div class="grid md:grid-cols-2 gap-16 items-center">
      <div>
        <div class="w-12 h-12 bg-orange-100 text-[#e8470a] rounded-2xl flex items-center justify-center mb-6">
          <x-ti name="qrcode" class="text-2xl"/>
        </div>
        <h2 class="text-4xl font-bold text-slate-900 mb-6 leading-tight">Digital menus that<br>actually look good.</h2>
        <p class="text-lg text-slate-600 mb-8 leading-relaxed">
          Say goodbye to clunky PDFs. Build beautiful, interactive menus your customers access instantly — no app download, no friction.
        </p>
        <ul class="space-y-4">
          @foreach(['Zero app downloads required','Real-time price updates across all tables','Arabic, English & French on the same menu'] as $item)
          <li class="flex items-center gap-3 text-slate-700 font-medium">
            <x-ti name="circle-check" class="text-xl text-[#e8470a]"/> {{ $item }}
          </li>
          @endforeach
        </ul>
      </div>

      {{-- Phone mockup --}}
      <div class="relative">
        <div class="absolute inset-0 bg-orange-50 rounded-[3rem] -rotate-3 transform pointer-events-none"></div>
        <div class="relative bg-white border border-slate-100 rounded-[2.5rem] shadow-xl p-8 flex justify-center items-center min-h-[540px]">
          <div class="w-[260px] bg-slate-900 rounded-[2.5rem] p-2 shadow-2xl border-4 border-slate-800">
            <div class="bg-slate-50 w-full rounded-[2rem] overflow-hidden flex flex-col relative">
              {{-- Cover --}}
              <div class="h-36 bg-[#1a237e] relative shrink-0 flex items-end p-4">
                <div class="absolute inset-0 opacity-20" style="background-image:repeating-linear-gradient(45deg,rgba(255,255,255,.15) 0,rgba(255,255,255,.15) 1px,transparent 0,transparent 50%);background-size:8px 8px;"></div>
                <div>
                  <h3 class="text-xl font-black text-white leading-tight mb-0.5">Burger Palace</h3>
                  <div class="flex items-center gap-2 text-white/80 text-xs font-medium">
                    <x-ti name="star-filled" class="text-orange-400"/> 4.8 · Hamra, Beirut
                  </div>
                </div>
              </div>
              {{-- Categories --}}
              <div class="bg-white border-b border-slate-100 px-3 py-2.5 flex gap-3 overflow-x-hidden shrink-0 shadow-sm">
                @foreach(['Popular','Burgers','Pizza','Drinks'] as $i => $cat)
                <span class="text-[10px] font-bold whitespace-nowrap cursor-pointer pb-0.5 {{ $i===0 ? 'text-slate-900 border-b-2 border-[#e8470a]' : 'text-slate-400' }}">{{ $cat }}</span>
                @endforeach
              </div>
              {{-- Items --}}
              <div class="p-3 flex flex-col gap-2.5 bg-slate-50">
                @foreach([['Classic Burger','Sourdough bun, beef patty, special sauce','$12.50'],['Spicy Chicken','Crispy chicken, jalapeño, sriracha mayo','$11.00']] as [$n,$d,$p])
                <div class="bg-white p-2.5 rounded-2xl shadow-sm border border-slate-100 flex gap-2.5">
                  <div class="flex-1 flex flex-col">
                    <h4 class="text-xs font-bold text-slate-900 mb-0.5 leading-tight">{{ $n }}</h4>
                    <p class="text-[9px] text-slate-400 leading-relaxed mb-1.5 line-clamp-2">{{ $d }}</p>
                    <div class="font-bold text-xs text-slate-900 mt-auto">{{ $p }}</div>
                  </div>
                  <div class="w-16 h-16 rounded-xl bg-orange-100 shrink-0 flex items-center justify-center relative">
                    <x-ti name="flame" class="text-[#e8470a] text-xl"/>
                    <div class="absolute bottom-0.5 right-0.5 w-5 h-5 bg-[#e8470a] text-white rounded-full flex items-center justify-center shadow">
                      <x-ti name="plus" class="text-[10px]"/>
                    </div>
                  </div>
                </div>
                @endforeach
              </div>
              {{-- WhatsApp CTA --}}
              <div class="m-3 rounded-2xl bg-[#25D366] py-3 text-center text-white text-[11px] font-bold flex items-center justify-center gap-1.5 shadow-lg shadow-green-500/30">
                <x-ti name="brand-whatsapp" class="text-base"/> Order via WhatsApp
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    {{-- Feature 2: Analytics (reversed) --}}
    <div class="grid md:grid-cols-2 gap-16 items-center">
      {{-- Chart mockup --}}
      <div class="order-2 md:order-1 relative">
        <div class="absolute inset-0 bg-blue-50 rounded-[3rem] rotate-3 transform pointer-events-none"></div>
        <div class="relative bg-white border border-slate-100 rounded-[2.5rem] shadow-xl p-8 min-h-[460px] flex flex-col">
          <div class="flex justify-between items-center mb-6">
            <div class="font-bold text-slate-800 text-xl">QR Scans & Orders</div>
            <div class="px-3 py-1 bg-orange-100 text-[#e8470a] text-sm font-semibold rounded-full">+24% this week</div>
          </div>
          <div class="flex gap-4 mb-6">
            <div class="flex items-center gap-2"><div class="w-3 h-3 bg-[#e8470a] rounded-sm"></div><span class="text-xs text-slate-500 font-bold">Scans</span></div>
            <div class="flex items-center gap-2"><div class="w-3 h-3 bg-[#1a237e]/30 rounded-sm"></div><span class="text-xs text-slate-500 font-bold">Orders</span></div>
          </div>
          <div class="flex-1 flex items-end gap-2.5 px-2">
            @foreach([30,45,28,62,88,52,78,100,67,85,72,90] as $h)
            <div class="flex-1 rounded-t-lg relative group transition-all hover:opacity-90 flex flex-col justify-end overflow-hidden cursor-pointer" style="height:{{ $h }}%; background:rgba(26,35,126,0.12);">
              <div class="w-full rounded-t-lg" style="height:{{ (int)($h*0.55) }}%; background:#e8470a;"></div>
            </div>
            @endforeach
          </div>
          <div class="flex justify-between mt-4 text-xs text-slate-400 font-medium px-2">
            <span>Mon</span><span>Tue</span><span>Wed</span><span>Thu</span><span>Fri</span><span>Sat</span><span>Sun</span>
          </div>
          {{-- Stat chips --}}
          <div class="mt-6 grid grid-cols-3 gap-3">
            @foreach([['248','Scans today','ti-qrcode','orange'],['37','Orders','ti-brand-whatsapp','green'],['4','Branches','ti-building-store','blue']] as [$val,$lbl,$icon,$c])
            <div class="bg-slate-50 border border-slate-100 rounded-2xl p-4 text-center">
              <x-ti :name="$icon" :class="'text-' . $c . '-500 text-lg mb-1'"/>
              <div class="text-xl font-black text-slate-900">{{ $val }}</div>
              <div class="text-[10px] text-slate-400 font-semibold uppercase tracking-wide">{{ $lbl }}</div>
            </div>
            @endforeach
          </div>
        </div>
      </div>

      <div class="order-1 md:order-2 md:pl-8">
        <div class="w-12 h-12 bg-blue-100 text-[#1a237e] rounded-2xl flex items-center justify-center mb-6">
          <x-ti name="chart-bar" class="text-2xl"/>
        </div>
        <h2 class="text-4xl font-bold text-slate-900 mb-6 leading-tight">Insights that drive<br>real growth.</h2>
        <p class="text-lg text-slate-600 mb-8 leading-relaxed">
          Stop guessing. Know which menu items drive the most WhatsApp orders, which tables scan the most, and when your peak hours hit — all in one dashboard.
        </p>
        <a href="{{ route('register') }}" class="inline-flex items-center gap-2 text-[#e8470a] font-bold hover:gap-3 transition-all">
          Explore Analytics <x-ti name="arrow-right"/>
        </a>
      </div>
    </div>

  </div>
</section>

{{-- ══════════════════════════════════════
     VALUE PROP GRID
══════════════════════════════════════ --}}
<section class="py-24 bg-slate-50 border-y border-slate-100">
  <div class="max-w-7xl mx-auto px-6">
    <div class="grid md:grid-cols-3 gap-8">
      @foreach([
        ['ti-qrcode','bg-orange-50 text-[#e8470a]','QR Menus & WhatsApp','One scan per table — no app needed. Customers see your menu and send orders straight to your WhatsApp number.'],
        ['ti-device-mobile','bg-emerald-50 text-emerald-600','Works on Any Device','No proprietary hardware. Works on any phone, tablet, or desktop — your staff and customers already have it.'],
        ['ti-language','bg-blue-50 text-[#1a237e]','Arabic RTL Built In','Publish your menu in Arabic, English, and French on the same page — with full right-to-left support.'],
      ] as [$icon,$tone,$title,$desc])
      <div class="bg-white p-8 rounded-[2rem] border border-slate-100 shadow-sm hover:shadow-md transition-shadow">
        <div class="w-10 h-10 {{ $tone }} rounded-full flex items-center justify-center mb-6">
          <x-ti :name="$icon" class="text-lg"/>
        </div>
        <h3 class="text-xl font-bold mb-3 text-slate-900">{{ $title }}</h3>
        <p class="text-slate-600 leading-relaxed">{{ $desc }}</p>
      </div>
      @endforeach
    </div>
  </div>
</section>

{{-- ══════════════════════════════════════
     FEATURE MATRIX
══════════════════════════════════════ --}}
<section class="py-28 bg-white border-b border-slate-100">
  <div class="max-w-7xl mx-auto px-6">
    <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-8 mb-14">
      <div class="max-w-2xl">
        <h2 class="text-xs font-bold text-[#e8470a] uppercase tracking-[.2em] mb-3">More built-in features</h2>
        <h3 class="text-3xl md:text-4xl font-extrabold text-slate-900 leading-tight">Everything your restaurant needs.</h3>
      </div>
      <p class="text-slate-500 text-lg max-w-sm leading-relaxed">Built for MENA restaurants — from single cafés to multi-branch chains.</p>
    </div>

    <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-5">
      @foreach([
        ['ti-qrcode','bg-orange-50 text-[#e8470a]','QR Code Menus','One scan per table. Customers see your full menu instantly with no app download.'],
        ['ti-brand-whatsapp','bg-green-50 text-green-600','WhatsApp Orders','Pre-filled order messages sent straight to your number. Zero friction.'],
        ['ti-chart-bar','bg-blue-50 text-[#1a237e]','Analytics Dashboard','Scans, views & WhatsApp clicks per branch. Know what\'s popular.'],
        ['ti-language','bg-purple-50 text-purple-600','Arabic RTL','AR, EN & FR on the same menu with full right-to-left support.'],
        ['ti-building-store','bg-slate-100 text-slate-700','Multi-branch','All your locations under one dashboard. Separate menus and QR codes per branch.'],
        ['ti-world','bg-cyan-50 text-cyan-600','Custom Domain','menu.yourrestaurant.com — branded and professional.'],
        ['ti-file-type-pdf','bg-rose-50 text-rose-600','PDF Export','Print-ready A4 menu download. Great for print backup.'],
        ['ti-gift','bg-amber-50 text-amber-600','14-day Free Trial','Full access, no credit card. Go live and see results before paying.'],
      ] as [$icon,$tone,$title,$desc])
      <div class="group bg-slate-50 hover:bg-white border border-slate-100 hover:border-slate-200 rounded-[2rem] p-7 transition-all hover:-translate-y-1 hover:shadow-xl hover:shadow-slate-900/5">
        <div class="w-12 h-12 {{ $tone }} rounded-2xl flex items-center justify-center mb-5 group-hover:scale-105 transition-transform">
          <x-ti :name="$icon" class="text-xl"/>
        </div>
        <h4 class="text-base font-extrabold text-slate-900 mb-2">{{ $title }}</h4>
        <p class="text-sm text-slate-600 leading-relaxed">{{ $desc }}</p>
      </div>
      @endforeach
    </div>
  </div>
</section>

{{-- ══════════════════════════════════════
     DARK COMMAND CENTER
══════════════════════════════════════ --}}
<section class="py-28 bg-[#0d1340] text-white overflow-hidden">
  <div class="max-w-7xl mx-auto px-6 grid lg:grid-cols-2 gap-16 items-center">
    <div>
      <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-white/10 border border-white/10 text-orange-300 text-sm font-bold mb-6">
        <x-ti name="bolt" class="text-sm"/> Live operations layer
      </div>
      <h2 class="text-4xl md:text-5xl font-extrabold tracking-tight mb-6 leading-tight">
        One dashboard for every branch, table, and QR code.
      </h2>
      <p class="text-slate-300 text-lg leading-relaxed mb-8">
        Monitor scan activity in real time, update menu prices instantly across all tables, and keep every location perfectly aligned without reprinting.
      </p>
      <div class="grid sm:grid-cols-2 gap-4">
        @foreach([
          'Branch-level scan tracking',
          'Real-time menu price updates',
          'Table status: active, idle, flagged',
          'WhatsApp order history',
          'Daily analytics reports',
          'Export-ready PDF menus',
        ] as $item)
        <div class="flex items-start gap-3 text-slate-200 font-medium">
          <x-ti name="circle-check" class="text-[#e8470a] text-lg shrink-0 mt-0.5"/>
          <span>{{ $item }}</span>
        </div>
        @endforeach
      </div>
    </div>

    {{-- Operations monitor mockup --}}
    <div class="relative">
      <div class="absolute -inset-8 bg-[#e8470a]/15 blur-3xl rounded-full pointer-events-none"></div>
      <div class="relative bg-white/10 backdrop-blur-xl border border-white/10 rounded-[2rem] p-5 shadow-2xl">
        <div class="flex items-center justify-between mb-5">
          <div>
            <h3 class="font-black text-lg">Operations Monitor</h3>
            <p class="text-xs text-slate-400 font-medium">4 branches · 12 active QR tables · 37 orders today</p>
          </div>
          <div class="flex items-center gap-2 bg-emerald-400/10 text-emerald-300 px-3 py-1 rounded-full text-xs font-bold border border-emerald-400/20">
            <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span> Live
          </div>
        </div>

        <div class="grid grid-cols-3 gap-3 mb-5">
          @foreach([['Scans / hr','28','ti-qrcode'],['On WhatsApp','96%','ti-brand-whatsapp'],['Active tables','18','ti-armchair']] as [$label,$val,$icon])
          <div class="bg-slate-900/70 border border-white/10 rounded-2xl p-4">
            <x-ti :name="$icon" class="text-orange-300 text-base mb-3"/>
            <div class="text-2xl font-black">{{ $val }}</div>
            <div class="text-[10px] text-slate-400 font-bold uppercase tracking-wide">{{ $label }}</div>
          </div>
          @endforeach
        </div>

        <div class="space-y-3">
          @foreach([
            ['Hamra Branch','Peak rush','8 tables active · 12 scans in last hour','ti-flame','text-amber-300 bg-amber-400/10'],
            ['Achrafieh Branch','All clear','Menu updated 5 min ago · 6 tables','ti-map-pin','text-blue-300 bg-blue-400/10'],
            ['Jounieh Branch','Low traffic','2 scans this hour — consider promotion','ti-chart-bar','text-emerald-300 bg-emerald-400/10'],
          ] as [$branch,$status,$detail,$icon,$accent])
          <div class="flex items-center gap-4 bg-slate-900/70 border border-white/10 rounded-2xl p-4 hover:bg-slate-900 transition-colors">
            <div class="w-10 h-10 rounded-xl {{ $accent }} flex items-center justify-center shrink-0">
              <x-ti :name="$icon" class="text-base"/>
            </div>
            <div class="flex-1 min-w-0">
              <div class="flex items-center justify-between gap-3">
                <h4 class="font-bold truncate">{{ $branch }}</h4>
                <span class="text-xs text-slate-400 font-bold shrink-0">{{ $status }}</span>
              </div>
              <p class="text-sm text-slate-400 truncate">{{ $detail }}</p>
            </div>
          </div>
          @endforeach
        </div>
      </div>
    </div>
  </div>
</section>

{{-- ══════════════════════════════════════
     SECURITY & SCALE
══════════════════════════════════════ --}}
<section class="py-24 bg-[#FDFDFD] border-b border-slate-100">
  <div class="max-w-7xl mx-auto px-6">
    <div class="grid lg:grid-cols-3 gap-8 items-stretch">
      <div class="lg:col-span-1 bg-[#1a237e] rounded-[2rem] p-9 text-white shadow-xl shadow-[#1a237e]/20">
        <x-ti name="lock" class="text-4xl mb-8"/>
        <h2 class="text-3xl font-extrabold mb-4">Built for secure, daily operations.</h2>
        <p class="text-blue-100 leading-relaxed">Protect your menu data, tenant access, and branch settings with robust controls.</p>
      </div>
      <div class="lg:col-span-2 grid md:grid-cols-3 gap-5">
        @foreach([
          ['ti-shield-check','Isolated databases','Every restaurant gets its own database. Your data is never shared or mixed.'],
          ['ti-building-store','Multi-branch ready','Separate menus, QR codes, and analytics per location — all from one login.'],
          ['ti-bell','Smart alerts','Get notified for unusual activity, inactive QR codes, and low menu engagement.'],
        ] as [$icon,$title,$text])
        <div class="bg-white border border-slate-100 rounded-[2rem] p-8 shadow-sm hover:shadow-md transition-shadow">
          <div class="w-11 h-11 bg-slate-100 text-slate-700 rounded-2xl flex items-center justify-center mb-6">
            <x-ti :name="$icon" class="text-xl"/>
          </div>
          <h3 class="font-extrabold text-slate-900 text-lg mb-3">{{ $title }}</h3>
          <p class="text-slate-600 text-sm leading-relaxed">{{ $text }}</p>
        </div>
        @endforeach
      </div>
    </div>
  </div>
</section>

{{-- ══════════════════════════════════════
     TESTIMONIALS
══════════════════════════════════════ --}}
<section class="py-32 bg-[#FDFDFD]">
  <div class="max-w-7xl mx-auto px-6">
    <div class="text-center mb-16">
      <h2 class="text-xs font-bold text-[#e8470a] uppercase tracking-[.2em] mb-3">Testimonials</h2>
      <h3 class="text-3xl md:text-4xl font-extrabold text-slate-900">Loved by owners across the region.</h3>
    </div>

    <div class="grid md:grid-cols-3 gap-8">
      @foreach([
        ['Setup took 8 minutes. Customers WhatsApp us structured orders — no more voice note chaos.','Rami Mansour','Owner · Burger Lab, Beirut 🇱🇧','RM'],
        ['القائمة بالعربي والإنجليزي. الطلبات أصبحت أسرع بكثير ونرى نتائج ملموسة كل يوم.','Sara Al-Masri','Manager · Levant Kitchen, Amman 🇯🇴','SM'],
        ['4 branches, one dashboard. QR per table changed everything for our ops team.','Karim Nour','Founder · Nour Bistro, Cairo 🇪🇬','KN'],
      ] as [$quote,$name,$role,$initials])
      <div class="bg-white border border-slate-100 p-8 rounded-[2rem] shadow-sm hover:shadow-lg transition-shadow relative flex flex-col">
        <x-ti name="quote" class="text-5xl text-orange-50 absolute top-6 right-6"/>
        <div class="flex gap-1 mb-6">
          @for($i=0;$i<5;$i++)<x-ti name="star-filled" class="text-sm text-amber-400"/>@endfor
        </div>
        <p class="text-slate-600 font-medium leading-relaxed mb-8 relative z-10 flex-1">"{{ $quote }}"</p>
        <div class="flex items-center gap-4 mt-auto">
          <span class="w-12 h-12 rounded-full bg-[#e8470a] text-white font-bold text-sm flex items-center justify-center shrink-0">{{ $initials }}</span>
          <div>
            <h5 class="font-bold text-slate-900 text-sm">{{ $name }}</h5>
            <p class="text-xs text-slate-500 font-medium">{{ $role }}</p>
          </div>
        </div>
      </div>
      @endforeach
    </div>
  </div>
</section>

{{-- ══════════════════════════════════════
     PRICING
══════════════════════════════════════ --}}
<section id="pricing" class="py-32 bg-white">
  <div class="max-w-5xl mx-auto px-6">
    <div class="text-center mb-16">
      <h2 class="text-4xl font-extrabold text-slate-900 mb-4">Simple, transparent pricing.</h2>
      <p class="text-xl text-slate-500">{{ config('Mata3em.trial_days', 14) }}-day free trial. Upgrade when you're ready.</p>
    </div>

    <div x-data="{ yearly: false }">
      {{-- Toggle --}}
      <div class="flex justify-center mb-10">
        <div class="inline-flex p-1.5 rounded-2xl bg-slate-100 gap-1">
          <button @click="yearly=false" :class="!yearly?'bg-white shadow text-slate-900':'text-slate-500'" class="px-6 py-2.5 rounded-xl text-sm font-semibold transition-all">Monthly</button>
          <button @click="yearly=true"  :class="yearly?'bg-white shadow text-slate-900':'text-slate-500'"  class="px-6 py-2.5 rounded-xl text-sm font-semibold transition-all">
            Yearly <span class="ml-1 text-[#e8470a] font-bold text-[11px]">−20%</span>
          </button>
        </div>
      </div>

      <div class="grid md:grid-cols-{{ count($plans ?? []) > 2 ? '3' : '2' }} gap-8 max-w-5xl mx-auto">
        @foreach($plans ?? [] as $plan)
        @php
          $isPro    = $plan->slug === 'pro';
          $features = (array) $plan->features;
          $mo       = (int) $plan->price_monthly;
          $yr       = (int) round($plan->price_monthly * 0.8);
        @endphp
        <div class="relative flex flex-col rounded-[2rem] p-10 transition-all hover:-translate-y-1
             {{ $isPro ? 'bg-slate-900 border border-slate-800 shadow-2xl text-white' : 'bg-white border border-slate-200 shadow-sm' }}">
          @if($isPro)
          <div class="absolute top-0 right-0 bg-[#e8470a] text-[10px] font-black px-3 py-1 rounded-bl-2xl rounded-tr-[2rem] uppercase tracking-wider text-white">Most Popular</div>
          @endif

          <h3 class="text-2xl font-bold mb-2 {{ $isPro ? 'text-white' : 'text-slate-900' }}">{{ $plan->name }}</h3>
          <p class="{{ $isPro ? 'text-slate-400' : 'text-slate-500' }} mb-6 text-sm">
            @if($plan->slug==='starter') Essential for one branch
            @elseif($plan->slug==='pro') Full features to grow
            @else For chains & groups
            @endif
          </p>

          <div class="mb-8 flex items-baseline gap-1">
            <span class="text-5xl font-black {{ $isPro ? 'text-white' : 'text-slate-900' }}">
              $<span x-text="yearly ? {{ $yr }} : {{ $mo }}">{{ $mo }}</span>
            </span>
            <span class="{{ $isPro ? 'text-slate-400' : 'text-slate-500' }} font-medium">/mo</span>
          </div>

          <ul class="space-y-4 mb-8 flex-1">
            @foreach(array_filter([
              "Up to {$plan->max_branches} branch".($plan->max_branches>1?'es':''),
              "Up to {$plan->max_items} menu items",
              'QR menus & WhatsApp ordering',
              $plan->slug!=='starter' ? 'AR / EN / FR multilingual' : null,
              $plan->slug!=='starter' ? 'Analytics dashboard' : null,
              ($features['custom_domain']??false) ? 'Custom domain' : null,
              ($features['white_label']??false) ? 'White-label' : null,
              ($features['pdf_export']??false) ? 'PDF export' : null,
            ]) as $feat)
            <li class="flex items-center gap-3 {{ $isPro ? 'text-slate-200' : 'text-slate-700' }}">
              <x-ti name="circle-check" class="text-xl text-[#e8470a]"/> {{ $feat }}
            </li>
            @endforeach
          </ul>

          <a href="{{ route('register', ['plan' => $plan->slug]) }}"
             class="w-full py-4 rounded-2xl font-bold text-center transition-colors block
                    {{ $isPro ? 'bg-[#e8470a] hover:bg-[#c93d08] text-white' : 'border-2 border-slate-200 text-slate-900 hover:border-[#e8470a] hover:text-[#e8470a]' }}">
            Start Free Trial
          </a>
        </div>
        @endforeach
      </div>
    </div>
  </div>
</section>

{{-- ══════════════════════════════════════
     FAQ
══════════════════════════════════════ --}}
<section class="py-32 bg-white border-t border-slate-100">
  <div class="max-w-4xl mx-auto px-6">
    <div class="text-center mb-16">
      <h2 class="text-3xl md:text-4xl font-extrabold text-slate-900 mb-4">Frequently asked questions</h2>
      <p class="text-lg text-slate-500">Everything you need to know before getting started.</p>
    </div>

    <div class="grid md:grid-cols-2 gap-6">
      @foreach([
        ['Do customers need to download an app?','No. Customers scan the QR code with their phone camera and the menu opens instantly in the browser — no app download ever.'],
        ['How does WhatsApp ordering work?','When a customer taps "Order via WhatsApp", a pre-filled message with their order is sent directly to your restaurant\'s WhatsApp number. You receive it like any other message.'],
        ['Can I have Arabic and English on the same menu?','Yes. Mata3em has full Arabic RTL support built in. You can publish your menu in Arabic, English, and French simultaneously.'],
        ['Is there a setup fee?','Absolutely not. No setup fees, no hidden costs. Start your 14-day free trial with full access and cancel any time.'],
        ['How do I manage multiple branches?','All your branches are managed from one dashboard. Each branch has its own menu, QR codes, and analytics — with one login.'],
        ['What happens when I update a price?','Price updates go live instantly across all your tables and QR codes. No reprinting, no manual updates — just save and it\'s done.'],
      ] as [$q,$a])
      <div class="bg-slate-50 p-6 rounded-2xl hover:bg-slate-100 transition-colors">
        <div class="flex items-start gap-3 mb-3">
          <x-ti name="help-circle" class="text-[#e8470a] text-xl shrink-0 mt-0.5"/>
          <h4 class="font-bold text-slate-900">{{ $q }}</h4>
        </div>
        <p class="text-slate-600 text-sm leading-relaxed pl-8">{{ $a }}</p>
      </div>
      @endforeach
    </div>
  </div>
</section>

{{-- ══════════════════════════════════════
     CTA
══════════════════════════════════════ --}}
<section class="py-24 bg-[#FDFDFD]">
  <div class="max-w-4xl mx-auto px-6">
    <div class="bg-orange-50 rounded-[3rem] p-12 md:p-20 text-center">
      <h2 class="text-4xl md:text-5xl font-extrabold text-slate-900 mb-6">Ready to go digital?</h2>
      <p class="text-xl text-slate-600 mb-10">Join 500+ MENA restaurants. Setup in under 10 minutes. Cancel anytime.</p>
      <a href="{{ route('register') }}"
         class="inline-block bg-[#e8470a] hover:bg-[#c93d08] text-white px-10 py-4 rounded-full text-lg font-bold transition-all shadow-xl shadow-orange-500/25 hover:-translate-y-0.5">
        Create your free menu
      </a>
      <p class="mt-5 text-slate-400 text-sm">{{ config('Mata3em.trial_days', 14) }}-day free trial · No credit card required</p>
    </div>
  </div>
</section>

{{-- ══════════════════════════════════════
     FOOTER
══════════════════════════════════════ --}}
<footer class="bg-white border-t border-slate-100 py-16">
  <div class="max-w-7xl mx-auto px-6 grid grid-cols-2 md:grid-cols-4 gap-8">
    <div class="col-span-2">
      <div class="flex items-center gap-2 mb-4">
        @if(!empty($platformLogo))
          <img src="{{ asset('storage/'.$platformLogo) }}" alt="{{ $platformName ?? 'Mata3em' }}"
               class="h-8 w-auto max-w-[140px] object-contain">
        @else
          <div class="w-6 h-6 rounded-lg flex items-center justify-center" style="background:{{ $platformColor ?? '#e8470a' }}">
            <x-ti name="qrcode" class="text-white text-xs"/>
          </div>
          <span class="font-extrabold text-lg text-slate-900">{{ $platformName ?? 'Mata3em' }}</span>
        @endif
      </div>
      <p class="text-slate-500 text-sm max-w-xs leading-relaxed">
        {{ $platformTagline ?? 'Digital QR menus and WhatsApp ordering for restaurants across Lebanon, Jordan, Egypt and the UAE.' }}
      </p>
      <p class="mt-4 text-lg">🇱🇧 🇯🇴 🇪🇬 🇦🇪</p>
    </div>

    <div>
      <h4 class="font-bold text-slate-900 mb-4">Product</h4>
      <ul class="space-y-3 text-sm text-slate-500">
        <li><a href="#features" class="hover:text-[#e8470a] transition-colors">Features</a></li>
        <li><a href="#pricing" class="hover:text-[#e8470a] transition-colors">Pricing</a></li>
        <li><a href="/menu-demo" class="hover:text-[#e8470a] transition-colors">Demo</a></li>
        <li><a href="/blog" class="hover:text-[#e8470a] transition-colors">Blog</a></li>
      </ul>
    </div>

    <div>
      <h4 class="font-bold text-slate-900 mb-4">Company</h4>
      <ul class="space-y-3 text-sm text-slate-500">
        <li><a href="/about" class="hover:text-[#e8470a] transition-colors">About</a></li>
        <li><a href="/contact" class="hover:text-[#e8470a] transition-colors">Contact</a></li>
        <li><a href="#" class="hover:text-[#e8470a] transition-colors">Privacy</a></li>
        <li><a href="#" class="hover:text-[#e8470a] transition-colors">Terms</a></li>
      </ul>
    </div>
  </div>

  <div class="max-w-7xl mx-auto px-6 mt-16 pt-8 border-t border-slate-100 flex flex-col md:flex-row justify-between items-center gap-4 text-sm text-slate-400">
    <p>© {{ date('Y') }} Mata3em. Built for MENA restaurants.</p>
    <div class="flex flex-wrap justify-center gap-2">
      @foreach(['Apple Pay','G Pay','VISA','MC'] as $pay)
      <span class="px-2.5 py-1 rounded-md bg-slate-100 text-xs font-medium">{{ $pay }}</span>
      @endforeach
    </div>
  </div>
</footer>

</body>
</html>
