<?php

namespace App\Console\Commands;

use App\Models\Reminder;
use App\Services\ReminderBotService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class SendScheduledReminders extends Command
{
    protected $signature = 'reminders:send-scheduled';
    protected $description = 'Check and send due reminders based on expiry dates';

    public function handle(ReminderBotService $service): int
    {
        $today = now()->startOfDay();
        $sent = 0;
        $failed = 0;

        $reminders = Reminder::with('reminderBot')
            ->where('status', 'active')
            ->whereNotNull('expires_at')
            ->whereNotNull('remind_days_before')
            ->get();

        foreach ($reminders as $reminder) {
            $daysUntilExpiry = $reminder->days_until_expiry;
            if ($daysUntilExpiry === null) continue;

            $remindDays = $reminder->remind_days_before ?? [];
            $daysSent = collect($reminder->days_sent ?? []);

            // Check if today matches any remind day
            $shouldSendForDay = false;
            foreach ($remindDays as $day) {
                if ((int) $daysUntilExpiry === (int) $day) {
                    // Check if we already sent for this day
                    $alreadySent = $daysSent->contains(function ($entry) use ($day) {
                        return ($entry['day'] ?? null) == $day;
                    });
                    if (!$alreadySent) {
                        $shouldSendForDay = true;
                    }
                    break;
                }
            }

            // Check if today is expiry day and send_on_expiry is true
            if (!$shouldSendForDay && $daysUntilExpiry === 0 && $reminder->send_on_expiry) {
                $alreadySent = $daysSent->contains(function ($entry) {
                    return ($entry['day'] ?? null) === 0;
                });
                if (!$alreadySent) {
                    $shouldSendForDay = true;
                }
            }

            if ($shouldSendForDay) {
                $result = $service->sendReminder($reminder, 'system');
                if ($result['success']) {
                    $sent++;
                    $this->info("✅ Sent reminder #{$reminder->id} to {$reminder->customer_name}");
                } else {
                    $failed++;
                    $this->error("❌ Failed reminder #{$reminder->id}: {$result['message']}");
                }

                usleep(150000); // 150ms rate limit buffer
            }

            // Auto-complete if past expiry
            if ($daysUntilExpiry < 0 && $reminder->is_expired) {
                $allDaysSent = true;
                foreach ($remindDays as $day) {
                    $wasSent = $daysSent->contains(fn($e) => ($e['day'] ?? null) == $day);
                    if (!$wasSent) {
                        $allDaysSent = false;
                        break;
                    }
                }
                // If all scheduled days have been sent and it's expired, mark as completed
                // Only if expired more than 7 days ago
                if ($allDaysSent && $daysUntilExpiry < -7) {
                    $reminder->update(['status' => 'completed']);
                    $this->warn("📌 Auto-completed reminder #{$reminder->id} (expired > 7 days ago)");
                }
            }
        }

        $this->info("Done. Sent: {$sent}, Failed: {$failed}");
        Log::info("SendScheduledReminders: Sent={$sent}, Failed={$failed}");

        return self::SUCCESS;
    }
}