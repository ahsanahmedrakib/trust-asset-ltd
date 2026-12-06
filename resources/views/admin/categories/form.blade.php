@extends('layouts.admin')

@php $editing = $category->exists; @endphp

@section('title', $editing ? 'Edit Category' : 'Add Category')
@section('heading', $editing ? 'Edit Category' : 'Add Category')
@section('subheading', $editing ? $category->name : 'Create a new project filter category')

@section('content')
    <form method="POST"
        action="{{ $editing ? route('admin.categories.update', $category) : route('admin.categories.store') }}"
        class="space-y-6">
        @csrf
        @if ($editing) @method('PUT') @endif

        <div class="rounded-xl bg-white p-6 shadow-soft ring-1 ring-gray-100">
            <h2 class="font-display text-lg font-semibold text-brand-950">Category Details</h2>
            <div class="mt-5 grid gap-5 sm:grid-cols-2">
                <div>
                    <label class="label" for="name">Name <span class="text-accent-600">*</span></label>
                    <input id="name" name="name" type="text" required class="input" value="{{ old('name', $category->name) }}" placeholder="e.g. Handed Over">
                </div>
                <div>
                    <label class="label" for="slug">Slug <span class="text-gray-400">(optional)</span></label>
                    <input id="slug" name="slug" type="text" class="input" value="{{ old('slug', $category->slug) }}" placeholder="auto-generated">
                </div>
                <div>
                    <label class="label" for="sort_order">Sort Order</label>
                    <input id="sort_order" name="sort_order" type="number" min="0" class="input" value="{{ old('sort_order', $category->sort_order ?? 0) }}">
                </div>
            </div>
            <p class="mt-4 text-xs text-gray-400">Categories appear as filter buttons on the projects page. A project can belong to more than one category.</p>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <button type="submit" class="btn-primary">{{ $editing ? 'Save Changes' : 'Create Category' }}</button>
            <a href="{{ route('admin.categories.index') }}" class="btn-outline">Cancel</a>
        </div>
    </form>
@endsection
