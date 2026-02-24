@extends('layouts.app')

@section('title', 'New Reminder')

@section('content')
<div class="max-w-3xl mx-auto" x-data="reminderForm()">
    <div class="mb-6">
        <a href="{{ route('reminder-bot.reminders.index') }}" class="inline-flex items-center text-sm text-gray-500 dark:text-gray-400 hover:text-blue-600 dark:hover:text-blue-400 transition-colors">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Back to Reminders
        </a>
    </div>

    <form action="{{ route('reminder-bot.reminders.store') }}" method="POST" class="space-y-6">
        @csrf

        {{-- Target --}}
        <div class="glass-card p-6 space-y-4">
            <h3 class="text-sm font-semibold text-gray-900 dark:text-white uppercase tracking-wider">📡 Target</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Reminder Bot</label>
                    <select name="reminder_bot_id" x-model="selectedBotId" @change="loadGroups(); loadUsers();" required
                            class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-amber-500 focus:border-amber-500">
                        <option value="">Select Bot...</option>
                        @foreach($bots as $bot)
                            <option value="{{ $bot->id }}" {{ $selectedBotId == $bot->id ? 'selected' : '' }}>{{ $bot->name }} ({{ $bot->bot_username ? '@'.$bot->bot_username : 'no username' }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Target Group</label>
                    <select name="reminder_group_id" x-model="selectedGroupId" required
                            class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-amber-500 focus:border-amber-500">
                        <option value="">Select Group...</option>
                        <template x-for="g in groups" :key="g.id">
                            <option :value="g.id" x-text="g.group_name + (g.topic_name ? ' → ' + g.topic_name : '')"></option>
                        </template>
                    </select>
                </div>
            </div>
        </div>

        {{-- Customer --}}
        <div class="glass-card p-6 space-y-4">
            <h3 class="text-sm font-semibold text-gray-900 dark:text-white uppercase tracking-wider">👤 Customer</h3>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Search User (detected from group)</label>
                <div class="relative">
                    <input type="text" x-model="userSearch" @input.debounce.300ms="searchUsers()" placeholder="Search by username..."
                           class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-amber-500 focus:border-amber-500 pl-10">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
                <div class="mt-3 max-h-60 overflow-y-auto space-y-1 rounded-xl border border-gray-200 dark:border-gray-700 p-2" x-show="users.length > 0">
                    <template x-for="u in users" :key="u.chat_id">
                        <button type="button" @click="selectUser(u)"
                                class="w-full flex items-center space-x-3 p-2 rounded-lg hover:bg-amber-50 dark:hover:bg-amber-500/10 transition cursor-pointer text-left"
                                :class="selectedUserId === u.chat_id ? 'bg-amber-100 dark:bg-amber-500/15 ring-1 ring-amber-300 dark:ring-amber-500/40' : ''">
                            <template x-if="u.profile_photo_url">
                                <img :src="u.profile_photo_url" class="w-8 h-8 rounded-full object-cover flex-shrink-0">
                            </template>
                            <template x-if="!u.profile_photo_url">
                                <div class="w-8 h-8 rounded-full bg-gradient-to-br from-amber-400 to-orange-500 flex items-center justify-center text-white text-xs font-bold flex-shrink-0" x-text="u.initials"></div>
                            </template>
                            <div class="min-w-0 flex-1">
                                <p class="text-sm font-medium text-gray-900 dark:text-white truncate" x-text="u.display_name"></p>
                                <p class="text-xs text-gray-500 dark:text-gray-400 truncate" x-text="u.username ? '@' + u.username : 'ID: ' + u.chat_id"></p>
                            </div>
                        </button>
                    </template>
                </div>
            </div>

            <input type="hidden" name="telegram_user_id" x-model="selectedUserId">
            <input type="hidden" name="telegram_username" x-model="selectedUsername">
            <input type="hidden" name="profile_photo_url" x-model="selectedPhotoUrl">

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Customer Name</label>
                <input type="text" name="customer_name" x-model="customerName" required placeholder="Customer's name"
                       class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-amber-500 focus:border-amber-500">
            </div>

            <div x-show="selectedUserId" class="flex items-center space-x-3 p-3 rounded-xl bg-emerald-50 dark:bg-emerald-500/10 border border-emerald-200 dark:border-emerald-500/20">
                <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                <span class="text-sm text-emerald-700 dark:text-emerald-400">
                    Selected: <strong x-text="customerName"></strong>
                    <span x-show="selectedUsername" x-text="' (@' + selectedUsername + ')'"></span>
                </span>
            </div>
        </div>

        {{-- Content --}}
        <div class="glass-card p-6 space-y-4">
            <h3 class="text-sm font-semibold text-gray-900 dark:text-white uppercase tracking-wider">📝 Content</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Type</label>
                    <select name="type" x-model="reminderType" required class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-amber-500 focus:border-amber-500">
                        <option value="subscription">📋 Subscription</option>
                        <option value="expiry">⏰ Expiry</option>
                        <option value="payment">💰 Payment</option>
                        <option value="custom">✏️ Custom</option>
                        <option value="general">📢 General</option>
                        <option value="forward_plan">🤖 Forward Plan</option>
                        <option value="trial">🆓 Trial</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Priority</label>
                    <select name="priority" required class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-amber-500 focus:border-amber-500">
                        <option value="low">🔵 Low</option>
                        <option value="normal" selected>🟢 Normal</option>
                        <option value="high">🟠 High</option>
                        <option value="urgent">🔴 Urgent</option>
                    </select>
                </div>
            </div>

            {{-- Source selector --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Source</label>
                    <select name="source" x-model="reminderSource" class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-amber-500 focus:border-amber-500">
                        <option value="manual">📝 Manual / Custom</option>
                        <option value="forward_plan">🤖 Forward Bot Plan</option>
                        <option value="custom">✏️ Custom Reminder</option>
                    </select>
                </div>
                <div x-show="reminderSource === 'forward_plan'">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Forward Plan</label>
                    <select name="subscription_plan_id" class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-amber-500 focus:border-amber-500">
                        <option value="">Select Plan...</option>
                        @foreach($plans ?? [] as $plan)
                            <option value="{{ $plan->id }}">{{ $plan->name }} ({{ $plan->formatted_price }})</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Subject</label>
                <input type="text" name="subject" required placeholder="e.g. Subscription Expiring Soon"
                       class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-amber-500 focus:border-amber-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Message</label>
                <textarea name="message" rows="4" required placeholder="Your subscription is expiring soon. Please renew to continue accessing our services."
                          class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-amber-500 focus:border-amber-500"></textarea>
            </div>
        </div>

        {{-- Plan / Duration --}}
        <div class="glass-card p-6 space-y-4" x-show="reminderSource === 'forward_plan' || reminderSource === 'custom'">
            <h3 class="text-sm font-semibold text-gray-900 dark:text-white uppercase tracking-wider">📅 Plan / Duration</h3>

            {{-- Trial toggle (Forward Plan only) --}}
            <div x-show="reminderSource === 'forward_plan'" class="flex items-center space-x-4 p-4 rounded-xl bg-blue-50 dark:bg-blue-500/10 border border-blue-200 dark:border-blue-500/20">
                <label class="flex items-center space-x-3">
                    <input type="hidden" name="is_trial" value="0">
                    <input type="checkbox" name="is_trial" value="1" x-model="isTrial"
                           class="rounded border-gray-300 dark:border-gray-600 text-blue-500 focus:ring-blue-500">
                    <span class="text-sm font-medium text-blue-700 dark:text-blue-400">🆓 Start with 7-day free trial</span>
                </label>
                <span x-show="isTrial" class="text-xs text-blue-600 dark:text-blue-400 bg-blue-100 dark:bg-blue-500/20 px-2 py-1 rounded-full">Expires {{ now()->addDays(7)->format('M d, Y') }}</span>
            </div>

            {{-- Duration picker --}}
            <div x-show="!isTrial">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Duration (months)</label>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                    <button type="button" @click="planMonths = 1"
                            :class="planMonths === 1 ? 'ring-2 ring-amber-500 bg-amber-50 dark:bg-amber-500/15' : 'bg-gray-50 dark:bg-gray-800'"
                            class="p-3 rounded-xl border border-gray-200 dark:border-gray-700 text-center hover:bg-amber-50 dark:hover:bg-amber-500/10 transition">
                        <div class="text-lg font-bold text-gray-900 dark:text-white">1</div>
                        <div class="text-xs text-gray-500 dark:text-gray-400">Month</div>
                    </button>
                    <button type="button" @click="planMonths = 3"
                            :class="planMonths === 3 ? 'ring-2 ring-amber-500 bg-amber-50 dark:bg-amber-500/15' : 'bg-gray-50 dark:bg-gray-800'"
                            class="p-3 rounded-xl border border-gray-200 dark:border-gray-700 text-center hover:bg-amber-50 dark:hover:bg-amber-500/10 transition">
                        <div class="text-lg font-bold text-gray-900 dark:text-white">3</div>
                        <div class="text-xs text-gray-500 dark:text-gray-400">Months</div>
                    </button>
                    <button type="button" @click="planMonths = 6"
                            :class="planMonths === 6 ? 'ring-2 ring-amber-500 bg-amber-50 dark:bg-amber-500/15' : 'bg-gray-50 dark:bg-gray-800'"
                            class="p-3 rounded-xl border border-gray-200 dark:border-gray-700 text-center hover:bg-amber-50 dark:hover:bg-amber-500/10 transition">
                        <div class="text-lg font-bold text-gray-900 dark:text-white">6</div>
                        <div class="text-xs text-gray-500 dark:text-gray-400">Months</div>
                    </button>
                    <button type="button" @click="planMonths = 12"
                            :class="planMonths === 12 ? 'ring-2 ring-amber-500 bg-amber-50 dark:bg-amber-500/15' : 'bg-gray-50 dark:bg-gray-800'"
                            class="p-3 rounded-xl border border-gray-200 dark:border-gray-700 text-center hover:bg-amber-50 dark:hover:bg-amber-500/10 transition">
                        <div class="text-lg font-bold text-gray-900 dark:text-white">12</div>
                        <div class="text-xs text-gray-500 dark:text-gray-400">Months</div>
                    </button>
                </div>

                {{-- Custom months input --}}
                <div class="mt-3">
                    <label class="block text-xs text-gray-500 dark:text-gray-400 mb-1">Or enter custom months:</label>
                    <input type="number" name="plan_months" x-model.number="planMonths" min="1" max="120" placeholder="e.g. 2"
                           class="w-32 rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-amber-500 focus:border-amber-500 text-sm">
                </div>

                <div class="mt-3 flex items-center space-x-3 text-sm text-gray-600 dark:text-gray-400">
                    <span>📅 Expiry:</span>
                    <span class="font-medium text-gray-900 dark:text-white" x-text="calculateExpiry()"></span>
                </div>
            </div>

            {{-- Price --}}
            <div x-show="!isTrial">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Price (USD)</label>
                <input type="number" step="0.01" name="plan_price" x-model="planPrice" min="0" placeholder="e.g. 14.99"
                       class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-amber-500 focus:border-amber-500">
            </div>

            {{-- Auto-renew --}}
            <label class="flex items-center space-x-3">
                <input type="hidden" name="auto_renew" value="0">
                <input type="checkbox" name="auto_renew" value="1" x-model="autoRenew"
                       class="rounded border-gray-300 dark:border-gray-600 text-emerald-500 focus:ring-emerald-500">
                <span class="text-sm text-gray-700 dark:text-gray-300">🔄 Auto-renew when payment is confirmed</span>
            </label>
        </div>

        {{-- Scheduling --}}
        <div class="glass-card p-6 space-y-4">
            <h3 class="text-sm font-semibold text-gray-900 dark:text-white uppercase tracking-wider">⏰ Scheduling</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Expiry Date</label>
                    <input type="date" name="expires_at" x-model="expiresAt"
                           :disabled="isTrial || planMonths > 0"
                           class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-amber-500 focus:border-amber-500"
                           :class="(isTrial || planMonths > 0) ? 'opacity-50 cursor-not-allowed' : ''">
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1" x-show="!isTrial && !planMonths">Leave empty for no expiry</p>
                    <p class="text-xs text-blue-500 dark:text-blue-400 mt-1" x-show="isTrial">Auto-set: 7 days from now</p>
                    <p class="text-xs text-amber-500 dark:text-amber-400 mt-1" x-show="planMonths > 0 && !isTrial">Auto-calculated from duration</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Remind Days Before Expiry</label>
                    <input type="text" name="remind_days_before" placeholder="e.g. 30,14,7,3,1"
                           class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-amber-500 focus:border-amber-500">
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Comma-separated days before expiry</p>
                </div>
            </div>
            <label class="flex items-center space-x-3">
                <input type="hidden" name="send_on_expiry" value="0">
                <input type="checkbox" name="send_on_expiry" value="1" checked
                       class="rounded border-gray-300 dark:border-gray-600 text-amber-500 focus:ring-amber-500">
                <span class="text-sm text-gray-700 dark:text-gray-300">Also send on expiry day</span>
            </label>
        </div>

        {{-- Notes --}}
        <div class="glass-card p-6">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Notes (internal)</label>
            <textarea name="notes" rows="2" placeholder="Optional internal notes..."
                      class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-amber-500 focus:border-amber-500"></textarea>
        </div>

        {{-- Actions --}}
        <div class="flex items-center justify-between flex-wrap gap-3">
            <label class="flex items-center space-x-3 glass-card px-4 py-3">
                <input type="checkbox" name="is_instant" value="1"
                       class="rounded border-gray-300 dark:border-gray-600 text-red-500 focus:ring-red-500">
                <span class="text-sm font-medium text-gray-700 dark:text-gray-300">⚡ Send instantly after creating</span>
            </label>
            <div class="flex space-x-3">
                <a href="{{ route('reminder-bot.reminders.index') }}" class="px-5 py-2.5 text-sm font-medium text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-gray-700 rounded-xl hover:bg-gray-200 dark:hover:bg-gray-600 transition">Cancel</a>
                <button type="submit" class="px-5 py-2.5 text-sm font-medium text-white bg-gradient-to-r from-emerald-500 to-green-500 hover:from-emerald-600 hover:to-green-600 rounded-xl shadow-lg shadow-emerald-500/30 transition-all">
                    Create Reminder
                </button>
            </div>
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
function reminderForm() {
    return {
        selectedBotId: '{{ $selectedBotId ?? '' }}',
        selectedGroupId: '',
        groups: @json($groups ?? []),
        users: @json($usersJson),
        userSearch: '',
        loadingUsers: false,
        selectedUserId: '',
        selectedUsername: '',
        selectedPhotoUrl: '',
        customerName: '',
        reminderType: 'subscription',
        reminderSource: 'manual',
        isTrial: false,
        planMonths: 0,
        planPrice: '',
        autoRenew: false,
        expiresAt: '',

        async loadGroups() {
            if (!this.selectedBotId) { this.groups = []; return; }
            try {
                const res = await fetch(`/reminder-bot/api/groups?bot_id=${this.selectedBotId}`);
                this.groups = await res.json();
                this.selectedGroupId = '';
            } catch (e) { console.warn(e); }
        },

        async loadUsers() {
            if (!this.selectedBotId) { this.users = []; return; }
            this.loadingUsers = true;
            try {
                const res = await fetch(`/reminder-bot/api/users?bot_id=${this.selectedBotId}`);
                this.users = await res.json();
            } catch (e) { console.warn(e); }
            this.loadingUsers = false;
        },

        async searchUsers() {
            if (!this.selectedBotId) return;
            this.loadingUsers = true;
            try {
                const res = await fetch(`/reminder-bot/api/users?bot_id=${this.selectedBotId}&search=${encodeURIComponent(this.userSearch)}`);
                this.users = await res.json();
            } catch (e) { console.warn(e); }
            this.loadingUsers = false;
        },

        selectUser(u) {
            this.selectedUserId = u.chat_id;
            this.selectedUsername = u.username || '';
            this.selectedPhotoUrl = u.profile_photo_url || '';
            this.customerName = u.display_name;
        },

        calculateExpiry() {
            if (this.isTrial) {
                const d = new Date();
                d.setDate(d.getDate() + 7);
                return d.toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' });
            }
            if (this.planMonths > 0) {
                const d = new Date();
                d.setMonth(d.getMonth() + this.planMonths);
                return d.toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' });
            }
            return 'N/A';
        }
    }
}
</script>
@endpush