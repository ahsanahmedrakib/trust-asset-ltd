@extends('layouts.app')

@section('title', $news->title)

@section('content')
    <x-page-hero
        title="News & Updates"
        :subtitle="$news->title"
        crumb="News" />

    <section class="bg-brand-50 py-14 sm:py-16 lg:py-20">
        <div class="container-page grid gap-10 lg:grid-cols-[1.6fr_1fr] lg:gap-14">
            <article data-reveal="left">
                <div class="overflow-hidden rounded-xl shadow-card ring-1 ring-gray-100">
                    <img src="{{ media_url($news->image, 'images/real/handover-01.jpg') }}" alt="{{ $news->title }}" class="h-[300px] w-full object-cover sm:h-[420px]">
                </div>
                <p class="mt-6 flex items-center gap-2 text-xs font-semibold uppercase tracking-wider text-brand-600">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/></svg>
                    {{ optional($news->published_at)->format('F d, Y') }}
                </p>
                <h1 class="mt-3 font-display text-3xl font-semibold leading-tight text-brand-950 sm:text-4xl">{{ $news->title }}</h1>
                @if ($news->excerpt)
                    <p class="mt-4 text-lg leading-relaxed text-gray-600">{{ $news->excerpt }}</p>
                @endif
                <div class="mt-6 space-y-4 leading-relaxed text-gray-600">
                    @foreach (preg_split('/\R{2,}/', (string) $news->body) as $paragraph)
                        @if (trim($paragraph) !== '')
                            <p>{{ trim($paragraph) }}</p>
                        @endif
                    @endforeach
                </div>
                <a href="{{ route('news.index') }}" class="btn-outline mt-8">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
                    All News
                </a>
            </article>

            <aside class="space-y-6" data-reveal="right">
                <div class="rounded-xl bg-brand-600 p-7 text-white shadow-card">
                    <h2 class="font-display text-xl font-semibold">Looking for a new home?</h2>
                    <p class="mt-2 text-sm leading-relaxed text-white/85">Browse our latest projects or speak with our team to find the perfect fit for your family.</p>
                    <div class="mt-5 space-y-3">
                        <a href="{{ route('projects.index') }}" class="inline-flex w-full items-center justify-center gap-2 rounded-md bg-white px-6 py-3 text-sm font-semibold tracking-wide text-brand-700 shadow-soft transition-all duration-300 hover:-translate-y-0.5 hover:bg-brand-50">View Projects</a>
                        <a href="{{ route('contact') }}" class="flex w-full items-center justify-center gap-2 rounded-md border border-white/50 px-6 py-3 text-sm font-semibold tracking-wide text-white transition hover:bg-white/10">Contact Us</a>
                    </div>
                </div>

                @if ($related->count())
                    <div class="rounded-xl bg-white p-6 shadow-soft ring-1 ring-gray-100">
                        <h3 class="font-display text-lg font-semibold text-brand-950">Related News</h3>
                        <ul class="mt-4 space-y-4">
                            @foreach ($related as $item)
                                <li>
                                    <a href="{{ route('news.show', $item) }}" class="group flex gap-3">
                                        <img src="{{ media_url($item->image, 'images/real/handover-01.jpg') }}" alt="{{ $item->title }}" class="h-16 w-20 shrink-0 rounded-lg object-cover">
                                        <span>
                                            <span class="line-clamp-2 text-sm font-medium leading-snug text-brand-950 transition group-hover:text-brand-600">{{ $item->title }}</span>
                                            <span class="mt-1 block text-xs text-gray-400">{{ optional($item->published_at)->format('M d, Y') }}</span>
                                        </span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </aside>
        </div>
    </section>
@endsection
