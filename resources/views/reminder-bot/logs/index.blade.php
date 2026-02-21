@extends('layouts.app')

@section('title', 'Reminder Logs')

@section('content')
<div class="space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white">📊 Reminder Logs</h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Audit trail of all reminder activity</p>
        </div>
    </div>

    {{-- Filters --}}
    <div class="glass-card p-4">
        <form method="GET" class="flex flex-wrap items-end gap-3">
            <div class="flex-1 min-w-[200px]">
                <label class="text-xs text-gray-500 dark:text-gray-400 mb-1 block">Search</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Customer, username, message..."
                       class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white text-sm focus:ring-amber-500 focus:border-amber-500">
            </div>
            <div class="w-40">
                <label class="text-xs text-gray-500 dark:text-gray-400 mb-1 block">Action</label>
                <select name="action" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white text-sm focus:ring-amber-500 focus:border-amber-500">
                    <option value="">All</option>
                    @foreach(['sent' => '✅ Sent', 'send_failed' => '❌ Failed', 'instant_sent' => '⚡ Instant', 'renewed' => '🔄 Renewed', 'created' => '➕ Created'] as $val => $lbl)
                        <option value="{{ $val }}" {{ request('action') === $val ? 'selected' : '' }}>{{ $lbl }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="px-4 py-2 bg-amber-500 hover:bg-amber-600 text-white text-sm font-medium rounded-lg transition">Filter</button>
            <a href="{{ route('reminder-bot.logs.index') }}" class="px-4 py-2 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 text-sm font-medium rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 transition">Clear</a>
        </form>
    </div>

    {{-- Logs Table --}}
    <div class="glass-card overflow-hidden">
        @if($logs->isEmpty())
            <div class="text-center py-16">
                <div class="text-4xl mb-3">📊</div>
                <p class="text-gray-500 dark:text-gray-400">No logs found.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50/80 dark:bg-gray-800/50 text-xs uppercase tracking-wider text-gray-500 dark:text-gray-400">
                        <tr>
                            <th class="px-4 py-3 text-left">Time</th>
                            <th class="px-4 py-3 text-center">Action</th>
                            <th class="px-4 py-3 text-left">Customer</th>
                            <th class="px-4 py-3 text-left">Bot</th>
                            <th class="px-4 py-3 text-left">Message</th>
                            <th class="px-4 py-3 text-left">Triggered</th>
                            <th class="px-4 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-700/50">
                        @foreach($logs as $log)
                        <tr class="hover:bg-gray-50/50 dark:hover:bg-gray-800/30 transition-colors">
                            <td class="px-4 py-3 text-xs text-gray-500 dark:text-gray-400 whitespace-nowrap">
                                {{ $log->created_at->format('M d, H:i') }}
                                <br><span class="text-[10px]">{{ $log->created_at->diffForHumans() }}</span>
                            </td>
                            <td class="px-4 py-3 text-center">
                                @php $ab = $log->action_badge; @endphp
                                <span class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-medium {{ $ab['bg'] }} {{ $ab['text'] }}">{{ $ab['label'] }}</span>
                            </td>
                            <td class="px-4 py-3">
                                <p class="font-medium text-gray-900 dark:text-white text-sm">{{ $log->customer_name ?? '-' }}</p>
                                @if($log->telegram_username)<p class="text-xs text-gray-500">{{ '@' . $log->telegram_username }}</p>@endif
                            </td>
                            <td class="px-4 py-3 text-xs text-gray-600 dark:text-gray-400">{{ $log->reminderBot?->name ?? '-' }}</td>
                            <td class="px-4 py-3">
                                @if($log->message_sent)<p class="text-xs text-gray-600 dark:text-gray-400 truncate max-w-[200px]">{{ Str::limit($log->message_sent, 80) }}</p>@endif
                                @if($log->error_message)<p class="text-xs text-red-500 truncate max-w-[200px]">{{ Str::limit($log->error_message, 80) }}</p>@endif
                            </td>
                            <td class="px-4 py-3 text-xs text-gray-500 dark:text-gray-400">
                                {{ $log->triggered_by }}
                                @if($log->triggeredByUser)<br>{{ $log->triggeredByUser->name }}@endif
                            </td>
                            <td class="px-4 py-3 text-right">
                                <div class="flex items-center justify-end space-x-1">
                                    @if($log->reminder)
                                    <a href="{{ route('reminder-bot.reminders.show', $log->reminder_id) }}" title="View Reminder" class="p-1.5 rounded-lg text-blue-600 dark:text-blue-400 hover:bg-blue-100 dark:hover:bg-blue-500/15 transition">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    </a>
                                    @endif
                                    <form action="{{ route('reminder-bot.logs.destroy', $log) }}" method="POST" onsubmit="return confirm('Delete this log?')">@csrf @method('DELETE')
                                        <button title="Delete" class="p-1.5 rounded-lg text-red-600 dark:text-red-400 hover:bg-red-100 dark:hover:bg-red-500/15 transition">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="p-4 border-t border-gray-100 dark:border-gray-700/50">
                {{ $logs->withQueryString()->links() }}
            </div>
        @endif
    </div>
</div>
@endsection