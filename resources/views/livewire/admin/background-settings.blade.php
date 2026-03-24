<div class="glass-card p-6 space-y-5">
    <h3 class="text-lg font-semibold text-white">Background Settings</h3>

    <form wire:submit="save" class="space-y-5">
        <div>
            <label class="g2-label">Background Pattern</label>
            <select wire:model="background_pattern" class="g2-select mt-2">
                <option value="none">None</option>
                <option value="gradient">Gradient</option>
                <option value="dots">Dots</option>
                <option value="grid">Grid</option>
            </select>
            @error('background_pattern') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <button type="submit" class="g2-btn-primary">Save Background</button>
    </form>
</div>
