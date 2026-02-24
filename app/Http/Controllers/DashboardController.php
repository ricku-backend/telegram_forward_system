<?php

namespace App\Http\Controllers;

use App\Models\TelegramBot;
use App\Models\TelegramGroup;
use App\Models\ForwardLog;
use App\Models\ScheduledForward;
use App\Models\Subscription;
use App\Models\SubscriptionPlan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $botIds = $user->accessibleBotIds();
        $groupChatIds = $user->accessibleGroupChatIds();

        $stats = [
            'total_bots' => TelegramBot::whereIn('id', $botIds)->count(),
            'active_bots' => TelegramBot::whereIn('id', $botIds)->where('is_active', true)->count(),
            'total_groups' => TelegramGroup::whereIn('telegram_bot_id', $botIds)
                ->when($user->isUser(), fn($q) => $q->whereIn('id', $user->accessibleGroupIds()))
                ->count(),
            'total_forwards_today' => ForwardLog::whereIn('telegram_bot_id', $botIds)
                ->when($user->isUser(), function ($q) use ($groupChatIds) {
                    $q->where(function ($sub) use ($groupChatIds) {
                        $sub->whereIn('from_chat_id', $groupChatIds);
                    });
                })
                ->whereDate('forwarded_at', today())->count(),
        ];

        $recentForwards = ForwardLog::with('telegramBot')
            ->whereIn('telegram_bot_id', $botIds)
            ->when($user->isUser(), function ($q) use ($groupChatIds) {
                $q->whereIn('from_chat_id', $groupChatIds);
            })
            ->latest('forwarded_at')
            ->limit(10)
            ->get()
            ->map(function($log) {
                $log->source_group = $log->source_group_name;
                $log->target_groups = $log->target_group_names;
                $log->type_icon = $log->message_type_icon;
                return $log;
            });

        $forwardsChart = ForwardLog::whereIn('telegram_bot_id', $botIds)
            ->when($user->isUser(), function ($q) use ($groupChatIds) {
                $q->whereIn('from_chat_id', $groupChatIds);
            })
            ->where('forwarded_at', '>=', now()->subDays(7))
            ->select(DB::raw('DATE(forwarded_at) as date'), DB::raw('count(*) as count'))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $pendingScheduled = ScheduledForward::with('telegramBot')
            ->whereIn('telegram_bot_id', $botIds)
            ->where('is_sent', false)
            ->where('scheduled_at', '>', now())
            ->orderBy('scheduled_at')
            ->limit(5)
            ->get();

        // ── Free Trial Offer data ──
        $trialPlans = collect();
        $showTrialOffer = false;

        if (!$user->isSuperAdmin()) {
            $hasActiveSub = $user->activeSubscription();
            $hasUsedTrial = $user->company_id
                ? Subscription::where('company_id', $user->company_id)
                    ->whereNotNull('trial_ends_at')
                    ->exists()
                : false;

            if (!$hasActiveSub && !$hasUsedTrial && !session('trial_offer_dismissed')) {
                $showTrialOffer = true;
                $trialPlans = SubscriptionPlan::active()->standard()->get();
            }
        }

        return view('dashboard', compact(
            'stats', 'recentForwards', 'forwardsChart', 'pendingScheduled',
            'showTrialOffer', 'trialPlans'
        ));
    }
}