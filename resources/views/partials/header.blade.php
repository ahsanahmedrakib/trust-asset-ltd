@php
    $nav = [
        ['label' => 'Home', 'route' => 'home', 'active' => request()->routeIs('home')],
        ['label' => 'About Us', 'route' => 'about', 'active' => request()->routeIs('about')],
    ];
    $managementActive = request()->routeIs('management.*');
@endphp

<header class="site-header sticky top-0 z-50">
    {{-- Top contact bar --}}
    <div class="hidden border-b border-brand-100 bg-white lg:block">
        <div class="container-page flex items-center justify-between gap-6 py-3">
            <x-logo />

            <div class="flex items-center gap-8 xl:gap-10">
                <div class="flex items-center gap-3">
                    <span class="grid h-10 w-10 place-items-center rounded-full bg-brand-50 text-brand-800">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.28 6.72 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.37c0-.98-.63-1.85-1.56-2.15l-3.06-1.02a2.25 2.25 0 00-2.6.94l-.55.82a12.04 12.04 0 01-6.7-6.7l.82-.55a2.25 2.25 0 00.94-2.6L8.02 3.81A2.25 2.25 0 005.87 2.25H4.5A2.25 2.25 0 002.25 4.5v2.25z"/></svg>
                    </span>
                    <div>
                        <p class="text-[0.68rem] font-semibold uppercase tracking-wider text-gray-400">Phone Number</p>
                        <a href="tel:{{ preg_replace('/\s+/', '', setting('phone')) }}" class="text-sm font-semibold text-brand-900 hover:text-brand-700">{{ setting('phone', '+88 01924588707') }}</a>
                    </div>
                </div>

                <div class="hidden items-center gap-3 xl:flex">
                    <span class="grid h-10 w-10 place-items-center rounded-full bg-brand-50 text-brand-800">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.14-7.5 11.25-7.5 11.25S4.5 17.64 4.5 10.5a7.5 7.5 0 1115 0z"/></svg>
                    </span>
                    <div>
                        <p class="text-[0.68rem] font-semibold uppercase tracking-wider text-gray-400">Address</p>
                        <p class="max-w-[230px] text-sm font-semibold leading-snug text-brand-900">{{ setting('address_short') }}</p>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <span class="grid h-10 w-10 place-items-center rounded-full bg-brand-50 text-brand-800">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/></svg>
                    </span>
                    <div>
                        <p class="text-[0.68rem] font-semibold uppercase tracking-wider text-gray-400">Email Address</p>
                        <a href="mailto:{{ setting('email') }}" class="text-sm font-semibold text-brand-900 hover:text-brand-700">{{ setting('email', 'info@trustassetbd.com') }}</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Navigation bar --}}
    <div class="border-b-2 border-accent-600 bg-gradient-to-r from-brand-800 via-brand-700 to-brand-600">
        <div class="container-page flex items-center justify-between gap-4">
            <div class="py-2 lg:hidden">
                <x-logo class="rounded-lg bg-white px-2 py-1 shadow-soft" />
            </div>

            <nav class="hidden items-center gap-7 lg:flex">
                <a href="{{ route('home') }}" class="nav-link py-4 {{ request()->routeIs('home') ? 'is-active' : '' }}">Home</a>
                <a href="{{ route('about') }}" class="nav-link py-4 {{ request()->routeIs('about') ? 'is-active' : '' }}">About Us</a>

                <div class="group relative">
                    <a href="{{ route('management.index') }}" class="nav-link flex items-center gap-1.5 py-4 {{ $managementActive ? 'is-active' : '' }}">
                        Management
                        <svg class="h-3 w-3 transition group-hover:rotate-180" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/></svg>
                    </a>
                    <div class="invisible absolute left-0 top-full z-20 w-60 translate-y-2 rounded-b-lg border-t-2 border-accent-500 bg-white p-2 opacity-0 shadow-card transition-all duration-300 group-hover:visible group-hover:translate-y-0 group-hover:opacity-100 group-[.open]:visible group-[.open]:translate-y-0 group-[.open]:opacity-100">
                        <a href="{{ route('management.show', 'chairman') }}" class="block rounded px-4 py-2.5 text-sm text-gray-700 transition hover:bg-brand-50 hover:text-brand-900">Message From Chairman</a>
                        <a href="{{ route('management.show', 'managing-director') }}" class="block rounded px-4 py-2.5 text-sm text-gray-700 transition hover:bg-brand-50 hover:text-brand-900">Managing Director</a>
                        <a href="{{ route('management.show', 'advisor-ceo') }}" class="block rounded px-4 py-2.5 text-sm text-gray-700 transition hover:bg-brand-50 hover:text-brand-900">Director &amp; Advisor</a>
                    </div>
                </div>

                <a href="{{ route('projects.index') }}" class="nav-link py-4 {{ request()->routeIs('projects.*') ? 'is-active' : '' }}">Our Project</a>
                <a href="{{ route('activities.index') }}" class="nav-link py-4 {{ request()->routeIs('activities.*') ? 'is-active' : '' }}">Activities</a>
                <a href="{{ route('gallery.index') }}" class="nav-link py-4 {{ request()->routeIs('gallery.*') ? 'is-active' : '' }}">Gallery</a>
                <a href="{{ route('contact') }}" class="nav-link py-4 {{ request()->routeIs('contact') ? 'is-active' : '' }}">Contact Us</a>
            </nav>

            <div class="hidden lg:block">
                <x-socials variant="light" />
            </div>

            <button type="button" data-mobile-toggle aria-expanded="false" aria-label="Toggle menu" class="grid h-11 w-11 place-items-center rounded-md text-white lg:hidden">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/></svg>
            </button>
        </div>
    </div>

    {{-- Mobile menu --}}
    <div data-mobile-menu class="hidden max-h-[calc(100vh-4rem)] overflow-y-auto border-t border-brand-100 bg-white lg:hidden">
        <nav class="container-page flex flex-col py-4">
            <a href="{{ route('home') }}" class="border-b border-gray-100 py-3 text-sm font-medium text-slate-700">Home</a>
            <a href="{{ route('about') }}" class="border-b border-gray-100 py-3 text-sm font-medium text-slate-700">About Us</a>
            <div class="border-b border-gray-100 py-3">
                <a href="{{ route('management.index') }}" class="mb-2 block text-sm font-semibold uppercase tracking-wider text-brand-700">Management</a>
                <div class="flex flex-col gap-2 pl-3">
                    <a href="{{ route('management.show', 'chairman') }}" class="text-sm text-slate-600">Message From Chairman</a>
                    <a href="{{ route('management.show', 'managing-director') }}" class="text-sm text-slate-600">Managing Director</a>
                    <a href="{{ route('management.show', 'advisor-ceo') }}" class="text-sm text-slate-600">Director &amp; Advisor</a>
                </div>
            </div>
            <a href="{{ route('projects.index') }}" class="border-b border-gray-100 py-3 text-sm font-medium text-slate-700">Our Project</a>
            <a href="{{ route('activities.index') }}" class="border-b border-gray-100 py-3 text-sm font-medium text-slate-700">Activities</a>
            <a href="{{ route('gallery.index') }}" class="border-b border-gray-100 py-3 text-sm font-medium text-slate-700">Gallery</a>
            <a href="{{ route('news.index') }}" class="border-b border-gray-100 py-3 text-sm font-medium text-slate-700">News</a>
            <a href="{{ route('contact') }}" class="py-3 text-sm font-medium text-slate-700">Contact Us</a>
            <div class="mt-3"><x-socials variant="dark" /></div>
        </nav>
    </div>
</header>
