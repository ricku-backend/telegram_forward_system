@extends('layouts.app')

@section('title', 'Edit Bot: ' . $bot->name)

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('reminder-bot.index') }}" class="inline-flex items-center text-sm text-gray-500 dark:text-gray-400 hover:text-blue-600 dark:hover:text-blue-400 transition-colors">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Back to Reminder Bot
        </a>
    </div>

    <div class="glass-card p-6">
        <h2 class="text-lg font-bold text-gray-900 dark:text-white mb-5">✏️ Edit Bot: {{ $bot->name }}</h2>

        <form action="{{ route('reminder-bot.bots.update', $bot) }}" method="POST" class="space-y-5">
            @csrf @method('PUT')

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Bot Name</label>
                <input type="text" name="name" value="{{ old('name', $bot->name) }}" required
                       class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-amber-500 focus:border-amber-500">
                @error('name') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Bot Username</label>
                <input type="text" value="{{ $bot->bot_username ? '@'.$bot->bot_username : 'Unknown' }}" disabled
                       class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-800/50 dark:text-gray-400 bg-gray-50">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Webhook URL</label>
                <input type="text" value="{{ route('reminder-bot.webhook', ['webhook_token' => $bot->webhook_token]) }}" disabled
                       class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-800/50 dark:text-gray-400 bg-gray-50 font-mono text-xs">
            </div>

            <label class="flex items-center space-x-3">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" value="1" {{ $bot->is_active ? 'checked' : '' }}
                       class="rounded border-gray-300 dark:border-gray-600 text-amber-500 focus:ring-amber-500">
                <span class="text-sm text-gray-700 dark:text-gray-300">Bot is active</span>
            </label>

            <div class="flex justify-end space-x-3">
                <a href="{{ route('reminder-bot.index') }}" class="px-5 py-2.5 text-sm font-medium text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-gray-700 rounded-xl hover:bg-gray-200 dark:hover:bg-gray-600 transition">Cancel</a>
                <button type="submit" class="px-5 py-2.5 text-sm font-medium text-white bg-gradient-to-r from-amber-500 to-orange-500 hover:from-amber-600 hover:to-orange-600 rounded-xl shadow-lg shadow-amber-500/30 transition-all">
                    Save Changes
                </button>
            </div>
        </form>
    </div>
</div>
@endsection