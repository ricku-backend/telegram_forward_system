<div class="glass-card p-6 space-y-5">
    <h3 class="text-lg font-semibold text-white">Branding Settings</h3>

    <form wire:submit="save" class="space-y-5">
        <div>
            <label class="g2-label">Site Name</label>
            <input type="text" wire:model="site_name" class="g2-input mt-2">
            @error('site_name') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="g2-label">Logo</label>
                <input type="file" wire:model="logo" class="g2-input mt-2">
                @if($current_logo)
                    <img src="{{ asset('storage/' . $current_logo) }}" alt="Current Logo" class="h-12 mt-3 rounded-lg ring-1 ring-white/10">
                @endif
                @error('logo') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="g2-label">Favicon</label>
                <input type="file" wire:model="favicon" class="g2-input mt-2">
                @if($current_favicon)
                    <img src="{{ asset('storage/' . $current_favicon) }}" alt="Current Favicon" class="h-10 mt-3 rounded-lg ring-1 ring-white/10">
                @endif
                @error('favicon') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <button type="submit" class="g2-btn-primary">Save Branding</button>
    </form>
</div>
