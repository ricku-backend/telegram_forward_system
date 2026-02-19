<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center px-4 sm:px-6 lg:px-8 py-12" x-data="registerPage()">
        <div class="w-full max-w-md">
            <!-- Logo -->
            <div class="text-center mb-8">
                <div class="flex items-center justify-center mx-auto mb-4">
                    <x-site-logo size="lg" />
                </div>
                <h1 class="text-2xl font-bold bg-gradient-to-r from-blue-600 via-blue-700 to-cyan-600 dark:from-blue-400 dark:via-blue-500 dark:to-cyan-400 bg-clip-text text-transparent">
                    {{ site_name() }}
                </h1>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Create your account</p>
            </div>

            <!-- Card -->
            <div class="glass-card p-8">
                <form method="POST" action="{{ route('register') }}" class="space-y-5">
                    @csrf

                    <!-- Name -->
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Full Name</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                <svg class="w-5 h-5 text-gray-400 dark:text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                            </div>
                            <input type="text" name="name" id="name" value="{{ old('name') }}" required autofocus autocomplete="name" placeholder="John Doe"
                                   class="w-full pl-11 pr-4 py-3 rounded-xl border border-gray-300 dark:border-gray-600 bg-white/50 dark:bg-gray-800/50 text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors text-sm">
                        </div>
                        @error('name')<p class="mt-1.5 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
                    </div>

                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Email Address</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                <svg class="w-5 h-5 text-gray-400 dark:text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"/>
                                </svg>
                            </div>
                            <input type="email" name="email" id="email" value="{{ old('email') }}" required autocomplete="username" placeholder="you@example.com"
                                   class="w-full pl-11 pr-4 py-3 rounded-xl border border-gray-300 dark:border-gray-600 bg-white/50 dark:bg-gray-800/50 text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors text-sm">
                        </div>
                        @error('email')<p class="mt-1.5 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
                    </div>

                    <!-- Password -->
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Password</label>
                        <div class="relative" x-data="{ show: false }">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                <svg class="w-5 h-5 text-gray-400 dark:text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                </svg>
                            </div>
                            <input :type="show ? 'text' : 'password'" name="password" id="password" required autocomplete="new-password" placeholder="••••••••"
                                   class="w-full pl-11 pr-12 py-3 rounded-xl border border-gray-300 dark:border-gray-600 bg-white/50 dark:bg-gray-800/50 text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors text-sm">
                            <button type="button" @click="show = !show" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-gray-400 dark:text-gray-500 hover:text-gray-600 dark:hover:text-gray-400 transition-colors">
                                <svg x-show="!show" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                <svg x-show="show" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                            </button>
                        </div>
                        @error('password')<p class="mt-1.5 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
                    </div>

                    <!-- Confirm Password -->
                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Confirm Password</label>
                        <div class="relative" x-data="{ show: false }">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                <svg class="w-5 h-5 text-gray-400 dark:text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                                </svg>
                            </div>
                            <input :type="show ? 'text' : 'password'" name="password_confirmation" id="password_confirmation" required autocomplete="new-password" placeholder="••••••••"
                                   class="w-full pl-11 pr-12 py-3 rounded-xl border border-gray-300 dark:border-gray-600 bg-white/50 dark:bg-gray-800/50 text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors text-sm">
                            <button type="button" @click="show = !show" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-gray-400 dark:text-gray-500 hover:text-gray-600 dark:hover:text-gray-400 transition-colors">
                                <svg x-show="!show" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                <svg x-show="show" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                            </button>
                        </div>
                    </div>

                    <!-- Agreement Checkbox -->
                    @if(\App\Models\SiteSetting::get('legal_require_agreement', '1') === '1')
                    <div class="pt-1">
                        <label class="flex items-start space-x-3 cursor-pointer group">
                            <input type="checkbox" name="agree_terms" value="1"
                                   {{ old('agree_terms') ? 'checked' : '' }}
                                   class="mt-0.5 h-4 w-4 rounded border-gray-300 dark:border-gray-600 text-blue-600 focus:ring-blue-500 dark:bg-gray-800 dark:checked:bg-blue-600 transition-colors">
                            <span class="text-sm text-gray-600 dark:text-gray-400 leading-relaxed">
                                I agree to the
                                <button type="button" @click="openModal('terms')" class="text-blue-600 dark:text-blue-400 hover:underline font-medium">Terms & Conditions</button>
                                and
                                <button type="button" @click="openModal('privacy')" class="text-blue-600 dark:text-blue-400 hover:underline font-medium">Privacy Policy</button>
                            </span>
                        </label>
                        @error('agree_terms')
                            <p class="mt-1.5 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                    @endif

                    <!-- Submit -->
                    <button type="submit"
                            class="w-full px-6 py-3 rounded-xl bg-gradient-to-r from-blue-500 via-blue-600 to-cyan-500 dark:from-blue-600 dark:via-blue-700 dark:to-cyan-600 text-white font-medium shadow-lg shadow-blue-500/30 hover:shadow-xl hover:shadow-blue-500/40 hover:-translate-y-0.5 transition-all duration-200 text-sm">
                        Create Account
                    </button>
                </form>

                <!-- Login link -->
                <div class="mt-6 text-center">
                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        Already have an account?
                        <a href="{{ route('login') }}" class="text-blue-600 dark:text-blue-400 hover:text-blue-700 dark:hover:text-blue-300 font-medium hover:underline transition-colors">Sign in</a>
                    </p>
                </div>
            </div>

            <!-- Footer -->
            <div class="mt-8 text-center space-y-2">
                <div class="flex items-center justify-center space-x-3 text-xs text-gray-400 dark:text-gray-500">
                    <button type="button" @click="openModal('terms')" class="hover:text-blue-600 dark:hover:text-blue-400 transition-colors">Terms</button>
                    <span>·</span>
                    <button type="button" @click="openModal('privacy')" class="hover:text-blue-600 dark:hover:text-blue-400 transition-colors">Privacy</button>
                </div>
                <p class="text-xs text-gray-400 dark:text-gray-500">
                    &copy; {{ date('Y') }} {{ site_name() }}. All rights reserved.
                </p>
            </div>
        </div>

        <!-- ═══════════════════════ LEGAL MODAL ═══════════════════════ -->
        <div x-show="showModal" x-cloak
             class="fixed inset-0 z-[100] overflow-y-auto"
             x-transition:enter="ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0">

            <!-- Backdrop -->
            <div class="fixed inset-0 bg-black/60 backdrop-blur-sm" @click="closeModal()"></div>

            <!-- Modal Content -->
            <div class="relative min-h-screen flex items-center justify-center p-4 sm:p-6">
                <div class="relative w-full max-w-2xl max-h-[80vh] flex flex-col rounded-2xl overflow-hidden shadow-2xl shadow-black/30 bg-white dark:bg-gray-800 ring-1 ring-gray-200/50 dark:ring-gray-700/50"
                     x-show="showModal"
                     x-transition:enter="ease-out duration-300"
                     x-transition:enter-start="opacity-0 scale-95 translate-y-4"
                     x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                     x-transition:leave="ease-in duration-200"
                     x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                     x-transition:leave-end="opacity-0 scale-95 translate-y-4"
                     @click.away="closeModal()">

                    <!-- Modal Header -->
                    <div class="flex-shrink-0 border-b border-gray-200 dark:border-gray-700 px-6 py-4 bg-gray-50 dark:bg-gray-800">
                        <div class="flex items-center justify-between mb-3">
                            <div class="flex items-center space-x-3">
                                <div class="w-9 h-9 rounded-xl flex items-center justify-center"
                                     :class="modalType === 'terms' ? 'bg-blue-100 dark:bg-blue-500/20' : 'bg-green-100 dark:bg-green-500/20'">
                                    <template x-if="modalType === 'terms'">
                                        <svg class="w-4.5 h-4.5 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                        </svg>
                                    </template>
                                    <template x-if="modalType === 'privacy'">
                                        <svg class="w-4.5 h-4.5 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                                        </svg>
                                    </template>
                                </div>
                                <div>
                                    <h2 class="text-base font-bold text-gray-900 dark:text-white" x-text="modalTitle"></h2>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">Please read carefully before continuing</p>
                                </div>
                            </div>
                            <button @click="closeModal()" class="p-2 rounded-lg text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>

                        <!-- Tab Switcher -->
                        <div class="flex p-1 bg-gray-200/70 dark:bg-gray-700 rounded-xl space-x-1">
                            <button type="button" @click="switchTab('terms')"
                                    :class="modalType === 'terms' ? 'bg-white dark:bg-gray-600 shadow-sm text-gray-900 dark:text-white' : 'text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300'"
                                    class="flex-1 flex items-center justify-center space-x-1.5 px-3 py-2 rounded-lg text-xs font-medium transition-all duration-200">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                <span>Terms & Conditions</span>
                            </button>
                            <button type="button" @click="switchTab('privacy')"
                                    :class="modalType === 'privacy' ? 'bg-white dark:bg-gray-600 shadow-sm text-gray-900 dark:text-white' : 'text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300'"
                                    class="flex-1 flex items-center justify-center space-x-1.5 px-3 py-2 rounded-lg text-xs font-medium transition-all duration-200">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                <span>Privacy Policy</span>
                            </button>
                        </div>
                    </div>

                    <!-- Modal Body (scrollable) -->
                    <div class="flex-1 overflow-y-auto px-6 py-6 bg-white dark:bg-gray-800 legal-content">
                        <!-- Terms Content -->
                        <div x-show="modalType === 'terms'">
                            <div class="legal-prose">
                                {!! \App\Models\SiteSetting::get('legal_terms_content', app(\App\Http\Controllers\LegalPageController::class)->getDefaultTerms()) !!}
                            </div>
                        </div>

                        <!-- Privacy Content -->
                        <div x-show="modalType === 'privacy'">
                            <div class="legal-prose">
                                {!! \App\Models\SiteSetting::get('legal_privacy_content', app(\App\Http\Controllers\LegalPageController::class)->getDefaultPrivacy()) !!}
                            </div>
                        </div>
                    </div>

                    <!-- Modal Footer -->
                    <div class="flex-shrink-0 border-t border-gray-200 dark:border-gray-700 px-6 py-3.5 bg-gray-50 dark:bg-gray-800">
                        <div class="flex items-center justify-between">
                            <p class="text-xs text-gray-400 dark:text-gray-500">
                                Last updated: <span x-text="modalType === 'terms' ? '{{ \App\Models\SiteSetting::get('legal_terms_updated_at', now()->format('Y-m-d')) }}' : '{{ \App\Models\SiteSetting::get('legal_privacy_updated_at', now()->format('Y-m-d')) }}'"></span>
                            </p>
                            <button type="button" @click="closeModal()"
                                    class="inline-flex items-center px-4 py-2 rounded-xl bg-gradient-to-r from-blue-500 to-cyan-500 text-white font-medium text-sm shadow-lg shadow-blue-500/25 hover:shadow-xl hover:-translate-y-0.5 transition-all duration-200">
                                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                I've Read This
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        /* Explicit styling for legal content — works in both light and dark mode without prose plugin */
        .legal-prose h2 {
            font-size: 0.95rem;
            font-weight: 700;
            margin-top: 1.5rem;
            margin-bottom: 0.75rem;
            padding-bottom: 0.5rem;
            border-bottom: 1px solid rgba(156, 163, 175, 0.2);
            color: #111827;
        }
        .dark .legal-prose h2 {
            color: #f3f4f6;
            border-bottom-color: rgba(107, 114, 128, 0.3);
        }
        .legal-prose h2:first-child {
            margin-top: 0;
        }
        .legal-prose h3 {
            font-size: 0.875rem;
            font-weight: 600;
            margin-top: 1.25rem;
            margin-bottom: 0.5rem;
            color: #1f2937;
        }
        .dark .legal-prose h3 {
            color: #e5e7eb;
        }
        .legal-prose p {
            font-size: 0.8125rem;
            line-height: 1.75;
            margin-bottom: 0.75rem;
            color: #4b5563;
        }
        .dark .legal-prose p {
            color: #d1d5db;
        }
        .legal-prose ul, .legal-prose ol {
            margin: 0.5rem 0 0.75rem 1.25rem;
            font-size: 0.8125rem;
            line-height: 1.75;
            color: #4b5563;
        }
        .dark .legal-prose ul, .dark .legal-prose ol {
            color: #d1d5db;
        }
        .legal-prose ul { list-style: disc; }
        .legal-prose ol { list-style: decimal; }
        .legal-prose li { margin-bottom: 0.25rem; }
        .legal-prose strong {
            font-weight: 600;
            color: #111827;
        }
        .dark .legal-prose strong {
            color: #f9fafb;
        }
        .legal-prose a {
            color: #2563eb;
            text-decoration: none;
        }
        .legal-prose a:hover {
            text-decoration: underline;
        }
        .dark .legal-prose a {
            color: #60a5fa;
        }
    </style>

    <script>
    function registerPage() {
        return {
            showModal: false,
            modalType: 'terms',
            modalTitle: 'Terms & Conditions',

            openModal(type) {
                this.modalType = type;
                this.modalTitle = type === 'terms' ? 'Terms & Conditions' : 'Privacy Policy';
                this.showModal = true;
                document.body.style.overflow = 'hidden';
            },

            switchTab(type) {
                this.modalType = type;
                this.modalTitle = type === 'terms' ? 'Terms & Conditions' : 'Privacy Policy';
            },

            closeModal() {
                this.showModal = false;
                document.body.style.overflow = '';
            }
        }
    }
    </script>
</x-guest-layout>