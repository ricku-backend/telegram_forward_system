<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center px-4 sm:px-6 lg:px-8">
        <div class="w-full max-w-md">
            <!-- Logo -->
            <div class="text-center mb-8">
                <div class="flex items-center justify-center w-16 h-16 mx-auto rounded-2xl bg-gradient-to-br from-blue-500 via-blue-600 to-cyan-500 dark:from-blue-600 dark:via-blue-700 dark:to-cyan-600 shadow-xl shadow-blue-500/30 mb-4">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                    </svg>
                </div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Two-Factor Authentication</h1>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Verify your identity to continue</p>
            </div>

            <!-- Card -->
            <div class="glass-card p-8" x-data="{ useRecovery: false }">

                <!-- OTP Code Form -->
                <div x-show="!useRecovery">
                    <div class="flex items-center justify-center w-12 h-12 mx-auto rounded-xl bg-blue-100 dark:bg-blue-900/40 mb-4">
                        <svg class="w-6 h-6 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <p class="text-sm text-gray-600 dark:text-gray-400 text-center mb-6">
                        Open your authenticator app and enter the 6-digit code for <strong class="text-gray-900 dark:text-white">{{ config('app.name') }}</strong>.
                    </p>

                    <form method="POST" action="{{ route('two-factor.verify') }}">
                        @csrf
                        <div class="space-y-5">
                            <div>
                                <input type="text"
                                       name="code"
                                       inputmode="numeric"
                                       pattern="[0-9]*"
                                       autocomplete="one-time-code"
                                       autofocus
                                       maxlength="6"
                                       placeholder="XXXXXX"
                                       class="w-full px-4 py-4 rounded-xl border border-gray-300 dark:border-gray-600 bg-white/50 dark:bg-gray-800/50 text-gray-900 dark:text-white text-center text-3xl font-mono tracking-[0.5em] placeholder-gray-300 dark:placeholder-gray-600 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                                @error('code')
                                    <p class="mt-2 text-sm text-red-600 dark:text-red-400 text-center">{{ $message }}</p>
                                @enderror
                            </div>

                            <button type="submit"
                                    class="w-full px-6 py-3 rounded-xl bg-gradient-to-r from-blue-500 via-blue-600 to-cyan-500 dark:from-blue-600 dark:via-blue-700 dark:to-cyan-600 text-white font-medium shadow-lg shadow-blue-500/30 hover:shadow-xl hover:shadow-blue-500/40 hover:-translate-y-0.5 transition-all duration-200 text-sm">
                                Verify & Sign In
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Recovery Code Form -->
                <div x-show="useRecovery" x-cloak>
                    <div class="flex items-center justify-center w-12 h-12 mx-auto rounded-xl bg-amber-100 dark:bg-amber-900/40 mb-4">
                        <svg class="w-6 h-6 text-amber-600 dark:text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
                        </svg>
                    </div>
                    <p class="text-sm text-gray-600 dark:text-gray-400 text-center mb-6">
                        Enter one of your recovery codes. Each code can only be used once.
                    </p>

                    <form method="POST" action="{{ route('two-factor.verify') }}">
                        @csrf
                        <div class="space-y-5">
                            <div>
                                <input type="text"
                                       name="recovery_code"
                                       autocomplete="off"
                                       placeholder="xxxxx-xxxxx"
                                       class="w-full px-4 py-3.5 rounded-xl border border-gray-300 dark:border-gray-600 bg-white/50 dark:bg-gray-800/50 text-gray-900 dark:text-white font-mono text-center text-lg placeholder-gray-300 dark:placeholder-gray-600 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                                @error('recovery_code')
                                    <p class="mt-2 text-sm text-red-600 dark:text-red-400 text-center">{{ $message }}</p>
                                @enderror
                            </div>

                            <button type="submit"
                                    class="w-full px-6 py-3 rounded-xl bg-gradient-to-r from-blue-500 via-blue-600 to-cyan-500 dark:from-blue-600 dark:via-blue-700 dark:to-cyan-600 text-white font-medium shadow-lg shadow-blue-500/30 hover:shadow-xl hover:shadow-blue-500/40 hover:-translate-y-0.5 transition-all duration-200 text-sm">
                                Verify & Sign In
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Divider -->
                <div class="relative my-6">
                    <div class="absolute inset-0 flex items-center">
                        <div class="w-full border-t border-gray-200 dark:border-gray-700"></div>
                    </div>
                    <div class="relative flex justify-center text-xs">
                        <span class="px-3 bg-white/70 dark:bg-gray-900/70 text-gray-400 dark:text-gray-500 rounded">or</span>
                    </div>
                </div>

                <!-- Toggle -->
                <button type="button"
                        @click="useRecovery = !useRecovery"
                        class="w-full px-4 py-2.5 rounded-xl text-sm font-medium text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800/60 ring-1 ring-gray-200 dark:ring-gray-700 transition-colors text-center">
                    <span x-show="!useRecovery">I lost my device — use a recovery code</span>
                    <span x-show="useRecovery" x-cloak>Use my authenticator app instead</span>
                </button>

                <!-- Back to login -->
                <div class="mt-4 text-center">
                    <a href="{{ route('login') }}" class="text-xs text-gray-400 dark:text-gray-500 hover:text-gray-600 dark:hover:text-gray-400 hover:underline transition-colors">
                        ← Back to login
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>