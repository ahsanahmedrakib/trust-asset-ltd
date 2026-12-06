@extends('layouts.app')

@section('title', $member->name)

@section('content')
    <x-page-hero
        :title="$member->designation"
        :subtitle="$member->name"
        crumb="Management" />

    <section class="bg-white py-16 sm:py-20 lg:py-24">
        <div class="container-page grid gap-12 lg:grid-cols-[0.8fr_1.2fr] lg:gap-16">
            <div data-reveal="left">
                <div class="sticky top-32">
                    <div class="overflow-hidden rounded-xl shadow-card ring-1 ring-gray-100">
                        <img src="{{ media_url($member->photo, 'images/team/abdul-faiz-chairman.jpeg') }}" alt="{{ $member->name }}" class="h-[440px] w-full object-cover object-top">
                    </div>
                    <div class="mt-6 rounded-xl bg-brand-50 p-6 ring-1 ring-brand-100">
                        <p class="text-xs font-semibold uppercase tracking-wider text-brand-700">Designation</p>
                        <p class="mt-1 font-display text-xl font-semibold text-brand-950">{{ $member->designation }}</p>
                        @if ($member->email)
                            <p class="mt-4 text-xs font-semibold uppercase tracking-wider text-brand-700">Email</p>
                            <a href="mailto:{{ $member->email }}" class="mt-1 block text-sm text-brand-800 hover:text-accent-600">{{ $member->email }}</a>
                        @endif
                        @if ($member->phone)
                            <p class="mt-4 text-xs font-semibold uppercase tracking-wider text-brand-700">Phone</p>
                            <a href="tel:{{ preg_replace('/\s+/', '', $member->phone) }}" class="mt-1 block text-sm text-brand-800 hover:text-accent-600">{{ $member->phone }}</a>
                        @endif
                    </div>
                </div>
            </div>

            <div data-reveal="right">
                <p class="section-eyebrow"><span class="h-px w-8 bg-accent-500"></span> {{ $member->designation }}</p>
                <h1 class="mt-3 font-display text-3xl font-semibold leading-tight text-brand-950 sm:text-4xl">{{ $member->name }}</h1>
                <div class="mt-6 space-y-5 leading-relaxed text-gray-600">
                    @foreach (preg_split('/\R{2,}/', (string) $member->bio) as $paragraph)
                        @if (trim($paragraph) !== '')
                            <p>{{ trim($paragraph) }}</p>
                        @endif
                    @endforeach
                </div>

                <div class="mt-10 flex flex-wrap gap-3">
                    <a href="{{ route('management.index') }}" class="btn-outline">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
                        Back to Management
                    </a>
                    <a href="{{ route('contact') }}" class="btn-primary">Contact Us</a>
                </div>

                @if ($others->count())
                    <div class="mt-14 border-t border-gray-100 pt-10">
                        <h2 class="font-display text-xl font-semibold text-brand-950">Other Members</h2>
                        <div class="mt-6 grid gap-4 sm:grid-cols-2">
                            @foreach ($others as $other)
                                <a href="{{ route('management.show', $other) }}" class="group flex items-center gap-4 rounded-lg bg-white p-3 ring-1 ring-gray-100 transition hover:ring-brand-200">
                                    <img src="{{ media_url($other->photo, 'images/team/abdul-faiz-chairman.jpeg') }}" alt="{{ $other->name }}" class="h-16 w-16 rounded-lg object-cover object-top">
                                    <span>
                                        <span class="block text-xs uppercase tracking-wider text-accent-600">{{ $other->designation }}</span>
                                        <span class="mt-0.5 block text-sm font-semibold leading-snug text-brand-950 transition group-hover:text-accent-600">{{ $other->name }}</span>
                                    </span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </section>
@endsection
