<!-- ═══════════════ Free Trial Settings ═══════════════ -->
<section class="glass-card overflow-hidden" id="trial-settings">
    <div class="border-b border-blue-100/50 dark:border-blue-900/30 bg-gradient-to-r from-teal-50/50 to-cyan-50/30 dark:from-teal-900/20 dark:to-cyan-900/10 px-6 sm:px-8 py-4">
        <div class="flex items-center space-x-3">
            <div class="flex items-center justify-center w-10 h-10 rounded-xl bg-teal-100 dark:bg-teal-900/50">
                <svg class="w-5 h-5 text-teal-600 dark:text-teal-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div>
                <h3 class="text-base font-semibold text-gray-900 dark:text-white">Free Trial Settings</h3>
                <p class="text-xs text-gray-500 dark:text-gray-400">Control free trial popups on the landing page and plans page.</p>
            </div>
        </div>
    </div>
    <div class="p-6 sm:p-8">
        <form method="POST" action="{{ route('settings.trial.update') }}" x-data="{
            trialEnabled: {{ $trialEnabled ? 'true' : 'false' }},
            landingEnabled: {{ $trialLandingEnabled ? 'true' : 'false' }},
            plansEnabled: {{ $trialPlansEnabled ? 'true' : 'false' }},
        }" class="space-y-6">
            @csrf @method('PATCH')

            {{-- Master Toggle --}}
            <div class="flex items-center justify-between p-4 rounded-xl bg-gray-50 dark:bg-gray-800/50 ring-1 ring-gray-200/60 dark:ring-gray-700/40">
                <div>
                    <p class="text-sm font-medium text-gray-900 dark:text-white">Enable Free Trial System</p>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">Master switch — disabling this turns off all trial popups</p>
                </div>
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="hidden" name="trial_enabled" value="0">
                    <input type="checkbox" name="trial_enabled" value="1" x-model="trialEnabled"
                           class="sr-only peer">
                    <div class="w-11 h-6 bg-gray-200 dark:bg-gray-700 rounded-full peer peer-checked:after:translate-x-full peer-checked:bg-teal-500 after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all"></div>
                </label>
            </div>

            <div x-show="trialEnabled" x-cloak x-transition class="space-y-6">

                {{-- Individual Toggles --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    {{-- Landing Page Toggle --}}
                    <div class="flex items-center justify-between p-4 rounded-xl ring-1 ring-gray-200/60 dark:ring-gray-700/40 bg-white dark:bg-gray-800/30">
                        <div>
                            <p class="text-sm font-medium text-gray-900 dark:text-white">🌐 Landing Page Popup</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">Show trial offer to new visitors</p>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="hidden" name="trial_landing_enabled" value="0">
                            <input type="checkbox" name="trial_landing_enabled" value="1" x-model="landingEnabled"
                                   class="sr-only peer">
                            <div class="w-11 h-6 bg-gray-200 dark:bg-gray-700 rounded-full peer peer-checked:after:translate-x-full peer-checked:bg-blue-500 after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all"></div>
                        </label>
                    </div>

                    {{-- Plans Page Toggle --}}
                    <div class="flex items-center justify-between p-4 rounded-xl ring-1 ring-gray-200/60 dark:ring-gray-700/40 bg-white dark:bg-gray-800/30">
                        <div>
                            <p class="text-sm font-medium text-gray-900 dark:text-white">📋 Plans Page Popup</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">Show trial offer to Free plan users</p>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="hidden" name="trial_plans_enabled" value="0">
                            <input type="checkbox" name="trial_plans_enabled" value="1" x-model="plansEnabled"
                                   class="sr-only peer">
                            <div class="w-11 h-6 bg-gray-200 dark:bg-gray-700 rounded-full peer peer-checked:after:translate-x-full peer-checked:bg-purple-500 after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all"></div>
                        </label>
                    </div>
                </div>

                {{-- Trial Configuration --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="trial_days" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Trial Duration (Days)</label>
                        <input type="number" name="trial_days" id="trial_days" value="{{ old('trial_days', $trialDays) }}"
                               min="1" max="90" required
                               class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-600 bg-white/50 dark:bg-gray-800/50 text-gray-900 dark:text-white text-sm focus:ring-2 focus:ring-teal-500">
                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">How many days the free trial lasts (1–90)</p>
                    </div>
                    <div>
                        <label for="trial_plan_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Trial Upgrades To Plan</label>
                        <select name="trial_plan_id" id="trial_plan_id"
                                class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-600 bg-white/50 dark:bg-gray-800/50 text-gray-900 dark:text-white text-sm focus:ring-2 focus:ring-teal-500">
                            <option value="">Auto (first paid plan)</option>
                            @foreach($allPlans as $plan)
                                <option value="{{ $plan->id }}" {{ $trialPlanId == $plan->id ? 'selected' : '' }}>
                                    {{ $plan->name }} {{ $plan->isFree() ? '(Free)' : '(' . $plan->formatted_price . ')' }}
                                </option>
                            @endforeach
                        </select>
                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Which plan users get during the trial</p>
                    </div>
                </div>

                {{-- Popup Content --}}
                <div class="space-y-4">
                    <div>
                        <label for="trial_headline" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Popup Headline</label>
                        <input type="text" name="trial_headline" id="trial_headline"
                               value="{{ old('trial_headline', $trialHeadline) }}"
                               maxlength="255" placeholder="Try It Free for 7 Days!"
                               class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-600 bg-white/50 dark:bg-gray-800/50 text-gray-900 dark:text-white text-sm focus:ring-2 focus:ring-teal-500">
                    </div>
                    <div>
                        <label for="trial_description" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Popup Description</label>
                        <textarea name="trial_description" id="trial_description" rows="2" maxlength="500"
                                  placeholder="Get full access to all forwarding bot features. No credit card required."
                                  class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-600 bg-white/50 dark:bg-gray-800/50 text-gray-900 dark:text-white text-sm focus:ring-2 focus:ring-teal-500">{{ old('trial_description', $trialDescription) }}</textarea>
                    </div>
                </div>

                {{-- Status Info --}}
                <div class="p-4 rounded-xl bg-teal-50/50 dark:bg-teal-900/10 ring-1 ring-teal-200/60 dark:ring-teal-700/30">
                    <div class="flex items-start space-x-3">
                        <svg class="w-5 h-5 text-teal-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <div class="text-xs text-teal-800 dark:text-teal-300 space-y-1">
                            <p class="font-semibold">How free trials work:</p>
                            <ul class="list-disc list-inside space-y-0.5 text-teal-700 dark:text-teal-400">
                                <li><strong>Landing page popup:</strong> Shows to unauthenticated visitors after 5s or 40% scroll. Dismissed for 7 days via localStorage.</li>
                                <li><strong>Plans page popup:</strong> Shows to logged-in users on the Free plan who haven't used a trial. One trial per company.</li>
                                <li>Trial duration and target plan are configurable above.</li>
                                <li>After trial expires, user reverts to their previous plan.</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex justify-end pt-4 border-t border-gray-200/60 dark:border-gray-700/40">
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-teal-500 to-cyan-500 text-white font-medium text-sm shadow-lg shadow-teal-500/25 hover:shadow-xl hover:-translate-y-0.5 transition-all duration-200">
                    Save Trial Settings
                </button>
            </div>
        </form>
    </div>
</section>