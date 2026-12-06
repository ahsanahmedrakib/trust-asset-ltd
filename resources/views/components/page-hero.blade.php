@props(['title', 'subtitle' => null, 'image' => 'images/real/dream-garden-night.jpg', 'crumb' => null])

<section class="relative isolate overflow-hidden bg-brand-50">
    <img src="{{ media_url($image) }}" alt="" class="absolute inset-0 h-full w-full object-cover opacity-20">
    <div class="absolute inset-0 bg-gradient-to-r from-brand-50 via-brand-50/90 to-brand-50/40"></div>
    <div class="absolute inset-0 hero-grid opacity-40"></div>

    <div class="container-page relative py-14 sm:py-16 lg:py-20">
        <nav class="flex items-center gap-2 text-xs font-medium uppercase tracking-[0.2em] text-slate-500" data-reveal="down">
            <a href="{{ route('home') }}" class="hover:text-brand-700">Home</a>
            <svg class="h-3 w-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
            <span class="text-brand-700">{{ $crumb ?? $title }}</span>
        </nav>

        <h1 class="mt-4 max-w-3xl font-display text-3xl font-semibold leading-tight text-brand-950 sm:text-4xl lg:text-5xl" data-reveal="up">
            {{ $title }}
        </h1>

        @if ($subtitle)
            <p class="mt-4 max-w-2xl text-sm leading-relaxed text-slate-600 sm:text-base" data-reveal="up" style="--reveal-delay:120ms">
                {{ $subtitle }}
            </p>
        @endif
    </div>
</section>
