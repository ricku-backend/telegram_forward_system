@extends('layouts.app')

@section('title', 'Forward Keywords')

@section('content')
<div class="space-y-6 min-w-0">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-2xl sm:text-3xl font-bold bg-gradient-to-r from-blue-600 via-blue-700 to-cyan-600 dark:from-blue-400 dark:via-blue-500 dark:to-cyan-400 bg-clip-text text-transparent">Forward Keywords</h2>
            <p class="mt-1 text-sm text-gray-400 dark:text-gray-400">Configure commands that trigger message forwarding to groups and channels. Use <code class="px-1 py-0.5 bg-white/10 dark:bg-white/5 rounded text-xs">/command=Topic</code> for topic routing.</p>
        </div>
        @can('manage_keywords')
        <a href="{{ route('keywords.create') }}" class="inline-flex items-center px-4 py-2.5 rounded-xl bg-gradient-to-r from-blue-500 to-cyan-500 text-white font-medium text-sm shadow-lg shadow-blue-500/25 hover:shadow-xl hover:-translate-y-0.5 transition-all duration-200">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Add Keyword
        </a>
        @endcan
    </div>

    <div class="glass-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200/60 dark:divide-gray-700/40">
                <thead>
                    <tr class="bg-white/5/50 dark:bg-white/5/30">
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-400 dark:text-gray-400 uppercase tracking-wider">Command</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-400 dark:text-gray-400 uppercase tracking-wider">Bot</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-400 dark:text-gray-400 uppercase tracking-wider">Targets</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-400 dark:text-gray-400 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-right text-xs font-semibold text-gray-400 dark:text-gray-400 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200/60 dark:divide-gray-700/40">
                    @forelse($keywords as $keyword)
                    @php
                        $targetGroups = $keyword->getTargetGroups();
                        $targetChannels = $keyword->getTargetChannels();
                        $topicTargets = $targetGroups->filter(fn($g) => $g->message_thread_id);
                        $groupTargets = $targetGroups->filter(fn($g) => !$g->message_thread_id);
                    @endphp
                    <tr class="hover:bg-blue-50/30 dark:hover:bg-blue-900/10 transition-colors">
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold bg-gradient-to-r from-blue-100 to-cyan-100 dark:from-blue-500/15 dark:to-cyan-500/15 text-blue-800 dark:text-blue-400">
                                {{ $keyword->keyword }}
                            </span>
                            @if($topicTargets->count() > 0)
                            <div class="mt-1.5 space-y-0.5">
                                @foreach($topicTargets as $topic)
                                <span class="text-xs text-purple-600 dark:text-purple-400 block">
                                    └ <code>{{ $keyword->keyword }}={{ $topic->topic_name }}</code>
                                </span>
                                @endforeach
                            </div>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-400 dark:text-gray-400">{{ $keyword->telegramBot->name }}</td>
                        <td class="px-6 py-4">
                            <div class="space-y-1">
                                @if($groupTargets->count() > 0)
                                <span class="text-sm text-gray-300">{{ $groupTargets->count() }} group(s)</span>
                                @endif
                                @if($topicTargets->count() > 0)
                                <span class="text-sm text-purple-600 dark:text-purple-400 block">🧵 {{ $topicTargets->count() }} topic(s)</span>
                                @endif
                                @if($targetChannels->count() > 0)
                                <span class="text-sm text-cyan-600 dark:text-cyan-400 block">📢 {{ $targetChannels->count() }} channel(s)</span>
                                @endif
                                @if($targetGroups->count() === 0 && $targetChannels->count() === 0)
                                <span class="text-sm text-gray-400">No targets</span>
                                @endif
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($keyword->is_active)
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 dark:bg-green-500/15 text-green-800 dark:text-green-400">Active</span>
                            @else
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-white/10 dark:bg-gray-500/15 text-gray-200 dark:text-gray-400">Inactive</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm space-x-2">
                            @can('manage_keywords')
                            <a href="{{ route('keywords.edit', $keyword) }}" class="text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300 font-medium">Edit</a>
                            <form action="{{ route('keywords.destroy', $keyword) }}" method="POST" class="inline" onsubmit="return confirm('Delete this keyword?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 dark:text-red-400 hover:text-red-800 dark:hover:text-red-300 font-medium">Delete</button>
                            </form>
                            @endcan
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center">
                            <svg class="mx-auto h-12 w-12 text-gray-300 dark:text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                            </svg>
                            <h3 class="mt-2 text-sm font-medium text-gray-400 dark:text-gray-400">No keywords</h3>
                            <p class="mt-1 text-sm text-gray-400 dark:text-gray-400">Get started by creating a new keyword.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($keywords->hasPages())
    <div class="mt-4">
        {{ $keywords->links() }}
    </div>
    @endif
</div>
@endsection