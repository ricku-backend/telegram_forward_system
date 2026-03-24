@extends('layouts.app')

@section('title', 'Telegram Bots')

@section('content')
<div class="space-y-6 min-w-0">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div class="min-w-0">
            <h2 class="text-2xl sm:text-3xl font-bold bg-gradient-to-r from-blue-600 via-blue-700 to-cyan-600 dark:from-blue-400 dark:via-blue-500 dark:to-cyan-400 bg-clip-text text-transparent">
                Telegram Bots
            </h2>
            <p class="mt-1 text-sm text-gray-400 dark:text-gray-400">Manage your Telegram bots, webhooks and connections</p>
        </div>
        <div class="flex-shrink-0">
            <a href="{{ route('bots.create') }}"
               class="inline-flex items-center px-5 py-2.5 rounded-xl bg-gradient-to-r from-blue-500 via-blue-600 to-cyan-500 dark:from-blue-600 dark:via-blue-700 dark:to-cyan-600 text-white font-medium shadow-lg shadow-blue-500/30 hover:shadow-xl hover:shadow-blue-500/40 hover:-translate-y-0.5 transition-all duration-200 text-sm">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Add Bot
            </a>
        </div>
    </div>

    <!-- Stats Row -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
        <div class="glass-card p-4 sm:p-5">
            <div class="flex items-center space-x-3">
                <div class="flex items-center justify-center w-10 h-10 rounded-xl bg-blue-100 dark:bg-blue-900/40">
                    <svg class="w-5 h-5 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-xs font-medium text-gray-400 dark:text-gray-400 uppercase tracking-wider">Total</p>
                    <p class="text-xl font-bold text-white">{{ $bots->total() }}</p>
                </div>
            </div>
        </div>
        <div class="glass-card p-4 sm:p-5">
            <div class="flex items-center space-x-3">
                <div class="flex items-center justify-center w-10 h-10 rounded-xl bg-green-100 dark:bg-green-900/40">
                    <svg class="w-5 h-5 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-xs font-medium text-gray-400 dark:text-gray-400 uppercase tracking-wider">Active</p>
                    <p class="text-xl font-bold text-green-600 dark:text-green-400">{{ $bots->where('is_active', true)->count() }}</p>
                </div>
            </div>
        </div>
        <div class="glass-card p-4 sm:p-5">
            <div class="flex items-center space-x-3">
                <div class="flex items-center justify-center w-10 h-10 rounded-xl bg-white/10 dark:bg-gray-700/40">
                    <svg class="w-5 h-5 text-gray-400 dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636a9 9 0 010 12.728m0 0l-2.829-2.829m2.829 2.829L21 21M15.536 8.464a5 5 0 010 7.072m0 0l-2.829-2.829m-4.243 2.829a4.978 4.978 0 01-1.414-2.83m-1.414 5.658a9 9 0 01-2.167-9.238m7.824 2.167a1 1 0 111.414 1.414m-1.414-1.414L3 3"/>
                    </svg>
                </div>
                <div>
                    <p class="text-xs font-medium text-gray-400 dark:text-gray-400 uppercase tracking-wider">Inactive</p>
                    <p class="text-xl font-bold text-gray-400 dark:text-gray-400">{{ $bots->where('is_active', false)->count() }}</p>
                </div>
            </div>
        </div>
        <div class="glass-card p-4 sm:p-5">
            <div class="flex items-center space-x-3">
                <div class="flex items-center justify-center w-10 h-10 rounded-xl bg-purple-100 dark:bg-purple-900/40">
                    <svg class="w-5 h-5 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-xs font-medium text-gray-400 dark:text-gray-400 uppercase tracking-wider">Groups</p>
                    <p class="text-xl font-bold text-purple-600 dark:text-purple-400">{{ $bots->sum(fn($b) => $b->groups->count()) }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Bot Cards -->
    @forelse($bots as $bot)
    <div class="glass-card overflow-hidden card-hover" x-data="{ showActions: false }" data-bot-id="{{ $bot->id }}">
        <div class="p-5 sm:p-6">
            <!-- Top Row: Bot info + status -->
            <div class="flex items-start justify-between gap-4">
                <div class="flex items-center space-x-4 min-w-0">
                    <!-- Bot Avatar -->
                    <div class="flex-shrink-0 flex items-center justify-center w-12 h-12 rounded-2xl
                                {{ $bot->is_active 
                                    ? 'bg-gradient-to-br from-blue-500 to-cyan-500 dark:from-blue-600 dark:to-cyan-600 shadow-lg shadow-blue-500/25' 
                                    : 'bg-gray-200 dark:bg-gray-700' }}">
                        <svg class="w-6 h-6 {{ $bot->is_active ? 'text-white' : 'text-gray-400 dark:text-gray-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"/>
                        </svg>
                    </div>
                    <!-- Name & Username -->
                    <div class="min-w-0">
                        <h3 class="text-base sm:text-lg font-semibold text-white truncate">
                            {{ $bot->name }}
                        </h3>
                        @if($bot->bot_username)
                        <a href="https://t.me/{{ $bot->bot_username }}" target="_blank"
                           class="text-sm text-blue-600 dark:text-blue-400 hover:text-blue-700 dark:hover:text-blue-300 hover:underline">
                            {{ '@' . $bot->bot_username }}
                            <svg class="inline w-3 h-3 ml-0.5 -mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                            </svg>
                        </a>
                        @else
                        <p class="text-sm text-gray-400 dark:text-gray-400">No username set</p>
                        @endif
                    </div>
                </div>

                <!-- Status Badge + More Button -->
                <div class="flex items-center space-x-2 flex-shrink-0">
                    @if($bot->is_active)
                    <span id="bot-status-badge-{{ $bot->id }}" class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-green-100 dark:bg-green-500/15 text-green-700 dark:text-green-400 ring-1 ring-green-600/10 dark:ring-green-400/20">
                        <span class="w-1.5 h-1.5 rounded-full bg-green-500 dark:bg-green-400 mr-1.5 animate-pulse"></span>
                        Active
                    </span>
                    @else
                    <span id="bot-status-badge-{{ $bot->id }}" class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-white/10 dark:bg-gray-500/15 text-gray-300 dark:text-gray-400 ring-1 ring-gray-600/10 dark:ring-gray-400/20">
                        <span class="w-1.5 h-1.5 rounded-full bg-gray-400 dark:bg-gray-500 mr-1.5"></span>
                        Inactive
                    </span>
                    @endif

                    <!-- Mobile toggle for actions -->
                    <button @click="showActions = !showActions" class="sm:hidden p-1.5 rounded-lg text-gray-400 hover:text-gray-300 dark:hover:text-gray-300 hover:bg-white/10 dark:hover:bg-gray-700/50">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"/>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Info Pills Row -->
            <div class="mt-4 flex flex-wrap items-center gap-2 sm:gap-3">
                <!-- Company -->
                <div class="inline-flex items-center px-3 py-1.5 rounded-lg bg-white/5 dark:bg-white/5/60 text-xs font-medium text-gray-300 dark:text-gray-400 ring-1 ring-white/10 dark:ring-gray-700/60">
                    <svg class="w-3.5 h-3.5 mr-1.5 text-gray-400 dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                    {{ $bot->company->name ?? 'No Company' }}
                </div>

                <!-- Groups count -->
                <div class="inline-flex items-center px-3 py-1.5 rounded-lg bg-purple-50 dark:bg-purple-900/20 text-xs font-medium text-purple-700 dark:text-purple-400 ring-1 ring-purple-200/60 dark:ring-purple-700/40">
                    <svg class="w-3.5 h-3.5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    {{ $bot->groups->count() }} {{ Str::plural('group', $bot->groups->count()) }}
                </div>

                <!-- Webhook Status -->
                <div class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-medium ring-1
                            bg-white/5 dark:bg-white/5/60 text-gray-300 dark:text-gray-400 ring-white/10 dark:ring-gray-700/60"
                     id="webhook-pill-{{ $bot->id }}">
                    <svg class="w-3.5 h-3.5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>
                    </svg>
                    <span id="webhook-status-{{ $bot->id }}">Webhook: Checking...</span>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="mt-4 pt-4 border-t border-gray-100 dark:border-gray-800/60 flex items-center justify-between gap-2"
                 :class="{ 'hidden sm:flex': !showActions, 'flex': showActions }">
                <!-- Left: Primary actions -->
                <div class="flex items-center gap-2">
                    <a href="{{ route('bots.show', $bot) }}"
                       class="inline-flex items-center px-3.5 py-2 rounded-lg text-xs font-medium
                              bg-blue-50 dark:bg-blue-900/20 text-blue-700 dark:text-blue-400
                              hover:bg-blue-100 dark:hover:bg-blue-900/40
                              ring-1 ring-blue-200/60 dark:ring-blue-700/40
                              transition-colors duration-150">
                        <svg class="w-3.5 h-3.5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                        View
                    </a>
                    <a href="{{ route('bots.edit', $bot) }}"
                       class="inline-flex items-center px-3.5 py-2 rounded-lg text-xs font-medium
                              bg-white/5 dark:bg-white/5/60 text-gray-300
                              hover:bg-white/10 dark:hover:bg-gray-700/60
                              ring-1 ring-white/10 dark:ring-gray-700/60
                              transition-colors duration-150">
                        <svg class="w-3.5 h-3.5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                        Edit
                    </a>
                    <form action="{{ route('bots.set-webhook', $bot) }}" method="POST" class="inline">
                        @csrf
                        <button type="submit"
                                class="inline-flex items-center px-3.5 py-2 rounded-lg text-xs font-medium
                                       bg-amber-50 dark:bg-amber-900/20 text-amber-700 dark:text-amber-400
                                       hover:bg-amber-100 dark:hover:bg-amber-900/40
                                       ring-1 ring-amber-200/60 dark:ring-amber-700/40
                                       transition-colors duration-150">
                            <svg class="w-3.5 h-3.5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>
                            </svg>
                            Set Webhook
                        </button>
                    </form>
                </div>

                <!-- Right: Danger action -->
                <form action="{{ route('bots.destroy', $bot) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this bot? This action cannot be undone.')">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="inline-flex items-center px-3.5 py-2 rounded-lg text-xs font-medium
                                   text-red-600 dark:text-red-400
                                   hover:bg-red-50 dark:hover:bg-red-900/20
                                   ring-1 ring-red-200/40 dark:ring-red-700/30
                                   transition-colors duration-150">
                        <svg class="w-3.5 h-3.5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                        Delete
                    </button>
                </form>
            </div>
        </div>
    </div>
    @empty
    <!-- Empty State -->
    <div class="glass-card p-12 sm:p-16 text-center">
        <div class="flex items-center justify-center w-16 h-16 mx-auto rounded-2xl bg-gradient-to-br from-blue-100 to-cyan-100 dark:from-blue-900/40 dark:to-cyan-900/40 mb-5">
            <svg class="w-8 h-8 text-blue-500 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"/>
            </svg>
        </div>
        <h3 class="text-lg font-semibold text-white">No bots yet</h3>
        <p class="mt-2 text-sm text-gray-400 dark:text-gray-400 max-w-sm mx-auto">
            Create your first Telegram bot to start forwarding messages between groups.
        </p>
        <div class="mt-6">
            <a href="{{ route('bots.create') }}"
               class="inline-flex items-center px-6 py-3 rounded-xl bg-gradient-to-r from-blue-500 via-blue-600 to-cyan-500 dark:from-blue-600 dark:via-blue-700 dark:to-cyan-600 text-white font-medium shadow-lg shadow-blue-500/30 hover:shadow-xl hover:shadow-blue-500/40 hover:-translate-y-0.5 transition-all duration-200 text-sm">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Add Your First Bot
            </a>
        </div>
    </div>
    @endforelse

    <!-- Pagination -->
    @if($bots->hasPages())
    <div class="glass-card px-4 sm:px-6 py-4">
        {{ $bots->links() }}
    </div>
    @endif
</div>

<script>
function checkWebhook(botId) {
    const statusEl = document.getElementById(`webhook-status-${botId}`);
    const pillEl = document.getElementById(`webhook-pill-${botId}`);

    statusEl.textContent = 'Webhook: Checking...';

    fetch(`/bots/${botId}/webhook-info`)
        .then(response => response.json())
        .then(data => {
            if (data.success && data.webhook.url) {
                const isCorrect = data.webhook.url === data.expected_url;
                if (isCorrect) {
                    statusEl.innerHTML = 'Webhook: <span class="font-semibold">Connected</span>';
                    pillEl.className = 'inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-medium ring-1 bg-green-50 dark:bg-green-900/20 text-green-700 dark:text-green-400 ring-green-200/60 dark:ring-green-700/40';
                } else {
                    statusEl.innerHTML = 'Webhook: <span class="font-semibold">Wrong URL</span>';
                    pillEl.className = 'inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-medium ring-1 bg-amber-50 dark:bg-amber-900/20 text-amber-700 dark:text-amber-400 ring-amber-200/60 dark:ring-amber-700/40';
                }
            } else {
                statusEl.innerHTML = 'Webhook: <span class="font-semibold">Not Set</span>';
                pillEl.className = 'inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-medium ring-1 bg-red-50 dark:bg-red-900/20 text-red-700 dark:text-red-400 ring-red-200/60 dark:ring-red-700/40';
            }
        })
        .catch(() => {
            statusEl.innerHTML = 'Webhook: <span class="font-semibold">Error</span>';
            pillEl.className = 'inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-medium ring-1 bg-red-50 dark:bg-red-900/20 text-red-700 dark:text-red-400 ring-red-200/60 dark:ring-red-700/40';
        });
}

document.addEventListener('DOMContentLoaded', function() {
    @foreach($bots as $bot)
        checkWebhook({{ $bot->id }});
    @endforeach

    const userId = {{ (int) auth()->id() }};
    if (!window.Echo || !userId) return;

    window.Echo.private('bots.' + userId).listen('BotStatusUpdated', (e) => {
        const badge = document.getElementById(`bot-status-badge-${e.bot_id}`);
        if (!badge) return;

        if (e.status === 'active') {
            badge.className = 'inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-green-100 dark:bg-green-500/15 text-green-700 dark:text-green-400 ring-1 ring-green-600/10 dark:ring-green-400/20';
            badge.innerHTML = '<span class="w-1.5 h-1.5 rounded-full bg-green-500 dark:bg-green-400 mr-1.5 animate-pulse"></span>Active';
        } else {
            badge.className = 'inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-white/10 dark:bg-gray-500/15 text-gray-300 dark:text-gray-400 ring-1 ring-gray-600/10 dark:ring-gray-400/20';
            badge.innerHTML = '<span class="w-1.5 h-1.5 rounded-full bg-gray-400 dark:bg-gray-500 mr-1.5"></span>Inactive';
        }
    });
});
</script>
@endsection