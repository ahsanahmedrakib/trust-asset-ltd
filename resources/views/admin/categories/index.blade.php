@extends('layouts.admin')

@section('title', 'Project Categories')
@section('heading', 'Project Categories')
@section('subheading', 'Manage the filter categories shown on the projects page')

@section('content')
    <div class="mb-5 flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
        <p class="text-sm text-gray-500">{{ $categories->total() }} categor{{ $categories->total() === 1 ? 'y' : 'ies' }} in total.</p>
        <a href="{{ route('admin.categories.create') }}" class="btn-primary">+ Add Category</a>
    </div>

    <div class="overflow-hidden rounded-xl bg-white shadow-soft ring-1 ring-gray-100">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[640px] text-left text-sm">
                <thead class="bg-gray-50 text-xs uppercase tracking-wider text-gray-500">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Name</th>
                        <th class="px-5 py-3 font-semibold">Slug</th>
                        <th class="px-5 py-3 font-semibold">Projects</th>
                        <th class="px-5 py-3 font-semibold">Sort Order</th>
                        <th class="px-5 py-3 text-right font-semibold">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($categories as $category)
                        <tr class="transition hover:bg-gray-50">
                            <td class="px-5 py-3 font-semibold text-gray-800">{{ $category->name }}</td>
                            <td class="px-5 py-3 text-gray-500">{{ $category->slug }}</td>
                            <td class="px-5 py-3"><span class="badge bg-brand-50 text-brand-800">{{ $category->properties_count }}</span></td>
                            <td class="px-5 py-3 text-gray-600">{{ $category->sort_order }}</td>
                            <td class="px-5 py-3">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.categories.edit', $category) }}" class="rounded-lg border border-gray-200 px-3 py-1.5 text-xs font-semibold text-gray-600 transition hover:border-brand-300 hover:text-brand-800">Edit</a>
                                    <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('Delete this category? It will be removed from all projects.')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="rounded-lg border border-accent-200 px-3 py-1.5 text-xs font-semibold text-accent-600 transition hover:bg-accent-600 hover:text-white">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-5 py-14 text-center text-sm text-gray-400">No categories yet. Click "Add Category" to create one.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($categories->hasPages())
        <div class="mt-6">{{ $categories->links() }}</div>
    @endif
@endsection
