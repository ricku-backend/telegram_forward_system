<?php

namespace App\Livewire\Admin;

use App\Models\Setting;
use Livewire\Component;

class MaintenanceSettings extends Component
{
    public bool $maintenance_mode = false;
    public ?string $maintenance_message = null;

    public function mount(): void
    {
        $settings = Setting::instance();
        $this->maintenance_mode = (bool) $settings->maintenance_mode;
        $this->maintenance_message = $settings->maintenance_message;
    }

    public function save(): void
    {
        $this->validate([
            'maintenance_mode' => ['boolean'],
            'maintenance_message' => ['nullable', 'string', 'max:2000'],
        ]);

        Setting::instance()->update([
            'maintenance_mode' => $this->maintenance_mode,
            'maintenance_message' => $this->maintenance_message,
        ]);

        Setting::refreshCache();
        session()->flash('status', 'Maintenance settings saved.');
    }

    public function render()
    {
        return view('livewire.admin.maintenance-settings');
    }
}
