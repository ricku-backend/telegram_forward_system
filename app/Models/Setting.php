<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    protected $fillable = [
        'site_name',
        'logo',
        'favicon',
        'primary_color',
        'secondary_color',
        'accent_color',
        'default_theme_mode',
        'background_pattern',
        'glass_opacity',
        'border_radius',
        'maintenance_mode',
        'maintenance_message',
        'custom_css',
        'enable_animations',
    ];

    protected $casts = [
        'glass_opacity' => 'float',
        'maintenance_mode' => 'boolean',
        'enable_animations' => 'boolean',
    ];

    public static function defaults(): array
    {
        return [
            'site_name' => config('app.name', 'Telegram Forward System'),
            'logo' => null,
            'favicon' => null,
            'primary_color' => '#3b82f6',
            'secondary_color' => '#06b6d4',
            'accent_color' => '#22d3ee',
            'default_theme_mode' => 'light',
            'background_pattern' => 'gradient',
            'glass_opacity' => 0.08,
            'border_radius' => 'lg',
            'maintenance_mode' => false,
            'maintenance_message' => 'We are currently performing maintenance. Please check back soon.',
            'custom_css' => null,
            'enable_animations' => true,
        ];
    }

    public static function instance(): self
    {
        return Cache::rememberForever('app_settings_singleton', function () {
            $instance = static::query()->first();

            if ($instance) {
                return $instance;
            }

            return static::query()->create(static::defaults());
        });
    }

    public static function refreshCache(): self
    {
        Cache::forget('app_settings_singleton');

        return static::instance();
    }
}
