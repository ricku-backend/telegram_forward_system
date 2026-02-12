@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="space-y-6">
    <!-- Stats Cards -->
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
        <!-- Total Bots -->
        <div class="bg-white overflow-hidden shadow-sm rounded-lg">
            <div class="p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-indigo-500 rounded-md p-3">
                        <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"/>
                        </svg>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Total Bots</dt>
                            <dd class="text-3xl font-semibold text-gray-900">{{ $stats['total_bots'] }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <!-- Active Bots -->
        <div class="bg-white overflow-hidden shadow-sm rounded-lg">
            <div class="p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-green-500 rounded-md p-3">
                        <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Active Bots</dt>
                            <dd class="text-3xl font-semibold text-gray-900">{{ $stats['active_bots'] }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Groups -->
        <div class="bg-white overflow-hidden shadow-sm rounded-lg">
            <div class="p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-yellow-500 rounded-md p-3">
                        <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Total Groups</dt>
                            <dd class="text-3xl font-semibold text-gray-900">{{ $stats['total_groups'] }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <!-- Forwards Today -->
        <div class="bg-white overflow-hidden shadow-sm rounded-lg">
            <div class="p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-blue-500 rounded-md p-3">
                        <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                        </svg>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Forwards Today</dt>
                            <dd class="text-3xl font-semibold text-gray-900">{{ $stats['total_forwards_today'] }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
        <!-- Recent Forwards -->
        <div class="bg-white shadow-sm rounded-lg">
            <div class="px-6 py-5 border-b border-gray-200">
                <h3 class="text-lg leading-6 font-medium text-gray-900">Recent Forwards</h3>
            </div>
            <div class="overflow-hidden">
                <ul role="list" class="divide-y divide-gray-200">
                    @forelse($recentForwards as $log)
                    <li class="px-6 py-4 hover:bg-gray-50">
                        <div class="flex items-start justify-between">
                            <div class="flex-1 min-w-0">
                                <!-- User info with message type -->
                                <div class="flex items-center flex-wrap gap-2 mb-2">
                                    <span class="text-sm font-semibold text-indigo-600">&#64;{{ $log->from_username }}</span>
                                    <span class="text-gray-300">•</span>
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-gray-100 text-gray-800">
                                        {{ $log->type_icon }} {{ ucfirst($log->message_type) }}
                                    </span>
                                </div>
                                
                                <!-- Keyword → Target Groups -->
                                <div class="flex items-center text-sm text-gray-600">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-blue-100 text-blue-800">
                                        {{ $log->keyword_used }}
                                    </span>
                                    <svg class="mx-2 h-4 w-4 text-gray-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                                    </svg>
                                    <span class="text-gray-900 font-medium">
                                        @if(count($log->target_groups) > 0)
                                            {{ implode(', ', array_slice($log->target_groups, 0, 2)) }}
                                            @if(count($log->target_groups) > 2)
                                                <span class="text-gray-500">+{{ count($log->target_groups) - 2 }} more</span>
                                            @endif
                                        @else
                                            {{ count($log->to_group_ids) }} {{ Str::plural('group', count($log->to_group_ids)) }}
                                        @endif
                                    </span>
                                </div>
                                
                                <!-- Message preview for text messages -->
                                @if($log->message_type === 'text' && $log->message_content)
                                <p class="mt-1 text-xs text-gray-500 truncate">
                                    "{{ Str::limit(trim(str_replace($log->keyword_used, '', $log->message_content)), 50) }}"
                                </p>
                                @endif
                            </div>
                            
                            <!-- Timestamp -->
                            <div class="flex-shrink-0 ml-4 text-right">
                                <div class="text-xs text-gray-500 whitespace-nowrap">
                                    {{ $log->forwarded_at->diffForHumans() }}
                                </div>
                                <div class="text-xs text-gray-400">
                                    {{ $log->forwarded_at->format('H:i') }}
                                </div>
                            </div>
                        </div>
                    </li>
                    @empty
                    <li class="px-6 py-12 text-center">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                        </svg>
                        <p class="mt-2 text-sm text-gray-500">No forwards yet</p>
                        <p class="text-xs text-gray-400 mt-1">Send a message with a keyword in your Telegram group</p>
                    </li>
                    @endforelse
                </ul>
            </div>
            
            <!-- View All Link -->
            @if($recentForwards->count() > 0)
            <div class="px-6 py-3 bg-gray-50 text-center border-t border-gray-200">
                <a href="{{ route('audit.index') }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-500 inline-flex items-center">
                    View all forwards
                    <svg class="ml-1 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>
            </div>
            @endif
        </div>

        <!-- Pending Scheduled -->
        <div class="bg-white shadow-sm rounded-lg">
            <div class="px-6 py-5 border-b border-gray-200">
                <h3 class="text-lg leading-6 font-medium text-gray-900">Upcoming Scheduled Messages</h3>
            </div>
            <div class="overflow-hidden">
                <ul role="list" class="divide-y divide-gray-200">
                    @forelse($pendingScheduled as $scheduled)
                    <li class="px-6 py-4 hover:bg-gray-50">
                        <div class="flex items-center justify-between">
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-gray-900 truncate">
                                    {{ Str::limit($scheduled->message_content, 50) }}
                                </p>
                                <p class="text-sm text-gray-500">
                                    By: {{ $scheduled->created_by_username ?? 'Unknown' }} → {{ count($scheduled->target_group_ids) }} {{ Str::plural('group', count($scheduled->target_group_ids)) }}
                                </p>
                            </div>
                            <div class="flex-shrink-0 ml-4 text-right">
                                <div class="text-xs font-medium text-orange-600">
                                    {{ $scheduled->scheduled_at->format('M d, H:i') }}
                                </div>
                                <div class="text-xs text-gray-400">
                                    {{ $scheduled->scheduled_at->diffForHumans() }}
                                </div>
                            </div>
                        </div>
                    </li>
                    @empty
                    <li class="px-6 py-12 text-center">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <p class="mt-2 text-sm text-gray-500">No scheduled messages</p>
                        <p class="text-xs text-gray-400 mt-1">Use #schedule YYYY-MM-DD HH:MM message in Telegram</p>
                    </li>
                    @endforelse
                </ul>
            </div>
            
            <!-- View All Link -->
            @if($pendingScheduled->count() > 0)
            <div class="px-6 py-3 bg-gray-50 text-center border-t border-gray-200">
                <a href="{{ route('scheduled.index') }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-500 inline-flex items-center">
                    View all scheduled
                    <svg class="ml-1 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
