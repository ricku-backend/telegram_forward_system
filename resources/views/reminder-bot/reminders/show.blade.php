@extends('layouts.app')

@section('title', 'Reminder #' . $reminder->id)

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <div class="flex items-center space-x-3 mb-2">
        <a href="{{ route('reminder-bot.reminders.index') }}" class="text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-200">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        </a>
        <h2 class="text-xl font-bold text-gray-900 dark:text-white">Reminder #{{ $reminder->id }}</h2>
    </div>

    {{-- Customer & Status Card --}}
    <div class="glass-card p-6">
        <div class="flex items-start justify-between">
            <div class="flex items-center space-x-4">
                @php $avatarUrl = $reminder->resolvedProfilePhotoUrl; @endphp
                @if($avatarUrl)
                    <img src="{{ $avatarUrl }}" class="w-14 h-14 rounded-xl object-cover" alt="{{ $reminder->customer_name }}" onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
                    <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-amber-400 to-orange-500 items-center justify-center text-white text-xl font-bold" style="display:none;">
                        {{ strtoupper(substr($reminder->customer_name, 0, 1)) }}
                    </div>
                @else
                    <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-amber-400 to-orange-500 flex items-center justify-center text-white text-xl font-bold">
                        {{ strtoupper(substr($reminder->customer_name, 0, 1)) }}
                    </div>
                @endif
                <div>
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white">{{ $reminder->customer_name }}</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400">{{ $reminder->telegram_username ? '@'.$reminder->telegram_username : 'ID: '.$reminder->telegram_user_id }}</p>
                    <p class="text-xs text-gray-400 dark:text-gray-500 mt-0.5">Created by {{ $reminder->creator?->name ?? 'System' }} · {{ $reminder->created_at->diffForHumans() }}</p>
                </div>
            </div>
            <div class="flex items-center space-x-2">
                @php $sb = $reminder->status_badge; @endphp
                <span class="inline-flex px-3 py-1 rounded-full text-xs font-medium {{ $sb['bg'] }} {{ $sb['text'] }}">{{ $sb['label'] }}</span>
                @php $pb = $reminder->priority_badge; @endphp
                <span class="inline-flex px-3 py-1 rounded-full text-xs font-medium {{ $pb['bg'] }} {{ $pb['text'] }}">{{ $pb['label'] }}</span>
            </div>
        </div>
    </div>

    {{-- Details Grid --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="glass-card p-5 space-y-3">
            <h4 class="text-sm font-semibold text-gray-900 dark:text-white uppercase tracking-wider">📋 Details</h4>
            <div class="space-y-2 text-sm">
                <div class="flex justify-between"><span class="text-gray-500 dark:text-gray-400">Subject</span><span class="font-medium text-gray-900 dark:text-white text-right">{{ $reminder->subject }}</span></div>
                <div class="flex justify-between"><span class="text-gray-500 dark:text-gray-400">Type</span><span>{{ $reminder->type_label }}</span></div>
                <div class="flex justify-between"><span class="text-gray-500 dark:text-gray-400">Source</span><span>{{ $reminder->source_label }}</span></div>
                <div class="flex justify-between"><span class="text-gray-500 dark:text-gray-400">Bot</span><span>{{ $reminder->reminderBot?->name }}</span></div>
                <div class="flex justify-between"><span class="text-gray-500 dark:text-gray-400">Group</span><span class="text-right max-w-[200px] truncate">{{ $reminder->reminderGroup?->full_name ?? '-' }}</span></div>
                @if($reminder->plan_months)
                <div class="flex justify-between"><span class="text-gray-500 dark:text-gray-400">Duration</span><span>{{ $reminder->plan_months }} month(s)</span></div>
                @endif
                @if($reminder->plan_price)
                <div class="flex justify-between"><span class="text-gray-500 dark:text-gray-400">Price</span><span class="font-medium">{{ $reminder->payment_settings['payment_currency'] ?? 'USD' }} {{ number_format((float)$reminder->plan_price, 2) }}</span></div>
                @endif
                @if($reminder->is_trial)
                <div class="flex justify-between"><span class="text-gray-500 dark:text-gray-400">Trial</span><span class="text-blue-600 dark:text-blue-400 font-medium">🆓 Active</span></div>
                @endif
                @if($reminder->auto_renew)
                <div class="flex justify-between"><span class="text-gray-500 dark:text-gray-400">Auto-Renew</span><span class="text-emerald-600">🔄 Enabled</span></div>
                @endif
                @if($reminder->payment_status && $reminder->payment_status !== 'none')
                @php $pBadge = $reminder->payment_status_badge; @endphp
                <div class="flex justify-between"><span class="text-gray-500 dark:text-gray-400">Payment</span><span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium {{ $pBadge['bg'] }} {{ $pBadge['text'] }}">{{ $pBadge['label'] }}</span></div>
                @endif
            </div>
        </div>

        <div class="glass-card p-5 space-y-3">
            <h4 class="text-sm font-semibold text-gray-900 dark:text-white uppercase tracking-wider">⏰ Schedule</h4>
            <div class="space-y-2 text-sm">
                <div class="flex justify-between"><span class="text-gray-500 dark:text-gray-400">Expires</span>
                    <span class="font-medium {{ $reminder->is_expired ? 'text-red-600 dark:text-red-400' : 'text-gray-900 dark:text-white' }}">
                        {{ $reminder->expires_at ? $reminder->expires_at->format('M d, Y') : '—' }}
                    </span>
                </div>
                <div class="flex justify-between"><span class="text-gray-500 dark:text-gray-400">Days Left</span>
                    @if($reminder->expires_at)
                        @php $d = $reminder->days_until_expiry; @endphp
                        <span class="font-bold {{ $d > 7 ? 'text-green-600' : ($d > 0 ? 'text-amber-600' : 'text-red-600') }}">
                            {{ $d > 0 ? $d . ' days' : ($d === 0 ? 'TODAY' : abs($d) . ' days ago') }}
                        </span>
                    @else <span>—</span> @endif
                </div>
                <div class="flex justify-between"><span class="text-gray-500 dark:text-gray-400">Remind Days</span><span>{{ $reminder->remind_days_before ? implode(', ', $reminder->remind_days_before) : '—' }}</span></div>
                <div class="flex justify-between"><span class="text-gray-500 dark:text-gray-400">Last Sent</span><span>{{ $reminder->last_sent_at?->diffForHumans() ?? 'Never' }}</span></div>
                @if($reminder->renewed_at)
                <div class="flex justify-between"><span class="text-gray-500 dark:text-gray-400">Renewed</span><span class="text-emerald-600">{{ $reminder->renewed_at->diffForHumans() }}</span></div>
                @endif
            </div>
        </div>
    </div>

    {{-- Telegram Buttons Preview --}}
    @php $pc = $reminder->payment_settings; @endphp
    @if($pc['show_pay_button'] || $pc['show_support_button'] || $pc['show_details_button'] || ($pc['show_call_button'] ?? false) || ($pc['show_email_button'] ?? false) || ($pc['show_telegram_button'] ?? false))
    <div class="glass-card p-5">
        <h4 class="text-sm font-semibold text-gray-900 dark:text-white uppercase tracking-wider mb-3">💬 Configured Telegram Buttons</h4>
        <div class="bg-[#1b2836] rounded-lg p-3 text-white text-sm space-y-1 max-w-sm">
            <p>🔔 <b>Reminder for {{ $reminder->telegram_username ? '@'.$reminder->telegram_username : $reminder->customer_name }}</b></p>
            <p>📌 <b>{{ Str::limit($reminder->subject, 30) }}</b></p>
            <p class="text-gray-300 text-xs">{{ Str::limit($reminder->message, 50) }}</p>
            <div class="flex gap-1 mt-2">
                @if($pc['show_pay_button'])
                <span class="flex-1 text-center bg-[#2f3e50] rounded py-1.5 text-xs">{{ $pc['pay_button_text'] }}</span>
                @endif
                @if($pc['show_support_button'])
                <span class="flex-1 text-center bg-[#2f3e50] rounded py-1.5 text-xs">{{ $pc['support_button_text'] }}</span>
                @endif
            </div>
            @if(($pc['show_call_button'] ?? false) || ($pc['show_email_button'] ?? false) || ($pc['show_telegram_button'] ?? false))
            <div class="flex gap-1">
                @if($pc['show_call_button'] ?? false)
                <span class="flex-1 text-center bg-[#2f3e50] rounded py-1.5 text-xs">{{ $pc['call_button_text'] ?? '📱 Call Us' }}</span>
                @endif
                @if($pc['show_email_button'] ?? false)
                <span class="flex-1 text-center bg-[#2f3e50] rounded py-1.5 text-xs">{{ $pc['email_button_text'] ?? '📧 Send Email' }}</span>
                @endif
                @if($pc['show_telegram_button'] ?? false)
                <span class="flex-1 text-center bg-[#2f3e50] rounded py-1.5 text-xs">{{ $pc['telegram_button_text'] ?? '✈️ Telegram' }}</span>
                @endif
            </div>
            @endif
            @if($pc['show_details_button'])
            <div>
                <span class="block text-center bg-[#2f3e50] rounded py-1.5 text-xs">{{ $pc['details_button_text'] }}</span>
            </div>
            @endif
        </div>
    </div>
    @endif

    {{-- Message --}}
    <div class="glass-card p-5">
        <h4 class="text-sm font-semibold text-gray-900 dark:text-white uppercase tracking-wider mb-2">💬 Message</h4>
        <div class="bg-gray-50 dark:bg-gray-800/50 rounded-xl p-4 text-sm text-gray-700 dark:text-gray-300 whitespace-pre-wrap">{{ $reminder->message }}</div>
    </div>

    {{-- Notes --}}
    @if($reminder->notes)
    <div class="glass-card p-5">
        <h4 class="text-sm font-semibold text-gray-900 dark:text-white uppercase tracking-wider mb-2">📝 Notes</h4>
        <div class="text-sm text-gray-600 dark:text-gray-400 whitespace-pre-wrap">{{ $reminder->notes }}</div>
    </div>
    @endif

    {{-- Actions Bar --}}
    <div class="flex flex-wrap gap-3">
        {{-- Send Now --}}
        <form action="{{ route('reminder-bot.reminders.send-now', $reminder) }}" method="POST">
            @csrf
            <button class="inline-flex items-center px-5 py-2.5 bg-gradient-to-r from-amber-500 to-orange-500 hover:from-amber-600 hover:to-orange-600 text-white text-sm font-medium rounded-xl shadow-lg shadow-amber-500/30 transition-all">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                ⚡ Send Now
            </button>
        </form>

        {{-- Send Payment Info --}}
        <form action="{{ route('reminder-bot.reminders.send-payment-info', $reminder) }}" method="POST">
            @csrf
            <button class="inline-flex items-center px-5 py-2.5 bg-gradient-to-r from-blue-500 to-indigo-500 hover:from-blue-600 hover:to-indigo-600 text-white text-sm font-medium rounded-xl shadow-lg shadow-blue-500/30 transition-all">
                💳 Send Payment Info
            </button>
        </form>

        {{-- Start Trial --}}
        @if(!$reminder->is_trial)
        <form action="{{ route('reminder-bot.reminders.start-trial', $reminder) }}" method="POST">
            @csrf
            <button class="inline-flex items-center px-5 py-2.5 bg-gradient-to-r from-purple-500 to-violet-500 hover:from-purple-600 hover:to-violet-600 text-white text-sm font-medium rounded-xl shadow-lg shadow-purple-500/30 transition-all">
                🆓 Start 7-Day Trial
            </button>
        </form>
        @endif

        {{-- Confirm Payment --}}
        @if($reminder->payment_status === 'pending')
        <form action="{{ route('reminder-bot.reminders.confirm-payment', $reminder) }}" method="POST">
            @csrf
            <button class="inline-flex items-center px-5 py-2.5 bg-gradient-to-r from-green-500 to-emerald-500 hover:from-green-600 hover:to-emerald-600 text-white text-sm font-medium rounded-xl shadow-lg shadow-green-500/30 transition-all">
                ✅ Confirm Payment
            </button>
        </form>
        @endif

        {{-- Renew --}}
        <div x-data="{ showRenew: false }" class="relative">
            <button @click="showRenew = !showRenew" class="inline-flex items-center px-5 py-2.5 bg-gradient-to-r from-emerald-500 to-green-500 hover:from-emerald-600 hover:to-green-600 text-white text-sm font-medium rounded-xl shadow-lg shadow-emerald-500/30 transition-all">
                🔄 Renew
            </button>
            <div x-show="showRenew" @click.away="showRenew = false" x-cloak x-transition
                 class="absolute left-0 top-full mt-2 w-80 glass-card p-4 z-50 shadow-xl">
                <form action="{{ route('reminder-bot.reminders.renew', $reminder) }}" method="POST" class="space-y-3">
                    @csrf
                    <h5 class="text-sm font-semibold text-gray-900 dark:text-white">Renew Subscription</h5>
                    <div>
                        <label class="text-xs font-medium text-gray-700 dark:text-gray-300 mb-1 block">New Expiry Date</label>
                        <input type="date" name="new_expires_at" required min="{{ now()->addDay()->format('Y-m-d') }}"
                               class="w-full text-sm rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-emerald-500 focus:border-emerald-500">
                    </div>
                    <div>
                        <label class="text-xs font-medium text-gray-700 dark:text-gray-300 mb-1 block">Notes</label>
                        <input type="text" name="renewal_notes" placeholder="e.g. Customer paid via bank transfer"
                               class="w-full text-sm rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-emerald-500 focus:border-emerald-500">
                    </div>
                    <button type="submit" class="w-full px-4 py-2 text-sm font-medium text-white bg-emerald-500 hover:bg-emerald-600 rounded-lg transition">✅ Confirm Renewal</button>
                </form>
            </div>
        </div>

        <a href="{{ route('reminder-bot.reminders.edit', $reminder) }}" class="inline-flex items-center px-5 py-2.5 bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 text-sm font-medium rounded-xl shadow border border-gray-200 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700 transition-all">
            ✏️ Edit
        </a>
        <form action="{{ route('reminder-bot.reminders.destroy', $reminder) }}" method="POST" onsubmit="return confirm('Delete this reminder?')">
            @csrf @method('DELETE')
            <button class="inline-flex items-center px-5 py-2.5 bg-red-50 dark:bg-red-500/10 text-red-600 dark:text-red-400 text-sm font-medium rounded-xl border border-red-200 dark:border-red-500/20 hover:bg-red-100 dark:hover:bg-red-500/20 transition-all">🗑️ Delete</button>
        </form>
    </div>

    {{-- Activity Logs --}}
    <div class="glass-card p-6">
        <h4 class="text-sm font-semibold text-gray-900 dark:text-white uppercase tracking-wider mb-4">📊 Activity Log</h4>
        @if($reminder->logs->isEmpty())
            <p class="text-sm text-gray-500 dark:text-gray-400">No activity yet.</p>
        @else
            <div class="space-y-3">
                @foreach($reminder->logs as $log)
                <div class="flex items-start space-x-3 p-3 rounded-xl bg-gray-50 dark:bg-gray-800/50">
                    @php $ab = $log->action_badge; @endphp
                    <span class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-medium {{ $ab['bg'] }} {{ $ab['text'] }} flex-shrink-0 mt-0.5">{{ $ab['label'] }}</span>
                    <div class="min-w-0 flex-1">
                        <p class="text-sm text-gray-700 dark:text-gray-300">
                            <span class="font-medium">{{ $log->customer_name }}</span>
                            @if($log->telegram_username) <span class="text-gray-500">({{ '@' . $log->telegram_username }})</span> @endif
                        </p>
                        @if($log->message_sent)
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5 truncate">{{ Str::limit($log->message_sent, 120) }}</p>
                        @endif
                        @if($log->error_message)
                            <p class="text-xs text-red-500 mt-0.5">Error: {{ $log->error_message }}</p>
                        @endif
                        <p class="text-[10px] text-gray-400 dark:text-gray-500 mt-1">
                            {{ $log->created_at->diffForHumans() }}
                            · {{ $log->triggered_by }}
                            @if($log->triggeredByUser) · by {{ $log->triggeredByUser->name }} @endif
                        </p>
                    </div>
                </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection