@extends('layouts.app')

@section('title', 'Our Projects')

@section('content')
    <x-page-hero
        title="Our Projects"
        subtitle="Explore our portfolio of thoughtfully designed apartments, commercial spaces and residential communities."
        crumb="Our Project" />

    <section class="bg-brand-50 py-14 sm:py-16 lg:py-20">
        <div class="container-page">
            <div class="flex flex-col gap-6 rounded-xl bg-brand-50/70 p-5 ring-1 ring-brand-100 lg:flex-row lg:items-center lg:justify-between" data-reveal="up">
                <div class="flex flex-wrap items-center gap-2">
                    <a href="{{ route('projects.index', ['q' => request('q')]) }}"
                        class="badge {{ ! request('category') ? 'bg-brand-600 text-white' : 'bg-white text-brand-800 ring-1 ring-brand-200 hover:bg-brand-100' }}">All</a>
                    @foreach ($categories as $category)
                        <a href="{{ route('projects.index', ['category' => $category->slug, 'q' => request('q')]) }}"
                            class="badge {{ request('category') === $category->slug ? 'bg-brand-600 text-white' : 'bg-white text-brand-800 ring-1 ring-brand-200 hover:bg-brand-100' }}">{{ $category->name }} <span class="ml-1 opacity-60">{{ $category->properties_count }}</span></a>
                    @endforeach
                </div>

                <form method="GET" action="{{ route('projects.index') }}" class="flex w-full gap-2 lg:w-auto">
                    @if (request('category'))
                        <input type="hidden" name="category" value="{{ request('category') }}">
                    @endif
                    <div class="relative flex-1 lg:w-64">
                        <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/></svg>
                        <input type="search" name="q" value="{{ request('q') }}" placeholder="Search project or area..." class="input pl-9">
                    </div>
                    <button type="submit" class="btn-primary shrink-0">Search</button>
                </form>
            </div>

            <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @forelse ($properties as $index => $property)
                    <div data-reveal="up" style="--reveal-delay:{{ ($index % 3) * 90 }}ms">
                        <x-property-card :property="$property" />
                    </div>
                @empty
                    <div class="col-span-full rounded-xl border border-dashed border-gray-200 py-16 text-center">
                        <p class="font-display text-xl text-brand-950">No projects found</p>
                        <p class="mt-2 text-sm text-gray-500">Try a different search term or category.</p>
                        <a href="{{ route('projects.index') }}" class="btn-outline mt-6">Reset Filters</a>
                    </div>
                @endforelse
            </div>

            @if ($properties->hasPages())
                <div class="mt-12">{{ $properties->links() }}</div>
            @endif
        </div>
    </section>
@endsection
