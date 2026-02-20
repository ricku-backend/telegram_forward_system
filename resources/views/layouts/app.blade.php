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
                <div class="flex items-center space-x-2 flex-shrink-0">
                    {{-- Dark Mode Toggle --}}
                    <button x-data="darkMode" @click="toggle"
                            class="p-2 rounded-xl hover:bg-blue-50/50 dark:hover:bg-blue-900/20">
                        <svg x-show="!dark" class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                        <svg x-show="dark" x-cloak class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                        </svg>
                    </button>

                    {{-- ★ Notification Bell --}}
                    <div x-data="notificationBell()" x-init="init()" class="relative">
                        <button @click="togglePanel()" class="relative p-2 rounded-xl hover:bg-blue-50/50 dark:hover:bg-blue-900/20 transition-colors">
                            <svg class="w-5 h-5 text-gray-600 dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
                             class="absolute right-0 mt-2 w-96 max-h-[28rem] flex flex-col rounded-2xl shadow-2xl shadow-black/20 ring-1 ring-gray-200/50 dark:ring-gray-700/50 bg-white dark:bg-gray-800 overflow-hidden z-50">

                            {{-- Header --}}
                            <div class="flex items-center justify-between px-4 py-3 border-b border-gray-200 dark:border-gray-700 bg-gray-50/50 dark:bg-gray-800/80 flex-shrink-0">
                                <div class="flex items-center space-x-2">
                                    <h3 class="text-sm font-semibold text-gray-900 dark:text-white">Notifications</h3>
                                    <span x-show="unreadCount > 0" x-cloak
                                          x-text="unreadCount"
                                          class="min-w-[20px] h-5 flex items-center justify-center text-[10px] font-bold text-white bg-red-500 rounded-full px-1.5">
                                    </span>
                                </div>
                                <div class="flex items-center space-x-1">
                                    <button @click="markAllRead()" x-show="unreadCount > 0" x-cloak
                                            class="text-xs text-blue-600 dark:text-blue-400 hover:underline font-medium px-2 py-1 rounded-lg hover:bg-blue-50 dark:hover:bg-blue-900/20 transition-colors">
                                        Mark all read
                                    </button>
                                    <button @click="clearAll()" x-show="notifications.length > 0" x-cloak
                                            class="text-xs text-red-500 dark:text-red-400 hover:underline font-medium px-2 py-1 rounded-lg hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors">
                                        Clear all
                                    </button>
                                </div>
                            </div>

                            {{-- Filter Tabs --}}
                            <div class="flex items-center space-x-1 px-3 py-2 border-b border-gray-100 dark:border-gray-700/50 bg-gray-50/30 dark:bg-gray-800/50 flex-shrink-0 overflow-x-auto">
                                <template x-for="tab in filterTabs" :key="tab.key">
                                    <button @click="activeFilter = tab.key"
                                            :class="activeFilter === tab.key
                                                ? 'bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400'
                                                : 'text-gray-500 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700/50'"
                                            class="px-2.5 py-1 text-[11px] font-medium rounded-lg whitespace-nowrap transition-colors"
                                            x-text="tab.label">
                                    </button>
                                </template>
                            </div>

                            {{-- Notification List --}}
                            <div class="flex-1 overflow-y-auto divide-y divide-gray-100 dark:divide-gray-700/50">
                                <template x-if="filteredNotifications.length === 0">
                                    <div class="flex flex-col items-center justify-center py-12 px-4">
                                        <svg class="w-10 h-10 text-gray-300 dark:text-gray-600 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                                        </svg>
                                        <p class="text-sm text-gray-400 dark:text-gray-500">No notifications</p>
                                    </div>
                                </template>
                                <template x-for="noti in filteredNotifications" :key="noti.id">
                                    <div @click="markRead(noti)"
                                         :class="noti.is_read ? 'bg-white dark:bg-gray-800' : 'bg-blue-50/50 dark:bg-blue-900/10'"
                                         class="flex items-start space-x-3 px-4 py-3 hover:bg-gray-50 dark:hover:bg-gray-700/30 cursor-pointer transition-colors">
                                        <div class="flex-shrink-0 mt-0.5">
                                            <div class="w-8 h-8 rounded-lg flex items-center justify-center"
                                                 :class="noti.type === 'smtp' ? 'bg-blue-100 dark:bg-blue-900/30' :
                                                         noti.type === 'scheduled' ? 'bg-green-100 dark:bg-green-900/30' :
                                                         noti.type === 'reminder' ? 'bg-amber-100 dark:bg-amber-900/30' :
                                                         noti.type === 'ai_bot' ? 'bg-purple-100 dark:bg-purple-900/30' :
                                                         'bg-gray-100 dark:bg-gray-700'">
                                                <svg class="w-4 h-4" :class="noti.type_color" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" :d="noti.icon_svg"/>
                                                </svg>
                                            </div>
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <div class="flex items-center justify-between">
                                                <p class="text-xs font-semibold text-gray-900 dark:text-white truncate" x-text="noti.title"></p>
                                                <span x-show="!noti.is_read" class="flex-shrink-0 w-2 h-2 rounded-full bg-blue-500 ml-2"></span>
                                            </div>
                                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5 line-clamp-2" x-text="noti.body"></p>
                                            <div class="flex items-center space-x-2 mt-1">
                                                <span class="text-[10px] font-medium px-1.5 py-0.5 rounded-md"
                                                      :class="noti.type === 'smtp' ? 'bg-blue-100 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400' :
                                                              noti.type === 'scheduled' ? 'bg-green-100 dark:bg-green-900/20 text-green-600 dark:text-green-400' :
                                                              noti.type === 'reminder' ? 'bg-amber-100 dark:bg-amber-900/20 text-amber-600 dark:text-amber-400' :
                                                              noti.type === 'ai_bot' ? 'bg-purple-100 dark:bg-purple-900/20 text-purple-600 dark:text-purple-400' :
                                                              'bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-400'"
                                                      x-text="noti.type_label">
                                                </span>
                                                <span class="text-[10px] text-gray-400 dark:text-gray-500" x-text="noti.time_ago"></span>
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

    {{-- ★ Notification Bell Alpine Component --}}
    <script>
    function notificationBell() {
        return {
            showPanel: false,
            notifications: [],
            unreadCount: 0,
            activeFilter: 'all',
            pollInterval: null,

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
                // Poll every 30 seconds
                this.pollInterval = setInterval(() => {
                    this.fetchUnreadCount();
                }, 30000);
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