<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // No schema changes needed — we use the existing site_settings table.
        // This migration seeds default SMTP settings from .env so the transition is smooth.

        $defaults = [
            'mail_mailer' => env('MAIL_MAILER', 'smtp'),
            'mail_host' => env('MAIL_HOST', 'smtp.gmail.com'),
            'mail_port' => env('MAIL_PORT', '587'),
            'mail_username' => env('MAIL_USERNAME', ''),
            'mail_password' => env('MAIL_PASSWORD', ''), // Will be encrypted in SiteSetting model
            'mail_encryption' => env('MAIL_ENCRYPTION', 'tls'),
            'mail_from_address' => env('MAIL_FROM_ADDRESS', ''),
            'mail_from_name' => env('MAIL_FROM_NAME', config('app.name', 'ONE BOT')),
        ];

        foreach ($defaults as $key => $value) {
            // Only seed if not already set
            if (!\App\Models\SiteSetting::get($key)) {
                if ($key === 'mail_password' && !empty($value)) {
                    \App\Models\SiteSetting::set($key, encrypt($value));
                } else {
                    \App\Models\SiteSetting::set($key, $value);
                }
            }
        }
    }

    public function down(): void
    {
        $keys = ['mail_mailer', 'mail_host', 'mail_port', 'mail_username', 'mail_password', 'mail_encryption', 'mail_from_address', 'mail_from_name'];
        \App\Models\SiteSetting::whereIn('key', $keys)->delete();
    }
};