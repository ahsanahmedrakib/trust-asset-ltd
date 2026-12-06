@extends('layouts.admin')

@section('title', 'Gallery')
@section('heading', 'Gallery')
@section('subheading', 'Upload and organise gallery images')

@section('content')
    <div class="mb-5 flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
        <p class="text-sm text-gray-500">{{ $galleries->total() }} image{{ $galleries->total() === 1 ? '' : 's' }}.</p>
        <a href="{{ route('admin.gallery.create') }}" class="btn-primary">+ Upload Image</a>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
        @forelse ($galleries as $gallery)
            <div class="group overflow-hidden rounded-xl bg-white shadow-soft ring-1 ring-gray-100">
                <div class="relative aspect-[4/3] overflow-hidden bg-gray-100">
                    <img src="{{ media_url($gallery->image) }}" alt="{{ $gallery->title }}" class="h-full w-full object-cover">
                    @if ($gallery->category)
                        <span class="badge absolute left-3 top-3 bg-brand-900 text-white">{{ $gallery->category }}</span>
                    @endif
                </div>
                <div class="p-4">
                    <p class="truncate text-sm font-semibold text-gray-800">{{ $gallery->title ?? 'Untitled' }}</p>
                    <p class="text-xs text-gray-400">Order: {{ $gallery->sort_order }}</p>
                    <div class="mt-3 flex items-center gap-2">
                        <a href="{{ route('admin.gallery.edit', $gallery) }}" class="flex-1 rounded-lg border border-gray-200 px-3 py-1.5 text-center text-xs font-semibold text-gray-600 transition hover:border-brand-300 hover:text-brand-800">Edit</a>
                        <form method="POST" action="{{ route('admin.gallery.destroy', $gallery) }}" onsubmit="return confirm('Delete this image?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="rounded-lg border border-accent-200 px-3 py-1.5 text-xs font-semibold text-accent-600 transition hover:bg-accent-600 hover:text-white">Delete</button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full rounded-xl border border-dashed border-gray-200 py-14 text-center text-sm text-gray-400">No gallery images yet.</div>
        @endforelse
    </div>

    @if ($galleries->hasPages())
        <div class="mt-6">{{ $galleries->links() }}</div>
    @endif
@endsection
