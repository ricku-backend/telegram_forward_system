<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center px-4 sm:px-6 lg:px-8">
        <div class="w-full max-w-md">
            <!-- Logo -->
            <div class="text-center mb-8">
                <div class="flex items-center justify-center w-16 h-16 mx-auto rounded-2xl bg-gradient-to-br from-blue-500 via-blue-600 to-cyan-500 dark:from-blue-600 dark:via-blue-700 dark:to-cyan-600 shadow-xl shadow-blue-500/30 mb-4">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
                    </svg>
                </div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Reset Password</h1>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Choose how you'd like to reset your password</p>
            </div>

            <!-- Card -->
            <div class="glass-card p-8" x-data="{ method: 'email' }">
                <!-- Session Status -->
                @if (session('status'))
                    <div class="mb-6 p-4 rounded-xl bg-green-50 dark:bg-green-900/20 ring-1 ring-green-200/60 dark:ring-green-700/40">
                        <div class="flex items-center">
                            <svg class="w-5 h-5 text-green-500 dark:text-green-400 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <p class="text-sm text-green-700 dark:text-green-400">{{ session('status') }}</p>
                        </div>
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-6 p-4 rounded-xl bg-red-50 dark:bg-red-900/20 ring-1 ring-red-200/60 dark:ring-red-700/40">
                        <div class="flex items-center">
                            <svg class="w-5 h-5 text-red-500 dark:text-red-400 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <p class="text-sm text-red-700 dark:text-red-400">{{ session('error') }}</p>
                        </div>
                    </div>
                @endif

                <!-- Method Selector -->
                <div class="grid grid-cols-2 gap-3 mb-6">
                    <button type="button"
                            @click="method = 'email'"
                            class="flex flex-col items-center p-4 rounded-xl ring-1 transition-all duration-200 text-center"
                            :class="method === 'email'
                                ? 'bg-blue-50 dark:bg-blue-900/30 ring-blue-300 dark:ring-blue-600 shadow-md shadow-blue-500/10'
                                : 'bg-white/50 dark:bg-gray-800/30 ring-gray-200 dark:ring-gray-700 hover:ring-gray-300 dark:hover:ring-gray-600'">
                        <div class="flex items-center justify-center w-10 h-10 rounded-xl mb-2"
                             :class="method === 'email' ? 'bg-blue-100 dark:bg-blue-900/50' : 'bg-gray-100 dark:bg-gray-700/50'">
                            <svg class="w-5 h-5" :class="method === 'email' ? 'text-blue-600 dark:text-blue-400' : 'text-gray-400 dark:text-gray-500'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <span class="text-xs font-semibold" :class="method === 'email' ? 'text-blue-700 dark:text-blue-300' : 'text-gray-600 dark:text-gray-400'">Via Email</span>
                    </button>

                    <button type="button"
                            @click="method = '2fa'"
                            class="flex flex-col items-center p-4 rounded-xl ring-1 transition-all duration-200 text-center"
                            :class="method === '2fa'
                                ? 'bg-blue-50 dark:bg-blue-900/30 ring-blue-300 dark:ring-blue-600 shadow-md shadow-blue-500/10'
                                : 'bg-white/50 dark:bg-gray-800/30 ring-gray-200 dark:ring-gray-700 hover:ring-gray-300 dark:hover:ring-gray-600'">
                        <div class="flex items-center justify-center w-10 h-10 rounded-xl mb-2"
                             :class="method === '2fa' ? 'bg-blue-100 dark:bg-blue-900/50' : 'bg-gray-100 dark:bg-gray-700/50'">
                            <svg class="w-5 h-5" :class="method === '2fa' ? 'text-blue-600 dark:text-blue-400' : 'text-gray-400 dark:text-gray-500'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                        </div>
                        <span class="text-xs font-semibold" :class="method === '2fa' ? 'text-blue-700 dark:text-blue-300' : 'text-gray-600 dark:text-gray-400'">Via 2FA Code</span>
                    </button>
                </div>

                <!-- Email Reset Form -->
                <form method="POST" action="{{ route('password.email') }}" x-show="method === 'email'" x-transition>
                    @csrf

                    <p class="text-sm text-gray-600 dark:text-gray-400 mb-5">
                        Enter your email and we'll send you a link to reset your password.
                    </p>

                    <div class="space-y-5">
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">
                                Email Address
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                    <svg class="w-5 h-5 text-gray-400 dark:text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"/>
                                    </svg>
                                </div>
                                <input type="email"
                                       name="email"
                                       id="email"
                                       value="{{ old('email') }}"
                                       required
                                       autofocus
                                       placeholder="you@example.com"
                                       class="w-full pl-11 pr-4 py-3 rounded-xl border border-gray-300 dark:border-gray-600 bg-white/50 dark:bg-gray-800/50 text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors text-sm">
                            </div>
                            @error('email')
                                <p class="mt-1.5 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <button type="submit"
                                class="w-full px-6 py-3 rounded-xl bg-gradient-to-r from-blue-500 via-blue-600 to-cyan-500 dark:from-blue-600 dark:via-blue-700 dark:to-cyan-600 text-white font-medium shadow-lg shadow-blue-500/30 hover:shadow-xl hover:shadow-blue-500/40 hover:-translate-y-0.5 transition-all duration-200 text-sm">
                            Send Reset Link
                        </button>
                    </div>
                </form>

                <!-- 2FA Reset Form -->
                <form method="POST" action="{{ route('password.2fa.verify') }}" x-show="method === '2fa'" x-cloak x-transition>
                    @csrf

                    <p class="text-sm text-gray-600 dark:text-gray-400 mb-5">
                        Enter your email and your authenticator code (or a recovery code) to verify your identity.
                    </p>

                    <div class="space-y-4">
                        <div>
                            <label for="email_2fa" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">
                                Email Address
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                    <svg class="w-5 h-5 text-gray-400 dark:text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"/>
                                    </svg>
                                </div>
                                <input type="email"
                                       name="email"
                                       id="email_2fa"
                                       value="{{ old('email') }}"
                                       required
                                       placeholder="you@example.com"
                                       class="w-full pl-11 pr-4 py-3 rounded-xl border border-gray-300 dark:border-gray-600 bg-white/50 dark:bg-gray-800/50 text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors text-sm">
                            </div>
                            @error('email')
                                <p class="mt-1.5 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="code" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">
                                2FA Code or Recovery Code
                            </label>
                            <input type="text"
                                   name="code"
                                   id="code"
                                   required
                                   autocomplete="one-time-code"
                                   placeholder="000000 or recovery-code"
                                   class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-gray-600 bg-white/50 dark:bg-gray-800/50 text-gray-900 dark:text-white text-center font-mono text-lg placeholder-gray-400 dark:placeholder-gray-500 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                            @error('code')
                                <p class="mt-1.5 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="p-3 rounded-xl bg-blue-50/50 dark:bg-blue-900/10 ring-1 ring-blue-100 dark:ring-blue-800/30">
                            <p class="text-xs text-blue-600 dark:text-blue-400 flex items-start">
                                <svg class="w-4 h-4 mr-1.5 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                Enter a 6-digit code from your authenticator app, or paste one of your recovery codes.
                            </p>
                        </div>

                        <button type="submit"
                                class="w-full px-6 py-3 rounded-xl bg-gradient-to-r from-blue-500 via-blue-600 to-cyan-500 dark:from-blue-600 dark:via-blue-700 dark:to-cyan-600 text-white font-medium shadow-lg shadow-blue-500/30 hover:shadow-xl hover:shadow-blue-500/40 hover:-translate-y-0.5 transition-all duration-200 text-sm">
                            Verify & Continue
                        </button>
                    </div>
                </form>

                <!-- Back to login -->
                <div class="mt-6 text-center">
                    <a href="{{ route('login') }}" class="text-sm text-gray-500 dark:text-gray-400 hover:text-blue-600 dark:hover:text-blue-400 hover:underline transition-colors">
                        ← Back to sign in
                    </a>
                </div>
            </div>

            <!-- Footer -->
            <p class="mt-8 text-center text-xs text-gray-400 dark:text-gray-500">
                &copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
            </p>
        </div>
    </div>
</x-guest-layout>