<?php

namespace App\Http\Controllers;

use App\Models\TelegramBot;
use App\Models\TelegramGroup;
use App\Models\Channel;
use App\Models\ChannelAuditLog;
use App\Models\ForwardLog;
use App\Models\ScheduledForward;
use App\Models\Subscription;
use App\Models\SubscriptionPlan;
use App\Models\SiteSetting;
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
            'total_channels' => Channel::whereIn('bot_id', $botIds)->count(),
            'total_channel_members' => Channel::whereIn('bot_id', $botIds)->sum('member_count'),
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

        $recentChannelEvents = ChannelAuditLog::with(['channel', 'bot'])
            ->whereIn('bot_id', $botIds)
            ->recent()
            ->limit(8)
            ->get();

        // ── Free Trial Offer Popup ──
        // Show popup for non-super-admin users who have no active subscription
        // ★ NOW respects the admin setting for trial popup
        $showTrialOffer = false;
        $trialPlans = collect();
        $trialPopupEnabled = SiteSetting::get('landing_trial_popup_enabled', '1') === '1';

        if ($trialPopupEnabled && !$user->isSuperAdmin()) {
            $hasActiveSub = false;

            if ($user->company_id) {
                $hasActiveSub = Subscription::where('company_id', $user->company_id)
                    ->where('status', 'active')
                    ->where(function ($q) {
                        $q->whereNull('ends_at')->orWhere('ends_at', '>', now());
                    })
                    ->exists();
            }

            if (!$hasActiveSub && !session('trial_offer_dismissed')) {
                $showTrialOffer = true;
                $trialPlans = SubscriptionPlan::where('is_active', true)
                    ->orderBy('sort_order')
                    ->orderBy('price')
                    ->get();
            }
        }

        return view('dashboard', compact(
            'stats',
            'recentForwards',
            'forwardsChart',
            'pendingScheduled',
            'recentChannelEvents',
            'showTrialOffer',
            'trialPlans'
        ));
    }
}