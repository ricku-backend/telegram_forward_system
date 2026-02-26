<?php

namespace App\Console\Commands;

use App\Models\Reminder;
use App\Models\Subscriber;
use App\Services\ReminderBotService;
use App\Services\SubscriberReminderService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class SendScheduledReminders extends Command
{
    protected $signature = 'reminders:send-scheduled';
    protected $description = 'Check and send due reminders based on expiry dates (Telegram + multi-channel for subscribers)';

    public function handle(ReminderBotService $service): int
    {
        $today = now()->startOfDay();
        $sent = 0;
        $failed = 0;

        // ─── 1. Existing Telegram Reminder System ───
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

        // ─── 2. Multi-Channel Subscriber Reminders ───
        $subscriberSent = 0;
        $subscriberFailed = 0;

        $subscribers = Subscriber::with(['plan'])
            ->where('status', 'active')
            ->whereNotNull('expires_at')
            ->get();

        $subscriberService = app(SubscriberReminderService::class);

        foreach ($subscribers as $subscriber) {
            $daysLeft = $subscriber->days_until_expiry;
            if ($daysLeft === null) continue;

            $remindDays = $subscriber->reminder_days_array;
            if (empty($remindDays)) continue;

            // Check if today matches any remind day
            if (!in_array($daysLeft, $remindDays)) continue;

            // Check if we already sent today (use metadata to track)
            $sentDays = $subscriber->metadata['sent_days'] ?? [];
            if (in_array($daysLeft, $sentDays)) continue;

            // Skip if subscriber has a linked telegram reminder (avoid double-sending via telegram)
            // But still send via email and notification channels
            $channels = $subscriber->available_channels;
            if (empty($channels)) continue;

            // For subscribers WITH a linked reminder, only send via non-telegram channels
            // (telegram is handled by the reminder system above)
            if ($subscriber->reminder_id && $subscriber->notify_via_telegram) {
                // Remove telegram from channels to avoid double-send
                $channelsToSend = array_filter($channels, fn($c) => $c !== 'telegram');
            } else {
                $channelsToSend = $channels;
            }

            if (!empty($channelsToSend)) {
                try {
                    // Temporarily adjust notification flags for channel filtering
                    $originalTelegram = $subscriber->notify_via_telegram;
                    if ($subscriber->reminder_id) {
                        $subscriber->notify_via_telegram = false;
                    }

                    $results = $subscriberService->sendMultiChannelReminder($subscriber);

                    $subscriber->notify_via_telegram = $originalTelegram;

                    $successCount = collect($results)->where('success', true)->count();
                    if ($successCount > 0) {
                        $subscriberSent++;
                        $this->info("✅ Subscriber reminder sent to {$subscriber->customer_name} via {$successCount} channel(s)");
                    } else {
                        $subscriberFailed++;
                    }

                    // Track sent days in metadata
                    $sentDays[] = $daysLeft;
                    $subscriber->update(['metadata' => array_merge($subscriber->metadata ?? [], ['sent_days' => $sentDays])]);
                } catch (\Exception $e) {
                    $subscriberFailed++;
                    $this->error("❌ Subscriber reminder failed for {$subscriber->customer_name}: {$e->getMessage()}");
                }
            }

            // Auto-expire
            if ($daysLeft < 0 && $subscriber->is_expired) {
                $subscriber->update(['status' => 'expired']);
                $this->warn("📌 Subscriber '{$subscriber->customer_name}' marked as expired");
            }
        }

        $this->info("Done. Telegram Sent: {$sent}, Failed: {$failed}");
        $this->info("Subscriber Sent: {$subscriberSent}, Failed: {$subscriberFailed}");
        Log::info("SendScheduledReminders: TG_Sent={$sent}, TG_Failed={$failed}, Sub_Sent={$subscriberSent}, Sub_Failed={$subscriberFailed}");

        return self::SUCCESS;
    }
}