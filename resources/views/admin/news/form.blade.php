@extends('layouts.admin')

@php $editing = $news->exists; @endphp

@section('title', $editing ? 'Edit Post' : 'New Post')
@section('heading', $editing ? 'Edit Post' : 'New Post')
@section('subheading', $editing ? $news->title : 'Publish a new announcement')

@section('content')
    <form method="POST" enctype="multipart/form-data"
        action="{{ $editing ? route('admin.news.update', $news) : route('admin.news.store') }}"
        class="space-y-6">
        @csrf
        @if ($editing) @method('PUT') @endif

        <div class="rounded-xl bg-white p-6 shadow-soft ring-1 ring-gray-100">
            <h2 class="font-display text-lg font-semibold text-brand-950">Post Content</h2>
            <div class="mt-5 grid gap-5 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <label class="label" for="title">Title <span class="text-accent-600">*</span></label>
                    <input id="title" name="title" type="text" required class="input" value="{{ old('title', $news->title) }}">
                </div>
                <div>
                    <label class="label" for="slug">Slug <span class="text-gray-400">(optional)</span></label>
                    <input id="slug" name="slug" type="text" class="input" value="{{ old('slug', $news->slug) }}" placeholder="auto-generated">
                </div>
                <div>
                    <label class="label" for="published_at">Publish Date</label>
                    <input id="published_at" name="published_at" type="datetime-local" class="input"
                        value="{{ old('published_at', optional($news->published_at)->format('Y-m-d\TH:i')) }}">
                </div>
                <div class="sm:col-span-2">
                    <label class="label" for="excerpt">Excerpt</label>
                    <textarea id="excerpt" name="excerpt" rows="2" class="input" placeholder="Short summary shown on listings">{{ old('excerpt', $news->excerpt) }}</textarea>
                </div>
                <div class="sm:col-span-2">
                    <label class="label" for="body">Body</label>
                    <textarea id="body" name="body" rows="8" class="input" placeholder="Full post content. Separate paragraphs with a blank line.">{{ old('body', $news->body) }}</textarea>
                </div>
            </div>
        </div>

        <div class="rounded-xl bg-white p-6 shadow-soft ring-1 ring-gray-100">
            <h2 class="font-display text-lg font-semibold text-brand-950">Media &amp; Visibility</h2>
            <div class="mt-5 space-y-5">
                <x-admin.image-input name="image" :value="$news->image" label="Featured Image" />
                <label class="flex items-center gap-2 text-sm font-medium text-gray-700">
                    <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $news->is_published ?? true)) class="h-4 w-4 rounded border-gray-300 text-brand-800 focus:ring-brand-500">
                    Published
                </label>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <button type="submit" class="btn-primary">{{ $editing ? 'Save Changes' : 'Publish Post' }}</button>
            <a href="{{ route('admin.news.index') }}" class="btn-outline">Cancel</a>
        </div>
    </form>
@endsection
