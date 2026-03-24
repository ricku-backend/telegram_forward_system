@extends('layouts.app')

@section('title', 'My Plan')

@section('content')
<div class="relative p-6 sm:p-10 font-sans text-white overflow-hidden rounded-3xl bg-white/5 backdrop-blur-sm border border-white/10" x-data="planPage()">

    <div class="relative z-10 max-w-6xl mx-auto space-y-8">

        <div class="pt-4 text-center">
            <h2 class="mb-3 text-2xl font-bold text-white md:text-3xl">
                Choose Your Plan
            </h2>
            <p class="max-w-lg mx-auto text-sm text-white/60 md:text-base">
                @if($currentSub && $currentSub->isCancelledButActive())
                    Your <strong class="text-white">{{ $currentPlan->name }}</strong> plan is cancelled — access continues until
                    <strong class="text-amber-400">{{ $currentSub->ends_at->format('M d, Y') }}</strong>.
                @elseif($currentPlan)
                    You're on the <strong class="text-white">{{ $currentPlan->name }}</strong> plan
                    @if($currentSub && $currentSub->billing_months > 0)
                        ({{ $currentSub->billing_cycle_label }}).
                    @endif
                @else
                    Select a plan that fits your needs. You can change anytime.
                @endif
            </p>
        </div>

        @if(session('success'))
        <div class="p-4 mx-auto border border-green-500/20 max-w-3xl rounded-2xl bg-green-500/10 backdrop-blur-md">
            <div class="flex items-center">
                <svg class="flex-shrink-0 w-5 h-5 mr-3 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <p class="text-sm font-medium text-green-400">{{ session('success') }}</p>
            </div>
        </div>
        @endif

        @if(session('error'))
        <div class="p-4 mx-auto border border-red-500/20 max-w-3xl rounded-2xl bg-red-500/10 backdrop-blur-md">
            <div class="flex items-center">
                <svg class="flex-shrink-0 w-5 h-5 mr-3 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <p class="text-sm font-medium text-red-400">{{ session('error') }}</p>
            </div>
        </div>
        @endif

        {{-- ★ FREE TRIAL BANNER — Shows inline for Free plan users --}}
        @if($showTrialPopup && $trialPlan)
        <div class="relative mx-auto max-w-3xl" x-data="{ showTrialBanner: true }" x-show="showTrialBanner" x-cloak x-transition>
            <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-teal-500 via-cyan-500 to-blue-500 p-[1px]">
                <div class="relative rounded-2xl bg-gray-900/95 backdrop-blur-xl p-6 sm:p-8">
                    {{-- Close --}}
                    <button @click="showTrialBanner = false; dismissTrialPopup()" class="absolute top-3 right-3 p-1.5 rounded-full bg-white/10 hover:bg-white/20 text-white/60 hover:text-white transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>

                    <div class="flex flex-col sm:flex-row items-center gap-6">
                        {{-- Left: Icon + Text --}}
                        <div class="flex-shrink-0">
                            <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-teal-400 to-cyan-500 flex items-center justify-center shadow-lg shadow-teal-500/30">
                                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                        </div>
                        <div class="flex-1 text-center sm:text-left">
                            <div class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-teal-500/20 text-teal-400 border border-teal-500/20 uppercase tracking-wider mb-2">
                                🎁 Free Trial Available
                            </div>
                            <h3 class="text-lg font-bold text-white mb-1">{{ $trialSettings['headline'] }}</h3>
                            <p class="text-sm text-white/60 mb-1">{{ $trialSettings['description'] }}</p>
                            <p class="text-xs text-white/40">
                                Try the <strong class="text-teal-400">{{ $trialPlan->name }}</strong> plan free for
                                <strong class="text-teal-400">{{ $trialSettings['days'] }} days</strong> — no credit card needed.
                            </p>
                        </div>

                        {{-- Right: CTA --}}
                        <div class="flex-shrink-0 w-full sm:w-auto">
                            <form method="POST" action="{{ route('trial.start') }}">
                                @csrf
                                <input type="hidden" name="plan_id" value="{{ $trialPlan->id }}">
                                <button type="submit"
                                        onclick="return confirm('Start your {{ $trialSettings['days'] }}-day free trial of {{ $trialPlan->name }}?')"
                                        class="w-full sm:w-auto inline-flex items-center justify-center px-6 py-3 rounded-xl bg-gradient-to-r from-teal-400 to-cyan-500 text-white font-bold text-sm shadow-lg shadow-teal-500/30 hover:shadow-xl hover:-translate-y-0.5 transition-all duration-200">
                                    🚀 Start Free Trial
                                </button>
                            </form>
                        </div>
                    </div>

                    {{-- Feature highlights --}}
                    <div class="mt-5 pt-5 border-t border-white/10 grid grid-cols-2 sm:grid-cols-4 gap-3">
                        <div class="flex items-center space-x-2">
                            <svg class="w-4 h-4 text-teal-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            <span class="text-xs text-white/70">More Bots</span>
                        </div>
                        <div class="flex items-center space-x-2">
                            <svg class="w-4 h-4 text-teal-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            <span class="text-xs text-white/70">More Groups</span>
                        </div>
                        <div class="flex items-center space-x-2">
                            <svg class="w-4 h-4 text-teal-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            <span class="text-xs text-white/70">Scheduling</span>
                        </div>
                        <div class="flex items-center space-x-2">
                            <svg class="w-4 h-4 text-teal-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            <span class="text-xs text-white/70">Priority Support</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif

        {{-- Billing Cycle Toggle --}}
        <div class="flex justify-center">
            <div class="inline-flex items-center p-1 border rounded-full shadow-lg bg-white/5 backdrop-blur-md border-white/10">
                <template x-for="cycle in cycles" :key="cycle.months">
                    <button type="button"
                            @click="selectedCycle = cycle.months"
                            :class="selectedCycle === cycle.months
                                ? 'bg-white/20 text-white shadow-md'
                                : 'text-white/60 hover:text-white hover:bg-white/5'"
                            class="relative px-5 py-2 text-xs font-medium transition-all duration-300 rounded-full">
                        <span x-text="cycle.label"></span>
                        <span x-show="cycle.months === 12" class="ml-1 text-[10px] font-bold text-green-400 absolute -top-1 right-1">SAVE</span>
                    </button>
                </template>
            </div>
        </div>

        {{-- Plan Cards --}}
        <div class="flex flex-col flex-wrap items-center justify-center w-full gap-6 mx-auto md:flex-row md:items-stretch max-w-5xl">
            @foreach($plans as $plan)
            @php
                $isCurrentPlan = $currentPlan && $currentPlan->id === $plan->id;
                $isHighlighted = $isCurrentPlan || ($plan->is_popular ?? false);
                $planFeatures = $plan->features ?? [];
                $availablePrices = $plan->getAvailablePrices();

                $flatRegistry = [];
                foreach ($registry as $group => $groupFeatures) {
                    foreach ($groupFeatures as $fKey => $fMeta) {
                        $flatRegistry[$fKey] = $fMeta;
                    }
                }
            @endphp
            <div class="relative flex flex-col rounded-2xl overflow-hidden transition-all duration-300 backdrop-blur-xl w-full sm:w-[300px] md:w-[280px] lg:w-[300px] flex-shrink-0
                        {{ $isHighlighted
                            ? 'bg-gradient-to-b from-indigo-500 to-purple-600 border border-white/20 shadow-2xl shadow-purple-500/30 transform md:-translate-y-4 z-10'
                            : 'bg-white/5 border border-white/10 hover:bg-white/10' }}">

                <div class="flex flex-col flex-1 p-6">
                    <div class="flex items-start justify-between mb-4">
                        <h3 class="text-base font-medium text-white/90">{{ $plan->name }}</h3>

                        @if($isCurrentPlan && $currentSub && $currentSub->isCancelledButActive())
                        <span class="bg-amber-500/20 text-amber-400 text-[10px] font-bold px-3 py-1 rounded-full tracking-wide uppercase border border-amber-500/20">
                            Cancelling
                        </span>
                        @elseif($isCurrentPlan)
                        <span class="bg-black/20 text-white text-[10px] font-bold px-3 py-1 rounded-full tracking-wide uppercase border border-white/10">
                            Current
                        </span>
                        @elseif($plan->is_popular ?? false)
                        <span class="bg-[#4E2B96] text-white text-[10px] font-bold px-3 py-1 rounded-full tracking-wide uppercase shadow-sm">
                            Popular
                        </span>
                        @endif
                    </div>

                    {{-- Price --}}
                    <div class="mb-4">
                        @if($plan->isFree())
                            <div class="flex items-baseline mt-2">
                                <span class="text-3xl font-bold text-white">Free</span>
                            </div>
                        @else
                            <div class="mt-2" x-data>
                                @foreach($availablePrices as $months => $totalPrice)
                                <div x-show="selectedCycle == {{ $months }}" x-cloak class="flex items-baseline gap-2">
                                    <span class="text-3xl font-bold text-white">{{ $plan->formatPrice($totalPrice) }}</span>
                                    <span class="text-xs text-white/60">{{ \App\Models\SubscriptionPlan::billingCycleShort((int) $months) }}</span>
                                    @if((int) $months > 1)
                                        @php $savings = $plan->getSavingsPercent((int) $months); @endphp
                                        @if($savings > 0)
                                        <span class="text-[10px] font-bold text-green-400 bg-green-500/15 px-1.5 py-0.5 rounded-full border border-green-500/20">
                                            -{{ $savings }}%
                                        </span>
                                        @endif
                                    @endif
                                </div>
                                @endforeach

                                @foreach([1, 3, 6, 12] as $m)
                                    @if(!isset($availablePrices[(string) $m]))
                                    <div x-show="selectedCycle == {{ $m }}" x-cloak class="flex items-baseline">
                                        <span class="text-sm font-medium text-white/50">N/A this cycle</span>
                                    </div>
                                    @endif
                                @endforeach
                            </div>
                        @endif

                        @if($plan->description)
                        <p class="mt-2 text-xs text-white/60">{{ $plan->description }}</p>
                        @endif
                    </div>

                    {{-- Features --}}
                    <ul class="flex-1 mt-4 space-y-3">
                        @foreach($flatRegistry as $key => $meta)
                            @php $value = $planFeatures[$key] ?? $meta['default']; @endphp
                            @if($meta['type'] === 'boolean')
                                <li class="flex items-center text-sm">
                                    @if($value)
                                        <svg class="flex-shrink-0 w-4 h-4 mr-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                        <span class="text-white/80">{{ $meta['label'] }}</span>
                                    @else
                                        <svg class="flex-shrink-0 w-4 h-4 mr-3 text-white/30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                        <span class="text-white/40 line-through">{{ $meta['label'] }}</span>
                                    @endif
                                </li>
                            @elseif($meta['type'] === 'limit')
                                <li class="flex items-center text-sm">
                                    <svg class="flex-shrink-0 w-4 h-4 mr-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                    <span class="text-white/80">
                                        {{ $value == -1 ? 'Unlimited' : $value }} {{ $meta['label'] }}
                                    </span>
                                </li>
                            @endif
                        @endforeach
                    </ul>

                    {{-- Action Button --}}
                    <div class="mt-6">
                        @if($isCurrentPlan)
                            <div class="w-full px-6 py-3 text-sm font-medium text-center border rounded-xl bg-white/10 text-white/80 cursor-default backdrop-blur-sm border-white/5">
                                @if($currentSub && $currentSub->isCancelledButActive())
                                    Cancelling — Active until {{ $currentSub->ends_at->format('M d') }}
                                @else
                                    Your Current Plan
                                @endif
                            </div>
                        @else
                            <form method="POST" action="{{ route('plans.subscribe') }}">
                                @csrf
                                <input type="hidden" name="plan_id" value="{{ $plan->id }}">
                                <input type="hidden" name="billing_months" :value="selectedCycle">
                                <button type="submit"
                                        :disabled="!isPlanAvailable({{ $plan->id }})"
                                        :class="!isPlanAvailable({{ $plan->id }})
                                            ? 'opacity-50 cursor-not-allowed bg-white/10 text-white/50'
                                            : '{{ $isHighlighted
                                                ? "bg-white/5 text-[#4E2B96] hover:bg-white/10 shadow-xl"
                                                : "bg-white/10 text-white hover:bg-white/20 border border-white/5" }}'"
                                        class="w-full px-6 py-3 text-sm font-semibold text-center transition-all duration-300 rounded-xl"
                                        onclick="return confirm('Switch to the {{ $plan->name }} plan?')">
                                    @if($currentPlan && $plan->price > $currentPlan->price)
                                        Upgrade Plan
                                    @elseif($currentPlan && $plan->price < $currentPlan->price)
                                        Downgrade Plan
                                    @else
                                        Select Plan
                                    @endif
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        {{-- Subscription Details + Cancel --}}
        @if($currentSub)
        <div class="p-6 mx-auto mt-8 border rounded-2xl bg-white/5 backdrop-blur-xl border-white/10 max-w-5xl">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-4">
                <h3 class="text-base font-medium text-white">Subscription Details</h3>

                {{-- Cancel Button (only if active and NOT already cancelled) --}}
                @if($currentSub->status === 'active')
                    <form method="POST" action="{{ route('plans.cancel') }}"
                          onsubmit="return confirm('Are you sure you want to cancel?\n\n{{ $currentSub->ends_at ? "You will still have access until " . $currentSub->ends_at->format("M d, Y") . "." : "Your subscription will end immediately." }}')">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="inline-flex items-center px-4 py-2 text-sm font-medium text-red-400 border rounded-xl bg-red-500/10 border-red-500/20 hover:bg-red-500/20 hover:text-red-300 transition-all duration-200">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            Cancel Subscription
                        </button>
                    </form>
                @elseif($currentSub->isCancelledButActive())
                    <div class="inline-flex items-center px-4 py-2 text-sm font-medium rounded-xl bg-amber-500/10 text-amber-400 border border-amber-500/20">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Cancelled — active until {{ $currentSub->ends_at->format('M d, Y') }}
                    </div>
                @endif
            </div>

            <div class="grid grid-cols-1 gap-4 text-sm sm:grid-cols-4">
                <div>
                    <span class="block mb-1 text-white/50">Plan</span>
                    <p class="font-semibold text-white">{{ $currentPlan->name ?? 'None' }}</p>
                </div>
                <div>
                    <span class="block mb-1 text-white/50">Billing Cycle</span>
                    <p class="font-semibold text-white">{{ $currentSub->billing_cycle_label }}</p>
                </div>
                <div>
                    <span class="block mb-1 text-white/50">Status</span>
                    <p>
                        @php $badge = $currentSub->status_badge; @endphp
                        <span class="inline-flex items-center px-3 py-1 text-xs font-semibold border rounded-full border-white/10
                            {{ $currentSub->isCancelledButActive() ? 'bg-amber-500/15 text-amber-400' : ($currentSub->status === 'active' ? 'bg-green-500/15 text-green-400' : 'bg-red-500/15 text-red-400') }}">
                            {{ $badge['label'] }}
                        </span>
                        @if($currentSub->is_trial)
                        <span class="inline-flex items-center px-2 py-0.5 ml-1 text-[10px] font-bold rounded-full bg-teal-500/15 text-teal-400 border border-teal-500/20">
                            🆓 Trial
                        </span>
                        @endif
                    </p>
                </div>
                <div>
                    <span class="block mb-1 text-white/50">
                        @if($currentSub->isCancelledButActive())
                            Access Until
                        @elseif($currentSub->is_trial)
                            Trial Ends
                        @elseif($currentSub->ends_at)
                            Renews / Expires
                        @else
                            Active Since
                        @endif
                    </span>
                    <p class="font-semibold text-white">
                        {{ $currentSub->ends_at ? $currentSub->ends_at->format('M d, Y') : ($currentSub->starts_at?->format('M d, Y') ?? '—') }}
                    </p>
                </div>
            </div>

            {{-- Re-subscribe prompt for cancelled users --}}
            @if($currentSub->isCancelledButActive())
            <div class="mt-4 pt-4 border-t border-white/10">
                <p class="text-xs text-white/50">
                    Want to keep your plan? Simply select a new billing cycle above to re-subscribe before your access expires.
                </p>
            </div>
            @endif

            {{-- Trial info --}}
            @if($currentSub->is_trial && $currentSub->status === 'active')
            <div class="mt-4 pt-4 border-t border-white/10">
                <div class="flex items-center space-x-2">
                    <span class="text-teal-400 text-sm">🎉</span>
                    <p class="text-xs text-teal-400 font-medium">
                        You're on a free trial! Your trial ends on {{ $currentSub->ends_at->format('M d, Y') }}
                        ({{ $currentSub->ends_at->diffInDays(now()) }} days left).
                        Upgrade to a paid plan to keep your features.
                    </p>
                </div>
            </div>
            @endif
        </div>
        @endif

    </div>
</div>

@php
    $planAvailability = [];
    foreach ($plans as $p) {
        $planAvailability[$p->id] = array_map('intval', array_keys($p->getAvailablePrices()));
    }
@endphp

<script>
function planPage() {
    const availability = @json($planAvailability);

    return {
        selectedCycle: 1,
        cycles: [
            { months: 1, label: 'Monthly' },
            { months: 3, label: '3 Months' },
            { months: 6, label: '6 Months' },
            { months: 12, label: 'Annual' },
        ],

        isPlanAvailable(planId) {
            const avail = availability[planId] || [1];
            return avail.includes(this.selectedCycle);
        }
    }
}

function dismissTrialPopup() {
    fetch('{{ route("trial.dismiss") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
        },
    }).catch(() => {});
}
</script>
@endsection