@extends('layouts.app')

@section('title', 'Edit AI Bot')

@section('content')
<div class="max-w-3xl mx-auto" x-data="aiBotEditForm()">
    <div class="mb-6">
        <a href="{{ route('ai-bot.index') }}" class="inline-flex items-center text-sm text-gray-500 dark:text-gray-400 hover:text-purple-600 dark:hover:text-purple-400 transition-colors">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Back to AI Bot
        </a>
    </div>

    {{-- DELETE FORM — must be OUTSIDE the update form --}}
    <form id="delete-bot-form" action="{{ route('ai-bot.bots.destroy', $bot) }}" method="POST" onsubmit="return confirm('Delete this bot? All keywords and logs will be removed.')">
        @csrf @method('DELETE')
    </form>

    {{-- UPDATE FORM --}}
    <form action="{{ route('ai-bot.bots.update', $bot) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf @method('PUT')

        {{-- Basic Bot Info --}}
        <div class="glass-card p-6 space-y-5">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-bold text-gray-900 dark:text-white">✏️ Edit AI Bot</h2>
                <div class="flex items-center space-x-2">
                    @if($bot->ai_provider)
                        <span class="px-2 py-0.5 text-[10px] font-medium bg-indigo-100 dark:bg-indigo-500/15 text-indigo-700 dark:text-indigo-400 rounded-full">🧠 {{ ucfirst($bot->ai_provider) }}</span>
                    @endif
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-medium {{ $bot->is_active ? 'bg-green-100 dark:bg-green-500/15 text-green-700 dark:text-green-400' : 'bg-red-100 dark:bg-red-500/15 text-red-700 dark:text-red-400' }}">
                        {{ $bot->is_active ? '● Active' : '● Inactive' }}
                    </span>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Bot Name</label>
                <input type="text" name="name" value="{{ old('name', $bot->name) }}" required
                       class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-purple-500 focus:border-purple-500">
                @error('name') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Bot Username</label>
                <div class="flex items-center space-x-2">
                    <input type="text" value="{{ $bot->bot_username ? '@'.$bot->bot_username : 'Not set' }}" disabled
                           class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-800/50 dark:text-gray-400 cursor-not-allowed">
                    @if($bot->bot_username)
                    <a href="https://t.me/{{ $bot->bot_username }}" target="_blank"
                       class="flex-shrink-0 px-3 py-2 text-xs font-medium rounded-lg bg-blue-100 dark:bg-blue-500/15 text-blue-700 dark:text-blue-400 hover:bg-blue-200 transition">
                        Open ↗
                    </a>
                    @endif
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Welcome Message</label>
                <textarea name="welcome_message" rows="3" placeholder="Hi! 👋 I'm your assistant bot..."
                          class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-purple-500 focus:border-purple-500 text-sm">{{ old('welcome_message', $bot->welcome_message) }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Default Reply</label>
                <textarea name="default_reply" rows="2" placeholder="Sorry, I didn't understand that."
                          class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-purple-500 focus:border-purple-500 text-sm">{{ old('default_reply', $bot->default_reply) }}</textarea>
            </div>

            <div class="glass-card p-4 bg-gray-50/50 dark:bg-gray-800/30 border border-gray-200/50 dark:border-gray-700/30 space-y-3">
                <h4 class="text-sm font-medium text-gray-700 dark:text-gray-300">📍 Where to Respond</h4>
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-900 dark:text-white">Respond in Groups</p>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="hidden" name="respond_in_groups" value="0">
                        <input type="checkbox" name="respond_in_groups" value="1" class="sr-only peer" {{ old('respond_in_groups', $bot->respond_in_groups) ? 'checked' : '' }}>
                        <div class="w-11 h-6 bg-gray-200 rounded-full peer dark:bg-gray-600 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-purple-500"></div>
                    </label>
                </div>
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-900 dark:text-white">Respond in Private</p>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="hidden" name="respond_in_private" value="0">
                        <input type="checkbox" name="respond_in_private" value="1" class="sr-only peer" {{ old('respond_in_private', $bot->respond_in_private) ? 'checked' : '' }}>
                        <div class="w-11 h-6 bg-gray-200 rounded-full peer dark:bg-gray-600 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-purple-500"></div>
                    </label>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Auto-Delete Logs After (days)</label>
                <input type="number" name="auto_delete_logs_days" value="{{ old('auto_delete_logs_days', $bot->auto_delete_logs_days) }}" min="1" max="365" placeholder="e.g. 30"
                       class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-purple-500 focus:border-purple-500 text-sm">
            </div>

            <div class="flex items-center justify-between p-4 rounded-xl bg-gray-50 dark:bg-gray-800/50">
                <div>
                    <p class="text-sm font-medium text-gray-900 dark:text-white">Bot Active</p>
                    <p class="text-xs text-gray-500 dark:text-gray-400">Enable or disable this bot</p>
                </div>
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1" class="sr-only peer" {{ $bot->is_active ? 'checked' : '' }}>
                    <div class="w-11 h-6 bg-gray-200 rounded-full peer dark:bg-gray-600 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-purple-500"></div>
                </label>
            </div>
        </div>

        {{-- AI Configuration --}}
        <div class="glass-card p-6 space-y-5">
            <h3 class="text-lg font-bold text-gray-900 dark:text-white">🧠 AI Reply Configuration</h3>
            <p class="text-xs text-gray-500 dark:text-gray-400">Configure AI-powered replies. Set a keyword with reply type "🧠 AI Reply" to trigger it.</p>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">AI Provider</label>
                <select name="ai_provider" x-model="aiProvider" class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-purple-500 focus:border-purple-500">
                    <option value="">🚫 None (AI disabled)</option>
                    <option value="gemini" {{ old('ai_provider', $bot->ai_provider) === 'gemini' ? 'selected' : '' }}>🔷 Google Gemini</option>
                    <option value="openai" {{ old('ai_provider', $bot->ai_provider) === 'openai' ? 'selected' : '' }}>🟢 OpenAI ChatGPT</option>
                </select>
            </div>

            <div x-show="aiProvider" x-cloak class="space-y-5">
                {{-- Token --}}
                <div class="glass-card p-4 bg-indigo-50/50 dark:bg-indigo-500/5 border border-indigo-200/50 dark:border-indigo-500/20 space-y-3">
                    <h4 class="text-sm font-medium text-indigo-800 dark:text-indigo-400">🔑 API Token</h4>
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-900 dark:text-white">Use Global Token (Super Admin)</p>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="hidden" name="ai_use_global_token" value="0">
                            <input type="checkbox" name="ai_use_global_token" value="1" class="sr-only peer" x-model="useGlobalToken" {{ old('ai_use_global_token', $bot->ai_use_global_token) ? 'checked' : '' }}>
                            <div class="w-11 h-6 bg-gray-200 rounded-full peer dark:bg-gray-600 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-indigo-500"></div>
                        </label>
                    </div>
                    <div x-show="!useGlobalToken" x-cloak>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Your API Token</label>
                        <input type="password" name="ai_api_token" placeholder="{{ $bot->ai_api_token ? '••••••••••••• (saved, leave empty to keep)' : 'Paste your API key here...' }}"
                               class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-indigo-500 focus:border-indigo-500 font-mono text-sm">
                        @if($bot->ai_api_token)
                            <p class="text-xs text-green-600 dark:text-green-400 mt-1">✓ Token saved. Leave empty to keep current token.</p>
                        @else
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                <span x-show="aiProvider === 'gemini'">Get from <a href="https://aistudio.google.com/apikey" target="_blank" class="text-indigo-600 hover:underline">Google AI Studio</a></span>
                                <span x-show="aiProvider === 'openai'">Get from <a href="https://platform.openai.com/api-keys" target="_blank" class="text-indigo-600 hover:underline">OpenAI Platform</a></span>
                            </p>
                        @endif
                    </div>
                </div>

                {{-- Model --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">AI Model</label>
                    <select name="ai_model" class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-purple-500 focus:border-purple-500">
                        <template x-if="aiProvider === 'gemini'">
                            <optgroup label="Gemini Models">
                                <option value="gemini-2.0-flash" {{ old('ai_model', $bot->ai_model) === 'gemini-2.0-flash' ? 'selected' : '' }}>Gemini 2.0 Flash (Fast & Free)</option>
                                <option value="gemini-1.5-flash" {{ old('ai_model', $bot->ai_model) === 'gemini-1.5-flash' ? 'selected' : '' }}>Gemini 1.5 Flash (Higher Limits)</option>
                                <option value="gemini-1.5-flash-8b" {{ old('ai_model', $bot->ai_model) === 'gemini-1.5-flash-8b' ? 'selected' : '' }}>Gemini 1.5 Flash 8B (Fastest)</option>
                                <option value="gemini-1.5-pro" {{ old('ai_model', $bot->ai_model) === 'gemini-1.5-pro' ? 'selected' : '' }}>Gemini 1.5 Pro (Best Quality)</option>
                            </optgroup>
                        </template>
                        <template x-if="aiProvider === 'openai'">
                            <optgroup label="OpenAI Models">
                                <option value="gpt-3.5-turbo" {{ old('ai_model', $bot->ai_model) === 'gpt-3.5-turbo' ? 'selected' : '' }}>GPT-3.5 Turbo (Cheapest)</option>
                                <option value="gpt-4o-mini" {{ old('ai_model', $bot->ai_model) === 'gpt-4o-mini' ? 'selected' : '' }}>GPT-4o Mini (Fast & Smart)</option>
                                <option value="gpt-4o" {{ old('ai_model', $bot->ai_model) === 'gpt-4o' ? 'selected' : '' }}>GPT-4o (Best Quality)</option>
                            </optgroup>
                        </template>
                    </select>
                </div>

                {{-- System Instruction --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">System Instruction / Training Prompt</label>
                    <textarea name="ai_system_instruction" rows="5" placeholder="You are a customer support assistant..."
                              class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-purple-500 focus:border-purple-500 text-sm">{{ old('ai_system_instruction', $bot->ai_system_instruction) }}</textarea>
                </div>

                {{-- Knowledge Base --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Knowledge Base</label>
                    <textarea name="ai_knowledge_base" rows="6" placeholder="Paste your product info, FAQ, pricing, etc..."
                              class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-purple-500 focus:border-purple-500 text-sm">{{ old('ai_knowledge_base', $bot->ai_knowledge_base) }}</textarea>
                </div>

                {{-- Knowledge File --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Knowledge File</label>
                    @if($bot->ai_knowledge_file_path)
                    <div class="flex items-center space-x-3 p-3 mb-3 bg-indigo-50 dark:bg-indigo-500/5 rounded-xl border border-indigo-200/50 dark:border-indigo-500/20">
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-gray-900 dark:text-white truncate">{{ $bot->ai_knowledge_file_name }}</p>
                        </div>
                        <label class="flex items-center space-x-2 cursor-pointer">
                            <input type="checkbox" name="remove_knowledge_file" value="1" class="rounded border-gray-300 text-red-500 focus:ring-red-500">
                            <span class="text-xs text-red-600 dark:text-red-400">Remove</span>
                        </label>
                    </div>
                    @endif
                    <input type="file" name="ai_knowledge_file" accept=".txt,.md,.csv,.json"
                           class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-medium file:bg-indigo-100 dark:file:bg-indigo-500/15 file:text-indigo-700 dark:file:text-indigo-400 file:cursor-pointer">
                </div>

                {{-- Advanced --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Max Tokens</label>
                        <input type="number" name="ai_max_tokens" value="{{ old('ai_max_tokens', $bot->ai_max_tokens ?: 1000) }}" min="100" max="8000"
                               class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-purple-500 focus:border-purple-500 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Temperature</label>
                        <input type="number" name="ai_temperature" value="{{ old('ai_temperature', $bot->ai_temperature ?: 0.7) }}" min="0" max="2" step="0.1"
                               class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-purple-500 focus:border-purple-500 text-sm">
                    </div>
                </div>
            </div>
        </div>

        {{-- Bot Info --}}
        <div class="glass-card p-4 bg-gray-50/50 dark:bg-gray-800/30 border border-gray-200/50 dark:border-gray-700/30">
            <h4 class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">📋 Bot Info</h4>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-3 text-xs">
                <div><span class="text-gray-500">Keywords:</span> <span class="font-medium text-gray-900 dark:text-white ml-1">{{ $bot->keywords()->count() }}</span></div>
                <div><span class="text-gray-500">Groups:</span> <span class="font-medium text-gray-900 dark:text-white ml-1">{{ $bot->groups()->count() }}</span></div>
                <div><span class="text-gray-500">Logs:</span> <span class="font-medium text-gray-900 dark:text-white ml-1">{{ $bot->logs()->count() }}</span></div>
                <div><span class="text-gray-500">AI Tokens:</span> <span class="font-medium text-gray-900 dark:text-white ml-1">{{ number_format($bot->ai_total_tokens_used ?? 0) }}</span></div>
            </div>
        </div>

        {{-- Action Buttons --}}
        <div class="flex justify-between">
            {{-- Delete button triggers the EXTERNAL form --}}
            <button type="button" onclick="document.getElementById('delete-bot-form').submit()"
                    class="px-5 py-2.5 text-sm font-medium text-red-600 dark:text-red-400 bg-red-50 dark:bg-red-500/10 rounded-xl hover:bg-red-100 dark:hover:bg-red-500/20 transition">
                Delete Bot
            </button>
            <div class="flex space-x-3">
                <a href="{{ route('ai-bot.index') }}" class="px-5 py-2.5 text-sm font-medium text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-gray-700 rounded-xl hover:bg-gray-200 dark:hover:bg-gray-600 transition">Cancel</a>
                <button type="submit" class="px-5 py-2.5 text-sm font-medium text-white bg-gradient-to-r from-purple-500 to-violet-500 hover:from-purple-600 hover:to-violet-600 rounded-xl shadow-lg shadow-purple-500/30 transition-all">
                    Save Changes
                </button>
            </div>
        </div>
    </form>
</div>

@push('scripts')
<script>
function aiBotEditForm() {
    return {
        aiProvider: '{{ old("ai_provider", $bot->ai_provider ?? "") }}',
        useGlobalToken: {{ old('ai_use_global_token', $bot->ai_use_global_token ?? true) ? 'true' : 'false' }},
    }
}
</script>
@endpush
@endsection