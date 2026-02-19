<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ site_name() }} - @yield('title', 'Dashboard')</title>

    {{-- Google Font (dynamic — respects user preference or global default) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="{{ site_font()['url'] }}">

    {{-- Preload logo image so it's ready before first paint --}}
    @if(site_logo_url())
        <link rel="preload" href="{{ site_logo_url() }}" as="image" fetchpriority="high">
    @endif

    <script>
        (function() {
            var d = document.documentElement;
            var darkMode = localStorage.getItem('darkMode') === 'true';
            var collapsed = localStorage.getItem('sidebarCollapsed') === 'true';

            if (darkMode) d.classList.add('dark');
            if (collapsed) d.classList.add('sidebar-is-collapsed');

            window.__INITIAL_DARK_MODE__ = darkMode;
            window.__INITIAL_SIDEBAR_COLLAPSED__ = collapsed;
        })();
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        [x-cloak] { display: none !important; }

        /* Dynamic font applied globally */
        body, html {
            font-family: {{ site_font_family() }} !important;
        }

        .no-transition,
        .no-transition *,
        .no-transition *::before,
        .no-transition *::after {
            transition-duration: 0s !important;
            transition: none !important;
        }

        @media (min-width: 1024px) {
            #app-sidebar {
                width: 16rem;
            }
            #main-content {
                margin-left: 16rem;
            }
            .sidebar-is-collapsed #app-sidebar {
                width: 5rem;
            }
            .sidebar-is-collapsed #main-content {
                margin-left: 5rem;
            }
            .sidebar-is-collapsed .sidebar-label {
                opacity: 0;
                width: 0;
                margin-left: 0;
                overflow: hidden;
                position: absolute;
            }
            .sidebar-is-collapsed .sidebar-nav-item {
                justify-content: center;
                padding: 0.75rem;
            }
            .sidebar-is-collapsed .sidebar-logo-wrapper {
                justify-content: center;
                padding-left: 0;
                padding-right: 0;
            }
            .sidebar-is-collapsed .sidebar-user-details {
                opacity: 0;
                width: 0;
                margin-left: 0;
                overflow: hidden;
                position: absolute;
            }
            .sidebar-is-collapsed .sidebar-user-btn {
                justify-content: center;
                padding: 0.75rem;
            }
            .sidebar-is-collapsed .sidebar-chevron {
                opacity: 0;
                width: 0;
                overflow: hidden;
                position: absolute;
            }
        }

        @media (max-width: 1023px) {
            #app-sidebar {
                transform: translateX(-100%);
                width: 16rem;
            }
            #main-content {
                margin-left: 0;
            }
        }
    </style>

    @stack('styles')
    @stack('head')
</head>
<body class="h-full bg-gray-50 dark:bg-gray-950 overflow-x-hidden no-transition">
    <div class="fixed inset-0 -z-10">
        <div class="absolute inset-0 gradient-animated-light dark:hidden opacity-20"></div>
        <div class="absolute inset-0 gradient-animated-dark hidden dark:block opacity-30"></div>
    </div>

    @include('layouts.sidebar')

    <div id="main-content"
         class="min-h-screen flex flex-col"
         x-data
         x-effect="
            if (window.innerWidth >= 1024) {
                $el.style.marginLeft = $store.sidebar.collapsed ? '5rem' : '16rem';
            } else {
                $el.style.marginLeft = '0';
            }
         ">

        <header class="sticky top-0 z-30 glass border-b border-blue-200/30 dark:border-blue-500/20">
            <div class="flex items-center justify-between h-16 px-4 sm:px-6 lg:px-8">
                <div class="flex items-center space-x-3 min-w-0 flex-1">
                    <button @click="$store.sidebar.open = !$store.sidebar.open"
                            class="lg:hidden p-2 rounded-xl text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200 hover:bg-blue-50/50 dark:hover:bg-blue-900/20 flex-shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                    <h1 class="text-xl font-bold text-gray-900 dark:text-white truncate">
                        @yield('title', 'Dashboard')
                    </h1>
                </div>
                <div class="flex items-center space-x-3 flex-shrink-0">
                    <button x-data="darkMode" @click="toggle"
                            class="p-2 rounded-xl hover:bg-blue-50/50 dark:hover:bg-blue-900/20">
                        <svg x-show="!dark" class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                        <svg x-show="dark" x-cloak class="w-6 h-6 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                        </svg>
                    </button>
                </div>
            </div>
        </header>

        <main class="flex-1 p-4 sm:p-6 lg:p-8 min-w-0">
            @if (session('success'))
                <div class="mb-6 glass-card p-4 border-l-4 border-green-500 dark:border-green-400 animate-fade-in">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-green-500 dark:text-green-400 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span class="text-sm text-gray-700 dark:text-gray-300">{{ session('success') }}</span>
                    </div>
                </div>
            @endif

            @if (session('error'))
                <div class="mb-6 glass-card p-4 border-l-4 border-red-500 dark:border-red-400 animate-fade-in">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-red-500 dark:text-red-400 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span class="text-sm text-gray-700 dark:text-gray-300">{{ session('error') }}</span>
                    </div>
                </div>
            @endif

            @if (session('warning'))
                <div class="mb-6 glass-card p-4 border-l-4 border-yellow-500 dark:border-yellow-400 animate-fade-in">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-yellow-500 dark:text-yellow-400 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                        <span class="text-sm text-gray-700 dark:text-gray-300">{{ session('warning') }}</span>
                    </div>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    @stack('scripts')
</body>
</html>