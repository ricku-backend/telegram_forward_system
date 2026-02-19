@extends('layouts.app')

@section('title', 'Add Group')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div>
        <a href="{{ route('groups.index') }}" class="inline-flex items-center text-sm text-gray-500 dark:text-gray-400 hover:text-blue-600 dark:hover:text-blue-400 transition-colors">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Back to Groups
        </a>
    </div>

    <div class="glass-card overflow-hidden">
        <div class="px-6 sm:px-8 py-5 border-b border-blue-100/50 dark:border-blue-900/30 bg-gradient-to-r from-blue-50/50 to-cyan-50/30 dark:from-blue-900/20 dark:to-cyan-900/10">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Add New Group</h3>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Configure a Telegram group or topic for message forwarding</p>
        </div>

        <form action="{{ route('groups.store') }}" method="POST" class="p-6 sm:p-8 space-y-6">
            @csrf

            <div>
                <label for="telegram_bot_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Bot</label>
                <select id="telegram_bot_id" name="telegram_bot_id" required class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-600 bg-white/50 dark:bg-gray-800/50 text-gray-900 dark:text-white text-sm focus:ring-2 focus:ring-blue-500">
                    <option value="">Select Bot</option>
                    @foreach($bots as $bot)
                    <option value="{{ $bot->id }}" {{ old('telegram_bot_id') == $bot->id ? 'selected' : '' }}>{{ $bot->name }}</option>
                    @endforeach
                </select>
                @error('telegram_bot_id')<p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="group_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Group Name</label>
                <input type="text" name="group_name" id="group_name" value="{{ old('group_name') }}" required placeholder="e.g., Sales Team" class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-600 bg-white/50 dark:bg-gray-800/50 text-gray-900 dark:text-white text-sm focus:ring-2 focus:ring-blue-500">
                @error('group_name')<p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="group_chat_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Group Chat ID</label>
                <input type="text" name="group_chat_id" id="group_chat_id" value="{{ old('group_chat_id') }}" required placeholder="-1001234567890" class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-600 bg-white/50 dark:bg-gray-800/50 text-gray-900 dark:text-white text-sm font-mono focus:ring-2 focus:ring-blue-500">
                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Use <code class="px-1 py-0.5 bg-gray-100 dark:bg-gray-800 rounded">/getid</code> in the group to get this ID, or find it on the <a href="{{ route('chat-lookup.index') }}" class="text-blue-600 dark:text-blue-400 hover:underline">Chat Lookup</a> page.</p>
                @error('group_chat_id')<p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
            </div>

            <!-- Topic Fields -->
            <div class="p-4 rounded-xl bg-purple-50/50 dark:bg-purple-900/10 ring-1 ring-purple-200/60 dark:ring-purple-700/30 space-y-4">
                <div class="flex items-center space-x-2">
                    <span class="text-lg">🧵</span>
                    <h4 class="text-sm font-semibold text-gray-700 dark:text-gray-300">Topic / Thread (Optional)</h4>
                </div>
                <p class="text-xs text-gray-500 dark:text-gray-400">If this group uses Forum Topics, specify the topic to forward messages into.</p>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="message_thread_id" class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1">Thread ID</label>
                        <input type="text" name="message_thread_id" id="message_thread_id" value="{{ old('message_thread_id') }}" placeholder="e.g., 42" class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-600 bg-white/50 dark:bg-gray-800/50 text-gray-900 dark:text-white text-sm font-mono focus:ring-2 focus:ring-blue-500">
                        <p class="mt-1 text-xs text-gray-400">Use <code class="px-1 py-0.5 bg-gray-100 dark:bg-gray-800 rounded">/getid</code> inside a topic to get this</p>
                    </div>
                    <div>
                        <label for="topic_name" class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1">Topic Name</label>
                        <input type="text" name="topic_name" id="topic_name" value="{{ old('topic_name') }}" placeholder="e.g., General, Support" class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-600 bg-white/50 dark:bg-gray-800/50 text-gray-900 dark:text-white text-sm focus:ring-2 focus:ring-blue-500">
                        <p class="mt-1 text-xs text-gray-400">Used for <code class="px-1 py-0.5 bg-gray-100 dark:bg-gray-800 rounded">#keyword=TopicName</code> routing</p>
                    </div>
                </div>
            </div>

            <div>
                <label for="department" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Department (Optional)</label>
                <input type="text" name="department" id="department" value="{{ old('department') }}" placeholder="e.g., Sales, Support, Marketing" class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-600 bg-white/50 dark:bg-gray-800/50 text-gray-900 dark:text-white text-sm focus:ring-2 focus:ring-blue-500">
                @error('department')<p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
            </div>

            <div class="flex items-center">
                <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }} class="h-4 w-4 rounded border-gray-300 dark:border-gray-600 text-blue-600 focus:ring-blue-500">
                <label for="is_active" class="ml-2 text-sm text-gray-900 dark:text-gray-300">Active</label>
            </div>

            <div class="flex justify-end space-x-3 pt-4 border-t border-gray-200/60 dark:border-gray-700/40">
                <a href="{{ route('groups.index') }}" class="px-5 py-2.5 rounded-xl text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700/50 ring-1 ring-gray-200 dark:ring-gray-700">Cancel</a>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-blue-500 to-cyan-500 text-white font-medium text-sm shadow-lg shadow-blue-500/25 hover:shadow-xl hover:-translate-y-0.5 transition-all duration-200">Add Group</button>
            </div>
        </form>
    </div>
</div>
@endsection