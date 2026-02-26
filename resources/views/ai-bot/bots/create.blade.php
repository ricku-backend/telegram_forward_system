@extends('layouts.app')

@section('title', 'Add AI Bot')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('ai-bot.index') }}" class="inline-flex items-center text-sm text-gray-500 dark:text-gray-400 hover:text-purple-600 dark:hover:text-purple-400 transition-colors">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Back to AI Bot
        </a>
    </div>

    <div class="glass-card p-6">
        <h2 class="text-lg font-bold text-gray-900 dark:text-white mb-5">🤖 Add AI Bot</h2>

        <form action="{{ route('ai-bot.bots.store') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Company</label>
                <select name="company_id" required class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-purple-500 focus:border-purple-500">
                    @foreach($companies as $company)
                        <option value="{{ $company->id }}" {{ old('company_id') == $company->id ? 'selected' : '' }}>{{ $company->name }}</option>
                    @endforeach
                </select>
                @error('company_id') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Bot Name</label>
                <input type="text" name="name" value="{{ old('name') }}" required placeholder="e.g. Customer Support Bot"
                       class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-purple-500 focus:border-purple-500">
                @error('name') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Bot Token</label>
                <input type="text" name="bot_token" value="{{ old('bot_token') }}" required placeholder="123456:ABC-DEF..."
                       class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-purple-500 focus:border-purple-500 font-mono text-sm">
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Get this from <a href="https://t.me/BotFather" target="_blank" class="text-purple-600 dark:text-purple-400 hover:underline">@BotFather</a> on Telegram</p>
                @error('bot_token') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Welcome Message --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Welcome Message <span class="text-gray-400">(optional)</span></label>
                <textarea name="welcome_message" rows="3" placeholder="Hi! 👋 I'm your assistant bot. Send me a message and I'll help you!"
                          class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-purple-500 focus:border-purple-500 text-sm">{{ old('welcome_message') }}</textarea>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">This message is sent when a user types <code>/start</code></p>
                @error('welcome_message') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Default Reply --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Default Reply <span class="text-gray-400">(optional)</span></label>
                <textarea name="default_reply" rows="2" placeholder="Sorry, I didn't understand that. Try asking about our services!"
                          class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-purple-500 focus:border-purple-500 text-sm">{{ old('default_reply') }}</textarea>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Sent when no keyword matches. Leave empty to not reply.</p>
                @error('default_reply') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Response Scope --}}
            <div class="glass-card p-4 bg-gray-50/50 dark:bg-gray-800/30 border border-gray-200/50 dark:border-gray-700/30 space-y-3">
                <h4 class="text-sm font-medium text-gray-700 dark:text-gray-300">📍 Where to Respond</h4>

                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-900 dark:text-white">Respond in Groups</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Bot replies to messages in group chats</p>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="hidden" name="respond_in_groups" value="0">
                        <input type="checkbox" name="respond_in_groups" value="1" class="sr-only peer" {{ old('respond_in_groups', true) ? 'checked' : '' }}>
                        <div class="w-11 h-6 bg-gray-200 rounded-full peer dark:bg-gray-600 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-purple-500"></div>
                    </label>
                </div>

                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-900 dark:text-white">Respond in Private</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Bot replies to direct messages from users</p>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="hidden" name="respond_in_private" value="0">
                        <input type="checkbox" name="respond_in_private" value="1" class="sr-only peer" {{ old('respond_in_private', true) ? 'checked' : '' }}>
                        <div class="w-11 h-6 bg-gray-200 rounded-full peer dark:bg-gray-600 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-purple-500"></div>
                    </label>
                </div>
            </div>

            {{-- Auto Delete Logs --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Auto-Delete Logs After (days) <span class="text-gray-400">(optional)</span></label>
                <input type="number" name="auto_delete_logs_days" value="{{ old('auto_delete_logs_days') }}" min="1" max="365" placeholder="e.g. 30"
                       class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-purple-500 focus:border-purple-500 text-sm">
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Leave empty to keep logs forever</p>
                @error('auto_delete_logs_days') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="glass-card p-4 bg-purple-50/50 dark:bg-purple-500/5 border border-purple-200/50 dark:border-purple-500/20">
                <h4 class="text-sm font-medium text-purple-800 dark:text-purple-400 mb-2">📋 Setup Instructions</h4>
                <ol class="text-xs text-purple-700 dark:text-purple-300 space-y-1 list-decimal list-inside">
                    <li>Create a new bot via @BotFather on Telegram</li>
                    <li>Copy the bot token and paste it above</li>
                    <li>Click "Add Bot" — webhook will be set automatically</li>
                    <li>Add the bot to your Telegram group(s) as admin</li>
                    <li>Set up keywords with auto-reply messages, images, videos, etc.</li>
                    <li>Users can type <code>/start</code> in private chat to begin</li>
                </ol>
            </div>

            <div class="flex justify-end space-x-3">
                <a href="{{ route('ai-bot.index') }}" class="px-5 py-2.5 text-sm font-medium text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-gray-700 rounded-xl hover:bg-gray-200 dark:hover:bg-gray-600 transition">Cancel</a>
                <button type="submit" class="px-5 py-2.5 text-sm font-medium text-white bg-gradient-to-r from-purple-500 to-violet-500 hover:from-purple-600 hover:to-violet-600 rounded-xl shadow-lg shadow-purple-500/30 transition-all">
                    Add Bot
                </button>
            </div>
        </form>
    </div>
</div>
@endsection