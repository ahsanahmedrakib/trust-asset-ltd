<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login | Trust Asset Limited</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Playfair+Display:wght@500;600;700&display=swap"
        rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="grid min-h-screen place-items-center bg-brand-50 p-4">
    <img src="{{ asset('images/real/dream-garden-night.jpg') }}" alt=""
        class="pointer-events-none fixed inset-0 h-full w-full object-cover opacity-20">
    <div class="pointer-events-none fixed inset-0 bg-linear-to-br from-brand-50 via-brand-100 to-brand-200/60"></div>
    <div class="pointer-events-none fixed inset-0 hero-grid opacity-40"></div>

    <div class="relative w-full max-w-md">
        <div class="rounded-2xl bg-white p-8 shadow-2xl ring-1 ring-black/5 sm:p-10">
            <div class="flex justify-center">
                <x-logo />
            </div>
            <h1 class="mt-8 text-center font-display text-2xl font-semibold text-brand-950">Admin Panel</h1>
            <p class="mt-1 text-center text-sm text-gray-500">Sign in to manage your website content.</p>

            @if ($errors->any())
                <div class="mt-6 rounded-lg border border-accent-500/30 bg-accent-500/5 p-3 text-sm text-accent-700">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.store') }}" class="mt-6 space-y-5">
                @csrf
                <div>
                    <label for="email" class="label">Email Address</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                        class="input" placeholder="admin@trustassetbd.net">
                </div>
                <div>
                    <label for="password" class="label">Password</label>
                    <input id="password" name="password" type="password" required class="input"
                        placeholder="••••••••">
                </div>
                <label class="flex items-center gap-2 text-sm text-gray-600">
                    <input type="checkbox" name="remember"
                        class="h-4 w-4 rounded border-gray-300 text-brand-600 focus:ring-brand-500">
                    Remember me
                </label>
                <button type="submit" class="btn-primary w-full">Sign In</button>
            </form>

            <a href="{{ route('home') }}"
                class="mt-6 block text-center text-xs font-medium text-gray-400 hover:text-brand-700">&larr; Back to
                website</a>
        </div>
        <p class="mt-4 text-center text-xs text-slate-500">Trust Asset Limited &copy; {{ date('Y') }}</p>
    </div>
</body>

</html>
