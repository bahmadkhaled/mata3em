@extends('layouts.marketing')

@section('title', 'About — Mata3em')

@section('content')

{{-- Dark hero --}}
<section class="hero-gradient pt-28 pb-24">
  <div class="max-w-7xl mx-auto px-6 lg:px-8 text-center section-reveal">
    <span class="inline-flex items-center px-4 py-1.5 rounded-full text-xs font-bold tracking-widest uppercase bg-orange-500/15 text-orange-400 border border-orange-500/25 mb-6">
      ABOUT
    </span>
    <h1 class="text-4xl md:text-5xl lg:text-6xl font-black text-white mb-6">Built for MENA restaurants</h1>
    <p class="text-gray-400 text-lg max-w-2xl mx-auto leading-relaxed">
      Mata3em helps restaurants in Lebanon, Jordan, Egypt, and the UAE go digital without the complexity.
      QR menus that work, ordering that's simple, analytics that matter.
    </p>
  </div>
</section>

{{-- Mission 2-col --}}
<section class="py-20 md:py-28 bg-white">
  <div class="max-w-7xl mx-auto px-6 lg:px-8">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-12 md:gap-16 items-center section-reveal">
      <div>
        <span class="inline-flex items-center px-4 py-1.5 rounded-full text-xs font-bold tracking-widest uppercase bg-orange-500/15 text-orange-400 border border-orange-500/25 mb-6">
          OUR MISSION
        </span>
        <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-5">Empowering every restaurant to compete digitally</h2>
        <p class="text-gray-500 leading-relaxed mb-4">
          Small team, big mission — we believe great food deserves a great digital experience, not a PDF menu from 2019.
        </p>
        <p class="text-gray-500 leading-relaxed">
          From a single café in Beirut to multi-branch chains in Dubai, Mata3em gives restaurant owners the tools to launch,
          manage, and grow their digital presence without hiring an agency.
        </p>
      </div>
      <div class="grid grid-cols-2 gap-4">
        @foreach ([
          ['500+', 'Menus created'],
          ['3', 'Languages'],
          ['38%', 'Avg. sales lift'],
          ['24/7', 'Menu updates'],
        ] as [$stat, $label])
        <div class="rounded-2xl p-6 text-center card-dark">
          <p class="text-3xl md:text-4xl font-black text-orange-500 mb-1">{{ $stat }}</p>
          <p class="text-sm text-gray-500">{{ $label }}</p>
        </div>
        @endforeach
      </div>
    </div>
  </div>
</section>

{{-- Values 3-col --}}
<section class="py-20 md:py-28" style="background: #0a0a0a">
  <div class="max-w-7xl mx-auto px-6 lg:px-8">
    <div class="text-center mb-16 section-reveal">
      <span class="inline-flex items-center px-4 py-1.5 rounded-full text-xs font-bold tracking-widest uppercase bg-orange-500/15 text-orange-400 border border-orange-500/25 mb-6">
        OUR VALUES
      </span>
      <h2 class="text-3xl md:text-4xl font-bold text-white">What drives us</h2>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
      @foreach ([
        ['Speed', 'Launch your digital menu in minutes, not weeks. No developers, no agencies — just you and your menu.', 'M13 10V3L4 14h7v7l9-11h-7z'],
        ['Simplicity', 'If your staff can use WhatsApp, they can use Mata3em. We obsess over making every screen intuitive.', 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
        ['Local-first', 'Built for MENA — Arabic RTL, regional payment methods, and support that understands your market.', 'M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064'],
      ] as [$title, $desc, $path])
      <div class="section-reveal rounded-2xl p-8 card-dark">
        <div class="w-12 h-12 rounded-xl flex items-center justify-center mb-6 bg-orange-500/15 border border-orange-500/25">
          <svg class="w-6 h-6 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $path }}"/>
          </svg>
        </div>
        <h3 class="text-xl font-bold text-white mb-3">{{ $title }}</h3>
        <p class="text-gray-500 text-sm leading-relaxed">{{ $desc }}</p>
      </div>
      @endforeach
    </div>
  </div>
</section>

{{-- Orange CTA --}}
<section class="py-20 md:py-24 bg-orange-500">
  <div class="max-w-7xl mx-auto px-6 lg:px-8 text-center section-reveal">
    <h2 class="text-3xl md:text-4xl font-black text-white mb-4">Ready to try it?</h2>
    <p class="text-orange-100 text-lg mb-8 max-w-xl mx-auto">
      Join restaurants across MENA already using Mata3em. Start your {{ config('Mata3em.trial_days', 14) }}-day free trial today.
    </p>
    <a href="{{ route('register') }}"
       class="inline-flex items-center justify-center px-8 py-4 bg-white text-orange-600 font-bold rounded-xl hover:bg-orange-50 transition-all shadow-xl hover:scale-[1.02]">
      Start your free trial
    </a>
  </div>
</section>

@endsection
