<section class="glass-card overflow-hidden social-login-panel" x-data="socialLoginSettings()">
    <div class="border-b border-blue-100/50 dark:border-blue-900/30 bg-gradient-to-r from-sky-50/50 to-blue-50/30 dark:from-sky-900/20 dark:to-blue-900/10 px-6 sm:px-8 py-4">
        <div class="flex items-center space-x-3">
            <div class="flex items-center justify-center w-10 h-10 rounded-xl bg-sky-100 dark:bg-sky-900/50">
                <svg class="w-5 h-5 text-sky-600 dark:text-sky-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                </svg>
            </div>
            <div>
                <h3 class="text-base font-semibold text-white">Social Login Settings</h3>
                <p class="text-xs text-gray-400 dark:text-gray-400">Enable providers and manage OAuth credentials with auto callback URLs.</p>
            </div>
        </div>
    </div>

    <div class="p-6 sm:p-8 space-y-5">
        <div class="rounded-xl border border-amber-200/60 dark:border-amber-700/50 bg-amber-50/40 dark:bg-amber-950/35 px-4 py-3">
            <p class="text-xs font-semibold text-amber-700 dark:text-amber-300">Important</p>
            <ul class="mt-1 text-xs text-amber-700/90 dark:text-amber-200/90 list-disc pl-4 space-y-1">
                <li>Callback URLs are generated automatically from your current domain.</li>
                <li>Copy each generated URL into the provider dashboard (Google/Facebook/Twitter/Telegram).</li>
                <li>If your domain changes, the URLs update automatically on page reload.</li>
            </ul>
        </div>

        <form method="POST" action="{{ route('settings.social-login.update') }}" class="space-y-5">
            @csrf @method('PATCH')

            @foreach ([
                ['key' => 'google', 'name' => 'Google OAuth'],
                ['key' => 'facebook', 'name' => 'Facebook OAuth'],
                ['key' => 'twitter', 'name' => 'X (Twitter) OAuth'],
            ] as $provider)
                <div class="rounded-2xl border border-slate-300/60 dark:border-slate-700/70 bg-white/5 dark:bg-slate-950/70 p-4 sm:p-5 space-y-3 shadow-sm dark:shadow-black/20 social-provider-card">
                    <div class="flex items-center justify-between gap-3">
                        <p class="text-sm font-semibold text-white">{{ $provider['name'] }}</p>
                        <label class="inline-flex items-center cursor-pointer">
                            <input type="hidden" name="{{ $provider['key'] }}_login_enabled" value="0">
                            <input type="checkbox" name="{{ $provider['key'] }}_login_enabled" value="1"
                                {{ settings($provider['key'] . '_login_enabled', false) ? 'checked' : '' }}
                                class="sr-only peer">
                            <span class="relative w-11 h-6 bg-gray-300 dark:bg-gray-700 rounded-full peer peer-checked:bg-blue-600 transition-colors">
                                <span class="absolute top-0.5 left-0.5 w-5 h-5 bg-white/5 rounded-full transition-transform peer-checked:translate-x-5"></span>
                            </span>
                        </label>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-medium text-gray-400 dark:text-gray-300 mb-1">Client ID</label>
                            <input type="text" name="{{ $provider['key'] }}_client_id"
                                value="{{ old($provider['key'] . '_client_id', settings($provider['key'] . '_client_id', '')) }}"
                                placeholder="Enter client ID"
                                class="w-full px-4 py-2.5 rounded-xl border border-slate-300 dark:border-slate-700 bg-white/5 dark:bg-slate-900 text-gray-200 dark:text-slate-100 placeholder:text-gray-400 dark:placeholder:text-slate-500 text-sm focus:ring-2 focus:ring-blue-500 social-login-input">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-400 dark:text-gray-300 mb-1">Client Secret</label>
                            <input type="text" name="{{ $provider['key'] }}_client_secret"
                                value="{{ old($provider['key'] . '_client_secret', settings($provider['key'] . '_client_secret', '')) }}"
                                placeholder="Enter client secret"
                                class="w-full px-4 py-2.5 rounded-xl border border-slate-300 dark:border-slate-700 bg-white/5 dark:bg-slate-900 text-gray-200 dark:text-slate-100 placeholder:text-gray-400 dark:placeholder:text-slate-500 text-sm focus:ring-2 focus:ring-blue-500 social-login-input">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-gray-400 dark:text-gray-300 mb-1">Redirect URL (auto-generated)</label>
                        <div class="flex gap-2">
                            <input type="text" readonly
                                :value="callbackUrl('{{ $provider['key'] }}')"
                                class="w-full px-4 py-2.5 rounded-xl border border-slate-300 dark:border-slate-700 bg-slate-100 dark:bg-slate-900 text-slate-700 dark:text-slate-200 text-sm social-login-readonly">
                            <button type="button"
                                @click="copy(callbackUrl('{{ $provider['key'] }}'))"
                                class="px-3 py-2.5 rounded-xl ring-1 ring-slate-300 dark:ring-slate-600 text-xs font-medium text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors social-copy-btn">
                                Copy
                            </button>
                        </div>
                    </div>
                </div>
            @endforeach

            <div class="rounded-2xl border border-slate-300/60 dark:border-slate-700/70 bg-white/5 dark:bg-slate-950/70 p-4 sm:p-5 space-y-3 shadow-sm dark:shadow-black/20 social-provider-card">
                <div class="flex items-center justify-between gap-3">
                    <p class="text-sm font-semibold text-white">Telegram Login</p>
                    <label class="inline-flex items-center cursor-pointer">
                        <input type="hidden" name="telegram_login_enabled" value="0">
                        <input type="checkbox" name="telegram_login_enabled" value="1"
                            {{ settings('telegram_login_enabled', false) ? 'checked' : '' }}
                            class="sr-only peer">
                        <span class="relative w-11 h-6 bg-gray-300 dark:bg-gray-700 rounded-full peer peer-checked:bg-blue-600 transition-colors">
                            <span class="absolute top-0.5 left-0.5 w-5 h-5 bg-white/5 rounded-full transition-transform peer-checked:translate-x-5"></span>
                        </span>
                    </label>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-gray-400 dark:text-gray-300 mb-1">Bot Token</label>
                        <input type="text" name="telegram_bot_token"
                            value="{{ old('telegram_bot_token', settings('telegram_bot_token', '')) }}"
                            placeholder="Enter bot token"
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-300 dark:border-slate-700 bg-white/5 dark:bg-slate-900 text-gray-200 dark:text-slate-100 placeholder:text-gray-400 dark:placeholder:text-slate-500 text-sm focus:ring-2 focus:ring-blue-500 social-login-input">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-400 dark:text-gray-300 mb-1">Bot Username</label>
                        <input type="text" name="telegram_bot_username"
                            value="{{ old('telegram_bot_username', settings('telegram_bot_username', '')) }}"
                            placeholder="Without @ symbol"
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-300 dark:border-slate-700 bg-white/5 dark:bg-slate-900 text-gray-200 dark:text-slate-100 placeholder:text-gray-400 dark:placeholder:text-slate-500 text-sm focus:ring-2 focus:ring-blue-500 social-login-input">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-medium text-gray-400 dark:text-gray-300 mb-1">Telegram Callback URL (auto-generated)</label>
                    <div class="flex gap-2">
                        <input type="text" readonly
                            :value="telegramCallbackUrl()"
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-300 dark:border-slate-700 bg-slate-100 dark:bg-slate-900 text-slate-700 dark:text-slate-200 text-sm social-login-readonly">
                        <button type="button"
                            @click="copy(telegramCallbackUrl())"
                            class="px-3 py-2.5 rounded-xl ring-1 ring-slate-300 dark:ring-slate-600 text-xs font-medium text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors social-copy-btn">
                            Copy
                        </button>
                    </div>
                    <p class="mt-1 text-[11px] text-gray-400 dark:text-gray-400">Use this callback URL in the Telegram Login Widget configuration.</p>
                </div>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-blue-500 to-cyan-500 text-white font-medium text-sm shadow-lg shadow-blue-500/25 hover:shadow-xl hover:-translate-y-0.5 transition-all duration-200">
                    Save Social Login Settings
                </button>
            </div>
        </form>
    </div>
</section>

<script>
function socialLoginSettings() {
    return {
        appBase() {
            return window.location.origin;
        },
        callbackUrl(provider) {
            return `${this.appBase()}/auth/${provider}/callback`;
        },
        telegramCallbackUrl() {
            return `${this.appBase()}/auth/telegram/callback`;
        },
        copy(value) {
            navigator.clipboard.writeText(value)
                .then(() => {
                    if (window.toast) {
                        window.toast.success('Copied redirect URL');
                    }
                })
                .catch(() => {
                    alert('Unable to copy automatically. Please copy manually.');
                });
        }
    };
}
</script>

<style>
.dark .social-login-panel .social-provider-card {
    background: #2f3f51;
    border-color: #41556b;
}

.dark .social-login-panel .social-login-input {
    background: #1f2a3a;
    color: #e2e8f0;
    border-color: #3f4f63;
}

.dark .social-login-panel .social-login-input::placeholder {
    color: #8da1b8;
}

.dark .social-login-panel .social-login-readonly {
    background: #2b3a4d;
    color: #c7d4e2;
    border-color: #44586f;
}

.dark .social-login-panel .social-copy-btn {
    color: #d3deea;
    border-color: #4b6076;
    background: #33475d;
}

.dark .social-login-panel .social-copy-btn:hover {
    background: #3c536c;
}
</style>
