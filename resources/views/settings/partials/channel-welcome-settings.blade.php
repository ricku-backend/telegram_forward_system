<section class="glass-card overflow-hidden">
    <div class="border-b border-blue-100/50 dark:border-blue-900/30 bg-gradient-to-r from-cyan-50/50 to-sky-50/30 dark:from-cyan-900/20 dark:to-sky-900/10 px-6 sm:px-8 py-4">
        <div class="flex items-center space-x-3">
            <div class="flex items-center justify-center w-10 h-10 rounded-xl bg-cyan-100 dark:bg-cyan-900/50">
                <svg class="w-5 h-5 text-cyan-600 dark:text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16h6M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                </svg>
            </div>
            <div>
                <h3 class="text-base font-semibold text-white">Channel Welcome Settings</h3>
                <p class="text-xs text-gray-400 dark:text-gray-400">Customize join message template and profile image behavior for channel subscribers.</p>
            </div>
        </div>
    </div>

    <div class="p-6 sm:p-8">
        <form method="POST" action="{{ route('settings.channel-welcome.update') }}" class="space-y-6">
            @csrf
            @method('PATCH')

            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1.5">Welcome Message Template</label>
                <textarea name="channel_welcome_message" rows="4" class="w-full px-4 py-2.5 rounded-xl border border-white/10 dark:border-white/10 bg-white/5 dark:bg-white/5 text-white text-sm focus:ring-2 focus:ring-cyan-500" placeholder="Welcome {username} to {channel_name}!">{{ old('channel_welcome_message', $channelWelcomeMessage) }}</textarea>
                <p class="mt-1.5 text-xs text-gray-400 dark:text-gray-400">Placeholders: {username}, {display_name}, {join_date}, {channel_name}</p>
                @error('channel_welcome_message')<p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-1.5">Send Profile Image</label>
                    <select name="channel_welcome_with_profile_image" class="w-full px-4 py-2.5 rounded-xl border border-white/10 dark:border-white/10 bg-white/5 dark:bg-white/5 text-white text-sm focus:ring-2 focus:ring-cyan-500">
                        <option value="1" {{ (string) old('channel_welcome_with_profile_image', $channelWelcomeWithProfileImage) === '1' ? 'selected' : '' }}>Enabled</option>
                        <option value="0" {{ (string) old('channel_welcome_with_profile_image', $channelWelcomeWithProfileImage) === '0' ? 'selected' : '' }}>Disabled</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-1.5">Include Username Line</label>
                    <select name="channel_welcome_include_username" class="w-full px-4 py-2.5 rounded-xl border border-white/10 dark:border-white/10 bg-white/5 dark:bg-white/5 text-white text-sm focus:ring-2 focus:ring-cyan-500">
                        <option value="1" {{ (string) old('channel_welcome_include_username', $channelWelcomeIncludeUsername) === '1' ? 'selected' : '' }}>Enabled</option>
                        <option value="0" {{ (string) old('channel_welcome_include_username', $channelWelcomeIncludeUsername) === '0' ? 'selected' : '' }}>Disabled</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-1.5">Include Join Date Line</label>
                    <select name="channel_welcome_include_join_date" class="w-full px-4 py-2.5 rounded-xl border border-white/10 dark:border-white/10 bg-white/5 dark:bg-white/5 text-white text-sm focus:ring-2 focus:ring-cyan-500">
                        <option value="1" {{ (string) old('channel_welcome_include_join_date', $channelWelcomeIncludeJoinDate) === '1' ? 'selected' : '' }}>Enabled</option>
                        <option value="0" {{ (string) old('channel_welcome_include_join_date', $channelWelcomeIncludeJoinDate) === '0' ? 'selected' : '' }}>Disabled</option>
                    </select>
                </div>
            </div>

            <div class="p-4 rounded-xl bg-cyan-50/40 dark:bg-cyan-900/10 ring-1 ring-cyan-200/60 dark:ring-cyan-700/30 text-xs text-cyan-800 dark:text-cyan-300">
                Example: <span class="font-medium">Welcome {username} to {channel_name}! Joined on {join_date}.</span>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-cyan-500 to-blue-500 text-white font-medium text-sm shadow-lg shadow-cyan-500/25 hover:shadow-xl hover:-translate-y-0.5 transition-all duration-200">
                    Save Channel Welcome Settings
                </button>
            </div>
        </form>
    </div>
</section>
