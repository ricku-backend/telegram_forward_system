@extends('layouts.app')

@section('title', 'Telegram Channels')

@section('content')
<div class="space-y-6 min-w-0">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div class="min-w-0">
            <h2 class="text-2xl sm:text-3xl font-bold bg-gradient-to-r from-blue-600 via-blue-700 to-cyan-600 dark:from-blue-400 dark:via-blue-500 dark:to-cyan-400 bg-clip-text text-transparent">
                Telegram Channels
            </h2>
            <p class="mt-1 text-sm text-gray-400 dark:text-gray-400">Manage your Telegram channels, member counts, and webhook events</p>
        </div>
        @can('manage_groups')
        <div class="flex-shrink-0">
            <a href="{{ route('channels.create') }}"
               class="inline-flex items-center px-5 py-2.5 rounded-xl bg-gradient-to-r from-blue-500 via-blue-600 to-cyan-500 dark:from-blue-600 dark:via-blue-700 dark:to-cyan-600 text-white font-medium shadow-lg shadow-blue-500/30 hover:shadow-xl hover:shadow-blue-500/40 hover:-translate-y-0.5 transition-all duration-200 text-sm">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Add Channel
            </a>
        </div>
        @endcan
    </div>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
        <div class="glass-card p-4 sm:p-5">
            <p class="text-xs font-medium text-gray-400 dark:text-gray-400 uppercase tracking-wider">Total Channels</p>
            <p id="channels-stat-total" class="text-2xl font-bold text-white mt-2">{{ $stats['total'] }}</p>
        </div>
        <div class="glass-card p-4 sm:p-5">
            <p class="text-xs font-medium text-gray-400 dark:text-gray-400 uppercase tracking-wider">Active</p>
            <p id="channels-stat-active" class="text-2xl font-bold text-green-600 dark:text-green-400 mt-2">{{ $stats['active'] }}</p>
        </div>
        <div class="glass-card p-4 sm:p-5">
            <p class="text-xs font-medium text-gray-400 dark:text-gray-400 uppercase tracking-wider">Inactive</p>
            <p id="channels-stat-inactive" class="text-2xl font-bold text-gray-400 dark:text-gray-400 mt-2">{{ $stats['inactive'] }}</p>
        </div>
        <div class="glass-card p-4 sm:p-5">
            <p class="text-xs font-medium text-gray-400 dark:text-gray-400 uppercase tracking-wider">Total Members</p>
            <p id="channels-stat-members" class="text-2xl font-bold text-cyan-600 dark:text-cyan-400 mt-2">{{ number_format($stats['total_members']) }}</p>
        </div>
    </div>

    @if(session('success'))
    <div class="rounded-xl bg-green-50 dark:bg-green-900/20 p-4 ring-1 ring-green-200 dark:ring-green-800">
        <p class="text-sm text-green-700 dark:text-green-400">{{ session('success') }}</p>
    </div>
    @endif

    @if($errors->any())
    <div class="rounded-xl bg-red-50 dark:bg-red-900/20 p-4 ring-1 ring-red-200 dark:ring-red-800">
        <p class="text-sm text-red-700 dark:text-red-400">{{ $errors->first() }}</p>
    </div>
    @endif

    <div class="glass-card overflow-hidden">
        @if($channels->count())
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                <thead class="bg-white/5/50 dark:bg-white/5/30">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-400 dark:text-gray-400 uppercase tracking-wider">Channel</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-400 dark:text-gray-400 uppercase tracking-wider">Username</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-400 dark:text-gray-400 uppercase tracking-wider">Members</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-400 dark:text-gray-400 uppercase tracking-wider">Status</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-400 dark:text-gray-400 uppercase tracking-wider">Bot</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-400 dark:text-gray-400 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @foreach($channels as $channel)
                    <tr class="hover:bg-white/10/50 dark:hover:bg-gray-800/30 transition-colors" data-channel-id="{{ $channel->id }}">
                        <td class="px-4 py-3">
                            <div class="text-sm font-medium text-white">{{ $channel->channel_name }}</div>
                            <div class="text-xs text-gray-400 dark:text-gray-400 font-mono">{{ $channel->channel_id }}</div>
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-300">
                            {{ $channel->channel_username ? '@' . $channel->channel_username : '—' }}
                        </td>
                        <td id="channel-member-count-{{ $channel->id }}" class="px-4 py-3 text-sm text-gray-300">{{ number_format($channel->member_count) }}</td>
                        <td class="px-4 py-3">
                            @if($channel->is_active)
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-green-100 dark:bg-green-500/15 text-green-700 dark:text-green-400">Active</span>
                            @else
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-white/10 dark:bg-gray-500/15 text-gray-300 dark:text-gray-400">Inactive</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-300">{{ $channel->bot->name ?? 'Unknown Bot' }}</td>
                        <td class="px-4 py-3 text-right">
                            <div class="inline-flex items-center gap-2">
                                <a href="{{ route('channels.show', $channel) }}" class="px-3 py-1.5 rounded-lg text-xs font-medium bg-blue-50 dark:bg-blue-900/20 text-blue-700 dark:text-blue-400">View</a>
                                @can('manage_groups')
                                <a href="{{ route('channels.edit', $channel) }}" class="px-3 py-1.5 rounded-lg text-xs font-medium bg-white/5 dark:bg-white/5/60 text-gray-300">Edit</a>
                                <form method="POST" action="{{ route('channels.toggle', $channel) }}" class="inline">
                                    @csrf
                                    <button type="submit" class="px-3 py-1.5 rounded-lg text-xs font-medium bg-amber-50 dark:bg-amber-900/20 text-amber-700 dark:text-amber-400">Toggle</button>
                                </form>
                                <form method="POST" action="{{ route('channels.sync', $channel) }}" class="inline">
                                    @csrf
                                    <button type="submit" class="px-3 py-1.5 rounded-lg text-xs font-medium bg-cyan-50 dark:bg-cyan-900/20 text-cyan-700 dark:text-cyan-400">Sync</button>
                                </form>
                                <form method="POST" action="{{ route('channels.destroy', $channel) }}" class="inline" onsubmit="return confirm('Deactivate this channel?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-3 py-1.5 rounded-lg text-xs font-medium bg-red-50 dark:bg-red-900/20 text-red-700 dark:text-red-400">Delete</button>
                                </form>
                                @endcan
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-white/10 dark:dark:border-white/12">
            {{ $channels->links() }}
        </div>
        @else
        <div class="p-12 sm:p-16 text-center">
            <div class="flex items-center justify-center w-16 h-16 mx-auto rounded-2xl bg-gradient-to-br from-blue-100 to-cyan-100 dark:from-blue-900/40 dark:to-cyan-900/40 mb-5">
                <svg class="w-8 h-8 text-blue-500 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5h16M4 12h16M4 19h16"/>
                </svg>
            </div>
            <h3 class="text-lg font-semibold text-white">No channels yet</h3>
            <p class="mt-2 text-sm text-gray-400 dark:text-gray-400 max-w-sm mx-auto">Create your first channel to track channel events and forwarding activity.</p>
            @can('manage_groups')
            <div class="mt-6">
                <a href="{{ route('channels.create') }}"
                   class="inline-flex items-center px-6 py-3 rounded-xl bg-gradient-to-r from-blue-500 via-blue-600 to-cyan-500 dark:from-blue-600 dark:via-blue-700 dark:to-cyan-600 text-white font-medium shadow-lg shadow-blue-500/30 hover:shadow-xl hover:shadow-blue-500/40 hover:-translate-y-0.5 transition-all duration-200 text-sm">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Add Your First Channel
                </a>
            </div>
            @endcan
        </div>
        @endif
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const userId = {{ (int) auth()->id() }};
    if (!window.Echo || !userId) return;

    window.Echo.private('channels.' + userId).listen('ChannelMemberUpdated', (e) => {
        const rowCountEl = document.getElementById(`channel-member-count-${e.channel_id}`);
        if (!rowCountEl) return;

        const previousCount = parseInt((rowCountEl.textContent || '0').replace(/[^0-9]/g, ''), 10) || 0;
        const nextCount = Number.isFinite(Number(e.member_count)) ? Number(e.member_count) : previousCount;

        rowCountEl.textContent = new Intl.NumberFormat().format(nextCount);

        const totalMembersEl = document.getElementById('channels-stat-members');
        if (totalMembersEl) {
            const currentTotal = parseInt((totalMembersEl.textContent || '0').replace(/[^0-9]/g, ''), 10) || 0;
            const delta = nextCount - previousCount;
            totalMembersEl.textContent = new Intl.NumberFormat().format(Math.max(0, currentTotal + delta));
        }
    });
});
</script>
@endsection
