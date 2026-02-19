@extends('layouts.app')

@section('title', 'Scheduled Message Details')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div>
        <a href="{{ route('scheduled.index') }}" class="inline-flex items-center text-sm text-gray-500 dark:text-gray-400 hover:text-blue-600 dark:hover:text-blue-400 transition-colors">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Back to Scheduled
        </a>
    </div>

    @php $badge = $scheduled->status_badge; @endphp

    <div class="glass-card overflow-hidden">
        <div class="px-6 py-5 border-b border-gray-200 dark:border-gray-700 bg-gradient-to-r from-blue-50/50 to-cyan-50/30 dark:from-blue-900/20 dark:to-cyan-900/10">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="w-12 h-12 rounded-xl flex items-center justify-center text-xl
                        {{ $scheduled->message_type === 'photo' ? 'bg-green-100 dark:bg-green-500/15' : '' }}
                        {{ $scheduled->message_type === 'video' ? 'bg-purple-100 dark:bg-purple-500/15' : '' }}
                        {{ $scheduled->message_type === 'document' ? 'bg-orange-100 dark:bg-orange-500/15' : '' }}
                        {{ $scheduled->message_type === 'audio' ? 'bg-pink-100 dark:bg-pink-500/15' : '' }}
                        {{ $scheduled->message_type === 'text' ? 'bg-blue-100 dark:bg-blue-500/15' : '' }}
                        {{ $scheduled->message_type === 'animation' ? 'bg-indigo-100 dark:bg-indigo-500/15' : '' }}">
                        {{ $scheduled->type_icon }}
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Scheduled Message Details</h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400">{{ ucfirst($scheduled->message_type) }} message</p>
                    </div>
                </div>
                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium {{ $badge['bg'] }} {{ $badge['text'] }}">
                    {{ $badge['icon'] }} {{ $badge['label'] }}
                </span>
            </div>
        </div>

        <div class="px-6 py-5 space-y-5">
            {{-- Schedule Info --}}
            <div class="grid grid-cols-2 gap-4">
                <div class="p-4 rounded-xl bg-gray-50/50 dark:bg-gray-800/30 ring-1 ring-gray-200/60 dark:ring-gray-700/40">
                    <h4 class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1">Scheduled For</h4>
                    <p class="text-sm font-semibold text-gray-900 dark:text-white">{{ $scheduled->scheduled_at->format('M d, Y H:i') }}</p>
                    <p class="text-xs text-gray-500 dark:text-gray-400">{{ $scheduled->scheduled_at->diffForHumans() }}</p>
                </div>
                <div class="p-4 rounded-xl bg-gray-50/50 dark:bg-gray-800/30 ring-1 ring-gray-200/60 dark:ring-gray-700/40">
                    <h4 class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1">Bot</h4>
                    <p class="text-sm font-semibold text-gray-900 dark:text-white">{{ $scheduled->telegramBot->name ?? 'Unknown' }}</p>
                </div>
                <div class="p-4 rounded-xl bg-gray-50/50 dark:bg-gray-800/30 ring-1 ring-gray-200/60 dark:ring-gray-700/40">
                    <h4 class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1">Created By</h4>
                    <p class="text-sm font-semibold text-gray-900 dark:text-white">{{ $scheduled->created_by_username ?? 'Unknown' }}</p>
                </div>
                <div class="p-4 rounded-xl bg-gray-50/50 dark:bg-gray-800/30 ring-1 ring-gray-200/60 dark:ring-gray-700/40">
                    <h4 class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1">Message Type</h4>
                    <p class="text-sm font-semibold text-gray-900 dark:text-white">{{ $scheduled->type_icon }} {{ ucfirst($scheduled->message_type) }}</p>
                </div>
            </div>

            @if($scheduled->is_sent && $scheduled->sent_at)
            <div class="p-4 rounded-xl bg-green-50 dark:bg-green-900/10 ring-1 ring-green-200/60 dark:ring-green-700/30">
                <p class="text-sm text-green-700 dark:text-green-400 font-medium">✓ Sent at {{ $scheduled->sent_at->format('F d, Y H:i:s') }}</p>
            </div>
            @endif

            {{-- Media Preview --}}
            @if($scheduled->has_media)
            <div>
                <h4 class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-3">Attached Media</h4>
                <div class="rounded-xl overflow-hidden ring-1 ring-gray-200/60 dark:ring-gray-700/40 bg-gray-50 dark:bg-gray-800/30 p-4">
                    @if($scheduled->media_url && in_array($scheduled->message_type, ['photo', 'animation']))
                    <div class="flex justify-center mb-3">
                        <img src="{{ $scheduled->media_url }}" alt="Media preview" class="max-h-64 rounded-lg object-contain">
                    </div>
                    @elseif($scheduled->media_url && $scheduled->message_type === 'video')
                    <div class="flex justify-center mb-3">
                        <video controls preload="metadata" class="max-h-64 rounded-lg">
                            <source src="{{ $scheduled->media_url }}" type="{{ $scheduled->media_mime_type ?? 'video/mp4' }}">
                        </video>
                    </div>
                    @elseif($scheduled->media_url && $scheduled->message_type === 'audio')
                    <audio controls preload="metadata" class="w-full mb-3">
                        <source src="{{ $scheduled->media_url }}" type="{{ $scheduled->media_mime_type ?? 'audio/mpeg' }}">
                    </audio>
                    @endif

                    <div class="flex items-center space-x-3">
                        <span class="text-xl">{{ $scheduled->type_icon }}</span>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-gray-900 dark:text-white truncate">{{ $scheduled->media_file_name ?? 'Media file' }}</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400">
                                {{ $scheduled->media_mime_type }}
                                @if($scheduled->media_file_size_human) • {{ $scheduled->media_file_size_human }} @endif
                            </p>
                        </div>
                        @if($scheduled->media_url)
                        <a href="{{ $scheduled->media_url }}" target="_blank" class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-medium text-blue-600 dark:text-blue-400 ring-1 ring-blue-200 dark:ring-blue-700 hover:bg-blue-50 dark:hover:bg-blue-900/20 transition-colors">
                            View
                        </a>
                        @endif
                    </div>
                </div>
            </div>
            @endif

            {{-- Message Content --}}
            @if($scheduled->message_content)
            <div>
                <h4 class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-2">
                    {{ $scheduled->message_type === 'text' ? 'Message' : 'Caption' }}
                </h4>
                <div class="p-3 rounded-xl bg-gray-50 dark:bg-gray-800/50 ring-1 ring-gray-200/60 dark:ring-gray-700/40">
                    <p class="text-sm text-gray-900 dark:text-gray-300 whitespace-pre-wrap">{{ $scheduled->message_content }}</p>
                </div>
            </div>
            @endif

            {{-- Target Groups --}}
            <div>
                <h4 class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-2">Target Groups ({{ count($scheduled->target_group_ids) }})</h4>
                <div class="flex flex-wrap gap-2">
                    @foreach($scheduled->target_group_names as $name)
                    <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-medium bg-blue-100 dark:bg-blue-500/15 text-blue-700 dark:text-blue-400 ring-1 ring-blue-200/60 dark:ring-blue-700/30">{{ $name }}</span>
                    @endforeach
                    @if(empty($scheduled->target_group_names))
                    <span class="text-sm text-gray-500 dark:text-gray-400">{{ count($scheduled->target_group_ids) }} group(s) selected</span>
                    @endif
                </div>
            </div>

            {{-- Actions --}}
            @if(!$scheduled->is_sent)
            <div class="pt-4 border-t border-gray-200 dark:border-gray-700 flex justify-between items-center">
                <a href="{{ route('scheduled.index') }}" class="text-sm text-gray-500 dark:text-gray-400 hover:text-gray-700">← Back to list</a>
                @can('manage_scheduled_forwards')
                <div class="flex items-center space-x-3">
                    <a href="{{ route('scheduled.edit', $scheduled) }}" class="px-4 py-2 rounded-xl text-sm font-medium text-gray-700 dark:text-gray-300 ring-1 ring-gray-200 dark:ring-gray-700 hover:bg-gray-100 dark:hover:bg-gray-700/50 transition-colors">Edit</a>
                    <form action="{{ route('scheduled.destroy', $scheduled) }}" method="POST" onsubmit="return confirm('Delete this scheduled message?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-4 py-2 rounded-xl text-sm font-medium text-red-600 dark:text-red-400 ring-1 ring-red-200 dark:ring-red-700 hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors">Delete</button>
                    </form>
                </div>
                @endcan
            </div>
            @endif
        </div>
    </div>
</div>
@endsection