@extends('layouts.app')

@section('title', 'About Us')

@section('content')
    <x-page-hero
        title="About Trust Asset Limited"
        subtitle="A trusted name in construction and real estate, building quality homes and lasting relationships since 2009."
        crumb="About Us" />

    {{-- Introduction --}}
    <section class="bg-white py-16 sm:py-20 lg:py-24">
        <div class="container-page grid gap-12 lg:grid-cols-[1.15fr_0.85fr] lg:gap-16">
            <div data-reveal="left">
                <p class="section-eyebrow"><span class="h-px w-8 bg-accent-500"></span> Introduction</p>
                <h2 class="section-title mt-3">Introduction to Trust Asset Limited</h2>

                <div class="mt-6 space-y-4 leading-relaxed text-gray-600">
                    <p>{{ setting('about_intro') }}</p>
                    <p>We started our journey back in 2009 and so far, we have successfully completed a substantial number of projects. Since the very beginning, our aim was to build a relationship based on mutual trust and respect with our clients. Within this short period, the response that we have received from our well-wishers has motivated us to go an extra mile to attain perfection. Through ensuring unwavering quality, we always try our level best to repay the faith that our buyers have put on us.</p>
                    <p>All of our projects are a reflection of our hard work, dedication and total quality control in every phase of construction. Careful attention is paid to ensure the soundness of our structures as well as the comfort of our valued customers. Throughout all these years we have never compromised with the high standard that we have set for ourselves.</p>
                    <p>Trust Asset Ltd. started residential building construction in this heavily competitive market and with the goodwill of everyone related, we have been able to establish a good reputation in the industry. Now, we are eyeing to expand our horizons so that we can serve our clients in every possible way.</p>
                    <p>We want to establish ourselves not only as mere service providers, but also as total caregivers for our trusted stakeholders. With our heartiest endeavor, we want to march forward with a mission to become one of the leading construction companies in the World.</p>
                </div>
            </div>

            <div class="space-y-6" data-reveal="right">
                <div class="overflow-hidden rounded-xl shadow-card ring-1 ring-gray-100">
                    <img src="{{ asset('images/about.svg') }}" alt="Trust Asset construction" class="h-64 w-full object-cover">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div class="rounded-xl bg-brand-50 p-5 text-center ring-1 ring-brand-100">
                        <p class="font-display text-3xl font-bold text-brand-900"><span data-counter="15">0</span>+</p>
                        <p class="mt-1 text-xs font-medium uppercase tracking-wider text-brand-700">Years of Trust</p>
                    </div>
                    <div class="rounded-xl bg-brand-50 p-5 text-center ring-1 ring-brand-100">
                        <p class="font-display text-3xl font-bold text-brand-900"><span data-counter="40">0</span>+</p>
                        <p class="mt-1 text-xs font-medium uppercase tracking-wider text-brand-700">Projects</p>
                    </div>
                    <div class="rounded-xl bg-brand-50 p-5 text-center ring-1 ring-brand-100">
                        <p class="font-display text-3xl font-bold text-brand-900"><span data-counter="1200">0</span>+</p>
                        <p class="mt-1 text-xs font-medium uppercase tracking-wider text-brand-700">Happy Families</p>
                    </div>
                    <div class="rounded-xl bg-brand-50 p-5 text-center ring-1 ring-brand-100">
                        <p class="font-display text-3xl font-bold text-brand-900"><span data-counter="50">0</span>+</p>
                        <p class="mt-1 text-xs font-medium uppercase tracking-wider text-brand-700">Experts</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Who we are --}}
    <section class="bg-brand-50/70 py-16 sm:py-20 lg:py-24">
        <div class="container-page">
            <div class="mx-auto max-w-3xl text-center" data-reveal="up">
                <p class="section-eyebrow justify-center"><span class="h-px w-8 bg-accent-500"></span> Our Purpose <span class="h-px w-8 bg-accent-500"></span></p>
                <h2 class="section-title mt-3">Who We Are and What We Do</h2>
                <p class="mt-4 leading-relaxed text-gray-600">Trust Asset Ltd. is one of the fastest growing construction companies in the World. Our team of expert Engineers and Architects are committed to revolutionizing the modern construction concept that is ever developing.</p>
            </div>

            <div class="mt-12 grid gap-6 md:grid-cols-2">
                <div class="group relative overflow-hidden rounded-xl bg-white p-8 shadow-soft ring-1 ring-gray-100 card-hover" data-reveal="left">
                    <span class="grid h-14 w-14 place-items-center rounded-xl bg-brand-800 text-white shadow-soft">
                        <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </span>
                    <h3 class="mt-5 font-display text-2xl font-semibold text-brand-950">Our Vision</h3>
                    <p class="mt-3 leading-relaxed text-gray-600">{{ setting('vision') }}</p>
                </div>
                <div class="group relative overflow-hidden rounded-xl bg-white p-8 shadow-soft ring-1 ring-gray-100 card-hover" data-reveal="right">
                    <span class="grid h-14 w-14 place-items-center rounded-xl bg-accent-600 text-white shadow-soft">
                        <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.59 14.37a6 6 0 01-5.84 7.38v-4.8m5.84-2.58a14.98 14.98 0 006.16-12.12A14.98 14.98 0 009.631 8.41m5.96 5.96a14.926 14.926 0 01-5.841 2.58m-.119-8.54a6 6 0 00-7.381 5.84h4.8m2.581-5.84a14.927 14.927 0 00-2.58 5.84m2.699 2.7c-.103.021-.207.041-.311.06a15.09 15.09 0 01-2.448-2.448 14.9 14.9 0 01.06-.312m-2.24 2.39a4.493 4.493 0 00-1.757 4.306 4.493 4.493 0 004.306-1.758M16.5 9a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z"/></svg>
                    </span>
                    <h3 class="mt-5 font-display text-2xl font-semibold text-brand-950">Our Mission</h3>
                    <p class="mt-3 leading-relaxed text-gray-600">{{ setting('mission') }}</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Core values --}}
    <section class="bg-white py-16 sm:py-20 lg:py-24">
        <div class="container-page">
            <div class="mx-auto max-w-2xl text-center" data-reveal="up">
                <p class="section-eyebrow justify-center"><span class="h-px w-8 bg-accent-500"></span> What Drives Us <span class="h-px w-8 bg-accent-500"></span></p>
                <h2 class="section-title mt-3">Our Core Values</h2>
                <p class="mt-3 text-sm text-gray-500">The principles that guide every decision, every project and every relationship.</p>
            </div>

            @php
                $values = [
                    ['Honesty and Integrity', 'We always do what is right, fair and ethical.', 'shield'],
                    ['Quality', 'We strive for professional excellence to the highest standards possible consistent with the goals of the project.', 'badge'],
                    ['Customer Satisfaction', 'We strive to exceed the expectations of our customers by anticipating, understanding and responding appropriately to their needs.', 'heart'],
                    ['Innovation', 'We continuously strive to find innovative ways to address customer expectations. Innovation is the driver of our growth.', 'spark'],
                    ['Socially Responsible', 'We are committed to using processes that are environment friendly and resource efficient throughout our creation\'s life cycle.', 'leaf'],
                    ['Teamwork & Positive Attitude', 'We encourage and reward teamwork, we always believe in win-win situations. We are positive, enthusiastic and have a vibrant spirit.', 'users'],
                ];
            @endphp

            <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($values as $index => [$title, $text, $icon])
                    <div class="group relative overflow-hidden rounded-xl border border-gray-100 bg-white p-7 shadow-soft transition-all duration-500 hover:-translate-y-1.5 hover:border-brand-200 hover:shadow-card" data-reveal="up" style="--reveal-delay:{{ ($index % 3) * 90 }}ms">
                        <span class="absolute right-5 top-5 font-display text-5xl font-bold text-brand-50 transition group-hover:text-brand-100">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                        <span class="relative grid h-12 w-12 place-items-center rounded-lg bg-brand-50 text-brand-800 transition group-hover:bg-brand-800 group-hover:text-white">
                            @switch($icon)
                                @case('shield')
                                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"/></svg>
                                    @break
                                @case('badge')
                                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 01-1.043 3.296 3.745 3.745 0 01-3.296 1.043A3.745 3.745 0 0112 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 01-3.296-1.043 3.745 3.745 0 01-1.043-3.296A3.745 3.745 0 013 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 011.043-3.296 3.746 3.746 0 013.296-1.043A3.746 3.746 0 0112 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 013.296 1.043 3.746 3.746 0 011.043 3.296A3.745 3.745 0 0121 12z"/></svg>
                                    @break
                                @case('heart')
                                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z"/></svg>
                                    @break
                                @case('spark')
                                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09zM18.259 8.715L18 9.75l-.259-1.035a3.375 3.375 0 00-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 002.455-2.456L18 2.25l.259 1.035a3.375 3.375 0 002.456 2.456L21.75 6l-1.035.259a3.375 3.375 0 00-2.456 2.456z"/></svg>
                                    @break
                                @case('leaf')
                                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9 9 0 100-18 9 9 0 000 18z"/><path stroke-linecap="round" stroke-linejoin="round" d="M3.6 9h16.8M3.6 15h16.8"/></svg>
                                    @break
                                @default
                                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/></svg>
                            @endswitch
                        </span>
                        <h3 class="relative mt-5 font-display text-lg font-semibold text-brand-950">{{ $title }}</h3>
                        <p class="relative mt-2 text-sm leading-relaxed text-gray-600">{{ $text }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Business snapshot --}}
    <section class="bg-brand-950 py-16 text-white sm:py-20">
        <div class="container-page">
            <div class="flex flex-col items-center justify-between gap-8 text-center md:flex-row md:text-left" data-reveal="up">
                <div>
                    <p class="section-eyebrow text-silver-400"><span class="h-px w-8 bg-silver-400"></span> Company Snapshot</p>
                    <h2 class="mt-3 font-display text-3xl font-semibold">Incorporated in 2009 &mdash; Built on Trust</h2>
                    <p class="mt-2 max-w-2xl text-sm text-white/60">Registered under the Companies Act 1994 as a private company limited by shares under RJSC, with REHAB and RAJUK memberships.</p>
                </div>
                <a href="{{ route('management.index') }}" class="btn-accent shrink-0">View Business Activity</a>
            </div>
        </div>
    </section>
@endsection
