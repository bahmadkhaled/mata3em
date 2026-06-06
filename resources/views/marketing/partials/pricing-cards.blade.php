@php
  $plans = isset($plans) ? $plans : collect();
@endphp

@if ($plans->isNotEmpty())
<section class="py-16 md:py-24" style="background: #0a0a0a">
  <div class="max-w-7xl mx-auto px-6 lg:px-8">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-start">
      @foreach ($plans as $plan)
      @php $isPro = $plan->slug === 'pro'; @endphp
      <div class="section-reveal relative rounded-2xl p-8 flex flex-col {{ $isPro ? 'orange-glow md:scale-105' : '' }}"
           style="{{ $isPro ? 'background:#161616; border:2px solid #f97316;' : 'background:#161616; border:1px solid #262626;' }}">

        @if ($isPro)
        <div class="absolute -top-4 left-1/2 -translate-x-1/2 whitespace-nowrap">
          <span class="bg-orange-500 text-white text-xs font-bold px-4 py-1.5 rounded-full">
            ⭐ Most Popular Bundle
          </span>
        </div>
        @endif

        <h3 class="text-white text-xl font-bold mb-2">{{ $plan->name }}</h3>
        <p class="text-gray-500 text-sm mb-6">
          @if ($plan->slug === 'starter')
            Essential tools to create and manage your digital menu.
          @elseif ($plan->slug === 'pro')
            Everything you need to grow and scale your restaurant.
          @else
            Complete menu management with advanced insights.
          @endif
        </p>

        <div class="flex items-baseline gap-1 mb-8">
          <span class="text-white text-5xl font-black">$</span>
          <span class="text-white text-5xl font-black"
                x-text="yearly ? {{ (int) round($plan->price_yearly / 12) }} : {{ (int) $plan->price_monthly }}"></span>
          <span class="text-gray-500 text-sm">/monthly</span>
        </div>

        <div class="h-px mb-8" style="background:#262626"></div>
        <p class="text-gray-500 text-xs font-bold tracking-widest mb-5">WHAT'S INCLUDED</p>

        <ul class="space-y-3 mb-8 flex-1">
          <li class="flex items-center gap-3">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="{{ $isPro ? '#f97316' : '#6b7280' }}" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
            </svg>
            <span class="text-gray-400 text-sm">{{ $plan->max_branches }} {{ Str::plural('branch', $plan->max_branches) }}</span>
          </li>
          <li class="flex items-center gap-3">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="{{ $isPro ? '#f97316' : '#6b7280' }}" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
            </svg>
            <span class="text-gray-400 text-sm">Up to {{ number_format($plan->max_items) }} menu items</span>
          </li>
          @if ($plan->features['qr'] ?? true)
          <li class="flex items-center gap-3">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="{{ $isPro ? '#f97316' : '#6b7280' }}" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
            <span class="text-gray-400 text-sm">QR code menus</span>
          </li>
          @endif
          @if ($plan->features['whatsapp'] ?? false)
          <li class="flex items-center gap-3">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="{{ $isPro ? '#f97316' : '#6b7280' }}" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
            <span class="text-gray-400 text-sm">WhatsApp ordering</span>
          </li>
          @endif
          @if ($plan->slug !== 'starter')
          <li class="flex items-center gap-3">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="{{ $isPro ? '#f97316' : '#6b7280' }}" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
            <span class="text-gray-400 text-sm">Multilingual support</span>
          </li>
          @endif
          @if ($plan->features['analytics'] ?? ($plan->slug !== 'starter'))
          <li class="flex items-center gap-3">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="{{ $isPro ? '#f97316' : '#6b7280' }}" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
            <span class="text-gray-400 text-sm">Analytics dashboard</span>
          </li>
          @endif
          @if ($plan->features['custom_domain'] ?? false)
          <li class="flex items-center gap-3">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="{{ $isPro ? '#f97316' : '#6b7280' }}" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
            <span class="text-gray-400 text-sm">Custom domain</span>
          </li>
          @endif
          @if ($plan->features['white_label'] ?? false)
          <li class="flex items-center gap-3">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="{{ $isPro ? '#f97316' : '#6b7280' }}" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
            <span class="text-gray-400 text-sm">White-label branding</span>
          </li>
          @endif
        </ul>

        <a href="{{ route('register', ['plan' => $plan->slug]) }}"
           class="block text-center py-4 rounded-xl font-bold text-sm transition-all
                  {{ $isPro ? 'bg-orange-500 text-white hover:bg-orange-600 shadow-lg shadow-orange-500/30' : 'text-white hover:bg-white/10' }}"
           style="{{ ! $isPro ? 'border:1px solid #2a2a2a' : '' }}">
          Get Started
        </a>
      </div>
      @endforeach
    </div>

    <div class="text-center mt-12 section-reveal">
      <p class="text-gray-600 text-sm mb-4">We Accept Digital Wallet &amp; Credit/Debit Card Payments.</p>
      <div class="flex flex-wrap items-center justify-center gap-4">
        @foreach (['🍎 Apple Pay', 'G Pay', 'VISA', '●● MC'] as $payment)
        <span class="px-4 py-2 rounded-lg text-gray-400 text-xs font-medium card-dark">{{ $payment }}</span>
        @endforeach
      </div>
    </div>
  </div>
</section>
@endif
