@extends('layouts.admin')

@php
    $editing = $property->exists;
@endphp

@section('title', $editing ? 'Edit Property' : 'Add Property')
@section('heading', $editing ? 'Edit Property' : 'Add Property')
@section('subheading', $editing ? $property->title : 'Create a new project listing')

@section('content')
    <form method="POST" enctype="multipart/form-data"
        action="{{ $editing ? route('admin.properties.update', $property) : route('admin.properties.store') }}"
        class="space-y-6">
        @csrf
        @if ($editing) @method('PUT') @endif

        <div class="rounded-xl bg-white p-6 shadow-soft ring-1 ring-gray-100">
            <h2 class="font-display text-lg font-semibold text-brand-950">Basic Information</h2>
            <div class="mt-5 grid gap-5 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <label class="label" for="title">Title <span class="text-accent-600">*</span></label>
                    <input id="title" name="title" type="text" required class="input" value="{{ old('title', $property->title) }}" placeholder="e.g. Park Avenue Apartment">
                </div>
                <div>
                    <label class="label" for="slug">Slug <span class="text-gray-400">(optional)</span></label>
                    <input id="slug" name="slug" type="text" class="input" value="{{ old('slug', $property->slug) }}" placeholder="auto-generated">
                </div>
                <div>
                    <label class="label" for="category">Category <span class="text-accent-600">*</span></label>
                    <input id="category" name="category" type="text" required list="categories" class="input" value="{{ old('category', $property->category ?? 'Apartment') }}">
                    <datalist id="categories">
                        <option value="Apartment"><option value="Commercial"><option value="Office"><option value="Plot"><option value="Duplex">
                    </datalist>
                </div>
                <div class="sm:col-span-2">
                    <label class="label" for="location">Location</label>
                    <input id="location" name="location" type="text" class="input" value="{{ old('location', $property->location) }}" placeholder="e.g. DOHS, Mirpur, Dhaka-1216">
                </div>
                <div class="sm:col-span-2">
                    <label class="label" for="short_description">Short Description</label>
                    <textarea id="short_description" name="short_description" rows="2" class="input" placeholder="One line summary shown on cards">{{ old('short_description', $property->short_description) }}</textarea>
                </div>
                <div class="sm:col-span-2">
                    <label class="label" for="description">Full Description</label>
                    <textarea id="description" name="description" rows="6" class="input" placeholder="Detailed description...">{{ old('description', $property->description) }}</textarea>
                </div>
            </div>
        </div>

        <div class="rounded-xl bg-white p-6 shadow-soft ring-1 ring-gray-100">
            <h2 class="font-display text-lg font-semibold text-brand-950">Specifications</h2>
            <div class="mt-5 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                <div>
                    <label class="label" for="total_area">Total Area</label>
                    <input id="total_area" name="total_area" type="text" class="input" value="{{ old('total_area', $property->total_area) }}" placeholder="e.g. 4800 sq ft">
                </div>
                <div>
                    <label class="label" for="bedrooms">Bedrooms</label>
                    <input id="bedrooms" name="bedrooms" type="number" min="0" class="input" value="{{ old('bedrooms', $property->bedrooms) }}">
                </div>
                <div>
                    <label class="label" for="bathrooms">Bathrooms</label>
                    <input id="bathrooms" name="bathrooms" type="number" min="0" class="input" value="{{ old('bathrooms', $property->bathrooms) }}">
                </div>
                <div>
                    <label class="label" for="garage">Garage</label>
                    <input id="garage" name="garage" type="number" min="0" class="input" value="{{ old('garage', $property->garage) }}">
                </div>
                <div>
                    <label class="label" for="price">Price</label>
                    <input id="price" name="price" type="text" class="input" value="{{ old('price', $property->price) }}" placeholder="e.g. BDT 1.35 Cr">
                </div>
                <div>
                    <label class="label" for="sort_order">Sort Order</label>
                    <input id="sort_order" name="sort_order" type="number" min="0" class="input" value="{{ old('sort_order', $property->sort_order ?? 0) }}">
                </div>
            </div>
        </div>

        <div class="rounded-xl bg-white p-6 shadow-soft ring-1 ring-gray-100">
            <h2 class="font-display text-lg font-semibold text-brand-950">Media &amp; Visibility</h2>
            <div class="mt-5 space-y-5">
                <x-admin.image-input name="image" :value="$property->image" label="Property Image" />

                <div class="flex flex-wrap gap-6">
                    <label class="flex items-center gap-2 text-sm font-medium text-gray-700">
                        <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $property->is_featured)) class="h-4 w-4 rounded border-gray-300 text-brand-800 focus:ring-brand-500">
                        Featured property
                    </label>
                    <label class="flex items-center gap-2 text-sm font-medium text-gray-700">
                        <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $property->is_published ?? true)) class="h-4 w-4 rounded border-gray-300 text-brand-800 focus:ring-brand-500">
                        Published
                    </label>
                </div>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <button type="submit" class="btn-primary">{{ $editing ? 'Save Changes' : 'Create Property' }}</button>
            <a href="{{ route('admin.properties.index') }}" class="btn-outline">Cancel</a>
        </div>
    </form>
@endsection
