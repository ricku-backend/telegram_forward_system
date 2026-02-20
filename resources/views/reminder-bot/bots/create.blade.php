@extends('layouts.app')

@section('title', 'Add Reminder Bot')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('reminder-bot.index') }}" class="inline-flex items-center text-sm text-gray-500 dark:text-gray-400 hover:text-blue-600 dark:hover:text-blue-400 transition-colors">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Back to Reminder Bot
        </a>
    </div>

    <div class="glass-card p-6">
        <h2 class="text-lg font-bold text-gray-900 dark:text-white mb-5">🤖 Add Reminder Bot</h2>

        <form action="{{ route('reminder-bot.bots.store') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Company</label>
                <select name="company_id" required class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-amber-500 focus:border-amber-500">
                    @foreach($companies as $company)
                        <option value="{{ $company->id }}" {{ old('company_id') == $company->id ? 'selected' : '' }}>{{ $company->name }}</option>
                    @endforeach
                </select>
                @error('company_id') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Bot Name</label>
                <input type="text" name="name" value="{{ old('name') }}" required placeholder="e.g. Customer Reminder Bot"
                       class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-amber-500 focus:border-amber-500">
                @error('name') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Bot Token</label>
                <input type="text" name="bot_token" value="{{ old('bot_token') }}" required placeholder="123456:ABC-DEF..."
                       class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-amber-500 focus:border-amber-500 font-mono text-sm">
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Get this from <a href="https://t.me/BotFather" target="_blank" class="text-amber-600 dark:text-amber-400 hover:underline">@BotFather</a> on Telegram</p>
                @error('bot_token') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="glass-card p-4 bg-amber-50/50 dark:bg-amber-500/5 border border-amber-200/50 dark:border-amber-500/20">
                <h4 class="text-sm font-medium text-amber-800 dark:text-amber-400 mb-2">📋 Setup Instructions</h4>
                <ol class="text-xs text-amber-700 dark:text-amber-300 space-y-1 list-decimal list-inside">
                    <li>Create a new bot via @BotFather on Telegram</li>
                    <li>Copy the bot token and paste it above</li>
                    <li>Click "Add Bot" — webhook will be set automatically</li>
                    <li>Add the bot to your customer Telegram group(s)</li>
                    <li>Once members send messages, they'll be auto-detected</li>
                </ol>
            </div>

            <div class="flex justify-end space-x-3">
                <a href="{{ route('reminder-bot.index') }}" class="px-5 py-2.5 text-sm font-medium text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-gray-700 rounded-xl hover:bg-gray-200 dark:hover:bg-gray-600 transition">Cancel</a>
                <button type="submit" class="px-5 py-2.5 text-sm font-medium text-white bg-gradient-to-r from-amber-500 to-orange-500 hover:from-amber-600 hover:to-orange-600 rounded-xl shadow-lg shadow-amber-500/30 transition-all">
                    Add Bot
                </button>
            </div>
        </form>
    </div>
</div>
@endsection