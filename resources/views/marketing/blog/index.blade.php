@extends('layouts.marketing')

@section('title', 'Blog — Mata3em')

@section('content')

<section class="bg-gray-50 pt-28 pb-12">
  <div class="max-w-7xl mx-auto px-6 lg:px-8 text-center section-reveal">
    <span class="inline-flex items-center px-4 py-1.5 rounded-full text-xs font-bold tracking-widest uppercase bg-orange-500/15 text-orange-400 border border-orange-500/25 mb-6">
      BLOG
    </span>
    <h1 class="text-4xl md:text-5xl lg:text-6xl font-black text-gray-900 mb-5">Restaurant Tips &amp; Insights</h1>
    <p class="text-gray-500 text-lg max-w-xl mx-auto leading-relaxed">
      Guides, tips, and news for restaurant owners in MENA
    </p>
  </div>
</section>

<section class="pb-28 bg-white">
  <div class="max-w-7xl mx-auto px-6 lg:px-8">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
      @forelse ($posts as $post)
      <article class="section-reveal group rounded-2xl overflow-hidden bg-white border border-gray-100 hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
        <a href="{{ route('blog.show', $post->slug) }}" class="block">
          @if ($post->cover_image)
          <img src="{{ asset('storage/'.$post->cover_image) }}"
               alt="{{ $post->title }}"
               class="aspect-video w-full object-cover group-hover:scale-[1.02] transition-transform duration-300">
          @else
          <div class="aspect-video flex items-center justify-center"
               style="background: linear-gradient(135deg, rgba(249,115,22,0.15), rgba(249,115,22,0.05))">
            <svg class="w-12 h-12 text-orange-400/60" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
            </svg>
          </div>
          @endif
        </a>
        <div class="p-6">
          <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-orange-500/15 text-orange-400 border border-orange-500/25">
            Guide
          </span>
          <h2 class="mt-4 text-lg font-bold text-gray-900 leading-snug group-hover:text-orange-500 transition-colors">
            <a href="{{ route('blog.show', $post->slug) }}">{{ $post->title }}</a>
          </h2>
          <p class="mt-2 line-clamp-3 text-sm text-gray-500 leading-relaxed">{{ $post->excerpt }}</p>
          <div class="mt-5 flex items-center justify-between text-sm border-t border-gray-100 pt-4">
            <time class="text-gray-400" datetime="{{ $post->published_at?->toDateString() }}">
              {{ $post->published_at?->format('M j, Y') }}
            </time>
            <a href="{{ route('blog.show', $post->slug) }}"
               class="font-semibold text-orange-500 hover:text-orange-600 transition-colors">
              Read more →
            </a>
          </div>
        </div>
      </article>
      @empty
      <div class="col-span-full section-reveal text-center py-16 rounded-2xl card-dark">
        <p class="text-gray-500">No posts yet. Check back soon.</p>
      </div>
      @endforelse
    </div>

    @if ($posts->hasPages())
    <div class="mt-14 flex justify-center section-reveal">
      {{ $posts->links() }}
    </div>
    @endif
  </div>
</section>

@endsection
