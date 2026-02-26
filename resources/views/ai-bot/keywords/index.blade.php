@extends('layouts.app')

@section('title', 'AI Bot Keywords')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex items-center justify-between">
        <div>
            <div class="flex items-center space-x-3">
                <a href="{{ route('ai-bot.index') }}" class="text-gray-400 hover:text-purple-600 dark:hover:text-purple-400 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                </a>
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white">🔑 AI Bot Keywords</h2>
            </div>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Configure auto-reply keywords and responses</p>
        </div>
        <a href="{{ route('ai-bot.keywords.create') }}"
           class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-purple-500 to-violet-500 hover:from-purple-600 hover:to-violet-600 text-white text-sm font-medium rounded-xl shadow-lg shadow-purple-500/30 transition-all">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Add Keyword
        </a>
    </div>

    {{-- Stats --}}
    <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
        <div class="glass-card p-4 text-center">
            <div class="text-2xl font-bold text-gray-900 dark:text-white">{{ $stats['total'] ?? 0 }}</div>
            <div class="text-xs text-gray-500 dark:text-gray-400">Total Keywords</div>
        </div>
        <div class="glass-card p-4 text-center">
            <div class="text-2xl font-bold text-green-600 dark:text-green-400">{{ $stats['active'] ?? 0 }}</div>
            <div class="text-xs text-gray-500 dark:text-gray-400">Active</div>
        </div>
        <div class="glass-card p-4 text-center">
            <div class="text-2xl font-bold text-purple-600 dark:text-purple-400">{{ $stats['total_hits'] ?? 0 }}</div>
            <div class="text-xs text-gray-500 dark:text-gray-400">Total Hits</div>
        </div>
    </div>

    {{-- Filters --}}
    <div class="glass-card p-4">
        <form method="GET" action="{{ route('ai-bot.keywords.index') }}" class="flex flex-wrap items-center gap-3">
            <div class="flex-1 min-w-[200px]">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search keywords..."
                       class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white text-sm focus:ring-purple-500 focus:border-purple-500">
            </div>
            @if(isset($bots) && $bots->count() > 1)
            <select name="bot_id" class="rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white text-sm focus:ring-purple-500 focus:border-purple-500">
                <option value="">All Bots</option>
                @foreach($bots as $bot)
                    <option value="{{ $bot->id }}" {{ request('bot_id') == $bot->id ? 'selected' : '' }}>{{ $bot->name }}</option>
                @endforeach
            </select>
            @endif
            <select name="match_type" class="rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white text-sm focus:ring-purple-500 focus:border-purple-500">
                <option value="">All Match Types</option>
                <option value="exact" {{ request('match_type') == 'exact' ? 'selected' : '' }}>Exact Match</option>
                <option value="contains" {{ request('match_type') == 'contains' ? 'selected' : '' }}>Contains</option>
                <option value="starts_with" {{ request('match_type') == 'starts_with' ? 'selected' : '' }}>Starts With</option>
                <option value="regex" {{ request('match_type') == 'regex' ? 'selected' : '' }}>Regex</option>
            </select>
            <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-purple-600 hover:bg-purple-700 rounded-xl transition">Filter</button>
            @if(request()->hasAny(['search', 'bot_id', 'match_type']))
                <a href="{{ route('ai-bot.keywords.index') }}" class="px-4 py-2 text-sm font-medium text-gray-600 dark:text-gray-400 hover:text-gray-800 dark:hover:text-gray-200 transition">Clear</a>
            @endif
        </form>
    </div>

    {{-- Keywords List --}}
    <div class="glass-card overflow-hidden">
        @if($keywords->isEmpty())
            <div class="text-center py-16">
                <div class="text-5xl mb-4">🔑</div>
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">No Keywords Yet</h3>
                <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">Create your first keyword to start auto-replying to messages.</p>
                <a href="{{ route('ai-bot.keywords.create') }}"
                   class="inline-flex items-center px-5 py-2.5 bg-gradient-to-r from-purple-500 to-violet-500 hover:from-purple-600 hover:to-violet-600 text-white text-sm font-medium rounded-xl shadow-lg shadow-purple-500/30 transition-all">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Add First Keyword
                </a>
            </div>
        @else
            <div class="divide-y divide-gray-100 dark:divide-gray-700/50">
                @foreach($keywords as $keyword)
                <div class="flex items-center px-6 py-4 hover:bg-gray-50/50 dark:hover:bg-gray-800/30 transition-colors">
                    {{-- Priority indicator --}}
                    <div class="flex-shrink-0 w-8 text-center mr-3">
                        <span class="text-xs font-bold text-gray-400 dark:text-gray-500">#{{ $keyword->priority ?? $loop->iteration }}</span>
                    </div>

                    {{-- Keyword Info --}}
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center space-x-2 mb-1">
                            <span class="text-sm font-bold text-gray-900 dark:text-white font-mono bg-purple-100 dark:bg-purple-500/15 text-purple-700 dark:text-purple-400 px-2 py-0.5 rounded-lg">
                                {{ $keyword->keyword }}
                            </span>
                            <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[9px] font-medium
                                {{ $keyword->match_type === 'exact' ? 'bg-blue-100 dark:bg-blue-500/15 text-blue-700 dark:text-blue-400' :
                                   ($keyword->match_type === 'contains' ? 'bg-green-100 dark:bg-green-500/15 text-green-700 dark:text-green-400' :
                                   ($keyword->match_type === 'starts_with' ? 'bg-amber-100 dark:bg-amber-500/15 text-amber-700 dark:text-amber-400' :
                                   'bg-red-100 dark:bg-red-500/15 text-red-700 dark:text-red-400')) }}">
                                {{ ucfirst(str_replace('_', ' ', $keyword->match_type ?? 'contains')) }}
                            </span>
                            @if(!$keyword->is_active)
                                <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[9px] font-medium bg-red-100 dark:bg-red-500/15 text-red-700 dark:text-red-400">
                                    Disabled
                                </span>
                            @endif
                        </div>
                        <p class="text-xs text-gray-500 dark:text-gray-400 truncate max-w-md">
                            {{ Str::limit($keyword->reply_text ?? 'No text reply', 80) }}
                        </p>
                        <div class="flex items-center space-x-3 mt-1">
                            @if($keyword->reply_text)
                                <span class="text-[10px] text-gray-400 dark:text-gray-500">💬 Text</span>
                            @endif
                            @if($keyword->reply_type === 'image')
                                <span class="text-[10px] text-gray-400 dark:text-gray-500">🖼️ Image</span>
                            @elseif($keyword->reply_type === 'video')
                                <span class="text-[10px] text-gray-400 dark:text-gray-500">🎬 Video</span>
                            @elseif($keyword->reply_type === 'audio')
                                <span class="text-[10px] text-gray-400 dark:text-gray-500">🎵 Audio</span>
                            @elseif($keyword->reply_type === 'file')
                                <span class="text-[10px] text-gray-400 dark:text-gray-500">📄 File</span>
                            @endif
                            @if($keyword->buttons && is_array($keyword->buttons) && count($keyword->buttons) > 0)
                                <span class="text-[10px] text-gray-400 dark:text-gray-500">🔘 {{ count($keyword->buttons) }} button(s)</span>
                            @endif
                            @if($keyword->hit_count > 0)
                                <span class="text-[10px] text-purple-500 dark:text-purple-400 font-medium">🎯 {{ $keyword->hit_count }} hits</span>
                            @endif
                            <span class="text-[10px] text-gray-400 dark:text-gray-500">· {{ $keyword->aiBot->name ?? 'Unknown' }}</span>
                        </div>
                    </div>

                    {{-- Active Toggle --}}
                    <div class="flex-shrink-0 mx-4">
                        <form action="{{ route('ai-bot.keywords.toggle', $keyword) }}" method="POST">
                            @csrf
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" class="sr-only peer" {{ $keyword->is_active ? 'checked' : '' }} onchange="this.form.submit()">
                                <div class="w-9 h-5 bg-gray-200 rounded-full peer dark:bg-gray-600 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-purple-500"></div>
                            </label>
                        </form>
                    </div>

                    {{-- Actions --}}
                    <div class="flex items-center space-x-2 flex-shrink-0">
                        <a href="{{ route('ai-bot.keywords.edit', $keyword) }}"
                           class="px-3 py-1.5 text-xs font-medium rounded-lg bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-600 transition">
                            Edit
                        </a>
                        <form action="{{ route('ai-bot.keywords.destroy', $keyword) }}" method="POST" onsubmit="return confirm('Delete this keyword?')">
                            @csrf @method('DELETE')
                            <button class="px-3 py-1.5 text-xs font-medium rounded-lg bg-red-100 dark:bg-red-500/15 text-red-700 dark:text-red-400 hover:bg-red-200 dark:hover:bg-red-500/25 transition">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </form>
                    </div>
                </div>
                @endforeach
            </div>

            {{-- Pagination --}}
            @if($keywords->hasPages())
            <div class="px-6 py-4 border-t border-gray-100 dark:border-gray-700/50">
                {{ $keywords->withQueryString()->links() }}
            </div>
            @endif
        @endif
    </div>

    {{-- Help Card --}}
    <div class="glass-card p-5 bg-purple-50/30 dark:bg-purple-500/5 border border-purple-200/30 dark:border-purple-500/15">
        <h4 class="text-sm font-semibold text-purple-800 dark:text-purple-400 mb-3">💡 How Keywords Work</h4>
        <div class="grid md:grid-cols-2 gap-4 text-xs text-purple-700 dark:text-purple-300">
            <div>
                <p class="font-medium mb-1">Match Types:</p>
                <ul class="space-y-1 ml-3 list-disc">
                    <li><strong>Exact:</strong> Message must match exactly (e.g. "price" only matches "price")</li>
                    <li><strong>Contains:</strong> Message contains the keyword (e.g. "what is the price" matches "price")</li>
                    <li><strong>Starts With:</strong> Message starts with the keyword</li>
                    <li><strong>Regex:</strong> Advanced pattern matching</li>
                </ul>
            </div>
            <div>
                <p class="font-medium mb-1">Reply Types:</p>
                <ul class="space-y-1 ml-3 list-disc">
                    <li><strong>Text:</strong> Send a text message reply</li>
                    <li><strong>Image:</strong> Send a photo with optional caption</li>
                    <li><strong>Video:</strong> Send a video with optional caption</li>
                    <li><strong>Audio:</strong> Send an audio file</li>
                    <li><strong>File:</strong> Send any document/file</li>
                    <li><strong>Buttons:</strong> Add inline buttons that trigger other replies</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection