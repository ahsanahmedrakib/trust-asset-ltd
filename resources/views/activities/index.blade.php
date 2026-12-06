@extends('layouts.app')

@section('title', 'Activities')

@section('content')
    <x-page-hero
        title="Our Activities"
        subtitle="Corporate events, community initiatives and milestones that bring our team and residents together."
        crumb="Activities" />

    <section class="bg-white py-14 sm:py-16 lg:py-20">
        <div class="container-page">
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @forelse ($activities as $index => $activity)
                    <article class="group overflow-hidden rounded-xl bg-white shadow-soft ring-1 ring-gray-100 card-hover" data-reveal="up" style="--reveal-delay:{{ ($index % 3) * 90 }}ms">
                        <div class="relative aspect-[4/3] overflow-hidden">
                            <img src="{{ media_url($activity->image, 'images/gallery-1.svg') }}" alt="{{ $activity->title }}" class="h-full w-full object-cover transition duration-700 group-hover:scale-110" loading="lazy">
                            <span class="absolute inset-0 bg-gradient-to-t from-brand-950/60 to-transparent"></span>
                            @if ($activity->activity_date)
                                <span class="absolute left-4 top-4 rounded-md bg-white/95 px-3 py-1.5 text-xs font-semibold text-brand-900 shadow">
                                    {{ $activity->activity_date->format('M d, Y') }}
                                </span>
                            @endif
                        </div>
                        <div class="p-6">
                            <h2 class="font-display text-xl font-semibold text-brand-950">{{ $activity->title }}</h2>
                            <p class="mt-2 line-clamp-3 text-sm leading-relaxed text-gray-600">{{ $activity->description }}</p>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full rounded-xl border border-dashed border-gray-200 py-16 text-center">
                        <p class="font-display text-xl text-brand-950">No activities yet</p>
                        <p class="mt-2 text-sm text-gray-500">Please check back soon for updates.</p>
                    </div>
                @endforelse
            </div>

            @if ($activities->hasPages())
                <div class="mt-12">{{ $activities->links() }}</div>
            @endif
        </div>
    </section>
@endsection
