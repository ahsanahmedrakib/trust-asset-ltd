@props(['variant' => 'light'])

@php
    $base = 'grid h-9 w-9 place-items-center rounded-full border transition-all duration-300';
    $style = $variant === 'light'
        ? 'border-white/25 text-white hover:-translate-y-0.5 hover:border-white hover:bg-white hover:text-brand-900'
        : 'border-brand-200 text-brand-800 hover:-translate-y-0.5 hover:border-brand-800 hover:bg-brand-800 hover:text-white';
@endphp

<div {{ $attributes->merge(['class' => 'flex items-center gap-2']) }}>
    <a href="{{ setting('facebook', '#') }}" target="_blank" rel="noopener" aria-label="Facebook" class="{{ $base }} {{ $style }}">
        <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M13.5 21v-7h2.4l.4-2.8h-2.8V9.4c0-.8.2-1.4 1.4-1.4h1.5V5.5c-.3 0-1.2-.1-2.2-.1-2.2 0-3.7 1.3-3.7 3.8v2H8v2.8h2.5V21h3z"/></svg>
    </a>
    <a href="{{ setting('twitter', '#') }}" target="_blank" rel="noopener" aria-label="X" class="{{ $base }} {{ $style }}">
        <svg class="h-3.5 w-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M18.9 2H22l-6.8 7.8L23 22h-6.3l-4.9-6.4L6.2 22H3l7.3-8.3L1.5 2h6.4l4.5 5.9L18.9 2zm-1.1 18h1.7L7.1 3.8H5.3L17.8 20z"/></svg>
    </a>
    <a href="{{ setting('linkedin', '#') }}" target="_blank" rel="noopener" aria-label="LinkedIn" class="{{ $base }} {{ $style }}">
        <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M6.9 8.5H3.6V21h3.3V8.5zM5.3 3a1.9 1.9 0 100 3.8 1.9 1.9 0 000-3.8zM21 13.7c0-3.2-1.7-4.7-4-4.7-1.8 0-2.6 1-3.1 1.7V8.5H10.6V21h3.3v-6.6c0-1.7.3-3.3 2.2-3.3 1.9 0 1.9 1.8 1.9 3.4V21H21v-7.3z"/></svg>
    </a>
    <a href="{{ setting('youtube', '#') }}" target="_blank" rel="noopener" aria-label="YouTube" class="{{ $base }} {{ $style }}">
        <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M23 12s0-3.3-.4-4.9a2.6 2.6 0 00-1.8-1.8C19.2 5 12 5 12 5s-7.2 0-8.8.3A2.6 2.6 0 001.4 7.1C1 8.7 1 12 1 12s0 3.3.4 4.9a2.6 2.6 0 001.8 1.8C4.8 19 12 19 12 19s7.2 0 8.8-.3a2.6 2.6 0 001.8-1.8C23 15.3 23 12 23 12zM9.8 15.1V8.9l6 3.1-6 3.1z"/></svg>
    </a>
</div>
