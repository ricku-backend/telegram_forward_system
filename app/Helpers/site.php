<?php

use App\Models\SiteSetting;

if (!function_exists('site_name')) {
    function site_name(): string
    {
        try {
            return SiteSetting::siteName();
        } catch (\Exception $e) {
            return config('app.name', 'ONE BOT');
        }
    }
}

if (!function_exists('site_logo_url')) {
    function site_logo_url(): ?string
    {
        try {
            return SiteSetting::logoUrl();
        } catch (\Exception $e) {
            return null;
        }
    }
}

if (!function_exists('site_font')) {
    /**
     * Get the effective font config for the current user.
     * Logged-in users get their personal preference (or global fallback).
     * Guests get the global site font.
     *
     * Returns: ['name' => 'Inter', 'family' => "'Inter', sans-serif", 'url' => '...', 'preview' => '...']
     */
    function site_font(): array
    {
        try {
            $user = auth()->user();
            if ($user) {
                return SiteSetting::effectiveFont($user->font_preference);
            }
            return SiteSetting::effectiveFont(null);
        } catch (\Exception $e) {
            return [
                'name' => 'Inter',
                'family' => "'Inter', sans-serif",
                'url' => 'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap',
                'preview' => 'Clean & Modern (Default)',
            ];
        }
    }
}

if (!function_exists('site_font_family')) {
    /**
     * Shortcut to get just the CSS font-family string.
     */
    function site_font_family(): string
    {
        return site_font()['family'];
    }
}

if (!function_exists('settings')) {
    /**
     * Generic settings helper for SiteSetting key-value storage.
     */
    function settings(string $key, mixed $default = null): mixed
    {
        try {
            $value = SiteSetting::get($key, $default);
            if (is_string($value)) {
                $normalized = strtolower(trim($value));
                if (in_array($normalized, ['1', 'true', 'yes', 'on'], true)) {
                    return true;
                }
                if (in_array($normalized, ['0', 'false', 'no', 'off'], true)) {
                    return false;
                }
            }

            return $value;
        } catch (\Exception $e) {
            return $default;
        }
    }
}