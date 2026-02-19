<!-- Sidebar -->
<aside id="app-sidebar"
       x-data
       class="fixed inset-y-0 left-0 z-50 sidebar-glass flex flex-col overflow-hidden"
       x-effect="
          if (window.innerWidth >= 1024) {
              $el.style.width = $store.sidebar.collapsed ? '5rem' : '16rem';
              $el.style.transform = 'translateX(0)';
          } else {
              $el.style.width = '16rem';
              $el.style.transform = $store.sidebar.open ? 'translateX(0)' : 'translateX(-100%)';
          }
       ">

    <!-- Logo Section -->
    <div class="flex items-center h-20 border-b border-blue-200/30 dark:border-blue-500/20 overflow-hidden flex-shrink-0">
        <a href="{{ route('dashboard') }}" class="sidebar-logo-wrapper flex items-center min-w-0 w-full px-6"
           :class="$store.sidebar.collapsed ? 'justify-center !px-0' : ''">
            <x-site-logo size="md" />
            <span class="sidebar-label text-lg font-bold bg-gradient-to-r from-blue-600 via-blue-700 to-cyan-600 dark:from-blue-400 dark:via-blue-500 dark:to-cyan-400 bg-clip-text text-transparent ml-3 whitespace-nowrap"
                  :class="$store.sidebar.collapsed ? 'opacity-0 w-0 !ml-0 overflow-hidden absolute' : 'opacity-100'">
                {{ site_name() }}
            </span>
        </a>
    </div>

    <!-- Collapse Toggle -->
    <div class="hidden lg:flex items-center justify-center py-2 border-b border-blue-200/30 dark:border-blue-500/20 flex-shrink-0">
        <button @click="$store.sidebar.collapsed = !$store.sidebar.collapsed; localStorage.setItem('sidebarCollapsed', $store.sidebar.collapsed); document.documentElement.classList.toggle('sidebar-is-collapsed', $store.sidebar.collapsed)"
                class="flex items-center justify-center w-8 h-8 rounded-lg text-gray-500 dark:text-gray-400 hover:text-blue-600 dark:hover:text-blue-400 hover:bg-blue-50/50 dark:hover:bg-blue-900/20 transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
        </button>
    </div>

    <!-- Mobile Close -->
    <button @click="$store.sidebar.open = false"
            class="lg:hidden absolute right-3 top-6 p-1 text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200 z-10">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
        </svg>
    </button>

    <!-- Navigation -->
    <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto overflow-x-hidden">
                @php
            $navItems = [
                ['route' => 'dashboard', 'routeIs' => 'dashboard', 'label' => 'Dashboard', 'permission' => 'view_dashboard', 'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'],
                ['route' => 'companies.index', 'routeIs' => 'companies.*', 'label' => 'Companies', 'permission' => 'manage_companies', 'icon' => 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4'],
                ['route' => 'bots.index', 'routeIs' => 'bots.*', 'label' => 'Bots', 'permission' => 'view_bots', 'icon' => 'M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z'],
                ['route' => 'groups.index', 'routeIs' => 'groups.*', 'label' => 'Groups', 'permission' => 'view_groups', 'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z'],
                ['route' => 'chat-lookup.index', 'routeIs' => 'chat-lookup.*', 'label' => 'Chat Lookup', 'permission' => 'view_bots', 'icon' => 'M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z'],
                ['route' => 'keywords.index', 'routeIs' => 'keywords.*', 'label' => 'Keywords', 'permission' => 'view_keywords', 'icon' => 'M7 20l4-16m2 16l4-16M6 9h14M4 15h14'],
                ['route' => 'scheduled.index', 'routeIs' => 'scheduled.*', 'label' => 'Scheduled', 'permission' => 'view_scheduled', 'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'],
                ['route' => 'audit.index', 'routeIs' => 'audit.*', 'label' => 'Audit Logs', 'permission' => 'view_audit_logs', 'icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'],
                ['route' => 'users.index', 'routeIs' => 'users.*', 'label' => 'Users', 'permission' => 'manage_users', 'icon' => 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z'],
                ['route' => 'permissions.index', 'routeIs' => 'permissions.*', 'label' => 'Permissions', 'permission' => 'manage_permissions', 'icon' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z'],
                ['route' => 'settings.landing', 'routeIs' => 'settings.landing*', 'label' => 'Landing Page', 'permission' => 'manage_settings', 'icon' => 'M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z'],
                ['route' => 'settings.index', 'routeIs' => 'settings.index', 'label' => 'Settings', 'permission' => 'manage_settings', 'icon' => 'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z M15 12a3 3 0 11-6 0 3 3 0 016 0z'],
            ];
        @endphp

        @foreach($navItems as $item)
            @if(auth()->user()->isSuperAdmin() || auth()->user()->can($item['permission']))
            <a href="{{ route($item['route']) }}"
               class="sidebar-nav-item group relative flex items-center text-sm font-medium rounded-xl
                      {{ request()->routeIs($item['routeIs'])
                          ? 'bg-gradient-to-r from-blue-500 via-blue-600 to-cyan-500 dark:from-blue-600 dark:via-blue-700 dark:to-cyan-600 text-white shadow-lg shadow-blue-500/30'
                          : 'text-gray-700 dark:text-gray-300 hover:bg-blue-50/50 dark:hover:bg-blue-900/20' }}
                      px-4 py-3"
               :class="$store.sidebar.collapsed ? 'justify-center !p-3' : ''">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $item['icon'] }}"/>
                </svg>
                <span class="sidebar-label ml-3 truncate whitespace-nowrap"
                      :class="$store.sidebar.collapsed ? 'opacity-0 w-0 !ml-0 overflow-hidden absolute' : 'opacity-100'">{{ $item['label'] }}</span>

                <div x-show="$store.sidebar.collapsed" x-cloak
                     class="absolute left-full ml-3 px-3 py-2 bg-gray-900 dark:bg-gray-700 text-white text-sm rounded-lg whitespace-nowrap opacity-0 invisible group-hover:opacity-100 group-hover:visible pointer-events-none z-[60]">
                    {{ $item['label'] }}
                    <div class="absolute right-full top-1/2 -translate-y-1/2 border-4 border-transparent border-r-gray-900 dark:border-r-gray-700"></div>
                </div>
            </a>
            @endif
        @endforeach
    </nav>

    <!-- User Profile — NOW WITH AVATAR -->
    <div class="p-3 border-t border-blue-200/30 dark:border-blue-500/20 flex-shrink-0">
        <div x-data="{ open: false }" class="relative">
            <button @click="open = !open"
                    class="sidebar-user-btn group flex items-center w-full text-sm font-medium rounded-xl hover:bg-blue-50/50 dark:hover:bg-blue-900/20 overflow-hidden px-4 py-3"
                    :class="$store.sidebar.collapsed ? 'justify-center !p-3' : ''">

                {{-- Avatar component replaces the old initial circle --}}
                <x-user-avatar :user="auth()->user()" size="md" />

                <div class="sidebar-user-details flex-1 text-left min-w-0 ml-3 whitespace-nowrap"
                     :class="$store.sidebar.collapsed ? 'opacity-0 w-0 !ml-0 overflow-hidden absolute' : 'opacity-100'">
                    <p class="font-medium text-gray-900 dark:text-white truncate text-sm">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-gray-500 dark:text-gray-400 truncate">{{ auth()->user()->email }}</p>
                </div>
                <svg class="sidebar-chevron w-4 h-4 text-gray-500 ml-2 flex-shrink-0"
                     :class="$store.sidebar.collapsed ? 'opacity-0 w-0 !ml-0 overflow-hidden absolute' : 'opacity-100'"
                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                </svg>

                <div x-show="$store.sidebar.collapsed" x-cloak
                     class="absolute left-full ml-3 px-3 py-2 bg-gray-900 dark:bg-gray-700 text-white text-sm rounded-lg whitespace-nowrap opacity-0 invisible group-hover:opacity-100 group-hover:visible pointer-events-none z-[60]">
                    {{ auth()->user()->name }}
                    <div class="absolute right-full top-1/2 -translate-y-1/2 border-4 border-transparent border-r-gray-900 dark:border-r-gray-700"></div>
                </div>
            </button>

            <div x-show="open" @click.away="open = false" x-cloak
                 x-transition
                 class="absolute bottom-full left-0 w-full mb-2 glass-card overflow-hidden z-[60]">
                <a href="{{ route('profile.edit') }}" class="flex items-center px-4 py-2.5 text-sm text-gray-700 dark:text-gray-300 hover:bg-blue-50/50 dark:hover:bg-blue-900/20">
                    <svg class="w-4 h-4 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    <span class="whitespace-nowrap">Profile Settings</span>
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex items-center w-full px-4 py-2.5 text-sm text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/20">
                        <svg class="w-4 h-4 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                        <span class="whitespace-nowrap">Logout</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</aside>

<!-- Mobile Overlay -->
<div x-data
     x-show="$store.sidebar.open"
     @click="$store.sidebar.open = false"
     x-cloak
     class="fixed inset-0 z-40 bg-black/50 backdrop-blur-sm lg:hidden"
     x-transition:enter="transition-opacity ease-linear duration-300"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition-opacity ease-linear duration-300"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0">
</div>