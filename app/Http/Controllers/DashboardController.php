<?php

namespace App\Http\Controllers;

use App\Models\TelegramBot;
use App\Models\TelegramGroup;
use App\Models\ForwardLog;
use App\Models\ScheduledForward;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $companyId = $user->isSuperAdmin() ? null : $user->company_id;

        $stats = [
            'total_bots' => TelegramBot::when($companyId, fn($q) => $q->where('company_id', $companyId))->count(),
            'active_bots' => TelegramBot::when($companyId, fn($q) => $q->where('company_id', $companyId))
                ->where('is_active', true)->count(),
            'total_groups' => TelegramGroup::whereHas('telegramBot', function($q) use ($companyId) {
                if ($companyId) $q->where('company_id', $companyId);
            })->count(),
            'total_forwards_today' => ForwardLog::whereHas('telegramBot', function($q) use ($companyId) {
                if ($companyId) $q->where('company_id', $companyId);
            })->whereDate('forwarded_at', today())->count(),
        ];

        // Get recent forwards with group information
$recentForwards = ForwardLog::with('telegramBot')
    ->whereHas('telegramBot', function($q) use ($companyId) {
        if ($companyId) $q->where('company_id', $companyId);
    })
    ->latest('forwarded_at')
    ->limit(10)
    ->get()
    ->map(function($log) {
        // Add group names to each log
        $log->source_group = $log->source_group_name;
        $log->target_groups = $log->target_group_names;
        $log->type_icon = $log->message_type_icon;
        return $log;
    });


        $forwardsChart = ForwardLog::whereHas('telegramBot', function($q) use ($companyId) {
                if ($companyId) $q->where('company_id', $companyId);
            })
            ->where('forwarded_at', '>=', now()->subDays(7))
            ->select(DB::raw('DATE(forwarded_at) as date'), DB::raw('count(*) as count'))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $pendingScheduled = ScheduledForward::with('telegramBot')
            ->whereHas('telegramBot', function($q) use ($companyId) {
                if ($companyId) $q->where('company_id', $companyId);
            })
            ->where('is_sent', false)
            ->where('scheduled_at', '>', now())
            ->orderBy('scheduled_at')
            ->limit(5)
            ->get();

        return view('dashboard', compact('stats', 'recentForwards', 'forwardsChart', 'pendingScheduled'));
    }
}
