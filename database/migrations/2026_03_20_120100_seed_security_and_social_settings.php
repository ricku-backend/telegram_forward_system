<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private array $defaults = [
        'turnstile_enabled' => '0',
        'turnstile_site_key' => '',
        'turnstile_secret_key' => '',
        'google_login_enabled' => '0',
        'google_client_id' => '',
        'google_client_secret' => '',
        'facebook_login_enabled' => '0',
        'facebook_client_id' => '',
        'facebook_client_secret' => '',
        'twitter_login_enabled' => '0',
        'twitter_client_id' => '',
        'twitter_client_secret' => '',
        'telegram_login_enabled' => '0',
        'telegram_bot_token' => '',
        'telegram_bot_username' => '',
    ];

    public function up(): void
    {
        foreach ($this->defaults as $key => $value) {
            DB::table('site_settings')->updateOrInsert(
                ['key' => $key],
                ['value' => $value, 'updated_at' => now(), 'created_at' => now()]
            );
        }
    }

    public function down(): void
    {
        DB::table('site_settings')->whereIn('key', array_keys($this->defaults))->delete();
    }
};
