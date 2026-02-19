<?php

namespace App\Console\Commands;

use App\Models\ForwardLog;
use App\Models\SiteSetting;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class CleanOldForwardLogs extends Command
{
    protected $signature = 'logs:clean';
    protected $description = 'Delete forward logs older than the configured auto-delete period';

    public function handle()
    {
        $days = SiteSetting::get('auto_delete_logs_days');

        if (!$days || $days <= 0) {
            $this->info('Auto-delete is disabled. No logs cleaned.');
            return 0;
        }

        $cutoff = now()->subDays((int) $days);

        $count = ForwardLog::where('forwarded_at', '<', $cutoff)->count();

        if ($count === 0) {
            $this->info("No logs older than {$days} days found.");
            return 0;
        }

        ForwardLog::where('forwarded_at', '<', $cutoff)->delete();

        $this->info("Deleted {$count} forward log(s) older than {$days} days.");
        Log::info("Auto-cleaned {$count} forward logs older than {$days} days.");

        return 0;
    }
}