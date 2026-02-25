<?php

namespace App\Http\Controllers;

use App\Models\ReminderBot;
use App\Models\ReminderGroup;
use App\Models\ReminderDetectedChat;
use App\Models\Reminder;
use App\Models\ReminderLog;
use App\Models\Company;
use App\Models\SubscriptionPlan;
use App\Services\ReminderBotService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class ReminderBotController extends Controller
{
    protected ReminderBotService $service;

    public function __construct(ReminderBotService $service)
    {
        $this->service = $service;
    }

    // ═══════════════════════════════════════
    // DASHBOARD / MAIN PAGE
    // ═══════════════════════════════════════

    public function index()
    {
        $user = auth()->user();
        $botIds = $this->accessibleBotIds($user);

        $bots = ReminderBot::with(['company', 'groups'])
            ->withCount('reminders')
            ->whereIn('id', $botIds)
            ->get();

        $groups = ReminderGroup::with('reminderBot')
            ->whereIn('reminder_bot_id', $botIds)
            ->whereNull('message_thread_id')
            ->get();

        $stats = [
            'total_bots' => $bots->count(),
            'total_groups' => $groups->count(),
            'total_reminders' => Reminder::whereIn('reminder_bot_id', $botIds)->count(),
            'active_reminders' => Reminder::whereIn('reminder_bot_id', $botIds)->active()->count(),
            'expiring_7d' => Reminder::whereIn('reminder_bot_id', $botIds)->active()
                ->whereNotNull('expires_at')
                ->whereBetween('expires_at', [now(), now()->addDays(7)])->count(),
            'expired' => Reminder::whereIn('reminder_bot_id', $botIds)->active()
                ->whereNotNull('expires_at')
                ->where('expires_at', '<', now())->count(),
        ];

        return view('reminder-bot.index', compact('bots', 'groups', 'stats'));
    }

    // ═══════════════════════════════════════
    // BOTS CRUD
    // ═══════════════════════════════════════

    public function botsCreate()
    {
        $companies = auth()->user()->isSuperAdmin()
            ? Company::all()
            : Company::where('id', auth()->user()->company_id)->get();

        return view('reminder-bot.bots.create', compact('companies'));
    }

    public function botsStore(Request $request)
    {
        $validated = $request->validate([
            'company_id' => 'required|exists:companies,id',
            'name' => 'required|string|max:255',
            'bot_token' => 'required|string',
        ]);

        $tgResponse = Http::get("https://api.telegram.org/bot{$validated['bot_token']}/getMe");
        if (!$tgResponse->successful() || !($tgResponse->json('ok') ?? false)) {
            return back()->withInput()->withErrors(['bot_token' => 'Invalid bot token.']);
        }

        $botUsername = $tgResponse->json('result.username');

        $bot = ReminderBot::create([
            'company_id' => $validated['company_id'],
            'name' => $validated['name'],
            'bot_token' => $validated['bot_token'],
            'bot_username' => $botUsername,
            'webhook_token' => Str::random(64),
            'is_active' => true,
        ]);

        $result = $this->service->setWebhook($bot);

        $msg = "Bot created successfully!";
        if ($result['success']) {
            $msg .= " Webhook configured.";
        } else {
            $msg .= " Webhook setup note: " . $result['message'];
        }

        return redirect()->route('reminder-bot.index')->with('success', $msg);
    }

    public function botsEdit(ReminderBot $bot)
    {
        $this->authorizeBot($bot);
        $companies = auth()->user()->isSuperAdmin()
            ? Company::all()
            : Company::where('id', auth()->user()->company_id)->get();

        return view('reminder-bot.bots.edit', compact('bot', 'companies'));
    }

    public function botsUpdate(Request $request, ReminderBot $bot)
    {
        $this->authorizeBot($bot);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'is_active' => 'boolean',
        ]);

        $bot->update([
            'name' => $validated['name'],
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('reminder-bot.index')->with('success', 'Bot updated.');
    }

    public function botsDestroy(ReminderBot $bot)
    {
        $this->authorizeBot($bot);
        $this->service->removeWebhook($bot);
        $bot->delete();

        return redirect()->route('reminder-bot.index')->with('success', 'Bot deleted.');
    }

    public function botsSetWebhook(ReminderBot $bot)
    {
        $this->authorizeBot($bot);
        $result = $this->service->setWebhook($bot);

        return back()->with($result['success'] ? 'success' : 'error', $result['message']);
    }

    // ═══════════════════════════════════════
    // REMINDERS CRUD
    // ═══════════════════════════════════════

    public function remindersIndex(Request $request)
    {
        $user = auth()->user();
        $botIds = $this->accessibleBotIds($user);

        $query = Reminder::with(['reminderBot', 'reminderGroup', 'creator'])
            ->whereIn('reminder_bot_id', $botIds);

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('customer_name', 'like', "%{$s}%")
                  ->orWhere('telegram_username', 'like', "%{$s}%")
                  ->orWhere('subject', 'like', "%{$s}%");
            });
        }

        if ($request->filled('status')) $query->where('status', $request->status);
        if ($request->filled('type')) $query->where('type', $request->type);
        if ($request->filled('source')) $query->where('source', $request->source);
        if ($request->filled('bot_id')) $query->where('reminder_bot_id', $request->bot_id);
        if ($request->filled('group_id')) $query->where('reminder_group_id', $request->group_id);

        $reminders = $query->latest()->paginate(20);

        $bots = ReminderBot::whereIn('id', $botIds)->get();
        $groups = ReminderGroup::whereIn('reminder_bot_id', $botIds)->get();

        $stats = [
            'total' => Reminder::whereIn('reminder_bot_id', $botIds)->count(),
            'active' => Reminder::whereIn('reminder_bot_id', $botIds)->active()->count(),
            'expiring' => Reminder::whereIn('reminder_bot_id', $botIds)->active()
                ->whereNotNull('expires_at')
                ->whereBetween('expires_at', [now(), now()->addDays(7)])->count(),
            'expired' => Reminder::whereIn('reminder_bot_id', $botIds)->active()
                ->whereNotNull('expires_at')
                ->where('expires_at', '<', now())->count(),
        ];

        return view('reminder-bot.reminders.index', compact('reminders', 'bots', 'groups', 'stats'));
    }

    public function remindersCreate(Request $request)
    {
        $user = auth()->user();
        $botIds = $this->accessibleBotIds($user);

        $bots = ReminderBot::whereIn('id', $botIds)->where('is_active', true)->get();
        $groups = ReminderGroup::whereIn('reminder_bot_id', $botIds)->get();
        $plans = SubscriptionPlan::where('is_active', true)->orderBy('price')->get();

        $selectedBotId = $request->get('bot_id', $bots->first()?->id);
        $detectedUsers = $selectedBotId
            ? ReminderDetectedChat::where('reminder_bot_id', $selectedBotId)->where('chat_type', 'private')->get()
            : collect();

        return view('reminder-bot.reminders.create', compact('bots', 'groups', 'detectedUsers', 'selectedBotId', 'plans'));
    }

    public function remindersStore(Request $request)
    {
        $validated = $request->validate([
            'reminder_bot_id'      => 'required|exists:reminder_bots,id',
            'reminder_group_id'    => 'required|exists:reminder_groups,id',
            'target_thread_id'     => 'nullable|string',
            'telegram_user_id'     => 'required|string',
            'customer_name'        => 'required|string|max:255',
            'telegram_username'    => 'nullable|string|max:255',
            'profile_photo_url'    => 'nullable|string',
            'subject'              => 'required|string|max:255',
            'message'              => 'required|string',
            'type'                 => 'required|in:subscription,expiry,payment,custom,general,forward_plan,trial',
            'priority'             => 'required|in:low,normal,high,urgent',
            'source'               => 'nullable|in:manual,forward_plan,custom',
            'subscription_plan_id' => 'nullable|exists:subscription_plans,id',
            'plan_months'          => 'nullable|integer|min:0|max:120',   // ★ FIX: min:0 (was min:1)
            'plan_price'           => 'nullable|numeric|min:0',
            'is_trial'             => 'nullable|boolean',                  // ★ FIX: nullable
            'auto_renew'           => 'nullable|boolean',                  // ★ FIX: nullable
            'expires_at'           => 'nullable|date',
            'remind_days_before'   => 'nullable|string',
            'send_on_expiry'       => 'nullable|boolean',                  // ★ FIX: nullable
            'is_instant'           => 'nullable|boolean',                  // ★ FIX: add this
            'payment_config'       => 'nullable|array',
            'payment_config.*'     => 'nullable',                          // ★ FIX: allow nested
            'notes'                => 'nullable|string',
        ]);

        $group = ReminderGroup::findOrFail($validated['reminder_group_id']);
        $bot = ReminderBot::findOrFail($validated['reminder_bot_id']);
        $this->authorizeBot($bot);

        $remindDays = null;
        if (!empty($validated['remind_days_before'])) {
            $remindDays = array_map('intval', array_filter(explode(',', $validated['remind_days_before'])));
            rsort($remindDays);
        }

        $planMonths = (int) ($validated['plan_months'] ?? 0);
        $isTrial = $request->boolean('is_trial', false);

        // Calculate expiry date
        $expiresAt = $validated['expires_at'] ?? null;
        $trialEndsAt = null;

        if ($isTrial) {
            $trialEndsAt = now()->addDays(7);
            $expiresAt = $trialEndsAt->toDateString();
        } elseif ($planMonths > 0 && !$expiresAt) {
            $expiresAt = now()->addMonths($planMonths)->toDateString();
        }

        // Build payment_config from form inputs
        $paymentConfig = $this->buildPaymentConfig($request);

        $reminder = Reminder::create([
            'company_id' => $bot->company_id,
            'reminder_bot_id' => $bot->id,
            'created_by' => auth()->id(),
            'reminder_group_id' => $group->id,
            'target_group_chat_id' => $group->group_chat_id,
            'target_thread_id' => $validated['target_thread_id'] ?? $group->message_thread_id,
            'customer_name' => $validated['customer_name'],
            'telegram_username' => $validated['telegram_username'],
            'telegram_user_id' => $validated['telegram_user_id'],
            'profile_photo_url' => $validated['profile_photo_url'],
            'subject' => $validated['subject'],
            'message' => $validated['message'],
            'type' => $validated['type'],
            'priority' => $validated['priority'],
            'source' => $validated['source'] ?? 'manual',
            'subscription_plan_id' => $validated['subscription_plan_id'] ?? null,
            'plan_months' => $planMonths > 0 ? $planMonths : null,
            'plan_price' => $validated['plan_price'] ?? null,
            'is_trial' => $isTrial,
            'trial_ends_at' => $trialEndsAt,
            'auto_renew' => $request->boolean('auto_renew', false),
            'payment_status' => 'none',
            'payment_config' => $paymentConfig,
            'expires_at' => $expiresAt,
            'remind_days_before' => $remindDays,
            'send_on_expiry' => $request->boolean('send_on_expiry', true),
            'status' => 'active',
        ]);

        ReminderLog::create([
            'reminder_id' => $reminder->id,
            'reminder_bot_id' => $bot->id,
            'action' => $isTrial ? 'trial_started' : 'created',
            'target_chat_id' => $group->group_chat_id,
            'target_thread_id' => $validated['target_thread_id'] ?? $group->message_thread_id,
            'customer_name' => $validated['customer_name'],
            'telegram_username' => $validated['telegram_username'],
            'message_sent' => $isTrial ? "7-day trial started" : null,
            'triggered_by' => 'manual',
            'triggered_by_user_id' => auth()->id(),
        ]);

        if ($request->boolean('is_instant')) {
            $this->service->sendReminder($reminder, 'instant', auth()->id());
        }

        return redirect()->route('reminder-bot.reminders.index')->with('success', 'Reminder created!');
    }

    public function remindersShow(Reminder $reminder)
    {
        $this->authorizeReminder($reminder);
        $reminder->load(['reminderBot', 'reminderGroup', 'creator', 'subscriptionPlan', 'logs' => function ($q) {
            $q->latest()->limit(50);
        }, 'logs.triggeredByUser']);

        return view('reminder-bot.reminders.show', compact('reminder'));
    }

    public function remindersEdit(Reminder $reminder)
    {
        $this->authorizeReminder($reminder);

        $user = auth()->user();
        $botIds = $this->accessibleBotIds($user);
        $bots = ReminderBot::whereIn('id', $botIds)->where('is_active', true)->get();
        $groups = ReminderGroup::whereIn('reminder_bot_id', $botIds)->get();
        $detectedUsers = ReminderDetectedChat::where('reminder_bot_id', $reminder->reminder_bot_id)->where('chat_type', 'private')->get();
        $plans = SubscriptionPlan::where('is_active', true)->orderBy('price')->get();

        return view('reminder-bot.reminders.edit', compact('reminder', 'bots', 'groups', 'detectedUsers', 'plans'));
    }

    public function remindersUpdate(Request $request, Reminder $reminder)
    {
        $this->authorizeReminder($reminder);

        $validated = $request->validate([
            'reminder_group_id'    => 'required|exists:reminder_groups,id',
            'target_thread_id'     => 'nullable|string',
            'telegram_user_id'     => 'required|string',
            'customer_name'        => 'required|string|max:255',
            'telegram_username'    => 'nullable|string|max:255',
            'subject'              => 'required|string|max:255',
            'message'              => 'required|string',
            'type'                 => 'required|in:subscription,expiry,payment,custom,general,forward_plan,trial',
            'priority'             => 'required|in:low,normal,high,urgent',
            'source'               => 'nullable|in:manual,forward_plan,custom',
            'subscription_plan_id' => 'nullable',
            'plan_months'          => 'nullable|integer|min:0|max:120',   // ★ FIX: min:0
            'plan_price'           => 'nullable|numeric|min:0',
            'auto_renew'           => 'nullable|boolean',                  // ★ FIX: nullable
            'expires_at'           => 'nullable|date',
            'remind_days_before'   => 'nullable|string',
            'send_on_expiry'       => 'nullable|boolean',                  // ★ FIX: nullable
            'status'               => 'required|in:active,paused,completed,cancelled,trial_expired',
            'payment_config'       => 'nullable|array',
            'payment_config.*'     => 'nullable',                          // ★ FIX
            'notes'                => 'nullable|string',
        ]);

        $group = ReminderGroup::findOrFail($validated['reminder_group_id']);

        $remindDays = null;
        if (!empty($validated['remind_days_before'])) {
            $remindDays = array_map('intval', array_filter(explode(',', $validated['remind_days_before'])));
            rsort($remindDays);
        }

        $paymentConfig = $this->buildPaymentConfig($request);

        $reminder->update([
            'reminder_group_id' => $group->id,
            'target_group_chat_id' => $group->group_chat_id,
            'target_thread_id' => $validated['target_thread_id'] ?? $group->message_thread_id,
            'customer_name' => $validated['customer_name'],
            'telegram_username' => $validated['telegram_username'],
            'telegram_user_id' => $validated['telegram_user_id'],
            'subject' => $validated['subject'],
            'message' => $validated['message'],
            'type' => $validated['type'],
            'priority' => $validated['priority'],
            'source' => $validated['source'] ?? $reminder->source,
            'plan_months' => (int) ($validated['plan_months'] ?? 0) ?: null,
            'plan_price' => $validated['plan_price'] ?? null,
            'auto_renew' => $request->boolean('auto_renew', false),
            'expires_at' => $validated['expires_at'],
            'remind_days_before' => $remindDays,
            'send_on_expiry' => $request->boolean('send_on_expiry', true),
            'status' => $validated['status'],
            'payment_config' => $paymentConfig,
            'notes' => $validated['notes'],
        ]);

        return redirect()->route('reminder-bot.reminders.index')->with('success', 'Reminder updated.');
    }

    public function remindersDestroy(Reminder $reminder)
    {
        $this->authorizeReminder($reminder);
        $reminder->delete();

        return redirect()->route('reminder-bot.reminders.index')->with('success', 'Reminder deleted.');
    }

    // ═══════════════════════════════════════
    // ACTIONS
    // ═══════════════════════════════════════

    public function sendNow(Reminder $reminder)
    {
        $this->authorizeReminder($reminder);
        $result = $this->service->sendReminder($reminder, 'instant', auth()->id());

        return back()->with($result['success'] ? 'success' : 'error',
            $result['success'] ? 'Reminder sent!' : 'Send failed: ' . $result['message']);
    }

    public function sendAll(Request $request)
    {
        $botId = $request->input('bot_id');
        $bot = ReminderBot::findOrFail($botId);
        $this->authorizeBot($bot);

        $result = $this->service->sendAllReminders($bot, auth()->id());

        return back()->with('success', "Sent: {$result['sent']}, Failed: {$result['failed']}, Total: {$result['total']}");
    }

    public function renew(Request $request, Reminder $reminder)
    {
        $this->authorizeReminder($reminder);

        $validated = $request->validate([
            'new_expires_at' => 'required|date|after:today',
            'renewal_notes' => 'nullable|string',
        ]);

        $reminder->update([
            'original_expires_at' => $reminder->expires_at,
            'expires_at' => $validated['new_expires_at'],
            'renewed_at' => now(),
            'status' => 'active',
            'is_trial' => false,
            'days_sent' => null,
            'notes' => trim(($reminder->notes ?? '') . "\n🔄 Renewed: " . ($validated['renewal_notes'] ?? 'Subscription renewed')),
        ]);

        ReminderLog::create([
            'reminder_id' => $reminder->id,
            'reminder_bot_id' => $reminder->reminder_bot_id,
            'action' => 'renewed',
            'target_chat_id' => $reminder->target_group_chat_id,
            'target_thread_id' => $reminder->target_thread_id,
            'customer_name' => $reminder->customer_name,
            'telegram_username' => $reminder->telegram_username,
            'message_sent' => "Renewed until " . $validated['new_expires_at'] . ". " . ($validated['renewal_notes'] ?? ''),
            'triggered_by' => 'manual',
            'triggered_by_user_id' => auth()->id(),
        ]);

        $this->service->sendRenewalConfirmation($reminder);

        return back()->with('success', 'Subscription renewed until ' . $validated['new_expires_at']);
    }

    public function sendPaymentInfo(Reminder $reminder)
    {
        $this->authorizeReminder($reminder);
        $result = $this->service->sendPaymentInfo($reminder);

        return back()->with($result['success'] ? 'success' : 'error',
            $result['success'] ? 'Payment info sent!' : 'Failed: ' . $result['message']);
    }

    public function confirmPayment(Request $request, Reminder $reminder)
    {
        $this->authorizeReminder($reminder);

        $planMonths = (int) ($reminder->plan_months ?? 1);

        $reminder->update([
            'payment_status' => 'confirmed',
            'payment_confirmed_at' => now(),
            'payment_reference' => $request->input('reference', 'REM-' . $reminder->id),
        ]);

        // Auto-renew
        if ($reminder->auto_renew || $request->boolean('renew', true)) {
            $baseDate = ($reminder->expires_at && $reminder->expires_at->isFuture())
                ? $reminder->expires_at
                : now();

            $reminder->update([
                'original_expires_at' => $reminder->expires_at,
                'expires_at' => $baseDate->copy()->addMonths($planMonths),
                'renewed_at' => now(),
                'status' => 'active',
                'is_trial' => false,
                'days_sent' => null,
            ]);

            $this->service->sendRenewalConfirmation($reminder);
        }

        ReminderLog::create([
            'reminder_id' => $reminder->id,
            'reminder_bot_id' => $reminder->reminder_bot_id,
            'action' => 'payment_confirmed',
            'target_chat_id' => $reminder->target_group_chat_id,
            'target_thread_id' => $reminder->target_thread_id,
            'customer_name' => $reminder->customer_name,
            'telegram_username' => $reminder->telegram_username,
            'message_sent' => "Payment confirmed. Renewed for {$planMonths} month(s).",
            'triggered_by' => 'manual',
            'triggered_by_user_id' => auth()->id(),
        ]);

        return back()->with('success', "Payment confirmed! Subscription renewed for {$planMonths} month(s).");
    }

    public function startTrial(Reminder $reminder)
    {
        $this->authorizeReminder($reminder);

        $trialEndsAt = now()->addDays(7);

        $reminder->update([
            'is_trial' => true,
            'trial_ends_at' => $trialEndsAt,
            'expires_at' => $trialEndsAt,
            'status' => 'active',
        ]);

        $this->service->sendTrialNotification($reminder);

        ReminderLog::create([
            'reminder_id' => $reminder->id,
            'reminder_bot_id' => $reminder->reminder_bot_id,
            'action' => 'trial_started',
            'target_chat_id' => $reminder->target_group_chat_id,
            'target_thread_id' => $reminder->target_thread_id,
            'customer_name' => $reminder->customer_name,
            'telegram_username' => $reminder->telegram_username,
            'message_sent' => "7-day trial started. Ends: {$trialEndsAt->format('M d, Y')}",
            'triggered_by' => 'manual',
            'triggered_by_user_id' => auth()->id(),
        ]);

        return back()->with('success', "7-day trial started! Expires: {$trialEndsAt->format('M d, Y')}");
    }

    // ═══════════════════════════════════════
    // LOGS
    // ═══════════════════════════════════════

    public function logsIndex(Request $request)
    {
        $user = auth()->user();
        $botIds = $this->accessibleBotIds($user);

        $query = ReminderLog::with(['reminder', 'reminderBot', 'triggeredByUser'])
            ->whereIn('reminder_bot_id', $botIds);

        if ($request->filled('action')) $query->where('action', $request->action);
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('customer_name', 'like', "%{$s}%")
                  ->orWhere('telegram_username', 'like', "%{$s}%")
                  ->orWhere('message_sent', 'like', "%{$s}%");
            });
        }

        $logs = $query->latest()->paginate(30);

        return view('reminder-bot.logs.index', compact('logs'));
    }

    public function logsDestroy(ReminderLog $log)
    {
        $log->delete();
        return back()->with('success', 'Log deleted.');
    }

    public function logsBulkDelete(Request $request)
    {
        $ids = $request->input('ids', []);
        if (!empty($ids)) {
            ReminderLog::whereIn('id', $ids)->delete();
        }
        return back()->with('success', count($ids) . ' log(s) deleted.');
    }

    // ═══════════════════════════════════════
    // API / AJAX ENDPOINTS
    // ═══════════════════════════════════════

    public function apiGetGroups(Request $request)
    {
        $botId = $request->input('bot_id');
        $groups = ReminderGroup::where('reminder_bot_id', $botId)
            ->where('is_active', true)
            ->get(['id', 'group_name', 'group_chat_id', 'message_thread_id', 'topic_name', 'is_forum']);

        return response()->json($groups);
    }

    public function apiGetUsers(Request $request)
    {
        $botId = $request->input('bot_id');
        $search = $request->input('search', '');

        $query = ReminderDetectedChat::where('reminder_bot_id', $botId)
            ->where('chat_type', 'private');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('username', 'like', "%{$search}%")
                  ->orWhere('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%");
            });
        }

        $users = $query->latest('last_seen_at')->get()->map(function ($u) {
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
        });

        return response()->json($users);
    }

    // ═══════════════════════════════════════
    // WEBHOOK ENDPOINT (public, no auth)
    // ═══════════════════════════════════════

    public function handleWebhook(string $webhook_token)
    {
        $bot = ReminderBot::where('webhook_token', $webhook_token)
            ->where('is_active', true)
            ->first();

        if (!$bot) {
            return response()->json(['ok' => false], 404);
        }

        $update = json_decode(file_get_contents('php://input'), true);

        if (!$update) {
            return response()->json(['ok' => true]);
        }

        Log::info('ReminderBot webhook received', [
            'bot_id' => $bot->id,
            'bot_name' => $bot->name,
            'update_id' => $update['update_id'] ?? null,
        ]);

        $this->service->processWebhook($update, $bot);

        return response()->json(['ok' => true]);
    }

    // ═══════════════════════════════════════
    // HELPERS
    // ═══════════════════════════════════════

    /**
     * Build payment_config array from request inputs.
     */
    protected function buildPaymentConfig(Request $request): ?array
    {
        $pc = $request->input('payment_config');
        if (!$pc || !is_array($pc)) {
            return null;
        }

        return [
            'show_pay_button' => (bool) ($pc['show_pay_button'] ?? false),
            'show_support_button' => (bool) ($pc['show_support_button'] ?? false),
            'show_details_button' => (bool) ($pc['show_details_button'] ?? false),
            'show_call_button' => (bool) ($pc['show_call_button'] ?? false),
            'show_email_button' => (bool) ($pc['show_email_button'] ?? false),
            'show_telegram_button' => (bool) ($pc['show_telegram_button'] ?? false),
            'pay_button_text' => $pc['pay_button_text'] ?? '💳 Pay Now',
            'support_button_text' => $pc['support_button_text'] ?? '📞 Contact Support',
            'details_button_text' => $pc['details_button_text'] ?? '📋 View Details',
            'call_button_text' => $pc['call_button_text'] ?? '📱 Call Us',
            'email_button_text' => $pc['email_button_text'] ?? '📧 Send Email',
            'telegram_button_text' => $pc['telegram_button_text'] ?? '✈️ Telegram',
            'payment_currency' => $pc['payment_currency'] ?? 'USD',
            'payment_amount' => $pc['payment_amount'] ?? null,
            'payment_methods' => $pc['payment_methods'] ?? '',
            'payment_instructions' => $pc['payment_instructions'] ?? '',
            'support_telegram' => $pc['support_telegram'] ?? '',
            'support_email' => $pc['support_email'] ?? '',
            'support_phone' => $pc['support_phone'] ?? '',
        ];
    }

    protected function accessibleBotIds($user): array
    {
        if ($user->isSuperAdmin()) {
            return ReminderBot::pluck('id')->toArray();
        }
        return ReminderBot::where('company_id', $user->company_id)->pluck('id')->toArray();
    }

    protected function authorizeBot(ReminderBot $bot): void
    {
        $user = auth()->user();
        if (!$user->isSuperAdmin() && $bot->company_id !== $user->company_id) {
            abort(403);
        }
    }

    protected function authorizeReminder(Reminder $reminder): void
    {
        $user = auth()->user();
        if (!$user->isSuperAdmin() && $reminder->company_id !== $user->company_id) {
            abort(403);
        }
    }
}