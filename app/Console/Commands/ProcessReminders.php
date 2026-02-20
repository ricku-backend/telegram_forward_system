<?php

namespace App\Console\Commands;

use App\Models\Reminder;
use App\Services\ReminderBotService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class ProcessReminders extends Command
{
    protected $signature = 'reminders:process';
    protected $description = 'Process scheduled reminders and send Telegram messages';

    public function handle(): int
    {
        $count = 0;

        // 1. Process reminders with expiry dates
        $activeReminders = Reminder::where('status', 'active')
            ->whereNotNull('expires_at')
            ->whereNotNull('telegram_chat_id')
            ->with('reminderBot')
            ->get();

        foreach ($activeReminders as $reminder) {
            if (!$reminder->reminderBot || !$reminder->reminderBot->is_active) {
                continue;
            }

            $daysUntil = $reminder->days_until_expiry;

            if ($daysUntil === null) continue;

            // Check if today matches any of the remind_days_before
            $remindDays = $reminder->remind_days_before ?? [7, 3, 1];

            if (in_array($daysUntil, $remindDays)) {
                // Check if we already sent today for this reminder
                $alreadySentToday = $reminder->logs()
                    ->whereDate('created_at', today())
                    ->where('status', 'success')
                    ->where('action', 'sent')
                    ->exists();

                if (!$alreadySentToday) {
                    $log = ReminderBotService::sendReminder($reminder);
                    if ($log->status === 'success') $count++;
                    $this->info("Sent reminder #{$reminder->id} to {$reminder->customer_name} ({$daysUntil} days left)");
                }
            }

            // On expiry day
            if ($daysUntil === 0 && $reminder->send_on_expiry) {
                $alreadySentToday = $reminder->logs()
                    ->whereDate('created_at', today())
                    ->where('status', 'success')
                    ->where('action', 'expired')
                    ->exists();

                if (!$alreadySentToday) {
                    $log = ReminderBotService::sendReminder($reminder, 'expired');
                    if ($log->status === 'success') $count++;
                    $this->info("Sent expiry notice #{$reminder->id} to {$reminder->customer_name}");
                }
            }

            // Auto-complete if expired and past all remind days
            if ($daysUntil < 0 && $reminder->send_on_expiry) {
                $reminder->update(['status' => 'completed']);
                $this->info("Marked reminder #{$reminder->id} as completed (expired).");
            }
        }

        $this->info("Processed reminders. Sent {$count} messages.");
        return 0;
    }
}