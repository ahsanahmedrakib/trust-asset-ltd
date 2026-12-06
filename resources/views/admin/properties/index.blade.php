@extends('layouts.admin')

@section('title', 'Projects')
@section('heading', 'Projects')
@section('subheading', 'Manage project listings shown on the website')

@section('content')
    <div class="mb-5 flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
        <p class="text-sm text-gray-500">{{ $properties->total() }} project{{ $properties->total() === 1 ? '' : 's' }} in total.</p>
        <a href="{{ route('admin.properties.create') }}" class="btn-primary">+ Add Project</a>
    </div>

    <div class="overflow-hidden rounded-xl bg-white shadow-soft ring-1 ring-gray-100">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[820px] text-left text-sm">
                <thead class="bg-gray-50 text-xs uppercase tracking-wider text-gray-500">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Project</th>
                        <th class="px-5 py-3 font-semibold">Category</th>
                        <th class="px-5 py-3 font-semibold">Location</th>
                        <th class="px-5 py-3 font-semibold">Price</th>
                        <th class="px-5 py-3 font-semibold">Featured</th>
                        <th class="px-5 py-3 font-semibold">Status</th>
                        <th class="px-5 py-3 text-right font-semibold">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($properties as $property)
                        <tr class="transition hover:bg-gray-50">
                            <td class="px-5 py-3">
                                <div class="flex items-center gap-3">
                                    <img src="{{ media_url($property->image, 'images/real/dream-garden-day.jpg') }}" alt="" class="h-11 w-14 rounded-lg object-cover">
                                    <div>
                                        <p class="font-semibold text-gray-800">{{ $property->title }}</p>
                                        <p class="text-xs text-gray-400">{{ $property->total_area }} &middot; {{ $property->bedrooms ?? 0 }} bed</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-3">
                                <div class="flex flex-wrap gap-1">
                                    @forelse ($property->categories as $category)
                                        <span class="badge bg-brand-50 text-brand-800">{{ $category->name }}</span>
                                    @empty
                                        <span class="text-xs text-gray-400">—</span>
                                    @endforelse
                                </div>
                            </td>
                            <td class="px-5 py-3 text-gray-600">{{ $property->location }}</td>
                            <td class="px-5 py-3 font-medium text-gray-700">{{ $property->price ?? '—' }}</td>
                            <td class="px-5 py-3">
                                @if ($property->is_featured)
                                    <span class="badge bg-silver-400/20 text-silver-500">Featured</span>
                                @else
                                    <span class="text-xs text-gray-400">—</span>
                                @endif
                            </td>
                            <td class="px-5 py-3">
                                <span class="badge {{ $property->is_published ? 'bg-leaf-600/10 text-leaf-700' : 'bg-gray-100 text-gray-500' }}">{{ $property->is_published ? 'Published' : 'Draft' }}</span>
                            </td>
                            <td class="px-5 py-3">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.properties.edit', $property) }}" class="rounded-lg border border-gray-200 px-3 py-1.5 text-xs font-semibold text-gray-600 transition hover:border-brand-300 hover:text-brand-800">Edit</a>
                                    <form method="POST" action="{{ route('admin.properties.destroy', $property) }}" onsubmit="return confirm('Delete this project?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="rounded-lg border border-accent-200 px-3 py-1.5 text-xs font-semibold text-accent-600 transition hover:bg-accent-600 hover:text-white">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-5 py-14 text-center text-sm text-gray-400">No projects yet. Click "Add Project" to create one.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($properties->hasPages())
        <div class="mt-6">{{ $properties->links() }}</div>
    @endif
@endsection
