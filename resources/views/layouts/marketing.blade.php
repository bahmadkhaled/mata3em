<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Mata3em — Digital QR Menus for MENA Restaurants')</title>
  <meta name="description" content="@yield('description', 'Create a digital menu with QR codes and WhatsApp ordering for your restaurant in minutes. Serving Lebanon, Jordan, Egypt and UAE.')">
  <meta property="og:title" content="@yield('title', 'Mata3em')">
  <meta property="og:description" content="Digital QR menus for MENA restaurants">
  <meta property="og:image" content="{{ asset('images/mata3em_chef.png') }}">
  <meta property="og:type" content="website">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

  @vite(['resources/css/app.css', 'resources/js/app.js'])

  <link rel="stylesheet" href="{{ asset('vendor/tabler-icons/tabler-icons.min.css') }}">
  <style>
    [x-cloak] { display: none !important; }
    .mata-logo { font-family: Georgia, 'Times New Roman', serif; font-weight: 700; line-height: 1; }
    .mata-logo .or { color: #e8470a; }
    .mata-logo .nv { color: #1a237e; }
  </style>
  @yield('head')
</head>
<body class="bg-white text-gray-900 antialiased">

  <header
    x-data="{ open: false }"
    class="sticky top-0 z-50 bg-white/95 backdrop-blur-md border-b border-gray-100 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex items-center justify-between h-16 sm:h-[4.5rem]">

        <a href="/" class="flex items-center gap-2 min-w-0 shrink-0">
          @if(file_exists(public_path('images/mata3em_chef.png')))
          <img src="{{ asset('images/mata3em_chef.png') }}" alt="" class="h-8 w-8 sm:h-9 sm:w-9 object-contain shrink-0" aria-hidden="true">
          @endif
          <span class="mata-logo text-lg sm:text-xl truncate">
            <span class="or">Mata</span><span class="nv">3em</span>
          </span>
        </a>

        <nav class="hidden lg:flex items-center gap-6 xl:gap-8" aria-label="Main">
          @foreach([['How It Works','#how-it-works'],['Features','#features'],['Pricing','#pricing'],['Demo','/menu-demo'],['Blog','/blog']] as [$label, $href])
          <a href="{{ $href }}" class="text-sm font-medium text-gray-600 hover:text-[#e8470a] transition-colors whitespace-nowrap">{{ $label }}</a>
          @endforeach
        </nav>

        <div class="hidden lg:flex items-center gap-2 sm:gap-3 shrink-0">
          <a href="/login" class="text-sm font-medium text-gray-700 hover:text-[#e8470a] px-3 py-2 rounded-lg transition-colors">Sign in</a>
          <a href="/register" class="inline-flex items-center justify-center bg-[#e8470a] hover:bg-[#c93d08] text-white text-sm font-semibold px-4 py-2.5 rounded-xl shadow-md shadow-orange-500/25 transition-all">
            Start free
          </a>
        </div>

        <button type="button"
                @click="open = !open"
                class="lg:hidden p-2 -mr-1 rounded-lg text-gray-700 hover:bg-gray-100"
                :aria-expanded="open"
                aria-label="Toggle menu">
          <svg x-show="!open" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
          <svg x-show="open" x-cloak class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
      </div>
    </div>

    <div x-show="open"
         x-cloak
         x-transition
         class="lg:hidden border-t border-gray-100 bg-white">
      <nav class="max-w-7xl mx-auto px-4 py-4 flex flex-col gap-1" aria-label="Mobile">
        @foreach([['How It Works','#how-it-works'],['Features','#features'],['Pricing','#pricing'],['Demo','/menu-demo'],['Blog','/blog']] as [$label, $href])
        <a href="{{ $href }}" @click="open = false" class="block px-3 py-3 rounded-xl text-gray-700 hover:bg-gray-50 font-medium text-sm">{{ $label }}</a>
        @endforeach
        <div class="pt-3 mt-2 border-t border-gray-100 flex flex-col gap-2">
          <a href="/login" @click="open = false" class="block text-center py-3 rounded-xl border border-gray-200 text-sm font-medium">Sign in</a>
          <a href="/register" @click="open = false" class="block text-center py-3 rounded-xl bg-[#e8470a] text-white text-sm font-semibold">Start free — 14 day trial</a>
        </div>
      </nav>
    </div>
  </header>

  <main>@yield('content')</main>

  <footer class="bg-[#1a237e] text-blue-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
      <div class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-4 gap-8 lg:gap-12">
        <div class="col-span-2 sm:col-span-2 lg:col-span-1">
          <span class="mata-logo text-xl inline-block mb-3">
            <span class="or">Mata</span><span class="nv" style="color:#fff">3em</span>
          </span>
          <p class="text-sm text-blue-200/80 leading-relaxed max-w-xs">
            Digital QR menus and WhatsApp ordering for restaurants across Lebanon, Jordan, Egypt and the UAE.
          </p>
          <p class="mt-4 text-lg" aria-label="Countries">🇱🇧 🇯🇴 🇪🇬 🇦🇪</p>
        </div>
        @foreach([
          ['Product', [['How It Works','#how-it-works'],['Features','#features'],['Pricing','#pricing'],['Demo','/menu-demo']]],
          ['Company', [['About','/about'],['Blog','/blog'],['Contact','/contact']]],
          ['Legal', [['Terms','#'],['Privacy','#']]],
        ] as [$title, $links])
        <div>
          <h4 class="text-white text-sm font-semibold mb-4">{{ $title }}</h4>
          <ul class="space-y-2.5">
            @foreach($links as [$label, $href])
            <li><a href="{{ $href }}" class="text-sm text-blue-200/70 hover:text-white transition-colors">{{ $label }}</a></li>
            @endforeach
          </ul>
        </div>
        @endforeach
      </div>
      <div class="border-t border-white/10 mt-10 pt-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-sm text-blue-200/60">
        <p>© {{ date('Y') }} Mata3em. Built for MENA restaurants.</p>
        <div class="flex flex-wrap justify-center gap-2">
          @foreach(['Apple Pay','G Pay','VISA','MC'] as $pay)
          <span class="px-2.5 py-1 rounded-md bg-white/10 text-xs">{{ $pay }}</span>
          @endforeach
        </div>
      </div>
    </div>
  </footer>

  @yield('scripts')
</body>
</html>
