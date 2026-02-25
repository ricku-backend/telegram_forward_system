{{-- Landing Page Free Trial Popup (for unauthenticated visitors) --}}
@php
    $trialEnabled = \App\Models\SiteSetting::get('trial_enabled', '1') === '1';
    $landingEnabled = \App\Models\SiteSetting::get('trial_landing_enabled', '1') === '1';
    $trialDays = (int) \App\Models\SiteSetting::get('trial_days', 7);
    $trialHeadline = \App\Models\SiteSetting::get('trial_headline', 'Try It Free for ' . $trialDays . ' Days!');
    $trialDescription = \App\Models\SiteSetting::get('trial_description', 'Get full access to all forwarding bot features. No credit card required.');
@endphp

@if($trialEnabled && $landingEnabled)
<div x-data="landingTrialPopup()" x-show="show" x-cloak
     x-transition:enter="transition ease-out duration-300"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition ease-in duration-200"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0"
     class="fixed inset-0 z-[100] flex items-center justify-center p-4"
     @keydown.escape.window="dismiss()">

    {{-- Backdrop --}}
    <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" @click="dismiss()"></div>

    {{-- Modal --}}
    <div class="relative w-full max-w-lg bg-white dark:bg-gray-900 rounded-3xl shadow-2xl overflow-hidden"
         x-transition:enter="transition ease-out duration-300 delay-100"
         x-transition:enter-start="opacity-0 scale-90 translate-y-4"
         x-transition:enter-end="opacity-100 scale-100 translate-y-0">

        {{-- Close Button --}}
        <button @click="dismiss()" class="absolute top-4 right-4 z-10 p-2 rounded-full bg-white/10 hover:bg-white/20 text-gray-500 dark:text-gray-400 transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>

        {{-- Header Gradient --}}
        <div class="bg-gradient-to-br from-blue-500 via-cyan-500 to-teal-500 px-8 pt-8 pb-12 text-center relative overflow-hidden">
            <div class="absolute inset-0 opacity-20">
                <div class="absolute -top-10 -left-10 w-40 h-40 bg-white/20 rounded-full blur-2xl"></div>
                <div class="absolute -bottom-10 -right-10 w-40 h-40 bg-white/20 rounded-full blur-2xl"></div>
            </div>
            <div class="relative">
                <div class="inline-flex items-center px-3 py-1 bg-white/20 backdrop-blur-sm rounded-full text-sm font-medium text-white mb-4">
                    🎁 Limited Time Offer
                </div>
                <h2 class="text-3xl font-extrabold text-white mb-2">{{ $trialHeadline }}</h2>
                <p class="text-white/80 text-sm max-w-sm mx-auto">
                    {{ $trialDescription }}
                </p>
            </div>
        </div>

        {{-- Body --}}
        <div class="px-8 -mt-6 relative z-10">
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl border border-gray-200 dark:border-gray-700 p-6 space-y-4">

                {{-- Benefits --}}
                <div class="space-y-3">
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 rounded-lg bg-blue-100 dark:bg-blue-500/15 flex items-center justify-center flex-shrink-0">
                            <svg class="w-4 h-4 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-900 dark:text-white">Unlimited Message Forwarding</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400">Forward messages across multiple groups</p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 rounded-lg bg-cyan-100 dark:bg-cyan-500/15 flex items-center justify-center flex-shrink-0">
                            <svg class="w-4 h-4 text-cyan-600 dark:text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-900 dark:text-white">Scheduled Messages</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400">Automate your messages with scheduling</p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 rounded-lg bg-teal-100 dark:bg-teal-500/15 flex items-center justify-center flex-shrink-0">
                            <svg class="w-4 h-4 text-teal-600 dark:text-teal-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-900 dark:text-white">Reminder Bot System</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400">Customer reminders & payment tracking</p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 rounded-lg bg-purple-100 dark:bg-purple-500/15 flex items-center justify-center flex-shrink-0">
                            <svg class="w-4 h-4 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-900 dark:text-white">No Credit Card Required</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400">Cancel anytime — zero obligations</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Footer --}}
        <div class="px-8 py-6 space-y-3">
            <a href="{{ route('register') }}?trial=1"
               class="w-full inline-flex items-center justify-center py-3.5 px-6 text-sm font-bold text-white bg-gradient-to-r from-blue-500 via-cyan-500 to-teal-500 hover:from-blue-600 hover:via-cyan-600 hover:to-teal-600 rounded-xl shadow-lg shadow-blue-500/30 transition-all">
                🚀 Start My Free {{ $trialDays }}-Day Trial
            </a>
            <div class="flex items-center justify-between">
                <button @click="dismiss()" class="text-xs text-gray-400 dark:text-gray-500 hover:text-gray-600 dark:hover:text-gray-400 transition">
                    Maybe later
                </button>
                <a href="{{ route('register') }}" class="text-xs text-blue-600 dark:text-blue-400 hover:underline font-medium">
                    View all plans →
                </a>
            </div>
        </div>
    </div>
</div>

<script>
function landingTrialPopup() {
    return {
        show: false,

        init() {
            // Check if user dismissed within the last 7 days
            const dismissed = localStorage.getItem('landing_trial_dismissed');
            if (dismissed) {
                const dismissedAt = new Date(dismissed);
                const daysSince = (Date.now() - dismissedAt.getTime()) / (1000 * 60 * 60 * 24);
                if (daysSince < 7) return;
            }

            // Show after 5 seconds or on scroll past 40%
            const showTimer = setTimeout(() => { this.show = true; }, 5000);

            const scrollHandler = () => {
                const scrollPercent = window.scrollY / (document.body.scrollHeight - window.innerHeight);
                if (scrollPercent > 0.4) {
                    this.show = true;
                    window.removeEventListener('scroll', scrollHandler);
                    clearTimeout(showTimer);
                }
            };
            window.addEventListener('scroll', scrollHandler);
        },

        dismiss() {
            this.show = false;
            localStorage.setItem('landing_trial_dismissed', new Date().toISOString());
        }
    }
}
</script>
@endif