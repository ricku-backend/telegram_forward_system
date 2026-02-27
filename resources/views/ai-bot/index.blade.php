@extends('layouts.app')

@section('title', 'AI Bot')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white">🤖 AI Bot</h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Manage your AI auto-reply bots, keywords, and logs</p>
        </div>
        <div class="flex items-center space-x-2">
            <a href="{{ route('ai-bot.keywords.index') }}" class="inline-flex items-center px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-gray-700 rounded-xl hover:bg-gray-200 dark:hover:bg-gray-600 transition">
                🔑 Keywords
            </a>
            <a href="{{ route('ai-bot.logs.index') }}" class="inline-flex items-center px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-gray-700 rounded-xl hover:bg-gray-200 dark:hover:bg-gray-600 transition">
                📊 Logs
            </a>
            <a href="{{ route('ai-bot.bots.create') }}" class="inline-flex items-center px-4 py-2.5 text-sm font-medium text-white bg-gradient-to-r from-purple-500 to-violet-500 hover:from-purple-600 hover:to-violet-600 rounded-xl shadow-lg shadow-purple-500/30 transition-all">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Add Bot
            </a>
        </div>
    </div>

    {{-- Stats --}}
    <div class="grid grid-cols-2 md:grid-cols-6 gap-4">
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
            <div class="glass-card p-3 text-center">
                <div class="text-lg font-bold text-gray-900 dark:text-white">{{ number_format($card['value']) }}</div>
                <div class="text-[10px] text-gray-500 dark:text-gray-400">{{ $card['icon'] }} {{ $card['label'] }}</div>
            </div>
        @endforeach
    </div>

    {{-- Bots List --}}
    <div class="glass-card overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 dark:border-gray-700/50">
            <h3 class="text-md font-bold text-gray-900 dark:text-white">🤖 Your Bots</h3>
        </div>

        @if($bots->isEmpty())
            <div class="text-center py-12">
                <div class="text-5xl mb-4">🤖</div>
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">No AI Bots yet</h3>
                <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">Create your first AI bot to start auto-replying on Telegram.</p>
                <a href="{{ route('ai-bot.bots.create') }}" class="inline-flex items-center px-5 py-2.5 text-sm font-medium text-white bg-gradient-to-r from-purple-500 to-violet-500 hover:from-purple-600 hover:to-violet-600 rounded-xl shadow-lg shadow-purple-500/30 transition-all">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Add Your First Bot
                </a>
            </div>
        @else
            <div class="divide-y divide-gray-100 dark:divide-gray-700/50">
                @foreach($bots as $bot)
                <div class="px-6 py-4 hover:bg-gray-50/50 dark:hover:bg-gray-800/30 transition-colors">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-4">
                            <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-purple-400 to-violet-500 flex items-center justify-center text-white text-lg font-bold shadow-lg shadow-purple-500/20">
                                {{ strtoupper(substr($bot->name, 0, 2)) }}
                            </div>
                            <div>
                                <div class="flex items-center space-x-2">
                                    <h4 class="text-sm font-bold text-gray-900 dark:text-white">{{ $bot->name }}</h4>
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-medium {{ $bot->is_active ? 'bg-green-100 dark:bg-green-500/15 text-green-700 dark:text-green-400' : 'bg-red-100 dark:bg-red-500/15 text-red-700 dark:text-red-400' }}">
                                        {{ $bot->is_active ? '● Active' : '● Inactive' }}
                                    </span>
                                    @if($bot->ai_provider)
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-medium bg-indigo-100 dark:bg-indigo-500/15 text-indigo-700 dark:text-indigo-400">
                                            🧠 {{ ucfirst($bot->ai_provider) }}
                                        </span>
                                    @endif
                                </div>
                                <div class="flex items-center space-x-3 mt-1">
                                    @if($bot->bot_username)
                                        <span class="text-xs text-gray-500 dark:text-gray-400">
                                            <a href="https://t.me/{{ $bot->bot_username }}" target="_blank" class="hover:text-purple-500 transition">{{ '@'.$bot->bot_username }}</a>
                                        </span>
                                    @endif
                                    <span class="text-xs text-gray-400 dark:text-gray-500">{{ $bot->company->name ?? '—' }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="flex items-center space-x-4">
                            <div class="hidden md:flex items-center space-x-4 text-xs text-gray-500 dark:text-gray-400">
                                <div class="text-center">
                                    <div class="font-bold text-gray-900 dark:text-white">{{ $bot->keywords_count ?? 0 }}</div>
                                    <div class="text-[10px]">Keywords</div>
                                </div>
                                <div class="text-center">
                                    <div class="font-bold text-gray-900 dark:text-white">{{ $bot->groups->count() }}</div>
                                    <div class="text-[10px]">Groups</div>
                                </div>
                                <div class="text-center">
                                    <div class="font-bold text-gray-900 dark:text-white">{{ $bot->logs_count ?? 0 }}</div>
                                    <div class="text-[10px]">Logs</div>
                                </div>
                                @if($bot->ai_provider)
                                <div class="text-center">
                                    <div class="font-bold text-indigo-600 dark:text-indigo-400">{{ number_format($bot->ai_total_tokens_used ?? 0) }}</div>
                                    <div class="text-[10px]">Tokens</div>
                                </div>
                                @endif
                            </div>
                            <div class="flex items-center space-x-1">
                                <form action="{{ route('ai-bot.bots.set-webhook', $bot) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="p-2 text-gray-400 hover:text-blue-500 dark:hover:text-blue-400 transition" title="Set Webhook">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
                                    </button>
                                </form>
                                <a href="{{ route('ai-bot.bots.edit', $bot) }}" class="p-2 text-gray-400 hover:text-purple-500 dark:hover:text-purple-400 transition" title="Edit">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                </a>
                                <form action="{{ route('ai-bot.bots.destroy', $bot) }}" method="POST" onsubmit="return confirm('Delete this bot?')">
                                    @csrf @method('DELETE')
                                    <button class="p-2 text-gray-400 hover:text-red-500 dark:hover:text-red-400 transition" title="Delete">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        @endif
    </div>

    {{-- Groups Section --}}
    @if($groups->isNotEmpty())
    <div class="glass-card overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 dark:border-gray-700/50">
            <h3 class="text-md font-bold text-gray-900 dark:text-white">👥 Detected Groups</h3>
        </div>
        <div class="divide-y divide-gray-100 dark:divide-gray-700/50">
            @foreach($groups as $group)
            <div class="px-6 py-3 flex items-center justify-between hover:bg-gray-50/50 dark:hover:bg-gray-800/30">
                <div class="flex items-center space-x-3">
                    <div class="w-8 h-8 rounded-lg bg-blue-100 dark:bg-blue-500/15 flex items-center justify-center text-blue-600 dark:text-blue-400 text-xs font-bold">
                        {{ strtoupper(substr($group->group_name, 0, 2)) }}
                    </div>
                    <div>
                        <div class="text-sm font-medium text-gray-900 dark:text-white">{{ $group->group_name }}</div>
                        <div class="text-[10px] text-gray-500 dark:text-gray-400">
                            {{ $group->aiBot->name ?? '—' }} · {{ $group->group_chat_id }}
                            @if($group->is_forum) · 🏷️ Forum @endif
                        </div>
                    </div>
                </div>
                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-medium {{ $group->is_active ? 'bg-green-100 dark:bg-green-500/15 text-green-700 dark:text-green-400' : 'bg-gray-100 dark:bg-gray-700 text-gray-500 dark:text-gray-400' }}">
                    {{ $group->is_active ? '● Active' : '● Inactive' }}
                </span>
            </div>
            @endforeach
        </div>
    </div>
    @endif

</div>
@endsection