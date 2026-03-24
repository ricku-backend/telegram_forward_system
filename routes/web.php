<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\TelegramBotController;
use App\Http\Controllers\TelegramGroupController;
use App\Http\Controllers\ForwardKeywordController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\ScheduledForwardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SiteSettingsController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\ChatLookupController;
use App\Http\Controllers\MediaProxyController;
use App\Http\Controllers\LandingPageController;
use App\Http\Controllers\LandingSettingsController;
use App\Http\Controllers\LegalPageController;
use App\Http\Controllers\Admin\AppSettingsController;
use App\Http\Controllers\SubscriptionPlanController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ReminderBotController;
use App\Http\Controllers\SubscriberController;
use App\Http\Controllers\AiBotController;
use App\Http\Controllers\ChannelController;
use App\Http\Controllers\ChannelAuditController;
use App\Http\Controllers\Auth\SocialAuthController;
use Illuminate\Support\Facades\Route;

// ══════════════════════════════════════
// PUBLIC — Reminder Bot Webhook (no auth, no CSRF)
// ══════════════════════════════════════
Route::post('/reminder-bot/webhook/{webhook_token}', [ReminderBotController::class, 'handleWebhook'])
    ->name('reminder-bot.webhook')
    ->withoutMiddleware([
        \Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class,
        \App\Http\Middleware\TwoFactorMiddleware::class,
    ]);

// ══════════════════════════════════════
// PUBLIC — AI Bot Webhook (no auth, no CSRF)
// ══════════════════════════════════════
Route::post('/ai-bot/webhook/{webhook_token}', [AiBotController::class, 'handleWebhook'])
    ->name('ai-bot.webhook')
    ->withoutMiddleware([
        \Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class,
        \App\Http\Middleware\TwoFactorMiddleware::class,
    ]);

// Landing Page (public)
Route::get('/', [LandingPageController::class, 'index'])->name('landing');

// Legal Pages (public)
Route::get('/terms', [LegalPageController::class, 'terms'])->name('legal.terms');
Route::get('/privacy', [LegalPageController::class, 'privacy'])->name('legal.privacy');

Route::get('/auth/{provider}/redirect', [SocialAuthController::class, 'redirect'])
    ->name('auth.social.redirect')
    ->where('provider', 'google|facebook|twitter');

Route::get('/auth/{provider}/callback', [SocialAuthController::class, 'callback'])
    ->name('auth.social.callback')
    ->where('provider', 'google|facebook|twitter');

Route::get('/auth/telegram/callback', [SocialAuthController::class, 'telegramCallback'])
    ->name('auth.telegram.callback');

Route::middleware('auth')->group(function () {
    Route::get('/auth/social/complete-profile', [SocialAuthController::class, 'showCompleteProfile'])
        ->name('auth.social.complete-profile');
    Route::post('/auth/social/complete-profile', [SocialAuthController::class, 'completeProfile'])
        ->name('auth.social.complete-profile.store');
});

Route::middleware(['auth', 'verified', 'tenant'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::post('/profile/avatar', [ProfileController::class, 'updateAvatar'])->name('profile.avatar');
    Route::post('/profile/avatar/social', [ProfileController::class, 'useSocialAvatar'])->name('profile.avatar.social');
    Route::delete('/profile/avatar', [ProfileController::class, 'removeAvatar'])->name('profile.avatar.remove');
    Route::patch('/profile/font', [ProfileController::class, 'updateFont'])->name('profile.font');

    // ══════════════════════════════════════
    // FREE TRIAL
    // ══════════════════════════════════════
    Route::post('/trial/dismiss', function () {
        session(['trial_offer_dismissed' => true, 'trial_offer_dismissed_at' => now()->toIsoString()]);
        return response()->json(['ok' => true]);
    })->name('trial.dismiss');

    Route::post('/trial/start', [SubscriptionPlanController::class, 'startFreeTrial'])->name('trial.start');

    // ══════════════════════════════════════
    // Notifications API
    // ══════════════════════════════════════
    Route::prefix('notifications')->name('notifications.')->group(function () {
        Route::get('/', [NotificationController::class, 'index'])->name('index');
        Route::get('/unread-count', [NotificationController::class, 'unreadCount'])->name('unread-count');
        Route::patch('/{notification}/read', [NotificationController::class, 'markRead'])->name('mark-read');
        Route::post('/mark-all-read', [NotificationController::class, 'markAllRead'])->name('mark-all-read');
        Route::delete('/clear-all', [NotificationController::class, 'clearAll'])->name('clear-all');
        Route::delete('/clear/{type}', [NotificationController::class, 'clearByType'])->name('clear-type');
        Route::get('/settings', [NotificationController::class, 'getSettings'])->name('settings');
        Route::patch('/settings', [NotificationController::class, 'updateSettings'])->name('settings.update');
    });

    // ══════════════════════════════════════
    // REMINDER BOT SYSTEM
    // ══════════════════════════════════════
    Route::prefix('reminder-bot')->name('reminder-bot.')->group(function () {

        // Overview
        Route::get('/', [ReminderBotController::class, 'index'])->name('index');

        // API endpoints (AJAX)
        Route::get('/api/groups', [ReminderBotController::class, 'apiGetGroups'])->name('api.groups');
        Route::get('/api/users', [ReminderBotController::class, 'apiGetUsers'])->name('api.users');

        // Bots CRUD
        Route::get('/bots/create', [ReminderBotController::class, 'botsCreate'])->name('bots.create');
        Route::post('/bots', [ReminderBotController::class, 'botsStore'])->name('bots.store');
        Route::get('/bots/{bot}/edit', [ReminderBotController::class, 'botsEdit'])->name('bots.edit');
        Route::put('/bots/{bot}', [ReminderBotController::class, 'botsUpdate'])->name('bots.update');
        Route::delete('/bots/{bot}', [ReminderBotController::class, 'botsDestroy'])->name('bots.destroy');
        Route::post('/bots/{bot}/set-webhook', [ReminderBotController::class, 'botsSetWebhook'])->name('bots.set-webhook');

        // Reminders CRUD
        Route::get('/reminders', [ReminderBotController::class, 'remindersIndex'])->name('reminders.index');
        Route::get('/reminders/create', [ReminderBotController::class, 'remindersCreate'])->name('reminders.create');
        Route::post('/reminders', [ReminderBotController::class, 'remindersStore'])->name('reminders.store');
        Route::get('/reminders/{reminder}', [ReminderBotController::class, 'remindersShow'])->name('reminders.show');
        Route::get('/reminders/{reminder}/edit', [ReminderBotController::class, 'remindersEdit'])->name('reminders.edit');
        Route::put('/reminders/{reminder}', [ReminderBotController::class, 'remindersUpdate'])->name('reminders.update');
        Route::delete('/reminders/{reminder}', [ReminderBotController::class, 'remindersDestroy'])->name('reminders.destroy');

        // Reminder Actions
        Route::post('/reminders/{reminder}/send-now', [ReminderBotController::class, 'sendNow'])->name('reminders.send-now');
        Route::post('/reminders/{reminder}/renew', [ReminderBotController::class, 'renew'])->name('reminders.renew');
        Route::post('/reminders/send-all', [ReminderBotController::class, 'sendAll'])->name('reminders.send-all');

        // Payment & Trial Actions
        Route::post('/reminders/{reminder}/send-payment-info', [ReminderBotController::class, 'sendPaymentInfo'])->name('reminders.send-payment-info');
        Route::post('/reminders/{reminder}/confirm-payment', [ReminderBotController::class, 'confirmPayment'])->name('reminders.confirm-payment');
        Route::post('/reminders/{reminder}/start-trial', [ReminderBotController::class, 'startTrial'])->name('reminders.start-trial');

        // Logs
        Route::get('/logs', [ReminderBotController::class, 'logsIndex'])->name('logs.index');
        Route::delete('/logs/{log}', [ReminderBotController::class, 'logsDestroy'])->name('logs.destroy');
        Route::post('/logs/bulk-delete', [ReminderBotController::class, 'logsBulkDelete'])->name('logs.bulk-delete');
    });

    // ══════════════════════════════════════
    // AI BOT SYSTEM
    // ══════════════════════════════════════
    Route::prefix('ai-bot')->name('ai-bot.')->group(function () {

        // Overview / Dashboard
        Route::get('/', [AiBotController::class, 'index'])->name('index');

        // API endpoints (AJAX)
        Route::get('/api/groups', [AiBotController::class, 'apiGetGroups'])->name('api.groups');

        // Bots CRUD
        Route::get('/bots/create', [AiBotController::class, 'botsCreate'])->name('bots.create');
        Route::post('/bots', [AiBotController::class, 'botsStore'])->name('bots.store');
        Route::get('/bots/{bot}/edit', [AiBotController::class, 'botsEdit'])->name('bots.edit');
        Route::put('/bots/{bot}', [AiBotController::class, 'botsUpdate'])->name('bots.update');
        Route::delete('/bots/{bot}', [AiBotController::class, 'botsDestroy'])->name('bots.destroy');
        Route::post('/bots/{bot}/set-webhook', [AiBotController::class, 'botsSetWebhook'])->name('bots.set-webhook');

        // Keywords / Auto-Reply CRUD
        Route::get('/keywords', [AiBotController::class, 'keywordsIndex'])->name('keywords.index');
        Route::get('/keywords/create', [AiBotController::class, 'keywordsCreate'])->name('keywords.create');
        Route::post('/keywords', [AiBotController::class, 'keywordsStore'])->name('keywords.store');
        Route::get('/keywords/{keyword}/edit', [AiBotController::class, 'keywordsEdit'])->name('keywords.edit');
        Route::put('/keywords/{keyword}', [AiBotController::class, 'keywordsUpdate'])->name('keywords.update');
        Route::delete('/keywords/{keyword}', [AiBotController::class, 'keywordsDestroy'])->name('keywords.destroy');

        // Keyword Actions
        Route::post('/keywords/{keyword}/toggle', [AiBotController::class, 'keywordsToggle'])->name('keywords.toggle');
        Route::post('/keywords/reorder', [AiBotController::class, 'keywordsReorder'])->name('keywords.reorder');

        // Logs
        Route::get('/logs', [AiBotController::class, 'logsIndex'])->name('logs.index');
        Route::delete('/logs/{log}', [AiBotController::class, 'logsDestroy'])->name('logs.destroy');
        Route::post('/logs/bulk-delete', [AiBotController::class, 'logsBulkDelete'])->name('logs.bulk-delete');
        Route::post('/logs/delete-all', [AiBotController::class, 'logsDeleteAll'])->name('logs.delete-all');
    });

    // ══════════════════════════════════════
    // SUBSCRIBERS MANAGEMENT
    // ══════════════════════════════════════
    Route::prefix('subscribers')->name('subscribers.')->group(function () {
        Route::get('/', [SubscriberController::class, 'index'])->name('index');
        Route::get('/create', [SubscriberController::class, 'create'])->name('create');
        Route::post('/', [SubscriberController::class, 'store'])->name('store');
        Route::get('/api/groups', [SubscriberController::class, 'apiGetGroups'])->name('api.groups');
        Route::get('/{subscriber}', [SubscriberController::class, 'show'])->name('show');
        Route::get('/{subscriber}/edit', [SubscriberController::class, 'edit'])->name('edit');
        Route::put('/{subscriber}', [SubscriberController::class, 'update'])->name('update');
        Route::delete('/{subscriber}', [SubscriberController::class, 'destroy'])->name('destroy');

        // Actions
        Route::post('/{subscriber}/send-reminder', [SubscriberController::class, 'sendReminder'])->name('send-reminder');
        Route::post('/{subscriber}/link-telegram', [SubscriberController::class, 'linkTelegram'])->name('link-telegram');
        Route::post('/{subscriber}/create-reminder', [SubscriberController::class, 'createReminder'])->name('create-reminder');
    });

    // ★ Subscription Plans — VIEW accessible by ALL authenticated users
    Route::get('plans', [SubscriptionPlanController::class, 'index'])->name('plans.index');
    Route::post('plans/subscribe', [SubscriptionPlanController::class, 'subscribe'])->name('plans.subscribe');
    Route::patch('plans/cancel', [SubscriptionPlanController::class, 'cancelMySubscription'])->name('plans.cancel');

    // ★ Subscription Plans — MANAGEMENT by super admin only
    Route::middleware('can:manage_settings')->group(function () {
        Route::get('plans/create', [SubscriptionPlanController::class, 'create'])->name('plans.create');
        Route::post('plans', [SubscriptionPlanController::class, 'store'])->name('plans.store');
        Route::get('plans/{plan}/edit', [SubscriptionPlanController::class, 'edit'])->name('plans.edit');
        Route::put('plans/{plan}', [SubscriptionPlanController::class, 'update'])->name('plans.update');
        Route::delete('plans/{plan}', [SubscriptionPlanController::class, 'destroy'])->name('plans.destroy');

        Route::get('plans/subscriptions/manage', [SubscriptionPlanController::class, 'subscriptions'])->name('plans.subscriptions');
        Route::post('plans/subscriptions/assign', [SubscriptionPlanController::class, 'assignPlan'])->name('plans.assign');
        Route::patch('plans/subscriptions/{subscription}/cancel', [SubscriptionPlanController::class, 'cancelSubscription'])->name('plans.cancel-subscription');
    });

    // Site Settings (Super Admin only)
    Route::middleware('can:manage_settings')->group(function () {
        Route::get('admin/settings', AppSettingsController::class)->name('admin.settings');

        Route::get('settings', [SiteSettingsController::class, 'index'])->name('settings.index');
        Route::patch('settings', [SiteSettingsController::class, 'update'])->name('settings.update');
        Route::patch('settings/auto-delete', [SiteSettingsController::class, 'updateAutoDelete'])->name('settings.auto-delete');
        Route::post('settings/logo', [SiteSettingsController::class, 'uploadLogo'])->name('settings.logo.upload');
        Route::delete('settings/logo', [SiteSettingsController::class, 'removeLogo'])->name('settings.logo.remove');
        Route::patch('settings/font', [SiteSettingsController::class, 'updateFont'])->name('settings.font.update');
        Route::patch('settings/smtp', [SiteSettingsController::class, 'updateSmtp'])->name('settings.smtp.update');
        Route::post('settings/smtp/test', [SiteSettingsController::class, 'testEmail'])->name('settings.smtp.test');

        Route::patch('settings/terms', [SiteSettingsController::class, 'updateTerms'])->name('settings.terms.update');
        Route::patch('settings/privacy', [SiteSettingsController::class, 'updatePrivacy'])->name('settings.privacy.update');
        Route::patch('settings/legal', [SiteSettingsController::class, 'updateLegalSettings'])->name('settings.legal.update');

        Route::patch('settings/notification-templates', [SiteSettingsController::class, 'updateNotificationTemplates'])->name('settings.notification-templates.update');
        Route::patch('settings/channel-welcome', [SiteSettingsController::class, 'updateChannelWelcomeSettings'])->name('settings.channel-welcome.update');
        Route::patch('settings/channel-audit-export', [SiteSettingsController::class, 'updateChannelAuditExportSettings'])->name('settings.channel-audit-export.update');
        Route::patch('settings/security', [SiteSettingsController::class, 'updateSecuritySettings'])->name('settings.security.update');
        Route::patch('settings/social-login', [SiteSettingsController::class, 'updateSocialLoginSettings'])->name('settings.social-login.update');

        // ★ NEW: Free Trial Settings
        Route::patch('settings/trial', [SiteSettingsController::class, 'updateTrialSettings'])->name('settings.trial.update');

        Route::get('settings/landing', [LandingSettingsController::class, 'index'])->name('settings.landing');
        Route::patch('settings/landing', [LandingSettingsController::class, 'updateSettings'])->name('settings.landing.update');

        Route::get('settings/landing/plans/create', [LandingSettingsController::class, 'createPlan'])->name('settings.landing.plans.create');
        Route::post('settings/landing/plans', [LandingSettingsController::class, 'storePlan'])->name('settings.landing.plans.store');
        Route::get('settings/landing/plans/{plan}/edit', [LandingSettingsController::class, 'editPlan'])->name('settings.landing.plans.edit');
        Route::put('settings/landing/plans/{plan}', [LandingSettingsController::class, 'updatePlan'])->name('settings.landing.plans.update');
        Route::delete('settings/landing/plans/{plan}', [LandingSettingsController::class, 'destroyPlan'])->name('settings.landing.plans.destroy');

        Route::get('settings/landing/sections/create', [LandingSettingsController::class, 'createSection'])->name('settings.landing.sections.create');
        Route::post('settings/landing/sections', [LandingSettingsController::class, 'storeSection'])->name('settings.landing.sections.store');
        Route::get('settings/landing/sections/{section}/edit', [LandingSettingsController::class, 'editSection'])->name('settings.landing.sections.edit');
        Route::put('settings/landing/sections/{section}', [LandingSettingsController::class, 'updateSection'])->name('settings.landing.sections.update');
        Route::delete('settings/landing/sections/{section}', [LandingSettingsController::class, 'destroySection'])->name('settings.landing.sections.destroy');
    });

    // Companies (Super Admin only)
    Route::middleware('can:manage_companies')->group(function () {
        Route::resource('companies', CompanyController::class);
    });

    // Permissions Management
    Route::middleware('can:manage_permissions')->group(function () {
        Route::get('permissions', [PermissionController::class, 'index'])->name('permissions.index');
        Route::patch('permissions/role/{role}', [PermissionController::class, 'updateRole'])->name('permissions.update-role');
        Route::get('permissions/users', [PermissionController::class, 'userPermissions'])->name('permissions.user-permissions');
        Route::patch('permissions/users/{user}', [PermissionController::class, 'updateUserPermissions'])->name('permissions.update-user-permissions');
        Route::get('permissions/user-groups', [PermissionController::class, 'userGroups'])->name('permissions.user-groups');
        Route::patch('permissions/user-groups/{user}', [PermissionController::class, 'updateUserGroups'])->name('permissions.update-user-groups');
    });

    // Users Management
    Route::middleware('can:manage_users')->group(function () {
        Route::resource('users', UserController::class);
    });

    // Chat & ID Lookup
    Route::middleware('can:view_bots')->group(function () {
        Route::get('chat-lookup', [ChatLookupController::class, 'index'])->name('chat-lookup.index');
        Route::post('chat-lookup/{chat}/add-as-group', [ChatLookupController::class, 'addAsGroup'])->name('chat-lookup.add-as-group');
        Route::post('chat-lookup/{chat}/refresh', [ChatLookupController::class, 'refreshChat'])->name('chat-lookup.refresh');
    });

    // Telegram Bots
    Route::middleware('can:view_bots')->group(function () {
        Route::get('bots', [TelegramBotController::class, 'index'])->name('bots.index');
        Route::get('bots/{bot}', [TelegramBotController::class, 'show'])->name('bots.show');
        Route::get('bots/{bot}/webhook-info', [TelegramBotController::class, 'getWebhookInfo'])->name('bots.webhook-info');
    });
    Route::middleware(['can:manage_bots'])->group(function () {
        Route::get('bots-create', [TelegramBotController::class, 'create'])->name('bots.create')->middleware('plan.limit:max_bots');
        Route::post('bots', [TelegramBotController::class, 'store'])->name('bots.store')->middleware('plan.limit:max_bots');
        Route::get('bots/{bot}/edit', [TelegramBotController::class, 'edit'])->name('bots.edit');
        Route::put('bots/{bot}', [TelegramBotController::class, 'update'])->name('bots.update');
        Route::delete('bots/{bot}', [TelegramBotController::class, 'destroy'])->name('bots.destroy');
        Route::post('bots/{bot}/set-webhook', [TelegramBotController::class, 'setWebhook'])->name('bots.set-webhook');
        Route::post('bots/{bot}/reset-webhook', [TelegramBotController::class, 'resetWebhook'])->name('bots.reset-webhook');
    });

    // Telegram Groups
    Route::middleware('can:view_groups')->group(function () {
        Route::get('groups', [TelegramGroupController::class, 'index'])->name('groups.index');
        Route::get('channels', [ChannelController::class, 'index'])->name('channels.index');
        Route::get('channels/audit/history', [ChannelAuditController::class, 'globalIndex'])->name('channels.audit.global');
        Route::get('channels/{channel}', [ChannelController::class, 'show'])->whereNumber('channel')->name('channels.show');
        Route::get('channels/{channel}/audit', [ChannelAuditController::class, 'index'])->whereNumber('channel')->name('channels.audit');
        Route::get('channels/{channel}/audit/summary', [ChannelAuditController::class, 'summary'])->whereNumber('channel')->name('channels.audit.summary');
    });
    Route::middleware('can:manage_groups')->group(function () {
        Route::get('groups/create', [TelegramGroupController::class, 'create'])->name('groups.create');
        Route::post('groups', [TelegramGroupController::class, 'store'])->name('groups.store');
        Route::get('groups/{group}/edit', [TelegramGroupController::class, 'edit'])->name('groups.edit');
        Route::put('groups/{group}', [TelegramGroupController::class, 'update'])->name('groups.update');
        Route::delete('groups/{group}', [TelegramGroupController::class, 'destroy'])->name('groups.destroy');

        Route::get('channels/create', [ChannelController::class, 'create'])->name('channels.create');
        Route::post('channels', [ChannelController::class, 'store'])->name('channels.store');
        Route::get('channels/{channel}/edit', [ChannelController::class, 'edit'])->whereNumber('channel')->name('channels.edit');
        Route::put('channels/{channel}', [ChannelController::class, 'update'])->whereNumber('channel')->name('channels.update');
        Route::delete('channels/{channel}', [ChannelController::class, 'destroy'])->whereNumber('channel')->name('channels.destroy');
        Route::post('channels/{channel}/toggle', [ChannelController::class, 'toggleActive'])->whereNumber('channel')->name('channels.toggle');
        Route::post('channels/{channel}/sync', [ChannelController::class, 'syncMemberCount'])->whereNumber('channel')->name('channels.sync');
    });

    // Forward Keywords
    Route::middleware('can:view_keywords')->group(function () {
        Route::get('keywords', [ForwardKeywordController::class, 'index'])->name('keywords.index');
        Route::get('keywords/get-groups', [ForwardKeywordController::class, 'getGroups'])->name('keywords.get-groups');
    });
    Route::middleware('can:manage_keywords')->group(function () {
        Route::get('keywords/create', [ForwardKeywordController::class, 'create'])->name('keywords.create');
        Route::post('keywords', [ForwardKeywordController::class, 'store'])->name('keywords.store');
        Route::get('keywords/{keyword}/edit', [ForwardKeywordController::class, 'edit'])->name('keywords.edit');
        Route::put('keywords/{keyword}', [ForwardKeywordController::class, 'update'])->name('keywords.update');
        Route::delete('keywords/{keyword}', [ForwardKeywordController::class, 'destroy'])->name('keywords.destroy');
    });

    // Scheduled Forwards
    Route::middleware(['can:view_scheduled', 'plan.feature:can_schedule_messages'])->group(function () {
        Route::get('scheduled', [ScheduledForwardController::class, 'index'])->name('scheduled.index');
        Route::get('scheduled/{scheduled}', [ScheduledForwardController::class, 'show'])->name('scheduled.show');
    });
    Route::middleware(['can:manage_scheduled_forwards', 'plan.feature:can_schedule_messages'])->group(function () {
        Route::get('scheduled-create', [ScheduledForwardController::class, 'create'])->name('scheduled.create');
        Route::post('scheduled', [ScheduledForwardController::class, 'store'])->name('scheduled.store');
        Route::get('scheduled/{scheduled}/edit', [ScheduledForwardController::class, 'edit'])->name('scheduled.edit');
        Route::put('scheduled/{scheduled}', [ScheduledForwardController::class, 'update'])->name('scheduled.update');
        Route::delete('scheduled/{scheduled}', [ScheduledForwardController::class, 'destroy'])->name('scheduled.destroy');
    });

    // Audit Logs
    Route::middleware('can:view_audit_logs')->group(function () {
        Route::get('audit', [AuditLogController::class, 'index'])->name('audit.index');
        Route::get('audit/{log}', [AuditLogController::class, 'show'])->name('audit.show');
        Route::get('media/{log}/{type?}', [MediaProxyController::class, 'show'])->name('media.show');
    });

    Route::middleware('can:view_audit_logs')->group(function () {
        Route::delete('audit/{log}', [AuditLogController::class, 'destroy'])->name('audit.destroy');
        Route::post('audit/bulk-delete', [AuditLogController::class, 'bulkDelete'])->name('audit.bulk-delete');
        Route::post('audit/delete-all', [AuditLogController::class, 'deleteAll'])->name('audit.delete-all');
    });

    Route::middleware(['can:export_audit_logs', 'plan.feature:can_export_logs'])->group(function () {
        Route::get('audit-export/csv', [AuditLogController::class, 'export'])->name('audit.export');
    });
});

require __DIR__.'/auth.php';