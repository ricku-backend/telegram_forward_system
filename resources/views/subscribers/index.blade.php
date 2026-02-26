@extends('layouts.app')

@section('title', 'Subscribers')

@section('content')
<div class="space-y-6">
    {{-- Header --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">👥 Subscribers</h1>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Manage users subscribed to your plans</p>
        </div>
        <a href="{{ route('subscribers.create') }}" class="inline-flex items-center px-5 py-2.5 rounded-xl bg-gradient-to-r from-emerald-500 to-green-500 text-white font-medium text-sm shadow-lg shadow-emerald-500/25 hover:shadow-xl hover:-translate-y-0.5 transition-all duration-200">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Add Subscriber
        </a>
    </div>

    {{-- Stats --}}
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-3">
        @foreach([
            ['label' => 'Total', 'value' => $stats['total'], 'color' => 'blue', 'icon' => '👥'],
            ['label' => 'Active', 'value' => $stats['active'], 'color' => 'green', 'icon' => '✅'],
            ['label' => 'Expired', 'value' => $stats['expired'], 'color' => 'red', 'icon' => '❌'],
            ['label' => 'Trial', 'value' => $stats['trial'], 'color' => 'purple', 'icon' => '🆓'],
            ['label' => 'With Telegram', 'value' => $stats['with_telegram'], 'color' => 'cyan', 'icon' => '✈️'],
            ['label' => 'No Telegram', 'value' => $stats['without_telegram'], 'color' => 'amber', 'icon' => '⚠️'],
        ] as $stat)
        <div class="glass-card p-4 text-center">
            <div class="text-lg">{{ $stat['icon'] }}</div>
            <div class="text-2xl font-bold text-gray-900 dark:text-white">{{ $stat['value'] }}</div>
            <div class="text-xs text-gray-500 dark:text-gray-400">{{ $stat['label'] }}</div>
        </div>
        @endforeach
    </div>

    {{-- Filters --}}
    <div class="glass-card p-4">
        <form method="GET" class="flex flex-wrap gap-3 items-end">
            <div>
                <label class="block text-xs font-medium text-gray-500 dark:text-gray-400 mb-1">Search</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Name, email, @username..."
                       class="w-48 text-sm rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-emerald-500 focus:border-emerald-500">
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-500 dark:text-gray-400 mb-1">Status</label>
                <select name="status" class="text-sm rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-emerald-500 focus:border-emerald-500">
                    <option value="">All</option>
                    @foreach(['active' => '✅ Active', 'expired' => '❌ Expired', 'cancelled' => '⚠️ Cancelled', 'trial' => '🆓 Trial'] as $val => $lbl)
                        <option value="{{ $val }}" {{ request('status') === $val ? 'selected' : '' }}>{{ $lbl }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-500 dark:text-gray-400 mb-1">Plan</label>
                <select name="plan_id" class="text-sm rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-emerald-500 focus:border-emerald-500">
                    <option value="">All Plans</option>
                    @foreach($plans as $plan)
                        <option value="{{ $plan->id }}" {{ request('plan_id') == $plan->id ? 'selected' : '' }}>{{ $plan->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-500 dark:text-gray-400 mb-1">Telegram</label>
                <select name="has_telegram" class="text-sm rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-emerald-500 focus:border-emerald-500">
                    <option value="">All</option>
                    <option value="yes" {{ request('has_telegram') === 'yes' ? 'selected' : '' }}>✈️ Has Telegram ID</option>
                    <option value="no" {{ request('has_telegram') === 'no' ? 'selected' : '' }}>⚠️ No Telegram ID</option>
                </select>
            </div>
            <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-gray-800 dark:bg-gray-600 rounded-xl hover:bg-gray-700 transition">Filter</button>
            @if(request()->hasAny(['search','status','plan_id','has_telegram']))
                <a href="{{ route('subscribers.index') }}" class="px-4 py-2 text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white transition">Clear</a>
            @endif
        </form>
    </div>

    {{-- Table --}}
    <div class="glass-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 dark:bg-gray-800/50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase">Customer</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase">Plan</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase">Status</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase">Channels</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase">Expires</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase">Telegram</th>
                        <th class="px-4 py-3 text-right text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700/50">
                    @forelse($subscribers as $sub)
                    <tr class="hover:bg-gray-50/50 dark:hover:bg-gray-800/30 transition">
                        {{-- Customer --}}
                        <td class="px-4 py-3">
                            <div class="flex items-center space-x-3">
                                <div class="w-9 h-9 rounded-full bg-gradient-to-br from-emerald-400 to-green-500 flex items-center justify-center text-white text-xs font-bold flex-shrink-0">
                                    {{ $sub->initials }}
                                </div>
                                <div class="min-w-0">
                                    <a href="{{ route('subscribers.show', $sub) }}" class="text-sm font-medium text-gray-900 dark:text-white hover:text-emerald-600 dark:hover:text-emerald-400 truncate block">{{ $sub->customer_name }}</a>
                                    @if($sub->email)
                                        <p class="text-xs text-gray-500 dark:text-gray-400 truncate">{{ $sub->email }}</p>
                                    @endif
                                </div>
                            </div>
                        </td>

                        {{-- Plan --}}
                        <td class="px-4 py-3">
                            <span class="text-sm text-gray-700 dark:text-gray-300">{{ $sub->plan?->name ?? '—' }}</span>
                        </td>

                        {{-- Status --}}
                        <td class="px-4 py-3">
                            @php $badge = $sub->status_badge; @endphp
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium {{ $badge['bg'] }} {{ $badge['text'] }}">
                                {{ $badge['label'] }}
                            </span>
                        </td>

                        {{-- Channels --}}
                        <td class="px-4 py-3">
                            <div class="flex items-center space-x-1">
                                @if($sub->notify_via_notification)
                                    <span class="text-xs" title="In-app notification">🔔</span>
                                @endif
                                @if($sub->notify_via_email && $sub->email)
                                    <span class="text-xs" title="Email">📧</span>
                                @endif
                                @if($sub->notify_via_telegram && $sub->telegram_user_id)
                                    <span class="text-xs" title="Telegram">✈️</span>
                                @endif
                            </div>
                        </td>

                        {{-- Expires --}}
                        <td class="px-4 py-3">
                            @if($sub->expires_at)
                                @php $daysLeft = $sub->days_until_expiry; @endphp
                                <div class="text-xs">
                                    <span class="text-gray-700 dark:text-gray-300">{{ $sub->expires_at->format('M d, Y') }}</span>
                                    @if($daysLeft !== null)
                                        <br>
                                        @if($daysLeft > 7)
                                            <span class="text-green-600 dark:text-green-400">{{ $daysLeft }}d left</span>
                                        @elseif($daysLeft > 0)
                                            <span class="text-amber-600 dark:text-amber-400 font-medium">{{ $daysLeft }}d left</span>
                                        @elseif($daysLeft === 0)
                                            <span class="text-red-600 dark:text-red-400 font-bold">Today!</span>
                                        @else
                                            <span class="text-red-600 dark:text-red-400">{{ abs($daysLeft) }}d ago</span>
                                        @endif
                                    @endif
                                </div>
                            @else
                                <span class="text-xs text-gray-400">No expiry</span>
                            @endif
                        </td>

                        {{-- Telegram --}}
                        <td class="px-4 py-3">
                            @if($sub->telegram_user_id)
                                <div class="text-xs">
                                    <span class="text-emerald-600 dark:text-emerald-400 font-medium">✅ Linked</span>
                                    @if($sub->telegram_username)
                                        <br><span class="text-gray-500 dark:text-gray-400">@{{ $sub->telegram_username }}</span>
                                    @endif
                                </div>
                            @else
                                <span x-data="{ showLink: false }" class="relative">
                                    <button @click="showLink = !showLink" class="text-xs text-amber-600 dark:text-amber-400 hover:underline font-medium">⚠️ Link ID</button>
                                    <div x-show="showLink" @click.away="showLink = false" x-cloak x-transition
                                         class="absolute z-50 left-0 top-full mt-1 w-64 glass-card p-3 shadow-xl">
                                        <form action="{{ route('subscribers.link-telegram', $sub) }}" method="POST" class="space-y-2">
                                            @csrf
                                            <input type="text" name="telegram_user_id" placeholder="Telegram User ID" required
                                                   class="w-full text-xs rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white">
                                            <input type="text" name="telegram_username" placeholder="@username (optional)"
                                                   class="w-full text-xs rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white">
                                            <button type="submit" class="w-full text-xs px-3 py-1.5 bg-emerald-500 text-white rounded-lg hover:bg-emerald-600 transition">Link Telegram</button>
                                        </form>
                                    </div>
                                </span>
                            @endif
                        </td>

                        {{-- Actions --}}
                        <td class="px-4 py-3 text-right">
                            <div class="flex items-center justify-end space-x-1">
                                <form action="{{ route('subscribers.send-reminder', $sub) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="p-1.5 rounded-lg text-blue-500 hover:bg-blue-50 dark:hover:bg-blue-500/10 transition" title="Send Reminder">
                                        🔔
                                    </button>
                                </form>
                                <a href="{{ route('subscribers.show', $sub) }}" class="p-1.5 rounded-lg text-gray-500 hover:bg-gray-100 dark:hover:bg-gray-700/30 transition" title="View">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                </a>
                                <a href="{{ route('subscribers.edit', $sub) }}" class="p-1.5 rounded-lg text-amber-500 hover:bg-amber-50 dark:hover:bg-amber-500/10 transition" title="Edit">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-4 py-12 text-center">
                            <div class="text-gray-400 dark:text-gray-500">
                                <svg class="w-12 h-12 mx-auto mb-3 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                <p class="text-sm font-medium">No subscribers yet</p>
                                <p class="text-xs mt-1">Add your first subscriber or they'll appear automatically when plans are assigned.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($subscribers->hasPages())
        <div class="px-4 py-3 border-t border-gray-100 dark:border-gray-700/50">
            {{ $subscribers->withQueryString()->links() }}
        </div>
        @endif
    </div>
</div>
@endsection