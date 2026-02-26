<?php

namespace App\Services;

use App\Models\Subscriber;
use App\Models\Reminder;
use App\Models\ReminderBot;
use App\Models\ReminderGroup;
use App\Models\ReminderLog;
use App\Models\AppNotification;
use App\Models\SiteSetting;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SubscriberReminderService
{
    /**
     * Create a Reminder record for a subscriber (links them to the Telegram reminder system).
     */
    public function createReminderForSubscriber(Subscriber $subscriber, int $botId, int $groupId): Reminder
    {
        $bot = ReminderBot::findOrFail($botId);
        $group = ReminderGroup::findOrFail($groupId);
        $plan = $subscriber->plan;

        $reminder = Reminder::create([
            'company_id'          => $subscriber->company_id ?? $bot->company_id,
            'reminder_bot_id'     => $bot->id,
            'created_by'          => auth()->id(),
            'reminder_group_id'   => $group->id,
            'target_group_chat_id'=> $group->group_chat_id,
            'target_thread_id'    => $group->message_thread_id,
            'customer_name'       => $subscriber->customer_name,
            'telegram_username'   => $subscriber->telegram_username,
            'telegram_user_id'    => $subscriber->telegram_user_id ?? '0',
            'profile_photo_url'   => $subscriber->profile_photo_url,
            'subject'             => $plan ? "Subscription: {$plan->name}" : 'Subscription Reminder',
            'message'             => $this->buildReminderMessage($subscriber),
            'type'                => $subscriber->is_trial ? 'trial' : 'subscription',
            'priority'            => 'normal',
            'source'              => 'manual',
            'subscription_plan_id'=> $subscriber->plan_id,
            'expires_at'          => $subscriber->expires_at,
            'remind_days_before'  => $subscriber->reminder_days_array,
            'send_on_expiry'      => true,
            'status'              => 'active',
            'is_trial'            => $subscriber->is_trial,
            'trial_ends_at'       => $subscriber->trial_ends_at,
        ]);

        $subscriber->update([
            'reminder_id'          => $reminder->id,
            'auto_reminder_created'=> true,
        ]);

        ReminderLog::create([
            'reminder_id'          => $reminder->id,
            'reminder_bot_id'      => $bot->id,
            'action'               => 'created',
            'target_chat_id'       => $group->group_chat_id,
            'target_thread_id'     => $group->message_thread_id,
            'customer_name'        => $subscriber->customer_name,
            'telegram_username'    => $subscriber->telegram_username,
            'message_sent'         => 'Auto-created from subscriber',
            'triggered_by'         => 'system',
            'triggered_by_user_id' => auth()->id(),
        ]);

        return $reminder;
    }

    /**
     * Send reminder via all enabled channels for a subscriber.
     */
    public function sendMultiChannelReminder(Subscriber $subscriber, ?string $customSubject = null, ?string $customMessage = null): array
    {
        $results = [];
        $subject = $customSubject ?? $this->buildSubject($subscriber);
        $message = $customMessage ?? $this->buildReminderMessage($subscriber);

        // 1. In-app notification
        if ($subscriber->notify_via_notification && $subscriber->company_id) {
            try {
                AppNotification::notifyCompany(
                    $subscriber->company_id,
                    'reminder',
                    "🔔 {$subject}",
                    $message,
                    route('subscribers.show', $subscriber),
                );
                $results['notification'] = ['success' => true, 'channel' => 'notification'];
            } catch (\Exception $e) {
                Log::warning("Subscriber notification failed: " . $e->getMessage());
                $results['notification'] = ['success' => false, 'channel' => 'notification', 'error' => $e->getMessage()];
            }
        }

        // 2. Email
        if ($subscriber->notify_via_email && !empty($subscriber->email)) {
            try {
                $this->sendEmailReminder($subscriber, $subject, $message);
                $results['email'] = ['success' => true, 'channel' => 'email'];
            } catch (\Exception $e) {
                Log::warning("Subscriber email failed: " . $e->getMessage());
                $results['email'] = ['success' => false, 'channel' => 'email', 'error' => $e->getMessage()];
            }
        }

        // 3. Telegram (only if has Telegram user ID and linked reminder)
        if ($subscriber->notify_via_telegram && !empty($subscriber->telegram_user_id) && $subscriber->reminder_id) {
            try {
                $reminder = Reminder::find($subscriber->reminder_id);
                if ($reminder) {
                    $botService = app(\App\Services\ReminderBotService::class);
                    $result = $botService->sendReminder($reminder, 'subscriber_channel');
                    $results['telegram'] = ['success' => $result['success'], 'channel' => 'telegram', 'message' => $result['message'] ?? ''];
                } else {
                    $results['telegram'] = ['success' => false, 'channel' => 'telegram', 'error' => 'No linked reminder'];
                }
            } catch (\Exception $e) {
                Log::warning("Subscriber telegram failed: " . $e->getMessage());
                $results['telegram'] = ['success' => false, 'channel' => 'telegram', 'error' => $e->getMessage()];
            }
        }

        return $results;
    }

    /**
     * Send email reminder to subscriber directly.
     */
    protected function sendEmailReminder(Subscriber $subscriber, string $subject, string $body): void
    {
        $this->configureDynamicSmtp();

        $siteName = SiteSetting::get('site_name', config('app.name'));

        // Build email body from template
        $emailBody = SiteSetting::get('noti_reminder_email_body',
            "Hi {company_name},\n\nYour {plan_name} subscription expires on {expires_at}.\n\nPlease log in and renew your plan to avoid service interruption.\n\nThank you,\n{site_name}"
        );

        $planName = $subscriber->plan ? $subscriber->plan->name : 'N/A';
        $expiresAt = $subscriber->expires_at ? $subscriber->expires_at->format('M d, Y') : 'N/A';
        $daysLeft = $subscriber->days_until_expiry ?? 'N/A';

        $emailBody = str_replace([
            '{company_name}',
            '{plan_name}',
            '{expires_at}',
            '{days_left}',
            '{site_name}',
            '{customer_name}',
        ], [
            $subscriber->customer_name,
            $planName,
            $expiresAt,
            $daysLeft,
            $siteName,
            $subscriber->customer_name,
        ], $emailBody);

        $emailSubject = str_replace(['{site_name}', '{days_left}', '{plan_name}'], [$siteName, $daysLeft, $planName], $subject);

        Mail::raw($emailBody, function ($message) use ($subscriber, $emailSubject) {
            $message->to($subscriber->email)
                    ->subject($emailSubject);
        });
    }

    /**
     * Build the reminder subject line.
     */
    protected function buildSubject(Subscriber $subscriber): string
    {
        $template = SiteSetting::get('noti_reminder_title', 'Subscription expiring in {days_left} days');
        $planName = $subscriber->plan ? $subscriber->plan->name : 'N/A';
        $daysLeft = $subscriber->days_until_expiry ?? '?';

        return str_replace(['{days_left}', '{plan_name}'], [$daysLeft, $planName], $template);
    }

    /**
     * Build the reminder message body.
     */
    protected function buildReminderMessage(Subscriber $subscriber): string
    {
        $template = SiteSetting::get('noti_reminder_body',
            'Your {plan_name} plan expires on {expires_at}. Please renew to continue using all features.'
        );

        $planName = $subscriber->plan ? $subscriber->plan->name : 'N/A';
        $expiresAt = $subscriber->expires_at ? $subscriber->expires_at->format('M d, Y') : 'N/A';
        $daysLeft = $subscriber->days_until_expiry ?? '?';

        return str_replace([
            '{plan_name}',
            '{expires_at}',
            '{days_left}',
            '{customer_name}',
            '{company_name}',
        ], [
            $planName,
            $expiresAt,
            $daysLeft,
            $subscriber->customer_name,
            $subscriber->customer_name,
        ], $template);
    }

    protected function configureDynamicSmtp(): void
    {
        if (!SiteSetting::isSmtpConfigured()) return;

        config([
            'mail.mailers.smtp.host'       => SiteSetting::get('mail_host', 'smtp.gmail.com'),
            'mail.mailers.smtp.port'       => SiteSetting::get('mail_port', 587),
            'mail.mailers.smtp.username'   => SiteSetting::get('mail_username', ''),
            'mail.mailers.smtp.password'   => SiteSetting::smtpPassword(),
            'mail.mailers.smtp.encryption' => SiteSetting::get('mail_encryption', 'tls'),
            'mail.from.address'            => SiteSetting::get('mail_from_address', ''),
            'mail.from.name'               => SiteSetting::get('mail_from_name', config('app.name')),
        ]);
    }
}