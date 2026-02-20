@extends('layouts.app')

@section('title', 'Manage Subscriptions')

@section('content')
<div class="relative p-6 sm:p-8 font-sans text-white overflow-hidden rounded-3xl bg-white/5 backdrop-blur-sm border border-white/10">
    <div class="relative z-10 max-w-7xl mx-auto space-y-6">

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-white">Subscriptions</h1>
                <p class="mt-1 text-sm text-white/50">Assign and manage plans for companies.</p>
            </div>
            <a href="{{ route('plans.index') }}" class="inline-flex items-center text-sm text-indigo-400 hover:text-indigo-300 transition-colors">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                Back to Plans
            </a>
        </div>

        @if(session('success'))
        <div class="p-4 border border-green-500/20 rounded-2xl bg-green-500/10 backdrop-blur-md">
            <div class="flex items-center">
                <svg class="flex-shrink-0 w-5 h-5 mr-3 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <p class="text-sm font-medium text-green-400">{{ session('success') }}</p>
            </div>
        </div>
        @endif

        {{-- Assign Plan Form --}}
        <div class="p-6 border rounded-2xl bg-white/5 backdrop-blur-xl border-white/10">
            <h2 class="mb-4 text-base font-semibold text-white">Assign Plan to Company</h2>
            <form action="{{ route('plans.assign') }}" method="POST" class="grid grid-cols-1 md:grid-cols-5 gap-4 items-end">
                @csrf
                <div>
                    <label class="block mb-1 text-xs font-medium text-white/60">Company *</label>
                    <select name="company_id" required class="w-full text-sm rounded-lg bg-white/10 border-white/10 text-white placeholder-white/40 focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="" class="bg-gray-900">Select company...</option>
                        @foreach($companies as $company)
                            <option value="{{ $company->id }}" class="bg-gray-900">{{ $company->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block mb-1 text-xs font-medium text-white/60">Plan *</label>
                    <select name="plan_id" required class="w-full text-sm rounded-lg bg-white/10 border-white/10 text-white placeholder-white/40 focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="" class="bg-gray-900">Select plan...</option>
                        @foreach($plans as $plan)
                            <option value="{{ $plan->id }}" class="bg-gray-900">{{ $plan->name }} ({{ $plan->formatted_price }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block mb-1 text-xs font-medium text-white/60">Billing Cycle</label>
                    <select name="billing_months" class="w-full text-sm rounded-lg bg-white/10 border-white/10 text-white focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="1" class="bg-gray-900">Monthly</option>
                        <option value="3" class="bg-gray-900">3 Months</option>
                        <option value="6" class="bg-gray-900">6 Months</option>
                        <option value="12" class="bg-gray-900">Yearly</option>
                    </select>
                </div>
                <div>
                    <label class="block mb-1 text-xs font-medium text-white/60">Expires (optional)</label>
                    <input type="date" name="ends_at" class="w-full text-sm rounded-lg bg-white/10 border-white/10 text-white focus:ring-indigo-500 focus:border-indigo-500">
                </div>
                <div>
                    <button type="submit" class="w-full px-4 py-2 text-sm font-semibold text-white bg-gradient-to-r from-indigo-500 to-purple-600 rounded-lg shadow-lg shadow-purple-500/25 hover:shadow-xl transition-all">
                        Assign Plan
                    </button>
                </div>
            </form>
        </div>

        {{-- Subscriptions Table --}}
        <div class="overflow-hidden border rounded-2xl bg-white/5 backdrop-blur-xl border-white/10">
            <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead>
                        <tr class="border-b border-white/10">
                            <th class="px-5 py-3 text-left text-xs font-semibold text-white/50 uppercase tracking-wider">Company</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-white/50 uppercase tracking-wider">Plan</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-white/50 uppercase tracking-wider hidden sm:table-cell">Cycle</th>
                            <th class="px-5 py-3 text-center text-xs font-semibold text-white/50 uppercase tracking-wider">Status</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-white/50 uppercase tracking-wider hidden md:table-cell">Started</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-white/50 uppercase tracking-wider hidden md:table-cell">Expires</th>
                            <th class="px-5 py-3 text-right text-xs font-semibold text-white/50 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5">
                        @forelse($subscriptions as $sub)
                            @php $badge = $sub->status_badge; @endphp
                            <tr class="transition-colors hover:bg-white/5">
                                <td class="px-5 py-4 text-sm font-medium text-white whitespace-nowrap">
                                    {{ $sub->company->name ?? 'N/A' }}
                                </td>
                                <td class="px-5 py-4 whitespace-nowrap">
                                    <span class="text-sm text-white/90">{{ $sub->plan->name ?? 'Deleted' }}</span>
                                    <span class="ml-1 text-xs text-white/40">({{ $sub->plan->formatted_price ?? '' }})</span>
                                </td>
                                <td class="px-5 py-4 text-sm text-white/60 whitespace-nowrap hidden sm:table-cell">
                                    {{ $sub->billing_cycle_label }}
                                </td>
                                <td class="px-5 py-4 text-center whitespace-nowrap">
                                    @php
                                        $statusColor = match(true) {
                                            $sub->isCancelledButActive() => 'bg-amber-500/15 text-amber-400 border-amber-500/20',
                                            $sub->status === 'active' => 'bg-green-500/15 text-green-400 border-green-500/20',
                                            $sub->status === 'trialing' => 'bg-blue-500/15 text-blue-400 border-blue-500/20',
                                            default => 'bg-red-500/15 text-red-400 border-red-500/20',
                                        };
                                    @endphp
                                    <span class="inline-flex items-center px-2.5 py-0.5 text-[10px] font-bold rounded-full border uppercase tracking-wide {{ $statusColor }}">
                                        {{ $badge['label'] }}
                                    </span>
                                </td>
                                <td class="px-5 py-4 text-sm text-white/50 whitespace-nowrap hidden md:table-cell">
                                    {{ $sub->starts_at?->format('M d, Y') ?? '—' }}
                                </td>
                                <td class="px-5 py-4 text-sm text-white/50 whitespace-nowrap hidden md:table-cell">
                                    {{ $sub->ends_at?->format('M d, Y') ?? 'Never' }}
                                </td>
                                <td class="px-5 py-4 text-right whitespace-nowrap">
                                    @if($sub->isActive() && $sub->status !== 'cancelled')
                                        <form action="{{ route('plans.cancel-subscription', $sub) }}" method="POST" class="inline" onsubmit="return confirm('Cancel this subscription?')">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="text-xs font-medium text-red-400 hover:text-red-300 transition-colors">Cancel</button>
                                        </form>
                                    @elseif($sub->isCancelledButActive())
                                        <span class="text-xs text-amber-400/70">Cancelling</span>
                                    @else
                                        <span class="text-xs text-white/20">—</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-5 py-12 text-center text-sm text-white/40">No subscriptions yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($subscriptions->hasPages())
                <div class="px-5 py-3 border-t border-white/10">
                    {{ $subscriptions->links() }}
                </div>
            @endif
        </div>

    </div>
</div>
@endsection