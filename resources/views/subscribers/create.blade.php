@extends('layouts.app')

@section('title', 'Add Subscriber')

@section('content')
<div class="max-w-3xl mx-auto" x-data="subscriberForm()">
    <div class="mb-6">
        <a href="{{ route('subscribers.index') }}" class="inline-flex items-center text-sm text-gray-500 dark:text-gray-400 hover:text-blue-600 dark:hover:text-blue-400 transition-colors">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Back to Subscribers
        </a>
    </div>

    <form action="{{ route('subscribers.store') }}" method="POST" class="space-y-6">
        @csrf

        {{-- Company & Plan --}}
        <div class="glass-card p-6 space-y-4">
            <h3 class="text-sm font-semibold text-gray-900 dark:text-white uppercase tracking-wider">📋 Subscription</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Company</label>
                    <select name="company_id" required class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-emerald-500 focus:border-emerald-500">
                        @foreach($companies as $company)
                            <option value="{{ $company->id }}">{{ $company->name }}</option>
                        @endforeach
                    </select>
                    @error('company_id') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Plan</label>
                    <select name="plan_id" required class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-emerald-500 focus:border-emerald-500">
                        @foreach($plans as $plan)
                            <option value="{{ $plan->id }}">{{ $plan->name }} ({{ $plan->formatted_price }})</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Status</label>
                    <select name="status" required class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-emerald-500 focus:border-emerald-500">
                        <option value="active">✅ Active</option>
                        <option value="trial">🆓 Trial</option>
                        <option value="expired">❌ Expired</option>
                        <option value="cancelled">⚠️ Cancelled</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Expiry Date</label>
                    <input type="date" name="expires_at" class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-emerald-500 focus:border-emerald-500">
                </div>
            </div>
            <label class="flex items-center space-x-3">
                <input type="hidden" name="is_trial" value="0">
                <input type="checkbox" name="is_trial" value="1" class="rounded border-gray-300 dark:border-gray-600 text-blue-500 focus:ring-blue-500">
                <span class="text-sm text-gray-700 dark:text-gray-300">🆓 This is a trial subscription</span>
            </label>
        </div>

        {{-- Customer Info --}}
        <div class="glass-card p-6 space-y-4">
            <h3 class="text-sm font-semibold text-gray-900 dark:text-white uppercase tracking-wider">👤 Customer Info</h3>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Customer Name *</label>
                <input type="text" name="customer_name" required placeholder="Full name"
                       class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-emerald-500 focus:border-emerald-500">
                @error('customer_name') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Email</label>
                    <input type="email" name="email" placeholder="customer@example.com"
                           class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-emerald-500 focus:border-emerald-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Phone</label>
                    <input type="text" name="phone" placeholder="+855 12 345 678"
                           class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-emerald-500 focus:border-emerald-500">
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Telegram User ID</label>
                    <input type="text" name="telegram_user_id" placeholder="e.g. 123456789 (optional)"
                           class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-emerald-500 focus:border-emerald-500">
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Leave blank if you don't have it yet — you can add later</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Telegram Username</label>
                    <input type="text" name="telegram_username" placeholder="@username"
                           class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-emerald-500 focus:border-emerald-500">
                </div>
            </div>
        </div>

        {{-- Notification Channels --}}
        <div class="glass-card p-6 space-y-4">
            <h3 class="text-sm font-semibold text-gray-900 dark:text-white uppercase tracking-wider">🔔 Reminder Settings</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                <label class="flex items-center space-x-3 p-3 rounded-xl bg-gray-50 dark:bg-gray-800/50 border border-gray-200 dark:border-gray-700">
                    <input type="hidden" name="notify_via_notification" value="0">
                    <input type="checkbox" name="notify_via_notification" value="1" checked class="rounded border-gray-300 dark:border-gray-600 text-green-500 focus:ring-green-500">
                    <span class="text-sm text-gray-700 dark:text-gray-300">🔔 In-App</span>
                </label>
                <label class="flex items-center space-x-3 p-3 rounded-xl bg-gray-50 dark:bg-gray-800/50 border border-gray-200 dark:border-gray-700">
                    <input type="hidden" name="notify_via_email" value="0">
                    <input type="checkbox" name="notify_via_email" value="1" checked class="rounded border-gray-300 dark:border-gray-600 text-blue-500 focus:ring-blue-500">
                    <span class="text-sm text-gray-700 dark:text-gray-300">📧 Email</span>
                </label>
                <label class="flex items-center space-x-3 p-3 rounded-xl bg-gray-50 dark:bg-gray-800/50 border border-gray-200 dark:border-gray-700">
                    <input type="hidden" name="notify_via_telegram" value="0">
                    <input type="checkbox" name="notify_via_telegram" value="1" class="rounded border-gray-300 dark:border-gray-600 text-cyan-500 focus:ring-cyan-500">
                    <span class="text-sm text-gray-700 dark:text-gray-300">✈️ Telegram</span>
                </label>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Remind Days Before Expiry</label>
                <input type="text" name="reminder_days_before" value="30,14,7,3,1" placeholder="e.g. 30,14,7,3,1"
                       class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-emerald-500 focus:border-emerald-500">
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Comma-separated days before expiry to send reminders</p>
            </div>
        </div>

        {{-- Auto-Create Telegram Reminder --}}
        <div class="glass-card p-6 space-y-4" x-data="{ autoReminder: false }">
            <label class="flex items-center space-x-3">
                <input type="hidden" name="auto_create_reminder" value="0">
                <input type="checkbox" name="auto_create_reminder" value="1" x-model="autoReminder"
                       class="rounded border-gray-300 dark:border-gray-600 text-amber-500 focus:ring-amber-500">
                <span class="text-sm font-medium text-gray-700 dark:text-gray-300">🤖 Also create a Telegram Reminder Bot reminder</span>
            </label>
            <div x-show="autoReminder" x-cloak x-transition class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Reminder Bot</label>
                    <select name="reminder_bot_id" x-model="selectedBotId" @change="loadGroups()"
                            class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-amber-500 focus:border-amber-500">
                        <option value="">Select Bot...</option>
                        @foreach($reminderBots as $bot)
                            <option value="{{ $bot->id }}">{{ $bot->name }} ({{ $bot->bot_username ? '@'.$bot->bot_username : 'no username' }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Target Group</label>
                    <select name="reminder_group_id" class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-amber-500 focus:border-amber-500">
                        <option value="">Select Group...</option>
                        <template x-for="g in groups" :key="g.id">
                            <option :value="g.id" x-text="g.group_name + (g.topic_name ? ' → ' + g.topic_name : '')"></option>
                        </template>
                    </select>
                </div>
            </div>
        </div>

        {{-- Notes --}}
        <div class="glass-card p-6">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Notes (internal)</label>
            <textarea name="notes" rows="2" placeholder="Optional internal notes..."
                      class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-emerald-500 focus:border-emerald-500"></textarea>
        </div>

        {{-- Actions --}}
        <div class="flex items-center justify-end space-x-3">
            <a href="{{ route('subscribers.index') }}" class="px-5 py-2.5 text-sm font-medium text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-gray-700 rounded-xl hover:bg-gray-200 dark:hover:bg-gray-600 transition">Cancel</a>
            <button type="submit" class="px-5 py-2.5 text-sm font-medium text-white bg-gradient-to-r from-emerald-500 to-green-500 hover:from-emerald-600 hover:to-green-600 rounded-xl shadow-lg shadow-emerald-500/30 transition-all">
                Add Subscriber
            </button>
        </div>
    </form>
</div>

@push('scripts')
<script>
function subscriberForm() {
    return {
        selectedBotId: '',
        groups: [],
        async loadGroups() {
            if (!this.selectedBotId) { this.groups = []; return; }
            try {
                const res = await fetch(`/subscribers/api/groups?bot_id=${this.selectedBotId}`);
                this.groups = await res.json();
            } catch (e) { console.warn(e); }
        }
    }
}
</script>
@endpush
@endsection