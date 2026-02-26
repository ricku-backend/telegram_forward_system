@extends('layouts.app')

@section('title', $subscriber->customer_name)

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    {{-- Back --}}
    <a href="{{ route('subscribers.index') }}" class="inline-flex items-center text-sm text-gray-500 dark:text-gray-400 hover:text-blue-600 dark:hover:text-blue-400 transition-colors">
        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        Back to Subscribers
    </a>

    {{-- Header Card --}}
    <div class="glass-card p-6">
        <div class="flex items-start justify-between flex-wrap gap-4">
            <div class="flex items-center space-x-4">
                <div class="w-14 h-14 rounded-full bg-gradient-to-br from-emerald-400 to-green-500 flex items-center justify-center text-white text-xl font-bold flex-shrink-0">
                    {{ $subscriber->initials }}
                </div>
                <div>
                    <h1 class="text-xl font-bold text-gray-900 dark:text-white">{{ $subscriber->customer_name }}</h1>
                    @if($subscriber->email)
                        <p class="text-sm text-gray-500 dark:text-gray-400">📧 {{ $subscriber->email }}</p>
                    @endif
                    @if($subscriber->phone)
                        <p class="text-sm text-gray-500 dark:text-gray-400">📱 {{ $subscriber->phone }}</p>
                    @endif
                </div>
            </div>
            <div class="flex items-center space-x-2">
                @php $badge = $subscriber->status_badge; @endphp
                <span class="inline-flex items-center px-3 py-1.5 rounded-full text-sm font-medium {{ $badge['bg'] }} {{ $badge['text'] }}">
                    {{ $badge['label'] }}
                </span>
                <a href="{{ route('subscribers.edit', $subscriber) }}" class="px-4 py-2 text-sm font-medium text-amber-600 dark:text-amber-400 border border-amber-300 dark:border-amber-500/30 rounded-xl hover:bg-amber-50 dark:hover:bg-amber-500/10 transition">
                    ✏️ Edit
                </a>
            </div>
        </div>
    </div>

    {{-- Info Grid --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        {{-- Plan Info --}}
        <div class="glass-card p-5 space-y-3">
            <h3 class="text-sm font-semibold text-gray-900 dark:text-white uppercase tracking-wider">📋 Subscription</h3>
            <div class="space-y-2 text-sm">
                <div class="flex justify-between"><span class="text-gray-500 dark:text-gray-400">Plan</span><span class="font-medium text-gray-900 dark:text-white">{{ $subscriber->plan?->name ?? '—' }}</span></div>
                <div class="flex justify-between"><span class="text-gray-500 dark:text-gray-400">Subscribed</span><span class="text-gray-700 dark:text-gray-300">{{ $subscriber->subscribed_at?->format('M d, Y') ?? '—' }}</span></div>
                <div class="flex justify-between"><span class="text-gray-500 dark:text-gray-400">Expires</span><span class="text-gray-700 dark:text-gray-300">{{ $subscriber->expires_at?->format('M d, Y') ?? 'Never' }}</span></div>
                @if($subscriber->days_until_expiry !== null)
                <div class="flex justify-between">
                    <span class="text-gray-500 dark:text-gray-400">Days Left</span>
                    <span class="{{ $subscriber->days_until_expiry > 7 ? 'text-green-600 dark:text-green-400' : ($subscriber->days_until_expiry > 0 ? 'text-amber-600 dark:text-amber-400' : 'text-red-600 dark:text-red-400') }} font-bold">
                        {{ $subscriber->days_until_expiry > 0 ? $subscriber->days_until_expiry . ' days' : ($subscriber->days_until_expiry === 0 ? 'TODAY' : abs($subscriber->days_until_expiry) . ' days ago') }}
                    </span>
                </div>
                @endif
                @if($subscriber->is_trial)
                <div class="flex justify-between"><span class="text-gray-500 dark:text-gray-400">Trial</span><span class="text-blue-600 dark:text-blue-400 font-medium">🆓 Trial until {{ $subscriber->trial_ends_at?->format('M d, Y') }}</span></div>
                @endif
            </div>
        </div>

        {{-- Notification Channels --}}
        <div class="glass-card p-5 space-y-3">
            <h3 class="text-sm font-semibold text-gray-900 dark:text-white uppercase tracking-wider">🔔 Reminder Channels</h3>
            <div class="space-y-2">
                <div class="flex items-center justify-between p-2 rounded-lg {{ $subscriber->notify_via_notification ? 'bg-green-50 dark:bg-green-500/10' : 'bg-gray-50 dark:bg-gray-800/50' }}">
                    <span class="text-sm text-gray-700 dark:text-gray-300">🔔 In-App Notification</span>
                    <span class="text-xs font-medium {{ $subscriber->notify_via_notification ? 'text-green-600 dark:text-green-400' : 'text-gray-400' }}">{{ $subscriber->notify_via_notification ? '✅ Enabled' : '❌ Off' }}</span>
                </div>
                <div class="flex items-center justify-between p-2 rounded-lg {{ $subscriber->notify_via_email && $subscriber->email ? 'bg-blue-50 dark:bg-blue-500/10' : 'bg-gray-50 dark:bg-gray-800/50' }}">
                    <span class="text-sm text-gray-700 dark:text-gray-300">📧 Email {{ $subscriber->email ? "({$subscriber->email})" : '' }}</span>
                    <span class="text-xs font-medium {{ $subscriber->notify_via_email && $subscriber->email ? 'text-blue-600 dark:text-blue-400' : 'text-gray-400' }}">{{ $subscriber->notify_via_email && $subscriber->email ? '✅ Enabled' : ($subscriber->email ? '❌ Off' : '⚠️ No email') }}</span>
                </div>
                <div class="flex items-center justify-between p-2 rounded-lg {{ $subscriber->notify_via_telegram && $subscriber->telegram_user_id ? 'bg-cyan-50 dark:bg-cyan-500/10' : 'bg-gray-50 dark:bg-gray-800/50' }}">
                    <span class="text-sm text-gray-700 dark:text-gray-300">✈️ Telegram {{ $subscriber->telegram_username ? "(@{$subscriber->telegram_username})" : '' }}</span>
                    <span class="text-xs font-medium {{ $subscriber->notify_via_telegram && $subscriber->telegram_user_id ? 'text-cyan-600 dark:text-cyan-400' : 'text-gray-400' }}">
                        @if($subscriber->telegram_user_id)
                            {{ $subscriber->notify_via_telegram ? '✅ Enabled' : '❌ Off' }}
                        @else
                            ⚠️ No Telegram ID
                        @endif
                    </span>
                </div>
            </div>

            {{-- Link Telegram if not linked --}}
            @if(!$subscriber->telegram_user_id)
            <div class="pt-2 border-t border-gray-200 dark:border-gray-700" x-data="{ show: false }">
                <button @click="show = !show" class="text-xs text-emerald-600 dark:text-emerald-400 hover:underline font-medium">+ Link Telegram User ID</button>
                <form x-show="show" x-cloak x-transition action="{{ route('subscribers.link-telegram', $subscriber) }}" method="POST" class="mt-2 space-y-2">
                    @csrf
                    <input type="text" name="telegram_user_id" placeholder="e.g. 123456789" required
                           class="w-full text-sm rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white">
                    <input type="text" name="telegram_username" placeholder="@username (optional)"
                           class="w-full text-sm rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white">
                    <button type="submit" class="text-xs px-4 py-2 bg-emerald-500 text-white rounded-lg hover:bg-emerald-600 transition">Link & Enable Telegram</button>
                </form>
            </div>
            @endif
        </div>
    </div>

    {{-- Actions Bar --}}
    <div class="flex flex-wrap gap-3">
        <form action="{{ route('subscribers.send-reminder', $subscriber) }}" method="POST">
            @csrf
            <button type="submit" class="inline-flex items-center px-5 py-2.5 bg-gradient-to-r from-blue-500 to-cyan-500 hover:from-blue-600 hover:to-cyan-600 text-white text-sm font-medium rounded-xl shadow-lg shadow-blue-500/30 transition-all">
                🔔 Send Reminder Now
            </button>
        </form>
        <a href="{{ route('subscribers.edit', $subscriber) }}" class="inline-flex items-center px-5 py-2.5 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 text-sm font-medium rounded-xl hover:bg-gray-200 dark:hover:bg-gray-600 transition">
            ✏️ Edit Subscriber
        </a>
        <form action="{{ route('subscribers.destroy', $subscriber) }}" method="POST" onsubmit="return confirm('Delete this subscriber?')">
            @csrf @method('DELETE')
            <button type="submit" class="inline-flex items-center px-5 py-2.5 text-red-600 dark:text-red-400 text-sm font-medium rounded-xl border border-red-200 dark:border-red-500/30 hover:bg-red-50 dark:hover:bg-red-500/10 transition">
                🗑️ Delete
            </button>
        </form>
    </div>

    {{-- Notes --}}
    @if($subscriber->notes)
    <div class="glass-card p-5">
        <h4 class="text-sm font-semibold text-gray-900 dark:text-white uppercase tracking-wider mb-2">📝 Notes</h4>
        <div class="text-sm text-gray-600 dark:text-gray-400 whitespace-pre-wrap">{{ $subscriber->notes }}</div>
    </div>
    @endif
</div>
@endsection