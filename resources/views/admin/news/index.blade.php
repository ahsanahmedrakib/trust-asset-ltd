@extends('layouts.admin')

@section('title', 'News')
@section('heading', 'News & Updates')
@section('subheading', 'Publish news posts and announcements')

@section('content')
    <div class="mb-5 flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
        <p class="text-sm text-gray-500">{{ $newsItems->total() }} post{{ $newsItems->total() === 1 ? '' : 's' }}.</p>
        <a href="{{ route('admin.news.create') }}" class="btn-primary">+ New Post</a>
    </div>

    <div class="overflow-hidden rounded-xl bg-white shadow-soft ring-1 ring-gray-100">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[720px] text-left text-sm">
                <thead class="bg-gray-50 text-xs uppercase tracking-wider text-gray-500">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Post</th>
                        <th class="px-5 py-3 font-semibold">Published At</th>
                        <th class="px-5 py-3 font-semibold">Status</th>
                        <th class="px-5 py-3 text-right font-semibold">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($newsItems as $item)
                        <tr class="transition hover:bg-gray-50">
                            <td class="px-5 py-3">
                                <div class="flex items-center gap-3">
                                    <img src="{{ media_url($item->image, 'images/real/handover-01.jpg') }}" alt="" class="h-11 w-16 rounded-lg object-cover">
                                    <div>
                                        <p class="max-w-[320px] truncate font-semibold text-gray-800">{{ $item->title }}</p>
                                        <p class="max-w-[320px] truncate text-xs text-gray-400">{{ $item->excerpt }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-3 text-gray-600">{{ optional($item->published_at)->format('M d, Y') ?? '—' }}</td>
                            <td class="px-5 py-3"><span class="badge {{ $item->is_published ? 'bg-leaf-600/10 text-leaf-700' : 'bg-gray-100 text-gray-500' }}">{{ $item->is_published ? 'Published' : 'Draft' }}</span></td>
                            <td class="px-5 py-3">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.news.edit', $item) }}" class="rounded-lg border border-gray-200 px-3 py-1.5 text-xs font-semibold text-gray-600 transition hover:border-brand-300 hover:text-brand-800">Edit</a>
                                    <form method="POST" action="{{ route('admin.news.destroy', $item) }}" onsubmit="return confirm('Delete this post?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="rounded-lg border border-accent-200 px-3 py-1.5 text-xs font-semibold text-accent-600 transition hover:bg-accent-600 hover:text-white">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-5 py-14 text-center text-sm text-gray-400">No news posts yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($newsItems->hasPages())
        <div class="mt-6">{{ $newsItems->links() }}</div>
    @endif
@endsection
