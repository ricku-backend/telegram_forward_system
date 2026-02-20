<?php

namespace App\Console\Commands;

use App\Models\AppNotification;
use App\Models\NotificationSetting;
use App\Models\SiteSetting;
use App\Models\Subscription;
use App\Http\Controllers\NotificationTemplateController;
use App\Services\NotificationService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Telegram\Bot\Api;

class CheckSubscriptionExpiry extends Command
{
    protected $signature = 'subscriptions:check-expiry';
    protected $description = 'Check for subscriptions expiring soon and send reminder notifications';

    public function handle(): int
    {
        $daysBeforeStr = NotificationTemplateController::get('noti_reminder_days_before');
        $daysBefore = array_map('intval', array_filter(explode(',', $daysBeforeStr)));

        if (empty($daysBefore)) {
            $daysBefore = [7, 3, 1];
        }

        $count = 0;

        foreach ($daysBefore as $days) {
            $targetDate = now()->addDays($days)->toDateString();

            $subscriptions = Subscription::with(['company.users', 'plan'])
                ->where('status', 'active')
                ->whereNotNull('ends_at')
                ->whereDate('ends_at', $targetDate)
                ->get();

            foreach ($subscriptions as $sub) {
                if (!$sub->company) continue;

                $settings = NotificationSetting::forCompany($sub->company_id);

                if (!$settings->isEnabled('reminder')) continue;

                // Check if we already sent a reminder for this day
                $alreadySent = AppNotification::where('company_id', $sub->company_id)
                    ->where('type', 'reminder')
                    ->whereDate('created_at', today())
                    ->where('data->days_before', $days)
                    ->exists();

                if ($alreadySent) continue;

                $vars = [
                    'plan_name'  => $sub->plan->name ?? 'Unknown',
                    'expires_at' => $sub->ends_at->format('M d, Y'),
                    'renew_url'  => route('plans.index'),
                    'site_name'  => SiteSetting::siteName(),
                    'days_left'  => $days,
                ];

                // In-app notification
                NotificationService::notifyCompany(
                    $sub->company_id,
                    'reminder',
                    NotificationTemplateController::render('noti_reminder_title', $vars),
                    NotificationTemplateController::render('noti_reminder_body', $vars),
                    route('plans.index'),
                    ['days_before' => $days, 'subscription_id' => $sub->id],
                    true, // send email too
                    NotificationTemplateController::render('noti_reminder_email_subject', $vars),
                );

                // Send Telegram reminder if a bot is configured
                $this->sendTelegramReminder($sub, $vars);

                $count++;
                $this->info("Sent reminder to {$sub->company->name} ({$days} days before expiry)");
            }
        }

        // Also check for expired subscriptions and mark them
        $expired = Subscription::where('status', 'active')
            ->whereNotNull('ends_at')
            ->where('ends_at', '<', now())
            ->get();

        foreach ($expired as $sub) {
            $sub->update(['status' => 'expired']);
            $this->info("Marked subscription #{$sub->id} as expired");
        }

        $this->info("Sent {$count} expiry reminders. Marked {$expired->count()} subscriptions as expired.");
        return 0;
    }

    private function sendTelegramReminder(Subscription $sub, array $vars): void
    {
        try {
            // Use the company's first active bot to send the reminder
            $bot = $sub->company->telegramBots()->where('is_active', true)->first();
            if (!$bot) return;

            $telegram = new Api($bot->bot_token);
            $message = NotificationTemplateController::render('noti_reminder_telegram_msg', $vars);

            // Send to all company admin users who have a telegram chat ID
            foreach ($sub->company->users as $user) {
                if (!empty($user->telegram_chat_id)) {
                    try {
                        $telegram->sendMessage([
                            'chat_id'    => $user->telegram_chat_id,
                            'text'       => $message,
                            'parse_mode' => 'Markdown',
                        ]);
                    } catch (\Exception $e) {
                        Log::warning("Failed to send Telegram reminder to user {$user->id}: " . $e->getMessage());
                    }
                }
            }
        } catch (\Exception $e) {
            Log::warning("Failed to send Telegram reminder: " . $e->getMessage());
        }
    }
}