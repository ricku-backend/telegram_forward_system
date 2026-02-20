<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    protected function schedule(Schedule $schedule): void
    {
        // Existing subscription check (keep as-is)
        $schedule->command('subscriptions:check-expiry')->dailyAt('08:00');

        // ★ New: Process reminder bot messages
        $schedule->command('reminders:process')->dailyAt('09:00');
    }

    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}