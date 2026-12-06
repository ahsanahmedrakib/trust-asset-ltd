@extends('layouts.admin')

@php $editing = $activity->exists; @endphp

@section('title', $editing ? 'Edit Activity' : 'Add Activity')
@section('heading', $editing ? 'Edit Activity' : 'Add Activity')
@section('subheading', $editing ? $activity->title : 'Create a new activity entry')

@section('content')
    <form method="POST" enctype="multipart/form-data"
        action="{{ $editing ? route('admin.activities.update', $activity) : route('admin.activities.store') }}"
        class="space-y-6">
        @csrf
        @if ($editing) @method('PUT') @endif

        <div class="rounded-xl bg-white p-6 shadow-soft ring-1 ring-gray-100">
            <h2 class="font-display text-lg font-semibold text-brand-950">Activity Details</h2>
            <div class="mt-5 grid gap-5 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <label class="label" for="title">Title <span class="text-accent-600">*</span></label>
                    <input id="title" name="title" type="text" required class="input" value="{{ old('title', $activity->title) }}">
                </div>
                <div>
                    <label class="label" for="slug">Slug <span class="text-gray-400">(optional)</span></label>
                    <input id="slug" name="slug" type="text" class="input" value="{{ old('slug', $activity->slug) }}" placeholder="auto-generated">
                </div>
                <div>
                    <label class="label" for="activity_date">Date</label>
                    <input id="activity_date" name="activity_date" type="date" class="input"
                        value="{{ old('activity_date', optional($activity->activity_date)->format('Y-m-d')) }}">
                </div>
                <div class="sm:col-span-2">
                    <label class="label" for="description">Description</label>
                    <textarea id="description" name="description" rows="5" class="input">{{ old('description', $activity->description) }}</textarea>
                </div>
            </div>
        </div>

        <div class="rounded-xl bg-white p-6 shadow-soft ring-1 ring-gray-100">
            <h2 class="font-display text-lg font-semibold text-brand-950">Media &amp; Visibility</h2>
            <div class="mt-5 space-y-5">
                <x-admin.image-input name="image" :value="$activity->image" label="Activity Image" />
                <label class="flex items-center gap-2 text-sm font-medium text-gray-700">
                    <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $activity->is_published ?? true)) class="h-4 w-4 rounded border-gray-300 text-brand-800 focus:ring-brand-500">
                    Published
                </label>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <button type="submit" class="btn-primary">{{ $editing ? 'Save Changes' : 'Create Activity' }}</button>
            <a href="{{ route('admin.activities.index') }}" class="btn-outline">Cancel</a>
        </div>
    </form>
@endsection
