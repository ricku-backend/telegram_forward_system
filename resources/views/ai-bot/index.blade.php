@extends('layouts.app')

@section('title', 'AI Bot')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white">🤖 AI Bot</h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Manage auto-reply bots, keywords, and response rules</p>
        </div>
        <a href="{{ route('ai-bot.bots.create') }}"
           class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-purple-500 to-violet-500 hover:from-purple-600 hover:to-violet-600 text-white text-sm font-medium rounded-xl shadow-lg shadow-purple-500/30 transition-all">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Add Bot
        </a>
    </div>

    {{-- Stats Cards --}}
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
        @php
            $statCards = [
                ['label' => 'Bots', 'value' => $stats['total_bots'] ?? 0, 'icon' => '🤖', 'color' => 'purple'],
                ['label' => 'Groups', 'value' => $stats['total_groups'] ?? 0, 'icon' => '👥', 'color' => 'blue'],
                ['label' => 'Keywords', 'value' => $stats['total_keywords'] ?? 0, 'icon' => '🔑', 'color' => 'green'],
                ['label' => 'Active Keywords', 'value' => $stats['active_keywords'] ?? 0, 'icon' => '✅', 'color' => 'emerald'],
                ['label' => 'Replies Today', 'value' => $stats['today_replies'] ?? 0, 'icon' => '💬', 'color' => 'amber'],
                ['label' => 'Total Logs', 'value' => $stats['total_logs'] ?? 0, 'icon' => '📊', 'color' => 'cyan'],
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
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">🤖 AI Bots</h3>
        </div>

        @if($bots->isEmpty())
            <div class="text-center py-12">
                <div class="text-4xl mb-3">🤖</div>
                <p class="text-gray-500 dark:text-gray-400">No AI bots yet.</p>
                <a href="{{ route('ai-bot.bots.create') }}" class="inline-flex items-center mt-3 text-sm text-purple-600 dark:text-purple-400 hover:underline">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Add your first AI bot
                </a>
            </div>
        @else
            <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                @foreach($bots as $bot)
                <div class="glass-card p-5 hover:shadow-lg transition-shadow border border-white/10">
                    <div class="flex items-center justify-between mb-3">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-purple-400 to-violet-500 flex items-center justify-center text-white font-bold text-sm">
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

                    <div class="grid grid-cols-3 gap-2 text-xs mb-3">
                        <div class="bg-gray-50 dark:bg-gray-800/50 rounded-lg p-2 text-center">
                            <div class="font-bold text-gray-900 dark:text-white">{{ $bot->groups_count ?? $bot->groups->count() }}</div>
                            <div class="text-gray-500 dark:text-gray-400">Groups</div>
                        </div>
                        <div class="bg-gray-50 dark:bg-gray-800/50 rounded-lg p-2 text-center">
                            <div class="font-bold text-gray-900 dark:text-white">{{ $bot->keywords_count ?? 0 }}</div>
                            <div class="text-gray-500 dark:text-gray-400">Keywords</div>
                        </div>
                        <div class="bg-gray-50 dark:bg-gray-800/50 rounded-lg p-2 text-center">
                            <div class="font-bold text-gray-900 dark:text-white">{{ $bot->logs_count ?? 0 }}</div>
                            <div class="text-gray-500 dark:text-gray-400">Replies</div>
                        </div>
                    </div>

                    {{-- Company Badge --}}
                    @if($bot->company)
                    <div class="mb-3">
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-medium bg-blue-100 dark:bg-blue-500/15 text-blue-700 dark:text-blue-400">
                            🏢 {{ $bot->company->name }}
                        </span>
                    </div>
                    @endif

                    <div class="flex items-center space-x-2">
                        <a href="{{ route('ai-bot.bots.edit', $bot) }}" class="flex-1 text-center px-3 py-1.5 text-xs font-medium rounded-lg bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-600 transition">Edit</a>
                        <form action="{{ route('ai-bot.bots.set-webhook', $bot) }}" method="POST" class="flex-1">
                            @csrf
                            <button class="w-full px-3 py-1.5 text-xs font-medium rounded-lg bg-purple-100 dark:bg-purple-500/15 text-purple-700 dark:text-purple-400 hover:bg-purple-200 dark:hover:bg-purple-500/25 transition">Webhook</button>
                        </form>
                        <form action="{{ route('ai-bot.bots.destroy', $bot) }}" method="POST" onsubmit="return confirm('Delete this bot and all its keywords?')">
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
                <p class="text-gray-500 dark:text-gray-400 text-sm">No groups detected yet. Add an AI bot to a Telegram group to auto-detect it.</p>
            </div>
        @else
            <div class="grid gap-3 md:grid-cols-2 lg:grid-cols-3">
                @foreach($groups as $group)
                <div class="flex items-center space-x-3 p-3 rounded-xl bg-gray-50 dark:bg-gray-800/50 border border-white/5">
                    <div class="w-9 h-9 rounded-lg bg-gradient-to-br from-violet-400 to-purple-500 flex items-center justify-center text-white text-xs font-bold flex-shrink-0">
                        {{ strtoupper(substr($group->group_name, 0, 2)) }}
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="text-sm font-medium text-gray-900 dark:text-white truncate">{{ $group->group_name }}</p>
                        <p class="text-[11px] text-gray-500 dark:text-gray-400">
                            {{ $group->aiBot->name ?? 'Unknown Bot' }}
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
        <a href="{{ route('ai-bot.keywords.create') }}"
           class="inline-flex items-center px-5 py-2.5 bg-gradient-to-r from-purple-500 to-violet-500 hover:from-purple-600 hover:to-violet-600 text-white text-sm font-medium rounded-xl shadow-lg shadow-purple-500/30 transition-all">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            New Keyword
        </a>
        <a href="{{ route('ai-bot.keywords.index') }}"
           class="inline-flex items-center px-5 py-2.5 bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 text-sm font-medium rounded-xl shadow border border-gray-200 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700 transition-all">
            🔑 View All Keywords
        </a>
        <a href="{{ route('ai-bot.logs.index') }}"
           class="inline-flex items-center px-5 py-2.5 bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 text-sm font-medium rounded-xl shadow border border-gray-200 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700 transition-all">
            📊 View Logs
        </a>
    </div>
</div>
@endsection