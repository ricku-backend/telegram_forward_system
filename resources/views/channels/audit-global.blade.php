@extends('layouts.app')

@section('title', 'Global Channel Audit Logs')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-2xl sm:text-3xl font-bold bg-gradient-to-r from-blue-600 via-blue-700 to-cyan-600 dark:from-blue-400 dark:via-blue-500 dark:to-cyan-400 bg-clip-text text-transparent">
                Global Channel Audit Logs
            </h2>
            <p class="mt-1 text-sm text-gray-400 dark:text-gray-400">Full event history across all channels</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('channels.audit.global', ['export' => 'csv'] + request()->query()) }}" class="inline-flex items-center px-4 py-2 rounded-xl text-sm font-medium text-gray-300 ring-1 ring-gray-200 dark:ring-gray-700 hover:bg-white/10 dark:hover:bg-gray-700/50 transition-colors">
                Export CSV
            </a>
            <a href="{{ route('channels.audit.global', ['export' => 'zip'] + request()->query()) }}" class="inline-flex items-center px-4 py-2 rounded-xl text-sm font-medium text-gray-300 ring-1 ring-gray-200 dark:ring-gray-700 hover:bg-white/10 dark:hover:bg-gray-700/50 transition-colors">
                Export ZIP
            </a>
            <button type="button" onclick="exportAuditAsPdf()" class="inline-flex items-center px-4 py-2 rounded-xl text-sm font-medium text-gray-300 ring-1 ring-gray-200 dark:ring-gray-700 hover:bg-white/10 dark:hover:bg-gray-700/50 transition-colors">
                Export PDF
            </button>
            <button type="button" onclick="exportAuditAsPng()" class="inline-flex items-center px-4 py-2 rounded-xl text-sm font-medium text-gray-300 ring-1 ring-gray-200 dark:ring-gray-700 hover:bg-white/10 dark:hover:bg-gray-700/50 transition-colors">
                Export PNG
            </button>
        </div>
    </div>

    <div id="audit-report-capture" class="space-y-6">
    <div class="glass-card p-4 sm:p-5">
        <div class="flex items-center justify-between gap-4 flex-wrap">
            <div class="flex items-center gap-3">
                @if(!empty($siteLogoUrl))
                <img src="{{ $siteLogoUrl }}" alt="Company Logo" class="w-10 h-10 rounded-lg object-contain ring-1 ring-gray-200 dark:ring-gray-700 bg-white/70 dark:bg-white/5/60 p-1">
                @endif
                <div>
                    <p class="text-sm font-semibold text-white">Channel Audit Export Metadata</p>
                    <p class="text-xs text-gray-400 dark:text-gray-400">Prepared by: {{ $exportSettings['prepared_by'] }}</p>
                </div>
            </div>
            <p class="text-xs text-gray-400 dark:text-gray-400">{{ $exportSettings['footer_message'] }}</p>
        </div>
    </div>

    <div class="grid grid-cols-2 lg:grid-cols-5 gap-3 sm:gap-4">
        <div class="glass-card p-4 sm:p-5">
            <p class="text-xs font-medium text-gray-400 dark:text-gray-400 uppercase tracking-wider">Joined (Today/Week)</p>
            <p class="text-xl font-bold text-green-600 dark:text-green-400 mt-2">{{ $stats['joined_today'] }} / {{ $stats['joined_week'] }}</p>
        </div>
        <div class="glass-card p-4 sm:p-5">
            <p class="text-xs font-medium text-gray-400 dark:text-gray-400 uppercase tracking-wider">Left (Today/Week)</p>
            <p class="text-xl font-bold text-red-600 dark:text-red-400 mt-2">{{ $stats['left_today'] }} / {{ $stats['left_week'] }}</p>
        </div>
        <div class="glass-card p-4 sm:p-5">
            <p class="text-xs font-medium text-gray-400 dark:text-gray-400 uppercase tracking-wider">Messages Forwarded</p>
            <p class="text-xl font-bold text-blue-600 dark:text-blue-400 mt-2">{{ $stats['messages_forwarded'] }}</p>
        </div>
        <div class="glass-card p-4 sm:p-5">
            <p class="text-xs font-medium text-gray-400 dark:text-gray-400 uppercase tracking-wider">Channels Tracked</p>
            <p class="text-xl font-bold text-cyan-600 dark:text-cyan-400 mt-2">{{ $stats['channels_tracked'] }}</p>
        </div>
        <div class="glass-card p-4 sm:p-5">
            <p class="text-xs font-medium text-gray-400 dark:text-gray-400 uppercase tracking-wider">Current Subscribers</p>
            <p class="text-xl font-bold text-emerald-600 dark:text-emerald-400 mt-2">{{ number_format($stats['current_subscribers']) }}</p>
        </div>
    </div>

    <div class="glass-card p-4 sm:p-6">
        <form method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-8 gap-4">
            <div>
                <label class="block text-xs font-medium text-gray-400 dark:text-gray-400 mb-1">Channel</label>
                <select name="channel_id" class="w-full px-3 py-2 rounded-xl border border-white/10 dark:border-white/10 bg-white/5 dark:bg-white/5 text-white text-sm focus:ring-2 focus:ring-blue-500">
                    <option value="">All Channels</option>
                    @foreach($channels as $channel)
                    <option value="{{ $channel->id }}" {{ (string) request('channel_id') === (string) $channel->id ? 'selected' : '' }}>{{ $channel->channel_name }}{{ $channel->channel_username ? ' (@' . $channel->channel_username . ')' : '' }}</option>
                    @endforeach
                </select>
            </div>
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
            <div>
                <label class="block text-xs font-medium text-gray-400 dark:text-gray-400 mb-1">Compare Month A</label>
                <input type="month" name="month_compare_a" value="{{ request('month_compare_a', $monthComparison['month_a']['value']) }}" class="w-full px-3 py-2 rounded-xl border border-white/10 dark:border-white/10 bg-white/5 dark:bg-white/5 text-white text-sm focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-400 dark:text-gray-400 mb-1">Compare Month B</label>
                <input type="month" name="month_compare_b" value="{{ request('month_compare_b', $monthComparison['month_b']['value']) }}" class="w-full px-3 py-2 rounded-xl border border-white/10 dark:border-white/10 bg-white/5 dark:bg-white/5 text-white text-sm focus:ring-2 focus:ring-blue-500">
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="px-4 py-2 rounded-xl bg-gradient-to-r from-blue-500 to-cyan-500 text-white text-sm font-medium shadow-lg shadow-blue-500/25 hover:shadow-xl transition-all">Filter</button>
                <a href="{{ route('channels.audit.global') }}" class="px-3 py-2 rounded-xl text-sm text-gray-400 dark:text-gray-400 hover:bg-white/10 dark:hover:bg-gray-700/50 ring-1 ring-gray-200 dark:ring-gray-700">Clear</a>
            </div>
        </form>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
        <div class="glass-card p-4 sm:p-5">
            <p class="text-xs font-medium text-gray-400 dark:text-gray-400 uppercase tracking-wider">{{ $monthComparison['month_a']['label'] }}</p>
            <div class="mt-3 grid grid-cols-3 gap-3">
                <div>
                    <p class="text-[11px] text-gray-400 dark:text-gray-400">Joined</p>
                    <p class="text-lg font-semibold text-green-600 dark:text-green-400">{{ $monthComparison['month_a']['joined'] }}</p>
                </div>
                <div>
                    <p class="text-[11px] text-gray-400 dark:text-gray-400">Left</p>
                    <p class="text-lg font-semibold text-red-600 dark:text-red-400">{{ $monthComparison['month_a']['left'] }}</p>
                </div>
                <div>
                    <p class="text-[11px] text-gray-400 dark:text-gray-400">Messages</p>
                    <p class="text-lg font-semibold text-blue-600 dark:text-blue-400">{{ $monthComparison['month_a']['messages'] }}</p>
                </div>
            </div>
        </div>

        <div class="glass-card p-4 sm:p-5">
            <p class="text-xs font-medium text-gray-400 dark:text-gray-400 uppercase tracking-wider">{{ $monthComparison['month_b']['label'] }}</p>
            <div class="mt-3 grid grid-cols-3 gap-3">
                <div>
                    <p class="text-[11px] text-gray-400 dark:text-gray-400">Joined</p>
                    <p class="text-lg font-semibold text-green-600 dark:text-green-400">{{ $monthComparison['month_b']['joined'] }}</p>
                </div>
                <div>
                    <p class="text-[11px] text-gray-400 dark:text-gray-400">Left</p>
                    <p class="text-lg font-semibold text-red-600 dark:text-red-400">{{ $monthComparison['month_b']['left'] }}</p>
                </div>
                <div>
                    <p class="text-[11px] text-gray-400 dark:text-gray-400">Messages</p>
                    <p class="text-lg font-semibold text-blue-600 dark:text-blue-400">{{ $monthComparison['month_b']['messages'] }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="glass-card p-4 sm:p-5">
        <p class="text-xs font-medium text-gray-400 dark:text-gray-400 uppercase tracking-wider">Comparison Delta (Month A - Month B)</p>
        <div class="mt-3 grid grid-cols-1 sm:grid-cols-3 gap-3">
            <div class="rounded-xl ring-1 ring-gray-200/70 dark:ring-gray-700/60 p-3 bg-white/30 dark:bg-white/5/25">
                <p class="text-[11px] text-gray-400 dark:text-gray-400">Joined</p>
                <p class="text-lg font-semibold {{ $monthComparison['delta']['joined'] >= 0 ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400' }}">
                    {{ $monthComparison['delta']['joined'] >= 0 ? '+' : '' }}{{ $monthComparison['delta']['joined'] }}
                </p>
                <p class="text-xs {{ $monthComparison['delta']['joined_pct'] >= 0 ? 'text-green-500' : 'text-red-500' }}">{{ $monthComparison['delta']['joined_pct'] >= 0 ? '+' : '' }}{{ $monthComparison['delta']['joined_pct'] }}%</p>
            </div>
            <div class="rounded-xl ring-1 ring-gray-200/70 dark:ring-gray-700/60 p-3 bg-white/30 dark:bg-white/5/25">
                <p class="text-[11px] text-gray-400 dark:text-gray-400">Left</p>
                <p class="text-lg font-semibold {{ $monthComparison['delta']['left'] >= 0 ? 'text-amber-600 dark:text-amber-400' : 'text-cyan-600 dark:text-cyan-400' }}">
                    {{ $monthComparison['delta']['left'] >= 0 ? '+' : '' }}{{ $monthComparison['delta']['left'] }}
                </p>
                <p class="text-xs {{ $monthComparison['delta']['left_pct'] >= 0 ? 'text-amber-500' : 'text-cyan-500' }}">{{ $monthComparison['delta']['left_pct'] >= 0 ? '+' : '' }}{{ $monthComparison['delta']['left_pct'] }}%</p>
            </div>
            <div class="rounded-xl ring-1 ring-gray-200/70 dark:ring-gray-700/60 p-3 bg-white/30 dark:bg-white/5/25">
                <p class="text-[11px] text-gray-400 dark:text-gray-400">Messages</p>
                <p class="text-lg font-semibold {{ $monthComparison['delta']['messages'] >= 0 ? 'text-blue-600 dark:text-blue-400' : 'text-red-600 dark:text-red-400' }}">
                    {{ $monthComparison['delta']['messages'] >= 0 ? '+' : '' }}{{ $monthComparison['delta']['messages'] }}
                </p>
                <p class="text-xs {{ $monthComparison['delta']['messages_pct'] >= 0 ? 'text-blue-500' : 'text-red-500' }}">{{ $monthComparison['delta']['messages_pct'] >= 0 ? '+' : '' }}{{ $monthComparison['delta']['messages_pct'] }}%</p>
            </div>
        </div>
    </div>

    @php
        $chartMax = max(
            (int) $monthComparison['month_a']['joined'],
            (int) $monthComparison['month_a']['left'],
            (int) $monthComparison['month_a']['messages'],
            (int) $monthComparison['month_b']['joined'],
            (int) $monthComparison['month_b']['left'],
            (int) $monthComparison['month_b']['messages'],
            1
        );
    @endphp
    <div class="glass-card p-4 sm:p-5">
        <p class="text-xs font-medium text-gray-400 dark:text-gray-400 uppercase tracking-wider">Comparison Chart</p>
        <div class="mt-4 space-y-4">
            @foreach([
                ['label' => 'Joined', 'a' => $monthComparison['month_a']['joined'], 'b' => $monthComparison['month_b']['joined'], 'aColor' => 'bg-green-500', 'bColor' => 'bg-emerald-300'],
                ['label' => 'Left', 'a' => $monthComparison['month_a']['left'], 'b' => $monthComparison['month_b']['left'], 'aColor' => 'bg-red-500', 'bColor' => 'bg-rose-300'],
                ['label' => 'Messages', 'a' => $monthComparison['month_a']['messages'], 'b' => $monthComparison['month_b']['messages'], 'aColor' => 'bg-blue-500', 'bColor' => 'bg-cyan-300'],
            ] as $metric)
            <div>
                <div class="flex items-center justify-between text-xs mb-1">
                    <span class="text-gray-300 dark:text-gray-300 font-medium">{{ $metric['label'] }}</span>
                    <span class="text-gray-400 dark:text-gray-400">{{ $monthComparison['month_a']['label'] }}: {{ $metric['a'] }} | {{ $monthComparison['month_b']['label'] }}: {{ $metric['b'] }}</span>
                </div>
                <div class="space-y-1">
                    <div class="h-2 rounded-full bg-gray-200/70 dark:bg-gray-700/50 overflow-hidden">
                        <div class="h-full {{ $metric['aColor'] }}" style="width: {{ round(($metric['a'] / $chartMax) * 100, 2) }}%"></div>
                    </div>
                    <div class="h-2 rounded-full bg-gray-200/70 dark:bg-gray-700/50 overflow-hidden">
                        <div class="h-full {{ $metric['bColor'] }}" style="width: {{ round(($metric['b'] / $chartMax) * 100, 2) }}%"></div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <div class="glass-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                <thead class="bg-white/5/50 dark:bg-white/5/30">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-400 dark:text-gray-400 uppercase tracking-wider">Channel</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-400 dark:text-gray-400 uppercase tracking-wider">Event</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-400 dark:text-gray-400 uppercase tracking-wider">Timestamp</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-400 dark:text-gray-400 uppercase tracking-wider">User</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-400 dark:text-gray-400 uppercase tracking-wider">Subscribers</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-400 dark:text-gray-400 uppercase tracking-wider">Details</th>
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
                        $joinDate = data_get($log->metadata, 'joined_at');
                        $welcomeMessage = data_get($log->metadata, 'welcome_message') ?: $log->message_text;
                        $profilePhotoAttached = (bool) data_get($log->metadata, 'profile_photo_file_id');
                        $oldStatus = data_get($log->metadata, 'old_status');
                        $newStatus = data_get($log->metadata, 'new_status');
                        $messageId = data_get($log->metadata, 'message_id');
                        $rawType = data_get($log->metadata, 'raw_type');
                    @endphp
                    <tr class="hover:bg-white/10/50 dark:hover:bg-gray-800/30 transition-colors">
                        <td class="px-4 py-3 text-sm text-gray-300">
                            <div class="font-medium">{{ $log->channel?->channel_name ?: 'Unknown Channel' }}</div>
                            @if($log->channel)
                            <a href="{{ route('channels.audit', $log->channel) }}" class="text-xs text-blue-500 dark:text-blue-400 hover:underline">View channel logs</a>
                            @endif
                        </td>
                        <td class="px-4 py-3"><span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium {{ $badge }}">{{ $log->event_type }}</span></td>
                        <td class="px-4 py-3 text-xs text-gray-400 dark:text-gray-400">
                            <div>{{ $log->occurred_at?->format('M d, Y H:i') }}</div>
                            <div>{{ $log->occurred_at?->diffForHumans() }}</div>
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-300">{{ $log->username ? '@' . $log->username : (trim(($log->first_name ?? '') . ' ' . ($log->last_name ?? '')) ?: 'System') }}</td>
                        <td class="px-4 py-3 text-sm text-gray-300">{{ number_format((int) ($log->channel?->member_count ?? 0)) }}</td>
                        <td class="px-4 py-3 text-sm text-gray-300 dark:text-gray-300 max-w-[360px]">
                            @if($log->event_type === 'member_joined')
                            <div><span class="font-medium">Join date:</span> {{ $joinDate ? \Illuminate\Support\Carbon::parse($joinDate)->format('M d, Y H:i') : $log->occurred_at?->format('M d, Y H:i') }}</div>
                            <div><span class="font-medium">Welcome:</span> {{ $welcomeMessage ?: '—' }}</div>
                            @if($profilePhotoAttached)
                            <div class="text-xs text-cyan-600 dark:text-cyan-400 mt-1">Profile photo attached in welcome post</div>
                            @endif
                            @if(!is_null($log->member_count_before) || !is_null($log->member_count_after))
                            <div class="text-xs text-gray-400 dark:text-gray-400 mt-1">Members: {{ $log->member_count_before ?? '—' }} -> {{ $log->member_count_after ?? '—' }}</div>
                            @endif
                            @elseif($log->message_text)
                            <div class="truncate">{{ $log->message_text }}</div>
                            @elseif($log->forwarded_to)
                            <div>Forwarded to {{ $log->forwarded_to }}</div>
                            @else
                            <div>—</div>
                            @endif

                            @if($oldStatus || $newStatus)
                            <div class="text-xs text-gray-400 dark:text-gray-400 mt-1">Status: {{ $oldStatus ?: '—' }} -> {{ $newStatus ?: '—' }}</div>
                            @endif
                            @if($messageId)
                            <div class="text-xs text-gray-400 dark:text-gray-400">Message ID: {{ $messageId }}</div>
                            @endif
                            @if($rawType)
                            <div class="text-xs text-gray-400 dark:text-gray-400">Update Type: {{ $rawType }}</div>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-sm text-gray-400 dark:text-gray-400">No audit logs found</td>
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
</div>

<script>
async function captureAuditCanvas() {
    if (typeof window.html2canvas !== 'function') {
        alert('PNG/PDF export library is not loaded yet. Please refresh this page.');
        return null;
    }
    const target = document.getElementById('audit-report-capture');
    return await window.html2canvas(target, {
        scale: 2,
        useCORS: true,
        backgroundColor: null,
        windowWidth: document.documentElement.scrollWidth,
    });
}

async function exportAuditAsPng() {
    const canvas = await captureAuditCanvas();
    if (!canvas) return;
    const link = document.createElement('a');
    link.href = canvas.toDataURL('image/png');
    link.download = 'channel-audit-report-' + new Date().toISOString().slice(0, 19).replace(/[:T]/g, '-') + '.png';
    link.click();
}

async function exportAuditAsPdf() {
    const canvas = await captureAuditCanvas();
    if (!canvas) return;
    if (typeof window.jsPDF !== 'function') {
        alert('PDF export library is not loaded yet. Please refresh this page.');
        return;
    }
    const imageData = canvas.toDataURL('image/png');
    const pdf = new window.jsPDF({ orientation: canvas.width > canvas.height ? 'l' : 'p', unit: 'px', format: [canvas.width, canvas.height] });
    pdf.addImage(imageData, 'PNG', 0, 0, canvas.width, canvas.height);
    pdf.save('channel-audit-report-' + new Date().toISOString().slice(0, 19).replace(/[:T]/g, '-') + '.pdf');
}
</script>
@endsection
