<?php

namespace App\Livewire\Admin;

use App\Models\Setting;
use Livewire\Component;

class BackgroundSettings extends Component
{
    public string $background_pattern = 'gradient';

    public function mount(): void
    {
        $this->background_pattern = Setting::instance()->background_pattern;
    }

    public function save(): void
    {
        $this->validate([
            'background_pattern' => ['required', 'in:none,gradient,dots,grid'],
        ]);

        Setting::instance()->update([
            'background_pattern' => $this->background_pattern,
        ]);

        Setting::refreshCache();
        session()->flash('status', 'Background settings saved.');
    }

    public function render()
    {
        return view('livewire.admin.background-settings');
    }
}
