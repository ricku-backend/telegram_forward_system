<section class="glass-card overflow-hidden">
    <div class="border-b border-blue-100/50 dark:border-blue-900/30 bg-gradient-to-r from-amber-50/50 to-orange-50/30 dark:from-amber-900/20 dark:to-orange-900/10 px-6 sm:px-8 py-4">
        <div class="flex items-center space-x-3">
            <div class="flex items-center justify-center w-10 h-10 rounded-xl bg-amber-100 dark:bg-amber-900/50">
                <svg class="w-5 h-5 text-amber-600 dark:text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                </svg>
            </div>
            <div>
                <h3 class="text-base font-semibold text-white">Security - Cloudflare Turnstile</h3>
                <p class="text-xs text-gray-400 dark:text-gray-400">Enable bot protection on login and registration forms.</p>
            </div>
        </div>
    </div>

    <div class="p-6 sm:p-8">
        <form method="POST" action="{{ route('settings.security.update') }}" class="space-y-4">
            @csrf @method('PATCH')

            <label class="flex items-center justify-between p-3 rounded-xl ring-1 ring-white/10 dark:ring-gray-700/40">
                <div>
                    <p class="text-sm font-medium text-white">Enable Turnstile</p>
                    <p class="text-xs text-gray-400 dark:text-gray-400">Require CAPTCHA verification during authentication.</p>
                </div>
                <input type="hidden" name="turnstile_enabled" value="0">
                <input type="checkbox" name="turnstile_enabled" value="1"
                       {{ settings('turnstile_enabled', false) ? 'checked' : '' }}
                       class="w-4 h-4 rounded border-white/10 dark:border-white/10 text-blue-600 focus:ring-blue-500 bg-white/5 dark:bg-white/5">
            </label>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-1.5">Site Key</label>
                    <input type="text" name="turnstile_site_key" value="{{ old('turnstile_site_key', settings('turnstile_site_key', '')) }}"
                           placeholder="0x4AAAA..."
                           class="w-full px-4 py-2.5 rounded-xl border border-white/10 dark:border-white/10 bg-white/5 dark:bg-white/5 text-white text-sm focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-1.5">Secret Key</label>
                    <input type="text" name="turnstile_secret_key" value="{{ old('turnstile_secret_key', settings('turnstile_secret_key', '')) }}"
                           placeholder="0x4AAAA..."
                           class="w-full px-4 py-2.5 rounded-xl border border-white/10 dark:border-white/10 bg-white/5 dark:bg-white/5 text-white text-sm focus:ring-2 focus:ring-blue-500">
                </div>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-blue-500 to-cyan-500 text-white font-medium text-sm shadow-lg shadow-blue-500/25 hover:shadow-xl hover:-translate-y-0.5 transition-all duration-200">
                    Save Security Settings
                </button>
            </div>
        </form>
    </div>
</section>
