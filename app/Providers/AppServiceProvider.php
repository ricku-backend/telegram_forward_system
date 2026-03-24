<?php

namespace App\Providers;

use App\Models\Setting;
use App\Models\SiteSetting;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Force HTTPS for all routes when using Cloudflare tunnel or production
        if ($this->app->environment('production') || 
            (config('app.url') && str_starts_with(config('app.url'), 'https://'))) {
            URL::forceScheme('https');
        }

        $appSettings = $this->loadAppSettings();
        View::share('appSettings', $appSettings);

        if ($appSettings) {
            config([
                'app.theme.default_mode' => $appSettings->default_theme_mode,
                'app.theme.enable_animations' => $appSettings->enable_animations,
                'app.theme.primary_color' => $appSettings->primary_color,
                'app.theme.secondary_color' => $appSettings->secondary_color,
                'app.theme.accent_color' => $appSettings->accent_color,
            ]);
        }

        $this->enforceMaintenanceMode($appSettings);
        $this->loadSocialServicesFromSettings();
    }

    protected function loadAppSettings(): ?Setting
    {
        try {
            if (!Schema::hasTable('settings')) {
                return null;
            }

            return Setting::instance();
        } catch (\Throwable $e) {
            return null;
        }
    }

    protected function enforceMaintenanceMode(?Setting $appSettings): void
    {
        if (!$appSettings || !$appSettings->maintenance_mode || $this->app->runningInConsole()) {
            return;
        }

        $request = request();
        $path = trim($request->path(), '/');
        $allowedPatterns = [
            '',
            'admin/settings',
            'admin/settings/*',
            'livewire/*',
            'login',
            'logout',
            'register',
            'password/*',
            'auth/*',
            'reminder-bot/webhook/*',
            'ai-bot/webhook/*',
        ];

        foreach ($allowedPatterns as $pattern) {
            if ($path === $pattern || $request->is($pattern)) {
                return;
            }
        }

        abort(503, $appSettings->maintenance_message ?: 'The application is under maintenance. Please try again later.');
    }

    protected function loadSocialServicesFromSettings(): void
    {
        try {
            if (!Schema::hasTable('site_settings')) {
                return;
            }

            config([
                'services.google' => [
                    'client_id' => SiteSetting::get('google_client_id', env('GOOGLE_CLIENT_ID')),
                    'client_secret' => SiteSetting::get('google_client_secret', env('GOOGLE_CLIENT_SECRET')),
                    'redirect' => config('app.url') . '/auth/google/callback',
                ],
                'services.facebook' => [
                    'client_id' => SiteSetting::get('facebook_client_id', env('FACEBOOK_CLIENT_ID')),
                    'client_secret' => SiteSetting::get('facebook_client_secret', env('FACEBOOK_CLIENT_SECRET')),
                    'redirect' => config('app.url') . '/auth/facebook/callback',
                ],
                'services.twitter' => [
                    'client_id' => SiteSetting::get('twitter_client_id', env('TWITTER_CLIENT_ID')),
                    'client_secret' => SiteSetting::get('twitter_client_secret', env('TWITTER_CLIENT_SECRET')),
                    'redirect' => config('app.url') . '/auth/twitter/callback',
                    'oauth' => 2,
                ],
            ]);
        } catch (\Throwable $e) {
            // Ignore DB-related boot errors during early app lifecycle.
        }
    }
}
