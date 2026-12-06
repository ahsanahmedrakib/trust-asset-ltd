@extends('layouts.admin')

@php $editing = $member->exists; @endphp

@section('title', $editing ? 'Edit Team Member' : 'Add Team Member')
@section('heading', $editing ? 'Edit Team Member' : 'Add Team Member')
@section('subheading', $editing ? $member->name : 'Create a new management profile')

@section('content')
    <form method="POST" enctype="multipart/form-data"
        action="{{ $editing ? route('admin.team.update', $member) : route('admin.team.store') }}"
        class="space-y-6">
        @csrf
        @if ($editing) @method('PUT') @endif

        <div class="rounded-xl bg-white p-6 shadow-soft ring-1 ring-gray-100">
            <h2 class="font-display text-lg font-semibold text-brand-950">Profile Information</h2>
            <div class="mt-5 grid gap-5 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <label class="label" for="name">Full Name <span class="text-accent-600">*</span></label>
                    <input id="name" name="name" type="text" required class="input" value="{{ old('name', $member->name) }}">
                </div>
                <div>
                    <label class="label" for="slug">Slug <span class="text-gray-400">(optional)</span></label>
                    <input id="slug" name="slug" type="text" class="input" value="{{ old('slug', $member->slug) }}" placeholder="auto-generated">
                </div>
                <div>
                    <label class="label" for="designation">Designation <span class="text-accent-600">*</span></label>
                    <input id="designation" name="designation" type="text" required class="input" value="{{ old('designation', $member->designation) }}" placeholder="e.g. Chairman">
                </div>
                <div>
                    <label class="label" for="email">Email</label>
                    <input id="email" name="email" type="email" class="input" value="{{ old('email', $member->email) }}">
                </div>
                <div>
                    <label class="label" for="phone">Phone</label>
                    <input id="phone" name="phone" type="text" class="input" value="{{ old('phone', $member->phone) }}">
                </div>
                <div class="sm:col-span-2">
                    <label class="label" for="bio">Biography</label>
                    <textarea id="bio" name="bio" rows="8" class="input" placeholder="Write the member's biography. Separate paragraphs with a blank line.">{{ old('bio', $member->bio) }}</textarea>
                </div>
            </div>
        </div>

        <div class="rounded-xl bg-white p-6 shadow-soft ring-1 ring-gray-100">
            <h2 class="font-display text-lg font-semibold text-brand-950">Photo &amp; Visibility</h2>
            <div class="mt-5 space-y-5">
                <x-admin.image-input name="photo" :value="$member->photo" label="Profile Photo" hint="Recommended portrait orientation." />
                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label class="label" for="sort_order">Sort Order</label>
                        <input id="sort_order" name="sort_order" type="number" min="0" class="input" value="{{ old('sort_order', $member->sort_order ?? 0) }}">
                    </div>
                    <div class="flex flex-wrap items-end gap-6 pb-1">
                        <label class="flex items-center gap-2 text-sm font-medium text-gray-700">
                            <input type="checkbox" name="is_leadership" value="1" @checked(old('is_leadership', $member->is_leadership ?? true)) class="h-4 w-4 rounded border-gray-300 text-brand-800 focus:ring-brand-500">
                            Leadership
                        </label>
                        <label class="flex items-center gap-2 text-sm font-medium text-gray-700">
                            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $member->is_active ?? true)) class="h-4 w-4 rounded border-gray-300 text-brand-800 focus:ring-brand-500">
                            Active
                        </label>
                    </div>
                </div>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <button type="submit" class="btn-primary">{{ $editing ? 'Save Changes' : 'Create Member' }}</button>
            <a href="{{ route('admin.team.index') }}" class="btn-outline">Cancel</a>
        </div>
    </form>
@endsection
