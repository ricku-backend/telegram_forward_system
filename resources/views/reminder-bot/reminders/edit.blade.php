@extends('layouts.app')

@section('title', 'Edit Reminder #' . $reminder->id)

@section('content')
<div class="max-w-3xl mx-auto" x-data="editReminderForm()">
    <div class="mb-6">
        <a href="{{ route('reminder-bot.reminders.index') }}" class="inline-flex items-center text-sm text-gray-500 dark:text-gray-400 hover:text-blue-600 dark:hover:text-blue-400 transition-colors">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Back to Reminders
        </a>
    </div>

    <form action="{{ route('reminder-bot.reminders.update', $reminder) }}" method="POST" class="space-y-6">
        @csrf @method('PUT')

        {{-- Target --}}
        <div class="glass-card p-6 space-y-4">
            <h3 class="text-sm font-semibold text-gray-900 dark:text-white uppercase tracking-wider">📡 Target</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Target Group</label>
                    <select name="reminder_group_id" required class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-amber-500 focus:border-amber-500">
                        @foreach($groups as $group)
                            <option value="{{ $group->id }}" {{ $reminder->reminder_group_id == $group->id ? 'selected' : '' }}>
                                {{ $group->group_name }}{{ $group->topic_name ? ' → '.$group->topic_name : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Thread/Topic ID</label>
                    <input type="text" name="target_thread_id" value="{{ old('target_thread_id', $reminder->target_thread_id) }}"
                           class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-amber-500 focus:border-amber-500">
                </div>
            </div>
        </div>

        {{-- Customer --}}
        <div class="glass-card p-6 space-y-4">
            <h3 class="text-sm font-semibold text-gray-900 dark:text-white uppercase tracking-wider">👤 Customer</h3>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Search User</label>
                <div class="relative">
                    <input type="text" x-model="userSearch" @input.debounce.300ms="searchUsers()" placeholder="Search by username..."
                           class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-amber-500 focus:border-amber-500 pl-10">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
                <div class="mt-2 max-h-48 overflow-y-auto space-y-1 rounded-xl border border-gray-200 dark:border-gray-700 p-2" x-show="users.length > 0">
                    <template x-for="u in users" :key="u.chat_id">
                        <button type="button" @click="selectUser(u)"
                                class="w-full flex items-center space-x-3 p-2 rounded-lg hover:bg-amber-50 dark:hover:bg-amber-500/10 transition cursor-pointer text-left"
                                :class="selectedUserId === u.chat_id ? 'bg-amber-100 dark:bg-amber-500/15 ring-1 ring-amber-300' : ''">
                            <template x-if="u.profile_photo_url">
                                <img :src="u.profile_photo_url" class="w-7 h-7 rounded-full object-cover flex-shrink-0">
                            </template>
                            <template x-if="!u.profile_photo_url">
                                <div class="w-7 h-7 rounded-full bg-gradient-to-br from-amber-400 to-orange-500 flex items-center justify-center text-white text-[10px] font-bold flex-shrink-0" x-text="u.initials"></div>
                            </template>
                            <div class="min-w-0 flex-1">
                                <p class="text-sm font-medium text-gray-900 dark:text-white truncate" x-text="u.display_name"></p>
                                <p class="text-xs text-gray-500 truncate" x-text="u.username ? '@' + u.username : 'ID: ' + u.chat_id"></p>
                            </div>
                        </button>
                    </template>
                </div>
            </div>
            <input type="hidden" name="telegram_user_id" x-model="selectedUserId">
            <input type="hidden" name="telegram_username" x-model="selectedUsername">
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Customer Name</label>
                <input type="text" name="customer_name" x-model="customerName" required
                       class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-amber-500 focus:border-amber-500">
            </div>
        </div>

        {{-- Content --}}
        <div class="glass-card p-6 space-y-4">
            <h3 class="text-sm font-semibold text-gray-900 dark:text-white uppercase tracking-wider">📝 Content</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Type</label>
                    <select name="type" required class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-amber-500 focus:border-amber-500">
                        @foreach(['subscription' => '📋 Subscription', 'expiry' => '⏰ Expiry', 'payment' => '💰 Payment', 'custom' => '✏️ Custom', 'general' => '📢 General'] as $val => $lbl)
                            <option value="{{ $val }}" {{ $reminder->type === $val ? 'selected' : '' }}>{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Priority</label>
                    <select name="priority" required class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-amber-500 focus:border-amber-500">
                        @foreach(['low' => '🔵 Low', 'normal' => '🟢 Normal', 'high' => '🟠 High', 'urgent' => '🔴 Urgent'] as $val => $lbl)
                            <option value="{{ $val }}" {{ $reminder->priority === $val ? 'selected' : '' }}>{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Status</label>
                    <select name="status" required class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-amber-500 focus:border-amber-500">
                        @foreach(['active' => '✅ Active', 'paused' => '⏸️ Paused', 'completed' => '✔️ Completed', 'cancelled' => '❌ Cancelled'] as $val => $lbl)
                            <option value="{{ $val }}" {{ $reminder->status === $val ? 'selected' : '' }}>{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Subject</label>
                <input type="text" name="subject" value="{{ old('subject', $reminder->subject) }}" required
                       class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-amber-500 focus:border-amber-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Message</label>
                <textarea name="message" rows="4" required
                          class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-amber-500 focus:border-amber-500">{{ old('message', $reminder->message) }}</textarea>
            </div>
        </div>

        {{-- Scheduling --}}
        <div class="glass-card p-6 space-y-4">
            <h3 class="text-sm font-semibold text-gray-900 dark:text-white uppercase tracking-wider">⏰ Scheduling</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Expiry Date</label>
                    <input type="date" name="expires_at" value="{{ old('expires_at', $reminder->expires_at?->format('Y-m-d')) }}"
                           class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-amber-500 focus:border-amber-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Remind Days Before</label>
                    <input type="text" name="remind_days_before" value="{{ old('remind_days_before', $reminder->remind_days_before ? implode(',', $reminder->remind_days_before) : '') }}"
                           placeholder="30,14,7,3,1"
                           class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-amber-500 focus:border-amber-500">
                </div>
            </div>
            <label class="flex items-center space-x-3">
                <input type="hidden" name="send_on_expiry" value="0">
                <input type="checkbox" name="send_on_expiry" value="1" {{ $reminder->send_on_expiry ? 'checked' : '' }}
                       class="rounded border-gray-300 dark:border-gray-600 text-amber-500 focus:ring-amber-500">
                <span class="text-sm text-gray-700 dark:text-gray-300">Also send on expiry day</span>
            </label>
        </div>

        {{-- Notes --}}
        <div class="glass-card p-6">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Notes</label>
            <textarea name="notes" rows="2"
                      class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-amber-500 focus:border-amber-500">{{ old('notes', $reminder->notes) }}</textarea>
        </div>

        <div class="flex justify-end space-x-3">
            <a href="{{ route('reminder-bot.reminders.index') }}" class="px-5 py-2.5 text-sm font-medium text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-gray-700 rounded-xl hover:bg-gray-200 dark:hover:bg-gray-600 transition">Cancel</a>
            <button type="submit" class="px-5 py-2.5 text-sm font-medium text-white bg-gradient-to-r from-amber-500 to-orange-500 hover:from-amber-600 hover:to-orange-600 rounded-xl shadow-lg shadow-amber-500/30 transition-all">
                Save Changes
            </button>
        </div>
    </form>
</div>
@endsection

@php
    $usersJson = $detectedUsers->map(function ($u) {
        return [
            'chat_id' => $u->chat_id,
            'username' => $u->username,
            'first_name' => $u->first_name,
            'last_name' => $u->last_name,
            'display_name' => $u->display_name,
            'profile_photo_url' => $u->profile_photo_full_url,
            'initials' => $u->initials,
            'last_seen_at' => $u->last_seen_at?->diffForHumans(),
        ];
    })->values();
@endphp

@push('scripts')
<script>
function editReminderForm() {
    return {
        selectedUserId: '{{ $reminder->telegram_user_id }}',
        selectedUsername: '{{ $reminder->telegram_username }}',
        customerName: '{{ addslashes($reminder->customer_name) }}',
        userSearch: '',
        users: @json($usersJson),

        async searchUsers() {
            try {
                const res = await fetch(`/reminder-bot/api/users?bot_id={{ $reminder->reminder_bot_id }}&search=${encodeURIComponent(this.userSearch)}`);
                this.users = await res.json();
            } catch (e) { console.warn(e); }
        },

        selectUser(u) {
            this.selectedUserId = u.chat_id;
            this.selectedUsername = u.username || '';
            this.customerName = u.display_name;
        }
    }
}
</script>
@endpush