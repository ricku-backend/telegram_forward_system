<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

        <style>
            html { visibility: hidden; opacity: 0; }
        </style>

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
            var d = document.documentElement;
            var defaultMode = @json(($appSettings?->default_theme_mode ?? 'light') === 'dark' ? 'dark' : 'light');
            var animationsEnabled = @json((bool) ($appSettings?->enable_animations ?? true));
            var themeMode = localStorage.getItem('themeMode');

            if (themeMode !== 'light' && themeMode !== 'dark') {
                var oldDark = localStorage.getItem('darkMode');
                themeMode = oldDark === 'true' ? 'dark' : defaultMode;
                localStorage.setItem('themeMode', themeMode);
            }

            d.classList.remove('dark', 'dim');
            if (themeMode === 'dark') d.classList.add('dark');
            d.dataset.animations = animationsEnabled ? 'on' : 'off';
            d.dataset.radius = @json($appSettings?->border_radius ?? 'lg');

            window.__DEFAULT_THEME_MODE__ = defaultMode;
            window.__INITIAL_THEME_MODE__ = themeMode;
        })();
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('head')

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                document.documentElement.style.visibility = 'visible';
                document.documentElement.style.opacity = '1';
            });
        </script>

    <style>
        [x-cloak] { display: none !important; }
        :root {
            --color-primary: {{ $appSettings?->primary_color ?? '#3b82f6' }};
            --color-secondary: {{ $appSettings?->secondary_color ?? '#06b6d4' }};
            --color-accent: {{ $appSettings?->accent_color ?? '#22d3ee' }};
            --glass-bg: rgba(255, 255, 255, {{ $appSettings?->glass_opacity ?? '0.08' }});
        }

        html[data-radius='sm'] { --app-radius: 0.5rem; }
        html[data-radius='md'] { --app-radius: 0.75rem; }
        html[data-radius='lg'] { --app-radius: 1rem; }
        html[data-radius='xl'] { --app-radius: 1.25rem; }

        .glass-card,
        .liquid-glass,
        .theme-switcher,
        .theme-switcher__pill,
        .theme-switcher__option,
        .g2-input,
        .g2-select,
        .g2-textarea {
            border-radius: var(--app-radius, 1rem) !important;
        }

        @if(($appSettings?->background_pattern ?? 'gradient') === 'dots')
        body {
            background-image: radial-gradient(circle, rgba(148, 163, 184, 0.18) 1px, transparent 1px);
            background-size: 28px 28px;
        }
        @elseif(($appSettings?->background_pattern ?? 'gradient') === 'grid')
        body {
            background-image:
                linear-gradient(rgba(148, 163, 184, 0.18) 1px, transparent 1px),
                linear-gradient(90deg, rgba(148, 163, 184, 0.18) 1px, transparent 1px);
            background-size: 30px 30px;
        }
        @elseif(($appSettings?->background_pattern ?? 'gradient') === 'none')
        body {
            background-image: none !important;
        }
        @endif

        @if(!empty($appSettings?->custom_css))
        {!! $appSettings->custom_css !!}
        @endif

        body, html { font-family: {{ site_font_family() }} !important; }
    </style>
</head>
<body class="h-full antialiased">
    {{-- Background blobs --}}
    <div class="fixed inset-0 -z-10 overflow-hidden">
        <div class="glass-bg-blob glass-bg-blob-1"></div>
        <div class="glass-bg-blob glass-bg-blob-2"></div>
        <div class="glass-bg-blob glass-bg-blob-3"></div>
    </div>

    <div class="fixed top-4 right-4 z-50">
        <div x-data="themeMode" class="theme-switcher">
            <div class="theme-switcher__pill" :style="'transform: translateX(' + (modeIndex * 34) + 'px)'"></div>
            <button @click="setMode('light')" class="theme-switcher__option" :class="mode === 'light' ? 'active' : ''" title="Light">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/></svg>
            </button>
            <button @click="setMode('dark')" class="theme-switcher__option" :class="mode === 'dark' ? 'active' : ''" title="Dark">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
            </button>
        </div>
    </div>

    @if(isset($slot))
        {{ $slot }}
    @else
        @yield('content')
    @endif
</body>
</html>