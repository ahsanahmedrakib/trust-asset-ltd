@extends('layouts.admin')

@php $editing = $testimonial->exists; @endphp

@section('title', $editing ? 'Edit Testimonial' : 'Add Testimonial')
@section('heading', $editing ? 'Edit Testimonial' : 'Add Testimonial')
@section('subheading', $editing ? $testimonial->name : 'Create a new customer review')

@section('content')
    <form method="POST" enctype="multipart/form-data"
        action="{{ $editing ? route('admin.testimonials.update', $testimonial) : route('admin.testimonials.store') }}"
        class="space-y-6">
        @csrf
        @if ($editing) @method('PUT') @endif

        <div class="rounded-xl bg-white p-6 shadow-soft ring-1 ring-gray-100">
            <h2 class="font-display text-lg font-semibold text-brand-950">Testimonial Details</h2>
            <div class="mt-5 grid gap-5 sm:grid-cols-2">
                <div>
                    <label class="label" for="name">Customer Name <span class="text-accent-600">*</span></label>
                    <input id="name" name="name" type="text" required class="input" value="{{ old('name', $testimonial->name) }}">
                </div>
                <div>
                    <label class="label" for="company">Company / Title</label>
                    <input id="company" name="company" type="text" class="input" value="{{ old('company', $testimonial->company) }}" placeholder="e.g. NorthMan Capital">
                </div>
                <div class="sm:col-span-2">
                    <label class="label" for="quote">Quote <span class="text-accent-600">*</span></label>
                    <textarea id="quote" name="quote" rows="5" required class="input">{{ old('quote', $testimonial->quote) }}</textarea>
                </div>
                <div>
                    <label class="label" for="rating">Rating</label>
                    <select id="rating" name="rating" class="input">
                        @for ($i = 5; $i >= 1; $i--)
                            <option value="{{ $i }}" @selected(old('rating', $testimonial->rating ?? 5) == $i)>{{ $i }} Star{{ $i > 1 ? 's' : '' }}</option>
                        @endfor
                    </select>
                </div>
                <div>
                    <label class="label" for="sort_order">Sort Order</label>
                    <input id="sort_order" name="sort_order" type="number" min="0" class="input" value="{{ old('sort_order', $testimonial->sort_order ?? 0) }}">
                </div>
            </div>
        </div>

        <div class="rounded-xl bg-white p-6 shadow-soft ring-1 ring-gray-100">
            <h2 class="font-display text-lg font-semibold text-brand-950">Photo &amp; Visibility</h2>
            <div class="mt-5 space-y-5">
                <x-admin.image-input name="image" :value="$testimonial->image" label="Customer Photo" hint="Optional. A letter avatar is shown if empty." />
                <label class="flex items-center gap-2 text-sm font-medium text-gray-700">
                    <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $testimonial->is_published ?? true)) class="h-4 w-4 rounded border-gray-300 text-brand-800 focus:ring-brand-500">
                    Published
                </label>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <button type="submit" class="btn-primary">{{ $editing ? 'Save Changes' : 'Create Testimonial' }}</button>
            <a href="{{ route('admin.testimonials.index') }}" class="btn-outline">Cancel</a>
        </div>
    </form>
@endsection
