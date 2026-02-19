@extends('layouts.app')

@section('title', 'Scheduled Messages')

@section('content')
<div class="space-y-6">
    {{-- Header --}}
    <div class="sm:flex sm:items-center sm:justify-between">
        <div>
            <h2 class="text-2xl sm:text-3xl font-bold bg-gradient-to-r from-blue-600 via-blue-700 to-cyan-600 dark:from-blue-400 dark:via-blue-500 dark:to-cyan-400 bg-clip-text text-transparent">
                Scheduled Messages
            </h2>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Manage and schedule message forwards with media support</p>
        </div>
        @can('manage_scheduled_forwards')
        <div class="mt-4 sm:mt-0">
            <a href="{{ route('scheduled.create') }}" class="inline-flex items-center px-5 py-2.5 rounded-xl bg-gradient-to-r from-blue-500 to-cyan-500 text-white font-medium text-sm shadow-lg shadow-blue-500/25 hover:shadow-xl hover:-translate-y-0.5 transition-all duration-200">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Schedule Message
            </a>
        </div>
        @endcan
    </div>

    {{-- Filters --}}
    <div class="glass-card overflow-hidden">
        <div class="p-4">
            <form method="GET" class="flex flex-wrap gap-3 items-end">
                <div>
                    <label class="block text-xs font-medium text-gray-500 dark:text-gray-400 mb-1">Status</label>
                    <select name="status" class="px-3 py-2 rounded-xl border border-gray-300 dark:border-gray-600 bg-white/50 dark:bg-gray-800/50 text-gray-900 dark:text-white text-sm focus:ring-2 focus:ring-blue-500">
                        <option value="">All Status</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>⏳ Pending</option>
                        <option value="sent" {{ request('status') == 'sent' ? 'selected' : '' }}>✓ Sent</option>
                        <option value="overdue" {{ request('status') == 'overdue' ? 'selected' : '' }}>⚠ Overdue</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-500 dark:text-gray-400 mb-1">Bot</label>
                    <select name="bot_id" class="px-3 py-2 rounded-xl border border-gray-300 dark:border-gray-600 bg-white/50 dark:bg-gray-800/50 text-gray-900 dark:text-white text-sm focus:ring-2 focus:ring-blue-500">
                        <option value="">All Bots</option>
                        @foreach($bots as $bot)
                        <option value="{{ $bot->id }}" {{ request('bot_id') == $bot->id ? 'selected' : '' }}>{{ $bot->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-500 dark:text-gray-400 mb-1">Type</label>
                    <select name="type" class="px-3 py-2 rounded-xl border border-gray-300 dark:border-gray-600 bg-white/50 dark:bg-gray-800/50 text-gray-900 dark:text-white text-sm focus:ring-2 focus:ring-blue-500">
                        <option value="">All Types</option>
                        <option value="text" {{ request('type') == 'text' ? 'selected' : '' }}>💬 Text</option>
                        <option value="photo" {{ request('type') == 'photo' ? 'selected' : '' }}>📷 Photo</option>
                        <option value="video" {{ request('type') == 'video' ? 'selected' : '' }}>🎥 Video</option>
                        <option value="document" {{ request('type') == 'document' ? 'selected' : '' }}>📄 Document</option>
                        <option value="audio" {{ request('type') == 'audio' ? 'selected' : '' }}>🎵 Audio</option>
                    </select>
                </div>
                <button type="submit" class="px-4 py-2 rounded-xl text-sm font-medium text-gray-700 dark:text-gray-300 ring-1 ring-gray-200 dark:ring-gray-700 hover:bg-gray-100 dark:hover:bg-gray-700/50 transition-colors">
                    Filter
                </button>
                @if(request()->hasAny(['status', 'bot_id', 'type']))
                <a href="{{ route('scheduled.index') }}" class="px-4 py-2 rounded-xl text-sm text-gray-500 dark:text-gray-400 hover:text-red-500 transition-colors">Clear</a>
                @endif
            </form>
        </div>
    </div>

    {{-- List --}}
    <div class="space-y-3">
        @forelse($scheduled as $item)
        @php $badge = $item->status_badge; @endphp
        <div class="glass-card overflow-hidden hover:ring-2 hover:ring-blue-300/50 dark:hover:ring-blue-600/30 transition-all">
            <div class="p-5">
                <div class="flex items-start space-x-4">
                    {{-- Type Icon --}}
                    <div class="flex-shrink-0">
                        <div class="w-12 h-12 rounded-xl flex items-center justify-center text-xl
                            {{ $item->message_type === 'photo' ? 'bg-green-100 dark:bg-green-500/15' : '' }}
                            {{ $item->message_type === 'video' ? 'bg-purple-100 dark:bg-purple-500/15' : '' }}
                            {{ $item->message_type === 'document' ? 'bg-orange-100 dark:bg-orange-500/15' : '' }}
                            {{ $item->message_type === 'audio' ? 'bg-pink-100 dark:bg-pink-500/15' : '' }}
                            {{ $item->message_type === 'text' ? 'bg-blue-100 dark:bg-blue-500/15' : '' }}
                            {{ $item->message_type === 'animation' ? 'bg-indigo-100 dark:bg-indigo-500/15' : '' }}">
                            {{ $item->type_icon }}
                        </div>
                    </div>

                    {{-- Content --}}
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center justify-between mb-1">
                            <div class="flex items-center space-x-2">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium {{ $badge['bg'] }} {{ $badge['text'] }}">
                                    {{ $badge['icon'] }} {{ $badge['label'] }}
                                </span>
                                <span class="text-xs text-gray-500 dark:text-gray-400">{{ $item->telegramBot->name ?? 'Unknown Bot' }}</span>
                            </div>
                            <div class="text-right">
                                <p class="text-sm font-medium text-gray-900 dark:text-white">{{ $item->scheduled_at->format('M d, Y') }}</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">{{ $item->scheduled_at->format('H:i') }} • {{ $item->scheduled_at->diffForHumans() }}</p>
                            </div>
                        </div>

                        {{-- Message preview --}}
                        <p class="text-sm text-gray-900 dark:text-gray-300 mb-2 line-clamp-2">
                            {{ $item->message_content ?: ($item->has_media ? '[' . ucfirst($item->message_type) . ']' : 'No content') }}
                        </p>

                        {{-- Media file info --}}
                        @if($item->has_media)
                        <div class="flex items-center text-xs text-gray-500 dark:text-gray-400 mb-2">
                            <span class="mr-1">{{ $item->type_icon }}</span>
                            <span>{{ $item->media_file_name ?? ucfirst($item->message_type) }}</span>
                            @if($item->media_file_size_human)
                            <span class="mx-1">•</span>
                            <span>{{ $item->media_file_size_human }}</span>
                            @endif
                        </div>
                        @endif

                        {{-- Target groups --}}
                        <div class="flex items-center flex-wrap gap-1.5">
                            <span class="text-xs text-gray-500 dark:text-gray-400">→</span>
                            @php $groupNames = $item->target_group_names; @endphp
                            @foreach(array_slice($groupNames, 0, 3) as $name)
                            <span class="inline-flex items-center px-2 py-0.5 rounded-lg text-xs font-medium bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300">{{ $name }}</span>
                            @endforeach
                            @if(count($groupNames) > 3)
                            <span class="text-xs text-gray-400">+{{ count($groupNames) - 3 }} more</span>
                            @elseif(count($groupNames) === 0)
                            <span class="text-xs text-gray-400">{{ count($item->target_group_ids) }} group(s)</span>
                            @endif
                        </div>

                        {{-- Created by --}}
                        <p class="mt-1 text-xs text-gray-400 dark:text-gray-500">By: {{ $item->created_by_username ?? 'Unknown' }}</p>

                        @if($item->is_sent && $item->sent_at)
                        <p class="mt-1 text-xs text-green-600 dark:text-green-400">✓ Sent at {{ $item->sent_at->format('M d, H:i') }}</p>
                        @endif
                    </div>

                    {{-- Actions --}}
                    <div class="flex-shrink-0 flex items-center space-x-1">
                        <a href="{{ route('scheduled.show', $item) }}" class="p-2 rounded-lg text-gray-400 hover:text-blue-600 dark:hover:text-blue-400 hover:bg-blue-50 dark:hover:bg-blue-900/20 transition-colors" title="View">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        </a>
                        @if(!$item->is_sent)
                        @can('manage_scheduled_forwards')
                        <a href="{{ route('scheduled.edit', $item) }}" class="p-2 rounded-lg text-gray-400 hover:text-amber-600 dark:hover:text-amber-400 hover:bg-amber-50 dark:hover:bg-amber-900/20 transition-colors" title="Edit">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                        </a>
                        <form action="{{ route('scheduled.destroy', $item) }}" method="POST" class="inline" onsubmit="return confirm('Delete this scheduled message?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="p-2 rounded-lg text-gray-400 hover:text-red-600 dark:hover:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors" title="Delete">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </form>
                        @endcan
                        @endif
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="glass-card overflow-hidden">
            <div class="p-12 text-center">
                <svg class="mx-auto h-12 w-12 text-gray-400 dark:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <h3 class="mt-3 text-sm font-medium text-gray-900 dark:text-white">No scheduled messages</h3>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Schedule your first message to send later.</p>
                @can('manage_scheduled_forwards')
                <a href="{{ route('scheduled.create') }}" class="mt-4 inline-flex items-center px-4 py-2 rounded-xl bg-gradient-to-r from-blue-500 to-cyan-500 text-white text-sm font-medium shadow-lg shadow-blue-500/25 hover:shadow-xl transition-all">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Schedule Message
                </a>
                @endcan
            </div>
        </div>
        @endforelse
    </div>

    @if($scheduled->hasPages())
    <div class="mt-4">
        {{ $scheduled->withQueryString()->links() }}
    </div>
    @endif
</div>
@endsection