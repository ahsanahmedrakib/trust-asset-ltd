@if (session('success'))
    <div data-flash class="mb-6 flex items-start gap-3 rounded-lg border border-leaf-500/30 bg-white p-4 shadow-soft">
        <span class="grid h-8 w-8 shrink-0 place-items-center rounded-full bg-leaf-600/10 text-leaf-600">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
        </span>
        <p class="flex-1 text-sm text-gray-700">{{ session('success') }}</p>
        <button type="button" onclick="this.closest('[data-flash]').remove()" class="text-gray-400 hover:text-gray-600">&times;</button>
    </div>
    <script>
        setTimeout(() => document.querySelector('[data-flash]')?.remove(), 5000);
    </script>
@endif

@if ($errors->any())
    <div class="mb-6 rounded-lg border border-accent-500/30 bg-accent-500/5 p-4">
        <p class="text-sm font-semibold text-accent-700">Please fix the following:</p>
        <ul class="mt-2 list-inside list-disc space-y-1 text-sm text-accent-700">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
