<div x-data="freeTrialPopup()" x-show="show" x-cloak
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
        <div class="bg-gradient-to-br from-emerald-500 via-teal-500 to-cyan-500 px-8 pt-8 pb-12 text-center relative overflow-hidden">
            <div class="absolute inset-0 opacity-20">
                <div class="absolute -top-10 -left-10 w-40 h-40 bg-white/20 rounded-full blur-2xl"></div>
                <div class="absolute -bottom-10 -right-10 w-40 h-40 bg-white/20 rounded-full blur-2xl"></div>
            </div>
            <div class="relative">
                <div class="inline-flex items-center px-3 py-1 bg-white/20 backdrop-blur-sm rounded-full text-sm font-medium text-white mb-4">
                    🎁 Limited Time Offer
                </div>
                <h2 class="text-3xl font-extrabold text-white mb-2">Try It Free for 7 Days!</h2>
                <p class="text-white/80 text-sm max-w-sm mx-auto">
                    Get full access to all forwarding bot features. No credit card required.
                </p>
            </div>
        </div>

        {{-- Body --}}
        <div class="px-8 -mt-6 relative z-10">
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl border border-gray-200 dark:border-gray-700 p-6 space-y-4">

                {{-- Benefits --}}
                <div class="space-y-3">
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 rounded-full bg-emerald-100 dark:bg-emerald-500/15 flex items-center justify-center flex-shrink-0">
                            <svg class="w-4 h-4 text-emerald-600 dark:text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <span class="text-sm text-gray-700 dark:text-gray-300">Unlimited message forwarding</span>
                    </div>
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 rounded-full bg-emerald-100 dark:bg-emerald-500/15 flex items-center justify-center flex-shrink-0">
                            <svg class="w-4 h-4 text-emerald-600 dark:text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <span class="text-sm text-gray-700 dark:text-gray-300">Advanced keyword filters & scheduling</span>
                    </div>
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 rounded-full bg-emerald-100 dark:bg-emerald-500/15 flex items-center justify-center flex-shrink-0">
                            <svg class="w-4 h-4 text-emerald-600 dark:text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <span class="text-sm text-gray-700 dark:text-gray-300">Reminder bot & subscription management</span>
                    </div>
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 rounded-full bg-emerald-100 dark:bg-emerald-500/15 flex items-center justify-center flex-shrink-0">
                            <svg class="w-4 h-4 text-emerald-600 dark:text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <span class="text-sm text-gray-700 dark:text-gray-300">No credit card required — cancel anytime</span>
                    </div>
                </div>

                {{-- Plan Selection --}}
                @if(isset($trialPlans) && $trialPlans->count() > 0)
                <div class="pt-2">
                    <label class="block text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase mb-2">Choose a plan to try:</label>
                    <div class="space-y-2">
                        @foreach($trialPlans as $plan)
                        <label class="flex items-center justify-between p-3 rounded-xl border-2 cursor-pointer transition-all"
                               :class="selectedPlan == {{ $plan->id }} ? 'border-emerald-500 bg-emerald-50 dark:bg-emerald-500/10' : 'border-gray-200 dark:border-gray-700 hover:border-emerald-300 dark:hover:border-emerald-500/30'">
                            <div class="flex items-center space-x-3">
                                <input type="radio" name="trial_plan" value="{{ $plan->id }}" x-model.number="selectedPlan"
                                       class="text-emerald-500 focus:ring-emerald-500">
                                <div>
                                    <span class="text-sm font-semibold text-gray-900 dark:text-white">{{ $plan->name }}</span>
                                    @if($plan->description)
                                    <p class="text-xs text-gray-500 dark:text-gray-400">{{ Str::limit($plan->description, 60) }}</p>
                                    @endif
                                </div>
                            </div>
                            <div class="text-right">
                                <span class="text-sm font-bold text-gray-900 dark:text-white">{{ $plan->formatted_price }}</span>
                                <span class="text-xs text-gray-500">{{ $plan->billing_label }}</span>
                                <p class="text-[10px] text-emerald-600 dark:text-emerald-400 font-medium">Free for 7 days</p>
                            </div>
                        </label>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
        </div>

        {{-- Footer --}}
        <div class="px-8 py-6 space-y-3">
            <form method="POST" action="{{ route('trial.start') }}" @submit="submitting = true">
                @csrf
                <input type="hidden" name="plan_id" :value="selectedPlan">
                <button type="submit" :disabled="!selectedPlan || submitting"
                        class="w-full py-3.5 px-6 text-sm font-bold text-white bg-gradient-to-r from-emerald-500 to-teal-500 hover:from-emerald-600 hover:to-teal-600 rounded-xl shadow-lg shadow-emerald-500/30 transition-all disabled:opacity-50 disabled:cursor-not-allowed">
                    <span x-show="!submitting">🚀 Start My Free 7-Day Trial</span>
                    <span x-show="submitting" x-cloak>⏳ Starting trial...</span>
                </button>
            </form>
            <div class="flex items-center justify-between">
                <button @click="dismiss()" class="text-xs text-gray-400 dark:text-gray-500 hover:text-gray-600 dark:hover:text-gray-400 transition">
                    Maybe later
                </button>
                <a href="{{ route('plans.index') }}" class="text-xs text-emerald-600 dark:text-emerald-400 hover:underline font-medium">
                    View all plans →
                </a>
            </div>
        </div>
    </div>
</div>

<script>
function freeTrialPopup() {
    return {
        show: true,
        selectedPlan: {{ (isset($trialPlans) && $trialPlans->count() > 0) ? $trialPlans->first()->id : 'null' }},
        submitting: false,

        dismiss() {
            this.show = false;
            fetch('{{ route("trial.dismiss") }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Content-Type': 'application/json',
                }
            });
        }
    }
}
</script>