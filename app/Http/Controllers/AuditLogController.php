<?php

namespace App\Http\Controllers;

use App\Models\ForwardLog;
use App\Models\TelegramBot;
use Illuminate\Http\Request;

class AuditLogController extends Controller
{
   

    public function index(Request $request)
    {
        $user = $request->user();
        
        $query = ForwardLog::with('telegramBot')
            ->whereHas('telegramBot', function($q) use ($user) {
                if (!$user->isSuperAdmin()) {
                    $q->where('company_id', $user->company_id);
                }
            });

        // Filters
        if ($request->filled('bot_id')) {
            $query->where('telegram_bot_id', $request->bot_id);
        }

        if ($request->filled('keyword')) {
            $query->where('keyword_used', 'like', '%' . $request->keyword . '%');
        }

        if ($request->filled('date_from')) {
            $query->whereDate('forwarded_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('forwarded_at', '<=', $request->date_to);
        }

        $logs = $query->latest('forwarded_at')->paginate(20);

        // Get bots for filter dropdown
        $bots = TelegramBot::when(!$user->isSuperAdmin(), fn($q) => $q->where('company_id', $user->company_id))
            ->where('is_active', true)
            ->get();

        return view('audit.index', compact('logs', 'bots'));
    }

    public function show(ForwardLog $log)
    {
        return view('audit.show', compact('log'));
    }

    public function export(Request $request)
    {
        $user = $request->user();
        
        $logs = ForwardLog::with('telegramBot')
            ->whereHas('telegramBot', function($q) use ($user) {
                if (!$user->isSuperAdmin()) {
                    $q->where('company_id', $user->company_id);
                }
            })
            ->when($request->filled('date_from'), fn($q) => $q->whereDate('forwarded_at', '>=', $request->date_from))
            ->when($request->filled('date_to'), fn($q) => $q->whereDate('forwarded_at', '<=', $request->date_to))
            ->latest('forwarded_at')
            ->get();

        $filename = 'forward_logs_' . now()->format('Y-m-d_His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($logs) {
            $file = fopen('php://output', 'w');
            
            fputcsv($file, ['Date/Time', 'Bot', 'From User', 'Keyword', 'To Groups', 'Message Type', 'Message']);

            foreach ($logs as $log) {
                fputcsv($file, [
                    $log->forwarded_at->format('Y-m-d H:i:s'),
                    $log->telegramBot->name,
                    $log->from_username ?? $log->from_user_id,
                    $log->keyword_used,
                    count($log->to_group_ids),
                    $log->message_type,
                    substr($log->message_content, 0, 100),
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
