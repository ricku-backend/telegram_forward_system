<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>404 - Page Not Found</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full antialiased">
    <div class="fixed inset-0 -z-10 overflow-hidden">
        <div class="glass-bg-blob glass-bg-blob-1"></div>
        <div class="glass-bg-blob glass-bg-blob-2"></div>
        <div class="glass-bg-blob glass-bg-blob-3"></div>
    </div>

    <main class="min-h-screen flex items-center justify-center px-4">
        <section class="liquid-glass w-full max-w-xl p-8 sm:p-10 text-center">
            <p class="text-xs font-semibold uppercase tracking-[0.22em] text-[var(--c-content-secondary)]">Error 404</p>
            <h1 class="mt-3 text-3xl sm:text-4xl font-black text-[var(--c-content)]">Page Not Found</h1>
            <p class="mt-3 text-sm sm:text-base text-[var(--c-content-secondary)]">
                The page you are looking for does not exist or may have been moved.
            </p>

            <div class="mt-8 flex items-center justify-center gap-3">
                <button type="button" onclick="history.back()"
                    class="inline-flex items-center px-5 py-2.5 rounded-xl bg-gradient-to-r from-blue-500 to-cyan-500 text-white text-sm font-semibold shadow-lg shadow-blue-500/30 hover:-translate-y-0.5 transition-all">
                    Go Back
                </button>
                <a href="{{ url('/') }}"
                    class="inline-flex items-center px-5 py-2.5 rounded-xl text-sm font-semibold text-[var(--c-content)] ring-1 ring-white/20 hover:bg-white/10 transition-colors">
                    Home
                </a>
            </div>
        </section>
    </main>
</body>
</html>
