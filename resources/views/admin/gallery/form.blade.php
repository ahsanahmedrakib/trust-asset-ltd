@extends('layouts.admin')

@php $editing = $gallery->exists; @endphp

@section('title', $editing ? 'Edit Image' : 'Upload Image')
@section('heading', $editing ? 'Edit Image' : 'Upload Image')
@section('subheading', $editing ? ($gallery->title ?? 'Gallery image') : 'Add a new image to the gallery')

@section('content')
    <form method="POST" enctype="multipart/form-data"
        action="{{ $editing ? route('admin.gallery.update', $gallery) : route('admin.gallery.store') }}"
        class="space-y-6">
        @csrf
        @if ($editing) @method('PUT') @endif

        <div class="rounded-xl bg-white p-6 shadow-soft ring-1 ring-gray-100">
            <h2 class="font-display text-lg font-semibold text-brand-950">Image Details</h2>
            <div class="mt-5 grid gap-5 sm:grid-cols-2">
                <div>
                    <label class="label" for="title">Title</label>
                    <input id="title" name="title" type="text" class="input" value="{{ old('title', $gallery->title) }}" placeholder="e.g. Park Avenue Apartment">
                </div>
                <div>
                    <label class="label" for="category">Category</label>
                    <input id="category" name="category" type="text" list="gallery-categories" class="input" value="{{ old('category', $gallery->category) }}" placeholder="e.g. Projects">
                    <datalist id="gallery-categories">
                        <option value="Projects"><option value="Events"><option value="Office">
                    </datalist>
                </div>
                <div>
                    <label class="label" for="sort_order">Sort Order</label>
                    <input id="sort_order" name="sort_order" type="number" min="0" class="input" value="{{ old('sort_order', $gallery->sort_order ?? 0) }}">
                </div>
            </div>
            <div class="mt-5">
                <x-admin.image-input name="image" :value="$gallery->image" label="Image {{ $editing ? '' : '*' }}" :hint="$editing ? 'Leave empty to keep the current image.' : 'Choose an image to upload.'" />
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <button type="submit" class="btn-primary">{{ $editing ? 'Save Changes' : 'Upload Image' }}</button>
            <a href="{{ route('admin.gallery.index') }}" class="btn-outline">Cancel</a>
        </div>
    </form>
@endsection
