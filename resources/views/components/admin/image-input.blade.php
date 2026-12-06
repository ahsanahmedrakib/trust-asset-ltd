@props(['name' => 'image', 'value' => null, 'label' => 'Image', 'hint' => 'JPG, PNG or SVG. Max 4MB.'])

<div>
    <label for="{{ $name }}" class="label">{{ $label }}</label>
    <div class="flex items-start gap-4">
        <div class="h-20 w-24 shrink-0 overflow-hidden rounded-lg bg-gray-100 ring-1 ring-gray-200">
            @if ($value)
                <img src="{{ media_url($value) }}" alt="Current image" class="h-full w-full object-cover">
            @else
                <div class="grid h-full w-full place-items-center text-gray-300">
                    <svg class="h-8 w-8" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5z"/></svg>
                </div>
            @endif
        </div>
        <div class="flex-1">
            <input id="{{ $name }}" name="{{ $name }}" type="file" accept="image/*"
                class="block w-full cursor-pointer rounded-md border border-gray-200 bg-white text-sm text-gray-500 file:mr-3 file:cursor-pointer file:rounded-l-md file:border-0 file:bg-brand-800 file:px-4 file:py-2.5 file:text-sm file:font-semibold file:text-white hover:file:bg-brand-900">
            <p class="mt-1.5 text-xs text-gray-400">{{ $hint }}</p>
        </div>
    </div>
</div>
