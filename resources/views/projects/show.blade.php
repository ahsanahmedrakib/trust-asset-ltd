@extends('layouts.app')

@section('title', $property->title)

@section('content')
    <x-page-hero
        :title="$property->title"
        :subtitle="$property->location"
        :image="$property->image ?? 'images/real/dream-garden-day.jpg'"
        crumb="Our Project" />

    <section class="bg-brand-50 py-14 sm:py-16 lg:py-20">
        <div class="container-page grid gap-10 lg:grid-cols-[1.6fr_1fr] lg:gap-14">
            <div data-reveal="left">
                <div class="overflow-hidden rounded-xl shadow-card ring-1 ring-gray-100">
                    <img src="{{ media_url($property->image, 'images/real/dream-garden-day.jpg') }}" alt="{{ $property->title }}" class="h-[300px] w-full object-cover sm:h-[460px]">
                </div>

                @if (! empty($property->gallery))
                    <div class="mt-4 grid grid-cols-4 gap-3">
                        @foreach (array_slice($property->gallery, 0, 4) as $photo)
                            <a href="{{ media_url($photo) }}" data-lightbox="{{ media_url($photo) }}" data-caption="{{ $property->title }}" class="group relative block aspect-square overflow-hidden rounded-lg ring-1 ring-gray-100">
                                <img src="{{ media_url($photo) }}" alt="{{ $property->title }}" class="h-full w-full object-cover transition duration-500 group-hover:scale-110" loading="lazy">
                            </a>
                        @endforeach
                    </div>
                @endif

                <div class="mt-8 flex flex-wrap items-center gap-3">
                    @foreach ($property->categories as $category)
                        <span class="badge bg-brand-50 text-brand-800">{{ $category->name }}</span>
                    @endforeach
                    @if ($property->is_featured)
                        <span class="badge bg-brand-600 text-white">Featured</span>
                    @endif
                </div>

                <h1 class="mt-4 font-display text-3xl font-semibold text-brand-950 sm:text-4xl">{{ $property->title }}</h1>
                @if ($property->location)
                    <p class="mt-2 flex items-center gap-2 text-sm text-slate-500">
                        <svg class="h-4 w-4 text-brand-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.14-7.5 11.25-7.5 11.25S4.5 17.64 4.5 10.5a7.5 7.5 0 1115 0z"/></svg>
                        {{ $property->location }}
                    </p>
                @endif

                <div class="mt-8 grid grid-cols-2 gap-4 sm:grid-cols-4">
                    @foreach ([['Total Area', $property->total_area], ['Bedrooms', $property->bedrooms], ['Bathrooms', $property->bathrooms], ['Parking', $property->garage]] as [$label, $value])
                        @if ($value !== null && $value !== '')
                            <div class="rounded-lg bg-brand-50 p-4 text-center ring-1 ring-brand-100">
                                <p class="font-display text-xl font-bold text-brand-900">{{ $value }}</p>
                                <p class="mt-1 text-[0.7rem] font-medium uppercase tracking-wider text-brand-700">{{ $label }}</p>
                            </div>
                        @endif
                    @endforeach
                </div>

                <div class="mt-8 border-t border-gray-100 pt-8">
                    <h2 class="font-display text-2xl font-semibold text-brand-950">Project Overview</h2>
                    @if ($property->short_description)
                        <p class="mt-3 text-lg leading-relaxed text-slate-600">{{ $property->short_description }}</p>
                    @endif
                    <div class="mt-4 space-y-4 leading-relaxed text-slate-600">
                        @foreach (preg_split('/\R{2,}/', (string) $property->description) as $paragraph)
                            @if (trim($paragraph) !== '')
                                <p>{{ trim($paragraph) }}</p>
                            @endif
                        @endforeach
                    </div>
                </div>

                @if (! empty($property->details))
                    <div class="mt-10 border-t border-gray-100 pt-8">
                        <h2 class="font-display text-2xl font-semibold text-brand-950">Key Information</h2>
                        <div class="mt-5 overflow-hidden rounded-xl ring-1 ring-gray-100">
                            <table class="w-full border-collapse text-left text-sm">
                                <tbody>
                                    @foreach ($property->details as $i => $row)
                                        <tr class="{{ $i % 2 === 0 ? 'bg-white' : 'bg-brand-50/50' }} border-t border-gray-100 first:border-t-0">
                                            <td class="w-1/3 px-5 py-3.5 font-medium text-brand-900">{{ $row['label'] ?? '' }}</td>
                                            <td class="px-5 py-3.5 text-slate-600">{{ $row['value'] ?? '' }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif

                @if (! empty($property->features))
                    <div class="mt-10 border-t border-gray-100 pt-8">
                        <h2 class="font-display text-2xl font-semibold text-brand-950">Features &amp; Facilities</h2>
                        <div class="mt-6 space-y-8">
                            @foreach ($property->features as $section)
                                <div>
                                    <h3 class="font-display text-lg font-semibold text-brand-800">{{ $section['title'] ?? '' }}</h3>
                                    <ul class="mt-3 space-y-2.5">
                                        @foreach (($section['items'] ?? []) as $item)
                                            <li class="flex gap-2.5 text-sm leading-relaxed text-slate-600">
                                                <svg class="mt-1 h-4 w-4 shrink-0 text-brand-500" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                                                <span>{{ $item }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <aside class="space-y-6" data-reveal="right">
                <div class="rounded-xl bg-brand-600 p-7 text-white shadow-card">
                    @if ($property->price)
                        <p class="text-xs uppercase tracking-wider text-white/70">Starting From</p>
                        <p class="mt-1 font-display text-3xl font-semibold text-white">{{ $property->price }}</p>
                    @endif
                    <p class="mt-4 text-sm leading-relaxed text-white/85">Interested in this project? Contact our sales team for availability, floor plans and a site visit.</p>
                    <div class="mt-6 space-y-3">
                        <a href="{{ route('contact') }}" class="inline-flex w-full items-center justify-center gap-2 rounded-md bg-white px-6 py-3 text-sm font-semibold tracking-wide text-brand-700 shadow-soft transition-all duration-300 hover:-translate-y-0.5 hover:bg-brand-50">Request Details</a>
                        <a href="tel:{{ preg_replace('/\s+/', '', setting('phone')) }}" class="flex w-full items-center justify-center gap-2 rounded-md border border-white/50 px-6 py-3 text-sm font-semibold tracking-wide text-white transition hover:bg-white/10">{{ setting('phone') }}</a>
                    </div>
                </div>

                <div class="rounded-xl bg-white p-7 shadow-soft ring-1 ring-gray-100">
                    <h3 class="font-display text-lg font-semibold text-brand-950">Project Highlights</h3>
                    <ul class="mt-4 space-y-3 text-sm text-slate-600">
                        @foreach (['Prime location with excellent connectivity', 'Earthquake-resistant RCC structure', 'Premium finishing and fittings', 'Dedicated parking and security', 'REHAB & RAJUK approved'] as $highlight)
                            <li class="flex gap-2.5">
                                <svg class="mt-0.5 h-4 w-4 shrink-0 text-brand-500" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                                {{ $highlight }}
                            </li>
                        @endforeach
                    </ul>
                </div>
            </aside>
        </div>
    </section>

    @if ($related->count())
        <section class="bg-brand-100/60 py-14 sm:py-16 lg:py-20">
            <div class="container-page">
                <div class="flex items-end justify-between gap-4" data-reveal="up">
                    <div>
                        <p class="section-eyebrow"><span class="h-px w-8 bg-brand-400"></span> Keep Exploring</p>
                        <h2 class="section-title mt-3">Related Projects</h2>
                    </div>
                    <a href="{{ route('projects.index') }}" class="btn-outline shrink-0">All Projects</a>
                </div>
                <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($related as $index => $item)
                        <div data-reveal="up" style="--reveal-delay:{{ $index * 90 }}ms">
                            <x-property-card :property="$item" />
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
