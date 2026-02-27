@extends('layouts.app')

@section('title', 'AI Bot Logs')

@section('content')
<div class="space-y-6" x-data="{ selectedIds: [], selectAll: false }">

    {{-- Header --}}
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-3xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-purple-600 to-blue-500 dark:from-purple-400 dark:to-blue-300 tracking-tight">
                📊 AI Bot Logs
            </h2>
            <p class="text-sm font-medium text-gray-500 dark:text-gray-400 mt-1">Activity and reply logs for your AI bots</p>
        </div>
        <div class="flex items-center space-x-3">
            {{-- Bulk Delete --}}
            <form action="{{ route('ai-bot.logs.bulk-delete') }}" method="POST" x-show="selectedIds.length > 0" x-cloak
                  onsubmit="return confirm('Delete selected logs?')">
                @csrf
                <template x-for="id in selectedIds" :key="id">
                    <input type="hidden" name="ids[]" :value="id">
                </template>
                <button type="submit" class="inline-flex items-center px-4 py-2 text-sm font-semibold text-red-600 dark:text-red-400 bg-red-50 dark:bg-red-500/10 border border-red-200 dark:border-red-500/20 backdrop-blur-md rounded-2xl hover:bg-red-100 dark:hover:bg-red-500/20 shadow-sm transition-all duration-300">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    Delete (<span x-text="selectedIds.length"></span>)
                </button>
            </form>

            {{-- Delete All --}}
            <form action="{{ route('ai-bot.logs.delete-all') }}" method="POST" onsubmit="return confirm('Delete ALL logs? This cannot be undone.')">
                @csrf
                <button type="submit" class="inline-flex items-center px-4 py-2 text-sm font-semibold text-red-600 dark:text-red-400 bg-red-50/80 dark:bg-red-500/10 border border-red-200/80 dark:border-red-500/20 backdrop-blur-md rounded-2xl hover:bg-red-100 dark:hover:bg-red-500/20 shadow-sm transition-all duration-300">
                    🗑️ Delete All
                </button>
            </form>
        </div>
    </div>

    {{-- Stats --}}
    <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
        <div class="bg-white/60 dark:bg-gray-800/40 backdrop-blur-xl border border-white/60 dark:border-gray-700/50 shadow-lg shadow-gray-200/20 dark:shadow-black/20 rounded-3xl p-5 text-center transform hover:-translate-y-1 transition-all duration-300">
            <div class="text-3xl font-black text-gray-800 dark:text-gray-100">{{ number_format($stats['total']) }}</div>
            <div class="text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400 mt-1">Total Logs</div>
        </div>
        <div class="bg-white/60 dark:bg-gray-800/40 backdrop-blur-xl border border-white/60 dark:border-gray-700/50 shadow-lg shadow-gray-200/20 dark:shadow-black/20 rounded-3xl p-5 text-center transform hover:-translate-y-1 transition-all duration-300">
            <div class="text-3xl font-black text-emerald-500 dark:text-emerald-400">{{ number_format($stats['replies']) }}</div>
            <div class="text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400 mt-1">Replies Sent</div>
        </div>
        <div class="bg-white/60 dark:bg-gray-800/40 backdrop-blur-xl border border-white/60 dark:border-gray-700/50 shadow-lg shadow-gray-200/20 dark:shadow-black/20 rounded-3xl p-5 text-center transform hover:-translate-y-1 transition-all duration-300">
            <div class="text-3xl font-black text-amber-500 dark:text-amber-400">{{ number_format($stats['no_match']) }}</div>
            <div class="text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400 mt-1">No Match</div>
        </div>
        <div class="bg-white/60 dark:bg-gray-800/40 backdrop-blur-xl border border-white/60 dark:border-gray-700/50 shadow-lg shadow-gray-200/20 dark:shadow-black/20 rounded-3xl p-5 text-center transform hover:-translate-y-1 transition-all duration-300">
            <div class="text-3xl font-black text-purple-500 dark:text-purple-400">{{ number_format($stats['button_clicks']) }}</div>
            <div class="text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400 mt-1">Button Clicks</div>
        </div>
        <div class="bg-white/60 dark:bg-gray-800/40 backdrop-blur-xl border border-white/60 dark:border-gray-700/50 shadow-lg shadow-gray-200/20 dark:shadow-black/20 rounded-3xl p-5 text-center transform hover:-translate-y-1 transition-all duration-300">
            <div class="text-3xl font-black text-rose-500 dark:text-rose-400">{{ number_format($stats['errors']) }}</div>
            <div class="text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400 mt-1">Errors</div>
        </div>
    </div>

    {{-- Filters --}}
    <div class="bg-white/60 dark:bg-gray-800/40 backdrop-blur-xl border border-white/60 dark:border-gray-700/50 shadow-lg shadow-gray-200/20 dark:shadow-black/20 rounded-3xl p-5">
        <form method="GET" class="flex flex-wrap gap-4 items-center">
            <div class="flex-1 min-w-[200px]">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search logs..."
                       class="w-full bg-white/50 dark:bg-gray-900/50 backdrop-blur-sm rounded-2xl border-gray-200 dark:border-gray-700 dark:text-white text-sm focus:ring-2 focus:ring-purple-500/50 focus:border-purple-500 transition-all shadow-inner">
            </div>
            <div>
                <select name="bot_id" class="bg-white/50 dark:bg-gray-900/50 backdrop-blur-sm rounded-2xl border-gray-200 dark:border-gray-700 dark:text-white text-sm focus:ring-2 focus:ring-purple-500/50 focus:border-purple-500 transition-all shadow-inner">
                    <option value="">All Bots</option>
                    @foreach($bots as $bot)
                        <option value="{{ $bot->id }}" {{ request('bot_id') == $bot->id ? 'selected' : '' }}>{{ $bot->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <select name="action" class="bg-white/50 dark:bg-gray-900/50 backdrop-blur-sm rounded-2xl border-gray-200 dark:border-gray-700 dark:text-white text-sm focus:ring-2 focus:ring-purple-500/50 focus:border-purple-500 transition-all shadow-inner">
                    <option value="">All Actions</option>
                    <option value="replied" {{ request('action') === 'replied' ? 'selected' : '' }}>✅ Replied</option>
                    <option value="no_match" {{ request('action') === 'no_match' ? 'selected' : '' }}>❓ No Match</option>
                    <option value="default_reply" {{ request('action') === 'default_reply' ? 'selected' : '' }}>💬 Default Reply</option>
                    <option value="button_clicked" {{ request('action') === 'button_clicked' ? 'selected' : '' }}>🔘 Button Click</option>
                    <option value="start" {{ request('action') === 'start' ? 'selected' : '' }}>👋 /start</option>
                    <option value="error" {{ request('action') === 'error' ? 'selected' : '' }}>❌ Error</option>
                </select>
            </div>
            <button type="submit" class="px-6 py-2.5 text-sm font-bold text-white bg-gradient-to-r from-purple-500 to-indigo-500 hover:from-purple-600 hover:to-indigo-600 rounded-2xl shadow-md shadow-purple-500/30 hover:shadow-lg hover:shadow-purple-500/50 transition-all duration-300">
                Filter
            </button>
            @if(request()->hasAny(['search', 'bot_id', 'action']))
                <a href="{{ route('ai-bot.logs.index') }}" class="px-5 py-2.5 text-sm font-medium text-gray-600 dark:text-gray-300 bg-gray-100/50 dark:bg-gray-700/50 hover:bg-gray-200/80 dark:hover:bg-gray-600/80 rounded-2xl backdrop-blur-md transition-all duration-300">
                    Clear
                </a>
            @endif
        </form>
    </div>

    {{-- Logs Table --}}
    <div class="bg-white/60 dark:bg-gray-800/40 backdrop-blur-xl border border-white/60 dark:border-gray-700/50 shadow-lg shadow-gray-200/20 dark:shadow-black/20 rounded-3xl overflow-hidden">
        @if($logs->isEmpty())
            <div class="text-center py-16">
                <div class="text-6xl mb-4 drop-shadow-md">📊</div>
                <h3 class="text-lg font-bold text-gray-800 dark:text-gray-200">No logs found</h3>
                <p class="text-gray-500 dark:text-gray-400 mt-1">Try adjusting your filters or check back later.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-white/40 dark:bg-gray-900/40 backdrop-blur-md border-b border-gray-200/50 dark:border-gray-700/50">
                        <tr>
                            <th class="px-4 py-4 text-left w-8">
                                <input type="checkbox" x-model="selectAll"
                                       @change="selectedIds = selectAll ? [...document.querySelectorAll('.log-checkbox')].map(el => el.value) : []"
                                       class="rounded-md border-gray-300 dark:border-gray-600 text-purple-500 focus:ring-purple-500 dark:bg-gray-800">
                            </th>
                            <th class="px-4 py-4 text-left font-semibold text-gray-700 dark:text-gray-300 tracking-wide">Time</th>
                            <th class="px-4 py-4 text-left font-semibold text-gray-700 dark:text-gray-300 tracking-wide">Bot</th>
                            <th class="px-4 py-4 text-left font-semibold text-gray-700 dark:text-gray-300 tracking-wide">User</th>
                            <th class="px-4 py-4 text-left font-semibold text-gray-700 dark:text-gray-300 tracking-wide">Message</th>
                            <th class="px-4 py-4 text-left font-semibold text-gray-700 dark:text-gray-300 tracking-wide">Action</th>
                            <th class="px-4 py-4 text-left font-semibold text-gray-700 dark:text-gray-300 tracking-wide">Matched</th>
                            <th class="px-4 py-4 text-right font-semibold text-gray-700 dark:text-gray-300 tracking-wide"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100/50 dark:divide-gray-700/30">
                        @foreach($logs as $log)
                        @php
                            // Look up detected chat for profile photo
                            $detectedUser = $log->detectedUser;
                            $profileUrl = $detectedUser?->profile_photo_full_url;
                            $displayName = $log->first_name ?? $log->username ?? 'Unknown';
                            $initials = strtoupper(substr($displayName, 0, 2));
                        @endphp
                        <tr class="hover:bg-white/50 dark:hover:bg-gray-700/30 transition-colors duration-200">
                            <td class="px-4 py-3.5">
                                <input type="checkbox" class="log-checkbox rounded-md border-gray-300 dark:border-gray-600 text-purple-500 focus:ring-purple-500 dark:bg-gray-800"
                                       value="{{ $log->id }}"
                                       x-model="selectedIds"
                                       :checked="selectedIds.includes('{{ $log->id }}')">
                            </td>
                            <td class="px-4 py-3.5 text-xs font-medium text-gray-500 dark:text-gray-400 whitespace-nowrap">
                                {{ $log->created_at->format('M d, H:i') }}
                            </td>
                            <td class="px-4 py-3.5 text-xs font-semibold text-gray-700 dark:text-gray-300">
                                <span class="bg-gray-100 dark:bg-gray-800 px-2.5 py-1 rounded-lg border border-gray-200 dark:border-gray-700">{{ $log->aiBot->name ?? '—' }}</span>
                            </td>
                            <td class="px-4 py-3.5">
                                <div class="flex items-center space-x-3">
                                    @if($profileUrl)
                                        <img src="{{ $profileUrl }}" alt="{{ $displayName }}" class="w-9 h-9 rounded-full object-cover flex-shrink-0 ring-2 ring-white/50 dark:ring-gray-700/50 shadow-sm">
                                    @else
                                        <div class="w-9 h-9 rounded-full bg-gradient-to-br from-purple-400 to-indigo-500 flex items-center justify-center text-white text-[11px] font-bold flex-shrink-0 shadow-sm ring-2 ring-white/50 dark:ring-gray-700/50">
                                            {{ $initials }}
                                        </div>
                                    @endif
                                    <div class="min-w-0">
                                        <div class="text-sm font-bold text-gray-900 dark:text-white truncate">{{ $displayName }}</div>
                                        @if($log->username)
                                            <div class="text-[11px] font-medium text-purple-500 dark:text-purple-400">{{ '@'.$log->username }}</div>
                                        @endif
                                        @if($log->user_id)
                                            <div class="text-[10px] text-gray-400 dark:text-gray-500 mt-0.5">ID: {{ $log->user_id }}</div>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3.5">
                                <div class="text-sm text-gray-700 dark:text-gray-300 truncate max-w-[250px] font-medium">{{ $log->incoming_text ?? '—' }}</div>
                            </td>
                            <td class="px-4 py-3.5">
                                @php
                                    $badge = $log->action_badge;
                                @endphp
                                <span class="inline-flex items-center px-2.5 py-1 rounded-xl text-[11px] font-bold shadow-sm backdrop-blur-sm border border-white/20 {{ $badge['bg'] }} {{ $badge['text'] }}">
                                    {{ $badge['label'] }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5 text-xs font-medium text-gray-600 dark:text-gray-400 truncate max-w-[150px]">
                                {{ $log->matched_keyword ?? '—' }}
                            </td>
                            <td class="px-4 py-3.5 text-right">
                                <form action="{{ route('ai-bot.logs.destroy', $log) }}" method="POST" onsubmit="return confirm('Delete this log?')">
                                    @csrf @method('DELETE')
                                    <button class="p-2 text-gray-400 hover:text-red-500 dark:text-gray-500 dark:hover:text-red-400 bg-white/50 dark:bg-gray-800/50 hover:bg-red-50 dark:hover:bg-red-500/10 rounded-xl transition-all duration-200">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="px-5 py-4 bg-white/30 dark:bg-gray-900/30 border-t border-gray-100/50 dark:border-gray-700/50 backdrop-blur-md">
                {{ $logs->withQueryString()->links() }}
            </div>
        @endif
    </div>
</div>
@endsection