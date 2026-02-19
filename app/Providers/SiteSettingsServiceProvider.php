<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class SiteSettingsServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Intentionally empty - we use the SiteSetting model directly in views/components
    }
}