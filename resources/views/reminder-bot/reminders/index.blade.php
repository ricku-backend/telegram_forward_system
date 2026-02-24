@extends('layouts.app')

@section('title', 'Reminders')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white flex items-center space-x-2">
                <span>📋</span><span>Reminders</span>
            </h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Manage customer reminders and subscriptions</p>
        </div>
        <div class="flex space-x-3">
            <form action="{{ route('reminder-bot.reminders.send-all') }}" method="POST">
                @csrf
                <input type="hidden" name="bot_id" value="{{ $bots->first()?->id }}">
                <button type="submit" onclick="return confirm('Send ALL active reminders now?')"
                        class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-red-500 hover:bg-red-600 rounded-xl shadow transition">
                    📢 Send All
                </button>
            </form>
            <a href="{{ route('reminder-bot.reminders.create') }}"
               class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-gradient-to-r from-emerald-500 to-green-500 hover:from-emerald-600 hover:to-green-600 rounded-xl shadow-lg shadow-emerald-500/30 transition-all">
                + New Reminder
            </a>
        </div>
    </div>

    {{-- Stats Cards --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="glass-card p-4 text-center">
            <div class="text-2xl font-bold text-gray-900 dark:text-white">{{ $stats['total'] }}</div>
            <div class="text-xs text-gray-500 dark:text-gray-400">■ Total</div>
        </div>
        <div class="glass-card p-4 text-center">
            <div class="text-2xl font-bold text-green-600 dark:text-green-400">{{ $stats['active'] }}</div>
            <div class="text-xs text-gray-500 dark:text-gray-400">🟢 Active</div>
        </div>
        <div class="glass-card p-4 text-center">
            <div class="text-2xl font-bold text-amber-600 dark:text-amber-400">{{ $stats['expiring'] }}</div>
            <div class="text-xs text-gray-500 dark:text-gray-400">⚠ Expiring 7d</div>
        </div>
        <div class="glass-card p-4 text-center">
            <div class="text-2xl font-bold text-red-600 dark:text-red-400">{{ $stats['expired'] }}</div>
            <div class="text-xs text-gray-500 dark:text-gray-400">🔴 Expired</div>
        </div>
    </div>

    {{-- Filters --}}
    <div class="glass-card p-4">
        <form method="GET" action="{{ route('reminder-bot.reminders.index') }}" class="flex flex-wrap items-end gap-3">
            <div class="flex-1 min-w-[200px]">
                <label class="text-xs text-gray-500 dark:text-gray-400 mb-1 block">Search</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Customer name, username, subject..."
                       class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-amber-500 text-sm">
            </div>
            <div>
                <label class="text-xs text-gray-500 dark:text-gray-400 mb-1 block">Status</label>
                <select name="status" class="rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-amber-500 text-sm">
                    <option value="">All</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="paused" {{ request('status') === 'paused' ? 'selected' : '' }}>Paused</option>
                    <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                    <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    <option value="trial_expired" {{ request('status') === 'trial_expired' ? 'selected' : '' }}>Trial Expired</option>
                </select>
            </div>
            <div>
                <label class="text-xs text-gray-500 dark:text-gray-400 mb-1 block">Type</label>
                <select name="type" class="rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-amber-500 text-sm">
                    <option value="">All</option>
                    <option value="subscription" {{ request('type') === 'subscription' ? 'selected' : '' }}>Subscription</option>
                    <option value="forward_plan" {{ request('type') === 'forward_plan' ? 'selected' : '' }}>Forward Plan</option>
                    <option value="trial" {{ request('type') === 'trial' ? 'selected' : '' }}>Trial</option>
                    <option value="custom" {{ request('type') === 'custom' ? 'selected' : '' }}>Custom</option>
                    <option value="expiry" {{ request('type') === 'expiry' ? 'selected' : '' }}>Expiry</option>
                    <option value="payment" {{ request('type') === 'payment' ? 'selected' : '' }}>Payment</option>
                    <option value="general" {{ request('type') === 'general' ? 'selected' : '' }}>General</option>
                </select>
            </div>
            <div>
                <label class="text-xs text-gray-500 dark:text-gray-400 mb-1 block">Source</label>
                <select name="source" class="rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-amber-500 text-sm">
                    <option value="">All</option>
                    <option value="forward_plan" {{ request('source') === 'forward_plan' ? 'selected' : '' }}>Forward Plan</option>
                    <option value="custom" {{ request('source') === 'custom' ? 'selected' : '' }}>Custom</option>
                    <option value="manual" {{ request('source') === 'manual' ? 'selected' : '' }}>Manual</option>
                </select>
            </div>
            <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-red-500 hover:bg-red-600 rounded-xl transition">Filter</button>
            <a href="{{ route('reminder-bot.reminders.index') }}" class="px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-gray-700 rounded-xl hover:bg-gray-200 dark:hover:bg-gray-600 transition">Clear</a>
        </form>
    </div>

    {{-- Table --}}
    <div class="glass-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 dark:bg-gray-800/50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Customer</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Subject</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Group</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Type</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Status</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Expires</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Days Left</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                    @forelse($reminders as $reminder)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/50 transition">
                            <td class="px-4 py-3">
                                <div class="flex items-center space-x-3">
                                    @if($reminder->resolved_profile_photo_url)
                                        <img src="{{ $reminder->resolved_profile_photo_url }}" class="w-8 h-8 rounded-full object-cover flex-shrink-0">
                                    @else
                                        <div class="w-8 h-8 rounded-full bg-gradient-to-br from-amber-400 to-orange-500 flex items-center justify-center text-white text-xs font-bold flex-shrink-0">
                                            {{ strtoupper(substr($reminder->customer_name, 0, 1)) }}
                                        </div>
                                    @endif
                                    <div class="min-w-0">
                                        <p class="text-sm font-medium text-gray-900 dark:text-white truncate">{{ $reminder->customer_name }}</p>
                                        <p class="text-xs text-gray-500 dark:text-gray-400 truncate">{{ $reminder->telegram_username ? '@'.$reminder->telegram_username : '' }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-900 dark:text-white">{{ Str::limit($reminder->subject, 30) }}</td>
                            <td class="px-4 py-3 text-xs text-gray-500 dark:text-gray-400">{{ $reminder->reminderGroup?->group_name ?? '—' }}</td>
                            <td class="px-4 py-3">
                                <span class="text-xs">{{ $reminder->type_label }}</span>
                                @if($reminder->source && $reminder->source !== 'manual')
                                    <br><span class="text-[10px] text-gray-400">{{ $reminder->source_label }}</span>
                                @endif
                                @if($reminder->is_trial)
                                    <br><span class="text-[10px] text-blue-500">🆓 Trial</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                @php $badge = $reminder->status_badge; @endphp
                                <span class="inline-flex px-2 py-0.5 text-xs font-medium rounded-full {{ $badge['bg'] }} {{ $badge['text'] }}">
                                    {{ $badge['label'] }}
                                </span>
                                @if($reminder->payment_status && $reminder->payment_status !== 'none')
                                    @php $pBadge = $reminder->payment_status_badge; @endphp
                                    <br><span class="inline-flex px-2 py-0.5 text-[10px] font-medium rounded-full {{ $pBadge['bg'] }} {{ $pBadge['text'] }} mt-1">
                                        {{ $pBadge['label'] }}
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-xs text-gray-500 dark:text-gray-400">
                                {{ $reminder->expires_at?->format('M d, Y') ?? '—' }}
                            </td>
                            <td class="px-4 py-3">
                                @if($reminder->expires_at)
                                    @php $days = $reminder->days_until_expiry; @endphp
                                    @if($days > 7)
                                        <span class="text-sm font-medium text-green-600 dark:text-green-400">{{ $days }}d</span>
                                    @elseif($days > 0)
                                        <span class="text-sm font-medium text-amber-600 dark:text-amber-400">{{ $days }}d</span>
                                    @elseif($days === 0)
                                        <span class="text-sm font-bold text-red-600 dark:text-red-400">Today!</span>
                                    @else
                                        <span class="text-sm font-bold text-red-600 dark:text-red-400">{{ abs($days) }}d ago</span>
                                    @endif
                                @else
                                    <span class="text-gray-400">—</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right">
                                <div class="flex items-center justify-end space-x-1">
                                    {{-- Send Payment Info --}}
                                    <form action="{{ route('reminder-bot.reminders.send-payment-info', $reminder) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" title="Send Payment Info" class="p-1.5 rounded-lg text-amber-500 hover:bg-amber-50 dark:hover:bg-amber-500/10 transition">
                                            💳
                                        </button>
                                    </form>

                                    {{-- View --}}
                                    <a href="{{ route('reminder-bot.reminders.show', $reminder) }}" title="View" class="p-1.5 rounded-lg text-blue-500 hover:bg-blue-50 dark:hover:bg-blue-500/10 transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    </a>

                                    {{-- Edit --}}
                                    <a href="{{ route('reminder-bot.reminders.edit', $reminder) }}" title="Edit" class="p-1.5 rounded-lg text-gray-500 hover:bg-gray-50 dark:hover:bg-gray-500/10 transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    </a>

                                    {{-- Delete --}}
                                    <form action="{{ route('reminder-bot.reminders.destroy', $reminder) }}" method="POST" class="inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" onclick="return confirm('Delete this reminder?')" title="Delete" class="p-1.5 rounded-lg text-red-500 hover:bg-red-50 dark:hover:bg-red-500/10 transition">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-12 text-center text-gray-500 dark:text-gray-400">
                                <p class="text-lg">📭 No reminders found</p>
                                <a href="{{ route('reminder-bot.reminders.create') }}" class="text-sm text-blue-500 hover:underline mt-2 inline-block">Create your first reminder</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($reminders->hasPages())
            <div class="p-4 border-t border-gray-100 dark:border-gray-800">
                {{ $reminders->withQueryString()->links() }}
            </div>
        @endif
    </div>
</div>
@endsection