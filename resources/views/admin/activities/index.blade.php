@extends('layouts.admin')

@section('title', 'Activities')
@section('heading', 'Activities')
@section('subheading', 'Manage corporate and community activities')

@section('content')
    <div class="mb-5 flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
        <p class="text-sm text-gray-500">{{ $activities->total() }} activit{{ $activities->total() === 1 ? 'y' : 'ies' }}.</p>
        <a href="{{ route('admin.activities.create') }}" class="btn-primary">+ Add Activity</a>
    </div>

    <div class="overflow-hidden rounded-xl bg-white shadow-soft ring-1 ring-gray-100">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[720px] text-left text-sm">
                <thead class="bg-gray-50 text-xs uppercase tracking-wider text-gray-500">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Activity</th>
                        <th class="px-5 py-3 font-semibold">Date</th>
                        <th class="px-5 py-3 font-semibold">Status</th>
                        <th class="px-5 py-3 text-right font-semibold">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($activities as $activity)
                        <tr class="transition hover:bg-gray-50">
                            <td class="px-5 py-3">
                                <div class="flex items-center gap-3">
                                    <img src="{{ media_url($activity->image, 'images/real/handover-01.jpg') }}" alt="" class="h-11 w-16 rounded-lg object-cover">
                                    <div>
                                        <p class="max-w-[320px] truncate font-semibold text-gray-800">{{ $activity->title }}</p>
                                        <p class="max-w-[320px] truncate text-xs text-gray-400">{{ $activity->description }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-3 text-gray-600">{{ optional($activity->activity_date)->format('M d, Y') ?? '—' }}</td>
                            <td class="px-5 py-3"><span class="badge {{ $activity->is_published ? 'bg-leaf-600/10 text-leaf-700' : 'bg-gray-100 text-gray-500' }}">{{ $activity->is_published ? 'Published' : 'Hidden' }}</span></td>
                            <td class="px-5 py-3">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.activities.edit', $activity) }}" class="rounded-lg border border-gray-200 px-3 py-1.5 text-xs font-semibold text-gray-600 transition hover:border-brand-300 hover:text-brand-800">Edit</a>
                                    <form method="POST" action="{{ route('admin.activities.destroy', $activity) }}" onsubmit="return confirm('Delete this activity?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="rounded-lg border border-accent-200 px-3 py-1.5 text-xs font-semibold text-accent-600 transition hover:bg-accent-600 hover:text-white">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-5 py-14 text-center text-sm text-gray-400">No activities yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($activities->hasPages())
        <div class="mt-6">{{ $activities->links() }}</div>
    @endif
@endsection
