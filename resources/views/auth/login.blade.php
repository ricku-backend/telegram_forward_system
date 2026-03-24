<!DOCTYPE html>
<x-guest-layout>
    @php
        $turnstileEnabled = settings('turnstile_enabled', false) && filled(settings('turnstile_site_key', ''));
        $googleEnabled = settings('google_login_enabled', false) && filled(settings('google_client_id', '')) && filled(settings('google_client_secret', ''));
        $facebookEnabled = settings('facebook_login_enabled', false) && filled(settings('facebook_client_id', '')) && filled(settings('facebook_client_secret', ''));
        $twitterEnabled = settings('twitter_login_enabled', false) && filled(settings('twitter_client_id', '')) && filled(settings('twitter_client_secret', ''));
        $telegramEnabled = settings('telegram_login_enabled', false) && filled(settings('telegram_bot_token', '')) && filled(settings('telegram_bot_username', ''));
        $anySocialEnabled = $googleEnabled || $facebookEnabled || $twitterEnabled || $telegramEnabled;
    @endphp

    @if($turnstileEnabled)
        @push('head')
            <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
        @endpush
    @endif

    <div class="min-h-screen flex items-center justify-center px-4 sm:px-6 lg:px-8">
        <div class="w-full max-w-md">
            <!-- Logo -->
            <div class="text-center mb-8">
                <div class="flex items-center justify-center mx-auto mb-4">
                    <x-site-logo size="lg" />
                </div>
                <h1 class="text-2xl font-bold bg-gradient-to-r from-blue-600 via-blue-700 to-cyan-600 dark:from-blue-400 dark:via-blue-500 dark:to-cyan-400 bg-clip-text text-transparent">
                    {{ site_name() }}
                </h1>
                <p class="mt-1 text-sm text-gray-400 dark:text-gray-400">Sign in to your account</p>
            </div>

            <!-- Card -->
            <div class="glass-card p-8">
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

                <form method="POST" action="{{ route('login') }}" class="space-y-5">
                    @csrf

                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-300 mb-1.5">Email Address</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                <svg class="w-5 h-5 text-gray-400 dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"/>
                                </svg>
                            </div>
                            <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="you@example.com"
                                   class="w-full pl-11 pr-4 py-3 rounded-xl border border-white/10 dark:border-white/10 bg-white/5 dark:bg-white/5 text-white placeholder-gray-400 dark:placeholder-gray-500 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors text-sm">
                        </div>
                        @error('email')
                            <p class="mt-1.5 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="password" class="block text-sm font-medium text-gray-300">Password</label>
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="text-xs text-blue-600 dark:text-blue-400 hover:text-blue-700 dark:hover:text-blue-300 hover:underline transition-colors">Forgot password?</a>
                            @endif
                        </div>
                        <div class="relative" x-data="{ show: false }">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                <svg class="w-5 h-5 text-gray-400 dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                </svg>
                            </div>
                            <input :type="show ? 'text' : 'password'" name="password" id="password" required autocomplete="current-password" placeholder="••••••••"
                                   class="w-full pl-11 pr-12 py-3 rounded-xl border border-white/10 dark:border-white/10 bg-white/5 dark:bg-white/5 text-white placeholder-gray-400 dark:placeholder-gray-500 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors text-sm">
                            <button type="button" @click="show = !show" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-gray-400 dark:text-gray-400 hover:text-gray-300 dark:hover:text-gray-400 transition-colors">
                                <svg x-show="!show" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                <svg x-show="show" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                            </button>
                        </div>
                        @error('password')
                            <p class="mt-1.5 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center">
                        <input id="remember_me" type="checkbox" name="remember" class="w-4 h-4 rounded border-white/10 dark:border-white/10 text-blue-600 focus:ring-blue-500 bg-white/50 dark:bg-white/5 transition-colors">
                        <label for="remember_me" class="ml-2.5 text-sm text-gray-300 dark:text-gray-400">Remember me</label>
                    </div>

                    @if($turnstileEnabled)
                        <div>
                            <div class="cf-turnstile" data-sitekey="{{ settings('turnstile_site_key', '') }}" data-theme="auto"></div>
                        </div>
                    @endif

                    @error('captcha')
                        <p class="text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror

                    <button type="submit" class="w-full px-6 py-3 rounded-xl bg-gradient-to-r from-blue-500 via-blue-600 to-cyan-500 dark:from-blue-600 dark:via-blue-700 dark:to-cyan-600 text-white font-medium shadow-lg shadow-blue-500/30 hover:shadow-xl hover:shadow-blue-500/40 hover:-translate-y-0.5 transition-all duration-200 text-sm">
                        Sign In
                    </button>
                </form>

                @if($anySocialEnabled)
                    <div class="mt-6">
                        <div class="relative">
                            <div class="absolute inset-0 flex items-center">
                                <div class="w-full border-t border-white/10 dark:dark:border-white/12"></div>
                            </div>
                            <div class="relative flex justify-center text-xs uppercase tracking-wider">
                                <span class="px-2 bg-white/5 dark:bg-gray-900/40 text-gray-400 dark:text-gray-400">OR</span>
                            </div>
                        </div>

                        <div class="mt-4 space-y-2.5">
                            @if($googleEnabled)
                                <a href="{{ route('auth.social.redirect', ['provider' => 'google']) }}" class="w-full flex items-center justify-center gap-3 px-4 py-2.5 rounded-xl bg-white/70 dark:bg-white/10 border border-white/10 dark:border-white/20 hover:bg-white/5 dark:hover:bg-white/20 transition-all">
                                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor"><path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/><path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/><path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/><path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/></svg>
                                    <span class="text-sm text-gray-300 dark:text-gray-200">Continue with Google</span>
                                </a>
                            @endif

                            @if($facebookEnabled)
                                <a href="{{ route('auth.social.redirect', ['provider' => 'facebook']) }}" class="w-full flex items-center justify-center gap-3 px-4 py-2.5 rounded-xl bg-white/70 dark:bg-white/10 border border-white/10 dark:border-white/20 hover:bg-white/5 dark:hover:bg-white/20 transition-all">
                                    <svg class="w-5 h-5 text-[#1877F2]" viewBox="0 0 24 24" fill="currentColor"><path d="M24 12.073c0-6.627-5.373-12-12-12S0 5.446 0 12.073c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                                    <span class="text-sm text-gray-300 dark:text-gray-200">Continue with Facebook</span>
                                </a>
                            @endif

                            @if($twitterEnabled)
                                <a href="{{ route('auth.social.redirect', ['provider' => 'twitter']) }}" class="w-full flex items-center justify-center gap-3 px-4 py-2.5 rounded-xl bg-white/70 dark:bg-white/10 border border-white/10 dark:border-white/20 hover:bg-white/5 dark:hover:bg-white/20 transition-all">
                                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                                    <span class="text-sm text-gray-300 dark:text-gray-200">Continue with X</span>
                                </a>
                            @endif

                            @if($telegramEnabled)
                                <div class="pt-1 text-center">
                                    <script async src="https://telegram.org/js/telegram-widget.js?22"
                                        data-telegram-login="{{ settings('telegram_bot_username', '') }}"
                                        data-size="large"
                                        data-auth-url="{{ route('auth.telegram.callback') }}"
                                        data-request-access="write"></script>
                                </div>
                            @endif
                        </div>
                    </div>
                @endif

                @if (Route::has('register'))
                <div class="mt-6 text-center">
                    <p class="text-sm text-gray-400 dark:text-gray-400">
                        Don't have an account?
                        <a href="{{ route('register') }}" class="text-blue-600 dark:text-blue-400 hover:text-blue-700 dark:hover:text-blue-300 font-medium hover:underline transition-colors">Create one</a>
                    </p>
                </div>
                @endif
            </div>

            <p class="mt-8 text-center text-xs text-gray-400 dark:text-gray-400">
                &copy; {{ date('Y') }} {{ site_name() }}. All rights reserved.
            </p>
        </div>
    </div>
</x-guest-layout>