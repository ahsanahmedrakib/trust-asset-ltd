@extends('layouts.app')

@section('title', 'News & Updates')

@section('content')
    <x-page-hero
        title="News & Updates"
        subtitle="The latest from Trust Asset Limited — project milestones, events and industry insights."
        crumb="News" />

    <section class="bg-brand-50 py-14 sm:py-16 lg:py-20">
        <div class="container-page">
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @forelse ($newsItems as $index => $item)
                    <article class="group flex h-full flex-col overflow-hidden rounded-xl bg-white shadow-soft ring-1 ring-gray-100 card-hover" data-reveal="up" style="--reveal-delay:{{ ($index % 3) * 90 }}ms">
                        <a href="{{ route('news.show', $item) }}" class="relative block aspect-[16/10] overflow-hidden">
                            <img src="{{ media_url($item->image, 'images/real/handover-01.jpg') }}" alt="{{ $item->title }}" class="h-full w-full object-cover transition duration-700 group-hover:scale-110" loading="lazy">
                            <span class="absolute left-4 top-4 rounded-md bg-white/95 px-3 py-1.5 text-xs font-semibold text-brand-900 shadow">{{ optional($item->published_at)->format('M d, Y') }}</span>
                        </a>
                        <div class="flex flex-1 flex-col p-6">
                            <h2 class="font-display text-xl font-semibold leading-snug text-brand-950">
                                <a href="{{ route('news.show', $item) }}" class="transition hover:text-brand-600">{{ $item->title }}</a>
                            </h2>
                            <p class="mt-3 line-clamp-3 flex-1 text-sm leading-relaxed text-gray-600">{{ $item->excerpt }}</p>
                            <a href="{{ route('news.show', $item) }}" class="mt-5 inline-flex items-center gap-2 text-sm font-semibold text-brand-800 transition hover:text-brand-600">
                                Read More
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                            </a>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full rounded-xl border border-dashed border-gray-200 py-16 text-center">
                        <p class="font-display text-xl text-brand-950">No news yet</p>
                        <p class="mt-2 text-sm text-gray-500">Please check back soon.</p>
                    </div>
                @endforelse
            </div>

            @if ($newsItems->hasPages())
                <div class="mt-12">{{ $newsItems->links() }}</div>
            @endif
        </div>
    </section>
@endsection
