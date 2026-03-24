@extends('layouts.app')

@section('title', 'Edit Keyword')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div>
        <a href="{{ route('keywords.index') }}" class="inline-flex items-center text-sm text-gray-400 dark:text-gray-400 hover:text-blue-600 dark:hover:text-blue-400 transition-colors">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Back to Keywords
        </a>
    </div>

    <div class="glass-card overflow-hidden">
        <div class="px-6 sm:px-8 py-5 border-b border-blue-100/50 dark:border-blue-900/30 bg-gradient-to-r from-blue-50/50 to-cyan-50/30 dark:from-blue-900/20 dark:to-cyan-900/10">
            <h3 class="text-lg font-semibold text-white">Edit Keyword</h3>
            <p class="mt-1">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold bg-gradient-to-r from-blue-100 to-cyan-100 dark:from-blue-500/15 dark:to-cyan-500/15 text-blue-800 dark:text-blue-400">{{ $keyword->keyword }}</span>
            </p>
        </div>

        <form action="{{ route('keywords.update', $keyword) }}" method="POST" class="p-6 sm:p-8 space-y-6" x-data="keywordForm({{ $keyword->telegram_bot_id }}, {{ json_encode($keyword->target_group_ids ?? []) }}, {{ json_encode($keyword->target_channel_ids ?? []) }})">
            @csrf
            @method('PUT')

            <div>
                <label for="telegram_bot_id" class="block text-sm font-medium text-gray-300 mb-1.5">Bot</label>
                <select id="telegram_bot_id" name="telegram_bot_id" required @change="loadGroups($event.target.value)" class="w-full px-4 py-2.5 rounded-xl border border-white/10 dark:border-white/10 bg-white/5 dark:bg-white/5 text-white text-sm focus:ring-2 focus:ring-blue-500">
                    @foreach($bots as $bot)
                    <option value="{{ $bot->id }}" {{ $keyword->telegram_bot_id == $bot->id ? 'selected' : '' }}>{{ $bot->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="keyword" class="block text-sm font-medium text-gray-300 mb-1.5">Command</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-gray-400 dark:text-gray-400 font-mono text-lg">/</span>
                    <input type="text" name="keyword" id="keyword" value="{{ old('keyword', ltrim($keyword->keyword, '/#')) }}" required class="w-full pl-8 pr-4 py-2.5 rounded-xl border border-white/10 dark:border-white/10 bg-white/5 dark:bg-white/5 text-white text-sm focus:ring-2 focus:ring-blue-500">
                </div>
                <p class="mt-1.5 text-xs text-gray-400 dark:text-gray-400">
                    Just enter the command name. The <code class="px-1 py-0.5 bg-white/10 dark:bg-white/5 rounded">/</code> is added automatically. Telegram auto-suggests commands when users type <code class="px-1 py-0.5 bg-white/10 dark:bg-white/5 rounded">/</code>
                </p>
            </div>

            <!-- Target Groups & Topics -->
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-2">Target Groups & Topics</label>

                <div x-show="allGroups.length > 0" class="mb-3">
                    <input type="text" x-model="searchQuery" placeholder="Search groups and topics..." class="w-full px-4 py-2 rounded-xl border border-white/10 dark:border-white/10 bg-white/5 dark:bg-white/5 text-white text-sm focus:ring-2 focus:ring-blue-500">
                </div>

                <div x-show="allGroups.length > 0" class="space-y-3 max-h-[500px] overflow-y-auto border border-white/10 dark:dark:border-white/12 rounded-xl p-3">
                    <template x-for="group in filteredGroupsWithTopics" :key="group.chat_id">
                        <div class="space-y-1.5">
                            <!-- Parent Group Header -->
                            <template x-if="group.main">
                                <label class="flex items-center p-3 rounded-xl cursor-pointer hover:bg-blue-50/50 dark:hover:bg-blue-900/20 ring-1 ring-white/10 dark:ring-gray-700/40 transition-colors" :class="isSelected(group.main.id) ? 'bg-blue-50 dark:bg-blue-900/30 ring-blue-300 dark:ring-blue-600' : ''">
                                    <input type="checkbox" name="target_group_ids[]" :value="group.main.id" :checked="isSelected(group.main.id)" @change="toggleSelection(group.main.id)" class="h-4 w-4 rounded border-white/10 dark:border-white/10 text-blue-600 focus:ring-blue-500">
                                    <div class="ml-3 flex-1 min-w-0">
                                        <div class="flex items-center space-x-2">
                                            <svg class="w-4 h-4 text-blue-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                            <span class="text-sm font-medium text-white" x-text="group.main.group_name"></span>
                                            <span x-show="group.main.is_forum" class="text-xs px-1.5 py-0.5 rounded-full bg-purple-100 dark:bg-purple-500/15 text-purple-700 dark:text-purple-400 font-medium">Forum</span>
                                            <span x-show="group.topics.length > 0" class="text-xs text-gray-400" x-text="group.topics.length + ' topic(s)'"></span>
                                        </div>
                                        <div class="flex items-center space-x-2 mt-0.5">
                                            <span class="text-xs text-gray-400 font-mono" x-text="group.main.group_chat_id"></span>
                                            <span x-show="group.main.department" class="text-xs text-gray-400" x-text="'• ' + group.main.department"></span>
                                        </div>
                                    </div>
                                </label>
                            </template>

                            <!-- Topic Group Header (no main group found) -->
                            <template x-if="!group.main && group.topics.length > 0">
                                <div class="px-3 py-2 rounded-xl bg-white/5/50 dark:bg-white/10 ring-1 ring-gray-200/40 dark:ring-gray-700/30">
                                    <div class="flex items-center space-x-2">
                                        <svg class="w-4 h-4 text-purple-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                        <span class="text-sm font-medium text-gray-300" x-text="group.groupName"></span>
                                        <span class="text-xs px-1.5 py-0.5 rounded-full bg-purple-100 dark:bg-purple-500/15 text-purple-700 dark:text-purple-400 font-medium">Forum</span>
                                        <span class="text-xs text-gray-400" x-text="group.topics.length + ' topic(s)'"></span>
                                    </div>
                                    <span class="text-xs text-gray-400 font-mono" x-text="group.chat_id"></span>
                                </div>
                            </template>

                            <!-- Topics nested under parent -->
                            <template x-for="topic in group.topics" :key="topic.id">
                                <label class="flex items-center p-3 pl-6 rounded-xl cursor-pointer hover:bg-purple-50/50 dark:hover:bg-purple-900/20 ring-1 ring-purple-200/40 dark:ring-purple-700/30 ml-6 transition-colors" :class="isSelected(topic.id) ? 'bg-purple-50 dark:bg-purple-900/30 ring-purple-300 dark:ring-purple-600' : ''">
                                    <input type="checkbox" name="target_group_ids[]" :value="topic.id" :checked="isSelected(topic.id)" @change="toggleSelection(topic.id)" class="h-4 w-4 rounded border-white/10 dark:border-white/10 text-purple-600 focus:ring-purple-500">
                                    <div class="ml-3 flex-1 min-w-0">
                                        <div class="flex items-center space-x-2">
                                            <span class="text-sm">🧵</span>
                                            <span class="text-sm font-medium text-purple-700 dark:text-purple-400" x-text="topic.topic_name || topic.group_name"></span>
                                        </div>
                                        <span class="text-xs text-gray-400 font-mono" x-text="'Thread: ' + topic.message_thread_id"></span>
                                    </div>
                                    <span class="text-xs text-purple-500 dark:text-purple-400 font-mono bg-purple-50 dark:bg-purple-900/20 px-2 py-0.5 rounded" x-text="'=' + (topic.topic_name || topic.group_name)"></span>
                                </label>
                            </template>
                        </div>
                    </template>

                    <!-- Non-forum groups without topics -->
                    <template x-for="group in filteredStandaloneGroups" :key="group.id">
                        <label class="flex items-center p-3 rounded-xl cursor-pointer hover:bg-blue-50/50 dark:hover:bg-blue-900/20 ring-1 ring-white/10 dark:ring-gray-700/40 transition-colors" :class="isSelected(group.id) ? 'bg-blue-50 dark:bg-blue-900/30 ring-blue-300 dark:ring-blue-600' : ''">
                            <input type="checkbox" name="target_group_ids[]" :value="group.id" :checked="isSelected(group.id)" @change="toggleSelection(group.id)" class="h-4 w-4 rounded border-white/10 dark:border-white/10 text-blue-600 focus:ring-blue-500">
                            <div class="ml-3 flex-1 min-w-0">
                                <div class="flex items-center space-x-2">
                                    <svg class="w-4 h-4 text-blue-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    <span class="text-sm font-medium text-white" x-text="group.group_name"></span>
                                </div>
                                <div class="flex items-center space-x-2 mt-0.5">
                                    <span class="text-xs text-gray-400 font-mono" x-text="group.group_chat_id"></span>
                                    <span x-show="group.department" class="text-xs text-gray-400" x-text="'• ' + group.department"></span>
                                </div>
                            </div>
                        </label>
                    </template>

                    <div x-show="filteredGroupsWithTopics.length === 0 && filteredStandaloneGroups.length === 0 && searchQuery" class="py-4 text-center text-sm text-gray-400">
                        No matches for "<span x-text="searchQuery"></span>"
                    </div>
                </div>

                <div x-show="allGroups.length === 0" class="text-sm text-gray-400 py-4 text-center border-2 border-dashed border-white/10 dark:border-white/10 rounded-xl">
                    Loading groups...
                </div>

                <div x-show="selectedIds.length > 0" class="mt-2 text-xs text-blue-600 dark:text-blue-400 font-medium">
                    <span x-text="selectedIds.length"></span> target(s) selected
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-300 mb-2">Target Channels</label>
                <div x-show="allChannels.length === 0" class="text-sm text-gray-400 dark:text-gray-400 py-4 text-center border-2 border-dashed border-white/10 dark:border-white/10 rounded-xl">
                    No channels found for this bot. Add channels from the Channels page first.
                </div>
                <div x-show="allChannels.length > 0" class="space-y-2 max-h-64 overflow-y-auto border border-white/10 dark:dark:border-white/12 rounded-xl p-3">
                    <template x-for="channel in filteredChannels" :key="channel.id">
                        <label class="flex items-center p-3 rounded-xl cursor-pointer bg-white/5 dark:bg-gray-900/20 hover:bg-cyan-50/50 dark:hover:bg-cyan-900/20 ring-1 ring-white/10 dark:ring-gray-700/40 transition-colors" :class="isChannelSelected(channel.id) ? 'bg-cyan-100 dark:bg-cyan-500/20 ring-cyan-300 dark:ring-cyan-500' : ''">
                            <input type="checkbox" name="target_channel_ids[]" :value="channel.id" :checked="isChannelSelected(channel.id)" @change="toggleChannelSelection(channel.id)" class="h-4 w-4 rounded border-white/10 dark:border-white/10 text-cyan-600 focus:ring-cyan-500">
                            <div class="ml-3 flex-1 min-w-0">
                                <div class="flex items-center space-x-2">
                                    <span class="text-sm">📢</span>
                                    <span class="text-sm font-medium text-white" x-text="channel.channel_name"></span>
                                    <span class="text-[10px] px-1.5 py-0.5 rounded-full bg-white/10 dark:bg-gray-700 text-gray-400 dark:text-gray-300" x-show="!channel.is_active">Inactive</span>
                                </div>
                                <div class="flex items-center space-x-2 mt-0.5">
                                    <span class="text-xs text-gray-400 font-mono" x-text="channel.channel_id"></span>
                                    <span x-show="channel.channel_username" class="text-xs text-gray-400" x-text="'@' + channel.channel_username"></span>
                                </div>
                            </div>
                        </label>
                    </template>
                </div>
            </div>

            <div class="flex items-center">
                <input type="checkbox" name="is_active" id="is_active" value="1" {{ $keyword->is_active ? 'checked' : '' }} class="h-4 w-4 rounded border-white/10 dark:border-white/10 text-blue-600 focus:ring-blue-500">
                <label for="is_active" class="ml-2 text-sm text-gray-200 dark:text-gray-300">Active</label>
            </div>

            <!-- How it works -->
            <div class="p-4 rounded-xl bg-gradient-to-r from-blue-50/50 to-purple-50/50 dark:from-blue-900/10 dark:to-purple-900/10 ring-1 ring-blue-200/60 dark:ring-blue-700/30">
                <p class="text-sm font-medium text-white mb-2">💡 How it works</p>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs text-gray-400 dark:text-gray-400">
                    <div class="p-2.5 bg-white/5 dark:bg-white/5 rounded-lg">
                        <p class="font-mono text-blue-600 dark:text-blue-400 mb-1">{{ $keyword->keyword }}</p>
                        <p>Forwards to <strong>all selected</strong> groups</p>
                    </div>
                    <div class="p-2.5 bg-white/5 dark:bg-white/5 rounded-lg">
                        <p class="font-mono text-purple-600 dark:text-purple-400 mb-1">{{ $keyword->keyword }} TopicName</p>
                        <p>Forwards to <strong>specific topic</strong></p>
                    </div>
                    <div class="p-2.5 bg-white/5 dark:bg-white/5 rounded-lg">
                        <p class="font-mono text-purple-600 dark:text-purple-400 mb-1">{{ $keyword->keyword }}=TopicName</p>
                        <p>Same — <strong>specific topic</strong></p>
                    </div>
                </div>
                <p class="text-xs text-gray-400 dark:text-gray-400 mt-2">✨ Telegram auto-suggests <code class="px-1 py-0.5 bg-white/10 dark:bg-white/5 rounded">/commands</code> when users type <code class="px-1 py-0.5 bg-white/10 dark:bg-white/5 rounded">/</code></p>
            </div>

            <div class="flex justify-end space-x-3 pt-4 border-t border-white/10/60 dark:dark:border-white/12/40">
                <a href="{{ route('keywords.index') }}" class="px-5 py-2.5 rounded-xl text-sm font-medium text-gray-300 hover:bg-white/10 dark:hover:bg-gray-700/50 ring-1 ring-gray-200 dark:ring-gray-700">Cancel</a>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-blue-500 to-cyan-500 text-white font-medium text-sm shadow-lg shadow-blue-500/25 hover:shadow-xl hover:-translate-y-0.5 transition-all duration-200">Update Keyword</button>
            </div>
        </form>
    </div>
</div>

<script>
function keywordForm(botId, selectedGroupIds, selectedChannelIds) {
    return {
        allGroups: [],
        allChannels: [],
        selectedIds: selectedGroupIds.map(id => parseInt(id)),
        selectedChannelIds: (selectedChannelIds || []).map(id => parseInt(id)),
        searchQuery: '',

        get filteredGroupsWithTopics() {
            const topicGroups = this.allGroups.filter(g => g.is_topic && this.matchesSearch(g));
            const chatIdMap = {};

            topicGroups.forEach(topic => {
                const chatId = topic.group_chat_id;
                if (!chatIdMap[chatId]) {
                    const main = this.allGroups.find(g => !g.is_topic && g.group_chat_id === chatId);
                    const groupName = main ? main.group_name : (topic.group_name || '').split(' → ')[0] || 'Group ' + chatId;
                    chatIdMap[chatId] = {
                        chat_id: chatId,
                        groupName: groupName,
                        main: main || null,
                        topics: []
                    };
                }
                chatIdMap[chatId].topics.push(topic);
            });

            const mainForumGroups = this.allGroups.filter(g => !g.is_topic && g.is_forum && this.matchesSearch(g));
            mainForumGroups.forEach(main => {
                if (!chatIdMap[main.group_chat_id]) {
                    const allTopics = this.allGroups.filter(g => g.is_topic && g.group_chat_id === main.group_chat_id);
                    if (allTopics.length > 0) {
                        chatIdMap[main.group_chat_id] = {
                            chat_id: main.group_chat_id,
                            groupName: main.group_name,
                            main: main,
                            topics: this.searchQuery ? [] : allTopics
                        };
                    }
                }
            });

            return Object.values(chatIdMap);
        },

        get filteredStandaloneGroups() {
            const topicChatIds = new Set(this.allGroups.filter(g => g.is_topic).map(g => g.group_chat_id));
            return this.allGroups.filter(g => {
                if (g.is_topic) return false;
                if (g.is_forum) return false;
                if (topicChatIds.has(g.group_chat_id)) return false;
                return this.matchesSearch(g);
            });
        },

        get filteredChannels() {
            if (!this.searchQuery) return this.allChannels;
            const q = this.searchQuery.toLowerCase();
            return this.allChannels.filter(c =>
                (c.channel_name || '').toLowerCase().includes(q)
                || (c.channel_username || '').toLowerCase().includes(q)
                || (c.channel_id || '').includes(q)
            );
        },

        matchesSearch(group) {
            if (!this.searchQuery) return true;
            const q = this.searchQuery.toLowerCase();
            return (group.group_name || '').toLowerCase().includes(q)
                || (group.topic_name || '').toLowerCase().includes(q)
                || (group.department || '').toLowerCase().includes(q)
                || (group.group_chat_id || '').includes(q);
        },
        isSelected(id) { return this.selectedIds.includes(parseInt(id)); },
        isChannelSelected(id) { return this.selectedChannelIds.includes(parseInt(id)); },
        toggleSelection(id) {
            id = parseInt(id);
            if (this.isSelected(id)) { this.selectedIds = this.selectedIds.filter(i => i !== id); }
            else { this.selectedIds.push(id); }
        },
        toggleChannelSelection(id) {
            id = parseInt(id);
            if (this.isChannelSelected(id)) { this.selectedChannelIds = this.selectedChannelIds.filter(i => i !== id); }
            else { this.selectedChannelIds.push(id); }
        },
        init() { this.loadGroups(botId); },
        async loadGroups(botId) {
            if (!botId) { this.allGroups = []; this.allChannels = []; return; }
            const response = await fetch(`/keywords/get-groups?bot_id=${botId}`);
            const payload = await response.json();
            this.allGroups = payload.groups || [];
            this.allChannels = payload.channels || [];
        }
    }
}
</script>
@endsection