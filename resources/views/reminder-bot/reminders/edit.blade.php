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

    {{-- ★ FIX: Show validation errors so user sees what went wrong --}}
    @if ($errors->any())
    <div class="mb-6 p-4 rounded-xl bg-red-50 dark:bg-red-500/10 border border-red-200 dark:border-red-500/20">
        <div class="flex items-start">
            <svg class="w-5 h-5 text-red-500 mr-3 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <div>
                <p class="text-sm font-semibold text-red-700 dark:text-red-400 mb-1">Please fix the following errors:</p>
                <ul class="list-disc list-inside text-sm text-red-600 dark:text-red-400 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
    @endif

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
                        @foreach(['subscription' => '📋 Subscription', 'expiry' => '⏰ Expiry', 'payment' => '💰 Payment', 'custom' => '✏️ Custom', 'general' => '📢 General', 'forward_plan' => '🤖 Forward Plan', 'trial' => '🆓 Trial'] as $val => $lbl)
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
                        @foreach(['active' => '✅ Active', 'paused' => '⏸️ Paused', 'completed' => '✔️ Completed', 'cancelled' => '❌ Cancelled', 'trial_expired' => '🆓 Trial Expired'] as $val => $lbl)
                            <option value="{{ $val }}" {{ $reminder->status === $val ? 'selected' : '' }}>{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- Source & Plan --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Source</label>
                    <select name="source" x-model="reminderSource" class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-amber-500 focus:border-amber-500">
                        <option value="manual" {{ ($reminder->source ?? 'manual') === 'manual' ? 'selected' : '' }}>📝 Manual</option>
                        <option value="forward_plan" {{ ($reminder->source ?? '') === 'forward_plan' ? 'selected' : '' }}>🤖 Forward Plan</option>
                        <option value="custom" {{ ($reminder->source ?? '') === 'custom' ? 'selected' : '' }}>✏️ Custom</option>
                    </select>
                </div>
                <div x-show="reminderSource === 'forward_plan'">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Forward Plan</label>
                    <select name="subscription_plan_id" class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-amber-500 focus:border-amber-500">
                        <option value="">Select Plan...</option>
                        @foreach($plans ?? [] as $plan)
                            <option value="{{ $plan->id }}" {{ ($reminder->subscription_plan_id ?? '') == $plan->id ? 'selected' : '' }}>{{ $plan->name }} ({{ $plan->formatted_price }})</option>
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

        {{-- Plan / Duration --}}
        <div class="glass-card p-6 space-y-4" x-show="reminderSource === 'forward_plan' || reminderSource === 'custom'">
            <h3 class="text-sm font-semibold text-gray-900 dark:text-white uppercase tracking-wider">📅 Plan / Duration</h3>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Duration (months)</label>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                    <template x-for="m in [1, 3, 6, 12]" :key="m">
                        <button type="button" @click="planMonths = m"
                                :class="planMonths === m ? 'ring-2 ring-amber-500 bg-amber-50 dark:bg-amber-500/15' : 'bg-gray-50 dark:bg-gray-800'"
                                class="p-3 rounded-xl border border-gray-200 dark:border-gray-700 text-center hover:bg-amber-50 dark:hover:bg-amber-500/10 transition">
                            <div class="text-lg font-bold text-gray-900 dark:text-white" x-text="m"></div>
                            <div class="text-xs text-gray-500 dark:text-gray-400" x-text="m === 1 ? 'Month' : 'Months'"></div>
                        </button>
                    </template>
                </div>
                <div class="mt-3">
                    <label class="block text-xs text-gray-500 dark:text-gray-400 mb-1">Or enter custom months:</label>
                    {{-- ★ FIXED: min="0" instead of min="1" --}}
                    <input type="number" name="plan_months" x-model.number="planMonths" min="0" max="120"
                           class="w-32 rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-amber-500 focus:border-amber-500 text-sm">
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Price (USD)</label>
                <input type="number" step="0.01" name="plan_price" x-model="planPrice" min="0"
                       class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-amber-500 focus:border-amber-500">
            </div>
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

        {{-- ═══ Telegram Buttons & Payment Config ═══ --}}
        @php $pc = $reminder->payment_settings; @endphp
        <div class="glass-card p-6 space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="text-sm font-semibold text-gray-900 dark:text-white uppercase tracking-wider">💳 Telegram Buttons & Payment</h3>
                <button type="button" @click="showPayConfig = !showPayConfig"
                        class="text-xs text-amber-600 dark:text-amber-400 hover:underline font-medium">
                    <span x-text="showPayConfig ? '▼ Hide Settings' : '▶ Customize Buttons'"></span>
                </button>
            </div>

            {{-- Preview --}}
            <div class="bg-gray-50 dark:bg-gray-800/50 rounded-xl p-4 border border-gray-200 dark:border-gray-700">
                <p class="text-xs font-medium text-gray-500 dark:text-gray-400 mb-2">📱 Preview in Telegram:</p>
                <div class="bg-[#1b2836] rounded-lg p-3 text-white text-sm space-y-1 max-w-xs">
                    <p>⚠️ <b>Reminder for @{{ $reminder->telegram_username ?? 'user' }}</b></p>
                    <p>📌 <b>{{ Str::limit($reminder->subject, 25) }}</b></p>
                    <p class="text-gray-300 text-xs">{{ Str::limit($reminder->message, 40) }}</p>
                    {{-- Row 1 --}}
                    <div class="flex gap-1 mt-2" x-show="showPayBtn || showSupportBtn">
                        <span class="flex-1 text-center bg-[#2f3e50] rounded py-1.5 text-xs cursor-default" x-show="showPayBtn" x-text="payBtnText"></span>
                        <span class="flex-1 text-center bg-[#2f3e50] rounded py-1.5 text-xs cursor-default" x-show="showSupportBtn" x-text="supportBtnText"></span>
                    </div>
                    {{-- Row 2 --}}
                    <div class="flex gap-1" x-show="showCallBtn || showEmailBtn || showTelegramBtn">
                        <span class="flex-1 text-center bg-[#2f3e50] rounded py-1.5 text-xs cursor-default" x-show="showCallBtn" x-text="callBtnText"></span>
                        <span class="flex-1 text-center bg-[#2f3e50] rounded py-1.5 text-xs cursor-default" x-show="showEmailBtn" x-text="emailBtnText"></span>
                        <span class="flex-1 text-center bg-[#2f3e50] rounded py-1.5 text-xs cursor-default" x-show="showTelegramBtn" x-text="telegramBtnText"></span>
                    </div>
                    {{-- Row 3 --}}
                    <div x-show="showDetailsBtn">
                        <span class="block text-center bg-[#2f3e50] rounded py-1.5 text-xs cursor-default" x-text="detailsBtnText"></span>
                    </div>
                </div>
            </div>

            <div x-show="showPayConfig" x-cloak x-transition class="space-y-4 pt-4 border-t border-gray-200 dark:border-gray-700">
                {{-- Button toggles --}}
                <p class="text-xs font-semibold text-gray-600 dark:text-gray-400 uppercase">Select Buttons to Show</p>
                <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                    <label class="flex items-center space-x-3 p-3 rounded-xl bg-gray-50 dark:bg-gray-800/50 border border-gray-200 dark:border-gray-700 cursor-pointer hover:border-amber-300 transition">
                        <input type="hidden" name="payment_config[show_pay_button]" value="0">
                        <input type="checkbox" name="payment_config[show_pay_button]" value="1" {{ $pc['show_pay_button'] ?? false ? 'checked' : '' }} x-model="showPayBtn"
                               class="rounded border-gray-300 dark:border-gray-600 text-amber-500 focus:ring-amber-500">
                        <span class="text-sm text-gray-700 dark:text-gray-300">💳 Pay Now</span>
                    </label>
                    <label class="flex items-center space-x-3 p-3 rounded-xl bg-gray-50 dark:bg-gray-800/50 border border-gray-200 dark:border-gray-700 cursor-pointer hover:border-blue-300 transition">
                        <input type="hidden" name="payment_config[show_support_button]" value="0">
                        <input type="checkbox" name="payment_config[show_support_button]" value="1" {{ $pc['show_support_button'] ?? false ? 'checked' : '' }} x-model="showSupportBtn"
                               class="rounded border-gray-300 dark:border-gray-600 text-blue-500 focus:ring-blue-500">
                        <span class="text-sm text-gray-700 dark:text-gray-300">📞 Support</span>
                    </label>
                    <label class="flex items-center space-x-3 p-3 rounded-xl bg-gray-50 dark:bg-gray-800/50 border border-gray-200 dark:border-gray-700 cursor-pointer hover:border-emerald-300 transition">
                        <input type="hidden" name="payment_config[show_details_button]" value="0">
                        <input type="checkbox" name="payment_config[show_details_button]" value="1" {{ $pc['show_details_button'] ?? false ? 'checked' : '' }} x-model="showDetailsBtn"
                               class="rounded border-gray-300 dark:border-gray-600 text-emerald-500 focus:ring-emerald-500">
                        <span class="text-sm text-gray-700 dark:text-gray-300">📋 Details</span>
                    </label>
                    <label class="flex items-center space-x-3 p-3 rounded-xl bg-gray-50 dark:bg-gray-800/50 border border-gray-200 dark:border-gray-700 cursor-pointer hover:border-purple-300 transition">
                        <input type="hidden" name="payment_config[show_call_button]" value="0">
                        <input type="checkbox" name="payment_config[show_call_button]" value="1" {{ $pc['show_call_button'] ?? false ? 'checked' : '' }} x-model="showCallBtn"
                               class="rounded border-gray-300 dark:border-gray-600 text-purple-500 focus:ring-purple-500">
                        <span class="text-sm text-gray-700 dark:text-gray-300">📱 Call</span>
                    </label>
                    <label class="flex items-center space-x-3 p-3 rounded-xl bg-gray-50 dark:bg-gray-800/50 border border-gray-200 dark:border-gray-700 cursor-pointer hover:border-red-300 transition">
                        <input type="hidden" name="payment_config[show_email_button]" value="0">
                        <input type="checkbox" name="payment_config[show_email_button]" value="1" {{ $pc['show_email_button'] ?? false ? 'checked' : '' }} x-model="showEmailBtn"
                               class="rounded border-gray-300 dark:border-gray-600 text-red-500 focus:ring-red-500">
                        <span class="text-sm text-gray-700 dark:text-gray-300">📧 Email</span>
                    </label>
                    <label class="flex items-center space-x-3 p-3 rounded-xl bg-gray-50 dark:bg-gray-800/50 border border-gray-200 dark:border-gray-700 cursor-pointer hover:border-sky-300 transition">
                        <input type="hidden" name="payment_config[show_telegram_button]" value="0">
                        <input type="checkbox" name="payment_config[show_telegram_button]" value="1" {{ $pc['show_telegram_button'] ?? false ? 'checked' : '' }} x-model="showTelegramBtn"
                               class="rounded border-gray-300 dark:border-gray-600 text-sky-500 focus:ring-sky-500">
                        <span class="text-sm text-gray-700 dark:text-gray-300">✈️ Telegram</span>
                    </label>
                </div>

                {{-- Button labels --}}
                <p class="text-xs font-semibold text-gray-600 dark:text-gray-400 uppercase mt-4">Customize Button Labels & Icons</p>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div x-show="showPayBtn">
                        <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1">Pay Button Text</label>
                        <input type="text" name="payment_config[pay_button_text]" x-model="payBtnText"
                               class="w-full text-sm rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-amber-500 focus:border-amber-500">
                    </div>
                    <div x-show="showSupportBtn">
                        <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1">Support Button Text</label>
                        <input type="text" name="payment_config[support_button_text]" x-model="supportBtnText"
                               class="w-full text-sm rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-amber-500 focus:border-amber-500">
                    </div>
                    <div x-show="showDetailsBtn">
                        <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1">Details Button Text</label>
                        <input type="text" name="payment_config[details_button_text]" x-model="detailsBtnText"
                               class="w-full text-sm rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-amber-500 focus:border-amber-500">
                    </div>
                    <div x-show="showCallBtn">
                        <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1">Call Button Text</label>
                        <input type="text" name="payment_config[call_button_text]" x-model="callBtnText"
                               class="w-full text-sm rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-amber-500 focus:border-amber-500">
                    </div>
                    <div x-show="showEmailBtn">
                        <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1">Email Button Text</label>
                        <input type="text" name="payment_config[email_button_text]" x-model="emailBtnText"
                               class="w-full text-sm rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-amber-500 focus:border-amber-500">
                    </div>
                    <div x-show="showTelegramBtn">
                        <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1">Telegram Button Text</label>
                        <input type="text" name="payment_config[telegram_button_text]" x-model="telegramBtnText"
                               class="w-full text-sm rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-amber-500 focus:border-amber-500">
                    </div>
                </div>

                {{-- Payment amount --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                    <div>
                        <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1">Payment Amount</label>
                        <div class="flex">
                            <select name="payment_config[payment_currency]"
                                    class="rounded-l-lg border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white text-sm w-20 focus:ring-amber-500 focus:border-amber-500">
                                @foreach(['USD', 'KHR', 'THB'] as $cur)
                                    <option value="{{ $cur }}" {{ ($pc['payment_currency'] ?? 'USD') === $cur ? 'selected' : '' }}>{{ $cur }}</option>
                                @endforeach
                            </select>
                            <input type="number" name="payment_config[payment_amount]" step="0.01" value="{{ $pc['payment_amount'] ?? '' }}"
                                   class="flex-1 text-sm rounded-r-lg border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-amber-500 focus:border-amber-500 border-l-0">
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1">Payment Methods</label>
                    <textarea name="payment_config[payment_methods]" rows="3"
                              class="w-full text-sm rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-amber-500 focus:border-amber-500">{{ $pc['payment_methods'] ?? '' }}</textarea>
                </div>

                <div>
                    <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1">Payment Instructions</label>
                    <textarea name="payment_config[payment_instructions]" rows="2"
                              class="w-full text-sm rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-amber-500 focus:border-amber-500">{{ $pc['payment_instructions'] ?? '' }}</textarea>
                </div>

                <p class="text-xs font-semibold text-gray-600 dark:text-gray-400 uppercase mt-4">Contact Information</p>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1">Telegram Username</label>
                        <input type="text" name="payment_config[support_telegram]" value="{{ $pc['support_telegram'] ?? '' }}"
                               class="w-full text-sm rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-amber-500 focus:border-amber-500">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1">Email Address</label>
                        <input type="email" name="payment_config[support_email]" value="{{ $pc['support_email'] ?? '' }}"
                               class="w-full text-sm rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-amber-500 focus:border-amber-500">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1">Phone Number</label>
                        <input type="text" name="payment_config[support_phone]" value="{{ $pc['support_phone'] ?? '' }}"
                               class="w-full text-sm rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-amber-500 focus:border-amber-500">
                    </div>
                </div>
            </div>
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
    $pc = $reminder->payment_settings;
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
        reminderSource: '{{ $reminder->source ?? "manual" }}',
        planMonths: {{ $reminder->plan_months ?? 0 }},
        planPrice: '{{ $reminder->plan_price ?? "" }}',
        autoRenew: {{ $reminder->auto_renew ? 'true' : 'false' }},

        // Button config from DB
        showPayConfig: {{ ($reminder->payment_config ? 'true' : 'false') }},
        showPayBtn: {{ ($pc['show_pay_button'] ?? false) ? 'true' : 'false' }},
        showSupportBtn: {{ ($pc['show_support_button'] ?? false) ? 'true' : 'false' }},
        showDetailsBtn: {{ ($pc['show_details_button'] ?? false) ? 'true' : 'false' }},
        showCallBtn: {{ ($pc['show_call_button'] ?? false) ? 'true' : 'false' }},
        showEmailBtn: {{ ($pc['show_email_button'] ?? false) ? 'true' : 'false' }},
        showTelegramBtn: {{ ($pc['show_telegram_button'] ?? false) ? 'true' : 'false' }},
        payBtnText: '{{ addslashes($pc["pay_button_text"] ?? "💳 Pay Now") }}',
        supportBtnText: '{{ addslashes($pc["support_button_text"] ?? "📞 Contact Support") }}',
        detailsBtnText: '{{ addslashes($pc["details_button_text"] ?? "📋 View Details") }}',
        callBtnText: '{{ addslashes($pc["call_button_text"] ?? "📱 Call Us") }}',
        emailBtnText: '{{ addslashes($pc["email_button_text"] ?? "📧 Send Email") }}',
        telegramBtnText: '{{ addslashes($pc["telegram_button_text"] ?? "✈️ Message Us") }}',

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