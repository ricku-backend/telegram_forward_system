@extends('layouts.app')

@section('title', 'Log Detail')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <a href="{{ route('reminder-bot.logs.index') }}" class="text-sm text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-gray-200">← Back to Logs</a>
        <form action="{{ route('reminder-bot.logs.destroy', $log) }}" method="POST" onsubmit="return confirm('Delete this log entry?')">
            @csrf @method('DELETE')
            <button type="submit" class="inline-flex items-center px-3 py-1.5 text-xs font-medium text-red-700 dark:text-red-400 bg-red-100 dark:bg-red-500/15 rounded-lg hover:bg-red-200 dark:hover:bg-red-500/25">
                <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                Delete
            </button>
        </form>
    </div>

    <div class="glass-card overflow-hidden">
        <div class="px-6 sm:px-8 py-5 border-b border-gray-200 dark:border-gray-700 bg-gradient-to-r from-amber-50/50 to-orange-50/30 dark:from-amber-900/20 dark:to-orange-900/10">
            <div class="flex items-center justify-between flex-wrap gap-2">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Log #{{ $log->id }}</h3>
                <div class="flex gap-2">
                    @php $lsb = $log->status_badge; @endphp
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $lsb['bg'] }} {{ $lsb['text'] }}">{{ $lsb['label'] }}</span>
                    <span class="text-xs text-gray-500 dark:text-gray-400">{{ $log->action_label }}</span>
                </div>
            </div>
        </div>

        <div class="p-6 sm:p-8 grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <p class="text-xs text-gray-400 uppercase font-semibold tracking-wider mb-1">Customer</p>
                <p class="text-sm font-medium text-gray-900 dark:text-white">{{ $log->customer_name ?? '—' }}</p>
                @if($log->telegram_username)<p class="text-xs text-gray-500">@{{ $log->telegram_username }}</p>@endif
                @if($log->telegram_chat_id)<p class="text-xs text-gray-500 font-mono">Chat ID: {{ $log->telegram_chat_id }}</p>@endif
            </div>
            <div>
                <p class="text-xs text-gray-400 uppercase font-semibold tracking-wider mb-1">Bot</p>
                <p class="text-sm font-medium text-gray-900 dark:text-white">{{ $log->reminderBot->name ?? '—' }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-400 uppercase font-semibold tracking-wider mb-1">Reminder</p>
                @if($log->reminder)
                <a href="{{ route('reminder-bot.reminders.show', $log->reminder) }}" class="text-sm text-blue-600 dark:text-blue-400 hover:underline">{{ $log->reminder->subject }}</a>
                @else
                <p class="text-sm text-gray-400">Deleted</p>
                @endif
            </div>
            <div>
                <p class="text-xs text-gray-400 uppercase font-semibold tracking-wider mb-1">Date</p>
                <p class="text-sm text-gray-900 dark:text-white">{{ $log->created_at->format('M d, Y H:i:s') }}</p>
                <p class="text-xs text-gray-500">{{ $log->created_at->diffForHumans() }}</p>
            </div>

            @if($log->message_sent)
            <div class="md:col-span-2">
                <p class="text-xs text-gray-400 uppercase font-semibold tracking-wider mb-1">Message Sent</p>
                <div class="text-sm text-gray-700 dark:text-gray-300 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-700/30 rounded-lg p-4 whitespace-pre-wrap font-mono text-xs">{{ $log->message_sent }}</div>
            </div>
            @endif

            @if($log->error_message)
            <div class="md:col-span-2">
                <p class="text-xs text-gray-400 uppercase font-semibold tracking-wider mb-1">Error</p>
                <div class="text-sm text-red-700 dark:text-red-400 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-700/30 rounded-lg p-4 whitespace-pre-wrap">{{ $log->error_message }}</div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection