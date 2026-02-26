<?php

namespace App\Console\Commands;

use App\Models\AiBot;
use App\Models\AiBotLog;
use Illuminate\Console\Command;

class CleanAiBotLogs extends Command
{
    protected $signature = 'ai-bot:clean-logs';
    protected $description = 'Auto-delete old AI Bot logs based on each bot\'s auto_delete_logs_days setting';

    public function handle(): int
    {
        $bots = AiBot::whereNotNull('auto_delete_logs_days')
            ->where('auto_delete_logs_days', '>', 0)
            ->get();

        $totalDeleted = 0;

        foreach ($bots as $bot) {
            $cutoff  = now()->subDays($bot->auto_delete_logs_days);
            $deleted = AiBotLog::where('ai_bot_id', $bot->id)
                ->where('created_at', '<', $cutoff)
                ->delete();

            if ($deleted > 0) {
                $totalDeleted += $deleted;
                $this->info("Deleted {$deleted} logs for bot '{$bot->name}' (older than {$bot->auto_delete_logs_days} days)");
            }
        }

        $this->info("Total deleted: {$totalDeleted}");
        return self::SUCCESS;
    }
}