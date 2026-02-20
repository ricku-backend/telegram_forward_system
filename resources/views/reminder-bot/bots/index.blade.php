<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-bold text-gray-900 dark:text-white">🔔 Reminder Bot</h2>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Manage reminder bots, groups, and customer reminders</p>
            </div>
            <a href="{{ route('reminder-bot.bots.create') }}"
               class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-amber-500 to-orange-500 hover:from-amber-600 hover:to-orange-600 text-white text-sm font-medium rounded-xl shadow-lg shadow-amber-500/30 transition-all">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Add Bot
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            {{-- Stats Cards --}}
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
                @php
                    $statCards = [
                        ['label' => 'Bots', 'value' => $stats['total_bots'], 'icon' => '🤖', 'color' => 'blue'],
                        ['label' => 'Groups', 'value' => $stats['total_groups'], 'icon' => '👥', 'color' => 'green'],
                        ['label' => 'Total', 'value' => $stats['total_reminders'], 'icon' => '📋', 'color' => 'purple'],
                        ['label' => 'Active', 'value' => $stats['active_reminders'], 'icon' => '✅', 'color' => 'emerald'],
                        ['label' => 'Expiring 7d', 'value' => $stats['expiring_7d'], 'icon' => '⚠️', 'color' => 'amber'],
                        ['label' => 'Expired', 'value' => $stats['expired'], 'icon' => '🔴', 'color' => 'red'],
                    ];
                @endphp

                @foreach($statCards as $card)
                <div class="glass-card p-4 text-center">
                    <div class="text-2xl mb-1">{{ $card['icon'] }}</div>
                    <div class="text-2xl font-bold text-gray-900 dark:text-white">{{ $card['value'] }}</div>
                    <div class="text-xs text-gray-500 dark:text-gray-400">{{ $card['label'] }}</div>
                </div>
                @endforeach
            </div>

            {{-- Bots List --}}
            <div class="glass-card p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">🤖 Reminder Bots</h3>
                </div>

                @if($bots->isEmpty())
                    <div class="text-center py-12">
                        <div class="text-4xl mb-3">🤖</div>
                        <p class="text-gray-500 dark:text-gray-400">No reminder bots yet.</p>
                        <a href="{{ route('reminder-bot.bots.create') }}" class="inline-flex items-center mt-3 text-sm text-amber-600 dark:text-amber-400 hover:underline">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            Add your first bot
                        </a>
                    </div>
                @else
                    <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                        @foreach($bots as $bot)
                        <div class="glass-card p-5 hover:shadow-lg transition-shadow border border-white/10">
                            <div class="flex items-center justify-between mb-3">
                                <div class="flex items-center space-x-3">
                                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-amber-400 to-orange-500 flex items-center justify-center text-white font-bold text-sm">
                                        {{ strtoupper(substr($bot->name, 0, 2)) }}
                                    </div>
                                    <div>
                                        <h4 class="font-semibold text-gray-900 dark:text-white text-sm">{{ $bot->name }}</h4>
                                        <p class="text-xs text-gray-500 dark:text-gray-400">{{ $bot->bot_username ? '@'.$bot->bot_username : 'No username' }}</p>
                                    </div>
                                </div>
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-medium {{ $bot->is_active ? 'bg-green-100 dark:bg-green-500/15 text-green-700 dark:text-green-400' : 'bg-red-100 dark:bg-red-500/15 text-red-700 dark:text-red-400' }}">
                                    {{ $bot->is_active ? '● Active' : '● Inactive' }}
                                </span>
                            </div>

                            <div class="grid grid-cols-2 gap-2 text-xs mb-3">
                                <div class="bg-gray-50 dark:bg-gray-800/50 rounded-lg p-2 text-center">
                                    <div class="font-bold text-gray-900 dark:text-white">{{ $bot->groups->count() }}</div>
                                    <div class="text-gray-500 dark:text-gray-400">Groups</div>
                                </div>
                                <div class="bg-gray-50 dark:bg-gray-800/50 rounded-lg p-2 text-center">
                                    <div class="font-bold text-gray-900 dark:text-white">{{ $bot->reminders_count }}</div>
                                    <div class="text-gray-500 dark:text-gray-400">Reminders</div>
                                </div>
                            </div>

                            <div class="flex items-center space-x-2">
                                <a href="{{ route('reminder-bot.bots.edit', $bot) }}" class="flex-1 text-center px-3 py-1.5 text-xs font-medium rounded-lg bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-600 transition">Edit</a>
                                <form action="{{ route('reminder-bot.bots.set-webhook', $bot) }}" method="POST" class="flex-1">
                                    @csrf
                                    <button class="w-full px-3 py-1.5 text-xs font-medium rounded-lg bg-blue-100 dark:bg-blue-500/15 text-blue-700 dark:text-blue-400 hover:bg-blue-200 dark:hover:bg-blue-500/25 transition">Webhook</button>
                                </form>
                                <form action="{{ route('reminder-bot.bots.destroy', $bot) }}" method="POST" onsubmit="return confirm('Delete this bot?')">
                                    @csrf @method('DELETE')
                                    <button class="px-3 py-1.5 text-xs font-medium rounded-lg bg-red-100 dark:bg-red-500/15 text-red-700 dark:text-red-400 hover:bg-red-200 dark:hover:bg-red-500/25 transition">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Connected Groups --}}
            <div class="glass-card p-6">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">📡 Connected Groups</h3>

                @if($groups->isEmpty())
                    <div class="text-center py-8">
                        <div class="text-3xl mb-2">📡</div>
                        <p class="text-gray-500 dark:text-gray-400 text-sm">No groups detected yet. Add a bot to a Telegram group to auto-detect it.</p>
                    </div>
                @else
                    <div class="grid gap-3 md:grid-cols-2 lg:grid-cols-3">
                        @foreach($groups as $group)
                        <div class="flex items-center space-x-3 p-3 rounded-xl bg-gray-50 dark:bg-gray-800/50 border border-white/5">
                            <div class="w-9 h-9 rounded-lg bg-gradient-to-br from-green-400 to-emerald-500 flex items-center justify-center text-white text-xs font-bold flex-shrink-0">
                                {{ strtoupper(substr($group->group_name, 0, 2)) }}
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="text-sm font-medium text-gray-900 dark:text-white truncate">{{ $group->group_name }}</p>
                                <p class="text-[11px] text-gray-500 dark:text-gray-400">
                                    {{ $group->reminderBot->name ?? 'Unknown Bot' }}
                                    @if($group->is_forum) · 🏷️ Forum @endif
                                </p>
                            </div>
                            <span class="flex-shrink-0 w-2 h-2 rounded-full {{ $group->is_active ? 'bg-green-400' : 'bg-red-400' }}"></span>
                        </div>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Quick Actions --}}
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('reminder-bot.reminders.create') }}"
                   class="inline-flex items-center px-5 py-2.5 bg-gradient-to-r from-emerald-500 to-green-500 hover:from-emerald-600 hover:to-green-600 text-white text-sm font-medium rounded-xl shadow-lg shadow-emerald-500/30 transition-all">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    New Reminder
                </a>
                <a href="{{ route('reminder-bot.reminders.index') }}"
                   class="inline-flex items-center px-5 py-2.5 bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 text-sm font-medium rounded-xl shadow border border-gray-200 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700 transition-all">
                    📋 View All Reminders
                </a>
                <a href="{{ route('reminder-bot.logs.index') }}"
                   class="inline-flex items-center px-5 py-2.5 bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 text-sm font-medium rounded-xl shadow border border-gray-200 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700 transition-all">
                    📊 View Logs
                </a>
            </div>
        </div>
    </div>
</x-app-layout>