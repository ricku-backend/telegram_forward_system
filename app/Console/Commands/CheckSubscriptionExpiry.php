<?php

namespace App\Console\Commands;

use App\Models\Reminder;
use App\Models\ReminderLog;
use App\Services\ReminderBotService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class CheckReminderExpiry extends Command
{
    protected $signature = 'reminders:check-expiry';
    protected $description = 'Check reminder expirations, send scheduled reminders, and handle trial expirations';

    public function handle(): int
    {
        $service = app(ReminderBotService::class);
        $sentCount = 0;
        $trialExpired = 0;

        // ─── 1. Send scheduled reminders based on remind_days_before ───
        $activeReminders = Reminder::with(['reminderBot', 'reminderGroup'])
            ->where('status', 'active')
            ->whereNotNull('expires_at')
            ->whereNotNull('remind_days_before')
            ->get();

        foreach ($activeReminders as $reminder) {
            $daysLeft = $reminder->days_until_expiry;
            if ($daysLeft === null) continue;

            $remindDays = $reminder->remind_days_before ?? [];
            $daysSent = $reminder->days_sent ?? [];
            $sentDayValues = array_column($daysSent, 'day');

            // Check if today matches any remind day
            if (in_array($daysLeft, $remindDays) && !in_array($daysLeft, $sentDayValues)) {
                $result = $service->sendReminder($reminder, 'scheduled');

                if ($result['success']) {
                    $sentCount++;
                    $this->info("Sent reminder to {$reminder->customer_name} ({$daysLeft} days before expiry)");
                } else {
                    $this->warn("Failed to send reminder #{$reminder->id}: {$result['message']}");
                }
            }

            // Send on expiry day
            if ($daysLeft === 0 && $reminder->send_on_expiry && !in_array(0, $sentDayValues)) {
                $result = $service->sendReminder($reminder, 'expiry_day');

                if ($result['success']) {
                    $sentCount++;
                    $this->info("Sent expiry-day reminder to {$reminder->customer_name}");
                }
            }
        }

        // ─── 2. Handle expired trials ───
        $expiredTrials = Reminder::where('is_trial', true)
            ->where('status', 'active')
            ->whereNotNull('trial_ends_at')
            ->where('trial_ends_at', '<', now())
            ->get();

        foreach ($expiredTrials as $reminder) {
            $reminder->update([
                'status' => 'trial_expired',
                'is_trial' => false,
            ]);

            ReminderLog::create([
                'reminder_id' => $reminder->id,
                'reminder_bot_id' => $reminder->reminder_bot_id,
                'action' => 'trial_expired',
                'target_chat_id' => $reminder->target_group_chat_id,
                'target_thread_id' => $reminder->target_thread_id,
                'customer_name' => $reminder->customer_name,
                'telegram_username' => $reminder->telegram_username,
                'message_sent' => "7-day trial expired",
                'triggered_by' => 'system',
            ]);

            // Send trial expired notification
            $mention = $reminder->telegram_username ? '@' . $reminder->telegram_username : $reminder->customer_name;
            $bot = $reminder->reminderBot;

            if ($bot && $bot->is_active) {
                $text = "⏰ *Trial Expired*\n\n";
                $text .= "👤 Customer: {$mention}\n";
                $text .= "📌 Subject: *{$reminder->subject}*\n\n";
                $text .= "Your 7-day free trial has expired.\n";
                $text .= "Please subscribe to continue using the service.";

                $params = [
                    'chat_id' => $reminder->target_group_chat_id,
                    'text' => $text,
                    'parse_mode' => 'Markdown',
                ];

                if ($reminder->target_thread_id) {
                    $params['message_thread_id'] = (int) $reminder->target_thread_id;
                }

                try {
                    \Illuminate\Support\Facades\Http::post(
                        "https://api.telegram.org/bot{$bot->bot_token}/sendMessage",
                        $params
                    );
                } catch (\Exception $e) {
                    Log::warning("Failed to send trial expired notification: " . $e->getMessage());
                }
            }

            $trialExpired++;
            $this->info("Trial expired for {$reminder->customer_name}");
        }

        $this->info("Sent {$sentCount} reminders. {$trialExpired} trial(s) expired.");
        return 0;
    }
}