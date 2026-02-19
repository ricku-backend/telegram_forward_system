@extends('layouts.app')

@section('title', 'Landing Page Settings')

@section('content')
<div class="space-y-8 max-w-4xl">

    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-2xl sm:text-3xl font-bold bg-gradient-to-r from-blue-600 via-blue-700 to-cyan-600 dark:from-blue-400 dark:via-blue-500 dark:to-cyan-400 bg-clip-text text-transparent">Landing Page Settings</h2>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Customize your public landing page content, sections, and pricing.</p>
        </div>
        <a href="{{ route('landing') }}" target="_blank" class="inline-flex items-center px-4 py-2 rounded-xl text-sm font-medium text-blue-600 dark:text-blue-400 ring-1 ring-blue-200 dark:ring-blue-700 hover:bg-blue-50 dark:hover:bg-blue-900/20 transition-colors">
            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
            Preview
        </a>
    </div>

    {{-- General + All Text Settings --}}
    <section class="glass-card overflow-hidden">
        <div class="border-b border-blue-100/50 dark:border-blue-900/30 bg-gradient-to-r from-blue-50/50 to-cyan-50/30 dark:from-blue-900/20 dark:to-cyan-900/10 px-6 sm:px-8 py-4">
            <h3 class="text-base font-semibold text-gray-900 dark:text-white">📝 Page Content & Settings</h3>
            <p class="text-xs text-gray-500 dark:text-gray-400">Edit all text, toggle, theme, stats, and animation speeds.</p>
        </div>
        <div class="p-6 sm:p-8">
            <form method="POST" action="{{ route('settings.landing.update') }}" class="space-y-6">
                @csrf @method('PATCH')

                {{-- Toggle & Theme --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-medium text-gray-500 dark:text-gray-400 mb-1">Landing Page</label>
                        <select name="landing_page_enabled" class="w-full px-3 py-2 rounded-xl border border-gray-300 dark:border-gray-600 bg-white/50 dark:bg-gray-800/50 text-gray-900 dark:text-white text-sm focus:ring-2 focus:ring-blue-500">
                            <option value="1" {{ $settings['landing_page_enabled'] === '1' ? 'selected' : '' }}>✅ Enabled</option>
                            <option value="0" {{ $settings['landing_page_enabled'] !== '1' ? 'selected' : '' }}>🚫 Disabled → Login</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-500 dark:text-gray-400 mb-1">Default Theme</label>
                        <select name="landing_default_theme" class="w-full px-3 py-2 rounded-xl border border-gray-300 dark:border-gray-600 bg-white/50 dark:bg-gray-800/50 text-gray-900 dark:text-white text-sm focus:ring-2 focus:ring-blue-500">
                            <option value="dark" {{ $settings['landing_default_theme'] === 'dark' ? 'selected' : '' }}>🌙 Dark</option>
                            <option value="light" {{ $settings['landing_default_theme'] === 'light' ? 'selected' : '' }}>☀️ Light</option>
                        </select>
                    </div>
                </div>

                {{-- Hero --}}
                <div class="pt-4 border-t border-gray-200/60 dark:border-gray-700/40 space-y-4">
                    <h4 class="text-sm font-semibold text-gray-900 dark:text-white">🔹 Hero Section</h4>
                    @foreach([
                        ['landing_hero_badge', 'Badge Text', 'text'],
                        ['landing_hero_title', 'Title', 'text'],
                        ['landing_hero_subtitle', 'Subtitle', 'textarea'],
                    ] as [$key, $label, $type])
                    <div>
                        <label class="block text-xs font-medium text-gray-500 dark:text-gray-400 mb-1">{{ $label }}</label>
                        @if($type === 'textarea')
                        <textarea name="{{ $key }}" rows="2" class="w-full px-3 py-2 rounded-xl border border-gray-300 dark:border-gray-600 bg-white/50 dark:bg-gray-800/50 text-gray-900 dark:text-white text-sm focus:ring-2 focus:ring-blue-500">{{ $settings[$key] }}</textarea>
                        @else
                        <input type="text" name="{{ $key }}" value="{{ $settings[$key] }}" class="w-full px-3 py-2 rounded-xl border border-gray-300 dark:border-gray-600 bg-white/50 dark:bg-gray-800/50 text-gray-900 dark:text-white text-sm focus:ring-2 focus:ring-blue-500">
                        @endif
                    </div>
                    @endforeach
                    <div class="grid grid-cols-2 gap-4">
                        <div><label class="block text-xs text-gray-500 dark:text-gray-400 mb-1">Primary CTA</label><input type="text" name="landing_hero_cta_primary" value="{{ $settings['landing_hero_cta_primary'] }}" class="w-full px-3 py-2 rounded-xl border border-gray-300 dark:border-gray-600 bg-white/50 dark:bg-gray-800/50 text-sm text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500"></div>
                        <div><label class="block text-xs text-gray-500 dark:text-gray-400 mb-1">Secondary CTA</label><input type="text" name="landing_hero_cta_secondary" value="{{ $settings['landing_hero_cta_secondary'] }}" class="w-full px-3 py-2 rounded-xl border border-gray-300 dark:border-gray-600 bg-white/50 dark:bg-gray-800/50 text-sm text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500"></div>
                    </div>
                    {{-- Hero Stats --}}
                    <div class="grid grid-cols-3 gap-4">
                        @foreach([1,2,3] as $n)
                        <div class="space-y-2">
                            <input type="text" name="landing_hero_stat_{{ $n }}_value" value="{{ $settings['hero_stat_'.$n.'_value'] }}" placeholder="Value" class="w-full px-3 py-2 rounded-xl border border-gray-300 dark:border-gray-600 bg-white/50 dark:bg-gray-800/50 text-sm text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500">
                            <input type="text" name="landing_hero_stat_{{ $n }}_label" value="{{ $settings['hero_stat_'.$n.'_label'] }}" placeholder="Label" class="w-full px-3 py-2 rounded-xl border border-gray-300 dark:border-gray-600 bg-white/50 dark:bg-gray-800/50 text-sm text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500">
                        </div>
                        @endforeach
                    </div>
                </div>

                {{-- Section Titles --}}
                @foreach([
                    ['Features', 'landing_features_title', 'landing_features_subtitle'],
                    ['Pricing', 'landing_pricing_title', 'landing_pricing_subtitle'],
                    ['Privacy', 'landing_privacy_title', 'landing_privacy_subtitle'],
                    ['About', 'landing_about_title', 'landing_about_description'],
                ] as [$label, $titleKey, $descKey])
                <div class="pt-4 border-t border-gray-200/60 dark:border-gray-700/40 space-y-3">
                    <h4 class="text-sm font-semibold text-gray-900 dark:text-white">🔹 {{ $label }} Section</h4>
                    <input type="text" name="{{ $titleKey }}" value="{{ $settings[$titleKey] }}" placeholder="Title" class="w-full px-3 py-2 rounded-xl border border-gray-300 dark:border-gray-600 bg-white/50 dark:bg-gray-800/50 text-sm text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500">
                    <textarea name="{{ $descKey }}" rows="2" placeholder="Description" class="w-full px-3 py-2 rounded-xl border border-gray-300 dark:border-gray-600 bg-white/50 dark:bg-gray-800/50 text-sm text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500">{{ $settings[$descKey] }}</textarea>
                </div>
                @endforeach

                {{-- CTA --}}
                <div class="pt-4 border-t border-gray-200/60 dark:border-gray-700/40 space-y-3">
                    <h4 class="text-sm font-semibold text-gray-900 dark:text-white">🔹 Call To Action</h4>
                    <input type="text" name="landing_cta_title" value="{{ $settings['landing_cta_title'] }}" class="w-full px-3 py-2 rounded-xl border border-gray-300 dark:border-gray-600 bg-white/50 dark:bg-gray-800/50 text-sm text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500">
                    <textarea name="landing_cta_description" rows="2" class="w-full px-3 py-2 rounded-xl border border-gray-300 dark:border-gray-600 bg-white/50 dark:bg-gray-800/50 text-sm text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500">{{ $settings['landing_cta_description'] }}</textarea>
                    <div class="grid grid-cols-2 gap-4">
                        <input type="text" name="landing_cta_btn_primary" value="{{ $settings['landing_cta_btn_primary'] }}" placeholder="Primary button" class="w-full px-3 py-2 rounded-xl border border-gray-300 dark:border-gray-600 bg-white/50 dark:bg-gray-800/50 text-sm text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500">
                        <input type="text" name="landing_cta_btn_secondary" value="{{ $settings['landing_cta_btn_secondary'] }}" placeholder="Secondary button" class="w-full px-3 py-2 rounded-xl border border-gray-300 dark:border-gray-600 bg-white/50 dark:bg-gray-800/50 text-sm text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>

                {{-- Footer --}}
                <div class="pt-4 border-t border-gray-200/60 dark:border-gray-700/40 space-y-3">
                    <h4 class="text-sm font-semibold text-gray-900 dark:text-white">🔹 Footer</h4>
                    <input type="text" name="landing_footer_text" value="{{ $settings['landing_footer_text'] }}" placeholder="Leave blank for default © text" class="w-full px-3 py-2 rounded-xl border border-gray-300 dark:border-gray-600 bg-white/50 dark:bg-gray-800/50 text-sm text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500">
                </div>

                {{-- Animation Speeds --}}
                <div class="pt-4 border-t border-gray-200/60 dark:border-gray-700/40 space-y-3">
                    <h4 class="text-sm font-semibold text-gray-900 dark:text-white">⚡ Animation Speeds (seconds)</h4>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                        @foreach(['hero','features','pricing','about','privacy','cta'] as $sec)
                        <div>
                            <label class="block text-xs text-gray-500 dark:text-gray-400 mb-1 capitalize">{{ $sec }}</label>
                            <input type="number" name="landing_anim_{{ $sec }}" value="{{ $settings['anim_'.$sec] }}" step="0.1" min="0.1" max="3" class="w-full px-3 py-2 rounded-xl border border-gray-300 dark:border-gray-600 bg-white/50 dark:bg-gray-800/50 text-sm text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500">
                        </div>
                        @endforeach
                    </div>
                </div>

                <div class="flex justify-end pt-4">
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-blue-500 to-cyan-500 text-white font-medium text-sm shadow-lg shadow-blue-500/25 hover:shadow-xl hover:-translate-y-0.5 transition-all duration-200">Save All Settings</button>
                </div>
            </form>
        </div>
    </section>

    {{-- Content Sections (Features, About, Privacy, Custom) --}}
    <section class="glass-card overflow-hidden">
        <div class="border-b border-blue-100/50 dark:border-blue-900/30 bg-gradient-to-r from-purple-50/50 to-violet-50/30 dark:from-purple-900/20 dark:to-violet-900/10 px-6 sm:px-8 py-4">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-base font-semibold text-gray-900 dark:text-white">🧩 Content Cards</h3>
                    <p class="text-xs text-gray-500 dark:text-gray-400">Manage Feature, About, Privacy, and Custom section cards.</p>
                </div>
                <a href="{{ route('settings.landing.sections.create') }}" class="inline-flex items-center px-4 py-2 rounded-xl bg-gradient-to-r from-purple-500 to-violet-500 text-white text-sm font-medium shadow-lg shadow-purple-500/25 hover:shadow-xl hover:-translate-y-0.5 transition-all duration-200">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Add Card
                </a>
            </div>
        </div>
        <div class="p-6 sm:p-8">
            @foreach(['feature' => '🔹 Features', 'privacy' => '🔒 Privacy', 'about' => '💡 About', 'custom' => '➕ Custom'] as $type => $label)
            @php $items = $sections->where('section_type', $type); @endphp
            @if($items->count())
            <div class="mb-6">
                <h4 class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-3">{{ $label }}</h4>
                <div class="space-y-2">
                    @foreach($items as $item)
                    <div class="flex items-center justify-between p-3 rounded-xl ring-1 {{ $item->is_active ? 'ring-gray-200/60 dark:ring-gray-700/40' : 'ring-red-200/60 dark:ring-red-700/30 opacity-60' }}">
                        <div class="flex items-center space-x-3 min-w-0">
                            <span class="text-xl flex-shrink-0">{{ $item->icon }}</span>
                            <div class="min-w-0">
                                <p class="text-sm font-medium text-gray-900 dark:text-white truncate">{{ $item->title }}</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400 truncate">{{ Str::limit($item->description, 60) }}</p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-1 flex-shrink-0 ml-3">
                            <span class="text-xs px-2 py-0.5 rounded-full bg-{{ $item->color }}-100 dark:bg-{{ $item->color }}-500/15 text-{{ $item->color }}-700 dark:text-{{ $item->color }}-400 font-medium">{{ $item->color }}</span>
                            <a href="{{ route('settings.landing.sections.edit', $item) }}" class="p-1.5 rounded-lg text-gray-400 hover:text-blue-600 dark:hover:text-blue-400 hover:bg-blue-50 dark:hover:bg-blue-900/20">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            </a>
                            <form action="{{ route('settings.landing.sections.destroy', $item) }}" method="POST" onsubmit="return confirm('Delete?')">
                                @csrf @method('DELETE')
                                <button class="p-1.5 rounded-lg text-gray-400 hover:text-red-600 dark:hover:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/20">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </form>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
            @endforeach
        </div>
    </section>

    {{-- Pricing Plans --}}
    <section class="glass-card overflow-hidden">
        <div class="border-b border-blue-100/50 dark:border-blue-900/30 bg-gradient-to-r from-green-50/50 to-emerald-50/30 dark:from-green-900/20 dark:to-emerald-900/10 px-6 sm:px-8 py-4">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-base font-semibold text-gray-900 dark:text-white">💰 Pricing Plans</h3>
                    <p class="text-xs text-gray-500 dark:text-gray-400">Manage pricing tiers on the landing page.</p>
                </div>
                <a href="{{ route('settings.landing.plans.create') }}" class="inline-flex items-center px-4 py-2 rounded-xl bg-gradient-to-r from-green-500 to-emerald-500 text-white text-sm font-medium shadow-lg shadow-green-500/25 hover:shadow-xl hover:-translate-y-0.5 transition-all duration-200">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Add Plan
                </a>
            </div>
        </div>
        <div class="p-6 sm:p-8">
            @if($plans->isEmpty())
            <p class="text-sm text-gray-500 dark:text-gray-400 text-center py-4">No pricing plans yet.</p>
            @else
            <div class="space-y-3">
                @foreach($plans as $plan)
                <div class="flex items-center justify-between p-4 rounded-xl ring-1 {{ $plan->is_popular ? 'ring-blue-300 dark:ring-blue-600 bg-blue-50/50 dark:bg-blue-900/20' : 'ring-gray-200/60 dark:ring-gray-700/40' }}">
                    <div class="flex items-center space-x-4">
                        <div class="text-center min-w-[60px]">
                            <p class="text-lg font-bold {{ $plan->is_popular ? 'gradient-text' : 'text-gray-900 dark:text-white' }}">{{ $plan->formatted_price }}</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400">{{ $plan->billing_label }}</p>
                        </div>
                        <div>
                            <div class="flex items-center space-x-2">
                                <p class="text-sm font-semibold text-gray-900 dark:text-white">{{ $plan->name }}</p>
                                @if($plan->is_popular)<span class="text-xs px-2 py-0.5 rounded-full bg-blue-100 dark:bg-blue-500/15 text-blue-700 dark:text-blue-400">Popular</span>@endif
                                @if(!$plan->is_active)<span class="text-xs px-2 py-0.5 rounded-full bg-red-100 dark:bg-red-500/15 text-red-700 dark:text-red-400">Inactive</span>@endif
                            </div>
                            <p class="text-xs text-gray-500 dark:text-gray-400">{{ count($plan->features ?? []) }} features</p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-2">
                        <a href="{{ route('settings.landing.plans.edit', $plan) }}" class="p-2 rounded-lg text-gray-400 hover:text-blue-600"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg></a>
                        <form action="{{ route('settings.landing.plans.destroy', $plan) }}" method="POST" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')
                            <button class="p-2 rounded-lg text-gray-400 hover:text-red-600"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg></button>
                        </form>
                    </div>
                </div>
                @endforeach
            </div>
            @endif
        </div>
    </section>
</div>
@endsection