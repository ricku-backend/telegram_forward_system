<?php

namespace App\Console\Commands;

use App\Models\ScheduledForward;
use App\Jobs\ProcessScheduledForward;
use Illuminate\Console\Command;

class ProcessScheduledForwards extends Command
{
    protected $signature = 'scheduled:process';
    protected $description = 'Process pending scheduled forwards';

    public function handle()
    {
        $pending = ScheduledForward::where('is_sent', false)
            ->where('scheduled_at', '<=', now())
            ->get();

        if ($pending->isEmpty()) {
            $this->info('No pending scheduled forwards.');
            return 0;
        }

        foreach ($pending as $scheduled) {
            ProcessScheduledForward::dispatch($scheduled);
            $this->info("Queued scheduled forward #{$scheduled->id} ({$scheduled->message_type})");
        }

        $this->info("Processed {$pending->count()} scheduled forwards.");
        return 0;
    }
}