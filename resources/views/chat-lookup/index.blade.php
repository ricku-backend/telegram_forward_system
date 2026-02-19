@extends('layouts.app')

@section('title', 'Chat & ID Lookup')

@section('content')
<div class="space-y-6 min-w-0">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-2xl sm:text-3xl font-bold bg-gradient-to-r from-blue-600 via-blue-700 to-cyan-600 dark:from-blue-400 dark:via-blue-500 dark:to-cyan-400 bg-clip-text text-transparent">
                Chat & ID Lookup
            </h2>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Auto-detected groups, topics, users, and their IDs. Use <code class="px-1.5 py-0.5 bg-gray-100 dark:bg-gray-800 rounded text-xs font-mono">/getid</code> in any chat with your bot.</p>
        </div>
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        <div class="glass-card p-4">
            <div class="flex items-center space-x-3">
                <div class="flex items-center justify-center w-10 h-10 rounded-xl bg-blue-100 dark:bg-blue-900/30">
                    <svg class="w-5 h-5 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                    </svg>
                </div>
                <div>
                    <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $stats['total'] }}</p>
                    <p class="text-xs text-gray-500 dark:text-gray-400">Total Detected</p>
                </div>
            </div>
        </div>
        <div class="glass-card p-4">
            <div class="flex items-center space-x-3">
                <div class="flex items-center justify-center w-10 h-10 rounded-xl bg-green-100 dark:bg-green-900/30">
                    <svg class="w-5 h-5 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $stats['groups'] }}</p>
                    <p class="text-xs text-gray-500 dark:text-gray-400">Groups</p>
                </div>
            </div>
        </div>
        <div class="glass-card p-4">
            <div class="flex items-center space-x-3">
                <div class="flex items-center justify-center w-10 h-10 rounded-xl bg-amber-100 dark:bg-amber-900/30">
                    <svg class="w-5 h-5 text-amber-600 dark:text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $stats['users'] }}</p>
                    <p class="text-xs text-gray-500 dark:text-gray-400">Users</p>
                </div>
            </div>
        </div>
        <div class="glass-card p-4">
            <div class="flex items-center space-x-3">
                <div class="flex items-center justify-center w-10 h-10 rounded-xl bg-purple-100 dark:bg-purple-900/30">
                    <svg class="w-5 h-5 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $stats['forums'] }}</p>
                    <p class="text-xs text-gray-500 dark:text-gray-400">Forum Groups</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Info -->
    <div class="glass-card p-4 border-l-4 border-blue-500 dark:border-blue-400">
        <div class="flex items-start space-x-3">
            <svg class="w-5 h-5 text-blue-500 dark:text-blue-400 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <div class="text-sm text-gray-600 dark:text-gray-400">
                <p class="font-medium text-gray-900 dark:text-white">How it works</p>
                <ul class="mt-1 space-y-1 text-xs">
                    <li>• Groups, users, and topics are <strong>auto-detected</strong> when messages are sent in chats where the bot is present.</li>
                    <li>• Use <code class="px-1 py-0.5 bg-gray-100 dark:bg-gray-800 rounded font-mono">/getid</code> in any chat to get IDs instantly.</li>
                    <li>• Use <code class="px-1 py-0.5 bg-gray-100 dark:bg-gray-800 rounded font-mono">/getid</code> inside a <strong>topic</strong> to get the topic thread ID.</li>
                    <li>• Reply to someone with <code class="px-1 py-0.5 bg-gray-100 dark:bg-gray-800 rounded font-mono">/getid</code> to get their user ID too.</li>
                    <li>• Use <code class="px-1 py-0.5 bg-gray-100 dark:bg-gray-800 rounded font-mono">/keywords</code> in any chat to list all available forward commands.</li>
                    <li>• Click <strong>"Add as Group"</strong> to quickly register a detected chat for forwarding.</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="glass-card p-4">
        <form method="GET" class="flex flex-col sm:flex-row gap-3">
            <div class="flex-1">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name, username, or chat ID..."
                       class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-600 bg-white/50 dark:bg-gray-800/50 text-gray-900 dark:text-white text-sm focus:ring-2 focus:ring-blue-500">
            </div>
            <select name="bot_id" class="px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-600 bg-white/50 dark:bg-gray-800/50 text-gray-900 dark:text-white text-sm">
                <option value="">All Bots</option>
                @foreach($bots as $bot)
                    <option value="{{ $bot->id }}" {{ $selectedBotId == $bot->id ? 'selected' : '' }}>{{ $bot->name }}</option>
                @endforeach
            </select>
            <select name="type" class="px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-600 bg-white/50 dark:bg-gray-800/50 text-gray-900 dark:text-white text-sm">
                <option value="">All Types</option>
                <option value="supergroup" {{ request('type') === 'supergroup' ? 'selected' : '' }}>Supergroup</option>
                <option value="group" {{ request('type') === 'group' ? 'selected' : '' }}>Group</option>
                <option value="private" {{ request('type') === 'private' ? 'selected' : '' }}>Private/User</option>
                <option value="channel" {{ request('type') === 'channel' ? 'selected' : '' }}>Channel</option>
            </select>
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-gradient-to-r from-blue-500 to-cyan-500 text-white font-medium text-sm shadow-lg shadow-blue-500/25">
                Filter
            </button>
            @if(request()->hasAny(['search', 'bot_id', 'type']))
                <a href="{{ route('chat-lookup.index') }}" class="px-4 py-2.5 rounded-xl text-sm text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700/50 ring-1 ring-gray-200 dark:ring-gray-700 text-center">
                    Clear
                </a>
            @endif
        </form>
    </div>

    <!-- Chat List -->
    @if($chats->isEmpty())
        <div class="glass-card p-12 text-center">
            <svg class="w-12 h-12 text-gray-300 dark:text-gray-600 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
            </svg>
            <h3 class="text-lg font-semibold text-gray-500 dark:text-gray-400">No chats detected yet</h3>
            <p class="text-sm text-gray-400 dark:text-gray-500 mt-1">Add your bot to groups or send <code class="px-1 py-0.5 bg-gray-100 dark:bg-gray-800 rounded font-mono">/getid</code> in a chat to start detecting.</p>
        </div>
    @else
        <div class="space-y-4">
            @foreach($chats as $chat)
            @php $badge = $chat->type_badge; @endphp
            <div class="glass-card overflow-hidden" x-data="{ showDetails: false }">
                <div class="p-5">
                    <div class="flex items-start justify-between gap-4">
                        <div class="flex items-start space-x-4 min-w-0 flex-1">
                            <!-- Icon -->
                            <div class="flex items-center justify-center w-12 h-12 rounded-xl flex-shrink-0
                                {{ $chat->chat_type === 'private' ? 'bg-amber-100 dark:bg-amber-900/30' : 'bg-blue-100 dark:bg-blue-900/30' }}">
                                @if($chat->chat_type === 'private')
                                <svg class="w-6 h-6 text-amber-600 dark:text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                                @else
                                <svg class="w-6 h-6 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                                @endif
                            </div>

                            <div class="min-w-0 flex-1">
                                <div class="flex items-center space-x-2 flex-wrap gap-y-1">
                                    <h3 class="text-sm font-semibold text-gray-900 dark:text-white truncate">{{ $chat->display_name }}</h3>
                                    <span class="text-xs px-2 py-0.5 rounded-full font-medium {{ $badge['bg'] }} {{ $badge['text'] }}">{{ $badge['label'] }}</span>
                                    @if($chat->is_forum)
                                    <span class="text-xs px-2 py-0.5 rounded-full font-medium bg-purple-100 dark:bg-purple-500/15 text-purple-700 dark:text-purple-400">Forum</span>
                                    @endif
                                </div>

                                <div class="mt-1 flex items-center flex-wrap gap-x-4 gap-y-1 text-xs text-gray-500 dark:text-gray-400">
                                    <span class="font-mono bg-gray-100 dark:bg-gray-800 px-2 py-0.5 rounded">{{ $chat->chat_id }}</span>
                                    @if($chat->username)
                                    <span>{{ '@' . $chat->username }}</span>
                                    @endif
                                    @if($chat->telegramBot)
                                    <span>{{ $chat->telegramBot->name }}</span>
                                    @endif
                                    @if($chat->last_seen_at)
                                    <span>Last seen: {{ $chat->last_seen_at->diffForHumans() }}</span>
                                    @endif
                                </div>

                                <!-- Topics -->
                                @if($chat->is_forum && !empty($chat->topics))
                                <div class="mt-2">
                                    <button @click="showDetails = !showDetails" class="text-xs text-blue-600 dark:text-blue-400 hover:underline font-medium">
                                        🧵 {{ count($chat->topics) }} topic(s) detected
                                        <span x-text="showDetails ? '▲' : '▼'"></span>
                                    </button>
                                </div>
                                @endif
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="flex items-center space-x-2 flex-shrink-0">
                            <!-- Copy ID -->
                            <button onclick="navigator.clipboard.writeText('{{ $chat->chat_id }}').then(() => { this.querySelector('span').textContent = 'Copied!'; setTimeout(() => this.querySelector('span').textContent = 'Copy ID', 1500) })"
                                    class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-medium text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700/50 ring-1 ring-gray-200 dark:ring-gray-700 transition-colors">
                                <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3"/>
                                </svg>
                                <span>Copy ID</span>
                            </button>

                            @if(in_array($chat->chat_type, ['group', 'supergroup']))
                            <!-- Add as Group -->
                            <form method="POST" action="{{ route('chat-lookup.add-as-group', $chat) }}" class="inline">
                                @csrf
                                <input type="hidden" name="group_name" value="{{ $chat->chat_title ?? $chat->display_name }}">
                                <button type="submit"
                                        class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-medium text-white bg-gradient-to-r from-blue-500 to-cyan-500 shadow-sm hover:shadow-md transition-all">
                                    <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                                    </svg>
                                    + Add as Group
                                </button>
                            </form>
                            @endif

                            <!-- Refresh -->
                            <form method="POST" action="{{ route('chat-lookup.refresh', $chat) }}" class="inline">
                                @csrf
                                <button type="submit" class="p-1.5 rounded-lg text-gray-400 hover:text-blue-600 dark:hover:text-blue-400 hover:bg-gray-100 dark:hover:bg-gray-700/50 transition-colors" title="Refresh info">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Topics Detail (expandable) -->
                @if($chat->is_forum && !empty($chat->topics))
                <div x-show="showDetails" x-collapse x-cloak class="border-t border-gray-200/60 dark:border-gray-700/40">
                    <div class="p-4 space-y-2 bg-gray-50/50 dark:bg-gray-800/20">
                        <h4 class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-2">Detected Topics</h4>
                        @foreach($chat->topics as $topic)
                        <div class="flex items-center justify-between p-3 rounded-xl bg-white/60 dark:bg-gray-800/40 ring-1 ring-gray-200/60 dark:ring-gray-700/40">
                            <div class="flex items-center space-x-3">
                                <span class="text-lg">🧵</span>
                                <div>
                                    <p class="text-sm font-medium text-gray-900 dark:text-white">{{ $topic['name'] ?? 'Unknown Topic' }}</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400 font-mono">Thread ID: {{ $topic['id'] }}</p>
                                </div>
                            </div>
                            <div class="flex items-center space-x-2">
                                <button onclick="navigator.clipboard.writeText('{{ $topic['id'] }}').then(() => { this.textContent = 'Copied!'; setTimeout(() => this.textContent = 'Copy', 1500) })"
                                        class="px-2.5 py-1 rounded-lg text-xs font-medium text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700/50 ring-1 ring-gray-200 dark:ring-gray-700">
                                    Copy
                                </button>
                                <form method="POST" action="{{ route('chat-lookup.add-as-group', $chat) }}" class="inline">
                                    @csrf
                                    <input type="hidden" name="group_name" value="{{ $chat->chat_title ?? $chat->display_name }}">
                                    <input type="hidden" name="message_thread_id" value="{{ $topic['id'] }}">
                                    <input type="hidden" name="topic_name" value="{{ $topic['name'] ?? 'Topic #' . $topic['id'] }}">
                                    <button type="submit"
                                            class="px-2.5 py-1 rounded-lg text-xs font-medium text-white bg-gradient-to-r from-blue-500 to-cyan-500 shadow-sm">
                                        + Add Topic
                                    </button>
                                </form>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $chats->withQueryString()->links() }}
        </div>
    @endif
</div>
@endsection