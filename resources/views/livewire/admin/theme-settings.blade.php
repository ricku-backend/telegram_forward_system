<div class="glass-card p-6 space-y-5">
    <h3 class="text-lg font-semibold text-white">Theme Settings</h3>

    <form wire:submit="save" class="space-y-5">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="g2-label">Primary Color</label>
                <input type="text" wire:model="primary_color" class="g2-input mt-2" placeholder="#3b82f6">
                @error('primary_color') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="g2-label">Secondary Color</label>
                <input type="text" wire:model="secondary_color" class="g2-input mt-2" placeholder="#06b6d4">
                @error('secondary_color') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="g2-label">Accent Color</label>
                <input type="text" wire:model="accent_color" class="g2-input mt-2" placeholder="#22d3ee">
                @error('accent_color') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="g2-label">Default Theme Mode</label>
                <select wire:model="default_theme_mode" class="g2-select mt-2">
                    <option value="light">Light</option>
                    <option value="dark">Dark</option>
                </select>
            </div>
            <div>
                <label class="g2-label">Border Radius</label>
                <select wire:model="border_radius" class="g2-select mt-2">
                    <option value="sm">Small</option>
                    <option value="md">Medium</option>
                    <option value="lg">Large</option>
                    <option value="xl">Extra Large</option>
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="g2-label">Glass Opacity (0.05 - 0.95)</label>
                <input type="number" step="0.01" min="0.05" max="0.95" wire:model="glass_opacity" class="g2-input mt-2">
                @error('glass_opacity') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div class="flex items-center justify-between rounded-xl bg-white/5 ring-1 ring-white/10 px-4 py-3 mt-6 md:mt-0">
                <span class="text-sm text-gray-300">Enable Animations</span>
                <input type="checkbox" wire:model="enable_animations" class="rounded border-white/20 bg-transparent text-blue-500 focus:ring-blue-400">
            </div>
        </div>

        <div>
            <label class="g2-label">Custom CSS</label>
            <textarea rows="6" wire:model="custom_css" class="g2-textarea mt-2" placeholder="/* Optional custom overrides */"></textarea>
            @error('custom_css') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <button type="submit" class="g2-btn-primary">Save Theme</button>
    </form>
</div>
