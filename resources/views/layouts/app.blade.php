<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script>document.documentElement.classList.add('js-reveal');</script>

    <title>@yield('title', setting('site_name', 'Trust Asset Limited')) | {{ setting('tagline', 'Building Trust, Creating Value') }}</title>
    <meta name="description" content="@yield('meta_description', setting('about_intro'))">

    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="bg-brand-50 font-sans text-gray-800 antialiased">
    <div data-scroll-progress class="fixed left-0 top-0 z-60 h-1 w-0 bg-linear-to-r from-brand-400 via-brand-500 to-leaf-400 transition-[width] duration-150"></div>

    @include('partials.header')

    <main>
        @yield('content')
    </main>

    @include('partials.footer')

    @include('partials.floating-socials')

    <button type="button" data-back-to-top aria-label="Back to top"
        class="fixed bottom-6 right-5 z-40 grid h-12 w-12 place-items-center rounded-full bg-brand-600 text-white shadow-card transition-all duration-300 hover:-translate-y-1 hover:bg-brand-700">
        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 15.75l7.5-7.5 7.5 7.5"/></svg>
    </button>

    @if (session('success'))
        <div data-flash class="fixed bottom-6 left-1/2 z-70 w-[calc(100%-2rem)] max-w-md -translate-x-1/2 rounded-lg border border-leaf-500/30 bg-white p-4 shadow-card">
            <div class="flex items-start gap-3">
                <span class="grid h-8 w-8 shrink-0 place-items-center rounded-full bg-leaf-600/10 text-leaf-600">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                </span>
                <p class="flex-1 text-sm text-gray-700">{{ session('success') }}</p>
                <button type="button" onclick="this.closest('[data-flash]').remove()" class="text-gray-400 hover:text-gray-600">&times;</button>
            </div>
        </div>
        <script>
            setTimeout(() => document.querySelector('[data-flash]')?.remove(), 6000);
        </script>
    @endif
</body>
</html>
