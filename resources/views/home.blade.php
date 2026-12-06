@extends('layouts.app')

@section('title', 'Trust Asset Limited — Real Estate & Construction in Bangladesh')

@section('content')
    @php
        $heroProject = $featured->first();
    @endphp
    {{-- ===================== HERO ===================== --}}
    <section class="relative isolate overflow-hidden bg-brand-50">
        <div class="absolute inset-0 bg-gradient-to-br from-brand-50 via-brand-100 to-brand-200/70"></div>
        <div class="absolute inset-0 hero-grid opacity-40"></div>
        <div data-parallax="0.12" class="pointer-events-none absolute -left-20 top-24 h-64 w-64 rounded-full bg-brand-200/40 blur-3xl"></div>
        <div data-parallax="-0.08" class="pointer-events-none absolute -right-10 bottom-10 h-72 w-72 rounded-full bg-brand-300/30 blur-3xl"></div>

        <div class="container-page relative grid items-center gap-14 py-16 sm:py-20 lg:grid-cols-2 lg:gap-10 lg:py-24">
            <div>
                <p class="section-eyebrow" data-reveal="down">
                    <span class="h-px w-8 bg-brand-400"></span> Welcome to
                </p>
                <h1 class="mt-4 font-display text-4xl font-semibold leading-[1.08] text-brand-950 sm:text-5xl lg:text-6xl" data-reveal="up" style="--reveal-delay:80ms">
                    Trust Asset <span class="text-brand-600">Limited</span>
                </h1>
                <p class="mt-5 flex items-start gap-2 text-sm text-slate-600" data-reveal="up" style="--reveal-delay:160ms">
                    <svg class="mt-0.5 h-4 w-4 shrink-0 text-brand-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.14-7.5 11.25-7.5 11.25S4.5 17.64 4.5 10.5a7.5 7.5 0 1115 0z"/></svg>
                    {{ setting('address') }}
                </p>
                <p class="mt-6 max-w-xl text-base leading-relaxed text-slate-600" data-reveal="up" style="--reveal-delay:240ms">
                    {{ setting('about_intro') }}
                </p>

                <div class="mt-8 flex flex-wrap items-center gap-3" data-reveal="up" style="--reveal-delay:320ms">
                    <a href="{{ route('projects.index') }}" class="btn-primary">
                        Explore Our Projects
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 19.5l15-15m0 0H8.25m11.25 0v11.25"/></svg>
                    </a>
                    <a href="{{ route('about') }}" class="btn-outline">About Trust Asset</a>
                </div>

                <div class="mt-10 flex flex-wrap items-center gap-x-8 gap-y-4 border-t border-brand-100 pt-6" data-reveal="up" style="--reveal-delay:400ms">
                    <div>
                        <p class="font-display text-3xl font-semibold text-brand-950"><span data-counter="{{ (int) date('Y') - (int) setting('established', 2009) }}">0</span>+</p>
                        <p class="text-xs uppercase tracking-wider text-slate-500">Years of Trust</p>
                    </div>
                    <div>
                        <p class="font-display text-3xl font-semibold text-brand-950"><span data-counter="27">0</span>+</p>
                        <p class="text-xs uppercase tracking-wider text-slate-500">Projects Delivered</p>
                    </div>
                    <div>
                        <p class="font-display text-3xl font-semibold text-brand-950"><span data-counter="1200">0</span>+</p>
                        <p class="text-xs uppercase tracking-wider text-slate-500">Happy Families</p>
                    </div>
                </div>
            </div>

            <div class="relative hidden lg:block" data-reveal="right" style="--reveal-delay:200ms">
                <div class="relative mx-auto max-w-md">
                    <div class="absolute -inset-4 rounded-2xl border border-brand-200"></div>
                    <div class="overflow-hidden rounded-xl shadow-card ring-1 ring-brand-100">
                        <img src="{{ media_url($heroProject->image ?? null, 'images/real/dream-garden-day.jpg') }}" alt="{{ $heroProject->title ?? 'Trust Asset featured project' }}" class="h-[420px] w-full object-cover">
                    </div>
                    <div class="animate-float absolute -left-8 top-8 rounded-lg bg-white px-4 py-3 shadow-card">
                        <p class="text-[0.65rem] font-semibold uppercase tracking-wider text-slate-400">Since</p>
                        <p class="font-display text-2xl font-bold text-brand-950">{{ setting('established', '2009') }}</p>
                    </div>
                    <div class="animate-float-slow absolute -bottom-6 -right-4 rounded-lg bg-white px-5 py-4 shadow-card ring-1 ring-brand-100">
                        <div class="flex items-center gap-3">
                            <span class="grid h-10 w-10 place-items-center rounded-full bg-brand-50 text-brand-600">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 21h19.5m-18-18v18m10.5-18v18m6-13.5V21M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75M6.75 21v-3.375c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21"/></svg>
                            </span>
                            <div>
                                <p class="text-[0.65rem] uppercase tracking-wider text-slate-400">Featured Project</p>
                                <p class="text-sm font-semibold text-brand-950">{{ $heroProject->title ?? "Heaven's Dream Garden" }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="relative border-t border-brand-200 bg-brand-50/80">
            <div class="container-page flex items-center justify-between gap-4 py-4 text-slate-500">
                <p class="text-xs uppercase tracking-[0.3em]">{{ setting('tagline', 'Your Trusted Partner') }}</p>
                <a href="#welcome" class="flex items-center gap-2 text-xs font-medium text-brand-700 hover:text-brand-900">
                    Scroll to explore
                    <span class="grid h-8 w-8 place-items-center rounded-full border border-brand-200">
                        <svg class="h-4 w-4 animate-bounce" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/></svg>
                    </span>
                </a>
            </div>
        </div>
    </section>

    {{-- ===================== WELCOME / ABOUT ===================== --}}
    <section id="welcome" class="relative overflow-hidden bg-brand-50 py-16 sm:py-20 lg:py-24">
        <div class="container-page grid items-center gap-12 lg:grid-cols-2 lg:gap-16">
            <div class="relative" data-reveal="left">
                <div class="overflow-hidden rounded-xl shadow-card ring-1 ring-gray-100">
                    <img src="{{ asset('images/real/heaven-light-day.jpg') }}" alt="Trust Asset project" class="h-[380px] w-full object-cover sm:h-[460px]">
                </div>
                <div class="absolute -bottom-6 left-6 flex items-center gap-4 rounded-lg bg-white px-5 py-4 shadow-card ring-1 ring-gray-100">
                    <span class="grid h-12 w-12 place-items-center rounded-full bg-brand-50 text-brand-600">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </span>
                    <div>
                        <p class="font-display text-xl font-bold text-brand-950">100% Trusted</p>
                        <p class="text-xs text-slate-500">Quality you can rely on</p>
                    </div>
                </div>
                <div class="absolute -right-4 -top-4 -z-10 h-28 w-28 rounded-xl bg-brand-100"></div>
            </div>

            <div data-reveal="right">
                <p class="section-eyebrow"><span class="h-px w-8 bg-brand-400"></span> Who We Are</p>
                <h2 class="section-title mt-3">Welcome to Trust Asset Limited</h2>
                <p class="mt-3 flex items-start gap-2 text-sm font-medium text-slate-500">
                    <svg class="mt-0.5 h-4 w-4 shrink-0 text-brand-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.14-7.5 11.25-7.5 11.25S4.5 17.64 4.5 10.5a7.5 7.5 0 1115 0z"/></svg>
                    {{ setting('address') }}
                </p>
                <p class="mt-5 leading-relaxed text-slate-600">{{ setting('about_intro') }}</p>

                <div class="mt-6 space-y-3">
                    <div class="flex gap-3">
                        <span class="mt-1 grid h-6 w-6 shrink-0 place-items-center rounded-full bg-brand-50 text-brand-600">
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                        </span>
                        <p class="text-sm text-slate-600"><span class="font-semibold text-brand-900">Our vision:</span> {{ setting('vision') }}</p>
                    </div>
                    <div class="flex gap-3">
                        <span class="mt-1 grid h-6 w-6 shrink-0 place-items-center rounded-full bg-brand-50 text-brand-600">
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                        </span>
                        <p class="text-sm text-slate-600"><span class="font-semibold text-brand-900">Our mission:</span> {{ setting('mission') }}</p>
                    </div>
                </div>

                <a href="{{ route('about') }}" class="btn-primary mt-8">
                    View All Detail
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                </a>
            </div>
        </div>
    </section>

    {{-- ===================== CHAIRMAN MESSAGE ===================== --}}
    @if ($chairman)
        <section class="relative overflow-hidden bg-brand-100/60 py-16 sm:py-20 lg:py-24">
            <div class="pointer-events-none absolute right-0 top-0 h-64 w-64 rounded-full bg-brand-200/40 blur-3xl"></div>
            <div class="container-page relative grid items-center gap-12 lg:grid-cols-[0.85fr_1.15fr] lg:gap-16">
                <div class="relative mx-auto w-full max-w-sm" data-reveal="left">
                    <div class="absolute -left-4 -top-4 h-full w-full rounded-xl border-2 border-brand-300"></div>
                    <div class="relative overflow-hidden rounded-xl shadow-card">
                        <img src="{{ media_url($chairman->photo, 'images/team/abdul-faiz-chairman.jpeg') }}" alt="{{ $chairman->name }}" class="h-[420px] w-full object-cover object-top">
                    </div>
                    <div class="absolute -bottom-5 right-4 rounded-lg bg-brand-600 px-5 py-3 text-white shadow-card">
                        <p class="text-[0.65rem] uppercase tracking-wider text-white/70">Chairman</p>
                        <p class="font-display text-sm font-semibold">Trust Asset Ltd.</p>
                    </div>
                </div>

                <div data-reveal="right">
                    <p class="section-eyebrow"><span class="h-px w-8 bg-brand-400"></span> Chairman Message</p>
                    <svg class="mt-6 h-10 w-10 text-brand-300" fill="currentColor" viewBox="0 0 24 24"><path d="M9.6 5.4C6.3 6.9 4 10 4 13.5c0 3 1.8 5.1 4.3 5.1 2.2 0 3.8-1.6 3.8-3.7 0-2-1.4-3.5-3.3-3.5-.4 0-.9.1-1 .1.3-1.6 1.8-3.6 3.4-4.5l-1.6-1.6zm9.1 0C15.4 6.9 13.1 10 13.1 13.5c0 3 1.8 5.1 4.3 5.1 2.2 0 3.8-1.6 3.8-3.7 0-2-1.4-3.5-3.3-3.5-.4 0-.9.1-1 .1.3-1.6 1.8-3.6 3.4-4.5l-1.6-1.6z"/></svg>
                    <blockquote class="mt-4 font-display text-xl leading-relaxed text-brand-950 sm:text-2xl">
                        &ldquo;Our goal has always been to build more than buildings — we build lasting relationships founded on mutual trust, quality and care for the families who call our projects home.&rdquo;
                    </blockquote>
                    <div class="mt-7 border-l-4 border-brand-400 pl-5">
                        <p class="font-display text-lg font-semibold text-brand-700">{{ $chairman->name }}</p>
                        <p class="text-sm font-medium text-brand-600">{{ $chairman->designation }}</p>
                    </div>
                    <a href="{{ route('management.show', $chairman) }}" class="btn-outline mt-8">
                        Read Full Message
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                    </a>
                </div>
            </div>
        </section>
    @endif

    {{-- ===================== BEST DEAL PROJECTS ===================== --}}
    <section class="bg-brand-50 py-16 sm:py-20 lg:py-24">
        <div class="container-page">
            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end" data-reveal="up">
                <div>
                    <p class="section-eyebrow"><span class="h-px w-8 bg-brand-400"></span> Handpicked for you</p>
                    <h2 class="section-title mt-3">Best Deal Projects</h2>
                    <p class="mt-2 text-sm text-slate-500">We have projects in these areas — view a list of our featured projects.</p>
                </div>
                <a href="{{ route('projects.index') }}" class="btn-outline shrink-0">View All Projects</a>
            </div>

            <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @forelse ($featured as $index => $property)
                    <div data-reveal="up" style="--reveal-delay:{{ $index * 100 }}ms">
                        <x-property-card :property="$property" />
                    </div>
                @empty
                    <p class="col-span-full text-sm text-slate-500">No featured projects available yet.</p>
                @endforelse
            </div>
        </div>
    </section>

    {{-- ===================== LATEST PROJECTS ===================== --}}
    <section class="bg-brand-100/60 py-16 sm:py-20 lg:py-24">
        <div class="container-page">
            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end" data-reveal="up">
                <div>
                    <p class="section-eyebrow"><span class="h-px w-8 bg-brand-400"></span> New on the market</p>
                    <h2 class="section-title mt-3">Latest Projects</h2>
                    <p class="mt-2 text-sm text-slate-500">We are proud to present some of the best homes, apartments and offices across Bangladesh at affordable prices.</p>
                </div>
                <a href="{{ route('projects.index') }}" class="btn-outline shrink-0">Browse Listings</a>
            </div>

            <div class="mt-10 grid gap-6 md:grid-cols-2">
                @foreach ($latest as $index => $property)
                    <div data-reveal="{{ $index % 2 === 0 ? 'left' : 'right' }}" style="--reveal-delay:{{ $index * 100 }}ms">
                        <x-property-card :property="$property" />
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ===================== LEADERSHIP ===================== --}}
    <section class="bg-brand-50 py-16 sm:py-20 lg:py-24">
        <div class="container-page">
            <div class="mx-auto max-w-2xl text-center" data-reveal="up">
                <p class="section-eyebrow justify-center"><span class="h-px w-8 bg-brand-400"></span> Our People <span class="h-px w-8 bg-brand-400"></span></p>
                <h2 class="section-title mt-3">Guided by Experience</h2>
                <p class="mt-3 text-sm text-slate-500">A leadership team with decades of combined experience in construction, engineering and business.</p>
            </div>

            <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($leaders as $index => $member)
                    <article class="group overflow-hidden rounded-xl bg-white shadow-soft ring-1 ring-gray-100 card-hover" data-reveal="up" style="--reveal-delay:{{ $index * 100 }}ms">
                        <a href="{{ route('management.show', $member) }}" class="relative block aspect-[4/5] overflow-hidden bg-brand-100">
                            <img src="{{ media_url($member->photo, 'images/team/abdul-faiz-chairman.jpeg') }}" alt="{{ $member->name }}" class="h-full w-full object-cover object-top transition duration-700 group-hover:scale-105" loading="lazy">
                            <span class="absolute inset-0 bg-gradient-to-t from-brand-950/70 via-transparent to-transparent"></span>
                            <span class="absolute bottom-4 left-4 right-4">
                                <span class="text-xs font-medium uppercase tracking-wider text-brand-200">{{ $member->designation }}</span>
                                <span class="mt-1 block font-display text-lg font-semibold leading-tight text-white">{{ $member->name }}</span>
                            </span>
                        </a>
                    </article>
                @endforeach
            </div>

            <div class="mt-10 text-center" data-reveal="up">
                <a href="{{ route('management.index') }}" class="btn-primary">Meet Our Management</a>
            </div>
        </div>
    </section>

    {{-- ===================== TESTIMONIALS ===================== --}}
    <section class="relative isolate overflow-hidden bg-brand-100/60 py-16 sm:py-20 lg:py-24">
        <div class="pointer-events-none absolute -right-10 top-0 h-72 w-72 rounded-full bg-brand-200/40 blur-3xl"></div>
        <div class="container-page relative">
            <div class="mx-auto max-w-2xl text-center" data-reveal="up">
                <p class="section-eyebrow justify-center"><span class="h-px w-8 bg-brand-400"></span> Testimonials <span class="h-px w-8 bg-brand-400"></span></p>
                <h2 class="mt-3 font-display text-3xl font-semibold text-brand-950 sm:text-4xl">Happy Customers</h2>
                <p class="mt-3 text-sm text-slate-500">The trust of our clients is the foundation of everything we build.</p>
            </div>

            <div class="relative mx-auto mt-10 max-w-3xl" data-slider data-reveal="zoom">
                <div class="relative min-h-[260px] sm:min-h-[220px]">
                    @foreach ($testimonials as $index => $testimonial)
                        <div data-slide class="{{ $index === 0 ? '' : 'hidden' }} text-center">
                            <div class="mx-auto grid h-16 w-16 place-items-center rounded-full bg-brand-600 font-display text-xl font-semibold text-white ring-1 ring-brand-200">
                                {{ strtoupper(substr($testimonial->name, 0, 1)) }}
                            </div>
                            <x-stars :rating="$testimonial->rating" class="mt-4 justify-center" />
                            <blockquote class="mt-5 font-display text-lg italic leading-relaxed text-slate-700 sm:text-xl">
                                &ldquo;{{ $testimonial->quote }}&rdquo;
                            </blockquote>
                            <p class="mt-5 font-semibold text-brand-950">{{ $testimonial->name }}</p>
                            @if ($testimonial->company)
                                <p class="text-xs uppercase tracking-wider text-slate-500">{{ $testimonial->company }}</p>
                            @endif
                        </div>
                    @endforeach
                </div>

                <div class="mt-8 flex items-center justify-center gap-6">
                    <button type="button" data-slider-prev aria-label="Previous testimonial" class="grid h-10 w-10 place-items-center rounded-full border border-brand-200 bg-white text-brand-700 transition hover:border-brand-400 hover:text-brand-900">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/></svg>
                    </button>
                    <div data-slider-dots class="flex items-center gap-2"></div>
                    <button type="button" data-slider-next aria-label="Next testimonial" class="grid h-10 w-10 place-items-center rounded-full border border-brand-200 bg-white text-brand-700 transition hover:border-brand-400 hover:text-brand-900">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
                    </button>
                </div>

                <div class="mt-8 text-center">
                    <a href="{{ route('contact') }}" class="btn-outline">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        View All
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- ===================== CTA ===================== --}}
    <section class="bg-brand-50 py-14 sm:py-16">
        <div class="container-page">
            <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-brand-600 to-brand-500 px-6 py-10 shadow-card sm:px-12 sm:py-12" data-reveal="up">
                <div class="pointer-events-none absolute -right-10 -top-10 h-48 w-48 rounded-full border border-white/20"></div>
                <div class="pointer-events-none absolute -bottom-16 right-16 h-56 w-56 rounded-full border border-white/20"></div>
                <div class="relative flex flex-col items-start justify-between gap-6 sm:flex-row sm:items-center">
                    <div>
                        <h2 class="font-display text-2xl font-semibold text-white sm:text-3xl">Ready to find your dream home?</h2>
                        <p class="mt-2 max-w-xl text-sm text-white/85">Speak with our team today and discover a Trust Asset project that fits your life and your budget.</p>
                    </div>
                    <div class="flex flex-wrap gap-3">
                        <a href="{{ route('contact') }}" class="inline-flex items-center justify-center gap-2 rounded-md bg-white px-6 py-3 text-sm font-semibold tracking-wide text-brand-700 shadow-soft transition-all duration-300 hover:-translate-y-0.5 hover:bg-brand-50">Contact Us</a>
                        <a href="tel:{{ preg_replace('/\s+/', '', setting('phone')) }}" class="btn-ghost-light">{{ setting('phone') }}</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
