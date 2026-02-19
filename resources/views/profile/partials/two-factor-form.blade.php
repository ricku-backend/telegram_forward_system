<div x-data="twoFactorManager()">

    @if(auth()->user()->hasTwoFactorEnabled())
        <!-- ===== 2FA IS ENABLED ===== -->

        <!-- Status -->
        <div class="flex items-start space-x-3 p-4 rounded-xl bg-green-50 dark:bg-green-900/15 ring-1 ring-green-200/60 dark:ring-green-700/30 mb-6">
            <svg class="w-5 h-5 text-green-600 dark:text-green-400 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
            </svg>
            <div>
                <p class="text-sm font-semibold text-green-800 dark:text-green-300">Two-factor authentication is active</p>
                <p class="text-xs text-green-600 dark:text-green-400 mt-0.5">Your account is secured with an authenticator app. You'll be asked for a verification code each time you log in.</p>
            </div>
        </div>

        <!-- Action buttons -->
        <div class="flex flex-wrap gap-3 mb-6">
            <button @click="showRecoveryModal = true"
                    type="button"
                    class="inline-flex items-center px-4 py-2.5 rounded-xl text-sm font-medium
                           bg-blue-50 dark:bg-blue-900/20 text-blue-700 dark:text-blue-400
                           hover:bg-blue-100 dark:hover:bg-blue-900/40
                           ring-1 ring-blue-200/60 dark:ring-blue-700/40 transition-colors">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
                </svg>
                View Recovery Codes
            </button>

            <button @click="showDisableModal = true"
                    type="button"
                    class="inline-flex items-center px-4 py-2.5 rounded-xl text-sm font-medium
                           text-red-600 dark:text-red-400
                           hover:bg-red-50 dark:hover:bg-red-900/20
                           ring-1 ring-red-200/40 dark:ring-red-700/30 transition-colors">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
                </svg>
                Disable 2FA
            </button>
        </div>

        <!-- Show recovery codes if returned from server -->
        @if(session('2fa_recovery_codes'))
            <div class="p-5 rounded-xl bg-amber-50 dark:bg-amber-900/15 ring-1 ring-amber-200/60 dark:ring-amber-700/30">
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center space-x-2">
                        <svg class="w-5 h-5 text-amber-600 dark:text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                        <p class="text-sm font-semibold text-amber-800 dark:text-amber-300">Your Recovery Codes</p>
                    </div>
                    <!-- Download buttons -->
                    <div class="flex items-center space-x-2">
                        <button @click="downloadRecoveryCodes('txt')"
                                type="button"
                                class="inline-flex items-center px-2.5 py-1.5 rounded-lg text-xs font-medium bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 ring-1 ring-gray-200 dark:ring-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                            <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                            </svg>
                            .TXT
                        </button>
                        <button @click="downloadRecoveryCodes('pdf')"
                                type="button"
                                class="inline-flex items-center px-2.5 py-1.5 rounded-lg text-xs font-medium bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 ring-1 ring-gray-200 dark:ring-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                            <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                            </svg>
                            .PDF
                        </button>
                    </div>
                </div>
                <p class="text-xs text-amber-600 dark:text-amber-400 mb-3">Save these codes in a safe place. Each code can only be used once.</p>
                <div class="grid grid-cols-2 gap-2" id="recovery-codes-grid">
                    @foreach(session('2fa_recovery_codes') as $code)
                    <code class="recovery-code-item px-3 py-2 rounded-lg bg-white dark:bg-gray-800 text-xs font-mono text-gray-800 dark:text-gray-200 ring-1 ring-gray-200 dark:ring-gray-700 text-center select-all">{{ $code }}</code>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Disable Modal -->
        <div x-show="showDisableModal" x-cloak class="fixed inset-0 z-[100] flex items-center justify-center p-4" @keydown.escape.window="showDisableModal = false">
            <div class="fixed inset-0 bg-black/50 backdrop-blur-sm" @click="showDisableModal = false"></div>
            <div class="relative glass-card p-6 sm:p-8 w-full max-w-md z-10" x-transition>
                <div class="flex items-center space-x-3 mb-4">
                    <div class="flex items-center justify-center w-10 h-10 rounded-xl bg-red-100 dark:bg-red-900/50">
                        <svg class="w-5 h-5 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Disable 2FA</h3>
                        <p class="text-xs text-gray-500 dark:text-gray-400">This will remove the extra security layer.</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('two-factor.disable') }}">
                    @csrf
                    <div class="mb-5">
                        <label for="disable_password" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Confirm your password</label>
                        <input type="password" name="password" id="disable_password" required
                               placeholder="••••••••"
                               class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-600 bg-white/50 dark:bg-gray-800/50 text-gray-900 dark:text-white placeholder-gray-400 focus:ring-2 focus:ring-red-500 focus:border-red-500 text-sm">
                        @error('password')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="flex justify-end space-x-3">
                        <button type="button" @click="showDisableModal = false"
                                class="px-4 py-2.5 rounded-xl text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700/50 transition-colors">
                            Cancel
                        </button>
                        <button type="submit"
                                class="px-5 py-2.5 rounded-xl text-sm font-medium bg-red-600 hover:bg-red-700 text-white shadow-lg shadow-red-500/25 transition-all">
                            Disable 2FA
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Recovery Codes Modal -->
        <div x-show="showRecoveryModal" x-cloak class="fixed inset-0 z-[100] flex items-center justify-center p-4" @keydown.escape.window="showRecoveryModal = false">
            <div class="fixed inset-0 bg-black/50 backdrop-blur-sm" @click="showRecoveryModal = false"></div>
            <div class="relative glass-card p-6 sm:p-8 w-full max-w-md z-10" x-transition>
                <div class="flex items-center space-x-3 mb-4">
                    <div class="flex items-center justify-center w-10 h-10 rounded-xl bg-blue-100 dark:bg-blue-900/50">
                        <svg class="w-5 h-5 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">View Recovery Codes</h3>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Enter your password to view codes.</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('two-factor.recovery-codes') }}">
                    @csrf
                    <div class="mb-5">
                        <label for="recovery_password" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Password</label>
                        <input type="password" name="password" id="recovery_password" required
                               placeholder="••••••••"
                               class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-600 bg-white/50 dark:bg-gray-800/50 text-gray-900 dark:text-white placeholder-gray-400 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm">
                    </div>
                    <div class="flex justify-end space-x-3">
                        <button type="button" @click="showRecoveryModal = false"
                                class="px-4 py-2.5 rounded-xl text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700/50 transition-colors">
                            Cancel
                        </button>
                        <button type="submit"
                                class="px-5 py-2.5 rounded-xl text-sm font-medium bg-gradient-to-r from-blue-500 to-cyan-500 text-white shadow-lg shadow-blue-500/25 transition-all">
                            View Codes
                        </button>
                    </div>
                </form>
            </div>
        </div>

    @elseif(session('2fa_setup'))
        <!-- ===== 2FA SETUP IN PROGRESS ===== -->
        <div class="space-y-6">
            <!-- Step indicator -->
            <div class="flex items-center space-x-3 p-4 rounded-xl bg-blue-50 dark:bg-blue-900/15 ring-1 ring-blue-200/60 dark:ring-blue-700/30">
                <div class="flex items-center justify-center w-8 h-8 rounded-full bg-blue-600 dark:bg-blue-500 text-white text-sm font-bold flex-shrink-0">1</div>
                <div>
                    <p class="text-sm font-semibold text-blue-800 dark:text-blue-300">Scan the QR code with your authenticator app</p>
                    <p class="text-xs text-blue-600 dark:text-blue-400 mt-0.5">Google Authenticator, Microsoft Authenticator, or Authy</p>
                </div>
            </div>

            <!-- QR Code -->
            <div class="flex flex-col items-center py-4">
                <div class="p-4 bg-white rounded-2xl shadow-xl ring-1 ring-gray-200/60">
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data={{ urlencode(session('2fa_qr_url')) }}"
                         alt="2FA QR Code"
                         class="w-48 h-48">
                </div>
                <div class="mt-4 text-center">
                    <p class="text-xs text-gray-500 dark:text-gray-400 mb-1.5">Can't scan? Enter this code manually:</p>
                    <div class="inline-flex items-center px-4 py-2.5 rounded-xl bg-gray-100 dark:bg-gray-800 ring-1 ring-gray-200 dark:ring-gray-700">
                        <code class="text-sm font-mono font-bold text-gray-900 dark:text-white tracking-widest select-all">{{ session('2fa_secret') }}</code>
                        <button type="button" onclick="navigator.clipboard.writeText('{{ session('2fa_secret') }}')" class="ml-3 text-gray-400 hover:text-blue-600 dark:hover:text-blue-400 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3"/>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Step 2: Confirm -->
            <div class="flex items-center space-x-3 p-4 rounded-xl bg-blue-50 dark:bg-blue-900/15 ring-1 ring-blue-200/60 dark:ring-blue-700/30">
                <div class="flex items-center justify-center w-8 h-8 rounded-full bg-blue-600 dark:bg-blue-500 text-white text-sm font-bold flex-shrink-0">2</div>
                <div>
                    <p class="text-sm font-semibold text-blue-800 dark:text-blue-300">Enter the 6-digit code to confirm</p>
                    <p class="text-xs text-blue-600 dark:text-blue-400 mt-0.5">This verifies your authenticator app is set up correctly.</p>
                </div>
            </div>

            <form method="POST" action="{{ route('two-factor.confirm') }}">
                @csrf
                <div class="flex flex-col sm:flex-row items-start sm:items-end gap-3">
                    <div class="w-full sm:w-auto">
                        <input type="text"
                               name="code"
                               inputmode="numeric"
                               pattern="[0-9]*"
                               maxlength="6"
                               required
                               autofocus
                               placeholder="000000"
                               class="w-full sm:w-48 px-4 py-3 rounded-xl border border-gray-300 dark:border-gray-600 bg-white/50 dark:bg-gray-800/50 text-gray-900 dark:text-white text-center text-xl font-mono tracking-[0.5em] placeholder-gray-300 dark:placeholder-gray-600 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        @error('code')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                    <button type="submit"
                            class="w-full sm:w-auto inline-flex items-center justify-center px-6 py-3 rounded-xl bg-gradient-to-r from-blue-500 via-blue-600 to-cyan-500 dark:from-blue-600 dark:via-blue-700 dark:to-cyan-600 text-white font-medium shadow-lg shadow-blue-500/30 hover:shadow-xl hover:shadow-blue-500/40 hover:-translate-y-0.5 transition-all duration-200 text-sm">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                        Confirm & Enable
                    </button>
                </div>
            </form>

            <!-- Recovery Codes Preview -->
            @if(session('2fa_recovery_codes'))
            <div class="flex items-center space-x-3 p-4 rounded-xl bg-amber-50 dark:bg-amber-900/15 ring-1 ring-amber-200/60 dark:ring-amber-700/30">
                <div class="flex items-center justify-center w-8 h-8 rounded-full bg-amber-500 text-white text-sm font-bold flex-shrink-0">3</div>
                <div>
                    <p class="text-sm font-semibold text-amber-800 dark:text-amber-300">Save your recovery codes</p>
                    <p class="text-xs text-amber-600 dark:text-amber-400 mt-0.5">Download and store them somewhere safe. You'll need them if you lose your device.</p>
                </div>
            </div>

            <div class="p-5 rounded-xl bg-gray-50 dark:bg-gray-800/30 ring-1 ring-gray-200/60 dark:ring-gray-700/40">
                <div class="flex items-center justify-between mb-3">
                    <p class="text-sm font-medium text-gray-700 dark:text-gray-300">Recovery Codes</p>
                    <div class="flex items-center space-x-2">
                        <button @click="downloadRecoveryCodes('txt')"
                                type="button"
                                class="inline-flex items-center px-2.5 py-1.5 rounded-lg text-xs font-medium bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-300 ring-1 ring-gray-200 dark:ring-gray-600 hover:bg-gray-50 dark:hover:bg-gray-600/50 transition-colors">
                            <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                            </svg>
                            .TXT
                        </button>
                        <button @click="downloadRecoveryCodes('pdf')"
                                type="button"
                                class="inline-flex items-center px-2.5 py-1.5 rounded-lg text-xs font-medium bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-300 ring-1 ring-gray-200 dark:ring-gray-600 hover:bg-gray-50 dark:hover:bg-gray-600/50 transition-colors">
                            <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                            </svg>
                            .PDF
                        </button>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-2" id="recovery-codes-grid">
                    @foreach(session('2fa_recovery_codes') as $code)
                    <code class="recovery-code-item px-3 py-2 rounded-lg bg-white dark:bg-gray-800 text-xs font-mono text-gray-800 dark:text-gray-200 ring-1 ring-gray-200 dark:ring-gray-700 text-center select-all">{{ $code }}</code>
                    @endforeach
                </div>
            </div>
            @endif
        </div>

    @else
        <!-- ===== 2FA NOT ENABLED ===== -->
        <div class="flex flex-col sm:flex-row sm:items-center gap-5">
            <div class="flex-1">
                <div class="flex items-start space-x-3 p-4 rounded-xl bg-gray-50 dark:bg-gray-800/30 ring-1 ring-gray-200/60 dark:ring-gray-700/40">
                    <svg class="w-5 h-5 text-gray-400 dark:text-gray-500 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                    </svg>
                    <div>
                        <p class="text-sm font-semibold text-gray-700 dark:text-gray-300">Not enabled yet</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">When enabled, you'll need to enter a code from your authenticator app each time you sign in. This prevents unauthorized access even if your password is compromised.</p>
                    </div>
                </div>
            </div>
            <div class="flex-shrink-0">
                <form method="POST" action="{{ route('two-factor.enable') }}">
                    @csrf
                    <button type="submit"
                            class="w-full sm:w-auto inline-flex items-center justify-center px-5 py-2.5 rounded-xl bg-gradient-to-r from-blue-500 via-blue-600 to-cyan-500 dark:from-blue-600 dark:via-blue-700 dark:to-cyan-600 text-white font-medium shadow-lg shadow-blue-500/30 hover:shadow-xl hover:shadow-blue-500/40 hover:-translate-y-0.5 transition-all duration-200 text-sm whitespace-nowrap">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                        Enable 2FA
                    </button>
                </form>
            </div>
        </div>
    @endif
</div>

<script>
function twoFactorManager() {
    return {
        showDisableModal: false,
        showRecoveryModal: false,

        getRecoveryCodes() {
            const items = document.querySelectorAll('.recovery-code-item');
            return Array.from(items).map(el => el.textContent.trim());
        },

        downloadRecoveryCodes(format) {
            const codes = this.getRecoveryCodes();
            const appName = @json(config('app.name', 'ONE BOT'));
            const email = @json(auth()->user()->email);
            const date = new Date().toLocaleDateString();

            if (format === 'txt') {
                this.downloadAsTxt(codes, appName, email, date);
            } else if (format === 'pdf') {
                this.downloadAsPdf(codes, appName, email, date);
            }
        },

        downloadAsTxt(codes, appName, email, date) {
            let content = `========================================\n`;
            content += `  ${appName} - Recovery Codes\n`;
            content += `========================================\n\n`;
            content += `Account: ${email}\n`;
            content += `Generated: ${date}\n\n`;
            content += `IMPORTANT: Store these codes in a safe place.\n`;
            content += `Each code can only be used once.\n`;
            content += `If you lose your authenticator device, use\n`;
            content += `one of these codes to log in.\n\n`;
            content += `----------------------------------------\n\n`;

            codes.forEach((code, i) => {
                content += `  ${(i + 1).toString().padStart(2, ' ')}. ${code}\n`;
            });

            content += `\n----------------------------------------\n`;
            content += `Total codes: ${codes.length}\n`;

            const blob = new Blob([content], { type: 'text/plain' });
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = `${appName.toLowerCase().replace(/\s+/g, '-')}-recovery-codes.txt`;
            a.click();
            URL.revokeObjectURL(url);
        },

        downloadAsPdf(codes, appName, email, date) {
            // Create a printable HTML page and use browser print-to-PDF
            const printWindow = window.open('', '_blank', 'width=600,height=800');

            printWindow.document.write(`
                <!DOCTYPE html>
                <html>
                <head>
                    <title>${appName} - Recovery Codes</title>
                    <style>
                        * { margin: 0; padding: 0; box-sizing: border-box; }
                        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; padding: 40px; color: #1f2937; background: white; }
                        .header { text-align: center; margin-bottom: 30px; padding-bottom: 20px; border-bottom: 2px solid #e5e7eb; }
                        .header h1 { font-size: 22px; color: #1e40af; margin-bottom: 5px; }
                        .header p { font-size: 13px; color: #6b7280; }
                        .warning { background: #fef3c7; border: 1px solid #fde68a; border-radius: 8px; padding: 12px 16px; margin-bottom: 24px; font-size: 12px; color: #92400e; }
                        .warning strong { display: block; margin-bottom: 4px; font-size: 13px; }
                        .info { margin-bottom: 20px; font-size: 13px; color: #4b5563; }
                        .info span { font-weight: 600; color: #1f2937; }
                        .codes { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; margin-bottom: 24px; }
                        .code { background: #f3f4f6; border: 1px solid #e5e7eb; border-radius: 6px; padding: 10px; font-family: 'Courier New', monospace; font-size: 13px; text-align: center; font-weight: 600; letter-spacing: 0.5px; }
                        .footer { text-align: center; padding-top: 20px; border-top: 1px solid #e5e7eb; font-size: 11px; color: #9ca3af; }
                        @media print {
                            body { padding: 20px; }
                            .no-print { display: none; }
                        }
                    </style>
                </head>
                <body>
                    <div class="header">
                        <h1>🔐 ${appName}</h1>
                        <p>Two-Factor Authentication Recovery Codes</p>
                    </div>

                    <div class="warning">
                        <strong>⚠️ Keep these codes safe!</strong>
                        Each recovery code can only be used once. If you lose access to your authenticator device, use one of these codes to sign in.
                    </div>

                    <div class="info">
                        <p><span>Account:</span> ${email}</p>
                        <p><span>Generated:</span> ${date}</p>
                    </div>

                    <div class="codes">
                        ${codes.map((code, i) => `<div class="code">${i + 1}. ${code}</div>`).join('')}
                    </div>

                    <div class="footer">
                        <p>Generated by ${appName} • ${codes.length} recovery codes</p>
                    </div>

                    <script>
                        window.onload = function() {
                            window.print();
                            window.onafterprint = function() { window.close(); };
                        };
                    <\/script>
                </body>
                </html>
            `);

            printWindow.document.close();
        }
    };
}
</script>