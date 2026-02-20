@extends('layouts.app')

@section('title', 'Subscription Plans')

@section('content')
<div class="relative p-6 sm:p-8 font-sans text-white overflow-hidden rounded-3xl bg-white/5 backdrop-blur-sm border border-white/10">
    <div class="relative z-10 max-w-7xl mx-auto space-y-6">

        {{-- Header --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-white">Subscription Plans</h1>
                <p class="mt-1 text-sm text-white/50">Manage plans, pricing tiers, and features.</p>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('plans.subscriptions') }}" class="inline-flex items-center px-4 py-2 text-sm font-medium text-white/80 border rounded-xl bg-white/5 backdrop-blur-md border-white/10 hover:bg-white/10 transition-all duration-200">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    Subscriptions
                </a>
                <a href="{{ route('plans.create') }}" class="inline-flex items-center px-4 py-2 text-sm font-semibold text-white bg-gradient-to-r from-indigo-500 to-purple-600 rounded-xl shadow-lg shadow-purple-500/25 hover:shadow-xl hover:-translate-y-0.5 transition-all duration-200">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Create Plan
                </a>
            </div>
        </div>

        {{-- Flash Messages --}}
        @if(session('success'))
        <div class="p-4 border border-green-500/20 rounded-2xl bg-green-500/10 backdrop-blur-md">
            <div class="flex items-center">
                <svg class="flex-shrink-0 w-5 h-5 mr-3 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <p class="text-sm font-medium text-green-400">{{ session('success') }}</p>
            </div>
        </div>
        @endif

        @if(session('error'))
        <div class="p-4 border border-red-500/20 rounded-2xl bg-red-500/10 backdrop-blur-md">
            <div class="flex items-center">
                <svg class="flex-shrink-0 w-5 h-5 mr-3 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <p class="text-sm font-medium text-red-400">{{ session('error') }}</p>
            </div>
        </div>
        @endif

        {{-- Quick Stats --}}
        @if($plans->count() > 0)
        @php
            $totalPlans = $plans->count();
            $activePlans = $plans->where('is_active', true)->count();
            $totalSubs = array_sum($subscriptionCounts);
            $paidPlans = $plans->filter(fn($p) => $p->price > 0)->count();
        @endphp
        <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">
            <div class="p-4 border rounded-xl bg-white/5 backdrop-blur-md border-white/10">
                <p class="text-[10px] text-white/40 uppercase tracking-wider font-semibold">Total Plans</p>
                <p class="mt-1 text-2xl font-bold text-white">{{ $totalPlans }}</p>
            </div>
            <div class="p-4 border rounded-xl bg-white/5 backdrop-blur-md border-white/10">
                <p class="text-[10px] text-white/40 uppercase tracking-wider font-semibold">Active</p>
                <p class="mt-1 text-2xl font-bold text-green-400">{{ $activePlans }}</p>
            </div>
            <div class="p-4 border rounded-xl bg-white/5 backdrop-blur-md border-white/10">
                <p class="text-[10px] text-white/40 uppercase tracking-wider font-semibold">Paid Plans</p>
                <p class="mt-1 text-2xl font-bold text-indigo-400">{{ $paidPlans }}</p>
            </div>
            <div class="p-4 border rounded-xl bg-white/5 backdrop-blur-md border-white/10">
                <p class="text-[10px] text-white/40 uppercase tracking-wider font-semibold">Active Subs</p>
                <p class="mt-1 text-2xl font-bold text-purple-400">{{ $totalSubs }}</p>
            </div>
        </div>
        @endif

        {{-- Plans Table --}}
        <div class="overflow-hidden border rounded-2xl bg-white/5 backdrop-blur-xl border-white/10">
            <table class="min-w-full">
                <thead>
                    <tr class="border-b border-white/10">
                        <th class="px-5 py-3 text-left text-xs font-semibold text-white/50 uppercase tracking-wider">Plan</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-white/50 uppercase tracking-wider">Pricing</th>
                        <th class="px-5 py-3 text-center text-xs font-semibold text-white/50 uppercase tracking-wider hidden sm:table-cell">Subs</th>
                        <th class="px-5 py-3 text-center text-xs font-semibold text-white/50 uppercase tracking-wider hidden md:table-cell">Status</th>
                        <th class="px-5 py-3 text-center text-xs font-semibold text-white/50 uppercase tracking-wider hidden lg:table-cell">Features</th>
                        <th class="px-5 py-3 text-right text-xs font-semibold text-white/50 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    @forelse($plans as $plan)
                    @php
                        $prices = $plan->getAvailablePrices();
                        $activeFeatureCount = 0;
                        foreach ($plan->allFeatures() as $k => $v) {
                            $meta = \App\Services\FeatureRegistry::get($k);
                            if ($meta && $meta['type'] === 'boolean' && $v) $activeFeatureCount++;
                            if ($meta && $meta['type'] === 'limit' && $v != 0) $activeFeatureCount++;
                        }
                    @endphp
                    <tr class="transition-colors hover:bg-white/5 {{ !$plan->is_active ? 'opacity-40' : '' }}">
                        {{-- Plan --}}
                        <td class="px-5 py-4">
                            <div class="flex items-center gap-3">
                                <div class="flex items-center justify-center flex-shrink-0 w-9 h-9 rounded-xl {{ $plan->isFree() ? 'bg-gray-500/20' : 'bg-gradient-to-br from-indigo-500/30 to-purple-500/30' }} border border-white/10">
                                    @if($plan->isFree())
                                        <svg class="w-4 h-4 text-white/60" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    @else
                                        <svg class="w-4 h-4 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                                    @endif
                                </div>
                                <div class="min-w-0">
                                    <p class="text-sm font-semibold text-white truncate">{{ $plan->name }}</p>
                                    @if($plan->description)
                                    <p class="text-xs text-white/40 truncate max-w-[180px]">{{ $plan->description }}</p>
                                    @endif
                                </div>
                                @if($plan->is_custom)
                                <span class="px-2 py-0.5 text-[10px] font-bold rounded-full bg-purple-500/20 text-purple-400 border border-purple-500/20 flex-shrink-0">CUSTOM</span>
                                @endif
                            </div>
                        </td>

                        {{-- Pricing --}}
                        <td class="px-5 py-4">
                            @if($plan->isFree())
                                <span class="text-sm font-semibold text-white/80">Free</span>
                            @else
                                <div class="flex flex-wrap gap-1">
                                    @foreach($prices as $months => $price)
                                    <span class="inline-flex items-center px-2 py-0.5 text-[10px] font-medium rounded-lg bg-white/10 text-white/70 border border-white/5">
                                        {{ $plan->formatPrice($price) }}{{ \App\Models\SubscriptionPlan::billingCycleShort((int) $months) }}
                                    </span>
                                    @endforeach
                                </div>
                            @endif
                        </td>

                        {{-- Subs --}}
                        <td class="px-5 py-4 text-center hidden sm:table-cell">
                            @php $count = $subscriptionCounts[$plan->id] ?? 0; @endphp
                            <span class="inline-flex items-center justify-center w-7 h-7 text-xs font-bold rounded-lg {{ $count > 0 ? 'bg-indigo-500/20 text-indigo-400 border border-indigo-500/20' : 'bg-white/5 text-white/30 border border-white/5' }}">
                                {{ $count }}
                            </span>
                        </td>

                        {{-- Status --}}
                        <td class="px-5 py-4 text-center hidden md:table-cell">
                            @if($plan->is_active)
                            <span class="inline-flex items-center px-2.5 py-0.5 text-[10px] font-bold rounded-full bg-green-500/15 text-green-400 border border-green-500/20 uppercase tracking-wide">Active</span>
                            @else
                            <span class="inline-flex items-center px-2.5 py-0.5 text-[10px] font-bold rounded-full bg-red-500/15 text-red-400 border border-red-500/20 uppercase tracking-wide">Inactive</span>
                            @endif
                        </td>

                        {{-- Features --}}
                        <td class="px-5 py-4 text-center hidden lg:table-cell">
                            <span class="text-xs text-white/50">{{ $activeFeatureCount }} enabled</span>
                        </td>

                        {{-- Actions --}}
                        <td class="px-5 py-4">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('plans.edit', $plan) }}" class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-white/5 border border-white/10 text-white/60 hover:text-white hover:bg-white/10 transition-all" title="Edit">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                </a>
                                <form action="{{ route('plans.destroy', $plan) }}" method="POST" onsubmit="return confirm('Delete {{ $plan->name }}? This cannot be undone.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-white/5 border border-white/10 text-red-400/60 hover:text-red-400 hover:bg-red-500/10 hover:border-red-500/20 transition-all" title="Delete">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-5 py-12 text-center">
                            <div class="flex flex-col items-center">
                                <svg class="w-12 h-12 mb-3 text-white/20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                                <p class="text-sm text-white/40">No plans created yet.</p>
                                <a href="{{ route('plans.create') }}" class="mt-2 text-sm font-medium text-indigo-400 hover:text-indigo-300 hover:underline">Create your first plan →</a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>
@endsection