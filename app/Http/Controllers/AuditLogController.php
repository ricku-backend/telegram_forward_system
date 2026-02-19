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
        $botIds = $user->accessibleBotIds();
        $groupChatIds = $user->accessibleGroupChatIds();

        $query = ForwardLog::with('telegramBot')
            ->whereIn('telegram_bot_id', $botIds)
            ->when($user->isUser(), function ($q) use ($groupChatIds) {
                $q->whereIn('from_chat_id', $groupChatIds);
            });

        if ($request->filled('bot_id')) {
            $query->where('telegram_bot_id', $request->bot_id);
        }
        if ($request->filled('keyword')) {
            $query->where('keyword_used', 'like', '%' . $request->keyword . '%');
        }
        if ($request->filled('message_type')) {
            $query->where('message_type', $request->message_type);
        }
        if ($request->filled('date_from')) {
            $query->whereDate('forwarded_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('forwarded_at', '<=', $request->date_to);
        }

        $logs = $query->latest('forwarded_at')->paginate(20)->withQueryString();

        $bots = TelegramBot::whereIn('id', $botIds)
            ->where('is_active', true)
            ->get();

        return view('audit.index', compact('logs', 'bots'));
    }

    public function show(ForwardLog $log)
    {
        $user = auth()->user();
        $botIds = $user->accessibleBotIds();

        if (!in_array($log->telegram_bot_id, $botIds)) {
            abort(403);
        }

        return view('audit.show', compact('log'));
    }

    public function destroy(ForwardLog $log)
    {
        $user = auth()->user();
        $botIds = $user->accessibleBotIds();

        if (!in_array($log->telegram_bot_id, $botIds)) {
            abort(403);
        }

        $log->delete();

        return back()->with('success', 'Log entry deleted.');
    }

    public function bulkDelete(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'integer|exists:forward_logs,id',
        ]);

        $user = $request->user();
        $botIds = $user->accessibleBotIds();

        $deleted = ForwardLog::whereIn('id', $request->ids)
            ->whereIn('telegram_bot_id', $botIds)
            ->delete();

        return back()->with('success', "{$deleted} log(s) deleted.");
    }

    public function deleteAll(Request $request)
    {
        $user = $request->user();
        $botIds = $user->accessibleBotIds();
        $groupChatIds = $user->accessibleGroupChatIds();

        $query = ForwardLog::whereIn('telegram_bot_id', $botIds)
            ->when($user->isUser(), function ($q) use ($groupChatIds) {
                $q->whereIn('from_chat_id', $groupChatIds);
            });

        // Apply same filters as index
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

        $deleted = $query->delete();

        return redirect()->route('audit.index')->with('success', "{$deleted} log(s) deleted.");
    }

    public function export(Request $request)
    {
        $user = $request->user();
        $botIds = $user->accessibleBotIds();
        $groupChatIds = $user->accessibleGroupChatIds();

        $logs = ForwardLog::with('telegramBot')
            ->whereIn('telegram_bot_id', $botIds)
            ->when($user->isUser(), function ($q) use ($groupChatIds) {
                $q->whereIn('from_chat_id', $groupChatIds);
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

        $callback = function () use ($logs) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Date/Time', 'Bot', 'From User', 'Keyword', 'To Groups', 'Message Type', 'Has Media', 'Message']);
            foreach ($logs as $log) {
                fputcsv($file, [
                    $log->forwarded_at->format('Y-m-d H:i:s'),
                    $log->telegramBot->name ?? 'Unknown',
                    $log->from_username ?? $log->from_user_id,
                    $log->keyword_used,
                    count($log->to_group_ids ?? []),
                    $log->message_type,
                    $log->has_media ? 'Yes' : 'No',
                    substr($log->message_content, 0, 100),
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}