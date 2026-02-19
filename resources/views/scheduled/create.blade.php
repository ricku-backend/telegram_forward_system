@extends('layouts.app')

@section('title', 'Schedule Message')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div>
        <a href="{{ route('scheduled.index') }}" class="inline-flex items-center text-sm text-gray-500 dark:text-gray-400 hover:text-blue-600 dark:hover:text-blue-400 transition-colors">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Back to Scheduled
        </a>
    </div>

    <div class="glass-card overflow-hidden">
        <div class="px-6 sm:px-8 py-5 border-b border-blue-100/50 dark:border-blue-900/30 bg-gradient-to-r from-blue-50/50 to-cyan-50/30 dark:from-blue-900/20 dark:to-cyan-900/10">
            <div class="flex items-center space-x-3">
                <div class="flex items-center justify-center w-10 h-10 rounded-xl bg-blue-100 dark:bg-blue-900/50">
                    <svg class="w-5 h-5 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Schedule Message</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Schedule a text, photo, video, or file to be sent at a specific time</p>
                </div>
            </div>
        </div>

        <form action="{{ route('scheduled.store') }}" method="POST" enctype="multipart/form-data" class="p-6 sm:p-8 space-y-6" x-data="scheduledForm()">
            @csrf

            {{-- Bot Selection --}}
            <div>
                <label for="telegram_bot_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Bot</label>
                <select id="telegram_bot_id" name="telegram_bot_id" required @change="loadGroups($event.target.value)"
                    class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-600 bg-white/50 dark:bg-gray-800/50 text-gray-900 dark:text-white text-sm focus:ring-2 focus:ring-blue-500">
                    <option value="">Select Bot</option>
                    @foreach($bots as $bot)
                    <option value="{{ $bot->id }}" {{ old('telegram_bot_id') == $bot->id ? 'selected' : '' }}>{{ $bot->name }}</option>
                    @endforeach
                </select>
                @error('telegram_bot_id')<p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
            </div>

            {{-- Message Type --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Message Type</label>
                <div class="grid grid-cols-3 sm:grid-cols-6 gap-2">
                    <template x-for="type in messageTypes" :key="type.value">
                        <label class="relative cursor-pointer">
                            <input type="radio" name="message_type" :value="type.value" x-model="messageType" class="sr-only peer">
                            <div class="flex flex-col items-center p-3 rounded-xl ring-1 ring-gray-200/60 dark:ring-gray-700/40 transition-all
                                        peer-checked:ring-2 peer-checked:ring-blue-500 peer-checked:bg-blue-50 dark:peer-checked:bg-blue-900/30
                                        hover:bg-gray-50 dark:hover:bg-gray-800/50">
                                <span class="text-xl" x-text="type.icon"></span>
                                <span class="text-xs font-medium text-gray-600 dark:text-gray-400 mt-1" x-text="type.label"></span>
                            </div>
                        </label>
                    </template>
                </div>
                @error('message_type')<p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
            </div>

            {{-- Media Upload (hidden for text) --}}
            <div x-show="messageType !== 'text'" x-cloak>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Upload File</label>
                <div class="relative"
                     @dragover.prevent="dragging = true"
                     @dragleave.prevent="dragging = false"
                     @drop.prevent="dragging = false; handleDrop($event)">

                    <label :class="dragging ? 'border-blue-500 bg-blue-50/50 dark:bg-blue-900/20' : 'border-gray-300 dark:border-gray-600 hover:border-blue-400'"
                           class="flex flex-col items-center justify-center w-full h-40 border-2 border-dashed rounded-2xl cursor-pointer transition-colors">

                        <template x-if="filePreview">
                            <div class="flex items-center space-x-4 px-4">
                                <template x-if="isImageType() && filePreview !== 'file'">
                                    <img :src="filePreview" class="w-20 h-20 rounded-xl object-cover ring-1 ring-gray-200 dark:ring-gray-700">
                                </template>
                                <template x-if="isVideoType()">
                                    <div class="w-20 h-20 rounded-xl bg-purple-100 dark:bg-purple-500/15 flex items-center justify-center">
                                        <svg class="w-8 h-8 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    </div>
                                </template>
                                <template x-if="!isImageType() && !isVideoType()">
                                    <div class="w-20 h-20 rounded-xl bg-orange-100 dark:bg-orange-500/15 flex items-center justify-center">
                                        <svg class="w-8 h-8 text-orange-600 dark:text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                    </div>
                                </template>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-medium text-gray-900 dark:text-white truncate" x-text="fileName"></p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400" x-text="fileSize"></p>
                                    <button type="button" @click.prevent="clearFile()" class="text-xs text-red-500 hover:text-red-700 mt-1">Remove</button>
                                </div>
                            </div>
                        </template>

                        <template x-if="!filePreview">
                            <div class="flex flex-col items-center">
                                <svg class="w-8 h-8 text-gray-400 dark:text-gray-500 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                                </svg>
                                <p class="text-sm text-gray-600 dark:text-gray-400"><span class="font-medium text-blue-600 dark:text-blue-400">Click to upload</span> or drag and drop</p>
                                <p class="text-xs text-gray-400 dark:text-gray-500 mt-1" x-text="acceptHint"></p>
                            </div>
                        </template>

                        <input type="file" name="media_file" class="hidden" :accept="acceptTypes" @change="handleFile($event)" x-ref="fileInput">
                    </label>
                </div>
                @error('media_file')<p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
            </div>

            {{-- Message Content / Caption --}}
            <div>
                <label for="message_content" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">
                    <span x-text="messageType === 'text' ? 'Message' : 'Caption (optional)'"></span>
                </label>
                <textarea name="message_content" id="message_content" rows="4"
                    :required="messageType === 'text'"
                    class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-600 bg-white/50 dark:bg-gray-800/50 text-gray-900 dark:text-white text-sm focus:ring-2 focus:ring-blue-500 placeholder-gray-400 dark:placeholder-gray-500"
                    placeholder="Enter your message here...">{{ old('message_content') }}</textarea>
                @error('message_content')<p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
            </div>

            {{-- Target Groups & Topics --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Target Groups & Topics</label>

                <div x-show="allGroups.length > 0" class="mb-3">
                    <input type="text" x-model="searchQuery" placeholder="Search groups and topics..."
                        class="w-full px-4 py-2 rounded-xl border border-gray-300 dark:border-gray-600 bg-white/50 dark:bg-gray-800/50 text-gray-900 dark:text-white text-sm focus:ring-2 focus:ring-blue-500">
                </div>

                <div x-show="allGroups.length === 0" class="text-sm text-gray-500 dark:text-gray-400 py-8 text-center border-2 border-dashed border-gray-300 dark:border-gray-600 rounded-xl">
                    <svg class="w-8 h-8 text-gray-300 dark:text-gray-600 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                    Select a bot first to see available groups
                </div>

                <div x-show="allGroups.length > 0" class="space-y-2 max-h-72 overflow-y-auto border border-gray-200 dark:border-gray-700 rounded-xl p-3">
                    <template x-for="group in filteredGroups" :key="group.id">
                        <div>
                            {{-- Main Group --}}
                            <template x-if="!group.is_topic">
                                <label class="flex items-center p-3 rounded-xl cursor-pointer hover:bg-blue-50/50 dark:hover:bg-blue-900/20 ring-1 ring-gray-200/60 dark:ring-gray-700/40 transition-colors"
                                       :class="isSelected(group.id) ? 'bg-blue-50 dark:bg-blue-900/30 ring-blue-300 dark:ring-blue-600' : ''">
                                    <input type="checkbox" name="target_group_ids[]" :value="group.id" :checked="isSelected(group.id)" @change="toggleSelection(group.id)"
                                        class="h-4 w-4 rounded border-gray-300 dark:border-gray-600 text-blue-600 focus:ring-blue-500">
                                    <div class="ml-3 flex-1 min-w-0">
                                        <div class="flex items-center space-x-2">
                                            <svg class="w-4 h-4 text-blue-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                            <span class="text-sm font-medium text-gray-900 dark:text-white" x-text="group.group_name"></span>
                                            <span x-show="group.is_forum" class="text-xs px-1.5 py-0.5 rounded-full bg-purple-100 dark:bg-purple-500/15 text-purple-700 dark:text-purple-400 font-medium">Forum</span>
                                        </div>
                                        <span class="text-xs text-gray-400 font-mono" x-text="group.group_chat_id"></span>
                                        <span x-show="group.department" class="text-xs text-gray-400 ml-2" x-text="'• ' + group.department"></span>
                                    </div>
                                </label>
                            </template>

                            {{-- Topic (child) --}}
                            <template x-if="group.is_topic">
                                <label class="flex items-center p-3 pl-6 rounded-xl cursor-pointer hover:bg-purple-50/50 dark:hover:bg-purple-900/20 ring-1 ring-purple-200/40 dark:ring-purple-700/30 ml-4 transition-colors"
                                       :class="isSelected(group.id) ? 'bg-purple-50 dark:bg-purple-900/30 ring-purple-300 dark:ring-purple-600' : ''">
                                    <input type="checkbox" name="target_group_ids[]" :value="group.id" :checked="isSelected(group.id)" @change="toggleSelection(group.id)"
                                        class="h-4 w-4 rounded border-gray-300 dark:border-gray-600 text-purple-600 focus:ring-purple-500">
                                    <div class="ml-3 flex-1 min-w-0">
                                        <div class="flex items-center space-x-2">
                                            <span class="text-sm">🧵</span>
                                            <span class="text-sm font-medium text-purple-700 dark:text-purple-400" x-text="group.topic_name || group.group_name"></span>
                                        </div>
                                        <div class="flex items-center space-x-2 mt-0.5">
                                            <span class="text-xs text-gray-400 font-mono" x-text="'Thread: ' + group.message_thread_id"></span>
                                            <span class="text-xs text-gray-400" x-text="'in ' + group.group_chat_id"></span>
                                        </div>
                                    </div>
                                </label>
                            </template>
                        </div>
                    </template>

                    <div x-show="filteredGroups.length === 0 && searchQuery" class="py-4 text-center text-sm text-gray-400">
                        No matches for "<span x-text="searchQuery"></span>"
                    </div>
                </div>

                <div x-show="selectedIds.length > 0" class="mt-2 text-xs text-blue-600 dark:text-blue-400 font-medium">
                    <span x-text="selectedIds.length"></span> target(s) selected
                </div>
                @error('target_group_ids')<p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
            </div>

            {{-- Schedule Date & Time --}}
            <div>
                <label for="scheduled_at" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Schedule Date & Time</label>
                <input type="datetime-local" name="scheduled_at" id="scheduled_at"
                    value="{{ old('scheduled_at') }}" required min="{{ now()->format('Y-m-d\TH:i') }}"
                    class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-600 bg-white/50 dark:bg-gray-800/50 text-gray-900 dark:text-white text-sm focus:ring-2 focus:ring-blue-500">
                @error('scheduled_at')<p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
            </div>

            {{-- Actions --}}
            <div class="flex justify-end space-x-3 pt-4 border-t border-gray-200/60 dark:border-gray-700/40">
                <a href="{{ route('scheduled.index') }}" class="px-5 py-2.5 rounded-xl text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700/50 ring-1 ring-gray-200 dark:ring-gray-700">Cancel</a>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-blue-500 to-cyan-500 text-white font-medium text-sm shadow-lg shadow-blue-500/25 hover:shadow-xl hover:-translate-y-0.5 transition-all duration-200">
                    <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Schedule Message
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function scheduledForm() {
    return {
        messageType: '{{ old("message_type", "text") }}',
        messageTypes: [
            { value: 'text', label: 'Text', icon: '💬' },
            { value: 'photo', label: 'Photo', icon: '📷' },
            { value: 'video', label: 'Video', icon: '🎥' },
            { value: 'document', label: 'File', icon: '📄' },
            { value: 'audio', label: 'Audio', icon: '🎵' },
            { value: 'animation', label: 'GIF', icon: '🎞️' },
        ],
        allGroups: [],
        selectedIds: [],
        searchQuery: '',
        dragging: false,
        filePreview: null,
        fileName: '',
        fileSize: '',

        get filteredGroups() {
            if (!this.searchQuery) return this.allGroups;
            const q = this.searchQuery.toLowerCase();
            return this.allGroups.filter(g =>
                (g.group_name || '').toLowerCase().includes(q)
                || (g.topic_name || '').toLowerCase().includes(q)
                || (g.department || '').toLowerCase().includes(q)
                || (g.group_chat_id || '').includes(q)
            );
        },
        get acceptTypes() {
            return { photo: 'image/*', video: 'video/*', audio: 'audio/*', animation: 'image/gif,video/mp4', document: '*/*' }[this.messageType] || '*/*';
        },
        get acceptHint() {
            return { photo: 'JPG, PNG, WebP (max 10MB)', video: 'MP4, MOV (max 50MB)', audio: 'MP3, OGG (max 50MB)', animation: 'GIF, MP4 (max 50MB)', document: 'Any file (max 50MB)' }[this.messageType] || '';
        },

        isSelected(id) { return this.selectedIds.includes(id); },
        toggleSelection(id) {
            if (this.isSelected(id)) { this.selectedIds = this.selectedIds.filter(i => i !== id); }
            else { this.selectedIds.push(id); }
        },
        isImageType() { return this.messageType === 'photo' || this.messageType === 'animation'; },
        isVideoType() { return this.messageType === 'video'; },
        handleFile(event) {
            const file = event.target.files[0];
            if (file) this.processFile(file);
        },
        handleDrop(event) {
            const file = event.dataTransfer.files[0];
            if (file) {
                this.processFile(file);
                this.$refs.fileInput.files = event.dataTransfer.files;
            }
        },
        processFile(file) {
            if (file.size > 50 * 1024 * 1024) { alert('File too large. Max 50MB.'); return; }
            this.fileName = file.name;
            this.fileSize = file.size >= 1048576 ? (file.size / 1048576).toFixed(1) + ' MB' : (file.size / 1024).toFixed(1) + ' KB';
            if (file.type.startsWith('image/')) {
                const reader = new FileReader();
                reader.onload = (e) => { this.filePreview = e.target.result; };
                reader.readAsDataURL(file);
            } else {
                this.filePreview = 'file';
            }
        },
        clearFile() {
            this.filePreview = null; this.fileName = ''; this.fileSize = '';
            this.$refs.fileInput.value = '';
        },
        async loadGroups(botId) {
            if (!botId) { this.allGroups = []; return; }
            const response = await fetch(`/keywords/get-groups?bot_id=${botId}`);
            this.allGroups = await response.json();
        }
    }
}
</script>
@endsection