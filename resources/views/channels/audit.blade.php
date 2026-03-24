@extends('layouts.app')

@section('title', 'Channel Audit Logs')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-2xl sm:text-3xl font-bold bg-gradient-to-r from-blue-600 via-blue-700 to-cyan-600 dark:from-blue-400 dark:via-blue-500 dark:to-cyan-400 bg-clip-text text-transparent">
                Channel Audit Logs - {{ $channel->channel_name }}
            </h2>
            <p class="mt-1 text-sm text-gray-400 dark:text-gray-400">Filter events and export CSV</p>
        </div>
        <a href="{{ route('channels.audit', [$channel, 'export' => 'csv'] + request()->query()) }}" class="inline-flex items-center px-4 py-2 rounded-xl text-sm font-medium text-gray-300 ring-1 ring-gray-200 dark:ring-gray-700 hover:bg-white/10 dark:hover:bg-gray-700/50 transition-colors">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
            Export CSV
        </a>
    </div>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
        <div class="glass-card p-4 sm:p-5">
            <p class="text-xs font-medium text-gray-400 dark:text-gray-400 uppercase tracking-wider">Joined (Today/Week)</p>
            <p class="text-xl font-bold text-green-600 dark:text-green-400 mt-2">{{ $stats['joined_today'] }} / {{ $stats['joined_week'] }}</p>
        </div>
        <div class="glass-card p-4 sm:p-5">
            <p class="text-xs font-medium text-gray-400 dark:text-gray-400 uppercase tracking-wider">Left (Today/Week)</p>
            <p class="text-xl font-bold text-red-600 dark:text-red-400 mt-2">{{ $stats['left_today'] }} / {{ $stats['left_week'] }}</p>
        </div>
        <div class="glass-card p-4 sm:p-5">
            <p class="text-xs font-medium text-gray-400 dark:text-gray-400 uppercase tracking-wider">Current Member Count</p>
            <p class="text-xl font-bold text-cyan-600 dark:text-cyan-400 mt-2">{{ number_format($stats['member_count']) }}</p>
        </div>
        <div class="glass-card p-4 sm:p-5">
            <p class="text-xs font-medium text-gray-400 dark:text-gray-400 uppercase tracking-wider">Messages Forwarded</p>
            <p class="text-xl font-bold text-blue-600 dark:text-blue-400 mt-2">{{ $stats['messages_forwarded'] }}</p>
        </div>
    </div>

    <div class="glass-card p-4 sm:p-6">
        <form method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
            <div>
                <label class="block text-xs font-medium text-gray-400 dark:text-gray-400 mb-1">Event Type</label>
                <select name="event_type" class="w-full px-3 py-2 rounded-xl border border-white/10 dark:border-white/10 bg-white/5 dark:bg-white/5 text-white text-sm focus:ring-2 focus:ring-blue-500">
                    <option value="">All</option>
                    @foreach(['member_joined','member_left','message_forwarded','message_received','member_count_updated','channel_connected','channel_disconnected','admin_promoted','admin_demoted'] as $type)
                    <option value="{{ $type }}" {{ request('event_type') === $type ? 'selected' : '' }}>{{ $type }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-400 dark:text-gray-400 mb-1">From</label>
                <input type="date" name="date_from" value="{{ request('date_from') }}" class="w-full px-3 py-2 rounded-xl border border-white/10 dark:border-white/10 bg-white/5 dark:bg-white/5 text-white text-sm focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-400 dark:text-gray-400 mb-1">To</label>
                <input type="date" name="date_to" value="{{ request('date_to') }}" class="w-full px-3 py-2 rounded-xl border border-white/10 dark:border-white/10 bg-white/5 dark:bg-white/5 text-white text-sm focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-400 dark:text-gray-400 mb-1">Username</label>
                <input type="text" name="username" value="{{ request('username') }}" placeholder="username" class="w-full px-3 py-2 rounded-xl border border-white/10 dark:border-white/10 bg-white/5 dark:bg-white/5 text-white text-sm focus:ring-2 focus:ring-blue-500">
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="px-4 py-2 rounded-xl bg-gradient-to-r from-blue-500 to-cyan-500 text-white text-sm font-medium shadow-lg shadow-blue-500/25 hover:shadow-xl transition-all">Filter</button>
                <a href="{{ route('channels.audit', $channel) }}" class="px-3 py-2 rounded-xl text-sm text-gray-400 dark:text-gray-400 hover:bg-white/10 dark:hover:bg-gray-700/50 ring-1 ring-gray-200 dark:ring-gray-700">Clear</a>
            </div>
        </form>
    </div>

    <div class="glass-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                <thead class="bg-white/5/50 dark:bg-white/5/30">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-400 dark:text-gray-400 uppercase tracking-wider">Event</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-400 dark:text-gray-400 uppercase tracking-wider">Timestamp</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-400 dark:text-gray-400 uppercase tracking-wider">User</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-400 dark:text-gray-400 uppercase tracking-wider">Member Count Change</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-400 dark:text-gray-400 uppercase tracking-wider">Message</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse($logs as $log)
                    @php
                        $badge = match($log->event_type) {
                            'member_joined' => 'bg-green-100 dark:bg-green-500/15 text-green-700 dark:text-green-400',
                            'member_left' => 'bg-red-100 dark:bg-red-500/15 text-red-700 dark:text-red-400',
                            'message_forwarded', 'message_received' => 'bg-blue-100 dark:bg-blue-500/15 text-blue-700 dark:text-blue-400',
                            'admin_promoted', 'admin_demoted' => 'bg-amber-100 dark:bg-amber-500/15 text-amber-700 dark:text-amber-400',
                            default => 'bg-white/10 dark:bg-gray-700 text-gray-300',
                        };
                    @endphp
                    <tr class="hover:bg-white/10/50 dark:hover:bg-gray-800/30 transition-colors">
                        <td class="px-4 py-3"><span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium {{ $badge }}">{{ $log->event_type }}</span></td>
                        <td class="px-4 py-3 text-xs text-gray-400 dark:text-gray-400">
                            <div>{{ $log->occurred_at?->format('M d, Y H:i') }}</div>
                            <div>{{ $log->occurred_at?->diffForHumans() }}</div>
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-300">{{ $log->username ? '@' . $log->username : (trim(($log->first_name ?? '') . ' ' . ($log->last_name ?? '')) ?: 'System') }}</td>
                        <td class="px-4 py-3 text-sm text-gray-300">{{ is_null($log->member_count_before) && is_null($log->member_count_after) ? '—' : ($log->member_count_before . ' -> ' . $log->member_count_after) }}</td>
                        <td class="px-4 py-3 text-sm text-gray-400 dark:text-gray-400 max-w-[280px]">
                            @if($log->event_type === 'member_joined')
                            <div class="truncate">{{ data_get($log->metadata, 'welcome_message') ?: $log->message_text ?: '—' }}</div>
                            <div class="text-xs mt-1 text-gray-400 dark:text-gray-400">Join date: {{ data_get($log->metadata, 'joined_at') ? \Illuminate\Support\Carbon::parse(data_get($log->metadata, 'joined_at'))->format('M d, Y H:i') : ($log->occurred_at?->format('M d, Y H:i') ?: '—') }}</div>
                            @else
                            <div class="truncate">{{ $log->message_text ?: ($log->forwarded_to ? 'Forwarded to ' . $log->forwarded_to : '—') }}</div>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-sm text-gray-400 dark:text-gray-400">No audit logs found</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-white/10 dark:dark:border-white/12">
            {{ $logs->links() }}
        </div>
    </div>
</div>
@endsection
