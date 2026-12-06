@extends('layouts.admin')

@section('title', 'Testimonials')
@section('heading', 'Testimonials')
@section('subheading', 'Manage customer reviews shown on the homepage')

@section('content')
    <div class="mb-5 flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
        <p class="text-sm text-gray-500">{{ $testimonials->total() }} testimonial{{ $testimonials->total() === 1 ? '' : 's' }}.</p>
        <a href="{{ route('admin.testimonials.create') }}" class="btn-primary">+ Add Testimonial</a>
    </div>

    <div class="overflow-hidden rounded-xl bg-white shadow-soft ring-1 ring-gray-100">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[720px] text-left text-sm">
                <thead class="bg-gray-50 text-xs uppercase tracking-wider text-gray-500">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Customer</th>
                        <th class="px-5 py-3 font-semibold">Quote</th>
                        <th class="px-5 py-3 font-semibold">Rating</th>
                        <th class="px-5 py-3 font-semibold">Status</th>
                        <th class="px-5 py-3 text-right font-semibold">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($testimonials as $testimonial)
                        <tr class="transition hover:bg-gray-50">
                            <td class="px-5 py-3">
                                <p class="font-semibold text-gray-800">{{ $testimonial->name }}</p>
                                <p class="text-xs text-gray-400">{{ $testimonial->company }}</p>
                            </td>
                            <td class="px-5 py-3"><p class="max-w-[340px] truncate text-gray-600">{{ $testimonial->quote }}</p></td>
                            <td class="px-5 py-3 text-silver-500">{{ str_repeat('★', $testimonial->rating) }}<span class="text-gray-200">{{ str_repeat('★', 5 - $testimonial->rating) }}</span></td>
                            <td class="px-5 py-3"><span class="badge {{ $testimonial->is_published ? 'bg-leaf-600/10 text-leaf-700' : 'bg-gray-100 text-gray-500' }}">{{ $testimonial->is_published ? 'Published' : 'Hidden' }}</span></td>
                            <td class="px-5 py-3">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.testimonials.edit', $testimonial) }}" class="rounded-lg border border-gray-200 px-3 py-1.5 text-xs font-semibold text-gray-600 transition hover:border-brand-300 hover:text-brand-800">Edit</a>
                                    <form method="POST" action="{{ route('admin.testimonials.destroy', $testimonial) }}" onsubmit="return confirm('Delete this testimonial?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="rounded-lg border border-accent-200 px-3 py-1.5 text-xs font-semibold text-accent-600 transition hover:bg-accent-600 hover:text-white">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-5 py-14 text-center text-sm text-gray-400">No testimonials yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($testimonials->hasPages())
        <div class="mt-6">{{ $testimonials->links() }}</div>
    @endif
@endsection
