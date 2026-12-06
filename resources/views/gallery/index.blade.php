@extends('layouts.app')

@section('title', 'Gallery')

@section('content')
    <x-page-hero
        title="Gallery"
        subtitle="A glimpse into our projects, events and the moments that define Trust Asset."
        crumb="Gallery" />

    <section class="bg-white py-14 sm:py-16 lg:py-20">
        <div class="container-page">
            <div class="flex flex-wrap items-center justify-center gap-2" data-reveal="up">
                <a href="{{ route('gallery.index') }}"
                    class="badge {{ ! request('category') ? 'bg-brand-800 text-white' : 'bg-brand-50 text-brand-800 ring-1 ring-brand-200 hover:bg-brand-100' }}">All Photos</a>
                @foreach ($categories as $category)
                    <a href="{{ route('gallery.index', ['category' => $category]) }}"
                        class="badge {{ request('category') === $category ? 'bg-brand-800 text-white' : 'bg-brand-50 text-brand-800 ring-1 ring-brand-200 hover:bg-brand-100' }}">{{ $category }}</a>
                @endforeach
            </div>

            <div class="mt-10 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @forelse ($galleries as $index => $item)
                    <button type="button"
                        data-lightbox="{{ media_url($item->image) }}"
                        data-caption="{{ $item->title }}"
                        class="group relative block aspect-[4/3] overflow-hidden rounded-xl bg-brand-100 shadow-soft ring-1 ring-gray-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-500 {{ $index === 0 ? 'sm:col-span-2 lg:col-span-2' : '' }} {{ $index === 1 ? 'lg:aspect-auto lg:h-full' : '' }}"
                        data-reveal="zoom" style="--reveal-delay:{{ ($index % 3) * 80 }}ms">
                        <img src="{{ media_url($item->image) }}" alt="{{ $item->title ?? 'Gallery image' }}" class="h-full w-full object-cover transition duration-700 group-hover:scale-110" loading="lazy">
                        <span class="absolute inset-0 bg-gradient-to-t from-brand-950/75 via-brand-950/10 to-transparent opacity-80 transition group-hover:opacity-100"></span>
                        <span class="absolute bottom-4 left-4 right-4 flex items-end justify-between gap-3 text-left">
                            <span>
                                @if ($item->category)
                                    <span class="text-[0.65rem] font-semibold uppercase tracking-wider text-silver-400">{{ $item->category }}</span>
                                @endif
                                <span class="mt-0.5 block font-display text-lg font-semibold leading-tight text-white">{{ $item->title }}</span>
                            </span>
                            <span class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-white/15 text-white backdrop-blur transition group-hover:bg-white group-hover:text-brand-900">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607zM10.5 7.5v6m3-3h-6"/></svg>
                            </span>
                        </span>
                    </button>
                @empty
                    <div class="col-span-full rounded-xl border border-dashed border-gray-200 py-16 text-center">
                        <p class="font-display text-xl text-brand-950">No images yet</p>
                        <p class="mt-2 text-sm text-gray-500">Please check back soon.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
@endsection
