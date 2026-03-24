<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

        <style>
            html { visibility: hidden; opacity: 0; }
        </style>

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

            var collapsed = localStorage.getItem('sidebarCollapsed') === 'true';
            if (collapsed) d.classList.add('sidebar-is-collapsed');

            window.__DEFAULT_THEME_MODE__ = defaultMode;
            window.__INITIAL_THEME_MODE__ = themeMode;
            window.__INITIAL_SIDEBAR_COLLAPSED__ = collapsed;
        })();
    </script>

    @livewireScriptConfig
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles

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

        /* Dynamic font applied globally */
        body, html {
            font-family: {{ site_font_family() }} !important;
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
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                document.documentElement.style.visibility = 'visible';
                document.documentElement.style.opacity = '1';
            });
        </script>
</head>
<body class="h-full overflow-x-hidden no-transition">
    {{-- Background blobs for glass refraction --}}
    <div class="fixed inset-0 -z-10 overflow-hidden">
        <div class="glass-bg-blob glass-bg-blob-1"></div>
        <div class="glass-bg-blob glass-bg-blob-2"></div>
        <div class="glass-bg-blob glass-bg-blob-3"></div>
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

        <header class="sticky top-0 z-30 glass border-b border-white/10 dark:border-white/5">
            <div class="flex items-center justify-between h-16 px-4 sm:px-6 lg:px-8">
                <div class="flex items-center space-x-3 min-w-0 flex-1">
                    <button @click="$store.sidebar.open = !$store.sidebar.open"
                            class="lg:hidden p-2 rounded-xl text-[var(--c-content-secondary)] hover:text-[var(--c-content)] hover:bg-white/5 flex-shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                    <h1 class="text-xl font-bold text-[var(--c-content)] truncate">
                        @yield('title', 'Dashboard')
                    </h1>
                </div>
                <div class="flex items-center space-x-2 flex-shrink-0">
                    {{-- Liquid Glass Theme Switcher --}}
                    <div x-data="themeMode" class="theme-switcher">
                        {{-- Sliding glass pill --}}
                        <div class="theme-switcher__pill"
                             :style="'transform: translateX(' + (modeIndex * 34) + 'px)'"
                             :class="mode !== previousMode ? 'animate-pill' : ''">
                        </div>

                        {{-- Light --}}
                        <button @click="setMode('light')" class="theme-switcher__option" :class="mode === 'light' ? 'active' : ''" title="Light">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="5"/>
                                <line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/>
                                <line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/>
                                <line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/>
                                <line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/>
                            </svg>
                        </button>

                        {{-- Dark --}}
                        <button @click="setMode('dark')" class="theme-switcher__option" :class="mode === 'dark' ? 'active' : ''" title="Dark">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/>
                            </svg>
                        </button>
                    </div>

                    {{-- ★ Notification Bell --}}
                    <div x-data="notificationBell()" x-init="init()" class="relative">
                        <button @click="togglePanel()" class="relative p-2 rounded-xl hover:bg-white/10 transition-colors">
                            <svg class="w-5 h-5 text-[var(--c-content-secondary)]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                            </svg>
                            {{-- Badge --}}
                            <span x-show="unreadCount > 0" x-cloak
                                  x-text="unreadCount > 99 ? '99+' : unreadCount"
                                  class="absolute -top-0.5 -right-0.5 min-w-[18px] h-[18px] flex items-center justify-center text-[10px] font-bold text-white bg-red-500 rounded-full px-1 shadow-lg shadow-red-500/30 animate-pulse">
                            </span>
                        </button>

                        {{-- Dropdown Panel --}}
                        <div x-show="showPanel" @click.away="showPanel = false" x-cloak
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 scale-95 -translate-y-1"
                             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                             x-transition:leave="transition ease-in duration-150"
                             x-transition:leave-start="opacity-100 scale-100"
                             x-transition:leave-end="opacity-0 scale-95"
                             class="absolute right-0 mt-2 w-96 max-h-[28rem] flex flex-col rounded-2xl liquid-glass overflow-hidden z-50">

                            {{-- Header --}}
                            <div class="flex items-center justify-between px-4 py-3 border-b border-white/10 dark:border-white/5 flex-shrink-0">
                                <div class="flex items-center space-x-2">
                                    <h3 class="text-sm font-semibold text-[var(--c-content)]">Notifications</h3>
                                    <span x-show="unreadCount > 0" x-cloak
                                          x-text="unreadCount"
                                          class="min-w-[20px] h-5 flex items-center justify-center text-[10px] font-bold text-white bg-red-500 rounded-full px-1.5">
                                    </span>
                                </div>
                                <div class="flex items-center space-x-1">
                                    <button @click="markAllRead()" x-show="unreadCount > 0" x-cloak
                                            class="text-xs text-[var(--c-action)] hover:underline font-medium px-2 py-1 rounded-lg hover:bg-white/10 transition-colors">
                                        Mark all read
                                    </button>
                                    <button @click="clearAll()" x-show="notifications.length > 0" x-cloak
                                            class="text-xs text-red-500 dark:text-red-400 hover:underline font-medium px-2 py-1 rounded-lg hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors">
                                        Clear all
                                    </button>
                                </div>
                            </div>

                            {{-- Filter Tabs --}}
                            <div class="flex items-center space-x-1 px-3 py-2 border-b border-gray-100 dark:dark:border-white/12/50 bg-white/5/30 dark:bg-white/5 flex-shrink-0 overflow-x-auto">
                                <button @click="activeFilter = 'all'"
                                        :class="activeFilter === 'all'
                                            ? 'bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400'
                                            : 'text-gray-400 dark:text-gray-400 hover:bg-white/10 dark:hover:bg-gray-700/50'"
                                        class="px-2.5 py-1 text-[11px] font-medium rounded-lg whitespace-nowrap transition-colors">
                                    All
                                </button>
                                <button @click="activeFilter = 'smtp'"
                                        :class="activeFilter === 'smtp'
                                            ? 'bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400'
                                            : 'text-gray-400 dark:text-gray-400 hover:bg-white/10 dark:hover:bg-gray-700/50'"
                                        class="px-2.5 py-1 text-[11px] font-medium rounded-lg whitespace-nowrap transition-colors">
                                    Email
                                </button>
                                <button @click="activeFilter = 'scheduled'"
                                        :class="activeFilter === 'scheduled'
                                            ? 'bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400'
                                            : 'text-gray-400 dark:text-gray-400 hover:bg-white/10 dark:hover:bg-gray-700/50'"
                                        class="px-2.5 py-1 text-[11px] font-medium rounded-lg whitespace-nowrap transition-colors">
                                    Scheduled
                                </button>
                                <button @click="activeFilter = 'reminder'"
                                        :class="activeFilter === 'reminder'
                                            ? 'bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400'
                                            : 'text-gray-400 dark:text-gray-400 hover:bg-white/10 dark:hover:bg-gray-700/50'"
                                        class="px-2.5 py-1 text-[11px] font-medium rounded-lg whitespace-nowrap transition-colors">
                                    Reminders
                                </button>
                                <button @click="activeFilter = 'ai_bot'"
                                        :class="activeFilter === 'ai_bot'
                                            ? 'bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400'
                                            : 'text-gray-400 dark:text-gray-400 hover:bg-white/10 dark:hover:bg-gray-700/50'"
                                        class="px-2.5 py-1 text-[11px] font-medium rounded-lg whitespace-nowrap transition-colors">
                                    AI Bot
                                </button>
                                <button @click="activeFilter = 'system'"
                                        :class="activeFilter === 'system'
                                            ? 'bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400'
                                            : 'text-gray-400 dark:text-gray-400 hover:bg-white/10 dark:hover:bg-gray-700/50'"
                                        class="px-2.5 py-1 text-[11px] font-medium rounded-lg whitespace-nowrap transition-colors">
                                    System
                                </button>
                            </div>

                            {{-- Notification List --}}
                            <div class="flex-1 overflow-y-auto divide-y divide-gray-100 dark:divide-gray-700/50">
                                <template x-if="filteredNotifications.length === 0">
                                    <div class="flex flex-col items-center justify-center py-12 px-4">
                                        <svg class="w-10 h-10 text-gray-300 dark:text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                                        </svg>
                                        <p class="text-sm text-gray-400 dark:text-gray-400">No notifications</p>
                                    </div>
                                </template>
                                <template x-for="noti in filteredNotifications" :key="noti.id">
                                    <div @click="markRead(noti)"
                                         :class="noti.is_read ? 'bg-white/5 dark:bg-white/5' : 'bg-blue-50/50 dark:bg-blue-900/10'"
                                         class="flex items-start space-x-3 px-4 py-3 hover:bg-white/10 dark:hover:bg-gray-700/30 cursor-pointer transition-colors">
                                        <div class="flex-shrink-0 mt-0.5">
                                            <div class="w-8 h-8 rounded-lg flex items-center justify-center"
                                                 :class="noti.type === 'smtp' ? 'bg-blue-100 dark:bg-blue-900/30' :
                                                         noti.type === 'scheduled' ? 'bg-green-100 dark:bg-green-900/30' :
                                                         noti.type === 'reminder' ? 'bg-amber-100 dark:bg-amber-900/30' :
                                                         noti.type === 'ai_bot' ? 'bg-purple-100 dark:bg-purple-900/30' :
                                                         'bg-white/10 dark:bg-gray-700'">
                                                <svg class="w-4 h-4" :class="noti.type_color" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" :d="noti.icon_svg"/>
                                                </svg>
                                            </div>
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <div class="flex items-center justify-between">
                                                <p class="text-xs font-semibold text-white truncate" x-text="noti.title"></p>
                                                <span x-show="!noti.is_read" class="flex-shrink-0 w-2 h-2 rounded-full bg-blue-500 ml-2"></span>
                                            </div>
                                            <p class="text-xs text-gray-400 dark:text-gray-400 mt-0.5 line-clamp-2" x-text="noti.body"></p>
                                            <div class="flex items-center space-x-2 mt-1">
                                                <span class="text-[10px] font-medium px-1.5 py-0.5 rounded-md"
                                                      :class="noti.type === 'smtp' ? 'bg-blue-100 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400' :
                                                              noti.type === 'scheduled' ? 'bg-green-100 dark:bg-green-900/20 text-green-600 dark:text-green-400' :
                                                              noti.type === 'reminder' ? 'bg-amber-100 dark:bg-amber-900/20 text-amber-600 dark:text-amber-400' :
                                                              noti.type === 'ai_bot' ? 'bg-purple-100 dark:bg-purple-900/20 text-purple-600 dark:text-purple-400' :
                                                              'bg-white/10 dark:bg-gray-700 text-gray-300 dark:text-gray-400'"
                                                      x-text="noti.type_label">
                                                </span>
                                                <span class="text-[10px] text-gray-400 dark:text-gray-400" x-text="noti.time_ago"></span>
                                            </div>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>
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
                        <span class="text-sm text-gray-300">{{ session('success') }}</span>
                    </div>
                </div>
            @endif

            @if (session('error'))
                <div class="mb-6 glass-card p-4 border-l-4 border-red-500 dark:border-red-400 animate-fade-in">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-red-500 dark:text-red-400 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span class="text-sm text-gray-300">{{ session('error') }}</span>
                    </div>
                </div>
            @endif

            @if (session('warning'))
                <div class="mb-6 glass-card p-4 border-l-4 border-yellow-500 dark:border-yellow-400 animate-fade-in">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-yellow-500 dark:text-yellow-400 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                        <span class="text-sm text-gray-300">{{ session('warning') }}</span>
                    </div>
                </div>
            @endif

            @if (session('force_2fa_warning'))
                <div class="mb-6 glass-card p-4 border-l-4 border-amber-500 dark:border-amber-400 animate-fade-in">
                    <div class="flex items-center justify-between gap-3">
                        <div class="flex items-center min-w-0">
                            <svg class="w-5 h-5 text-amber-500 dark:text-amber-400 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                            </svg>
                            <span class="text-sm text-gray-300 truncate">{{ session('force_2fa_warning') }}</span>
                        </div>
                        <a href="{{ route('profile.edit') }}" class="text-xs font-semibold text-amber-600 dark:text-amber-400 hover:underline whitespace-nowrap">
                            Set up now ->
                        </a>
                    </div>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    {{-- ★ Notification Bell Alpine Component --}}
    <script>
    function notificationBell() {
        return {
            showPanel: false,
            notifications: [],
            unreadCount: 0,
            activeFilter: 'all',
            userId: {{ (int) auth()->id() }},
            pollInterval: null,
            echoChannel: null,

            filterTabs: [
                { key: 'all', label: 'All' },
                { key: 'smtp', label: 'Email' },
                { key: 'scheduled', label: 'Scheduled' },
                { key: 'reminder', label: 'Reminders' },
                { key: 'ai_bot', label: 'AI Bot' },
                { key: 'system', label: 'System' },
            ],

            get filteredNotifications() {
                if (this.activeFilter === 'all') return this.notifications;
                return this.notifications.filter(n => n.type === this.activeFilter);
            },

            init() {
                this.fetchNotifications();
                this.setupRealtimeNotifications();
                // Poll every 30 seconds
                this.pollInterval = setInterval(() => {
                    this.fetchUnreadCount();
                }, 30000);
            },

            setupRealtimeNotifications() {
                if (!window.Echo || !this.userId) return;

                this.echoChannel = window.Echo.private('notifications.' + this.userId)
                    .listen('NewAuditLog', () => {
                        this.unreadCount++;
                        if (!this.showPanel) {
                            this.fetchUnreadCount();
                        }
                    });
            },

            togglePanel() {
                this.showPanel = !this.showPanel;
                if (this.showPanel) {
                    this.fetchNotifications();
                }
            },

            async fetchNotifications() {
                try {
                    const res = await fetch('/notifications', {
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                        }
                    });
                    const data = await res.json();
                    this.notifications = data.notifications || [];
                    this.unreadCount = data.unread_count || 0;
                } catch (e) {
                    console.warn('Failed to fetch notifications', e);
                }
            },

            async fetchUnreadCount() {
                try {
                    const res = await fetch('/notifications/unread-count', {
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                        }
                    });
                    const data = await res.json();
                    this.unreadCount = data.count || 0;
                } catch (e) {}
            },

            async markRead(noti) {
                if (!noti.is_read) {
                    try {
                        await fetch(`/notifications/${noti.id}/read`, {
                            method: 'PATCH',
                            headers: {
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                                'X-Requested-With': 'XMLHttpRequest',
                            }
                        });
                        noti.is_read = true;
                        this.unreadCount = Math.max(0, this.unreadCount - 1);
                    } catch (e) {}
                }
                if (noti.action_url) {
                    window.location.href = noti.action_url;
                }
            },

            async markAllRead() {
                try {
                    await fetch('/notifications/mark-all-read', {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'X-Requested-With': 'XMLHttpRequest',
                        }
                    });
                    this.notifications.forEach(n => n.is_read = true);
                    this.unreadCount = 0;
                } catch (e) {}
            },

            async clearAll() {
                if (!confirm('Clear all notifications?')) return;
                try {
                    await fetch('/notifications/clear-all', {
                        method: 'DELETE',
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'X-Requested-With': 'XMLHttpRequest',
                        }
                    });
                    this.notifications = [];
                    this.unreadCount = 0;
                } catch (e) {}
            },
        }
    }
    </script>

    @stack('scripts')
</body>
</html>