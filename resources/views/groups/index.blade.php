@extends('layouts.app')

@section('title', 'Telegram Groups')

@section('content')
<div class="space-y-8 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-6">
        <div>
            <h2 class="text-4xl font-bold text-gray-900 dark:text-white tracking-tight">
                Telegram Groups
            </h2>
            <p class="mt-3 text-lg text-gray-500 dark:text-gray-400">
                Manage your groups and their specific topics.
            </p>
        </div>
        
        @can('manage_groups')
        <a href="{{ route('groups.create') }}" 
           class="inline-flex items-center justify-center px-6 py-3 rounded-xl bg-blue-600 text-white font-semibold text-base shadow-lg shadow-blue-500/20 hover:bg-blue-700 hover:shadow-blue-600/30 hover:-translate-y-0.5 transition-all duration-200">
            <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Add New Group
        </a>
        @endcan
    </div>

    {{-- Content Area --}}
    <div class="space-y-8">
        @forelse($groups->groupBy('group_chat_id') as $chatId => $groupItems)
            @php 
                $parentGroup = $groupItems->first();
                
                // FIX: Clean the group name. 
                // If name is "IT Support -> ICE TEA", we split it and take the first part.
                $displayName = $parentGroup->group_name;
                if (str_contains($displayName, '→')) {
                    $displayName = trim(explode('→', $displayName)[0]);
                } elseif (str_contains($displayName, '->')) {
                    $displayName = trim(explode('->', $displayName)[0]);
                }
            @endphp

            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden transition-shadow hover:shadow-md duration-300">
                
                {{-- Card Header (Parent Group Info) --}}
                <div class="bg-gray-50/50 dark:bg-gray-800/80 px-8 py-6 border-b border-gray-100 dark:border-gray-700 flex flex-col sm:flex-row sm:items-center justify-between gap-6">
                    <div class="flex items-center gap-5">
                        <div class="h-14 w-14 rounded-2xl bg-blue-100 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 flex items-center justify-center shadow-sm">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </div>
                        <div>
                            <h3 class="text-2xl font-bold text-gray-900 dark:text-white flex items-center gap-3">
                                {{ $displayName }}
                                @if($parentGroup->department)
                                <span class="px-3 py-1 rounded-lg text-sm font-semibold bg-gray-200 dark:bg-gray-700 text-gray-600 dark:text-gray-300">{{ $parentGroup->department }}</span>
                                @endif
                            </h3>
                            <div class="flex items-center gap-3 mt-2 text-base text-gray-500 dark:text-gray-400">
                                <span class="font-mono bg-gray-100 dark:bg-gray-700/50 px-2 py-0.5 rounded text-sm tracking-wide">ID: {{ $chatId }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Card Body (List of Topics) --}}
                <div class="overflow-x-auto">
                    <table class="min-w-full text-left">
                        <thead>
                            <tr class="text-xs sm:text-sm font-semibold text-gray-400 uppercase tracking-wider border-b border-gray-100 dark:border-gray-700/50">
                                <th class="px-8 py-5 w-1/3">Topic / Channel</th>
                                <th class="px-8 py-5">Topic ID</th>
                                <th class="px-8 py-5">Bot</th>
                                <th class="px-8 py-5 text-center">Status</th>
                                <th class="px-8 py-5 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50 dark:divide-gray-700/30 text-base">
                            @foreach($groupItems as $item)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/20 transition-colors group">
                                
                                {{-- Topic Name --}}
                                <td class="px-8 py-6">
                                    <div class="flex items-center gap-4">
                                        {{-- Icon based on type --}}
                                        @if($item->message_thread_id)
                                            <div class="text-purple-500 dark:text-purple-400 bg-purple-50 dark:bg-purple-900/20 p-2.5 rounded-xl">
                                                <span class="text-xl font-bold leading-none w-5 h-5 flex items-center justify-center">#</span>
                                            </div>
                                            <span class="font-semibold text-gray-800 dark:text-gray-200 text-lg">{{ $item->topic_name }}</span>
                                        @elseif($item->is_forum)
                                            <div class="text-amber-500 bg-amber-50 dark:bg-amber-900/20 p-2.5 rounded-xl">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z"/></svg>
                                            </div>
                                            <span class="font-semibold text-gray-800 dark:text-gray-200 text-lg">General Forum</span>
                                        @else
                                            <div class="text-blue-500 bg-blue-50 dark:bg-blue-900/20 p-2.5 rounded-xl">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                                            </div>
                                            <span class="font-medium text-gray-500 dark:text-gray-400 italic text-lg">Main Chat</span>
                                        @endif
                                    </div>
                                </td>

                                {{-- Topic ID --}}
                                <td class="px-8 py-6">
                                    @if($item->message_thread_id)
                                        <code class="text-sm font-mono text-purple-600 dark:text-purple-300 bg-purple-50 dark:bg-purple-900/20 px-3 py-1.5 rounded-lg border border-purple-100 dark:border-purple-800">
                                            {{ $item->message_thread_id }}
                                        </code>
                                    @else
                                        <span class="text-gray-300">—</span>
                                    @endif
                                </td>

                                {{-- Bot Name --}}
                                <td class="px-8 py-6 text-gray-600 dark:text-gray-400">
                                    {{ $item->telegramBot->name ?? 'Unknown Bot' }}
                                </td>

                                {{-- Status --}}
                                <td class="px-8 py-6 text-center">
                                    @if($item->is_active)
                                        <span class="inline-flex items-center justify-center w-24 py-1 rounded-lg text-sm font-semibold bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400 border border-green-200 dark:border-green-800">
                                            Active
                                        </span>
                                    @else
                                        <span class="inline-flex items-center justify-center w-24 py-1 rounded-lg text-sm font-semibold bg-gray-100 text-gray-500 dark:bg-gray-700 dark:text-gray-400 border border-gray-200 dark:border-gray-600">
                                            Inactive
                                        </span>
                                    @endif
                                </td>

                                {{-- Actions --}}
                                <td class="px-8 py-6 text-right">
                                    <div class="flex items-center justify-end gap-3 opacity-0 group-hover:opacity-100 transition-opacity">
                                        @can('manage_groups')
                                            <a href="{{ route('groups.edit', $item) }}" class="p-2 text-gray-400 hover:text-blue-600 hover:bg-blue-50 dark:hover:bg-blue-900/20 rounded-lg transition-colors" title="Edit">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                            </a>
                                            <form action="{{ route('groups.destroy', $item) }}" method="POST" class="inline" onsubmit="return confirm('Delete this topic configuration?')">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="p-2 text-gray-400 hover:text-red-600 hover:bg-red-50 dark:hover:bg-red-900/20 rounded-lg transition-colors" title="Delete">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                </button>
                                            </form>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @empty
            <div class="text-center py-16 bg-white dark:bg-gray-800 rounded-2xl border border-dashed border-gray-300 dark:border-gray-700">
                <svg class="mx-auto h-16 w-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                <h3 class="mt-4 text-xl font-medium text-gray-900 dark:text-white">No groups defined</h3>
                <p class="mt-2 text-base text-gray-500">Get started by creating a new group configuration.</p>
            </div>
        @endforelse
    </div>

    @if($groups->hasPages())
    <div class="mt-8 flex justify-end">
        {{ $groups->links() }}
    </div>
    @endif
</div>
@endsection