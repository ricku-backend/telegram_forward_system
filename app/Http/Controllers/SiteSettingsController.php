<?php

namespace App\Http\Controllers;

use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class SiteSettingsController extends Controller
{
    /**
     * All notification template keys with their defaults.
     */
    private static array $notiTemplateKeys = [
        // Subscription Reminders
        'noti_reminder_days_before'     => '3,7',
        'noti_reminder_title'           => 'Subscription expiring in {days_left} days',
        'noti_reminder_body'            => 'Your {plan_name} plan expires on {expires_at}. Please renew to continue using all features.',
        'noti_reminder_email_subject'   => '{site_name} — Your subscription expires in {days_left} days',
        'noti_reminder_email_body'      => "Hi {company_name},\n\nYour {plan_name} subscription expires on {expires_at}.\n\nPlease log in and renew your plan to avoid service interruption.\n\nThank you,\n{site_name}",

        // Scheduled Messages
        'noti_schedule_success_title'   => 'Scheduled message sent successfully',
        'noti_schedule_success_body'    => 'Your scheduled {message_type} message was sent to {group_count} group(s) via {bot_name}.',
        'noti_schedule_fail_title'      => 'Scheduled message failed',
        'noti_schedule_fail_body'       => 'Failed to send scheduled message via {bot_name}. Please check bot status and try again.',
        'noti_schedule_email_subject'   => '{site_name} — Scheduled message delivered',
        'noti_schedule_email_body'      => "Hi {user_name},\n\nYour scheduled {message_type} message was successfully sent to {group_count} group(s) via {bot_name}.\n\nThank you,\n{site_name}",

        // General Email
        'noti_email_footer'             => 'This is an automated message from {site_name}. Please do not reply.',
        'noti_new_bot_title'            => 'New bot added: {bot_name}',
        'noti_new_bot_body'             => 'A new bot "{bot_name}" (@{bot_username}) has been added to your company.',
        'noti_plan_change_title'        => 'Plan changed to {plan_name}',
        'noti_plan_change_body'         => 'Your company has switched to the {plan_name} plan. Changes are effective immediately.',
        'noti_sub_cancelled_title'      => 'Subscription cancelled',
        'noti_sub_cancelled_body'       => 'Your {plan_name} subscription has been cancelled. It will remain active until {expires_at}.',
    ];

    public function index()
    {
        $smtp = SiteSetting::smtpSettings();

        // Load notification templates
        $notiTemplates = [];
        foreach (self::$notiTemplateKeys as $key => $default) {
            $notiTemplates[$key] = SiteSetting::get($key, $default);
        }

        return view('settings.index', [
            'siteName'       => SiteSetting::siteName(),
            'logoUrl'        => SiteSetting::logoUrl(),
            'hasLogo'        => !is_null(SiteSetting::get('site_logo')),
            'autoDeleteDays' => SiteSetting::get('auto_delete_logs_days'),
            'smtp'           => $smtp,
            'currentFont'    => SiteSetting::globalFont(),
            'termsContent'   => SiteSetting::get('legal_terms_content', ''),
            'privacyContent' => SiteSetting::get('legal_privacy_content', ''),
            'requireAgreement' => SiteSetting::get('legal_require_agreement', '1'),
            'notiTemplates'  => $notiTemplates,
            // ★ NEW: Free Trial Settings
            'trialEnabled'          => SiteSetting::get('trial_enabled', '1'),
            'trialLandingEnabled'   => SiteSetting::get('trial_landing_enabled', '1'),
            'trialPlansEnabled'     => SiteSetting::get('trial_plans_enabled', '1'),
            'trialDays'             => SiteSetting::get('trial_days', '7'),
            'trialPlanId'           => SiteSetting::get('trial_plan_id', ''),
            'trialHeadline'         => SiteSetting::get('trial_headline', 'Try It Free for 7 Days!'),
            'trialDescription'      => SiteSetting::get('trial_description', 'Get full access to all forwarding bot features. No credit card required.'),
            'allPlans'              => \App\Models\SubscriptionPlan::where('is_active', true)->orderBy('sort_order')->orderBy('price')->get(),
        ]);
    }

    public function update(Request $request)
    {
        $request->validate([
            'site_name' => 'required|string|max:50',
        ]);

        SiteSetting::set('site_name', $request->site_name);

        return back()->with('success', 'Site name updated successfully.');
    }

    public function updateAutoDelete(Request $request)
    {
        $request->validate([
            'auto_delete_logs_days' => 'nullable|integer|min:1|max:365',
        ]);

        $days = $request->auto_delete_logs_days;

        if ($days) {
            SiteSetting::set('auto_delete_logs_days', $days);
        } else {
            SiteSetting::remove('auto_delete_logs_days');
        }

        return back()->with('success', 'Auto-delete setting updated.');
    }

    public function uploadLogo(Request $request)
    {
        $request->validate([
            'logo' => 'required|image|mimes:png,jpg,jpeg,svg,webp|max:2048',
        ]);

        $oldLogo = SiteSetting::get('site_logo');
        if ($oldLogo && Storage::disk('public')->exists($oldLogo)) {
            Storage::disk('public')->delete($oldLogo);
        }

        $path = $request->file('logo')->store('logos', 'public');
        SiteSetting::set('site_logo', $path);

        return back()->with('success', 'Logo uploaded successfully.');
    }

    public function removeLogo()
    {
        $logo = SiteSetting::get('site_logo');

        if ($logo && Storage::disk('public')->exists($logo)) {
            Storage::disk('public')->delete($logo);
        }

        SiteSetting::remove('site_logo');

        return back()->with('success', 'Logo removed. Default icon will be used.');
    }

    public function updateFont(Request $request)
    {
        $request->validate([
            'site_font' => 'required|string|in:' . implode(',', array_keys(SiteSetting::fontOptions())),
        ]);

        SiteSetting::set('site_font', $request->site_font);

        return back()->with('success', 'Global font updated.');
    }

    /**
     * Update Terms & Conditions content.
     */
    public function updateTerms(Request $request)
    {
        $request->validate([
            'terms_content' => 'required|string|max:100000',
        ]);

        SiteSetting::set('legal_terms_content', $request->terms_content);
        SiteSetting::set('legal_terms_updated_at', now()->format('Y-m-d'));

        return back()->with('success', 'Terms & Conditions updated successfully.');
    }

    /**
     * Update Privacy Policy content.
     */
    public function updatePrivacy(Request $request)
    {
        $request->validate([
            'privacy_content' => 'required|string|max:100000',
        ]);

        SiteSetting::set('legal_privacy_content', $request->privacy_content);
        SiteSetting::set('legal_privacy_updated_at', now()->format('Y-m-d'));

        return back()->with('success', 'Privacy Policy updated successfully.');
    }

    /**
     * Toggle whether agreement checkbox is required on registration.
     */
    public function updateLegalSettings(Request $request)
    {
        $request->validate([
            'require_agreement' => 'required|in:0,1',
        ]);

        SiteSetting::set('legal_require_agreement', $request->require_agreement);

        return back()->with('success', 'Legal settings updated.');
    }

    public function updateSmtp(Request $request)
    {
        $request->validate([
            'mail_mailer'       => 'required|in:smtp,sendmail,log',
            'mail_host'         => 'required|string|max:255',
            'mail_port'         => 'required|integer|min:1|max:65535',
            'mail_username'     => 'required|string|max:255',
            'mail_password'     => 'nullable|string|max:255',
            'mail_encryption'   => 'required|in:tls,ssl,null',
            'mail_from_address' => 'required|email|max:255',
            'mail_from_name'    => 'required|string|max:100',
        ]);

        SiteSetting::set('mail_mailer', $request->mail_mailer);
        SiteSetting::set('mail_host', $request->mail_host);
        SiteSetting::set('mail_port', $request->mail_port);
        SiteSetting::set('mail_username', $request->mail_username);
        SiteSetting::set('mail_encryption', $request->mail_encryption);
        SiteSetting::set('mail_from_address', $request->mail_from_address);
        SiteSetting::set('mail_from_name', $request->mail_from_name);

        if ($request->filled('mail_password')) {
            SiteSetting::set('mail_password', encrypt($request->mail_password));
        }

        return back()->with('success', 'Email settings updated successfully.');
    }

    public function testEmail(Request $request)
    {
        $request->validate([
            'test_email' => 'required|email',
        ]);

        try {
            $this->applySmtpConfig();

            Mail::raw(
                "✅ This is a test email from " . SiteSetting::siteName() . ".\n\n" .
                "If you received this, your SMTP settings are configured correctly!\n\n" .
                "Sent at: " . now()->format('Y-m-d H:i:s') . "\n" .
                "Host: " . SiteSetting::get('mail_host') . "\n" .
                "From: " . SiteSetting::get('mail_from_address'),
                function ($message) use ($request) {
                    $message->to($request->test_email)
                            ->subject('✅ Test Email — ' . SiteSetting::siteName());
                }
            );

            return back()->with('success', 'Test email sent successfully to ' . $request->test_email . '!');
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to send test email: ' . $e->getMessage());
        }
    }

    /**
     * ★ Update Notification Templates
     */
    public function updateNotificationTemplates(Request $request)
    {
        $request->validate([
            'noti_reminder_days_before'     => 'nullable|string|max:50',
            'noti_reminder_title'           => 'nullable|string|max:255',
            'noti_reminder_body'            => 'nullable|string|max:1000',
            'noti_reminder_email_subject'   => 'nullable|string|max:255',
            'noti_reminder_email_body'      => 'nullable|string|max:5000',
            'noti_schedule_success_title'   => 'nullable|string|max:255',
            'noti_schedule_success_body'    => 'nullable|string|max:1000',
            'noti_schedule_fail_title'      => 'nullable|string|max:255',
            'noti_schedule_fail_body'       => 'nullable|string|max:1000',
            'noti_schedule_email_subject'   => 'nullable|string|max:255',
            'noti_schedule_email_body'      => 'nullable|string|max:5000',
            'noti_email_footer'             => 'nullable|string|max:500',
            'noti_new_bot_title'            => 'nullable|string|max:255',
            'noti_new_bot_body'             => 'nullable|string|max:1000',
            'noti_plan_change_title'        => 'nullable|string|max:255',
            'noti_plan_change_body'         => 'nullable|string|max:1000',
            'noti_sub_cancelled_title'      => 'nullable|string|max:255',
            'noti_sub_cancelled_body'       => 'nullable|string|max:1000',
        ]);

        foreach (self::$notiTemplateKeys as $key => $default) {
            $value = $request->input($key);
            if ($value !== null && $value !== '') {
                SiteSetting::set($key, $value);
            } else {
                SiteSetting::set($key, $default);
            }
        }

        return back()->with('success', 'Notification templates updated successfully.');
    }

    /**
     * ★ NEW: Update Free Trial Settings
     */
    public function updateTrialSettings(Request $request)
    {
        $request->validate([
            'trial_enabled'        => 'required|in:0,1',
            'trial_landing_enabled' => 'required|in:0,1',
            'trial_plans_enabled'  => 'required|in:0,1',
            'trial_days'           => 'required|integer|min:1|max:90',
            'trial_plan_id'        => 'nullable|exists:subscription_plans,id',
            'trial_headline'       => 'nullable|string|max:255',
            'trial_description'    => 'nullable|string|max:500',
        ]);

        SiteSetting::set('trial_enabled', $request->trial_enabled);
        SiteSetting::set('trial_landing_enabled', $request->trial_landing_enabled);
        SiteSetting::set('trial_plans_enabled', $request->trial_plans_enabled);
        SiteSetting::set('trial_days', $request->trial_days);
        SiteSetting::set('trial_plan_id', $request->trial_plan_id ?? '');
        SiteSetting::set('trial_headline', $request->trial_headline ?? 'Try It Free for 7 Days!');
        SiteSetting::set('trial_description', $request->trial_description ?? 'Get full access to all forwarding bot features. No credit card required.');

        return back()->with('success', 'Free trial settings updated successfully.');
    }

    protected function applySmtpConfig(): void
    {
        $mailer = SiteSetting::get('mail_mailer', 'smtp');
        $encryption = SiteSetting::get('mail_encryption', 'tls');

        Config::set('mail.default', $mailer);
        Config::set('mail.mailers.smtp.host', SiteSetting::get('mail_host'));
        Config::set('mail.mailers.smtp.port', (int) SiteSetting::get('mail_port', 587));
        Config::set('mail.mailers.smtp.username', SiteSetting::get('mail_username'));
        Config::set('mail.mailers.smtp.password', SiteSetting::smtpPassword());
        Config::set('mail.mailers.smtp.encryption', $encryption === 'null' ? null : $encryption);
        Config::set('mail.from.address', SiteSetting::get('mail_from_address'));
        Config::set('mail.from.name', SiteSetting::get('mail_from_name'));

        Mail::purge('smtp');
    }
}