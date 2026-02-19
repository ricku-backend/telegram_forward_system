<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ site_name() }}</title>

    {{-- Google Font (dynamic — global default for guests) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="{{ site_font()['url'] }}">

    {{-- Preload logo image so it's ready before first paint --}}
    @if(site_logo_url())
        <link rel="preload" href="{{ site_logo_url() }}" as="image" fetchpriority="high">
    @endif

    <script>
        (function() {
            if (localStorage.getItem('darkMode') === 'true') {
                document.documentElement.classList.add('dark');
            }
            window.__INITIAL_DARK_MODE__ = localStorage.getItem('darkMode') === 'true';
        })();
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        [x-cloak] { display: none !important; }
        body, html { font-family: {{ site_font_family() }} !important; }
    </style>
</head>
<body class="h-full bg-gray-50 dark:bg-gray-950 antialiased">
    <div class="fixed inset-0 -z-10">
        <div class="absolute inset-0 gradient-animated-light dark:hidden opacity-30"></div>
        <div class="absolute inset-0 gradient-animated-dark hidden dark:block opacity-40"></div>
    </div>

    <div class="fixed inset-0 -z-10 overflow-hidden">
        <div class="absolute -top-40 -right-40 w-80 h-80 rounded-full bg-blue-400/20 dark:bg-blue-600/10 blur-3xl"></div>
        <div class="absolute -bottom-40 -left-40 w-80 h-80 rounded-full bg-cyan-400/20 dark:bg-cyan-600/10 blur-3xl"></div>
    </div>

    <div class="fixed top-4 right-4 z-50">
        <button x-data="darkMode" @click="toggle"
                class="p-2.5 rounded-xl glass hover:bg-blue-50/50 dark:hover:bg-blue-900/30 transition-colors">
            <svg x-show="!dark" class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
            </svg>
            <svg x-show="dark" x-cloak class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
            </svg>
        </button>
    </div>

    @if(isset($slot))
        {{ $slot }}
    @else
        @yield('content')
    @endif
</body>
</html>