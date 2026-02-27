@extends('layouts.app')

@section('title', 'Edit AI Keyword')

@section('content')
<div class="max-w-3xl mx-auto" x-data="keywordEditForm()">
    <div class="mb-6">
        <a href="{{ route('ai-bot.keywords.index') }}" class="inline-flex items-center text-sm text-gray-500 dark:text-gray-400 hover:text-purple-600 dark:hover:text-purple-400 transition-colors">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Back to Keywords
        </a>
    </div>

    <form action="{{ route('ai-bot.keywords.update', $keyword) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf @method('PUT')

        {{-- Basic Info --}}
        <div class="glass-card p-6 space-y-5">
            <h2 class="text-lg font-bold text-gray-900 dark:text-white">✏️ Edit Keyword — {{ Str::limit($keyword->keyword, 30) }}</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Keyword / Trigger</label>
                    <input type="text" name="keyword" value="{{ old('keyword', $keyword->keyword) }}" required
                           class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-purple-500 focus:border-purple-500">
                    @error('keyword') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Match Type</label>
                    <select name="match_type" required class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-purple-500 focus:border-purple-500">
                        <option value="contains" {{ old('match_type', $keyword->match_type) === 'contains' ? 'selected' : '' }}>Contains</option>
                        <option value="exact" {{ old('match_type', $keyword->match_type) === 'exact' ? 'selected' : '' }}>Exact</option>
                        <option value="starts_with" {{ old('match_type', $keyword->match_type) === 'starts_with' ? 'selected' : '' }}>Starts With</option>
                        <option value="regex" {{ old('match_type', $keyword->match_type) === 'regex' ? 'selected' : '' }}>Regex</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Priority</label>
                    <input type="number" name="priority" value="{{ old('priority', $keyword->priority) }}" min="0" max="999"
                           class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-purple-500 focus:border-purple-500">
                </div>
                <div class="flex items-center pt-6">
                    <label class="flex items-center space-x-2 cursor-pointer">
                        <input type="checkbox" name="case_sensitive" value="1" {{ old('case_sensitive', $keyword->case_sensitive) ? 'checked' : '' }}
                               class="rounded border-gray-300 dark:border-gray-600 text-purple-500 focus:ring-purple-500">
                        <span class="text-sm text-gray-700 dark:text-gray-300">Case sensitive</span>
                    </label>
                </div>
                <div class="flex items-center pt-6">
                    <label class="flex items-center space-x-2 cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $keyword->is_active) ? 'checked' : '' }}
                               class="rounded border-gray-300 dark:border-gray-600 text-purple-500 focus:ring-purple-500">
                        <span class="text-sm text-gray-700 dark:text-gray-300">Active</span>
                    </label>
                </div>
            </div>

            <div class="flex items-center space-x-6">
                <label class="flex items-center space-x-2 cursor-pointer">
                    <input type="checkbox" name="respond_in_private" value="1" {{ old('respond_in_private', $keyword->respond_in_private) ? 'checked' : '' }}
                           class="rounded border-gray-300 dark:border-gray-600 text-purple-500 focus:ring-purple-500">
                    <span class="text-sm text-gray-700 dark:text-gray-300">💬 Private chats</span>
                </label>
                <label class="flex items-center space-x-2 cursor-pointer">
                    <input type="checkbox" name="respond_in_groups" value="1" {{ old('respond_in_groups', $keyword->respond_in_groups) ? 'checked' : '' }}
                           class="rounded border-gray-300 dark:border-gray-600 text-purple-500 focus:ring-purple-500">
                    <span class="text-sm text-gray-700 dark:text-gray-300">👥 Groups</span>
                </label>
            </div>

            <div class="flex items-center space-x-2 text-sm text-gray-500 dark:text-gray-400">
                <span>📊 Total hits: <strong class="text-gray-900 dark:text-white">{{ number_format($keyword->hit_count) }}</strong></span>
            </div>
        </div>

        {{-- Reply Config --}}
        <div class="glass-card p-6 space-y-5">
            <h3 class="text-md font-bold text-gray-900 dark:text-white">💬 Reply Configuration</h3>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Reply Type</label>
                <select name="reply_type" x-model="replyType" required class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-purple-500 focus:border-purple-500">
                    <option value="text">📝 Text Only</option>
                    <option value="image">🖼️ Image</option>
                    <option value="video">🎬 Video</option>
                    <option value="audio">🎵 Audio</option>
                    <option value="file">📎 File / Document</option>
                    <option value="ai">🧠 AI Reply (Gemini / ChatGPT)</option>
                </select>
            </div>

            {{-- AI Reply Config --}}
            <div x-show="replyType === 'ai'" x-cloak class="glass-card p-4 bg-indigo-50/50 dark:bg-indigo-500/5 border border-indigo-200/50 dark:border-indigo-500/20 space-y-3">
                <h4 class="text-sm font-medium text-indigo-800 dark:text-indigo-400">🧠 AI-Powered Reply</h4>
                <p class="text-xs text-gray-600 dark:text-gray-400">The user's message will be sent to the AI provider configured on the bot.</p>

                <div>
                    <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1">AI Instruction Override <span class="text-gray-400">(optional)</span></label>
                    <textarea name="ai_instruction_override" rows="3" placeholder="Override the bot's default AI instruction for this keyword..."
                              class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-purple-500 focus:border-purple-500 text-sm">{{ old('ai_instruction_override', $keyword->ai_instruction_override) }}</textarea>
                    <p class="text-[10px] text-gray-400 mt-1">Leave empty to use the bot's default system instruction.</p>
                </div>
            </div>

            {{-- Text / Caption (not for AI) --}}
            <div x-show="replyType !== 'ai'" x-cloak>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1" x-text="replyType === 'text' ? 'Reply Text' : 'Caption (optional)'"></label>
                <textarea name="reply_text" rows="4"
                          class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-purple-500 focus:border-purple-500 text-sm">{{ old('reply_text', $keyword->reply_text) }}</textarea>
            </div>

            {{-- AI Fallback --}}
            <div x-show="replyType === 'ai'" x-cloak>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Fallback Text <span class="text-gray-400">(if AI fails)</span></label>
                <textarea name="reply_text" rows="2" placeholder="Sorry, I'm having trouble right now. Please try again later."
                          class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-purple-500 focus:border-purple-500 text-sm">{{ old('reply_text', $keyword->reply_text) }}</textarea>
                <p class="text-[10px] text-gray-400 mt-1">Sent if the AI provider fails or returns an error.</p>
            </div>

            {{-- Current media --}}
            @if($keyword->reply_media_path)
            <div x-show="replyType !== 'text' && replyType !== 'ai'" x-cloak class="flex items-center space-x-3 p-3 bg-purple-50 dark:bg-purple-500/5 rounded-xl border border-purple-200/50 dark:border-purple-500/20">
                <svg class="w-5 h-5 text-purple-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-gray-900 dark:text-white truncate">{{ $keyword->reply_media_original_name }}</p>
                    <p class="text-xs text-gray-500 dark:text-gray-400">{{ $keyword->reply_media_mime }} · {{ number_format(($keyword->reply_media_size ?? 0) / 1024, 1) }} KB</p>
                </div>
                <label class="flex items-center space-x-2 cursor-pointer">
                    <input type="checkbox" name="remove_media" value="1" class="rounded border-gray-300 dark:border-gray-600 text-red-500 focus:ring-red-500">
                    <span class="text-xs text-red-600 dark:text-red-400">Remove</span>
                </label>
            </div>
            @endif

            <div x-show="replyType !== 'text' && replyType !== 'ai'" x-cloak>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ $keyword->reply_media_path ? 'Replace Media File' : 'Upload Media File' }}</label>
                <input type="file" name="reply_media"
                       :accept="replyType === 'image' ? 'image/*' : (replyType === 'video' ? 'video/*' : (replyType === 'audio' ? 'audio/*' : '*'))"
                       class="w-full text-sm text-gray-500 dark:text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-medium file:bg-purple-100 dark:file:bg-purple-500/15 file:text-purple-700 dark:file:text-purple-400 hover:file:bg-purple-200 dark:hover:file:bg-purple-500/25 file:cursor-pointer">
            </div>
        </div>

        {{-- Buttons (not for AI type) --}}
        <div x-show="replyType !== 'ai'" x-cloak class="glass-card p-6 space-y-5">
            <div class="flex items-center justify-between">
                <h3 class="text-md font-bold text-gray-900 dark:text-white">🔘 Inline Buttons</h3>
                <button type="button" @click="addButton()"
                        class="inline-flex items-center px-3 py-1.5 text-xs font-medium text-purple-700 dark:text-purple-400 bg-purple-100 dark:bg-purple-500/15 rounded-lg hover:bg-purple-200 dark:hover:bg-purple-500/25 transition">
                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Add Button
                </button>
            </div>

            <template x-for="(btn, index) in buttons" :key="index">
                <div class="glass-card p-4 border border-purple-200/30 dark:border-purple-500/20 space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-purple-600 dark:text-purple-400" x-text="'Button #' + (index + 1)"></span>
                        <button type="button" @click="removeButton(index)" class="text-red-500 hover:text-red-700 dark:hover:text-red-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1">Button Text</label>
                            <input type="text" x-model="btn.text" placeholder="e.g. 💰 View Pricing"
                                   class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white text-sm focus:ring-purple-500 focus:border-purple-500">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1">Action Type</label>
                            <select x-model="btn.action_type" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white text-sm focus:ring-purple-500 focus:border-purple-500">
                                <option value="callback">💬 Reply with text/media</option>
                                <option value="url">🔗 Open URL</option>
                            </select>
                        </div>
                    </div>
                    <div x-show="btn.action_type === 'url'">
                        <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1">URL</label>
                        <input type="url" x-model="btn.action_value" placeholder="https://example.com"
                               class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white text-sm focus:ring-purple-500 focus:border-purple-500">
                    </div>
                    <div x-show="btn.action_type === 'callback'" class="space-y-3">
                        <div>
                            <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1">Reply Type</label>
                            <select x-model="btn.reply_type" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white text-sm focus:ring-purple-500 focus:border-purple-500">
                                <option value="text">📝 Text</option>
                                <option value="image">🖼️ Image</option>
                                <option value="video">🎬 Video</option>
                                <option value="audio">🎵 Audio</option>
                                <option value="file">📎 File</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1">Reply Text</label>
                            <textarea x-model="btn.reply_text" rows="2" placeholder="Reply when button is clicked..."
                                      class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white text-sm focus:ring-purple-500 focus:border-purple-500"></textarea>
                        </div>
                        <div x-show="btn.reply_type !== 'text'">
                            <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1">Upload Media</label>
                            <input type="file" :name="'button_media_' + index"
                                   class="w-full text-sm text-gray-500 file:mr-4 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-medium file:bg-purple-100 dark:file:bg-purple-500/15 file:text-purple-700 dark:file:text-purple-400 file:cursor-pointer">
                            <div x-show="btn.reply_media_original_name" class="text-[10px] text-gray-400 mt-1" x-text="'Current: ' + (btn.reply_media_original_name || '')"></div>
                        </div>
                    </div>
                </div>
            </template>

            <div x-show="buttons.length === 0" class="text-center py-6 text-gray-400 dark:text-gray-500 text-sm">
                No buttons. Click "Add Button" to add.
            </div>

            <input type="hidden" name="buttons" :value="JSON.stringify(buttons)">
        </div>

        <div class="flex justify-end space-x-3">
            <a href="{{ route('ai-bot.keywords.index') }}" class="px-5 py-2.5 text-sm font-medium text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-gray-700 rounded-xl hover:bg-gray-200 dark:hover:bg-gray-600 transition">Cancel</a>
            <button type="submit" class="px-5 py-2.5 text-sm font-medium text-white bg-gradient-to-r from-purple-500 to-violet-500 hover:from-purple-600 hover:to-violet-600 rounded-xl shadow-lg shadow-purple-500/30 transition-all">
                Save Changes
            </button>
        </div>
    </form>
</div>

@push('scripts')
<script>
function keywordEditForm() {
    return {
        replyType: '{{ old("reply_type", $keyword->reply_type) }}',
        buttons: {!! json_encode($keyword->buttons ?? []) !!} || [],
        addButton() {
            this.buttons.push({ text: '', action_type: 'callback', action_value: '', reply_type: 'text', reply_text: '', reply_media_path: null, reply_media_original_name: null, reply_media_mime: null, reply_media_size: null });
        },
        removeButton(index) { this.buttons.splice(index, 1); },
    }
}
</script>
@endpush
@endsection