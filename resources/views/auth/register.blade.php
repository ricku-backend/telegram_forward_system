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

    <div class="min-h-screen flex items-center justify-center px-4 sm:px-6 lg:px-8 py-12" x-data="registerPage()">
        <div class="w-full transition-all duration-500" :class="step === 2 ? 'max-w-6xl' : 'max-w-2xl'">

            <div class="text-center mb-8">
                <div class="flex items-center justify-center mx-auto mb-4">
                    <x-site-logo size="lg" />
                </div>
                <h1 class="text-2xl font-bold bg-gradient-to-r from-blue-500 via-blue-600 to-cyan-500 dark:from-blue-400 dark:via-blue-500 dark:to-cyan-400 bg-clip-text text-transparent">
                    {{ site_name() }}
                </h1>
                <p class="mt-1 text-sm text-gray-400 dark:text-white/50" x-text="step === 1 ? 'Create your account' : 'Choose your plan'"></p>
            </div>

            <div x-show="step === 1" x-cloak x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0">
                <div class="relative overflow-hidden rounded-3xl border border-white/10 dark:border-white/10 bg-white/5 dark:bg-white/5 backdrop-blur-xl p-8 sm:p-10 shadow-xl dark:shadow-none">

                    {{-- Validation Errors --}}
                    @if($errors->any())
                    <div class="mb-6 p-4 rounded-xl bg-red-50 dark:bg-red-500/10 border border-red-200 dark:border-red-500/20">
                        <ul class="text-sm text-red-600 dark:text-red-400 space-y-1">
                            @foreach($errors->all() as $error)
                                <li class="flex items-start"><svg class="w-4 h-4 mr-2 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    <form method="POST" action="{{ route('register') }}" class="space-y-6" id="registerForm">
                        @csrf
                        <input type="hidden" name="plan_id" :value="selectedPlan">
                        <input type="hidden" name="billing_months" :value="selectedCycle">

                        <div>
                            <label class="block text-sm font-semibold text-gray-300 dark:text-white/70 mb-3">I'm registering as</label>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <label @click="accountType = 'user'"
                                    :class="accountType === 'user'
                                        ? 'ring-2 ring-blue-500 bg-blue-50 dark:bg-blue-500/10 border-blue-200 dark:border-blue-500/30'
                                        : 'border-white/10 dark:border-white/10 bg-white/50 dark:bg-white/5 hover:bg-white/5 dark:hover:bg-white/10'"
                                    class="relative rounded-2xl p-5 cursor-pointer transition-all duration-200 text-center border">
                                    <input type="radio" name="account_type" value="user" x-model="accountType" class="sr-only">
                                    <svg class="w-8 h-8 mx-auto mb-3" :class="accountType === 'user' ? 'text-blue-500' : 'text-gray-400 dark:text-white/60'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                    <span class="text-sm font-bold" :class="accountType === 'user' ? 'text-white' : 'text-gray-300 dark:text-white'">Individual User</span>
                                    <p class="text-xs mt-1" :class="accountType === 'user' ? 'text-gray-300 dark:text-white/60' : 'text-gray-400 dark:text-white/40'">Join an existing company</p>
                                </label>
                                <label @click="accountType = 'company_admin'"
                                    :class="accountType === 'company_admin'
                                        ? 'ring-2 ring-blue-500 bg-blue-50 dark:bg-blue-500/10 border-blue-200 dark:border-blue-500/30'
                                        : 'border-white/10 dark:border-white/10 bg-white/50 dark:bg-white/5 hover:bg-white/5 dark:hover:bg-white/10'"
                                    class="relative rounded-2xl p-5 cursor-pointer transition-all duration-200 text-center border">
                                    <input type="radio" name="account_type" value="company_admin" x-model="accountType" class="sr-only">
                                    <svg class="w-8 h-8 mx-auto mb-3" :class="accountType === 'company_admin' ? 'text-blue-500' : 'text-gray-400 dark:text-white/60'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                    <span class="text-sm font-bold" :class="accountType === 'company_admin' ? 'text-white' : 'text-gray-300 dark:text-white'">Company Admin</span>
                                    <p class="text-xs mt-1" :class="accountType === 'company_admin' ? 'text-gray-300 dark:text-white/60' : 'text-gray-400 dark:text-white/40'">Create & manage a company</p>
                                </label>
                            </div>
                            @error('account_type')<p class="mt-1.5 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
                        </div>

                        <div x-show="accountType === 'company_admin'" x-transition x-cloak>
                            <label for="company_name" class="block text-sm font-semibold text-gray-300 dark:text-white/70 mb-1.5">Company Name</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                    <svg class="w-5 h-5 text-gray-400 dark:text-white/30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                </div>
                                <input type="text" name="company_name" id="company_name" value="{{ old('company_name') }}" placeholder="Acme Corporation"
                                       class="w-full pl-11 pr-4 py-3.5 rounded-xl border border-white/10 dark:border-white/10 bg-white/50 dark:bg-white/5 text-white placeholder-gray-400 dark:placeholder-white/30 focus:ring-2 focus:ring-blue-500 focus:border-blue-500/50 transition-all text-sm backdrop-blur-sm">
                            </div>
                            @error('company_name')<p class="mt-1.5 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label for="name" class="block text-sm font-semibold text-gray-300 dark:text-white/70 mb-1.5">Full Name</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                    <svg class="w-5 h-5 text-gray-400 dark:text-white/30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                </div>
                                <input type="text" name="name" id="name" value="{{ old('name') }}" required autofocus autocomplete="name" placeholder="John Doe"
                                       class="w-full pl-11 pr-4 py-3.5 rounded-xl border border-white/10 dark:border-white/10 bg-white/50 dark:bg-white/5 text-white placeholder-gray-400 dark:placeholder-white/30 focus:ring-2 focus:ring-blue-500 focus:border-blue-500/50 transition-all text-sm backdrop-blur-sm">
                            </div>
                            @error('name')<p class="mt-1.5 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label for="email" class="block text-sm font-semibold text-gray-300 dark:text-white/70 mb-1.5">Email Address</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                    <svg class="w-5 h-5 text-gray-400 dark:text-white/30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"/></svg>
                                </div>
                                <input type="email" name="email" id="email" value="{{ old('email') }}" required autocomplete="username" placeholder="you@example.com"
                                       class="w-full pl-11 pr-4 py-3.5 rounded-xl border border-white/10 dark:border-white/10 bg-white/50 dark:bg-white/5 text-white placeholder-gray-400 dark:placeholder-white/30 focus:ring-2 focus:ring-blue-500 focus:border-blue-500/50 transition-all text-sm backdrop-blur-sm">
                            </div>
                            @error('email')<p class="mt-1.5 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                            <div>
                                <label for="password" class="block text-sm font-semibold text-gray-300 dark:text-white/70 mb-1.5">Password</label>
                                <div class="relative" x-data="{ show: false }">
                                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                        <svg class="w-5 h-5 text-gray-400 dark:text-white/30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                                    </div>
                                    <input :type="show ? 'text' : 'password'" name="password" id="password" required autocomplete="new-password" placeholder="••••••••"
                                           class="w-full pl-11 pr-12 py-3.5 rounded-xl border border-white/10 dark:border-white/10 bg-white/50 dark:bg-white/5 text-white placeholder-gray-400 dark:placeholder-white/30 focus:ring-2 focus:ring-blue-500 focus:border-blue-500/50 transition-all text-sm backdrop-blur-sm">
                                    <button type="button" @click="show = !show" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-gray-400 dark:text-white/30 hover:text-gray-300 dark:hover:text-white/60 transition-colors">
                                        <svg x-show="!show" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                        <svg x-show="show" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                                    </button>
                                </div>
                                @error('password')<p class="mt-1.5 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
                            </div>

                            <div>
                                <label for="password_confirmation" class="block text-sm font-semibold text-gray-300 dark:text-white/70 mb-1.5">Confirm Password</label>
                                <div class="relative" x-data="{ show: false }">
                                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                        <svg class="w-5 h-5 text-gray-400 dark:text-white/30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                    </div>
                                    <input :type="show ? 'text' : 'password'" name="password_confirmation" id="password_confirmation" required autocomplete="new-password" placeholder="••••••••"
                                           class="w-full pl-11 pr-12 py-3.5 rounded-xl border border-white/10 dark:border-white/10 bg-white/50 dark:bg-white/5 text-white placeholder-gray-400 dark:placeholder-white/30 focus:ring-2 focus:ring-blue-500 focus:border-blue-500/50 transition-all text-sm backdrop-blur-sm">
                                    <button type="button" @click="show = !show" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-gray-400 dark:text-white/30 hover:text-gray-300 dark:hover:text-white/60 transition-colors">
                                        <svg x-show="!show" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                        <svg x-show="show" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                                    </button>
                                </div>
                            </div>
                        </div>

                        @if(\App\Models\SiteSetting::get('legal_require_agreement', '1') === '1')
                        <div class="pt-2">
                            <label class="flex items-start space-x-3 cursor-pointer group">
                                <input type="checkbox" name="agree_terms" value="1"
                                       {{ old('agree_terms') ? 'checked' : '' }}
                                       class="mt-1 h-4 w-4 rounded border-white/15 dark:border-white/20 text-blue-600 focus:ring-blue-500 bg-white/50 dark:bg-white/10 transition-colors">
                                <span class="text-sm text-gray-300 dark:text-white/60 leading-relaxed">
                                    I agree to the
                                    <button type="button" @click="openModal('terms')" class="text-blue-600 dark:text-blue-400 hover:text-blue-700 dark:hover:text-blue-300 hover:underline font-bold">Terms & Conditions</button>
                                    and
                                    <button type="button" @click="openModal('privacy')" class="text-blue-600 dark:text-blue-400 hover:text-blue-700 dark:hover:text-blue-300 hover:underline font-bold">Privacy Policy</button>
                                </span>
                            </label>
                            @error('agree_terms')
                                <p class="mt-1.5 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>
                        @endif

                        @if($turnstileEnabled)
                        <div>
                            <div class="cf-turnstile" data-sitekey="{{ settings('turnstile_site_key', '') }}" data-theme="auto"></div>
                            @error('captcha')
                                <p class="mt-1.5 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>
                        @endif

                        <div class="pt-4">
                            <template x-if="accountType === 'company_admin'">
                                <button type="button" @click="step = 2"
                                        class="w-full px-6 py-4 rounded-xl bg-gradient-to-r from-blue-500 via-blue-600 to-cyan-500 text-white font-bold shadow-lg shadow-blue-500/25 hover:shadow-xl hover:-translate-y-0.5 transition-all duration-200 text-base">
                                    Continue — Choose Plan →
                                </button>
                            </template>
                            <template x-if="accountType === 'user'">
                                <button type="submit"
                                        class="w-full px-6 py-4 rounded-xl bg-gradient-to-r from-blue-500 via-blue-600 to-cyan-500 text-white font-bold shadow-lg shadow-blue-500/25 hover:shadow-xl hover:-translate-y-0.5 transition-all duration-200 text-base">
                                    Create Account
                                </button>
                            </template>
                        </div>
                    </form>

                    @if($anySocialEnabled)
                    <div class="mt-7">
                        <div class="relative">
                            <div class="absolute inset-0 flex items-center">
                                <div class="w-full border-t border-white/10 dark:border-white/10"></div>
                            </div>
                            <div class="relative flex justify-center text-xs uppercase tracking-wider">
                                <span class="px-3 bg-white/5 dark:bg-white/5 text-gray-400 dark:text-white/40">or sign up with</span>
                            </div>
                        </div>

                        <div class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                            @if($googleEnabled)
                            <a href="{{ route('auth.social.redirect', ['provider' => 'google']) }}" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl border border-white/10 dark:border-white/15 bg-white/70 dark:bg-white/10 text-sm text-gray-300 dark:text-gray-200 hover:bg-white/5 dark:hover:bg-white/20 transition-colors">
                                <span class="font-semibold">Google</span>
                            </a>
                            @endif

                            @if($facebookEnabled)
                            <a href="{{ route('auth.social.redirect', ['provider' => 'facebook']) }}" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl border border-white/10 dark:border-white/15 bg-white/70 dark:bg-white/10 text-sm text-gray-300 dark:text-gray-200 hover:bg-white/5 dark:hover:bg-white/20 transition-colors">
                                <span class="font-semibold">Facebook</span>
                            </a>
                            @endif

                            @if($twitterEnabled)
                            <a href="{{ route('auth.social.redirect', ['provider' => 'twitter']) }}" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl border border-white/10 dark:border-white/15 bg-white/70 dark:bg-white/10 text-sm text-gray-300 dark:text-gray-200 hover:bg-white/5 dark:hover:bg-white/20 transition-colors">
                                <span class="font-semibold">X (Twitter)</span>
                            </a>
                            @endif

                            @if($telegramEnabled)
                            <a href="{{ route('login') }}" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl border border-white/10 dark:border-white/15 bg-white/70 dark:bg-white/10 text-sm text-gray-300 dark:text-gray-200 hover:bg-white/5 dark:hover:bg-white/20 transition-colors">
                                <span class="font-semibold">Telegram (from login page)</span>
                            </a>
                            @endif
                        </div>

                        <p class="mt-2 text-center text-xs text-gray-400 dark:text-white/40">If provider data is incomplete, we will ask you to complete profile details after social sign in.</p>
                    </div>
                    @endif

                    <div class="mt-8 text-center">
                        <p class="text-sm text-gray-400 dark:text-white/50">
                            Already have an account?
                            <a href="{{ route('login') }}" class="text-blue-600 dark:text-blue-400 hover:text-blue-700 dark:hover:text-blue-300 font-bold hover:underline transition-colors">Sign in</a>
                        </p>
                    </div>
                </div>
            </div>

            <div x-show="step === 2" x-cloak x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0">
                <div class="relative overflow-hidden rounded-3xl border border-white/10 dark:border-white/10 bg-white/5 dark:bg-white/5 backdrop-blur-xl p-6 sm:p-10 shadow-xl dark:shadow-none">

                    {{-- Back button --}}
                    <button @click="step = 1" type="button" class="inline-flex items-center text-sm font-semibold text-gray-400 dark:text-white/50 hover:text-blue-600 dark:hover:text-blue-400 mb-6 transition-colors">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                        Back to Account Details
                    </button>

                    <div class="text-center mb-8">
                        <h2 class="text-2xl font-bold text-white">Select a Plan</h2>
                        <p class="text-sm text-gray-400 dark:text-white/50 mt-1.5">You can change your plan anytime after registration.</p>
                    </div>

                    {{-- Billing Cycle Toggle --}}
                    <div class="flex justify-center mb-10">
                        <div class="inline-flex items-center p-1.5 border rounded-full bg-white/50 dark:bg-white/5 backdrop-blur-md border-white/10 dark:border-white/10 shadow-sm">
                            <template x-for="cycle in cycles" :key="cycle.months">
                                <button type="button"
                                        @click="selectedCycle = cycle.months"
                                        :class="selectedCycle === cycle.months
                                            ? 'bg-white/5 dark:bg-white/20 text-white shadow-sm'
                                            : 'text-gray-400 dark:text-white/50 hover:text-gray-200 dark:hover:text-white hover:bg-white/50 dark:hover:bg-white/5'"
                                        class="relative px-5 py-2 text-sm font-semibold transition-all duration-300 rounded-full">
                                    <span x-text="cycle.label"></span>
                                    <span x-show="cycle.months === 12" class="ml-1 text-[10px] font-extrabold text-green-500 dark:text-green-400 absolute -top-1.5 right-0.5">SAVE</span>
                                </button>
                            </template>
                        </div>
                    </div>

                    {{-- Plan Cards --}}
                    <div class="grid grid-cols-1 md:grid-cols-{{ min(count($plans ?? []), 3) }} gap-6 mb-8">
                        @foreach($plans as $plan)
                        @php
                            $planFeatures = $plan->features ?? [];
                            $availablePrices = $plan->getAvailablePrices();
                            $registry = [];
                            foreach (\App\Services\FeatureRegistry::all() as $group => $groupFeatures) {
                                foreach ($groupFeatures as $featureKey => $featureMeta) {
                                    $registry[$featureKey] = $featureMeta;
                                }
                            }
                        @endphp
                        <div @click="selectedPlan = {{ $plan->id }}"
                             :class="selectedPlan == {{ $plan->id }}
                                 ? 'ring-2 ring-blue-500 bg-blue-50 dark:bg-blue-500/10 border-blue-200 dark:border-blue-500/30 transform scale-[1.02]'
                                 : 'border-white/10 dark:border-white/10 bg-white/50 dark:bg-white/5 hover:bg-white/5 dark:hover:bg-white/10'"
                             class="relative rounded-2xl p-6 sm:p-8 cursor-pointer transition-all duration-300 border shadow-sm dark:shadow-none">

                            {{-- Selected checkmark --}}
                            <div x-show="selectedPlan == {{ $plan->id }}" class="absolute top-4 right-4">
                                <svg class="w-6 h-6 text-blue-500 dark:text-blue-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                            </div>

                            @if($plan->is_popular ?? false)
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-gradient-to-r from-blue-500 to-cyan-500 text-white mb-3">⭐ Popular</span>
                            @endif

                            <h3 class="text-lg font-extrabold text-white">{{ $plan->name }}</h3>

                            {{-- Dynamic price based on cycle --}}
                            @if($plan->isFree())
                                <div class="flex items-baseline mt-2 mb-4">
                                    <span class="text-3xl font-black text-white">Free</span>
                                </div>
                            @else
                                @foreach($availablePrices as $months => $totalPrice)
                                <div x-show="selectedCycle == {{ $months }}" x-cloak class="flex items-baseline mt-2 mb-4 gap-2">
                                    <span class="text-3xl font-black text-white">{{ $plan->formatPrice($totalPrice) }}</span>
                                    <span class="text-sm font-medium text-gray-400 dark:text-white/50">/{{ \App\Models\SubscriptionPlan::billingCycleShort((int) $months) }}</span>
                                    @if((int) $months > 1)
                                        @php $savings = $plan->getSavingsPercent((int) $months); @endphp
                                        @if($savings > 0)
                                        <span class="text-[11px] font-bold text-green-600 dark:text-green-400 bg-green-100 dark:bg-green-500/15 px-2 py-0.5 rounded-full border border-green-200 dark:border-green-500/20">-{{ $savings }}%</span>
                                        @endif
                                    @endif
                                </div>
                                @endforeach

                                @foreach([1, 3, 6, 12] as $m)
                                    @if(!isset($availablePrices[(string) $m]))
                                    <div x-show="selectedCycle == {{ $m }}" x-cloak class="mt-2 mb-4">
                                        <span class="text-sm font-medium text-gray-400 dark:text-white/30">N/A this cycle</span>
                                    </div>
                                    @endif
                                @endforeach
                            @endif

                            @if($plan->description)
                            <p class="text-sm text-gray-300 dark:text-white/60 mb-5 leading-relaxed">{{ $plan->description }}</p>
                            @endif

                            {{-- Features (top 5) --}}
                            <ul class="space-y-2.5">
                                @php $shown = 0; @endphp
                                @foreach($registry as $key => $meta)
                                    @if($shown >= 5) @break @endif
                                    @php $value = $planFeatures[$key] ?? $meta['default']; @endphp
                                    @if($meta['type'] === 'boolean' && $value)
                                        <li class="flex items-center text-sm text-gray-300 dark:text-white/70">
                                            <svg class="w-4 h-4 text-green-500 dark:text-green-400 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                            {{ $meta['label'] }}
                                        </li>
                                        @php $shown++; @endphp
                                    @elseif($meta['type'] === 'limit')
                                        <li class="flex items-center text-sm text-gray-300 dark:text-white/70">
                                            <svg class="w-4 h-4 text-green-500 dark:text-green-400 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                            {{ $meta['label'] }}: <strong class="ml-1 text-white/90">{{ $value == -1 ? '∞' : $value }}</strong>
                                        </li>
                                        @php $shown++; @endphp
                                    @endif
                                @endforeach
                            </ul>
                        </div>
                        @endforeach
                    </div>

                    {{-- Submit with plan --}}
                    <button type="submit" form="registerForm"
                            :disabled="selectedPlan && !isPlanAvailable(selectedPlan)"
                            :class="selectedPlan && !isPlanAvailable(selectedPlan) ? 'opacity-50 cursor-not-allowed' : 'hover:shadow-xl hover:-translate-y-0.5'"
                            class="w-full px-6 py-4 rounded-xl bg-gradient-to-r from-blue-500 via-blue-600 to-cyan-500 text-white font-bold shadow-lg shadow-blue-500/25 transition-all duration-200 text-base">
                        Create Account with <span x-text="planName"></span> →
                    </button>

                    <div class="mt-6 text-center">
                        <button type="submit" form="registerForm" @click="selectedPlan = null" class="text-sm font-semibold text-gray-400 dark:text-white/40 hover:text-gray-300 dark:hover:text-blue-400 transition-colors">
                            Skip — I'll choose later
                        </button>
                    </div>
                </div>
            </div>

            <div class="mt-10 text-center space-y-3">
                <div class="flex items-center justify-center space-x-4 text-sm font-medium text-gray-400 dark:text-white/40">
                    <button type="button" @click="openModal('terms')" class="hover:text-gray-200 dark:hover:text-white transition-colors">Terms</button>
                    <span>·</span>
                    <button type="button" @click="openModal('privacy')" class="hover:text-gray-200 dark:hover:text-white transition-colors">Privacy</button>
                </div>
                <p class="text-xs text-gray-400 dark:text-white/30">
                    &copy; {{ date('Y') }} {{ site_name() }}. All rights reserved.
                </p>
            </div>
        </div>

        <div x-show="showModal" x-cloak
             class="fixed inset-0 z-[100] overflow-y-auto"
             x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
             x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
            <div class="fixed inset-0 bg-gray-900/40 dark:bg-black/60 backdrop-blur-sm" @click="closeModal()"></div>
            <div class="relative min-h-screen flex items-center justify-center p-4 sm:p-6">
                <div class="relative w-full max-w-2xl max-h-[80vh] flex flex-col rounded-3xl overflow-hidden shadow-2xl dark:shadow-black/50 bg-white/5 dark:bg-gray-900 border border-white/10 dark:border-white/10"
                     x-show="showModal" x-transition @click.away="closeModal()">
                    <div class="flex-shrink-0 border-b border-gray-100 dark:border-white/10 px-6 py-5 bg-white/5 dark:bg-white/5">
                        <div class="flex items-center justify-between">
                            <h2 class="text-lg font-bold text-white" x-text="modalTitle"></h2>
                            <button @click="closeModal()" class="p-2 rounded-xl text-gray-400 dark:text-white/40 hover:text-gray-300 dark:hover:text-white hover:bg-gray-200 dark:hover:bg-white/10 transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>
                    </div>
                    <div class="flex-1 overflow-y-auto px-6 py-8 legal-content">
                        <div x-show="modalType === 'terms'"><div class="legal-prose text-gray-300 dark:text-white/70 leading-relaxed">{!! \App\Models\SiteSetting::get('legal_terms_content', app(\App\Http\Controllers\LegalPageController::class)->getDefaultTerms()) !!}</div></div>
                        <div x-show="modalType === 'privacy'"><div class="legal-prose text-gray-300 dark:text-white/70 leading-relaxed">{!! \App\Models\SiteSetting::get('legal_privacy_content', app(\App\Http\Controllers\LegalPageController::class)->getDefaultPrivacy()) !!}</div></div>
                    </div>
                    <div class="flex-shrink-0 border-t border-gray-100 dark:border-white/10 px-6 py-4 bg-white/5 dark:bg-white/5">
                        <button type="button" @click="closeModal()" class="inline-flex items-center px-5 py-2.5 rounded-xl bg-gradient-to-r from-blue-500 to-cyan-500 text-white font-bold text-sm shadow-lg shadow-blue-500/25 hover:shadow-xl hover:-translate-y-0.5 transition-all duration-200">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            I've Read This
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @php
        $plansJson = $plans->map(function ($p) {
            return [
                'id'       => $p->id,
                'name'     => $p->name,
                'isFree'   => $p->isFree(),
                'prices'   => $p->getAvailablePrices(),
                'currency' => $p->getCurrencySymbol(),
            ];
        })->values();

        // Build availability map
        $planAvailability = [];
        foreach ($plans as $p) {
            $planAvailability[$p->id] = array_map('intval', array_keys($p->getAvailablePrices()));
        }
    @endphp

    <script>
    function registerPage() {
        const plans = {!! json_encode($plansJson) !!};
        const availability = {!! json_encode($planAvailability) !!};
        const preselected = {{ $selectedPlanId ?? 'null' }};

        return {
            step: 1,
            selectedPlan: preselected || (plans.length ? plans[0].id : null),
            selectedCycle: 1,
            accountType: '{{ old("account_type", "company_admin") }}',
            showModal: false,
            modalType: 'terms',
            modalTitle: 'Terms & Conditions',

            cycles: [
                { months: 1, label: 'Monthly' },
                { months: 3, label: '3 Months' },
                { months: 6, label: '6 Months' },
                { months: 12, label: 'Yearly' },
            ],

            isPlanAvailable(planId) {
                const p = plans.find(x => x.id == planId);
                if (!p) return false;
                if (p.isFree) return true;
                const avail = availability[planId] || [1];
                return avail.includes(this.selectedCycle);
            },

            get planName() {
                const p = plans.find(x => x.id == this.selectedPlan);
                return p ? p.name : 'Free';
            },

            openModal(type) {
                this.modalType = type;
                this.modalTitle = type === 'terms' ? 'Terms & Conditions' : 'Privacy Policy';
                this.showModal = true;
                document.body.style.overflow = 'hidden';
            },
            closeModal() {
                this.showModal = false;
                document.body.style.overflow = '';
            }
        }
    }
    </script>
</x-guest-layout>