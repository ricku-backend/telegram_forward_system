    <!-- ═══════════════ Legal Documents (Terms & Privacy) ═══════════════ -->
    <section class="glass-card overflow-hidden" x-data="{ activeTab: 'terms' }">
        <div class="border-b border-blue-100/50 dark:border-blue-900/30 bg-gradient-to-r from-indigo-50/50 to-violet-50/30 dark:from-indigo-900/20 dark:to-violet-900/10 px-6 sm:px-8 py-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="flex items-center justify-center w-10 h-10 rounded-xl bg-indigo-100 dark:bg-indigo-900/50">
                        <svg class="w-5 h-5 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-base font-semibold text-gray-900 dark:text-white">Legal Documents</h3>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Edit Terms & Conditions and Privacy Policy. HTML is supported.</p>
                    </div>
                </div>
                <div class="flex items-center space-x-2">
                    <a href="{{ route('legal.terms') }}" target="_blank" class="text-xs text-indigo-600 dark:text-indigo-400 hover:underline">View Terms ↗</a>
                    <span class="text-gray-300 dark:text-gray-600">|</span>
                    <a href="{{ route('legal.privacy') }}" target="_blank" class="text-xs text-indigo-600 dark:text-indigo-400 hover:underline">View Privacy ↗</a>
                </div>
            </div>
        </div>
        <div class="p-6 sm:p-8 space-y-6">

            {{-- Require Agreement Toggle --}}
            <form method="POST" action="{{ route('settings.legal.update') }}" class="flex items-center justify-between p-4 rounded-xl bg-gray-50 dark:bg-gray-800/30 ring-1 ring-gray-200/60 dark:ring-gray-700/40">
                @csrf @method('PATCH')
                <div>
                    <p class="text-sm font-medium text-gray-900 dark:text-white">Require Agreement on Registration</p>
                    <p class="text-xs text-gray-500 dark:text-gray-400">Users must accept Terms & Privacy before creating an account.</p>
                </div>
                <div class="flex items-center space-x-3">
                    <select name="require_agreement" onchange="this.form.submit()"
                            class="rounded-lg border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-sm text-gray-900 dark:text-white focus:ring-blue-500 py-1.5 px-3">
                        <option value="1" {{ ($requireAgreement ?? '1') === '1' ? 'selected' : '' }}>Required</option>
                        <option value="0" {{ ($requireAgreement ?? '1') === '0' ? 'selected' : '' }}>Optional</option>
                    </select>
                </div>
            </form>

            {{-- Tabs --}}
            <div class="flex space-x-1 p-1 bg-gray-100 dark:bg-gray-800/50 rounded-xl">
                <button @click="activeTab = 'terms'" :class="activeTab === 'terms' ? 'bg-white dark:bg-gray-700 shadow-sm text-gray-900 dark:text-white' : 'text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300'"
                        class="flex-1 px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-200" type="button">
                    📋 Terms & Conditions
                </button>
                <button @click="activeTab = 'privacy'" :class="activeTab === 'privacy' ? 'bg-white dark:bg-gray-700 shadow-sm text-gray-900 dark:text-white' : 'text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300'"
                        class="flex-1 px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-200" type="button">
                    🔒 Privacy Policy
                </button>
            </div>

            {{-- Terms Editor --}}
            <div x-show="activeTab === 'terms'" x-transition>
                <form method="POST" action="{{ route('settings.terms.update') }}" class="space-y-4">
                    @csrf @method('PATCH')
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Terms & Conditions Content (HTML supported)</label>
                        <textarea name="terms_content" rows="18"
                                  class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-gray-600 bg-white/50 dark:bg-gray-800/50 text-gray-900 dark:text-white text-sm font-mono focus:ring-2 focus:ring-blue-500 leading-relaxed"
                                  placeholder="<h2>1. Acceptance of Terms</h2>&#10;<p>By accessing and using this service...</p>">{{ old('terms_content', $termsContent) }}</textarea>
                        @error('terms_content')<p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
                    </div>
                    <div class="flex items-center justify-between">
                        <p class="text-xs text-gray-400 dark:text-gray-500">
                            Use HTML tags: <code class="px-1 py-0.5 bg-gray-100 dark:bg-gray-800 rounded text-xs">&lt;h2&gt;</code>,
                            <code class="px-1 py-0.5 bg-gray-100 dark:bg-gray-800 rounded text-xs">&lt;p&gt;</code>,
                            <code class="px-1 py-0.5 bg-gray-100 dark:bg-gray-800 rounded text-xs">&lt;ul&gt;&lt;li&gt;</code>,
                            <code class="px-1 py-0.5 bg-gray-100 dark:bg-gray-800 rounded text-xs">&lt;strong&gt;</code>
                        </p>
                        <button type="submit" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-blue-500 to-cyan-500 text-white font-medium text-sm shadow-lg shadow-blue-500/25 hover:shadow-xl hover:-translate-y-0.5 transition-all duration-200">
                            Save Terms
                        </button>
                    </div>
                </form>
            </div>

            {{-- Privacy Editor --}}
            <div x-show="activeTab === 'privacy'" x-transition>
                <form method="POST" action="{{ route('settings.privacy.update') }}" class="space-y-4">
                    @csrf @method('PATCH')
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Privacy Policy Content (HTML supported)</label>
                        <textarea name="privacy_content" rows="18"
                                  class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-gray-600 bg-white/50 dark:bg-gray-800/50 text-gray-900 dark:text-white text-sm font-mono focus:ring-2 focus:ring-blue-500 leading-relaxed"
                                  placeholder="<h2>1. Information We Collect</h2>&#10;<p>We collect information you provide...</p>">{{ old('privacy_content', $privacyContent) }}</textarea>
                        @error('privacy_content')<p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
                    </div>
                    <div class="flex items-center justify-between">
                        <p class="text-xs text-gray-400 dark:text-gray-500">
                            Use HTML tags: <code class="px-1 py-0.5 bg-gray-100 dark:bg-gray-800 rounded text-xs">&lt;h2&gt;</code>,
                            <code class="px-1 py-0.5 bg-gray-100 dark:bg-gray-800 rounded text-xs">&lt;p&gt;</code>,
                            <code class="px-1 py-0.5 bg-gray-100 dark:bg-gray-800 rounded text-xs">&lt;ul&gt;&lt;li&gt;</code>,
                            <code class="px-1 py-0.5 bg-gray-100 dark:bg-gray-800 rounded text-xs">&lt;strong&gt;</code>
                        </p>
                        <button type="submit" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-blue-500 to-cyan-500 text-white font-medium text-sm shadow-lg shadow-blue-500/25 hover:shadow-xl hover:-translate-y-0.5 transition-all duration-200">
                            Save Privacy Policy
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>