@extends('layouts.app')

@section('title', 'Edit Scheduled Message')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div>
        <a href="{{ route('scheduled.index') }}" class="inline-flex items-center text-sm text-gray-500 dark:text-gray-400 hover:text-blue-600 dark:hover:text-blue-400 transition-colors">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Back to Scheduled
        </a>
    </div>

    <div class="glass-card overflow-hidden">
        <div class="px-6 sm:px-8 py-5 border-b border-blue-100/50 dark:border-blue-900/30 bg-gradient-to-r from-amber-50/50 to-yellow-50/30 dark:from-amber-900/20 dark:to-yellow-900/10">
            <div class="flex items-center space-x-3">
                <div class="flex items-center justify-center w-10 h-10 rounded-xl bg-amber-100 dark:bg-amber-900/50">
                    <svg class="w-5 h-5 text-amber-600 dark:text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Edit Scheduled Message</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Scheduled for {{ $scheduled->scheduled_at->format('M d, Y H:i') }}</p>
                </div>
            </div>
        </div>

        <form action="{{ route('scheduled.update', $scheduled) }}" method="POST" enctype="multipart/form-data" class="p-6 sm:p-8 space-y-6"
              x-data="scheduledEditForm({{ $scheduled->telegram_bot_id }}, {{ json_encode($scheduled->target_group_ids ?? []) }}, '{{ $scheduled->message_type }}')">
            @csrf
            @method('PUT')

            {{-- Bot Selection --}}
            <div>
                <label for="telegram_bot_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Bot</label>
                <select id="telegram_bot_id" name="telegram_bot_id" required @change="loadGroups($event.target.value)"
                    class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-600 bg-white/50 dark:bg-gray-800/50 text-gray-900 dark:text-white text-sm focus:ring-2 focus:ring-blue-500">
                    @foreach($bots as $bot)
                    <option value="{{ $bot->id }}" {{ $scheduled->telegram_bot_id == $bot->id ? 'selected' : '' }}>{{ $bot->name }}</option>
                    @endforeach
                </select>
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
            </div>

            {{-- Current Media Info --}}
            @if($scheduled->has_media)
            <div x-show="messageType !== 'text' && !newFileSelected" class="p-4 rounded-xl bg-gray-50 dark:bg-gray-800/30 ring-1 ring-gray-200/60 dark:ring-gray-700/40">
                <div class="flex items-center space-x-3">
                    <span class="text-2xl">{{ $scheduled->type_icon }}</span>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-900 dark:text-white">{{ $scheduled->media_file_name ?? 'Media file' }}</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">{{ $scheduled->media_file_size_human }} • {{ $scheduled->media_mime_type }}</p>
                    </div>
                    <span class="text-xs text-green-600 dark:text-green-400 font-medium">Current file</span>
                </div>
            </div>
            @endif

            {{-- Media Upload --}}
            <div x-show="messageType !== 'text'" x-cloak>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    {{ $scheduled->has_media ? 'Replace File (optional)' : 'Upload File' }}
                </label>
                <div class="relative"
                     @dragover.prevent="dragging = true"
                     @dragleave.prevent="dragging = false"
                     @drop.prevent="dragging = false; handleDrop($event)">

                    <label :class="dragging ? 'border-blue-500 bg-blue-50/50 dark:bg-blue-900/20' : 'border-gray-300 dark:border-gray-600 hover:border-blue-400'"
                           class="flex flex-col items-center justify-center w-full h-32 border-2 border-dashed rounded-2xl cursor-pointer transition-colors">

                        <template x-if="filePreview">
                            <div class="flex items-center space-x-4 px-4">
                                <template x-if="isImageType() && filePreview !== 'file'">
                                    <img :src="filePreview" class="w-16 h-16 rounded-xl object-cover ring-1 ring-gray-200 dark:ring-gray-700">
                                </template>
                                <template x-if="!isImageType() || filePreview === 'file'">
                                    <div class="w-16 h-16 rounded-xl bg-blue-100 dark:bg-blue-500/15 flex items-center justify-center">
                                        <span class="text-2xl" x-text="messageTypes.find(t => t.value === messageType)?.icon || '📄'"></span>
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
                                <svg class="w-6 h-6 text-gray-400 dark:text-gray-500 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                                </svg>
                                <p class="text-sm text-gray-600 dark:text-gray-400"><span class="font-medium text-blue-600 dark:text-blue-400">Click to upload</span> or drag and drop</p>
                            </div>
                        </template>

                        <input type="file" name="media_file" class="hidden" @change="handleFile($event)" x-ref="fileInput">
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
                    placeholder="Enter your message here...">{{ old('message_content', $scheduled->message_content) }}</textarea>
                @error('message_content')<p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
            </div>

            {{-- Target Groups & Topics --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Target Groups & Topics</label>

                <div x-show="allGroups.length > 0" class="mb-3">
                    <input type="text" x-model="searchQuery" placeholder="Search groups and topics..."
                        class="w-full px-4 py-2 rounded-xl border border-gray-300 dark:border-gray-600 bg-white/50 dark:bg-gray-800/50 text-gray-900 dark:text-white text-sm focus:ring-2 focus:ring-blue-500">
                </div>

                <div x-show="allGroups.length === 0" class="text-sm text-gray-500 dark:text-gray-400 py-4 text-center border-2 border-dashed border-gray-300 dark:border-gray-600 rounded-xl">
                    Loading groups...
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
                    value="{{ old('scheduled_at', $scheduled->scheduled_at->format('Y-m-d\TH:i')) }}" required min="{{ now()->format('Y-m-d\TH:i') }}"
                    class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-600 bg-white/50 dark:bg-gray-800/50 text-gray-900 dark:text-white text-sm focus:ring-2 focus:ring-blue-500">
                @error('scheduled_at')<p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
            </div>

            {{-- Actions --}}
            <div class="flex justify-end space-x-3 pt-4 border-t border-gray-200/60 dark:border-gray-700/40">
                <a href="{{ route('scheduled.index') }}" class="px-5 py-2.5 rounded-xl text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700/50 ring-1 ring-gray-200 dark:ring-gray-700">Cancel</a>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-blue-500 to-cyan-500 text-white font-medium text-sm shadow-lg shadow-blue-500/25 hover:shadow-xl hover:-translate-y-0.5 transition-all duration-200">
                    Update Schedule
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function scheduledEditForm(botId, selectedGroupIds, currentType) {
    return {
        messageType: currentType || 'text',
        messageTypes: [
            { value: 'text', label: 'Text', icon: '💬' },
            { value: 'photo', label: 'Photo', icon: '📷' },
            { value: 'video', label: 'Video', icon: '🎥' },
            { value: 'document', label: 'File', icon: '📄' },
            { value: 'audio', label: 'Audio', icon: '🎵' },
            { value: 'animation', label: 'GIF', icon: '🎞️' },
        ],
        allGroups: [],
        selectedIds: selectedGroupIds.map(id => parseInt(id)),
        searchQuery: '',
        dragging: false,
        filePreview: null,
        fileName: '',
        fileSize: '',
        newFileSelected: false,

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
        isSelected(id) { return this.selectedIds.includes(parseInt(id)); },
        toggleSelection(id) {
            id = parseInt(id);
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
            this.newFileSelected = true;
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
            this.newFileSelected = false;
            this.$refs.fileInput.value = '';
        },
        init() { this.loadGroups(botId); },
        async loadGroups(botId) {
            if (!botId) { this.allGroups = []; return; }
            const response = await fetch(`/keywords/get-groups?bot_id=${botId}`);
            this.allGroups = await response.json();
        }
    }
}
</script>
@endsection