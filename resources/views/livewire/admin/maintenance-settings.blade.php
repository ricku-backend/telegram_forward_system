<div class="glass-card p-6 space-y-5">
    <h3 class="text-lg font-semibold text-white">Maintenance Settings</h3>

    <form wire:submit="save" class="space-y-5">
        <label class="flex items-center justify-between rounded-xl bg-white/5 ring-1 ring-white/10 px-4 py-3">
            <span class="text-sm text-gray-300">Enable Maintenance Mode</span>
            <input type="checkbox" wire:model="maintenance_mode" class="rounded border-white/20 bg-transparent text-amber-500 focus:ring-amber-400">
        </label>

        <div>
            <label class="g2-label">Maintenance Message</label>
            <textarea rows="4" wire:model="maintenance_message" class="g2-textarea mt-2" placeholder="Maintenance message shown to users."></textarea>
            @error('maintenance_message') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <button type="submit" class="g2-btn-primary">Save Maintenance</button>
    </form>
</div>
