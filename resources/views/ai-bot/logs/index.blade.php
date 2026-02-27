@extends('layouts.app')

@section('title', 'AI Bot Logs')

@section('content')
<div class="space-y-6" x-data="{ selectedIds: [], selectAll: false }">

    {{-- Header --}}
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white">📊 AI Bot Logs</h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Activity and reply logs for your AI bots</p>
        </div>
        <div class="flex items-center space-x-2">
            {{-- Bulk Delete --}}
            <form action="{{ route('ai-bot.logs.bulk-delete') }}" method="POST" x-show="selectedIds.length > 0" x-cloak
                  onsubmit="return confirm('Delete selected logs?')">
                @csrf
                <template x-for="id in selectedIds" :key="id">
                    <input type="hidden" name="ids[]" :value="id">
                </template>
                <button type="submit" class="inline-flex items-center px-3 py-2 text-xs font-medium text-red-700 dark:text-red-400 bg-red-100 dark:bg-red-500/15 rounded-xl hover:bg-red-200 dark:hover:bg-red-500/25 transition">
                    <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    Delete (<span x-text="selectedIds.length"></span>)
                </button>
            </form>

            {{-- Delete All --}}
            <form action="{{ route('ai-bot.logs.delete-all') }}" method="POST" onsubmit="return confirm('Delete ALL logs? This cannot be undone.')">
                @csrf
                <button type="submit" class="inline-flex items-center px-3 py-2 text-xs font-medium text-red-700 dark:text-red-400 bg-red-100 dark:bg-red-500/15 rounded-xl hover:bg-red-200 dark:hover:bg-red-500/25 transition">
                    🗑️ Delete All
                </button>
            </form>
        </div>
    </div>

    {{-- Stats --}}
    <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
        <div class="glass-card p-3 text-center">
            <div class="text-lg font-bold text-gray-900 dark:text-white">{{ number_format($stats['total']) }}</div>
            <div class="text-[10px] text-gray-500 dark:text-gray-400">Total Logs</div>
        </div>
        <div class="glass-card p-3 text-center">
            <div class="text-lg font-bold text-green-600 dark:text-green-400">{{ number_format($stats['replies']) }}</div>
            <div class="text-[10px] text-gray-500 dark:text-gray-400">Replies Sent</div>
        </div>
        <div class="glass-card p-3 text-center">
            <div class="text-lg font-bold text-amber-600 dark:text-amber-400">{{ number_format($stats['no_match']) }}</div>
            <div class="text-[10px] text-gray-500 dark:text-gray-400">No Match</div>
        </div>
        <div class="glass-card p-3 text-center">
            <div class="text-lg font-bold text-purple-600 dark:text-purple-400">{{ number_format($stats['button_clicks']) }}</div>
            <div class="text-[10px] text-gray-500 dark:text-gray-400">Button Clicks</div>
        </div>
        <div class="glass-card p-3 text-center">
            <div class="text-lg font-bold text-red-600 dark:text-red-400">{{ number_format($stats['errors']) }}</div>
            <div class="text-[10px] text-gray-500 dark:text-gray-400">Errors</div>
        </div>
    </div>

    {{-- Filters --}}
    <div class="glass-card p-4">
        <form method="GET" class="flex flex-wrap gap-3 items-end">
            <div class="flex-1 min-w-[200px]">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search..."
                       class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white text-sm focus:ring-purple-500 focus:border-purple-500">
            </div>
            <div>
                <select name="bot_id" class="rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white text-sm focus:ring-purple-500 focus:border-purple-500">
                    <option value="">All Bots</option>
                    @foreach($bots as $bot)
                        <option value="{{ $bot->id }}" {{ request('bot_id') == $bot->id ? 'selected' : '' }}>{{ $bot->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <select name="action" class="rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white text-sm focus:ring-purple-500 focus:border-purple-500">
                    <option value="">All Actions</option>
                    <option value="replied" {{ request('action') === 'replied' ? 'selected' : '' }}>✅ Replied</option>
                    <option value="no_match" {{ request('action') === 'no_match' ? 'selected' : '' }}>❓ No Match</option>
                    <option value="default_reply" {{ request('action') === 'default_reply' ? 'selected' : '' }}>💬 Default Reply</option>
                    <option value="button_clicked" {{ request('action') === 'button_clicked' ? 'selected' : '' }}>🔘 Button Click</option>
                    <option value="start" {{ request('action') === 'start' ? 'selected' : '' }}>👋 /start</option>
                    <option value="error" {{ request('action') === 'error' ? 'selected' : '' }}>❌ Error</option>
                </select>
            </div>
            <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-purple-500 hover:bg-purple-600 rounded-xl transition">Filter</button>
            @if(request()->hasAny(['search', 'bot_id', 'action']))
                <a href="{{ route('ai-bot.logs.index') }}" class="px-4 py-2 text-sm font-medium text-gray-600 dark:text-gray-400 hover:text-gray-800 transition">Clear</a>
            @endif
        </form>
    </div>

    {{-- Logs Table --}}
    <div class="glass-card overflow-hidden">
        @if($logs->isEmpty())
            <div class="text-center py-12">
                <div class="text-4xl mb-3">📊</div>
                <p class="text-gray-500 dark:text-gray-400">No logs found.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 dark:bg-gray-800/50">
                        <tr>
                            <th class="px-3 py-3 text-left w-8">
                                <input type="checkbox" x-model="selectAll"
                                       @change="selectedIds = selectAll ? [...document.querySelectorAll('.log-checkbox')].map(el => el.value) : []"
                                       class="rounded border-gray-300 dark:border-gray-600 text-purple-500 focus:ring-purple-500">
                            </th>
                            <th class="px-4 py-3 text-left font-medium text-gray-600 dark:text-gray-400">Time</th>
                            <th class="px-4 py-3 text-left font-medium text-gray-600 dark:text-gray-400">Bot</th>
                            <th class="px-4 py-3 text-left font-medium text-gray-600 dark:text-gray-400">User</th>
                            <th class="px-4 py-3 text-left font-medium text-gray-600 dark:text-gray-400">Message</th>
                            <th class="px-4 py-3 text-left font-medium text-gray-600 dark:text-gray-400">Action</th>
                            <th class="px-4 py-3 text-left font-medium text-gray-600 dark:text-gray-400">Matched</th>
                            <th class="px-4 py-3 text-right font-medium text-gray-600 dark:text-gray-400"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-700/50">
                        @foreach($logs as $log)
                        @php
                            // Look up detected chat for profile photo
                            $detectedUser = $log->detectedUser;
                            $profileUrl = $detectedUser?->profile_photo_full_url;
                            $displayName = $log->first_name ?? $log->username ?? 'Unknown';
                            $initials = strtoupper(substr($displayName, 0, 2));
                        @endphp
                        <tr class="hover:bg-gray-50/50 dark:hover:bg-gray-800/30">
                            <td class="px-3 py-3">
                                <input type="checkbox" class="log-checkbox rounded border-gray-300 dark:border-gray-600 text-purple-500 focus:ring-purple-500"
                                       value="{{ $log->id }}"
                                       x-model="selectedIds"
                                       :checked="selectedIds.includes('{{ $log->id }}')">
                            </td>
                            <td class="px-4 py-3 text-xs text-gray-500 dark:text-gray-400 whitespace-nowrap">{{ $log->created_at->format('M d, H:i') }}</td>
                            <td class="px-4 py-3 text-xs text-gray-600 dark:text-gray-400">{{ $log->aiBot->name ?? '—' }}</td>
                            <td class="px-4 py-3">
                                <div class="flex items-center space-x-2.5">
                                    @if($profileUrl)
                                        <img src="{{ $profileUrl }}" alt="{{ $displayName }}" class="w-8 h-8 rounded-full object-cover flex-shrink-0 ring-2 ring-white dark:ring-gray-700">
                                    @else
                                        <div class="w-8 h-8 rounded-full bg-gradient-to-br from-purple-400 to-violet-500 flex items-center justify-center text-white text-[10px] font-bold flex-shrink-0">
                                            {{ $initials }}
                                        </div>
                                    @endif
                                    <div class="min-w-0">
                                        <div class="text-xs font-medium text-gray-900 dark:text-white truncate">{{ $displayName }}</div>
                                        @if($log->username)
                                            <div class="text-[10px] text-gray-500 dark:text-gray-400">{{ '@'.$log->username }}</div>
                                        @endif
                                        @if($log->user_id)
                                            <div class="text-[9px] text-gray-400 dark:text-gray-500">ID: {{ $log->user_id }}</div>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <div class="text-xs text-gray-700 dark:text-gray-300 truncate max-w-[200px]">{{ $log->incoming_text ?? '—' }}</div>
                            </td>
                            <td class="px-4 py-3">
                                @php
                                    $badge = $log->action_badge;
                                @endphp
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-medium {{ $badge['bg'] }} {{ $badge['text'] }}">
                                    {{ $badge['label'] }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-xs text-gray-600 dark:text-gray-400 truncate max-w-[120px]">{{ $log->matched_keyword ?? '—' }}</td>
                            <td class="px-4 py-3 text-right">
                                <form action="{{ route('ai-bot.logs.destroy', $log) }}" method="POST" onsubmit="return confirm('Delete?')">
                                    @csrf @method('DELETE')
                                    <button class="text-red-400 hover:text-red-600 dark:hover:text-red-300">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="px-4 py-3 border-t border-gray-100 dark:border-gray-700/50">
                {{ $logs->withQueryString()->links() }}
            </div>
        @endif
    </div>
</div>
@endsection