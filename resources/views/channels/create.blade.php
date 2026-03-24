@extends('layouts.app')

@section('title', 'Add Channel')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div>
        <a href="{{ route('channels.index') }}" class="inline-flex items-center text-sm text-gray-400 dark:text-gray-400 hover:text-blue-600 dark:hover:text-blue-400 transition-colors">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Back to Channels
        </a>
    </div>

    <div class="glass-card overflow-hidden">
        <div class="px-6 sm:px-8 py-5 border-b border-blue-100/50 dark:border-blue-900/30 bg-gradient-to-r from-blue-50/50 to-cyan-50/30 dark:from-blue-900/20 dark:to-cyan-900/10">
            <h3 class="text-lg font-semibold text-white">Add New Channel</h3>
            <p class="mt-1 text-sm text-gray-400 dark:text-gray-400">Channel details will be verified with Telegram API after save</p>
        </div>

        <form action="{{ route('channels.store') }}" method="POST" class="p-6 sm:p-8 space-y-6">
            @csrf

            <div>
                <label for="bot_id" class="block text-sm font-medium text-gray-300 mb-1.5">Bot</label>
                <select id="bot_id" name="bot_id" required class="w-full px-4 py-2.5 rounded-xl border border-white/10 dark:border-white/10 bg-white/5 dark:bg-white/5 text-white text-sm focus:ring-2 focus:ring-blue-500">
                    <option value="">Select Bot</option>
                    @foreach($bots as $bot)
                    <option value="{{ $bot->id }}" {{ old('bot_id') == $bot->id ? 'selected' : '' }}>{{ $bot->name }}</option>
                    @endforeach
                </select>
                @error('bot_id')<p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="channel_id" class="block text-sm font-medium text-gray-300 mb-1.5">Channel ID</label>
                <input type="text" name="channel_id" id="channel_id" value="{{ old('channel_id') }}" required placeholder="-1001234567890" class="w-full px-4 py-2.5 rounded-xl border border-white/10 dark:border-white/10 bg-white/5 dark:bg-white/5 text-white text-sm font-mono focus:ring-2 focus:ring-blue-500">
                @error('channel_id')<p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="channel_name" class="block text-sm font-medium text-gray-300 mb-1.5">Channel Name</label>
                <input type="text" name="channel_name" id="channel_name" value="{{ old('channel_name') }}" required class="w-full px-4 py-2.5 rounded-xl border border-white/10 dark:border-white/10 bg-white/5 dark:bg-white/5 text-white text-sm focus:ring-2 focus:ring-blue-500">
                @error('channel_name')<p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="channel_username" class="block text-sm font-medium text-gray-300 mb-1.5">Username (Optional)</label>
                <input type="text" name="channel_username" id="channel_username" value="{{ old('channel_username') }}" placeholder="mychannel" class="w-full px-4 py-2.5 rounded-xl border border-white/10 dark:border-white/10 bg-white/5 dark:bg-white/5 text-white text-sm focus:ring-2 focus:ring-blue-500">
                @error('channel_username')<p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-gray-300 mb-1.5">Description</label>
                <textarea name="description" id="description" rows="4" class="w-full px-4 py-2.5 rounded-xl border border-white/10 dark:border-white/10 bg-white/5 dark:bg-white/5 text-white text-sm focus:ring-2 focus:ring-blue-500">{{ old('description') }}</textarea>
                @error('description')<p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
            </div>

            <div class="flex items-center">
                <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }} class="h-4 w-4 rounded border-white/10 dark:border-white/10 text-blue-600 focus:ring-blue-500">
                <label for="is_active" class="ml-2 text-sm text-gray-200 dark:text-gray-300">Active</label>
            </div>

            <div class="flex justify-end space-x-3 pt-4 border-t border-white/10/60 dark:dark:border-white/12/40">
                <a href="{{ route('channels.index') }}" class="px-5 py-2.5 rounded-xl text-sm font-medium text-gray-300 hover:bg-white/10 dark:hover:bg-gray-700/50 ring-1 ring-gray-200 dark:ring-gray-700">Cancel</a>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-blue-500 to-cyan-500 text-white font-medium text-sm shadow-lg shadow-blue-500/25 hover:shadow-xl hover:-translate-y-0.5 transition-all duration-200">Add Channel</button>
            </div>
        </form>
    </div>
</div>
@endsection
