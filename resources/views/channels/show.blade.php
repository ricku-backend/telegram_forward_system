@extends('layouts.app')

@section('title', 'Channel Details')

@section('content')
<div class="space-y-6" x-data="{ tab: 'overview' }">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-2xl sm:text-3xl font-bold bg-gradient-to-r from-blue-600 via-blue-700 to-cyan-600 dark:from-blue-400 dark:via-blue-500 dark:to-cyan-400 bg-clip-text text-transparent">
                {{ $channel->channel_name }}
            </h2>
            <p class="mt-1 text-sm text-gray-400 dark:text-gray-400">
                {{ $channel->channel_username ? '@' . $channel->channel_username : 'No username' }} • {{ $channel->channel_id }}
            </p>
        </div>
        <div class="flex items-center gap-2">
            @can('manage_groups')
            <form action="{{ route('channels.sync', $channel) }}" method="POST">
                @csrf
                <button type="submit" class="inline-flex items-center px-4 py-2 rounded-xl text-sm font-medium bg-cyan-50 dark:bg-cyan-900/20 text-cyan-700 dark:text-cyan-400 ring-1 ring-cyan-200/60 dark:ring-cyan-700/40">Sync Member Count</button>
            </form>
            <a href="{{ route('channels.edit', $channel) }}" class="inline-flex items-center px-4 py-2 rounded-xl text-sm font-medium bg-white/5 dark:bg-white/5/60 text-gray-300 ring-1 ring-white/10 dark:ring-gray-700/60">Edit</a>
            @endcan
        </div>
    </div>

    <div class="glass-card p-6">
        <div class="grid grid-cols-2 lg:grid-cols-5 gap-4 text-sm">
            <div>
                <p class="text-gray-400 dark:text-gray-400">Bot</p>
                <p class="font-semibold text-white">{{ $channel->bot->name ?? 'Unknown' }}</p>
            </div>
            <div>
                <p class="text-gray-400 dark:text-gray-400">Members</p>
                <p class="font-semibold text-white">{{ number_format($channel->member_count) }}</p>
            </div>
            <div>
                <p class="text-gray-400 dark:text-gray-400">Status</p>
                <p class="font-semibold {{ $channel->is_active ? 'text-green-600 dark:text-green-400' : 'text-gray-400 dark:text-gray-400' }}">{{ $channel->is_active ? 'Active' : 'Inactive' }}</p>
            </div>
            <div>
                <p class="text-gray-400 dark:text-gray-400">Webhook</p>
                <p class="font-semibold {{ $channel->webhook_connected ? 'text-green-600 dark:text-green-400' : 'text-amber-600 dark:text-amber-400' }}">{{ $channel->webhook_connected ? 'Connected' : 'Not Connected' }}</p>
            </div>
            <div>
                <p class="text-gray-400 dark:text-gray-400">Description</p>
                <p class="font-semibold text-white truncate">{{ $channel->description ?: '—' }}</p>
            </div>
        </div>
    </div>

    <div class="glass-card p-2 inline-flex items-center gap-2">
        <button @click="tab='overview'" :class="tab==='overview' ? 'bg-blue-600 text-white' : 'text-gray-300 dark:text-gray-300'" class="px-4 py-2 rounded-lg text-sm font-medium transition-colors">Overview</button>
        <button @click="tab='audit'" :class="tab==='audit' ? 'bg-blue-600 text-white' : 'text-gray-300 dark:text-gray-300'" class="px-4 py-2 rounded-lg text-sm font-medium transition-colors">Audit Logs</button>
    </div>

    <div x-show="tab==='overview'" class="space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="glass-card p-5">
                <p class="text-xs uppercase tracking-wider text-gray-400 dark:text-gray-400">Joins Today</p>
                <p id="joinsToday" class="text-2xl mt-2 font-bold text-green-600 dark:text-green-400">0</p>
            </div>
            <div class="glass-card p-5">
                <p class="text-xs uppercase tracking-wider text-gray-400 dark:text-gray-400">Leaves Today</p>
                <p id="leavesToday" class="text-2xl mt-2 font-bold text-red-600 dark:text-red-400">0</p>
            </div>
            <div class="glass-card p-5">
                <p class="text-xs uppercase tracking-wider text-gray-400 dark:text-gray-400">Messages Forwarded (Week)</p>
                <p id="forwardedWeek" class="text-2xl mt-2 font-bold text-blue-600 dark:text-blue-400">0</p>
            </div>
        </div>

        <div class="glass-card p-6">
            <h3 class="text-lg font-semibold text-white mb-4">Member Count (Last 30 Days)</h3>
            <canvas id="memberCountChart" height="110"></canvas>
        </div>
    </div>

    <div x-show="tab==='audit'" class="space-y-4">
        <div class="flex justify-end">
            <a href="{{ route('channels.audit', $channel) }}" class="inline-flex items-center px-4 py-2 rounded-xl text-sm font-medium bg-white/5 dark:bg-white/5/60 text-gray-300 ring-1 ring-white/10 dark:ring-gray-700/60">Open Full Audit Logs</a>
        </div>

        <div class="glass-card overflow-hidden">
            <div class="divide-y divide-gray-200 dark:divide-gray-700">
                @forelse($recentLogs as $log)
                <div class="px-4 py-3 flex items-center justify-between gap-3">
                    <div>
                        <p class="text-sm font-medium text-white">{{ $log->event_type }}</p>
                        <p class="text-xs text-gray-400 dark:text-gray-400">{{ $log->username ? '@' . $log->username : ($log->first_name ?? 'System') }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-xs text-gray-400 dark:text-gray-400">{{ $log->occurred_at?->diffForHumans() }}</p>
                        <p class="text-xs text-gray-400 dark:text-gray-400">{{ $log->occurred_at?->format('M d, H:i') }}</p>
                    </div>
                </div>
                @empty
                <div class="px-4 py-8 text-center text-sm text-gray-400 dark:text-gray-400">No logs yet</div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
(async function () {
    try {
        const response = await fetch("{{ route('channels.audit.summary', $channel) }}");
        const data = await response.json();

        document.getElementById('joinsToday').textContent = data.joins_today ?? 0;
        document.getElementById('leavesToday').textContent = data.leaves_today ?? 0;
        document.getElementById('forwardedWeek').textContent = data.messages_forwarded ?? 0;

        const chartData = data.chart_30d || [];
        const labels = chartData.map(item => item.date);
        const values = chartData.map(item => item.member_count);

        const ctx = document.getElementById('memberCountChart');
        if (!ctx) return;

        new Chart(ctx, {
            type: 'line',
            data: {
                labels,
                datasets: [{
                    label: 'Members',
                    data: values,
                    borderColor: '#38bdf8',
                    backgroundColor: 'rgba(56, 189, 248, 0.2)',
                    fill: true,
                    tension: 0.35,
                }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                scales: {
                    y: { beginAtZero: true },
                },
            },
        });
    } catch (e) {
        console.error(e);
    }
})();
</script>
@endsection
