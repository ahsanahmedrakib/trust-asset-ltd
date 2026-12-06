@props(['property'])

<article class="group flex h-full flex-col overflow-hidden rounded-xl bg-white shadow-soft ring-1 ring-gray-100 card-hover">
    <a href="{{ route('projects.show', $property) }}" class="relative block aspect-[4/3] overflow-hidden">
        <img src="{{ media_url($property->image, 'images/real/dream-garden-day.jpg') }}" alt="{{ $property->title }}" class="h-full w-full object-cover transition duration-700 group-hover:scale-110" loading="lazy">
        <span class="absolute inset-0 bg-gradient-to-t from-brand-950/60 via-transparent to-transparent"></span>
        <span class="badge absolute left-4 top-4 bg-brand-600 text-white">{{ $property->categories->first()?->name ?? 'Project' }}</span>
        @if ($property->is_featured)
            <span class="badge absolute right-4 top-4 bg-brand-500 text-white">Featured</span>
        @endif
        @if ($property->price)
            <span class="absolute bottom-4 left-4 rounded-md bg-white/95 px-3 py-1.5 text-sm font-bold text-brand-900 shadow">{{ $property->price }}</span>
        @endif
    </a>

    <div class="flex flex-1 flex-col p-5">
        <h3 class="font-display text-xl font-semibold text-brand-950">
            <a href="{{ route('projects.show', $property) }}" class="transition hover:text-brand-700">{{ $property->title }}</a>
        </h3>
        @if ($property->location)
            <p class="mt-1.5 flex items-center gap-1.5 text-xs text-gray-500">
                <svg class="h-3.5 w-3.5 text-brand-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.14-7.5 11.25-7.5 11.25S4.5 17.64 4.5 10.5a7.5 7.5 0 1115 0z"/></svg>
                {{ $property->location }}
            </p>
        @endif

        @if ($property->total_area || $property->bedrooms || $property->bathrooms || $property->garage)
            <dl class="mt-4 grid grid-cols-2 gap-x-4 gap-y-2.5 border-t border-gray-100 pt-4 text-xs">
                @if ($property->total_area)
                    <div class="flex items-center justify-between gap-2 text-gray-500">
                        <dt>Total Area</dt><dd class="font-semibold text-brand-900">{{ $property->total_area }}</dd>
                    </div>
                @endif
                @if ($property->bedrooms)
                    <div class="flex items-center justify-between gap-2 text-gray-500">
                        <dt>Bedrooms</dt><dd class="font-semibold text-brand-900">{{ $property->bedrooms }}</dd>
                    </div>
                @endif
                @if ($property->bathrooms)
                    <div class="flex items-center justify-between gap-2 text-gray-500">
                        <dt>Bathrooms</dt><dd class="font-semibold text-brand-900">{{ $property->bathrooms }}</dd>
                    </div>
                @endif
                @if ($property->garage)
                    <div class="flex items-center justify-between gap-2 text-gray-500">
                        <dt>Garage</dt><dd class="font-semibold text-brand-900">{{ $property->garage }}</dd>
                    </div>
                @endif
            </dl>
        @endif

        <div class="mt-5 flex items-center justify-between border-t border-gray-100 pt-4">
            <a href="{{ route('projects.show', $property) }}" class="text-sm font-semibold text-brand-800 transition hover:text-brand-700">View Details</a>
            <a href="{{ route('projects.show', $property) }}" class="grid h-9 w-9 place-items-center rounded-full bg-brand-50 text-brand-800 transition group-hover:bg-brand-600 group-hover:text-white" aria-label="View {{ $property->title }}">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 19.5l15-15m0 0H8.25m11.25 0v11.25"/></svg>
            </a>
        </div>
    </div>
</article>
