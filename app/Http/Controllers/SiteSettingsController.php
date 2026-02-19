<?php

namespace App\Http\Controllers;

use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class SiteSettingsController extends Controller
{
    public function index()
    {
        $smtp = SiteSetting::smtpSettings();

        return view('settings.index', [
            'siteName' => SiteSetting::siteName(),
            'logoUrl' => SiteSetting::logoUrl(),
            'hasLogo' => !is_null(SiteSetting::get('site_logo')),
            'autoDeleteDays' => SiteSetting::get('auto_delete_logs_days'),
            'smtp' => $smtp,
            'currentFont' => SiteSetting::globalFont(),
            'termsContent' => SiteSetting::get('legal_terms_content', ''),
            'privacyContent' => SiteSetting::get('legal_privacy_content', ''),
            'requireAgreement' => SiteSetting::get('legal_require_agreement', '1'),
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
            'mail_mailer' => 'required|in:smtp,sendmail,log',
            'mail_host' => 'required|string|max:255',
            'mail_port' => 'required|integer|min:1|max:65535',
            'mail_username' => 'required|string|max:255',
            'mail_password' => 'nullable|string|max:255',
            'mail_encryption' => 'required|in:tls,ssl,null',
            'mail_from_address' => 'required|email|max:255',
            'mail_from_name' => 'required|string|max:100',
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