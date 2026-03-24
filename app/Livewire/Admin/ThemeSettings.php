<?php

namespace App\Livewire\Admin;

use App\Models\Setting;
use Livewire\Component;

class ThemeSettings extends Component
{
    public string $primary_color = '#3b82f6';
    public string $secondary_color = '#06b6d4';
    public string $accent_color = '#22d3ee';
    public string $default_theme_mode = 'light';
    public float $glass_opacity = 0.08;
    public string $border_radius = 'lg';
    public bool $enable_animations = true;
    public ?string $custom_css = null;

    public function mount(): void
    {
        $settings = Setting::instance();

        $this->primary_color = $settings->primary_color;
        $this->secondary_color = $settings->secondary_color;
        $this->accent_color = $settings->accent_color;
        $this->default_theme_mode = $settings->default_theme_mode;
        $this->glass_opacity = (float) $settings->glass_opacity;
        $this->border_radius = $settings->border_radius;
        $this->enable_animations = (bool) $settings->enable_animations;
        $this->custom_css = $settings->custom_css;
    }

    public function save(): void
    {
        $this->validate([
            'primary_color' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'secondary_color' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'accent_color' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'default_theme_mode' => ['required', 'in:light,dark'],
            'glass_opacity' => ['required', 'numeric', 'min:0.05', 'max:0.95'],
            'border_radius' => ['required', 'in:sm,md,lg,xl'],
            'enable_animations' => ['boolean'],
            'custom_css' => ['nullable', 'string'],
        ]);

        $settings = Setting::instance();
        $settings->update([
            'primary_color' => strtolower($this->primary_color),
            'secondary_color' => strtolower($this->secondary_color),
            'accent_color' => strtolower($this->accent_color),
            'default_theme_mode' => $this->default_theme_mode,
            'glass_opacity' => $this->glass_opacity,
            'border_radius' => $this->border_radius,
            'enable_animations' => $this->enable_animations,
            'custom_css' => $this->custom_css,
        ]);

        Setting::refreshCache();
        session()->flash('status', 'Theme settings saved.');
    }

    public function render()
    {
        return view('livewire.admin.theme-settings');
    }
}
