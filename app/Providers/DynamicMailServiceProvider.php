<?php

namespace App\Providers;

use App\Models\SiteSetting;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Schema;

class DynamicMailServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     * Override mail config from database settings if available.
     */
    public function boot(): void
    {
        // Only override if the site_settings table exists and has SMTP config
        try {
            if (!Schema::hasTable('site_settings')) return;

            if (!SiteSetting::isSmtpConfigured()) return;

            $mailer = SiteSetting::get('mail_mailer', 'smtp');
            $host = SiteSetting::get('mail_host');
            $port = SiteSetting::get('mail_port', '587');
            $username = SiteSetting::get('mail_username');
            $password = SiteSetting::smtpPassword();
            $encryption = SiteSetting::get('mail_encryption', 'tls');
            $fromAddress = SiteSetting::get('mail_from_address');
            $fromName = SiteSetting::get('mail_from_name', config('app.name'));

            if ($host && $username) {
                Config::set('mail.default', $mailer);
                Config::set('mail.mailers.smtp.host', $host);
                Config::set('mail.mailers.smtp.port', (int) $port);
                Config::set('mail.mailers.smtp.username', $username);
                Config::set('mail.mailers.smtp.password', $password);
                Config::set('mail.mailers.smtp.encryption', $encryption);
                Config::set('mail.from.address', $fromAddress ?: $username);
                Config::set('mail.from.name', $fromName);
            }
        } catch (\Exception $e) {
            // Silently fail — use .env defaults if DB not available
        }
    }
}