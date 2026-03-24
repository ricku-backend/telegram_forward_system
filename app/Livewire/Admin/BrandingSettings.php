<?php

namespace App\Livewire\Admin;

use App\Models\Setting;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\WithFileUploads;

class BrandingSettings extends Component
{
    use WithFileUploads;

    public string $site_name = '';
    public ?string $current_logo = null;
    public ?string $current_favicon = null;
    public $logo;
    public $favicon;

    public function mount(): void
    {
        $settings = Setting::instance();
        $this->site_name = $settings->site_name ?? config('app.name');
        $this->current_logo = $settings->logo;
        $this->current_favicon = $settings->favicon;
    }

    public function save(): void
    {
        $this->validate([
            'site_name' => ['required', 'string', 'max:255'],
            'logo' => ['nullable', 'image', 'max:2048'],
            'favicon' => ['nullable', 'image', 'max:1024'],
        ]);

        $settings = Setting::instance();
        $settings->site_name = trim($this->site_name);

        if ($this->logo) {
            if ($settings->logo) {
                Storage::disk('public')->delete($settings->logo);
            }
            $settings->logo = $this->logo->store('app-settings', 'public');
            $this->current_logo = $settings->logo;
        }

        if ($this->favicon) {
            if ($settings->favicon) {
                Storage::disk('public')->delete($settings->favicon);
            }
            $settings->favicon = $this->favicon->store('app-settings', 'public');
            $this->current_favicon = $settings->favicon;
        }

        $settings->save();
        Setting::refreshCache();

        $this->logo = null;
        $this->favicon = null;

        session()->flash('status', 'Branding settings saved.');
    }

    public function render()
    {
        return view('livewire.admin.branding-settings');
    }
}
