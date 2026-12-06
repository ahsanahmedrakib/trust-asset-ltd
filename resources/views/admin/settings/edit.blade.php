@extends('layouts.admin')

@section('title', 'Settings')
@section('heading', 'Site Settings')
@section('subheading', 'Global contact details and content used across the website')

@section('content')
    @php
        $groups = [
            'General' => [
                'site_name' => ['label' => 'Site Name', 'type' => 'text'],
                'tagline' => ['label' => 'Tagline', 'type' => 'text'],
                'chairman_name' => ['label' => 'Chairman Name', 'type' => 'text'],
                'established' => ['label' => 'Established Year', 'type' => 'text'],
            ],
            'Contact Information' => [
                'phone' => ['label' => 'Primary Phone', 'type' => 'text'],
                'phone_alt' => ['label' => 'Secondary Phone(s)', 'type' => 'text'],
                'email' => ['label' => 'Primary Email', 'type' => 'text'],
                'email_alt' => ['label' => 'Secondary Email', 'type' => 'text'],
                'website' => ['label' => 'Website', 'type' => 'text'],
                'address' => ['label' => 'Full Address', 'type' => 'text'],
                'address_short' => ['label' => 'Short Address', 'type' => 'text'],
            ],
            'Social Links' => [
                'whatsapp' => ['label' => 'WhatsApp URL', 'type' => 'text'],
                'facebook' => ['label' => 'Facebook URL', 'type' => 'text'],
                'twitter' => ['label' => 'X / Twitter URL', 'type' => 'text'],
                'linkedin' => ['label' => 'LinkedIn URL', 'type' => 'text'],
                'youtube' => ['label' => 'YouTube URL', 'type' => 'text'],
            ],
            'About & Map' => [
                'about_intro' => ['label' => 'About Intro', 'type' => 'textarea'],
                'about_text' => ['label' => 'About Trust Asset (full text)', 'type' => 'textarea'],
                'preface' => ['label' => 'Preface', 'type' => 'textarea'],
                'vision' => ['label' => 'Vision', 'type' => 'textarea'],
                'mission' => ['label' => 'Mission', 'type' => 'textarea'],
                'map_embed' => ['label' => 'Google Maps Embed URL', 'type' => 'textarea'],
            ],
        ];
    @endphp

    <form method="POST" action="{{ route('admin.settings.update') }}" class="space-y-6">
        @csrf

        @foreach ($groups as $group => $fields)
            <div class="rounded-xl bg-white p-6 shadow-soft ring-1 ring-gray-100">
                <h2 class="font-display text-lg font-semibold text-brand-950">{{ $group }}</h2>
                <div class="mt-5 grid gap-5 sm:grid-cols-2">
                    @foreach ($fields as $key => $config)
                        <div class="{{ $config['type'] === 'textarea' ? 'sm:col-span-2' : '' }}">
                            <label class="label" for="setting-{{ $key }}">{{ $config['label'] }}</label>
                            @if ($config['type'] === 'textarea')
                                <textarea id="setting-{{ $key }}" name="settings[{{ $key }}]" rows="3" class="input">{{ old('settings.' . $key, $settings[$key] ?? '') }}</textarea>
                            @else
                                <input id="setting-{{ $key }}" name="settings[{{ $key }}]" type="text" class="input" value="{{ old('settings.' . $key, $settings[$key] ?? '') }}">
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach

        <div class="flex flex-wrap items-center gap-3">
            <button type="submit" class="btn-primary">Save Settings</button>
            <a href="{{ route('admin.dashboard') }}" class="btn-outline">Cancel</a>
        </div>
    </form>
@endsection
