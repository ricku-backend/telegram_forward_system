<?php

use Illuminate\Support\Facades\Schedule;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote')->hourly();

// Process scheduled forwards every minute
Schedule::command('scheduled:process')->everyMinute();
Schedule::command('reminders:send-scheduled')->dailyAt('09:00');

Schedule::command('logs:clean')->daily()->at('03:00');

Schedule::command('reminders:check-expiry')->hourly();


Schedule::command('ai-bot:clean-logs')->daily()->at('03:00');