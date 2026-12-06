@php
    $footerNews = \App\Models\News::published()->latest('published_at')->take(3)->get();
    $areas = [
        'Basundhara R/A, Dhaka',
        'DOHS, Mirpur, Dhaka-1216',
        'Uttara, Dhaka',
        'Lalmatia, Dhaka',
    ];
@endphp

<footer class="relative overflow-hidden bg-brand-800 text-silver-300">
    <div class="h-1 w-full bg-gradient-to-r from-accent-600 via-brand-500 to-leaf-600"></div>
    <div class="pointer-events-none absolute -right-24 -top-24 h-72 w-72 rounded-full bg-accent-600/10 blur-3xl"></div>
    <div class="pointer-events-none absolute -bottom-24 left-0 h-72 w-72 rounded-full bg-leaf-600/10 blur-3xl"></div>

    <div class="container-page relative grid gap-10 py-14 sm:grid-cols-2 lg:grid-cols-4 lg:gap-8 lg:py-16">
        <div data-reveal="up">
            <div class="inline-block rounded-xl bg-white p-2 shadow-soft">
                <x-logo />
            </div>
            <p class="mt-5 text-sm leading-relaxed text-silver-300/80">
                {{ setting('about_intro') }}
            </p>
            <x-socials variant="light" class="mt-6" />
        </div>

        <div data-reveal="up" style="--reveal-delay:100ms">
            <h3 class="font-display text-lg font-semibold text-white">Search by Area</h3>
            <span class="mt-2 block h-0.5 w-12 rounded bg-accent-500"></span>
            <ul class="mt-5 space-y-3">
                @foreach ($areas as $area)
                    <li>
                        <a href="{{ route('projects.index', ['q' => $area]) }}"
                            class="group flex items-center gap-3 text-sm text-silver-300 transition hover:text-white">
                            <span
                                class="grid h-6 w-6 place-items-center rounded-full border border-white/15 text-accent-300 transition group-hover:border-accent-400 group-hover:text-accent-200">
                                <svg class="h-3 w-3" fill="none" stroke="currentColor" stroke-width="2"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M19.5 10.5c0 7.14-7.5 11.25-7.5 11.25S4.5 17.64 4.5 10.5a7.5 7.5 0 1115 0z" />
                                </svg>
                            </span>
                            {{ $area }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>

        <div data-reveal="up" style="--reveal-delay:200ms">
            <h3 class="font-display text-lg font-semibold text-white">Latest News</h3>
            <span class="mt-2 block h-0.5 w-12 rounded bg-accent-500"></span>
            <ul class="mt-5 space-y-4">
                @foreach ($footerNews as $item)
                    <li>
                        <a href="{{ route('news.show', $item) }}" class="group flex gap-3">
                            <span class="h-14 w-16 shrink-0 overflow-hidden rounded bg-white/5">
                                @if ($item->image)
                                    <img src="{{ media_url($item->image) }}" alt="{{ $item->title }}"
                                        class="h-full w-full object-cover transition duration-500 group-hover:scale-110"
                                        loading="lazy">
                                @endif
                            </span>
                            <span>
                                <span
                                    class="line-clamp-2 text-sm font-medium leading-snug text-silver-200 transition group-hover:text-white">{{ $item->title }}</span>
                                <span class="mt-1 flex items-center gap-1 text-[0.7rem] text-silver-400">
                                    <svg class="h-3 w-3" fill="none" stroke="currentColor" stroke-width="2"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
                                    </svg>
                                    {{ optional($item->published_at)->format('M d, Y') }}
                                </span>
                            </span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>

        <div data-reveal="up" style="--reveal-delay:300ms">
            <h3 class="font-display text-lg font-semibold text-white">Get in Touch</h3>
            <span class="mt-2 block h-0.5 w-12 rounded bg-accent-500"></span>
            <ul class="mt-5 space-y-4 text-sm text-silver-300">
                <li class="flex gap-3">
                    <svg class="mt-0.5 h-4 w-4 shrink-0 text-accent-300" fill="none" stroke="currentColor"
                        stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M2.25 6.75c0 8.28 6.72 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.37c0-.98-.63-1.85-1.56-2.15l-3.06-1.02a2.25 2.25 0 00-2.6.94l-.55.82a12.04 12.04 0 01-6.7-6.7l.82-.55a2.25 2.25 0 00.94-2.6L8.02 3.81A2.25 2.25 0 005.87 2.25H4.5A2.25 2.25 0 002.25 4.5v2.25z" />
                    </svg>
                    <span>{{ setting('phone') }}<br>{{ setting('phone_alt') }}</span>
                </li>
                <li class="flex gap-3">
                    <svg class="mt-0.5 h-4 w-4 shrink-0 text-accent-300" fill="none" stroke="currentColor"
                        stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" />
                    </svg>
                    <a href="mailto:{{ setting('email') }}" class="hover:text-white">{{ setting('email') }}</a>
                </li>
                <li class="flex gap-3">
                    <svg class="mt-0.5 h-4 w-4 shrink-0 text-accent-300" fill="none" stroke="currentColor"
                        stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9 9 0 100-18 9 9 0 000 18z" />
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M3.6 9h16.8M3.6 15h16.8M12 3a15 15 0 010 18 15 15 0 010-18z" />
                    </svg>
                    <a href="https://{{ setting('website') }}" target="_blank" rel="noopener"
                        class="hover:text-white">{{ setting('website') }}</a>
                </li>
                <li class="flex gap-3">
                    <svg class="mt-0.5 h-4 w-4 shrink-0 text-accent-300" fill="none" stroke="currentColor"
                        stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M19.5 10.5c0 7.14-7.5 11.25-7.5 11.25S4.5 17.64 4.5 10.5a7.5 7.5 0 1115 0z" />
                    </svg>
                    <span>{{ setting('address') }}</span>
                </li>
            </ul>
        </div>
    </div>

    <div class="border-t border-white/10">
        <div
            class="container-page flex flex-col items-center justify-between gap-2 py-5 text-center text-sm text-silver-400 sm:flex-row sm:text-left">
            <p>&copy; <span data-year>{{ date('Y') }}</span> {{ setting('site_name', 'Trust Asset Limited') }}.
                All Rights Reserved.</p>
            <p>Design &amp; Developed by <span class="text-silver-200"><a href="https://bct.com.bd"
                        target="_blank" rel="noopener" class="hover:text-white">Bismillah Computer & Technology</a></span></p>
        </div>
    </div>
</footer>
