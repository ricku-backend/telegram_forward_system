@extends('layouts.app')

@section('title', 'Add AI Bot')

@section('content')
<div class="max-w-3xl mx-auto" x-data="aiBotForm()">
    <div class="mb-6">
        <a href="{{ route('ai-bot.index') }}" class="inline-flex items-center text-sm text-gray-500 dark:text-gray-400 hover:text-purple-600 dark:hover:text-purple-400 transition-colors">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Back to AI Bot
        </a>
    </div>

    <form action="{{ route('ai-bot.bots.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf

        {{-- Basic Bot Info --}}
        <div class="glass-card p-6 space-y-5">
            <h2 class="text-lg font-bold text-gray-900 dark:text-white">🤖 Add AI Bot</h2>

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
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Get this from <a href="https://t.me/BotFather" target="_blank" class="text-purple-600 dark:text-purple-400 hover:underline">@BotFather</a></p>
                @error('bot_token') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Welcome Message <span class="text-gray-400">(optional)</span></label>
                <textarea name="welcome_message" rows="3" placeholder="Hi! 👋 I'm your assistant bot..."
                          class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-purple-500 focus:border-purple-500 text-sm">{{ old('welcome_message') }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Default Reply <span class="text-gray-400">(optional)</span></label>
                <textarea name="default_reply" rows="2" placeholder="Sorry, I didn't understand that."
                          class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-purple-500 focus:border-purple-500 text-sm">{{ old('default_reply') }}</textarea>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Sent when no keyword matches. Leave empty to not reply.</p>
            </div>

            {{-- Response Scope --}}
            <div class="glass-card p-4 bg-gray-50/50 dark:bg-gray-800/30 border border-gray-200/50 dark:border-gray-700/30 space-y-3">
                <h4 class="text-sm font-medium text-gray-700 dark:text-gray-300">📍 Where to Respond</h4>
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-900 dark:text-white">Respond in Groups</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Bot replies in group chats</p>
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
                        <p class="text-xs text-gray-500 dark:text-gray-400">Bot replies to direct messages</p>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="hidden" name="respond_in_private" value="0">
                        <input type="checkbox" name="respond_in_private" value="1" class="sr-only peer" {{ old('respond_in_private', true) ? 'checked' : '' }}>
                        <div class="w-11 h-6 bg-gray-200 rounded-full peer dark:bg-gray-600 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-purple-500"></div>
                    </label>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Auto-Delete Logs After (days) <span class="text-gray-400">(optional)</span></label>
                <input type="number" name="auto_delete_logs_days" value="{{ old('auto_delete_logs_days') }}" min="1" max="365" placeholder="e.g. 30"
                       class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-purple-500 focus:border-purple-500 text-sm">
            </div>
        </div>

        {{-- AI Provider Configuration --}}
        <div class="glass-card p-6 space-y-5">
            <div class="flex items-center space-x-2">
                <h3 class="text-lg font-bold text-gray-900 dark:text-white">🧠 AI Reply Configuration</h3>
                <span class="px-2 py-0.5 text-[10px] font-medium bg-indigo-100 dark:bg-indigo-500/15 text-indigo-700 dark:text-indigo-400 rounded-full">Optional</span>
            </div>
            <p class="text-xs text-gray-500 dark:text-gray-400">Configure AI-powered replies using Google Gemini or OpenAI ChatGPT. Set a keyword with reply type "🧠 AI Reply" to trigger it.</p>

            {{-- Provider Selection --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">AI Provider</label>
                <select name="ai_provider" x-model="aiProvider" class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-purple-500 focus:border-purple-500">
                    <option value="">🚫 None (AI reply disabled)</option>
                    <option value="gemini" {{ old('ai_provider') === 'gemini' ? 'selected' : '' }}>🔷 Google Gemini</option>
                    <option value="openai" {{ old('ai_provider') === 'openai' ? 'selected' : '' }}>🟢 OpenAI ChatGPT</option>
                </select>
            </div>

            {{-- AI Config (shown only when provider selected) --}}
            <div x-show="aiProvider" x-cloak class="space-y-5">

                {{-- Token Source --}}
                <div class="glass-card p-4 bg-indigo-50/50 dark:bg-indigo-500/5 border border-indigo-200/50 dark:border-indigo-500/20 space-y-3">
                    <h4 class="text-sm font-medium text-indigo-800 dark:text-indigo-400">🔑 API Token</h4>

                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-900 dark:text-white">Use Global Token (Super Admin)</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400">Use the token configured by the super admin in Settings</p>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="hidden" name="ai_use_global_token" value="0">
                            <input type="checkbox" name="ai_use_global_token" value="1" class="sr-only peer" x-model="useGlobalToken" {{ old('ai_use_global_token', true) ? 'checked' : '' }}>
                            <div class="w-11 h-6 bg-gray-200 rounded-full peer dark:bg-gray-600 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-indigo-500"></div>
                        </label>
                    </div>

                    <div x-show="!useGlobalToken" x-cloak>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Your API Token</label>
                        <input type="password" name="ai_api_token" value="{{ old('ai_api_token') }}" placeholder="Paste your API key here..."
                               class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-indigo-500 focus:border-indigo-500 font-mono text-sm">
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                            <span x-show="aiProvider === 'gemini'">Get from <a href="https://aistudio.google.com/apikey" target="_blank" class="text-indigo-600 dark:text-indigo-400 hover:underline">Google AI Studio</a></span>
                            <span x-show="aiProvider === 'openai'">Get from <a href="https://platform.openai.com/api-keys" target="_blank" class="text-indigo-600 dark:text-indigo-400 hover:underline">OpenAI Platform</a></span>
                        </p>
                        @error('ai_api_token') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                {{-- Model Selection --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">AI Model</label>
                    <select name="ai_model" x-model="aiModel" class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-purple-500 focus:border-purple-500">
                        <template x-if="aiProvider === 'gemini'">
                            <template x-for="(label, key) in geminiModels" :key="key">
                                <option :value="key" x-text="label"></option>
                            </template>
                        </template>
                        <template x-if="aiProvider === 'openai'">
                            <template x-for="(label, key) in openaiModels" :key="key">
                                <option :value="key" x-text="label"></option>
                            </template>
                        </template>
                    </select>
                </div>

                {{-- System Instruction --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">System Instruction / Training Prompt</label>
                    <textarea name="ai_system_instruction" rows="5" placeholder="You are a customer support assistant for [Company Name]. You help customers with their questions about our products and services. Always be polite and helpful. If you don't know the answer, suggest contacting support."
                              class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-purple-500 focus:border-purple-500 text-sm">{{ old('ai_system_instruction') }}</textarea>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">This instructs the AI how to behave and respond. Be specific about your business, tone, and rules.</p>
                    @error('ai_system_instruction') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- Knowledge Base Text --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Knowledge Base <span class="text-gray-400">(paste your info)</span></label>
                    <textarea name="ai_knowledge_base" rows="6" placeholder="Paste your product info, FAQ, pricing, business details here...&#10;&#10;Example:&#10;- Our business hours are 9am-5pm Mon-Fri&#10;- Pricing: Basic $10/mo, Pro $25/mo&#10;- Support email: support@example.com"
                              class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-purple-500 focus:border-purple-500 text-sm">{{ old('ai_knowledge_base') }}</textarea>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">The AI will use this information to answer questions. Add product details, FAQ, pricing, etc.</p>
                </div>

                {{-- Knowledge File Upload --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Knowledge File <span class="text-gray-400">(optional)</span></label>
                    <input type="file" name="ai_knowledge_file" accept=".txt,.pdf,.md,.csv,.json"
                           class="w-full text-sm text-gray-500 dark:text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-medium file:bg-indigo-100 dark:file:bg-indigo-500/15 file:text-indigo-700 dark:file:text-indigo-400 hover:file:bg-indigo-200 file:cursor-pointer">
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Upload a .txt, .md, .csv, or .json file with your knowledge data. Max 10MB.</p>
                    @error('ai_knowledge_file') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- Advanced Settings --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Max Tokens</label>
                        <input type="number" name="ai_max_tokens" value="{{ old('ai_max_tokens', 1000) }}" min="100" max="8000"
                               class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-purple-500 focus:border-purple-500 text-sm">
                        <p class="text-[10px] text-gray-400 mt-1">Max reply length. Higher = longer replies + more cost.</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Temperature</label>
                        <input type="number" name="ai_temperature" value="{{ old('ai_temperature', 0.7) }}" min="0" max="2" step="0.1"
                               class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:ring-purple-500 focus:border-purple-500 text-sm">
                        <p class="text-[10px] text-gray-400 mt-1">0 = precise, 1 = creative, 2 = very random</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Setup Instructions --}}
        <div class="glass-card p-4 bg-purple-50/50 dark:bg-purple-500/5 border border-purple-200/50 dark:border-purple-500/20">
            <h4 class="text-sm font-medium text-purple-800 dark:text-purple-400 mb-2">📋 Setup Instructions</h4>
            <ol class="text-xs text-purple-700 dark:text-purple-300 space-y-1 list-decimal list-inside">
                <li>Create a bot via @BotFather on Telegram and paste the token above</li>
                <li>Optionally configure an AI provider (Gemini or ChatGPT) for intelligent replies</li>
                <li>Click "Add Bot" — webhook will be set automatically</li>
                <li>Set up keywords — use "🧠 AI Reply" type to trigger AI-powered responses</li>
                <li>Add the bot to your Telegram group(s) as admin</li>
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

@push('scripts')
<script>
function aiBotForm() {
    return {
        aiProvider: '{{ old("ai_provider", "") }}',
        useGlobalToken: {{ old('ai_use_global_token', true) ? 'true' : 'false' }},
        aiModel: '{{ old("ai_model", "gemini-2.0-flash") }}',
        geminiModels: @json(config('aibot.models.gemini', [])),
        openaiModels: @json(config('aibot.models.openai', [])),
    }
}
</script>
@endpush
@endsection