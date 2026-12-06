@props(['light' => false, 'compact' => false])

<a href="{{ route('home') }}" {{ $attributes->merge(['class' => 'group flex items-center']) }} aria-label="{{ setting('site_name', 'Trust Asset Limited') }}">
    <img
        src="{{ asset('images/logo.png') }}"
        alt="{{ setting('site_name', 'Trust Asset Limited') }}"
        class="h-14 w-auto transition-transform duration-300 group-hover:scale-105"
    >
</a>
