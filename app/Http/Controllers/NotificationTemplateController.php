<?php

namespace App\Http\Controllers;

use App\Models\SiteSetting;
use Illuminate\Http\Request;

class NotificationTemplateController extends Controller
{
    /**
     * Default templates — admin can override these in settings.
     */
    public static function defaults(): array
    {
        return [
            'noti_schedule_success_title' => 'Scheduled Message Sent ✅',
            'noti_schedule_success_body'  => 'Your scheduled message "{message_type}" has been delivered to {group_count} group(s) successfully.',
            'noti_schedule_email_subject' => '[{site_name}] Scheduled Message Delivered',
            'noti_schedule_email_body'    => "Hello,\n\nYour scheduled message has been sent successfully.\n\nType: {message_type}\nGroups: {group_count}\nSent at: {sent_at}\n\n— {site_name}",

            'noti_reminder_title'         => 'Subscription Expiring Soon ⚠️',
            'noti_reminder_body'          => 'Your {plan_name} plan expires on {expires_at}. Renew now to avoid service interruption.',
            'noti_reminder_email_subject' => '[{site_name}] Your Plan Expires Soon',
            'noti_reminder_email_body'    => "Hello,\n\nYour {plan_name} subscription expires on {expires_at}.\n\nPlease renew your plan to continue using all features.\n\nRenew here: {renew_url}\n\n— {site_name}",
            'noti_reminder_telegram_msg'  => "⚠️ *Subscription Expiring*\n\nYour *{plan_name}* plan expires on *{expires_at}*.\n\n🔗 [Renew Now]({renew_url})",

            'noti_reminder_days_before'   => '7,3,1', // comma-separated days before expiry
        ];
    }

    /**
     * Get a template value (site setting with fallback to default).
     */
    public static function get(string $key): string
    {
        $defaults = self::defaults();
        return SiteSetting::get($key, $defaults[$key] ?? '');
    }

    /**
     * Replace placeholders in a template.
     */
    public static function render(string $key, array $vars = []): string
    {
        $template = self::get($key);

        foreach ($vars as $placeholder => $value) {
            $template = str_replace('{' . $placeholder . '}', $value, $template);
        }

        return $template;
    }
}