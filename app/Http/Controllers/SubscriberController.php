<?php

namespace App\Http\Controllers;

use App\Models\Subscriber;
use App\Models\Subscription;
use App\Models\SubscriptionPlan;
use App\Models\Company;
use App\Models\Reminder;
use App\Models\ReminderBot;
use App\Models\ReminderGroup;
use App\Services\NotificationService;
use App\Services\SubscriberReminderService;
use Illuminate\Http\Request;

class SubscriberController extends Controller
{
    // ═══════════════════════════════════════
    // INDEX — List all subscribers
    // ═══════════════════════════════════════

    public function index(Request $request)
    {
        $user = $request->user();

        $query = Subscriber::with(['company', 'plan', 'subscription', 'reminder']);

        if (!$user->isSuperAdmin()) {
            $query->where('company_id', $user->company_id);
        }

        // Filters
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('customer_name', 'like', "%{$s}%")
                  ->orWhere('email', 'like', "%{$s}%")
                  ->orWhere('telegram_username', 'like', "%{$s}%")
                  ->orWhere('phone', 'like', "%{$s}%");
            });
        }
        if ($request->filled('status')) $query->where('status', $request->status);
        if ($request->filled('plan_id')) $query->where('plan_id', $request->plan_id);
        if ($request->filled('has_telegram')) {
            if ($request->has_telegram === 'yes') {
                $query->withTelegramId();
            } else {
                $query->withoutTelegramId();
            }
        }

        $subscribers = $query->latest()->paginate(20);

        $plans = SubscriptionPlan::where('is_active', true)->orderBy('sort_order')->orderBy('price')->get();

        // Stats
        $statsQuery = Subscriber::query();
        if (!$user->isSuperAdmin()) {
            $statsQuery->where('company_id', $user->company_id);
        }

        $stats = [
            'total'           => (clone $statsQuery)->count(),
            'active'          => (clone $statsQuery)->active()->count(),
            'expired'         => (clone $statsQuery)->expired()->count(),
            'trial'           => (clone $statsQuery)->trial()->count(),
            'with_telegram'   => (clone $statsQuery)->withTelegramId()->count(),
            'without_telegram'=> (clone $statsQuery)->withoutTelegramId()->count(),
        ];

        return view('subscribers.index', compact('subscribers', 'plans', 'stats'));
    }

    // ═══════════════════════════════════════
    // CREATE — Manual subscriber creation
    // ═══════════════════════════════════════

    public function create()
    {
        $user = auth()->user();

        $plans = SubscriptionPlan::where('is_active', true)->orderBy('sort_order')->orderBy('price')->get();

        $companies = $user->isSuperAdmin()
            ? Company::where('is_active', true)->orderBy('name')->get()
            : Company::where('id', $user->company_id)->get();

        $reminderBots = $user->isSuperAdmin()
            ? ReminderBot::where('is_active', true)->get()
            : ReminderBot::where('company_id', $user->company_id)->where('is_active', true)->get();

        return view('subscribers.create', compact('plans', 'companies', 'reminderBots'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'company_id'          => 'required|exists:companies,id',
            'plan_id'             => 'required|exists:subscription_plans,id',
            'customer_name'       => 'required|string|max:255',
            'email'               => 'nullable|email|max:255',
            'phone'               => 'nullable|string|max:50',
            'telegram_user_id'    => 'nullable|string|max:255',
            'telegram_username'   => 'nullable|string|max:255',
            'status'              => 'required|in:active,trial,expired,cancelled',
            'expires_at'          => 'nullable|date',
            'is_trial'            => 'nullable|boolean',
            'notify_via_email'    => 'nullable|boolean',
            'notify_via_notification' => 'nullable|boolean',
            'notify_via_telegram' => 'nullable|boolean',
            'reminder_days_before'=> 'nullable|string',
            'auto_create_reminder'=> 'nullable|boolean',
            'reminder_bot_id'     => 'nullable|exists:reminder_bots,id',
            'reminder_group_id'   => 'nullable|exists:reminder_groups,id',
            'notes'               => 'nullable|string',
        ]);

        $plan = SubscriptionPlan::findOrFail($validated['plan_id']);

        $subscriber = Subscriber::create([
            'company_id'           => $validated['company_id'],
            'plan_id'              => $validated['plan_id'],
            'customer_name'        => $validated['customer_name'],
            'email'                => $validated['email'] ?? null,
            'phone'                => $validated['phone'] ?? null,
            'telegram_user_id'     => $validated['telegram_user_id'] ?? null,
            'telegram_username'    => $validated['telegram_username'] ?? null,
            'status'               => $validated['status'],
            'subscribed_at'        => now(),
            'expires_at'           => $validated['expires_at'] ?? null,
            'is_trial'             => $request->boolean('is_trial', false),
            'trial_ends_at'        => $request->boolean('is_trial') ? now()->addDays(7) : null,
            'notify_via_email'     => $request->boolean('notify_via_email', true),
            'notify_via_notification' => $request->boolean('notify_via_notification', true),
            'notify_via_telegram'  => $request->boolean('notify_via_telegram', false),
            'reminder_days_before' => $validated['reminder_days_before'] ?? '30,14,7,3,1',
            'notes'                => $validated['notes'] ?? null,
        ]);

        // Auto-create reminder if requested and bot/group provided
        if ($request->boolean('auto_create_reminder') && $request->filled('reminder_bot_id') && $request->filled('reminder_group_id')) {
            $reminderService = app(SubscriberReminderService::class);
            $reminderService->createReminderForSubscriber($subscriber, (int) $request->reminder_bot_id, (int) $request->reminder_group_id);
        }

        // Send welcome notification
        $this->sendSubscriberNotification($subscriber, 'welcome');

        return redirect()->route('subscribers.index')
            ->with('success', "Subscriber '{$subscriber->customer_name}' added successfully!");
    }

    // ═══════════════════════════════════════
    // SHOW — View subscriber details
    // ═══════════════════════════════════════

    public function show(Subscriber $subscriber)
    {
        $this->authorizeSubscriber($subscriber);
        $subscriber->load(['company', 'plan', 'subscription', 'reminder.logs']);

        return view('subscribers.show', compact('subscriber'));
    }

    // ═══════════════════════════════════════
    // EDIT / UPDATE
    // ═══════════════════════════════════════

    public function edit(Subscriber $subscriber)
    {
        $this->authorizeSubscriber($subscriber);

        $user = auth()->user();
        $plans = SubscriptionPlan::where('is_active', true)->orderBy('sort_order')->orderBy('price')->get();

        $reminderBots = $user->isSuperAdmin()
            ? ReminderBot::where('is_active', true)->get()
            : ReminderBot::where('company_id', $user->company_id)->where('is_active', true)->get();

        return view('subscribers.edit', compact('subscriber', 'plans', 'reminderBots'));
    }

    public function update(Request $request, Subscriber $subscriber)
    {
        $this->authorizeSubscriber($subscriber);

        $validated = $request->validate([
            'customer_name'       => 'required|string|max:255',
            'email'               => 'nullable|email|max:255',
            'phone'               => 'nullable|string|max:50',
            'telegram_user_id'    => 'nullable|string|max:255',
            'telegram_username'   => 'nullable|string|max:255',
            'plan_id'             => 'required|exists:subscription_plans,id',
            'status'              => 'required|in:active,trial,expired,cancelled',
            'expires_at'          => 'nullable|date',
            'notify_via_email'    => 'nullable|boolean',
            'notify_via_notification' => 'nullable|boolean',
            'notify_via_telegram' => 'nullable|boolean',
            'reminder_days_before'=> 'nullable|string',
            'notes'               => 'nullable|string',
        ]);

        $hadTelegram = !empty($subscriber->telegram_user_id);
        $newTelegramId = $validated['telegram_user_id'] ?? null;

        $subscriber->update([
            'customer_name'        => $validated['customer_name'],
            'email'                => $validated['email'] ?? null,
            'phone'                => $validated['phone'] ?? null,
            'telegram_user_id'     => $newTelegramId,
            'telegram_username'    => $validated['telegram_username'] ?? null,
            'plan_id'              => $validated['plan_id'],
            'status'               => $validated['status'],
            'expires_at'           => $validated['expires_at'] ?? null,
            'notify_via_email'     => $request->boolean('notify_via_email', true),
            'notify_via_notification' => $request->boolean('notify_via_notification', true),
            'notify_via_telegram'  => $request->boolean('notify_via_telegram', false),
            'reminder_days_before' => $validated['reminder_days_before'] ?? $subscriber->reminder_days_before,
            'notes'                => $validated['notes'] ?? null,
        ]);

        // If Telegram ID was just added, enable telegram notifications
        if (!$hadTelegram && !empty($newTelegramId)) {
            $subscriber->update(['notify_via_telegram' => true]);

            // Update linked reminder with the new Telegram user ID
            if ($subscriber->reminder_id) {
                $reminder = Reminder::find($subscriber->reminder_id);
                if ($reminder) {
                    $reminder->update([
                        'telegram_user_id'  => $newTelegramId,
                        'telegram_username' => $validated['telegram_username'] ?? $reminder->telegram_username,
                    ]);
                }
            }
        }

        return redirect()->route('subscribers.index')
            ->with('success', "Subscriber '{$subscriber->customer_name}' updated.");
    }

    // ═══════════════════════════════════════
    // DELETE
    // ═══════════════════════════════════════

    public function destroy(Subscriber $subscriber)
    {
        $this->authorizeSubscriber($subscriber);
        $name = $subscriber->customer_name;
        $subscriber->delete();

        return redirect()->route('subscribers.index')
            ->with('success', "Subscriber '{$name}' deleted.");
    }

    // ═══════════════════════════════════════
    // ACTIONS
    // ═══════════════════════════════════════

    /**
     * Send a reminder to a specific subscriber via all their enabled channels.
     */
    public function sendReminder(Request $request, Subscriber $subscriber)
    {
        $this->authorizeSubscriber($subscriber);

        $service = app(SubscriberReminderService::class);
        $results = $service->sendMultiChannelReminder($subscriber);

        $successCount = collect($results)->where('success', true)->count();
        $totalCount = count($results);

        return back()->with('success', "Reminder sent via {$successCount}/{$totalCount} channel(s).");
    }

    /**
     * Link Telegram User ID to subscriber.
     */
    public function linkTelegram(Request $request, Subscriber $subscriber)
    {
        $this->authorizeSubscriber($subscriber);

        $request->validate([
            'telegram_user_id'  => 'required|string|max:255',
            'telegram_username' => 'nullable|string|max:255',
        ]);

        $subscriber->update([
            'telegram_user_id'    => $request->telegram_user_id,
            'telegram_username'   => $request->telegram_username ?? $subscriber->telegram_username,
            'notify_via_telegram' => true,
        ]);

        // Update linked reminder too
        if ($subscriber->reminder_id) {
            $reminder = Reminder::find($subscriber->reminder_id);
            if ($reminder) {
                $reminder->update([
                    'telegram_user_id'  => $request->telegram_user_id,
                    'telegram_username' => $request->telegram_username ?? $reminder->telegram_username,
                ]);
            }
        }

        return back()->with('success', "Telegram linked for '{$subscriber->customer_name}'. Telegram reminders are now enabled!");
    }

    /**
     * Create a reminder for an existing subscriber (manual trigger).
     */
    public function createReminder(Request $request, Subscriber $subscriber)
    {
        $this->authorizeSubscriber($subscriber);

        $request->validate([
            'reminder_bot_id'   => 'required|exists:reminder_bots,id',
            'reminder_group_id' => 'required|exists:reminder_groups,id',
        ]);

        $service = app(SubscriberReminderService::class);
        $reminder = $service->createReminderForSubscriber(
            $subscriber,
            (int) $request->reminder_bot_id,
            (int) $request->reminder_group_id
        );

        return back()->with('success', "Reminder created for '{$subscriber->customer_name}'.");
    }

    // ═══════════════════════════════════════
    // API — AJAX endpoints
    // ═══════════════════════════════════════

    public function apiGetGroups(Request $request)
    {
        $botId = $request->input('bot_id');
        $groups = ReminderGroup::where('reminder_bot_id', $botId)
            ->where('is_active', true)
            ->get(['id', 'group_name', 'group_chat_id', 'message_thread_id', 'topic_name', 'is_forum']);

        return response()->json($groups);
    }

    // ════════════════════���══════════════════
    // HELPERS
    // ═══════════════════════════════════════

    protected function authorizeSubscriber(Subscriber $subscriber): void
    {
        $user = auth()->user();
        if (!$user->isSuperAdmin() && $subscriber->company_id !== $user->company_id) {
            abort(403);
        }
    }

    protected function sendSubscriberNotification(Subscriber $subscriber, string $type): void
    {
        $service = app(SubscriberReminderService::class);

        if ($type === 'welcome') {
            $plan = $subscriber->plan;
            $planName = $plan ? $plan->name : 'N/A';

            // In-app notification
            if ($subscriber->notify_via_notification && $subscriber->company_id) {
                NotificationService::notifyCompany(
                    $subscriber->company_id,
                    'system',
                    '👤 New Subscriber',
                    "{$subscriber->customer_name} subscribed to the {$planName} plan.",
                    route('subscribers.show', $subscriber),
                );
            }

            // Email notification
            if ($subscriber->notify_via_email && !empty($subscriber->email) && $subscriber->company_id) {
                NotificationService::notifyCompany(
                    $subscriber->company_id,
                    'smtp',
                    '👤 New Subscriber',
                    "{$subscriber->customer_name} subscribed to the {$planName} plan.",
                    route('subscribers.show', $subscriber),
                    null,
                    true,
                    "New Subscriber: {$subscriber->customer_name}",
                );
            }
        }
    }
}