@extends('layouts.app')

@section('title', 'Reminders')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white">📋 Reminders</h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Manage customer reminders and subscriptions</p>
        </div>
        <div class="flex items-center space-x-2">
            @if($bots->isNotEmpty())
            <form action="{{ route('reminder-bot.reminders.send-all') }}" method="POST" onsubmit="return confirm('Send reminders to ALL active customers?')">
                @csrf
                <input type="hidden" name="bot_id" value="{{ $bots->first()->id }}">
                <button class="inline-flex items-center px-4 py-2 bg-red-500 hover:bg-red-600 text-white text-sm font-medium rounded-xl shadow transition-all">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/></svg>
                    Send All
                </button>
            </form>
            @endif
            <a href="{{ route('reminder-bot.reminders.create') }}"
               class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-emerald-500 to-green-500 hover:from-emerald-600 hover:to-green-600 text-white text-sm font-medium rounded-xl shadow-lg shadow-emerald-500/30 transition-all">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                New Reminder
            </a>
        </div>
    </div>

    {{-- Stats --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="glass-card p-4 text-center">
            <div class="text-2xl font-bold text-gray-900 dark:text-white">{{ $stats['total'] }}</div>
            <div class="text-xs text-gray-500 dark:text-gray-400">📋 Total</div>
        </div>
        <div class="glass-card p-4 text-center">
            <div class="text-2xl font-bold text-emerald-600 dark:text-emerald-400">{{ $stats['active'] }}</div>
            <div class="text-xs text-gray-500 dark:text-gray-400">✅ Active</div>
        </div>
        <div class="glass-card p-4 text-center">
            <div class="text-2xl font-bold text-amber-600 dark:text-amber-400">{{ $stats['expiring'] }}</div>
            <div class="text-xs text-gray-500 dark:text-gray-400">⚠️ Expiring 7d</div>
        </div>
        <div class="glass-card p-4 text-center">
            <div class="text-2xl font-bold text-red-600 dark:text-red-400">{{ $stats['expired'] }}</div>
            <div class="text-xs text-gray-500 dark:text-gray-400">🔴 Expired</div>
        </div>
    </div>

    {{-- Filters --}}
    <div class="glass-card p-4">
        <form method="GET" class="flex flex-wrap items-end gap-3">
            <div class="flex-1 min-w-[200px]">
                <label class="text-xs text-gray-500 dark:text-gray-400 mb-1 block">Search</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Customer name, username, subject..."
                       class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white text-sm focus:ring-amber-500 focus:border-amber-500">
            </div>
            <div class="w-36">
                <label class="text-xs text-gray-500 dark:text-gray-400 mb-1 block">Status</label>
                <select name="status" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white text-sm focus:ring-amber-500 focus:border-amber-500">
                    <option value="">All</option>
                    @foreach(['active','paused','completed','cancelled','renewed'] as $s)
                        <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="w-36">
                <label class="text-xs text-gray-500 dark:text-gray-400 mb-1 block">Type</label>
                <select name="type" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white text-sm focus:ring-amber-500 focus:border-amber-500">
                    <option value="">All</option>
                    @foreach(['subscription','expiry','payment','custom','general'] as $t)
                        <option value="{{ $t }}" {{ request('type') === $t ? 'selected' : '' }}>{{ ucfirst($t) }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="px-4 py-2 bg-amber-500 hover:bg-amber-600 text-white text-sm font-medium rounded-lg transition">Filter</button>
            <a href="{{ route('reminder-bot.reminders.index') }}" class="px-4 py-2 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 text-sm font-medium rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 transition">Clear</a>
        </form>
    </div>

    {{-- Reminders Table --}}
    <div class="glass-card overflow-hidden">
        @if($reminders->isEmpty())
            <div class="text-center py-16">
                <div class="text-4xl mb-3">📋</div>
                <p class="text-gray-500 dark:text-gray-400">No reminders found.</p>
                <a href="{{ route('reminder-bot.reminders.create') }}" class="inline-flex items-center mt-3 text-sm text-amber-600 dark:text-amber-400 hover:underline">+ Create your first reminder</a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50/80 dark:bg-gray-800/50 text-xs uppercase tracking-wider text-gray-500 dark:text-gray-400">
                        <tr>
                            <th class="px-4 py-3 text-left">Customer</th>
                            <th class="px-4 py-3 text-left">Subject</th>
                            <th class="px-4 py-3 text-left">Group</th>
                            <th class="px-4 py-3 text-center">Type</th>
                            <th class="px-4 py-3 text-center">Status</th>
                            <th class="px-4 py-3 text-center">Expires</th>
                            <th class="px-4 py-3 text-center">Days Left</th>
                            <th class="px-4 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-700/50">
                        @foreach($reminders as $reminder)
                        <tr class="hover:bg-gray-50/50 dark:hover:bg-gray-800/30 transition-colors {{ $reminder->is_expired ? 'bg-red-50/30 dark:bg-red-500/5' : '' }}">
                            <td class="px-4 py-3">
                                <div class="flex items-center space-x-3">
                                    @php
                                        $avatarUrl = $reminder->resolvedProfilePhotoUrl;
                                    @endphp
                                    @if($avatarUrl)
                                        <img src="{{ $avatarUrl }}" class="w-8 h-8 rounded-full object-cover flex-shrink-0" alt="{{ $reminder->customer_name }}" onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
                                        <div class="w-8 h-8 rounded-full bg-gradient-to-br from-amber-400 to-orange-500 items-center justify-center text-white text-xs font-bold flex-shrink-0" style="display:none;">
                                            {{ strtoupper(substr($reminder->customer_name, 0, 1)) }}
                                        </div>
                                    @else
                                        <div class="w-8 h-8 rounded-full bg-gradient-to-br from-amber-400 to-orange-500 flex items-center justify-center text-white text-xs font-bold flex-shrink-0">
                                            {{ strtoupper(substr($reminder->customer_name, 0, 1)) }}
                                        </div>
                                    @endif
                                    <div class="min-w-0">
                                        <p class="font-medium text-gray-900 dark:text-white truncate text-sm">{{ $reminder->customer_name }}</p>
                                        <p class="text-xs text-gray-500 dark:text-gray-400 truncate">{{ $reminder->telegram_username ? '@'.$reminder->telegram_username : $reminder->telegram_user_id }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3"><p class="font-medium text-gray-900 dark:text-white text-sm truncate max-w-[180px]">{{ $reminder->subject }}</p></td>
                            <td class="px-4 py-3"><p class="text-xs text-gray-600 dark:text-gray-400 truncate max-w-[140px]">{{ $reminder->reminderGroup?->group_name ?? '-' }}</p></td>
                            <td class="px-4 py-3 text-center"><span class="text-xs">{{ $reminder->type_label }}</span></td>
                            <td class="px-4 py-3 text-center">
                                @php $badge = $reminder->status_badge; @endphp
                                <span class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-medium {{ $badge['bg'] }} {{ $badge['text'] }}">{{ $badge['label'] }}</span>
                            </td>
                            <td class="px-4 py-3 text-center text-xs text-gray-600 dark:text-gray-400">{{ $reminder->expires_at ? $reminder->expires_at->format('M d, Y') : '—' }}</td>
                            <td class="px-4 py-3 text-center">
                                @if($reminder->expires_at)
                                    @php $days = $reminder->days_until_expiry; @endphp
                                    <span class="text-xs font-bold {{ $days > 7 ? 'text-green-600 dark:text-green-400' : ($days > 0 ? 'text-amber-600 dark:text-amber-400' : 'text-red-600 dark:text-red-400') }}">
                                        {{ $days > 0 ? $days . 'd' : ($days === 0 ? 'TODAY' : abs($days) . 'd ago') }}
                                    </span>
                                @else <span class="text-xs text-gray-400">—</span> @endif
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center justify-end space-x-1">
                                    <form action="{{ route('reminder-bot.reminders.send-now', $reminder) }}" method="POST">@csrf
                                        <button title="Send Now" class="p-1.5 rounded-lg text-amber-600 dark:text-amber-400 hover:bg-amber-100 dark:hover:bg-amber-500/15 transition">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                                        </button>
                                    </form>
                                    <a href="{{ route('reminder-bot.reminders.show', $reminder) }}" title="View" class="p-1.5 rounded-lg text-blue-600 dark:text-blue-400 hover:bg-blue-100 dark:hover:bg-blue-500/15 transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    </a>
                                    <a href="{{ route('reminder-bot.reminders.edit', $reminder) }}" title="Edit" class="p-1.5 rounded-lg text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700/50 transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    </a>
                                    <form action="{{ route('reminder-bot.reminders.destroy', $reminder) }}" method="POST" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')
                                        <button title="Delete" class="p-1.5 rounded-lg text-red-600 dark:text-red-400 hover:bg-red-100 dark:hover:bg-red-500/15 transition">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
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
                {{ $reminders->withQueryString()->links() }}
            </div>
        @endif
    </div>
</div>
@endsection