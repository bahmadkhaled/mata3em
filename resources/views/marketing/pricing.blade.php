@extends('layouts.marketing')

@section('title', 'Pricing — Mata3em')

@section('content')

@php
  $plans = isset($plans) ? $plans : collect();
@endphp

<div x-data="{ yearly: false, open: null }">

  {{-- Light gray hero --}}
  <section class="bg-gray-50 pt-28 pb-12">
    <div class="max-w-7xl mx-auto px-6 lg:px-8 text-center section-reveal">
      <span class="inline-flex items-center px-4 py-1.5 rounded-full text-xs font-bold tracking-widest uppercase bg-orange-500/15 text-orange-400 border border-orange-500/25 mb-6">
        PRICING
      </span>
      <h1 class="text-4xl md:text-5xl lg:text-6xl font-black text-gray-900 mb-5">Simple, transparent pricing</h1>
      <p class="text-gray-500 text-lg max-w-xl mx-auto leading-relaxed mb-10">
        Choose the plan that fits your restaurant. Upgrade anytime.
      </p>

      <div class="inline-flex items-center gap-1 p-1 rounded-full card-dark">
        <button type="button" @click="yearly = false"
                :class="!yearly ? 'bg-orange-500 text-white' : 'text-gray-400 hover:text-white'"
                class="px-5 py-2 rounded-full text-sm font-semibold transition-all">
          Monthly
        </button>
        <button type="button" @click="yearly = true"
                :class="yearly ? 'bg-orange-500 text-white' : 'text-gray-400 hover:text-white'"
                class="px-5 py-2 rounded-full text-sm font-semibold transition-all">
          Yearly <span class="text-xs opacity-70 ml-1">-20%</span>
        </button>
      </div>
    </div>
  </section>

  @include('marketing.partials.pricing-cards', ['plans' => $plans])

  {{-- FAQ --}}
  <section class="bg-white py-20 md:py-28">
    <div class="max-w-3xl mx-auto px-6 lg:px-8 section-reveal">
      <div class="text-center mb-12">
        <span class="inline-flex items-center px-4 py-1.5 rounded-full text-xs font-bold tracking-widest uppercase bg-orange-500/15 text-orange-400 border border-orange-500/25 mb-4">
          FAQ
        </span>
        <h2 class="text-3xl md:text-4xl font-bold text-gray-900">Frequently asked questions</h2>
      </div>

      <div class="divide-y divide-gray-100 border-y border-gray-100">
        @foreach ([
          ['Can I switch plans later?', 'Yes. Upgrade or downgrade anytime from your billing settings. Changes apply on your next billing cycle.'],
          ['Is there a free trial?', 'Every plan includes a '.config('Mata3em.trial_days', 14).'-day free trial. No credit card required to start.'],
          ['Do you support Arabic menus?', 'Yes. Pro and Enterprise plans support Arabic, English, and French on the same menu.'],
          ['What payment methods do you accept?', 'We accept major credit cards and digital wallets via Stripe, including Apple Pay and Google Pay.'],
          ['Can I cancel anytime?', 'Yes. Cancel from your dashboard at any time. Your menu stays active until the end of your billing period.'],
          ['Do you offer refunds?', 'We offer a full refund within the first 7 days if Mata3em is not the right fit for your restaurant.'],
          ['Is my data secure?', 'All data is encrypted in transit and at rest. We host on secure infrastructure with daily backups.'],
          ['Do you offer onboarding help?', 'Yes. Pro and Enterprise customers get priority onboarding support to get your menu live quickly.'],
        ] as $i => [$question, $answer])
        <div class="py-5">
          <button type="button"
                  @click="open = open === {{ $i }} ? null : {{ $i }}"
                  class="flex w-full items-center justify-between gap-4 text-left font-semibold text-gray-900 hover:text-orange-500 transition-colors">
            <span>{{ $question }}</span>
            <svg class="w-5 h-5 flex-shrink-0 text-gray-400 transition-transform duration-200"
                 :class="open === {{ $i }} ? 'rotate-180' : ''"
                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
            </svg>
          </button>
          <div x-show="open === {{ $i }}" x-transition x-cloak class="overflow-hidden">
            <p class="mt-3 text-sm leading-relaxed text-gray-500 pr-8">{{ $answer }}</p>
          </div>
        </div>
        @endforeach
      </div>
    </div>
  </section>

</div>

@endsection
