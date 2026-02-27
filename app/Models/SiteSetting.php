<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class SiteSetting extends Model
{
    protected $fillable = ['key', 'value'];

    /**
     * Get a setting value by key (no cache — always fresh).
     */
    public static function get(string $key, mixed $default = null): mixed
    {
        try {
            $setting = static::where('key', $key)->first();
            return $setting ? $setting->value : $default;
        } catch (\Exception $e) {
            return $default;
        }
    }

    /**
     * Alias for get() — used by AiBot model.
     */
    public static function getValue(string $key, mixed $default = null): mixed
    {
        return static::get($key, $default);
    }

    /**
     * Set a setting value.
     */
    public static function set(string $key, mixed $value): void
    {
        static::updateOrCreate(
            ['key' => $key],
            ['value' => $value]
        );
    }

    /**
     * Remove a setting.
     */
    public static function remove(string $key): void
    {
        static::where('key', $key)->delete();
    }

    /**
     * Get the logo URL. Returns null if no custom logo.
     */
    public static function logoUrl(): ?string
    {
        $path = static::get('site_logo');

        if ($path && Storage::disk('public')->exists($path)) {
            return asset('storage/' . $path);
        }

        return null;
    }

    /**
     * Get the site name.
     */
    public static function siteName(): string
    {
        return static::get('site_name', config('app.name', 'ONE BOT'));
    }

    /**
     * Get all SMTP settings as an array.
     */
    public static function smtpSettings(): array
    {
        return [
            'mail_mailer' => static::get('mail_mailer', 'smtp'),
            'mail_host' => static::get('mail_host', 'smtp.gmail.com'),
            'mail_port' => static::get('mail_port', '587'),
            'mail_username' => static::get('mail_username', ''),
            'mail_password_encrypted' => static::get('mail_password', ''),
            'mail_encryption' => static::get('mail_encryption', 'tls'),
            'mail_from_address' => static::get('mail_from_address', ''),
            'mail_from_name' => static::get('mail_from_name', config('app.name', 'ONE BOT')),
        ];
    }

    /**
     * Get decrypted SMTP password.
     */
    public static function smtpPassword(): string
    {
        $encrypted = static::get('mail_password', '');
        if (empty($encrypted)) return '';

        try {
            return decrypt($encrypted);
        } catch (\Exception $e) {
            return $encrypted;
        }
    }

    /**
     * Check if SMTP is configured via the admin panel.
     */
    public static function isSmtpConfigured(): bool
    {
        $host = static::get('mail_host', '');
        $username = static::get('mail_username', '');
        return !empty($host) && !empty($username);
    }

    // ──────────────────────────────────────
    // AI Bot Global Tokens (Super Admin)
    // ──────────────────────────────────────

    /**
     * Get the global Gemini API token.
     */
    public static function getAiBotGeminiToken(): ?string
    {
        $encrypted = static::get('aibot_gemini_token');
        if (empty($encrypted)) return null;

        try {
            return decrypt($encrypted);
        } catch (\Exception $e) {
            // If not encrypted (plain text), return as-is
            return $encrypted;
        }
    }

    /**
     * Set the global Gemini API token (encrypted).
     */
    public static function setAiBotGeminiToken(?string $token): void
    {
        if (empty($token)) {
            static::remove('aibot_gemini_token');
            return;
        }

        static::set('aibot_gemini_token', encrypt($token));
    }

    /**
     * Get the global OpenAI API token.
     */
    public static function getAiBotOpenAIToken(): ?string
    {
        $encrypted = static::get('aibot_openai_token');
        if (empty($encrypted)) return null;

        try {
            return decrypt($encrypted);
        } catch (\Exception $e) {
            return $encrypted;
        }
    }

    /**
     * Set the global OpenAI API token (encrypted).
     */
    public static function setAiBotOpenAIToken(?string $token): void
    {
        if (empty($token)) {
            static::remove('aibot_openai_token');
            return;
        }

        static::set('aibot_openai_token', encrypt($token));
    }

    /**
     * Check if any global AI token is configured.
     */
    public static function hasGlobalAiToken(string $provider): bool
    {
        return match ($provider) {
            'gemini' => !empty(static::getAiBotGeminiToken()),
            'openai' => !empty(static::getAiBotOpenAIToken()),
            default  => false,
        };
    }

    // ──────────────────────────────────────
    // Font System
    // ──────────────────────────────────────

    /**
     * All available font options.
     */
    public static function fontOptions(): array
    {
        return [
            'inter' => [
                'name' => 'Inter',
                'family' => "'Inter', sans-serif",
                'url' => 'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap',
                'preview' => 'Clean & Modern (Default)',
            ],
            'poppins' => [
                'name' => 'Poppins',
                'family' => "'Poppins', sans-serif",
                'url' => 'https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap',
                'preview' => 'Geometric & Friendly',
            ],
            'nunito' => [
                'name' => 'Nunito',
                'family' => "'Nunito', sans-serif",
                'url' => 'https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;500;600;700;800;900&display=swap',
                'preview' => 'Rounded & Warm',
            ],
            'dm-sans' => [
                'name' => 'DM Sans',
                'family' => "'DM Sans', sans-serif",
                'url' => 'https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600;700&display=swap',
                'preview' => 'Low-contrast & Readable',
            ],
            'space-grotesk' => [
                'name' => 'Space Grotesk',
                'family' => "'Space Grotesk', sans-serif",
                'url' => 'https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&display=swap',
                'preview' => 'Tech & Futuristic',
            ],
            'plus-jakarta' => [
                'name' => 'Plus Jakarta Sans',
                'family' => "'Plus Jakarta Sans', sans-serif",
                'url' => 'https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap',
                'preview' => 'Professional & Elegant',
            ],
            'outfit' => [
                'name' => 'Outfit',
                'family' => "'Outfit', sans-serif",
                'url' => 'https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap',
                'preview' => 'Smooth & Contemporary',
            ],
            'manrope' => [
                'name' => 'Manrope',
                'family' => "'Manrope', sans-serif",
                'url' => 'https://fonts.googleapis.com/css2?family=Manrope:wght@300;400;500;600;700;800&display=swap',
                'preview' => 'Semi-condensed & Sharp',
            ],
        ];
    }

    /**
     * Get the global (admin-set) font key.
     */
    public static function globalFont(): string
    {
        return static::get('site_font', 'inter');
    }

    /**
     * Get font config for a given key.
     */
    public static function fontConfig(string $key): array
    {
        $fonts = static::fontOptions();
        return $fonts[$key] ?? $fonts['inter'];
    }

    /**
     * Get the effective font for the current context.
     * If a user is logged in and has a personal preference, use that.
     * Otherwise use the global site font.
     */
    public static function effectiveFont(?string $userFont = null): array
    {
        $fonts = static::fontOptions();

        // User override
        if ($userFont && isset($fonts[$userFont])) {
            return $fonts[$userFont];
        }

        // Global default
        $globalKey = static::globalFont();
        return $fonts[$globalKey] ?? $fonts['inter'];
    }
}