@extends('layouts.marketing')

@section('title', $post->title.' — Mata3em Blog')

@section('head')
<style>
  .marketing-prose p { margin-bottom: 1.5rem; line-height: 1.8; color: #4b5563; }
  .marketing-prose h2 { margin-top: 2.5rem; margin-bottom: 1rem; font-size: 1.75rem; font-weight: 700; color: #111827; }
  .marketing-prose h3 { margin-top: 2rem; margin-bottom: 0.75rem; font-size: 1.375rem; font-weight: 600; color: #111827; }
  .marketing-prose ul, .marketing-prose ol { margin-bottom: 1.5rem; padding-left: 1.5rem; color: #4b5563; }
  .marketing-prose li { margin-bottom: 0.5rem; line-height: 1.7; }
  .marketing-prose a { color: #f97316; text-decoration: underline; text-underline-offset: 2px; }
  .marketing-prose a:hover { color: #ea580c; }
  .marketing-prose blockquote { border-left: 4px solid #f97316; padding-left: 1.5rem; font-style: italic; color: #6b7280; margin: 2rem 0; }
  .marketing-prose code { background: #f3f4f6; border-radius: 0.25rem; padding: 0.125rem 0.5rem; font-size: 0.875rem; }
  .marketing-prose img { border-radius: 1rem; margin: 2rem 0; }
</style>
@endsection

@section('content')

@php
  $shareUrl = urlencode(url()->current());
  $shareTitle = urlencode($post->title);
@endphp

{{-- Cover --}}
@if ($post->cover_image)
<div class="pt-[72px]">
  <img src="{{ asset('storage/'.$post->cover_image) }}"
       alt="{{ $post->title }}"
       class="w-full max-h-[28rem] object-cover">
</div>
@else
<div class="pt-[72px] flex h-64 md:h-80 w-full items-center justify-center"
     style="background: linear-gradient(135deg, rgba(249,115,22,0.2), #0a0a0a)">
  <svg class="w-16 h-16 text-orange-400/40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
  </svg>
</div>
@endif

<article class="bg-white py-12 md:py-16">
  <div class="max-w-3xl mx-auto px-6 lg:px-8">
    <a href="{{ route('blog.index') }}" class="inline-flex items-center gap-1 text-sm text-gray-500 hover:text-orange-500 transition-colors mb-8">
      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
      Back to Blog
    </a>

    <div class="flex flex-wrap items-center gap-3 mb-6">
      <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-orange-500/15 text-orange-400 border border-orange-500/25">
        Guide
      </span>
      <time class="text-sm text-gray-400" datetime="{{ $post->published_at?->toDateString() }}">
        {{ $post->published_at?->format('F j, Y') }}
      </time>
      @if ($post->author_name)
      <span class="text-sm text-gray-400">· {{ $post->author_name }}</span>
      @endif
    </div>

    <h1 class="text-3xl md:text-4xl lg:text-5xl font-black text-gray-900 leading-tight mb-8">{{ $post->title }}</h1>

    {{-- Share buttons --}}
    <div class="flex flex-wrap items-center gap-3 pb-8 mb-8 border-b border-gray-100">
      <span class="text-sm font-semibold text-gray-500 mr-1">Share</span>
      <a href="https://twitter.com/intent/tweet?url={{ $shareUrl }}&text={{ $shareTitle }}"
         target="_blank" rel="noopener noreferrer"
         class="inline-flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-medium text-gray-600 border border-gray-200 hover:border-orange-300 hover:text-orange-500 transition-colors">
        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
        X
      </a>
      <a href="https://www.facebook.com/sharer/sharer.php?u={{ $shareUrl }}"
         target="_blank" rel="noopener noreferrer"
         class="inline-flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-medium text-gray-600 border border-gray-200 hover:border-orange-300 hover:text-orange-500 transition-colors">
        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
        Facebook
      </a>
      <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ $shareUrl }}"
         target="_blank" rel="noopener noreferrer"
         class="inline-flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-medium text-gray-600 border border-gray-200 hover:border-orange-300 hover:text-orange-500 transition-colors">
        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
        LinkedIn
      </a>
      <button type="button"
              onclick="navigator.clipboard.writeText(window.location.href)"
              class="inline-flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-medium text-gray-600 border border-gray-200 hover:border-orange-300 hover:text-orange-500 transition-colors">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
        Copy link
      </button>
    </div>

    <div class="marketing-prose">
      {!! $post->content !!}
    </div>
  </div>
</article>

@if ($related->isNotEmpty())
<section class="py-20 md:py-24" style="background: #0a0a0a">
  <div class="max-w-7xl mx-auto px-6 lg:px-8">
    <div class="text-center mb-12 section-reveal">
      <span class="inline-flex items-center px-4 py-1.5 rounded-full text-xs font-bold tracking-widest uppercase bg-orange-500/15 text-orange-400 border border-orange-500/25 mb-4">
        RELATED
      </span>
      <h2 class="text-2xl md:text-3xl font-bold text-white">More from the blog</h2>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
      @foreach ($related as $r)
      <a href="{{ route('blog.show', $r->slug) }}"
         class="section-reveal group rounded-2xl overflow-hidden card-dark hover:border-orange-500/40 transition-all duration-300">
        @if ($r->cover_image)
        <img src="{{ asset('storage/'.$r->cover_image) }}" alt="{{ $r->title }}" class="aspect-video w-full object-cover">
        @else
        <div class="aspect-video flex items-center justify-center" style="background: rgba(249,115,22,0.08)">
          <svg class="w-8 h-8 text-orange-500/50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
          </svg>
        </div>
        @endif
        <div class="p-5">
          <time class="text-xs text-gray-500">{{ $r->published_at?->format('M j, Y') }}</time>
          <h3 class="mt-2 text-sm font-bold text-white leading-snug group-hover:text-orange-400 transition-colors line-clamp-2">{{ $r->title }}</h3>
        </div>
      </a>
      @endforeach
    </div>
  </div>
</section>
@endif

@endsection
