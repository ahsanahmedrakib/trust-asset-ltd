@extends('layouts.admin')

@section('title', 'Dashboard')
@section('heading', 'Dashboard')
@section('subheading', 'Welcome back, ' . (auth()->user()->name ?? 'Admin'))

@section('content')
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-brand-900 to-brand-700 p-6 text-white shadow-card sm:p-8">
        <div class="pointer-events-none absolute -right-10 -top-10 h-48 w-48 rounded-full border border-white/10"></div>
        <div class="pointer-events-none absolute -bottom-16 right-24 h-56 w-56 rounded-full border border-white/10"></div>
        <div class="relative flex flex-col justify-between gap-6 sm:flex-row sm:items-center">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.25em] text-silver-400">Trust Asset CMS</p>
                <h2 class="mt-2 font-display text-2xl font-semibold sm:text-3xl">Manage your website from one place</h2>
                <p class="mt-2 max-w-xl text-sm text-white/70">Update projects, leadership profiles, news, gallery images and site settings — all changes reflect instantly on the public site.</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('admin.properties.create') }}" class="btn-accent">Add Project</a>
                <a href="{{ route('admin.news.create') }}" class="btn-ghost-light">New Post</a>
            </div>
        </div>
    </div>

    <div class="mt-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
        @foreach ($stats as $stat)
            <a href="{{ route($stat['route']) }}" class="group flex items-center justify-between rounded-xl bg-white p-5 shadow-soft ring-1 ring-gray-100 transition hover:-translate-y-1 hover:shadow-card">
                <div>
                    <p class="text-xs font-medium uppercase tracking-wider text-gray-400">{{ $stat['label'] }}</p>
                    <p class="mt-1 font-display text-3xl font-bold text-brand-950">{{ $stat['value'] }}</p>
                </div>
                <span class="grid h-12 w-12 place-items-center rounded-xl bg-brand-50 text-brand-800 transition group-hover:bg-brand-800 group-hover:text-white">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z"/></svg>
                </span>
            </a>
        @endforeach
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-2">
        <div class="overflow-hidden rounded-xl bg-white shadow-soft ring-1 ring-gray-100">
            <div class="flex items-center justify-between border-b border-gray-100 px-5 py-4">
                <div class="flex items-center gap-2">
                    <h2 class="font-display text-lg font-semibold text-brand-950">Recent Messages</h2>
                    @if ($unread > 0)
                        <span class="rounded-full bg-accent-600 px-2 py-0.5 text-[0.65rem] font-bold text-white">{{ $unread }} new</span>
                    @endif
                </div>
                <a href="{{ route('admin.messages.index') }}" class="text-xs font-semibold text-brand-700 hover:text-accent-600">View all</a>
            </div>
            <div class="divide-y divide-gray-100">
                @forelse ($messages as $message)
                    <a href="{{ route('admin.messages.show', $message) }}" class="flex items-start gap-3 px-5 py-4 transition hover:bg-gray-50">
                        <span class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-brand-50 text-sm font-bold text-brand-800">{{ strtoupper(substr($message->name, 0, 1)) }}</span>
                        <span class="min-w-0 flex-1">
                            <span class="flex items-center justify-between gap-2">
                                <span class="truncate text-sm font-semibold text-gray-800">{{ $message->name }}</span>
                                <span class="shrink-0 text-[0.7rem] text-gray-400">{{ $message->created_at->diffForHumans() }}</span>
                            </span>
                            <span class="mt-0.5 line-clamp-1 text-xs text-gray-500">{{ $message->subject ?: $message->message }}</span>
                        </span>
                        @unless ($message->is_read)
                            <span class="mt-1 h-2 w-2 shrink-0 rounded-full bg-accent-500"></span>
                        @endunless
                    </a>
                @empty
                    <p class="px-5 py-10 text-center text-sm text-gray-400">No messages yet.</p>
                @endforelse
            </div>
        </div>

        <div class="overflow-hidden rounded-xl bg-white shadow-soft ring-1 ring-gray-100">
            <div class="flex items-center justify-between border-b border-gray-100 px-5 py-4">
                <h2 class="font-display text-lg font-semibold text-brand-950">Recent Projects</h2>
                <a href="{{ route('admin.properties.index') }}" class="text-xs font-semibold text-brand-700 hover:text-accent-600">View all</a>
            </div>
            <div class="divide-y divide-gray-100">
                @forelse ($recentProperties as $property)
                    <div class="flex items-center gap-3 px-5 py-3">
                        <img src="{{ media_url($property->image, 'images/real/dream-garden-day.jpg') }}" alt="{{ $property->title }}" class="h-12 w-16 rounded-lg object-cover">
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-semibold text-gray-800">{{ $property->title }}</p>
                            <p class="text-xs text-gray-400">{{ $property->categories->pluck('name')->join(', ') ?: 'Uncategorised' }} &middot; {{ $property->location }}</p>
                        </div>
                        <a href="{{ route('admin.properties.edit', $property) }}" class="rounded-lg border border-gray-200 px-3 py-1.5 text-xs font-semibold text-gray-600 hover:border-brand-300 hover:text-brand-800">Edit</a>
                    </div>
                @empty
                    <p class="px-5 py-10 text-center text-sm text-gray-400">No projects yet.</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection
