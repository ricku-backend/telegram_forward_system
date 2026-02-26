@extends('layouts.app')

@section('title', 'Edit ' . $subscriber->customer_name)

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('subscribers.show', $subscriber) }}" class="inline-flex items-center text-sm text-gray-500 dark:text-gray-400 hover:text-blue-600 dark:hover:text-blue-400 transition-colors">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Back to {{ $subscriber->customer_name }}
        </a>
    </div>

    <form action="{{ route('subscribers.update', $subscriber) }}" method="POST" class="space-y-6">
        @csrf @method('PUT')

        {{-- Plan & Status --}}
        <div class="glass-card p-6 space-y-4">
            <h3 class="text-sm font-semibold text-gray-900 dark:text-white uppercase tracking-wider">📋 Subscription</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Plan</label>
                    <select name="plan_id" required class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-emerald-500 focus:border-emerald-500">
                        @foreach($plans as $plan)
                            <option value="{{ $plan->id }}" {{ $subscriber->plan_id == $plan->id ? 'selected' : '' }}>{{ $plan->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Status</label>
                    <select name="status" required class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-emerald-500 focus:border-emerald-500">
                        @foreach(['active' => '✅ Active', 'trial' => '🆓 Trial', 'expired' => '❌ Expired', 'cancelled' => '⚠️ Cancelled'] as $val => $lbl)
                            <option value="{{ $val }}" {{ $subscriber->status === $val ? 'selected' : '' }}>{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Expiry Date</label>
                <input type="date" name="expires_at" value="{{ $subscriber->expires_at?->format('Y-m-d') }}"
                       class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-emerald-500 focus:border-emerald-500">
            </div>
        </div>

        {{-- Customer Info --}}
        <div class="glass-card p-6 space-y-4">
            <h3 class="text-sm font-semibold text-gray-900 dark:text-white uppercase tracking-wider">👤 Customer Info</h3>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Customer Name *</label>
                <input type="text" name="customer_name" value="{{ old('customer_name', $subscriber->customer_name) }}" required
                       class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-emerald-500 focus:border-emerald-500">
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Email</label>
                    <input type="email" name="email" value="{{ old('email', $subscriber->email) }}"
                           class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-emerald-500 focus:border-emerald-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Phone</label>
                    <input type="text" name="phone" value="{{ old('phone', $subscriber->phone) }}"
                           class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-emerald-500 focus:border-emerald-500">
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Telegram User ID</label>
                    <input type="text" name="telegram_user_id" value="{{ old('telegram_user_id', $subscriber->telegram_user_id) }}"
                           class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-emerald-500 focus:border-emerald-500">
                    @if(!$subscriber->telegram_user_id)
                        <p class="text-xs text-amber-500 dark:text-amber-400 mt-1">⚠️ Adding a Telegram ID will auto-enable Telegram reminders</p>
                    @endif
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Telegram Username</label>
                    <input type="text" name="telegram_username" value="{{ old('telegram_username', $subscriber->telegram_username) }}"
                           class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-emerald-500 focus:border-emerald-500">
                </div>
            </div>
        </div>

        {{-- Notification Channels --}}
        <div class="glass-card p-6 space-y-4">
            <h3 class="text-sm font-semibold text-gray-900 dark:text-white uppercase tracking-wider">🔔 Reminder Channels</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                <label class="flex items-center space-x-3 p-3 rounded-xl bg-gray-50 dark:bg-gray-800/50 border border-gray-200 dark:border-gray-700">
                    <input type="hidden" name="notify_via_notification" value="0">
                    <input type="checkbox" name="notify_via_notification" value="1" {{ $subscriber->notify_via_notification ? 'checked' : '' }}
                           class="rounded border-gray-300 dark:border-gray-600 text-green-500 focus:ring-green-500">
                    <span class="text-sm text-gray-700 dark:text-gray-300">🔔 In-App</span>
                </label>
                <label class="flex items-center space-x-3 p-3 rounded-xl bg-gray-50 dark:bg-gray-800/50 border border-gray-200 dark:border-gray-700">
                    <input type="hidden" name="notify_via_email" value="0">
                    <input type="checkbox" name="notify_via_email" value="1" {{ $subscriber->notify_via_email ? 'checked' : '' }}
                           class="rounded border-gray-300 dark:border-gray-600 text-blue-500 focus:ring-blue-500">
                    <span class="text-sm text-gray-700 dark:text-gray-300">📧 Email</span>
                </label>
                <label class="flex items-center space-x-3 p-3 rounded-xl bg-gray-50 dark:bg-gray-800/50 border border-gray-200 dark:border-gray-700">
                    <input type="hidden" name="notify_via_telegram" value="0">
                    <input type="checkbox" name="notify_via_telegram" value="1" {{ $subscriber->notify_via_telegram ? 'checked' : '' }}
                           class="rounded border-gray-300 dark:border-gray-600 text-cyan-500 focus:ring-cyan-500">
                    <span class="text-sm text-gray-700 dark:text-gray-300">✈️ Telegram</span>
                </label>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Remind Days Before Expiry</label>
                <input type="text" name="reminder_days_before" value="{{ old('reminder_days_before', $subscriber->reminder_days_before) }}"
                       class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-emerald-500 focus:border-emerald-500">
            </div>
        </div>

        {{-- Notes --}}
        <div class="glass-card p-6">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Notes</label>
            <textarea name="notes" rows="2" class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-emerald-500 focus:border-emerald-500">{{ old('notes', $subscriber->notes) }}</textarea>
        </div>

        {{-- Actions --}}
        <div class="flex items-center justify-end space-x-3">
            <a href="{{ route('subscribers.show', $subscriber) }}" class="px-5 py-2.5 text-sm font-medium text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-gray-700 rounded-xl hover:bg-gray-200 dark:hover:bg-gray-600 transition">Cancel</a>
            <button type="submit" class="px-5 py-2.5 text-sm font-medium text-white bg-gradient-to-r from-emerald-500 to-green-500 hover:from-emerald-600 hover:to-green-600 rounded-xl shadow-lg shadow-emerald-500/30 transition-all">
                Save Changes
            </button>
        </div>
    </form>
</div>
@endsection