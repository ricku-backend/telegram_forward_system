@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="space-y-6">
    <!-- Stats Cards -->
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
        <div class="bg-white dark:bg-gray-800/50 overflow-hidden shadow-sm rounded-lg">
            <div class="p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-indigo-500 rounded-md p-3">
                        <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"/></svg>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400 truncate">Total Bots</dt>
                            <dd class="text-3xl font-semibold text-gray-900 dark:text-white">{{ $stats['total_bots'] }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>
        <div class="bg-white dark:bg-gray-800/50 overflow-hidden shadow-sm rounded-lg">
            <div class="p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-green-500 rounded-md p-3">
                        <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400 truncate">Active Bots</dt>
                            <dd class="text-3xl font-semibold text-gray-900 dark:text-white">{{ $stats['active_bots'] }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>
        <div class="bg-white dark:bg-gray-800/50 overflow-hidden shadow-sm rounded-lg">
            <div class="p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-yellow-500 rounded-md p-3">
                        <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400 truncate">Total Groups</dt>
                            <dd class="text-3xl font-semibold text-gray-900 dark:text-white">{{ $stats['total_groups'] }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>
        <div class="bg-white dark:bg-gray-800/50 overflow-hidden shadow-sm rounded-lg">
            <div class="p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-blue-500 rounded-md p-3">
                        <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400 truncate">Forwards Today</dt>
                            <dd class="text-3xl font-semibold text-gray-900 dark:text-white">{{ $stats['total_forwards_today'] }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
        <!-- Recent Forwards -->
        <div class="bg-white dark:bg-gray-800/50 shadow-sm rounded-lg">
            <div class="px-6 py-5 border-b border-gray-200 dark:border-gray-700">
                <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-white">Recent Forwards</h3>
            </div>
            <div class="overflow-hidden">
                <ul role="list" class="divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse($recentForwards as $log)
                    <li class="px-6 py-4 hover:bg-gray-50 dark:hover:bg-gray-700/30">
                        <div class="flex items-start space-x-3">
                            <x-telegram-avatar :avatar-url="$log->from_avatar_url" :username="$log->from_username" size="md" />
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center flex-wrap gap-2">
                                        <span class="text-sm font-semibold text-indigo-600 dark:text-indigo-400">&#64;{{ $log->from_username }}</span>
                                        <span class="text-gray-300 dark:text-gray-600">•</span>
                                        @php
                                            $dashTypeBg = match($log->message_type) {
                                                'photo' => 'bg-green-100 dark:bg-green-500/15 text-green-700 dark:text-green-400',
                                                'video', 'video_note' => 'bg-purple-100 dark:bg-purple-500/15 text-purple-700 dark:text-purple-400',
                                                'document' => 'bg-orange-100 dark:bg-orange-500/15 text-orange-700 dark:text-orange-400',
                                                'audio', 'voice' => 'bg-pink-100 dark:bg-pink-500/15 text-pink-700 dark:text-pink-400',
                                                default => 'bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-300',
                                            };
                                        @endphp
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium {{ $dashTypeBg }}">
                                            {{ $log->type_icon }} {{ ucfirst($log->message_type) }}
                                        </span>
                                    </div>
                                    <div class="flex-shrink-0 ml-4 text-right">
                                        <div class="text-xs text-gray-500 dark:text-gray-400 whitespace-nowrap">{{ $log->forwarded_at->diffForHumans() }}</div>
                                        <div class="text-xs text-gray-400 dark:text-gray-500">{{ $log->forwarded_at->format('H:i') }}</div>
                                    </div>
                                </div>

                                <div class="mt-1 flex items-center text-sm text-gray-600 dark:text-gray-400">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-blue-100 dark:bg-blue-500/15 text-blue-800 dark:text-blue-400">{{ $log->keyword_used }}</span>
                                    <svg class="mx-2 h-4 w-4 text-gray-400 dark:text-gray-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                                    <span class="text-gray-900 dark:text-gray-300 font-medium truncate">
                                        @if(count($log->target_groups) > 0)
                                            {{ implode(', ', array_slice($log->target_groups, 0, 2)) }}
                                            @if(count($log->target_groups) > 2)
                                                <span class="text-gray-500 dark:text-gray-400">+{{ count($log->target_groups) - 2 }} more</span>
                                            @endif
                                        @else
                                            {{ count($log->to_group_ids) }} {{ Str::plural('group', count($log->to_group_ids)) }}
                                        @endif
                                    </span>
                                </div>

                                {{-- Media thumbnail in dashboard --}}
                                @if($log->has_media && $log->media_file_id)
                                    @if($log->message_type === 'photo' || ($log->media_thumbnail_file_id && in_array($log->message_type, ['video', 'animation', 'video_note', 'sticker'])))
                                    <div class="mt-2">
                                        <a href="{{ route('audit.show', $log) }}" class="block">
                                            <img src="{{ route('media.show', ['log' => $log->id, 'type' => $log->message_type === 'photo' ? 'thumb' : 'thumb']) }}"
                                                 alt="{{ ucfirst($log->message_type) }}"
                                                 class="h-20 max-w-[140px] rounded-lg object-cover ring-1 ring-gray-200 dark:ring-gray-700 {{ $log->message_type === 'video_note' ? 'rounded-full h-16 w-16' : '' }}"
                                                 loading="lazy">
                                            @if(in_array($log->message_type, ['video', 'animation', 'video_note']))
                                            <div class="relative -mt-20 ml-1">
                                                <span class="inline-flex items-center px-1.5 py-0.5 rounded bg-black/60 text-white text-xs">
                                                    ▶ {{ $log->media_duration_formatted }}
                                                </span>
                                            </div>
                                            <div class="h-14"></div>
                                            @endif
                                        </a>
                                    </div>
                                    @elseif($log->message_type === 'document')
                                    <div class="mt-1 flex items-center text-xs text-gray-500 dark:text-gray-400">
                                        <svg class="w-3.5 h-3.5 mr-1 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                        {{ $log->media_file_name ?? 'Document' }} • {{ $log->media_file_size_human }}
                                    </div>
                                    @elseif(in_array($log->message_type, ['audio', 'voice']))
                                    <div class="mt-1 flex items-center text-xs text-gray-500 dark:text-gray-400">
                                        <svg class="w-3.5 h-3.5 mr-1 text-pink-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2z"/></svg>
                                        {{ $log->message_type === 'voice' ? 'Voice' : ($log->media_file_name ?? 'Audio') }} • {{ $log->media_duration_formatted }} • {{ $log->media_file_size_human }}
                                    </div>
                                    @endif
                                @elseif($log->message_type === 'text' && $log->message_content)
                                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400 truncate">
                                    "{{ Str::limit(trim(str_replace($log->keyword_used, '', $log->message_content)), 50) }}"
                                </p>
                                @endif
                            </div>
                        </div>
                    </li>
                    @empty
                    <li class="px-6 py-12 text-center">
                        <svg class="mx-auto h-12 w-12 text-gray-400 dark:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                        <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">No forwards yet</p>
                        <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">Send a message with a keyword in your Telegram group</p>
                    </li>
                    @endforelse
                </ul>
            </div>
            @if($recentForwards->count() > 0)
            <div class="px-6 py-3 bg-gray-50 dark:bg-gray-800/30 text-center border-t border-gray-200 dark:border-gray-700">
                <a href="{{ route('audit.index') }}" class="text-sm font-medium text-indigo-600 dark:text-indigo-400 hover:text-indigo-500 inline-flex items-center">
                    View all forwards
                    <svg class="ml-1 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>
            @endif
        </div>

        <!-- Pending Scheduled -->
        <div class="bg-white dark:bg-gray-800/50 shadow-sm rounded-lg">
            <div class="px-6 py-5 border-b border-gray-200 dark:border-gray-700">
                <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-white">Upcoming Scheduled Messages</h3>
            </div>
            <div class="overflow-hidden">
                <ul role="list" class="divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse($pendingScheduled as $scheduled)
                    <li class="px-6 py-4 hover:bg-gray-50 dark:hover:bg-gray-700/30">
                        <div class="flex items-center justify-between">
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-gray-900 dark:text-white truncate">{{ Str::limit($scheduled->message_content, 50) }}</p>
                                <p class="text-sm text-gray-500 dark:text-gray-400">By: {{ $scheduled->created_by_username ?? 'Unknown' }} → {{ count($scheduled->target_group_ids) }} {{ Str::plural('group', count($scheduled->target_group_ids)) }}</p>
                            </div>
                            <div class="flex-shrink-0 ml-4 text-right">
                                <div class="text-xs font-medium text-orange-600 dark:text-orange-400">{{ $scheduled->scheduled_at->format('M d, H:i') }}</div>
                                <div class="text-xs text-gray-400 dark:text-gray-500">{{ $scheduled->scheduled_at->diffForHumans() }}</div>
                            </div>
                        </div>
                    </li>
                    @empty
                    <li class="px-6 py-12 text-center">
                        <svg class="mx-auto h-12 w-12 text-gray-400 dark:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">No scheduled messages</p>
                        <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">Use /schedule YYYY-MM-DD HH:MM message in Telegram</p>
                    </li>
                    @endforelse
                </ul>
            </div>
            @if($pendingScheduled->count() > 0)
            <div class="px-6 py-3 bg-gray-50 dark:bg-gray-800/30 text-center border-t border-gray-200 dark:border-gray-700">
                <a href="{{ route('scheduled.index') }}" class="text-sm font-medium text-indigo-600 dark:text-indigo-400 hover:text-indigo-500 inline-flex items-center">
                    View all scheduled
                    <svg class="ml-1 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>
            @endif
        </div>
    </div>
</div>

{{-- ══════════════════════════════════════════════════════════════
     FREE TRIAL POPUP — shows for users with no active subscription
     (first-time register, or no subscription yet)
     ══════════════════════════════════════════════════════════════ --}}
@if(!empty($showTrialOffer) && $showTrialOffer)
<div x-data="{ showTrialPopup: true }" x-show="showTrialPopup" x-cloak
     class="fixed inset-0 z-[100] overflow-y-auto"
     x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
     x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">

    {{-- Backdrop --}}
    <div class="fixed inset-0 bg-gray-900/50 dark:bg-black/70 backdrop-blur-sm" @click="showTrialPopup = false"></div>

    {{-- Modal --}}
    <div class="relative min-h-screen flex items-center justify-center p-4">
        <div class="relative w-full max-w-2xl rounded-3xl overflow-hidden shadow-2xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-white/10"
             x-show="showTrialPopup" x-transition
             @click.away="showTrialPopup = false">

            {{-- Close button --}}
            <button @click="showTrialPopup = false"
                    class="absolute top-4 right-4 z-10 p-2 rounded-xl text-gray-400 dark:text-white/40 hover:text-gray-700 dark:hover:text-white hover:bg-gray-100 dark:hover:bg-white/10 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>

            {{-- Header --}}
            <div class="relative px-8 pt-8 pb-6 text-center bg-gradient-to-br from-blue-500/10 via-cyan-500/5 to-purple-500/10 dark:from-blue-500/20 dark:via-cyan-500/10 dark:to-purple-500/20">
                <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-blue-500 to-cyan-500 flex items-center justify-center mx-auto mb-4 shadow-lg shadow-blue-500/30">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7"/></svg>
                </div>
                <h2 class="text-2xl font-extrabold text-gray-900 dark:text-white mb-2">🎉 Welcome! Start Your Free Trial</h2>
                <p class="text-sm text-gray-600 dark:text-gray-400 max-w-md mx-auto">You don't have an active subscription yet. Choose a plan below to get started — or explore with a free plan!</p>
            </div>

            {{-- Plans --}}
            <div class="px-8 py-6">
                @php $planCount = min($trialPlans->count(), 3); @endphp
                <div class="grid grid-cols-1 {{ $planCount >= 2 ? 'sm:grid-cols-2' : '' }} {{ $planCount >= 3 ? 'lg:grid-cols-3' : '' }} gap-4">
                    @foreach($trialPlans as $plan)
                    <a href="{{ route('plans.index') }}"
                       class="block p-5 rounded-2xl border transition-all duration-200 hover:shadow-lg hover:-translate-y-0.5
                              {{ ($plan->is_popular ?? false) ? 'border-blue-300 dark:border-blue-500/30 bg-blue-50/50 dark:bg-blue-500/10 ring-2 ring-blue-500/20' : 'border-gray-200 dark:border-white/10 bg-gray-50/50 dark:bg-white/5 hover:border-blue-200 dark:hover:border-blue-500/20' }}">

                        @if($plan->is_popular ?? false)
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-gradient-to-r from-blue-500 to-cyan-500 text-white mb-2">⭐ Popular</span>
                        @endif

                        <h3 class="text-base font-bold text-gray-900 dark:text-white">{{ $plan->name }}</h3>
                        <div class="flex items-baseline mt-1 mb-2">
                            <span class="text-2xl font-black text-gray-900 dark:text-white">{{ $plan->formatted_price }}</span>
                            @if($plan->billing_label)
                            <span class="ml-1 text-xs text-gray-500 dark:text-gray-400">{{ $plan->billing_label }}</span>
                            @endif
                        </div>
                        @if($plan->description)
                        <p class="text-xs text-gray-500 dark:text-gray-400 line-clamp-2">{{ $plan->description }}</p>
                        @endif
                    </a>
                    @endforeach
                </div>

                <div class="mt-6 flex flex-col sm:flex-row items-center justify-center gap-3">
                    <a href="{{ route('plans.index') }}"
                       class="w-full sm:w-auto inline-flex items-center justify-center px-6 py-3 rounded-xl bg-gradient-to-r from-blue-500 to-cyan-500 text-white font-bold text-sm shadow-lg shadow-blue-500/25 hover:shadow-xl hover:-translate-y-0.5 transition-all duration-200">
                        View All Plans & Subscribe
                        <svg class="ml-2 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                    </a>
                    <button @click="showTrialPopup = false"
                            class="w-full sm:w-auto px-6 py-3 rounded-xl text-sm font-medium text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-white hover:bg-gray-100 dark:hover:bg-white/10 transition-colors">
                        Maybe Later
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endif
@endsection