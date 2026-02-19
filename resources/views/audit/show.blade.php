@extends('layouts.app')

@section('title', 'Log Details')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('audit.index') }}" class="inline-flex items-center text-sm text-gray-500 dark:text-gray-400 hover:text-blue-600 dark:hover:text-blue-400 transition-colors">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Back to Audit Logs
        </a>
    </div>

    <div class="glass-card overflow-hidden">
        <div class="px-6 py-5 border-b border-gray-200 dark:border-gray-700 bg-gradient-to-r from-blue-50/50 to-cyan-50/30 dark:from-blue-900/20 dark:to-cyan-900/10">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <x-telegram-avatar :avatar-url="$log->from_avatar_url" :username="$log->from_username" size="lg" />
                    <div>
                        <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-white">Forward Log Details</h3>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ $log->forwarded_at->format('F d, Y \a\t H:i:s') }}</p>
                    </div>
                </div>
                <div class="flex items-center space-x-2">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 dark:bg-blue-500/15 text-blue-800 dark:text-blue-400">
                        {{ $log->keyword_used }}
                    </span>
                    @php
                        $typeBg = match($log->message_type) {
                            'photo' => 'bg-green-100 dark:bg-green-500/15 text-green-700 dark:text-green-400',
                            'video', 'video_note' => 'bg-purple-100 dark:bg-purple-500/15 text-purple-700 dark:text-purple-400',
                            'document' => 'bg-orange-100 dark:bg-orange-500/15 text-orange-700 dark:text-orange-400',
                            'audio', 'voice' => 'bg-pink-100 dark:bg-pink-500/15 text-pink-700 dark:text-pink-400',
                            default => 'bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300',
                        };
                    @endphp
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $typeBg }}">
                        {{ $log->message_type_icon }} {{ ucfirst($log->message_type) }}
                    </span>
                </div>
            </div>
        </div>

        <div class="px-6 py-5 space-y-5">
            <div class="grid grid-cols-2 gap-4">
                <div class="p-4 rounded-xl bg-gray-50/50 dark:bg-gray-800/30 ring-1 ring-gray-200/60 dark:ring-gray-700/40">
                    <h4 class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1">From User</h4>
                    <p class="text-sm font-semibold text-gray-900 dark:text-white">&#64;{{ $log->from_username }}</p>
                    <p class="text-xs text-gray-500 dark:text-gray-400 font-mono">ID: {{ $log->from_user_id }}</p>
                </div>
                <div class="p-4 rounded-xl bg-gray-50/50 dark:bg-gray-800/30 ring-1 ring-gray-200/60 dark:ring-gray-700/40">
                    <h4 class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1">Bot</h4>
                    <p class="text-sm font-semibold text-gray-900 dark:text-white">{{ $log->telegramBot->name ?? 'Unknown' }}</p>
                </div>
            </div>

            {{-- MEDIA PREVIEW — Show actual image/video/audio --}}
            @if($log->has_media && $log->media_file_id)
            <div>
                <h4 class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-3">Media</h4>
                <div class="rounded-xl overflow-hidden ring-1 ring-gray-200/60 dark:ring-gray-700/40 bg-gray-900/5 dark:bg-gray-800/50">
                    @if($log->message_type === 'photo' || $log->message_type === 'sticker')
                        <div class="flex justify-center p-4">
                            <img src="{{ route('media.show', ['log' => $log->id, 'type' => 'full']) }}"
                                 alt="Photo"
                                 class="max-w-full max-h-[500px] rounded-lg object-contain cursor-pointer"
                                 onclick="window.open(this.src, '_blank')"
                                 loading="lazy">
                        </div>
                    @elseif(in_array($log->message_type, ['video', 'animation', 'video_note']))
                        <div class="flex justify-center p-4">
                            <video controls
                                   preload="metadata"
                                   class="max-w-full max-h-[500px] rounded-lg {{ $log->message_type === 'video_note' ? 'rounded-full' : '' }}"
                                   @if($log->media_thumbnail_file_id) poster="{{ route('media.show', ['log' => $log->id, 'type' => 'thumb']) }}" @endif>
                                <source src="{{ route('media.show', ['log' => $log->id, 'type' => 'full']) }}" type="{{ $log->media_mime_type ?? 'video/mp4' }}">
                                Your browser does not support video playback.
                            </video>
                        </div>
                    @elseif($log->message_type === 'audio')
                        <div class="p-4">
                            <div class="flex items-center space-x-4">
                                <div class="w-12 h-12 rounded-xl bg-pink-100 dark:bg-pink-500/15 flex items-center justify-center flex-shrink-0">
                                    <svg class="w-6 h-6 text-pink-600 dark:text-pink-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3"/></svg>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-medium text-gray-900 dark:text-white truncate">{{ $log->media_file_name ?? 'Audio file' }}</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">{{ $log->media_duration_formatted }} • {{ $log->media_file_size_human }}</p>
                                </div>
                            </div>
                            <audio controls preload="metadata" class="w-full mt-3">
                                <source src="{{ route('media.show', ['log' => $log->id, 'type' => 'full']) }}" type="{{ $log->media_mime_type ?? 'audio/mpeg' }}">
                            </audio>
                        </div>
                    @elseif($log->message_type === 'voice')
                        <div class="p-4">
                            <div class="flex items-center space-x-3 mb-3">
                                <div class="w-10 h-10 rounded-full bg-pink-100 dark:bg-pink-500/15 flex items-center justify-center flex-shrink-0">
                                    <svg class="w-5 h-5 text-pink-600 dark:text-pink-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z"/></svg>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-900 dark:text-white">Voice Message</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">{{ $log->media_duration_formatted }} • {{ $log->media_file_size_human }}</p>
                                </div>
                            </div>
                            <audio controls preload="metadata" class="w-full">
                                <source src="{{ route('media.show', ['log' => $log->id, 'type' => 'full']) }}" type="{{ $log->media_mime_type ?? 'audio/ogg' }}">
                            </audio>
                        </div>
                    @elseif($log->message_type === 'document')
                        <div class="p-4">
                            <div class="flex items-center space-x-4">
                                <div class="w-12 h-12 rounded-xl bg-orange-100 dark:bg-orange-500/15 flex items-center justify-center flex-shrink-0">
                                    <svg class="w-6 h-6 text-orange-600 dark:text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-medium text-gray-900 dark:text-white truncate">{{ $log->media_file_name ?? 'Document' }}</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">{{ $log->media_mime_type }} • {{ $log->media_file_size_human }}</p>
                                </div>
                                <a href="{{ route('media.show', ['log' => $log->id, 'type' => 'full']) }}" target="_blank"
                                   class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-medium text-blue-600 dark:text-blue-400 hover:bg-blue-50 dark:hover:bg-blue-900/20 ring-1 ring-blue-200 dark:ring-blue-700 transition-colors">
                                    <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                    Download
                                </a>
                            </div>
                            @if($log->media_thumbnail_file_id)
                            <div class="mt-3">
                                <img src="{{ route('media.show', ['log' => $log->id, 'type' => 'thumb']) }}"
                                     alt="Thumbnail" class="max-h-32 rounded-lg object-contain" loading="lazy">
                            </div>
                            @endif
                        </div>
                    @endif

                    @if($log->media_dimensions || $log->media_duration_formatted || $log->media_file_size_human)
                    <div class="px-4 py-2 border-t border-gray-200/60 dark:border-gray-700/40 bg-gray-50/50 dark:bg-gray-800/30 flex flex-wrap gap-4 text-xs text-gray-500 dark:text-gray-400">
                        @if($log->media_dimensions)
                        <span>📐 {{ $log->media_dimensions }}</span>
                        @endif
                        @if($log->media_duration_formatted)
                        <span>⏱ {{ $log->media_duration_formatted }}</span>
                        @endif
                        @if($log->media_file_size_human)
                        <span>💾 {{ $log->media_file_size_human }}</span>
                        @endif
                        @if($log->media_mime_type)
                        <span>📁 {{ $log->media_mime_type }}</span>
                        @endif
                    </div>
                    @endif
                </div>
            </div>
            @endif

            @if($log->message_content)
            <div>
                <h4 class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-2">Message Content</h4>
                <div class="p-3 rounded-xl bg-gray-50 dark:bg-gray-800/50 ring-1 ring-gray-200/60 dark:ring-gray-700/40">
                    <p class="text-sm text-gray-900 dark:text-gray-300 whitespace-pre-wrap">{{ $log->message_content }}</p>
                </div>
            </div>
            @endif

            <div>
                <h4 class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-2">Forwarded To ({{ count($log->to_group_ids) }} groups)</h4>
                <div class="flex flex-wrap gap-2">
                    @foreach($log->to_group_ids as $groupId)
                    @php $groupName = \App\Models\TelegramGroup::where('group_chat_id', $groupId)->value('group_name'); @endphp
                    <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-medium bg-green-100 dark:bg-green-500/15 text-green-800 dark:text-green-400 ring-1 ring-green-200/60 dark:ring-green-700/30">
                        {{ $groupName ?? $groupId }}
                    </span>
                    @endforeach
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div class="p-4 rounded-xl bg-gray-50/50 dark:bg-gray-800/30 ring-1 ring-gray-200/60 dark:ring-gray-700/40">
                    <h4 class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1">Source Chat ID</h4>
                    <p class="text-sm text-gray-900 dark:text-gray-300 font-mono">{{ $log->from_chat_id }}</p>
                </div>
                <div class="p-4 rounded-xl bg-gray-50/50 dark:bg-gray-800/30 ring-1 ring-gray-200/60 dark:ring-gray-700/40">
                    <h4 class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1">Message ID</h4>
                    <p class="text-sm text-gray-900 dark:text-gray-300 font-mono">{{ $log->message_id }}</p>
                </div>
            </div>

            <div class="pt-4 border-t border-gray-200 dark:border-gray-700 flex justify-between items-center">
                <a href="{{ route('audit.index') }}" class="text-sm text-gray-500 dark:text-gray-400 hover:text-gray-700">← Back to list</a>
                <form method="POST" action="{{ route('audit.destroy', $log) }}" onsubmit="return confirm('Delete this log entry?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="inline-flex items-center px-4 py-2 rounded-xl text-sm font-medium text-red-600 dark:text-red-400 ring-1 ring-red-200 dark:ring-red-700 hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        Delete Log
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection