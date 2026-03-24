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
    <div class="flex items-center h-20 border-b border-white/10 dark:border-white/5 overflow-hidden flex-shrink-0">
        <a href="{{ route('dashboard') }}" class="sidebar-logo-wrapper flex items-center min-w-0 w-full px-6"
           :class="$store.sidebar.collapsed ? 'justify-center !px-0' : ''">
            <x-site-logo size="md" />
            <span class="sidebar-label text-lg font-bold text-[var(--c-action)] ml-3 whitespace-nowrap"
                  :class="$store.sidebar.collapsed ? 'opacity-0 w-0 !ml-0 overflow-hidden absolute' : 'opacity-100'">
                {{ site_name() }}
            </span>
        </a>
    </div>

    <!-- Collapse Toggle -->
    <div class="hidden lg:flex items-center justify-center py-2 border-b border-white/10 dark:border-white/5 flex-shrink-0">
        <button @click="$store.sidebar.collapsed = !$store.sidebar.collapsed; localStorage.setItem('sidebarCollapsed', $store.sidebar.collapsed); document.documentElement.classList.toggle('sidebar-is-collapsed', $store.sidebar.collapsed)"
                class="flex items-center justify-center w-8 h-8 rounded-lg text-[var(--c-content-secondary)] hover:text-[var(--c-action)] hover:bg-white/5 transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
        </button>
    </div>

    <!-- Mobile Close -->
    <button @click="$store.sidebar.open = false"
            class="lg:hidden absolute right-3 top-6 p-1 text-[var(--c-content-secondary)] hover:text-[var(--c-content)] z-10">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
        </svg>
    </button>

    <!-- Navigation -->
    <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto overflow-x-hidden">
        @php
            $navItems = [
                'dashboard' => ['route' => 'dashboard', 'routeIs' => 'dashboard', 'label' => 'Dashboard', 'permission' => 'view_dashboard', 'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'],
                'companies' => ['route' => 'companies.index', 'routeIs' => 'companies.*', 'label' => 'Companies', 'permission' => 'manage_companies', 'icon' => 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4'],
                'bots' => ['route' => 'bots.index', 'routeIs' => 'bots.*', 'label' => 'Bots', 'permission' => 'view_bots', 'icon' => 'M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z'],
                'groups' => ['route' => 'groups.index', 'routeIs' => 'groups.*', 'label' => 'Groups', 'permission' => 'view_groups', 'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z'],
                'channels' => ['route' => 'channels.index', 'routeIs' => 'channels.*', 'label' => 'Channels', 'permission' => 'view_groups', 'icon' => 'M5 5a2 2 0 012-2h7a2 2 0 012 2v2h2a2 2 0 012 2v8a2 2 0 01-2 2h-2v2a2 2 0 01-2 2H7a2 2 0 01-2-2v-2H3a2 2 0 01-2-2V9a2 2 0 012-2h2V5zm2 0v2h7V5H7zm-2 6H3v8h2v-8zm2 10h7v-2H7v2zm9-2h2v-8h-2v8z'],
                'chat_lookup' => ['route' => 'chat-lookup.index', 'routeIs' => 'chat-lookup.*', 'label' => 'Chat Lookup', 'permission' => 'view_bots', 'icon' => 'M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z'],
                'keywords' => ['route' => 'keywords.index', 'routeIs' => 'keywords.*', 'label' => 'Keywords', 'permission' => 'view_keywords', 'icon' => 'M7 20l4-16m2 16l4-16M6 9h14M4 15h14'],
                'scheduled' => ['route' => 'scheduled.index', 'routeIs' => 'scheduled.*', 'label' => 'Scheduled', 'permission' => 'view_scheduled', 'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'],
                'users' => ['route' => 'users.index', 'routeIs' => 'users.*', 'label' => 'Users', 'permission' => 'manage_users', 'icon' => 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z'],
                'permissions' => ['route' => 'permissions.index', 'routeIs' => 'permissions.*', 'label' => 'Permissions', 'permission' => 'manage_permissions', 'icon' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z'],
                'plans' => ['route' => 'plans.index', 'routeIs' => 'plans.*', 'label' => 'Plans', 'permission' => 'manage_settings', 'icon' => 'M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z'],
                'subscribers' => ['route' => 'subscribers.index', 'routeIs' => 'subscribers.*', 'label' => 'Subscribers', 'permission' => 'manage_settings', 'icon' => 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z'],
                'landing_page' => ['route' => 'settings.landing', 'routeIs' => 'settings.landing*', 'label' => 'Landing Page', 'permission' => 'manage_settings', 'icon' => 'M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z'],
                'app_settings' => ['route' => 'admin.settings', 'routeIs' => 'admin.settings*', 'label' => 'App Settings', 'permission' => 'manage_settings', 'icon' => 'M4 6h16M4 12h16M4 18h16'],
                'settings' => ['route' => 'settings.index', 'routeIs' => 'settings.index', 'label' => 'Settings', 'permission' => 'manage_settings', 'icon' => 'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z M15 12a3 3 0 11-6 0 3 3 0 016 0z'],
            ];

            $sections = [
                'MAIN' => ['dashboard'],
                'TELEGRAM' => ['bots', 'groups', 'channels', 'chat_lookup'],
                'AUTOMATION' => ['keywords', 'scheduled'],
                'AI' => [],
                'BUSINESS' => ['companies', 'plans', 'subscribers'],
                'REPORTS' => [],
                'SYSTEM' => ['users', 'permissions', 'landing_page', 'app_settings', 'settings'],
            ];
        @endphp

        @foreach($sections as $sectionLabel => $sectionItems)
            <div class="pt-2 pb-1 px-2" :class="$store.sidebar.collapsed ? 'hidden' : ''">
                @if(!$loop->first)
                    <div class="border-t border-white/10 dark:border-white/5"></div>
                @endif
                <p class="text-[10px] uppercase font-bold text-[var(--c-content-secondary)] tracking-wider mt-2">{{ $sectionLabel }}</p>
            </div>

            @foreach($sectionItems as $itemKey)
                @php
                    $item = $navItems[$itemKey] ?? null;
                @endphp
                @if($item
                    && (auth()->user()->isSuperAdmin() || auth()->user()->can($item['permission']))
                    && ($itemKey !== 'app_settings' || auth()->user()->isSuperAdmin()))
                    <a href="{{ route($item['route']) }}"
                       class="sidebar-nav-item group relative flex items-center text-sm font-medium rounded-xl
                              {{ request()->routeIs($item['routeIs'])
                                  ? 'nav-active-glass font-semibold'
                                  : 'nav-hover-glass text-[var(--c-content-secondary)] hover:text-[var(--c-content)]' }}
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

            @if($sectionLabel === 'AUTOMATION')
                <div x-data="{ open: {{ request()->routeIs('reminder-bot.*') ? 'true' : 'false' }} }">
                    <button @click="open = !open"
                            class="sidebar-nav-item group relative flex items-center w-full text-sm font-medium rounded-xl px-4 py-3
                                   {{ request()->routeIs('reminder-bot.*')
                                       ? 'nav-active-glass font-semibold'
                                       : 'nav-hover-glass text-[var(--c-content-secondary)] hover:text-[var(--c-content)]' }}"
                            :class="$store.sidebar.collapsed ? 'justify-center !p-3' : ''">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                        </svg>
                        <span class="sidebar-label ml-3 truncate whitespace-nowrap"
                              :class="$store.sidebar.collapsed ? 'opacity-0 w-0 !ml-0 overflow-hidden absolute' : 'opacity-100'">Reminder Bot</span>
                        <svg class="sidebar-chevron w-4 h-4 ml-auto flex-shrink-0 transition-transform duration-200"
                             :class="[open ? 'rotate-180' : '', $store.sidebar.collapsed ? 'opacity-0 w-0 !ml-0 overflow-hidden absolute' : 'opacity-100']"
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>

                        <div x-show="$store.sidebar.collapsed" x-cloak
                             class="absolute left-full ml-3 px-3 py-2 bg-gray-900 dark:bg-gray-700 text-white text-sm rounded-lg whitespace-nowrap opacity-0 invisible group-hover:opacity-100 group-hover:visible pointer-events-none z-[60]">
                            Reminder Bot
                            <div class="absolute right-full top-1/2 -translate-y-1/2 border-4 border-transparent border-r-gray-900 dark:border-r-gray-700"></div>
                        </div>
                    </button>

                    <div x-show="open && !$store.sidebar.collapsed" x-cloak x-collapse class="ml-4 mt-1 space-y-0.5">
                        @php
                            $reminderSubItems = [
                                ['route' => 'reminder-bot.index', 'routeIs' => 'reminder-bot.index', 'label' => 'Overview', 'icon' => 'M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z'],
                                ['route' => 'reminder-bot.reminders.index', 'routeIs' => 'reminder-bot.reminders.*', 'label' => 'Reminders', 'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4'],
                                ['route' => 'reminder-bot.logs.index', 'routeIs' => 'reminder-bot.logs.*', 'label' => 'Logs', 'icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'],
                            ];
                        @endphp

                        @foreach($reminderSubItems as $sub)
                            <a href="{{ route($sub['route']) }}"
                               class="group relative flex items-center text-[13px] font-medium rounded-lg px-3 py-2
                                      {{ request()->routeIs($sub['routeIs'])
                                          ? 'nav-active-glass'
                                          : 'nav-hover-glass text-[var(--c-content-secondary)]' }}">
                                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $sub['icon'] }}"/>
                                </svg>
                                <span class="ml-2.5 truncate">{{ $sub['label'] }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            @if($sectionLabel === 'AI')
                <div x-data="{ open: {{ request()->routeIs('ai-bot.*') ? 'true' : 'false' }} }">
                    <button @click="open = !open"
                            class="sidebar-nav-item group relative flex items-center w-full text-sm font-medium rounded-xl px-4 py-3
                                   {{ request()->routeIs('ai-bot.*')
                                       ? 'nav-active-glass font-semibold'
                                       : 'nav-hover-glass text-[var(--c-content-secondary)] hover:text-[var(--c-content)]' }}"
                            :class="$store.sidebar.collapsed ? 'justify-center !p-3' : ''">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                        </svg>
                        <span class="sidebar-label ml-3 truncate whitespace-nowrap"
                              :class="$store.sidebar.collapsed ? 'opacity-0 w-0 !ml-0 overflow-hidden absolute' : 'opacity-100'">AI Bot</span>
                        <svg class="sidebar-chevron w-4 h-4 ml-auto flex-shrink-0 transition-transform duration-200"
                             :class="[open ? 'rotate-180' : '', $store.sidebar.collapsed ? 'opacity-0 w-0 !ml-0 overflow-hidden absolute' : 'opacity-100']"
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>

                        <div x-show="$store.sidebar.collapsed" x-cloak
                             class="absolute left-full ml-3 px-3 py-2 bg-gray-900 dark:bg-gray-700 text-white text-sm rounded-lg whitespace-nowrap opacity-0 invisible group-hover:opacity-100 group-hover:visible pointer-events-none z-[60]">
                            AI Bot
                            <div class="absolute right-full top-1/2 -translate-y-1/2 border-4 border-transparent border-r-gray-900 dark:border-r-gray-700"></div>
                        </div>
                    </button>

                    <div x-show="open && !$store.sidebar.collapsed" x-cloak x-collapse class="ml-4 mt-1 space-y-0.5">
                        @php
                            $aiBotSubItems = [
                                ['route' => 'ai-bot.index', 'routeIs' => 'ai-bot.index', 'label' => 'Overview', 'icon' => 'M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z'],
                                ['route' => 'ai-bot.keywords.index', 'routeIs' => 'ai-bot.keywords.*', 'label' => 'Keywords', 'icon' => 'M7 20l4-16m2 16l4-16M6 9h14M4 15h14'],
                                ['route' => 'ai-bot.logs.index', 'routeIs' => 'ai-bot.logs.*', 'label' => 'Logs', 'icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'],
                            ];
                        @endphp

                        @foreach($aiBotSubItems as $sub)
                            <a href="{{ route($sub['route']) }}"
                               class="group relative flex items-center text-[13px] font-medium rounded-lg px-3 py-2
                                      {{ request()->routeIs($sub['routeIs'])
                                          ? 'nav-active-glass'
                                          : 'nav-hover-glass text-[var(--c-content-secondary)]' }}">
                                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $sub['icon'] }}"/>
                                </svg>
                                <span class="ml-2.5 truncate">{{ $sub['label'] }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            @if($sectionLabel === 'REPORTS' && (auth()->user()->isSuperAdmin() || auth()->user()->can('view_audit_logs') || auth()->user()->can('view_groups')))
                <div x-data="{ open: {{ request()->routeIs('audit.*') || request()->routeIs('channels.audit*') || request()->routeIs('channels.show') ? 'true' : 'false' }} }">
                    <button @click="open = !open"
                            class="sidebar-nav-item group relative flex items-center w-full text-sm font-medium rounded-xl px-4 py-3
                                   {{ request()->routeIs('audit.*') || request()->routeIs('channels.audit*')
                                       ? 'nav-active-glass font-semibold'
                                       : 'nav-hover-glass text-[var(--c-content-secondary)] hover:text-[var(--c-content)]' }}"
                            :class="$store.sidebar.collapsed ? 'justify-center !p-3' : ''">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        <span class="sidebar-label ml-3 truncate whitespace-nowrap"
                              :class="$store.sidebar.collapsed ? 'opacity-0 w-0 !ml-0 overflow-hidden absolute' : 'opacity-100'">Audit Logs</span>
                        <svg class="sidebar-chevron w-4 h-4 ml-auto flex-shrink-0 transition-transform duration-200"
                             :class="[open ? 'rotate-180' : '', $store.sidebar.collapsed ? 'opacity-0 w-0 !ml-0 overflow-hidden absolute' : 'opacity-100']"
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>

                        <div x-show="$store.sidebar.collapsed" x-cloak
                             class="absolute left-full ml-3 px-3 py-2 bg-gray-900 dark:bg-gray-700 text-white text-sm rounded-lg whitespace-nowrap opacity-0 invisible group-hover:opacity-100 group-hover:visible pointer-events-none z-[60]">
                            Audit Logs
                            <div class="absolute right-full top-1/2 -translate-y-1/2 border-4 border-transparent border-r-gray-900 dark:border-r-gray-700"></div>
                        </div>
                    </button>

                    <div x-show="open && !$store.sidebar.collapsed" x-cloak x-collapse class="ml-4 mt-1 space-y-0.5">
                        @if(auth()->user()->isSuperAdmin() || auth()->user()->can('view_audit_logs'))
                            <a href="{{ route('audit.index') }}"
                               class="group relative flex items-center text-[13px] font-medium rounded-lg px-3 py-2
                                      {{ request()->routeIs('audit.*')
                                          ? 'nav-active-glass'
                                          : 'nav-hover-glass text-[var(--c-content-secondary)]' }}">
                                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7h18M3 12h18M3 17h18"/>
                                </svg>
                                <span class="ml-2.5 truncate">Forward Logs</span>
                            </a>
                        @endif

                        @if(auth()->user()->isSuperAdmin() || auth()->user()->can('view_groups'))
                            <a href="{{ route('channels.audit.global') }}"
                               class="group relative flex items-center text-[13px] font-medium rounded-lg px-3 py-2
                                      {{ request()->routeIs('channels.audit*')
                                          ? 'nav-active-glass'
                                          : 'nav-hover-glass text-[var(--c-content-secondary)]' }}">
                                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5h16M4 12h16M4 19h16"/>
                                </svg>
                                <span class="ml-2.5 truncate">Channel Logs</span>
                            </a>
                        @endif
                    </div>
                </div>
            @endif
        @endforeach
    </nav>

    <!-- ★ Notification Settings Toggle — ALL USERS -->
    <div class="px-3 pb-2 flex-shrink-0" x-data="sidebarNotiSettings()" x-init="loadSettings()"
         :class="$store.sidebar.collapsed ? '!px-1.5' : ''">
        <div class="relative">
            <button @click="open = !open"
                    class="sidebar-nav-item group relative flex items-center w-full text-sm font-medium rounded-xl px-4 py-3
                           bg-gradient-to-r from-cyan-500/10 to-blue-500/10 dark:from-cyan-500/5 dark:to-blue-500/5
                           ring-1 ring-cyan-300/40 dark:ring-cyan-500/20
                           text-cyan-700 dark:text-cyan-400
                           hover:from-cyan-500/20 hover:to-blue-500/20 dark:hover:from-cyan-500/10 dark:hover:to-blue-500/10
                           transition-all duration-200"
                    :class="$store.sidebar.collapsed ? 'justify-center !p-3' : ''">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                </svg>
                <span class="sidebar-label ml-3 truncate whitespace-nowrap"
                      :class="$store.sidebar.collapsed ? 'opacity-0 w-0 !ml-0 overflow-hidden absolute' : 'opacity-100'">
                    Notifications
                </span>
                <svg class="sidebar-chevron w-4 h-4 ml-auto flex-shrink-0 transition-transform duration-200"
                     :class="[open ? 'rotate-180' : '', $store.sidebar.collapsed ? 'opacity-0 w-0 !ml-0 overflow-hidden absolute' : 'opacity-100']"
                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                </svg>

                <div x-show="$store.sidebar.collapsed" x-cloak
                     class="absolute left-full ml-3 px-3 py-2 bg-gray-900 dark:bg-gray-700 text-white text-sm rounded-lg whitespace-nowrap opacity-0 invisible group-hover:opacity-100 group-hover:visible pointer-events-none z-[60]">
                    Notification Settings
                    <div class="absolute right-full top-1/2 -translate-y-1/2 border-4 border-transparent border-r-gray-900 dark:border-r-gray-700"></div>
                </div>
            </button>

            {{-- Dropdown panel --}}
            <div x-show="open && !$store.sidebar.collapsed" x-cloak x-transition
                 @click.away="open = false"
                 class="absolute bottom-full left-0 w-full mb-2 glass-card overflow-hidden z-[60] p-3 space-y-2">

                <p class="text-[10px] uppercase font-bold text-gray-400 dark:text-gray-400 tracking-wider px-1">Notification Channels</p>

                {{-- Master Toggle --}}
                <label class="flex items-center justify-between px-2 py-1.5 rounded-lg hover:bg-white/10 dark:hover:bg-gray-700/30 cursor-pointer transition-colors">
                    <span class="text-xs font-medium text-gray-300">All Notifications</span>
                    <div class="relative">
                        <input type="checkbox" class="sr-only peer" :checked="settings.notifications_enabled" @change="toggleSetting('notifications_enabled', $event.target.checked)">
                        <div class="w-9 h-5 bg-gray-200 rounded-full peer dark:bg-gray-600 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:left-[2px] after:bg-white/5 after:border-white/15 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-cyan-500"></div>
                    </div>
                </label>

                <div class="border-t border-white/10 dark:dark:border-white/12 my-1"></div>

                {{-- SMTP Email --}}
                <label class="flex items-center justify-between px-2 py-1.5 rounded-lg hover:bg-white/10 dark:hover:bg-gray-700/30 cursor-pointer transition-colors"
                       :class="!settings.notifications_enabled ? 'opacity-40 pointer-events-none' : ''">
                    <div class="flex items-center space-x-2">
                        <svg class="w-3.5 h-3.5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        <span class="text-xs text-gray-300 dark:text-gray-400">SMTP Email</span>
                    </div>
                    <div class="relative">
                        <input type="checkbox" class="sr-only peer" :checked="settings.smtp_notifications" @change="toggleSetting('smtp_notifications', $event.target.checked)">
                        <div class="w-9 h-5 bg-gray-200 rounded-full peer dark:bg-gray-600 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:left-[2px] after:bg-white/5 after:border-white/15 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-blue-500"></div>
                    </div>
                </label>

                {{-- Scheduled Message --}}
                <label class="flex items-center justify-between px-2 py-1.5 rounded-lg hover:bg-white/10 dark:hover:bg-gray-700/30 cursor-pointer transition-colors"
                       :class="!settings.notifications_enabled ? 'opacity-40 pointer-events-none' : ''">
                    <div class="flex items-center space-x-2">
                        <svg class="w-3.5 h-3.5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span class="text-xs text-gray-300 dark:text-gray-400">Scheduled Msg</span>
                    </div>
                    <div class="relative">
                        <input type="checkbox" class="sr-only peer" :checked="settings.schedule_notifications" @change="toggleSetting('schedule_notifications', $event.target.checked)">
                        <div class="w-9 h-5 bg-gray-200 rounded-full peer dark:bg-gray-600 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:left-[2px] after:bg-white/5 after:border-white/15 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-green-500"></div>
                    </div>
                </label>

                {{-- Reminders --}}
                <label class="flex items-center justify-between px-2 py-1.5 rounded-lg hover:bg-white/10 dark:hover:bg-gray-700/30 cursor-pointer transition-colors"
                       :class="!settings.notifications_enabled ? 'opacity-40 pointer-events-none' : ''">
                    <div class="flex items-center space-x-2">
                        <svg class="w-3.5 h-3.5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                        <span class="text-xs text-gray-300 dark:text-gray-400">Reminders</span>
                    </div>
                    <div class="relative">
                        <input type="checkbox" class="sr-only peer" :checked="settings.reminder_notifications" @change="toggleSetting('reminder_notifications', $event.target.checked)">
                        <div class="w-9 h-5 bg-gray-200 rounded-full peer dark:bg-gray-600 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:left-[2px] after:bg-white/5 after:border-white/15 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-amber-500"></div>
                    </div>
                </label>

                {{-- AI Bot --}}
                <label class="flex items-center justify-between px-2 py-1.5 rounded-lg hover:bg-white/10 dark:hover:bg-gray-700/30 cursor-pointer transition-colors"
                       :class="!settings.notifications_enabled ? 'opacity-40 pointer-events-none' : ''">
                    <div class="flex items-center space-x-2">
                        <svg class="w-3.5 h-3.5 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/></svg>
                        <span class="text-xs text-gray-300 dark:text-gray-400">AI Bot</span>
                    </div>
                    <div class="relative">
                        <input type="checkbox" class="sr-only peer" :checked="settings.ai_bot_notifications" @change="toggleSetting('ai_bot_notifications', $event.target.checked)">
                        <div class="w-9 h-5 bg-gray-200 rounded-full peer dark:bg-gray-600 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:left-[2px] after:bg-white/5 after:border-white/15 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-purple-500"></div>
                    </div>
                </label>

                <p class="text-[10px] text-gray-400 dark:text-gray-400 px-1 pt-1">AI Bot — coming soon.</p>
            </div>
        </div>
    </div>

    <script>
    function sidebarNotiSettings() {
        return {
            open: false,
            settings: {
                notifications_enabled: true,
                smtp_notifications: true,
                schedule_notifications: true,
                reminder_notifications: true,
                ai_bot_notifications: false,
            },

            async loadSettings() {
                try {
                    const res = await fetch('/notifications/settings', {
                        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                    });
                    if (res.ok) {
                        const data = await res.json();
                        this.settings = {
                            notifications_enabled: !!data.notifications_enabled,
                            smtp_notifications: !!data.smtp_notifications,
                            schedule_notifications: !!data.schedule_notifications,
                            reminder_notifications: !!data.reminder_notifications,
                            ai_bot_notifications: !!data.ai_bot_notifications,
                        };
                    }
                } catch (e) { console.warn('Failed to load notification settings', e); }
            },

            async toggleSetting(key, value) {
                this.settings[key] = value;
                try {
                    await fetch('/notifications/settings', {
                        method: 'PATCH',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'X-Requested-With': 'XMLHttpRequest',
                        },
                        body: JSON.stringify(this.settings),
                    });
                } catch (e) {
                    this.settings[key] = !value;
                    console.warn('Failed to save notification settings', e);
                }
            }
        }
    }
    </script>

       <!-- ★ Subscription Plan Badge (for company users, not super_admin) -->
    @if(auth()->user()->company_id && !auth()->user()->isSuperAdmin())
    @php
        $currentSub = auth()->user()->company?->subscriptions()?->where('status', 'active')->latest()->first();
        $currentPlan = $currentSub?->plan;
    @endphp
    <div class="px-3 pb-2 flex-shrink-0"
         :class="$store.sidebar.collapsed ? '!px-1.5' : ''">
        <a href="{{ route('plans.index') }}"
           class="sidebar-nav-item group relative flex items-center text-sm font-medium rounded-xl px-4 py-3
                  bg-gradient-to-r from-amber-500/10 to-orange-500/10 dark:from-amber-500/5 dark:to-orange-500/5
                  ring-1 ring-amber-300/40 dark:ring-amber-500/20
                  text-amber-700 dark:text-amber-400
                  hover:from-amber-500/20 hover:to-orange-500/20 dark:hover:from-amber-500/10 dark:hover:to-orange-500/10
                  transition-all duration-200"
           :class="$store.sidebar.collapsed ? 'justify-center !p-3' : ''">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>
            </svg>
            <span class="sidebar-label ml-3 truncate whitespace-nowrap"
                  :class="$store.sidebar.collapsed ? 'opacity-0 w-0 !ml-0 overflow-hidden absolute' : 'opacity-100'">
                {{ $currentPlan ? $currentPlan->name : 'Free' }} Plan
            </span>

            <div x-show="$store.sidebar.collapsed" x-cloak
                 class="absolute left-full ml-3 px-3 py-2 bg-gray-900 dark:bg-gray-700 text-white text-sm rounded-lg whitespace-nowrap opacity-0 invisible group-hover:opacity-100 group-hover:visible pointer-events-none z-[60]">
                {{ $currentPlan ? $currentPlan->name : 'Free' }} Plan — Upgrade
                <div class="absolute right-full top-1/2 -translate-y-1/2 border-4 border-transparent border-r-gray-900 dark:border-r-gray-700"></div>
            </div>
        </a>
    </div>
    @endif

    <!-- User Profile -->
    <div class="p-3 border-t border-white/10 dark:border-white/5 flex-shrink-0">
        <div x-data="{ open: false }" class="relative">
            <button @click="open = !open"
                    class="sidebar-user-btn group flex items-center w-full text-sm font-medium rounded-xl hover:bg-white/5 overflow-hidden px-4 py-3"
                    :class="$store.sidebar.collapsed ? 'justify-center !p-3' : ''">

                <x-user-avatar :user="auth()->user()" size="md" />

                <div class="sidebar-user-details flex-1 text-left min-w-0 ml-3 whitespace-nowrap"
                     :class="$store.sidebar.collapsed ? 'opacity-0 w-0 !ml-0 overflow-hidden absolute' : 'opacity-100'">
                    <p class="font-medium text-[var(--c-content)] truncate text-sm">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-[var(--c-content-secondary)] truncate">{{ auth()->user()->email }}</p>
                </div>
                <svg class="sidebar-chevron w-4 h-4 text-gray-400 ml-2 flex-shrink-0"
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
                <a href="{{ route('profile.edit') }}" class="flex items-center px-4 py-2.5 text-sm text-gray-300 hover:bg-blue-50/50 dark:hover:bg-blue-900/20">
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