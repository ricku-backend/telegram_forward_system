{{-- ═══════════════ Notification Templates ═══════════════ --}}
<section class="glass-card overflow-hidden">
    <div class="border-b border-blue-100/50 dark:border-blue-900/30 bg-gradient-to-r from-amber-50/50 to-orange-50/30 dark:from-amber-900/20 dark:to-orange-900/10 px-6 sm:px-8 py-4">
        <div class="flex items-center space-x-3">
            <div class="flex items-center justify-center w-10 h-10 rounded-xl bg-amber-100 dark:bg-amber-900/50">
                <svg class="w-5 h-5 text-amber-600 dark:text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                </svg>
            </div>
            <div>
                <h3 class="text-base font-semibold text-gray-900 dark:text-white">Notification Templates</h3>
                <p class="text-xs text-gray-500 dark:text-gray-400">Customize notification messages, email content, and reminder timing. Use variables like <code class="px-1 py-0.5 bg-gray-100 dark:bg-gray-800 rounded text-xs">{company_name}</code>, <code class="px-1 py-0.5 bg-gray-100 dark:bg-gray-800 rounded text-xs">{plan_name}</code>, <code class="px-1 py-0.5 bg-gray-100 dark:bg-gray-800 rounded text-xs">{days_left}</code>.</p>
            </div>
        </div>
    </div>
    <div class="p-6 sm:p-8" x-data="{ activeNotiTab: 'reminder' }">
        <form method="POST" action="{{ route('settings.notification-templates.update') }}" class="space-y-6">
            @csrf @method('PATCH')

            {{-- Tab Buttons --}}
            <div class="flex flex-wrap gap-2">
                <button type="button" @click="activeNotiTab = 'reminder'"
                        :class="activeNotiTab === 'reminder' ? 'bg-amber-500 text-white shadow-lg shadow-amber-500/25' : 'bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-400 hover:bg-gray-200 dark:hover:bg-gray-700'"
                        class="px-4 py-2 rounded-xl text-xs font-semibold transition-all duration-200">
                    🔔 Subscription Reminders
                </button>
                <button type="button" @click="activeNotiTab = 'scheduled'"
                        :class="activeNotiTab === 'scheduled' ? 'bg-green-500 text-white shadow-lg shadow-green-500/25' : 'bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-400 hover:bg-gray-200 dark:hover:bg-gray-700'"
                        class="px-4 py-2 rounded-xl text-xs font-semibold transition-all duration-200">
                    ⏰ Scheduled Messages
                </button>
                <button type="button" @click="activeNotiTab = 'smtp'"
                        :class="activeNotiTab === 'smtp' ? 'bg-blue-500 text-white shadow-lg shadow-blue-500/25' : 'bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-400 hover:bg-gray-200 dark:hover:bg-gray-700'"
                        class="px-4 py-2 rounded-xl text-xs font-semibold transition-all duration-200">
                    📧 General Email
                </button>
            </div>

            {{-- ═══ Subscription Reminder Settings ═══ --}}
            <div x-show="activeNotiTab === 'reminder'" x-transition class="space-y-5">
                <div class="p-4 rounded-xl bg-amber-50/50 dark:bg-amber-900/10 ring-1 ring-amber-200/60 dark:ring-amber-700/30">
                    <div class="flex items-start space-x-3">
                        <svg class="w-5 h-5 text-amber-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <p class="text-xs text-amber-800 dark:text-amber-300">These reminders are sent automatically to companies whose subscriptions are about to expire. The scheduler runs daily at 8:00 AM.</p>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Days Before Expiry to Remind</label>
                    <input type="text" name="noti_reminder_days_before" value="{{ old('noti_reminder_days_before', $notiTemplates['noti_reminder_days_before'] ?? '3,7') }}" placeholder="3,7"
                           class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-600 bg-white/50 dark:bg-gray-800/50 text-gray-900 dark:text-white text-sm focus:ring-2 focus:ring-blue-500">
                    <p class="mt-1 text-xs text-gray-400 dark:text-gray-500">Comma-separated. E.g., <code>3,7</code> = remind at 7 days and 3 days before expiry.</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">In-App Title</label>
                        <input type="text" name="noti_reminder_title" value="{{ old('noti_reminder_title', $notiTemplates['noti_reminder_title'] ?? 'Subscription expiring in {days_left} days') }}"
                               class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-600 bg-white/50 dark:bg-gray-800/50 text-gray-900 dark:text-white text-sm focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">In-App Body</label>
                        <input type="text" name="noti_reminder_body" value="{{ old('noti_reminder_body', $notiTemplates['noti_reminder_body'] ?? 'Your {plan_name} plan expires on {expires_at}. Please renew to continue using all features.') }}"
                               class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-600 bg-white/50 dark:bg-gray-800/50 text-gray-900 dark:text-white text-sm focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Email Subject</label>
                    <input type="text" name="noti_reminder_email_subject" value="{{ old('noti_reminder_email_subject', $notiTemplates['noti_reminder_email_subject'] ?? '{site_name} — Your subscription expires in {days_left} days') }}"
                           class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-600 bg-white/50 dark:bg-gray-800/50 text-gray-900 dark:text-white text-sm focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Email Body</label>
                    <textarea name="noti_reminder_email_body" rows="5"
                              class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-600 bg-white/50 dark:bg-gray-800/50 text-gray-900 dark:text-white text-sm focus:ring-2 focus:ring-blue-500">{{ old('noti_reminder_email_body', $notiTemplates['noti_reminder_email_body'] ?? "Hi {company_name},\n\nYour {plan_name} subscription expires on {expires_at}.\n\nPlease log in and renew your plan to avoid service interruption.\n\nThank you,\n{site_name}") }}</textarea>
                    <p class="mt-1 text-xs text-gray-400 dark:text-gray-500">Plain text. Use line breaks for formatting.</p>
                </div>
            </div>

            {{-- ═══ Scheduled Message Notification Settings ═══ --}}
            <div x-show="activeNotiTab === 'scheduled'" x-transition class="space-y-5">
                <div class="p-4 rounded-xl bg-green-50/50 dark:bg-green-900/10 ring-1 ring-green-200/60 dark:ring-green-700/30">
                    <div class="flex items-start space-x-3">
                        <svg class="w-5 h-5 text-green-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <p class="text-xs text-green-800 dark:text-green-300">These notifications fire when a scheduled message is delivered or fails.</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Success Title</label>
                        <input type="text" name="noti_schedule_success_title" value="{{ old('noti_schedule_success_title', $notiTemplates['noti_schedule_success_title'] ?? 'Scheduled message sent successfully') }}"
                               class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-600 bg-white/50 dark:bg-gray-800/50 text-gray-900 dark:text-white text-sm focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Success Body</label>
                        <input type="text" name="noti_schedule_success_body" value="{{ old('noti_schedule_success_body', $notiTemplates['noti_schedule_success_body'] ?? 'Your scheduled {message_type} message was sent to {group_count} group(s) via {bot_name}.') }}"
                               class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-600 bg-white/50 dark:bg-gray-800/50 text-gray-900 dark:text-white text-sm focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Failure Title</label>
                        <input type="text" name="noti_schedule_fail_title" value="{{ old('noti_schedule_fail_title', $notiTemplates['noti_schedule_fail_title'] ?? 'Scheduled message failed') }}"
                               class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-600 bg-white/50 dark:bg-gray-800/50 text-gray-900 dark:text-white text-sm focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Failure Body</label>
                        <input type="text" name="noti_schedule_fail_body" value="{{ old('noti_schedule_fail_body', $notiTemplates['noti_schedule_fail_body'] ?? 'Failed to send scheduled message via {bot_name}. Please check bot status and try again.') }}"
                               class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-600 bg-white/50 dark:bg-gray-800/50 text-gray-900 dark:text-white text-sm focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Email Subject (on success)</label>
                    <input type="text" name="noti_schedule_email_subject" value="{{ old('noti_schedule_email_subject', $notiTemplates['noti_schedule_email_subject'] ?? '{site_name} — Scheduled message delivered') }}"
                           class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-600 bg-white/50 dark:bg-gray-800/50 text-gray-900 dark:text-white text-sm focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Email Body (on success)</label>
                    <textarea name="noti_schedule_email_body" rows="4"
                              class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-600 bg-white/50 dark:bg-gray-800/50 text-gray-900 dark:text-white text-sm focus:ring-2 focus:ring-blue-500">{{ old('noti_schedule_email_body', $notiTemplates['noti_schedule_email_body'] ?? "Hi {user_name},\n\nYour scheduled {message_type} message was successfully sent to {group_count} group(s) via {bot_name}.\n\nThank you,\n{site_name}") }}</textarea>
                </div>
            </div>

            {{-- ═══ General Email / Other Notifications ═══ --}}
            <div x-show="activeNotiTab === 'smtp'" x-transition class="space-y-5">
                <div class="p-4 rounded-xl bg-blue-50/50 dark:bg-blue-900/10 ring-1 ring-blue-200/60 dark:ring-blue-700/30">
                    <div class="flex items-start space-x-3">
                        <svg class="w-5 h-5 text-blue-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <p class="text-xs text-blue-800 dark:text-blue-300">General templates used for system events like new bots, plan changes, etc.</p>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Email Footer Text</label>
                    <input type="text" name="noti_email_footer" value="{{ old('noti_email_footer', $notiTemplates['noti_email_footer'] ?? 'This is an automated message from {site_name}. Please do not reply.') }}"
                           class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-600 bg-white/50 dark:bg-gray-800/50 text-gray-900 dark:text-white text-sm focus:ring-2 focus:ring-blue-500">
                    <p class="mt-1 text-xs text-gray-400 dark:text-gray-500">Appended to all notification emails.</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">New Bot Added — Title</label>
                        <input type="text" name="noti_new_bot_title" value="{{ old('noti_new_bot_title', $notiTemplates['noti_new_bot_title'] ?? 'New bot added: {bot_name}') }}"
                               class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-600 bg-white/50 dark:bg-gray-800/50 text-gray-900 dark:text-white text-sm focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">New Bot Added — Body</label>
                        <input type="text" name="noti_new_bot_body" value="{{ old('noti_new_bot_body', $notiTemplates['noti_new_bot_body'] ?? 'A new bot \"{bot_name}\" (@{bot_username}) has been added to your company.') }}"
                               class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-600 bg-white/50 dark:bg-gray-800/50 text-gray-900 dark:text-white text-sm focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Plan Changed — Title</label>
                        <input type="text" name="noti_plan_change_title" value="{{ old('noti_plan_change_title', $notiTemplates['noti_plan_change_title'] ?? 'Plan changed to {plan_name}') }}"
                               class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-600 bg-white/50 dark:bg-gray-800/50 text-gray-900 dark:text-white text-sm focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Plan Changed — Body</label>
                        <input type="text" name="noti_plan_change_body" value="{{ old('noti_plan_change_body', $notiTemplates['noti_plan_change_body'] ?? 'Your company has switched to the {plan_name} plan. Changes are effective immediately.') }}"
                               class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-600 bg-white/50 dark:bg-gray-800/50 text-gray-900 dark:text-white text-sm focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Subscription Cancelled — Title</label>
                        <input type="text" name="noti_sub_cancelled_title" value="{{ old('noti_sub_cancelled_title', $notiTemplates['noti_sub_cancelled_title'] ?? 'Subscription cancelled') }}"
                               class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-600 bg-white/50 dark:bg-gray-800/50 text-gray-900 dark:text-white text-sm focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Subscription Cancelled — Body</label>
                        <input type="text" name="noti_sub_cancelled_body" value="{{ old('noti_sub_cancelled_body', $notiTemplates['noti_sub_cancelled_body'] ?? 'Your {plan_name} subscription has been cancelled. It will remain active until {expires_at}.') }}"
                               class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-600 bg-white/50 dark:bg-gray-800/50 text-gray-900 dark:text-white text-sm focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>
            </div>

            {{-- Available Variables Reference --}}
            <div class="p-4 rounded-xl bg-gray-50 dark:bg-gray-800/50 ring-1 ring-gray-200/60 dark:ring-gray-700/40">
                <p class="text-xs font-semibold text-gray-700 dark:text-gray-300 mb-2">Available Template Variables:</p>
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-1.5 text-xs text-gray-500 dark:text-gray-400">
                    <span><code class="px-1 py-0.5 bg-gray-100 dark:bg-gray-700 rounded">{site_name}</code> — App name</span>
                    <span><code class="px-1 py-0.5 bg-gray-100 dark:bg-gray-700 rounded">{company_name}</code> — Company</span>
                    <span><code class="px-1 py-0.5 bg-gray-100 dark:bg-gray-700 rounded">{plan_name}</code> — Plan name</span>
                    <span><code class="px-1 py-0.5 bg-gray-100 dark:bg-gray-700 rounded">{expires_at}</code> — Expiry date</span>
                    <span><code class="px-1 py-0.5 bg-gray-100 dark:bg-gray-700 rounded">{days_left}</code> — Days left</span>
                    <span><code class="px-1 py-0.5 bg-gray-100 dark:bg-gray-700 rounded">{user_name}</code> — User name</span>
                    <span><code class="px-1 py-0.5 bg-gray-100 dark:bg-gray-700 rounded">{bot_name}</code> — Bot name</span>
                    <span><code class="px-1 py-0.5 bg-gray-100 dark:bg-gray-700 rounded">{bot_username}</code> — @username</span>
                    <span><code class="px-1 py-0.5 bg-gray-100 dark:bg-gray-700 rounded">{message_type}</code> — Msg type</span>
                    <span><code class="px-1 py-0.5 bg-gray-100 dark:bg-gray-700 rounded">{group_count}</code> — # groups</span>
                </div>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-blue-500 to-cyan-500 text-white font-medium text-sm shadow-lg shadow-blue-500/25 hover:shadow-xl hover:-translate-y-0.5 transition-all duration-200">
                    Save Notification Templates
                </button>
            </div>
        </form>
    </div>
</section>