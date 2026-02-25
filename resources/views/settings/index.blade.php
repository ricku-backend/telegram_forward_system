@push('head')
{{-- Preload all fonts for the font selector preview --}}
@foreach(\App\Models\SiteSetting::fontOptions() as $font)
<link rel="preload" href="{{ $font['url'] }}" as="style" onload="this.onload=null;this.rel='stylesheet'">
<noscript><link rel="stylesheet" href="{{ $font['url'] }}"></noscript>
@endforeach
@endpush

@extends('layouts.app')

@section('title', 'Site Settings')

@section('content')
<div class="space-y-8 min-w-0 max-w-4xl">

    <!-- Page Header -->
    <div>
        <h2 class="text-2xl sm:text-3xl font-bold bg-gradient-to-r from-blue-600 via-blue-700 to-cyan-600 dark:from-blue-400 dark:via-blue-500 dark:to-cyan-400 bg-clip-text text-transparent">
            Site Settings
        </h2>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Customize your application branding, email, and appearance.</p>
    </div>

    <!-- ═══════════════ Logo Upload Section ═══════════════ -->
    <section class="glass-card overflow-hidden">
        <div class="border-b border-blue-100/50 dark:border-blue-900/30 bg-gradient-to-r from-blue-50/50 to-cyan-50/30 dark:from-blue-900/20 dark:to-cyan-900/10 px-6 sm:px-8 py-4">
            <div class="flex items-center space-x-3">
                <div class="flex items-center justify-center w-10 h-10 rounded-xl bg-blue-100 dark:bg-blue-900/50">
                    <svg class="w-5 h-5 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-base font-semibold text-gray-900 dark:text-white">Site Logo</h3>
                    <p class="text-xs text-gray-500 dark:text-gray-400">Upload a custom logo for sidebar, login, and register pages.</p>
                </div>
            </div>
        </div>
        <div class="p-6 sm:p-8">
            <div x-data="logoUploader()" class="space-y-6">
                <div class="flex items-center space-x-6">
                    <div class="flex-shrink-0">
                        <div class="w-20 h-20 rounded-2xl overflow-hidden ring-2 ring-gray-200/60 dark:ring-gray-700/60 flex items-center justify-center bg-gray-50 dark:bg-gray-800/50">
                            @if($logoUrl)
                                <img src="{{ $logoUrl }}" alt="Current Logo" class="w-full h-full object-contain p-1">
                            @else
                                <div class="flex items-center justify-center w-full h-full bg-gradient-to-br from-blue-500 via-blue-600 to-cyan-500">
                                    <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                                </div>
                            @endif
                        </div>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-900 dark:text-white">{{ $logoUrl ? 'Custom logo active' : 'Using default icon' }}</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">Recommended: 200×200px, PNG or SVG, max 2MB</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('settings.logo.upload') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="relative" @dragover.prevent="dragging = true" @dragleave.prevent="dragging = false" @drop.prevent="dragging = false; handleDrop($event)">
                        <label :class="dragging ? 'border-blue-500 bg-blue-50/50 dark:bg-blue-900/20' : 'border-gray-300 dark:border-gray-600 hover:border-blue-400 dark:hover:border-blue-500'"
                               class="flex flex-col items-center justify-center w-full h-40 border-2 border-dashed rounded-2xl cursor-pointer transition-colors">
                            <template x-if="previewUrl">
                                <div class="flex items-center space-x-4">
                                    <img :src="previewUrl" class="w-16 h-16 rounded-xl object-contain ring-1 ring-gray-200 dark:ring-gray-700">
                                    <div>
                                        <p class="text-sm font-medium text-gray-900 dark:text-white" x-text="fileName"></p>
                                        <p class="text-xs text-gray-500 dark:text-gray-400" x-text="fileSize"></p>
                                        <p class="text-xs text-green-600 dark:text-green-400 mt-1">Ready to upload</p>
                                    </div>
                                </div>
                            </template>
                            <template x-if="!previewUrl">
                                <div class="flex flex-col items-center">
                                    <svg class="w-8 h-8 text-gray-400 dark:text-gray-500 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                                    <p class="text-sm text-gray-600 dark:text-gray-400"><span class="font-medium text-blue-600 dark:text-blue-400">Click to upload</span> or drag and drop</p>
                                    <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">PNG, JPG, SVG or WebP (max 2MB)</p>
                                </div>
                            </template>
                            <input type="file" name="logo" accept="image/png,image/jpeg,image/svg+xml,image/webp" class="hidden" @change="handleFile($event)" x-ref="fileInput">
                        </label>
                    </div>
                    @error('logo')<p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
                    <div class="flex items-center justify-between mt-4">
                        <div>
                            @if($hasLogo)
                            <button type="button" onclick="event.preventDefault(); if(confirm('Remove custom logo?')) document.getElementById('remove-logo-form').submit();"
                                class="inline-flex items-center px-3.5 py-2 rounded-xl text-xs font-medium text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/20 ring-1 ring-red-200/40 dark:ring-red-700/30 transition-colors">
                                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                Remove Logo
                            </button>
                            @endif
                        </div>
                        <button type="submit" x-show="previewUrl" x-cloak
                            class="inline-flex items-center px-5 py-2.5 rounded-xl bg-gradient-to-r from-blue-500 to-cyan-500 text-white font-medium text-sm shadow-lg shadow-blue-500/25 hover:shadow-xl hover:-translate-y-0.5 transition-all duration-200">
                            Upload Logo
                        </button>
                    </div>
                </form>
                <form id="remove-logo-form" method="POST" action="{{ route('settings.logo.remove') }}" class="hidden">@csrf @method('DELETE')</form>
            </div>
        </div>
    </section>

    <!-- ═══════════════ Site Name Section ═══════════════ -->
    <section class="glass-card overflow-hidden">
        <div class="border-b border-blue-100/50 dark:border-blue-900/30 bg-gradient-to-r from-purple-50/50 to-violet-50/30 dark:from-purple-900/20 dark:to-violet-900/10 px-6 sm:px-8 py-4">
            <div class="flex items-center space-x-3">
                <div class="flex items-center justify-center w-10 h-10 rounded-xl bg-purple-100 dark:bg-purple-900/50">
                    <svg class="w-5 h-5 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                </div>
                <div>
                    <h3 class="text-base font-semibold text-gray-900 dark:text-white">Site Name</h3>
                    <p class="text-xs text-gray-500 dark:text-gray-400">Change the name displayed across the application.</p>
                </div>
            </div>
        </div>
        <div class="p-6 sm:p-8">
            <form method="POST" action="{{ route('settings.update') }}">
                @csrf @method('PATCH')
                <div class="flex flex-col sm:flex-row items-start sm:items-end gap-4">
                    <div class="w-full sm:flex-1">
                        <label for="site_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Application Name</label>
                        <input type="text" name="site_name" id="site_name" value="{{ old('site_name', $siteName) }}" required maxlength="50" placeholder="ONE BOT"
                            class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-600 bg-white/50 dark:bg-gray-800/50 text-gray-900 dark:text-white text-sm focus:ring-2 focus:ring-blue-500">
                        @error('site_name')<p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
                    </div>
                    <button type="submit" class="w-full sm:w-auto px-5 py-2.5 rounded-xl bg-gradient-to-r from-blue-500 to-cyan-500 text-white font-medium text-sm shadow-lg shadow-blue-500/25 hover:shadow-xl hover:-translate-y-0.5 transition-all duration-200">Save Name</button>
                </div>
            </form>
        </div>
    </section>

    <!-- ═══════════════ Global Font Selection ═══════════════ -->
    <section class="glass-card overflow-hidden">
        <div class="border-b border-blue-100/50 dark:border-blue-900/30 bg-gradient-to-r from-cyan-50/50 to-blue-50/30 dark:from-cyan-900/20 dark:to-blue-900/10 px-6 sm:px-8 py-4">
            <div class="flex items-center space-x-3">
                <div class="flex items-center justify-center w-10 h-10 rounded-xl bg-cyan-100 dark:bg-cyan-900/50">
                    <svg class="w-5 h-5 text-cyan-600 dark:text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h8m-8 6h16"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-base font-semibold text-gray-900 dark:text-white">Global Font</h3>
                    <p class="text-xs text-gray-500 dark:text-gray-400">Default font for the entire site. Users can override this with a personal preference in their profile.</p>
                </div>
            </div>
        </div>
        <div class="p-6 sm:p-8">
            <form method="POST" action="{{ route('settings.font.update') }}" x-data="fontPreview()">
                @csrf @method('PATCH')

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 mb-6">
                    @foreach(\App\Models\SiteSetting::fontOptions() as $key => $font)
                    <label class="relative cursor-pointer group">
                        <input type="radio" name="site_font" value="{{ $key }}"
                               {{ $currentFont === $key ? 'checked' : '' }}
                               @change="selected = '{{ $key }}'; previewFamily = '{{ $font['family'] }}'"
                               class="sr-only peer">
                        <div class="p-4 rounded-2xl ring-1 transition-all duration-200
                                    ring-gray-200/60 dark:ring-gray-700/40
                                    peer-checked:ring-2 peer-checked:ring-blue-500 peer-checked:bg-blue-50/50 dark:peer-checked:bg-blue-900/20
                                    hover:ring-blue-300 dark:hover:ring-blue-600/40 hover:shadow-md">
                            <p class="text-base font-semibold text-gray-900 dark:text-white" style="font-family: {{ $font['family'] }}">
                                {{ $font['name'] }}
                            </p>
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">{{ $font['preview'] }}</p>
                            <p class="text-sm text-gray-600 dark:text-gray-300 mt-2" style="font-family: {{ $font['family'] }}">
                                The quick brown fox jumps.
                            </p>
                        </div>
                        <div class="absolute top-3 right-3 w-5 h-5 rounded-full bg-blue-500 text-white items-center justify-center hidden peer-checked:flex">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                        </div>
                    </label>
                    @endforeach
                </div>

                {{-- Live Preview --}}
                <div class="p-4 rounded-xl bg-gray-50 dark:bg-gray-800/50 ring-1 ring-gray-200/60 dark:ring-gray-700/40 mb-6"
                     :style="'font-family: ' + previewFamily">
                    <p class="text-xs text-gray-400 dark:text-gray-500 mb-2">Live Preview:</p>
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-1">{{ site_name() }} Dashboard</h3>
                    <p class="text-sm text-gray-600 dark:text-gray-400">This is how text will look across the entire application — headings, paragraphs, buttons, and navigation.</p>
                    <div class="flex items-center space-x-3 mt-3">
                        <span class="px-3 py-1.5 rounded-lg bg-blue-500 text-white text-xs font-semibold">Button</span>
                        <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Navigation Link</span>
                        <span class="text-xs text-gray-400 dark:text-gray-500">Small caption</span>
                    </div>
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-blue-500 to-cyan-500 text-white font-medium text-sm shadow-lg shadow-blue-500/25 hover:shadow-xl hover:-translate-y-0.5 transition-all duration-200">
                        Save Global Font
                    </button>
                </div>
            </form>
        </div>
    </section>

    <!-- ═══════════════ Email / SMTP Settings ═══════════════ -->
    <section class="glass-card overflow-hidden" x-data="{ showPassword: false, testEmailOpen: false }">
        <div class="border-b border-blue-100/50 dark:border-blue-900/30 bg-gradient-to-r from-green-50/50 to-emerald-50/30 dark:from-green-900/20 dark:to-emerald-900/10 px-6 sm:px-8 py-4">
            <div class="flex items-center space-x-3">
                <div class="flex items-center justify-center w-10 h-10 rounded-xl bg-green-100 dark:bg-green-900/50">
                    <svg class="w-5 h-5 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-base font-semibold text-gray-900 dark:text-white">Email / SMTP Settings</h3>
                    <p class="text-xs text-gray-500 dark:text-gray-400">Configure email delivery for password resets, verification, and notifications.</p>
                </div>
            </div>
        </div>
        <div class="p-6 sm:p-8">
            <form method="POST" action="{{ route('settings.smtp.update') }}" class="space-y-6">
                @csrf @method('PATCH')
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Mail Driver</label>
                        <select name="mail_mailer" class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-600 bg-white/50 dark:bg-gray-800/50 text-gray-900 dark:text-white text-sm focus:ring-2 focus:ring-blue-500">
                            <option value="smtp" {{ ($smtp['mail_mailer'] ?? '') === 'smtp' ? 'selected' : '' }}>SMTP</option>
                            <option value="sendmail" {{ ($smtp['mail_mailer'] ?? '') === 'sendmail' ? 'selected' : '' }}>Sendmail</option>
                            <option value="log" {{ ($smtp['mail_mailer'] ?? '') === 'log' ? 'selected' : '' }}>Log (Testing)</option>
                        </select>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">SMTP Host</label>
                        <input type="text" name="mail_host" value="{{ old('mail_host', $smtp['mail_host'] ?? '') }}" required placeholder="smtp.gmail.com"
                            class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-600 bg-white/50 dark:bg-gray-800/50 text-gray-900 dark:text-white text-sm focus:ring-2 focus:ring-blue-500">
                        @error('mail_host')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Port</label>
                        <input type="number" name="mail_port" value="{{ old('mail_port', $smtp['mail_port'] ?? '587') }}" required min="1" max="65535"
                            class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-600 bg-white/50 dark:bg-gray-800/50 text-gray-900 dark:text-white text-sm focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Encryption</label>
                        <select name="mail_encryption" class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-600 bg-white/50 dark:bg-gray-800/50 text-gray-900 dark:text-white text-sm focus:ring-2 focus:ring-blue-500">
                            <option value="tls" {{ ($smtp['mail_encryption'] ?? '') === 'tls' ? 'selected' : '' }}>TLS (Recommended)</option>
                            <option value="ssl" {{ ($smtp['mail_encryption'] ?? '') === 'ssl' ? 'selected' : '' }}>SSL</option>
                            <option value="null" {{ ($smtp['mail_encryption'] ?? '') === 'null' ? 'selected' : '' }}>None</option>
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">SMTP Username</label>
                        <input type="text" name="mail_username" value="{{ old('mail_username', $smtp['mail_username'] ?? '') }}" required placeholder="your@gmail.com"
                            class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-600 bg-white/50 dark:bg-gray-800/50 text-gray-900 dark:text-white text-sm focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">SMTP Password</label>
                        <div class="relative">
                            <input :type="showPassword ? 'text' : 'password'" name="mail_password" placeholder="{{ $smtp['mail_password_encrypted'] ? '••••••••••••••••' : 'App password or SMTP password' }}"
                                class="w-full px-4 py-2.5 pr-10 rounded-xl border border-gray-300 dark:border-gray-600 bg-white/50 dark:bg-gray-800/50 text-gray-900 dark:text-white text-sm focus:ring-2 focus:ring-blue-500">
                            <button type="button" @click="showPassword = !showPassword" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                                <svg x-show="!showPassword" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                <svg x-show="showPassword" x-cloak class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                            </button>
                        </div>
                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                            {{ $smtp['mail_password_encrypted'] ? 'Leave blank to keep current password.' : 'For Gmail, use an App Password.' }}
                        </p>
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">From Address</label>
                        <input type="email" name="mail_from_address" value="{{ old('mail_from_address', $smtp['mail_from_address'] ?? '') }}" required placeholder="noreply@yourdomain.com"
                            class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-600 bg-white/50 dark:bg-gray-800/50 text-gray-900 dark:text-white text-sm focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">From Name</label>
                        <input type="text" name="mail_from_name" value="{{ old('mail_from_name', $smtp['mail_from_name'] ?? '') }}" required placeholder="ONE BOT" maxlength="100"
                            class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-600 bg-white/50 dark:bg-gray-800/50 text-gray-900 dark:text-white text-sm focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>
                <div class="p-4 rounded-xl bg-amber-50/50 dark:bg-amber-900/10 ring-1 ring-amber-200/60 dark:ring-amber-700/30">
                    <div class="flex items-start space-x-3">
                        <svg class="w-5 h-5 text-amber-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
                        <div class="text-xs text-amber-800 dark:text-amber-300">
                            <p class="font-semibold mb-1">Gmail Users:</p>
                            <p>Use an <strong>App Password</strong> instead of your Google account password. Go to
                                <a href="https://myaccount.google.com/apppasswords" target="_blank" class="underline font-medium">Google App Passwords</a> to generate one.</p>
                        </div>
                    </div>
                </div>
                <div class="flex items-center justify-between pt-4 border-t border-gray-200/60 dark:border-gray-700/40">
                    <button type="button" @click="testEmailOpen = !testEmailOpen"
                        class="inline-flex items-center px-4 py-2 rounded-xl text-sm font-medium text-green-600 dark:text-green-400 ring-1 ring-green-200/60 dark:ring-green-700/30 hover:bg-green-50 dark:hover:bg-green-900/20 transition-colors">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        Send Test Email
                    </button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-blue-500 to-cyan-500 text-white font-medium text-sm shadow-lg shadow-blue-500/25 hover:shadow-xl hover:-translate-y-0.5 transition-all duration-200">
                        Save Email Settings
                    </button>
                </div>
            </form>
            <div x-show="testEmailOpen" x-cloak x-transition class="mt-4 p-4 rounded-xl bg-green-50/50 dark:bg-green-900/10 ring-1 ring-green-200/60 dark:ring-green-700/30">
                <form method="POST" action="{{ route('settings.smtp.test') }}" class="flex flex-col sm:flex-row items-start sm:items-end gap-3">
                    @csrf
                    <div class="flex-1 w-full">
                        <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Send test email to:</label>
                        <input type="email" name="test_email" value="{{ auth()->user()->email }}" required placeholder="test@example.com"
                            class="w-full px-4 py-2 rounded-xl border border-gray-300 dark:border-gray-600 bg-white/50 dark:bg-gray-800/50 text-gray-900 dark:text-white text-sm focus:ring-2 focus:ring-green-500">
                    </div>
                    <button type="submit" class="w-full sm:w-auto px-5 py-2 rounded-xl bg-green-600 hover:bg-green-700 text-white font-medium text-sm transition-colors">Send Test</button>
                </form>
            </div>
        </div>
    </section>

    <!-- ═══════════════ Auto-Delete Forward Logs ═══════════════ -->
    <section class="glass-card overflow-hidden">
        <div class="border-b border-blue-100/50 dark:border-blue-900/30 bg-gradient-to-r from-red-50/50 to-orange-50/30 dark:from-red-900/20 dark:to-orange-900/10 px-6 sm:px-8 py-4">
            <div class="flex items-center space-x-3">
                <div class="flex items-center justify-center w-10 h-10 rounded-xl bg-red-100 dark:bg-red-900/50">
                    <svg class="w-5 h-5 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-base font-semibold text-gray-900 dark:text-white">Auto-Delete Forward Logs</h3>
                    <p class="text-xs text-gray-500 dark:text-gray-400">Automatically delete old forward logs after a set number of days.</p>
                </div>
            </div>
        </div>
        <div class="p-6 sm:p-8">
            <form method="POST" action="{{ route('settings.auto-delete') }}">
                @csrf @method('PATCH')
                <div class="flex flex-col sm:flex-row items-start sm:items-end gap-4">
                    <div class="w-full sm:flex-1">
                        <label for="auto_delete_logs_days" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Delete logs older than (days)</label>
                        <input type="number" name="auto_delete_logs_days" id="auto_delete_logs_days"
                            value="{{ old('auto_delete_logs_days', $autoDeleteDays) }}"
                            min="1" max="365" placeholder="Leave empty to disable"
                            class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-600 bg-white/50 dark:bg-gray-800/50 text-gray-900 dark:text-white text-sm focus:ring-2 focus:ring-blue-500">
                        <p class="mt-1.5 text-xs text-gray-500 dark:text-gray-400">
                            {{ $autoDeleteDays ? "Currently: Logs older than {$autoDeleteDays} days are auto-deleted daily at 3:00 AM." : 'Disabled: No automatic cleanup. Leave empty or clear to disable.' }}
                        </p>
                    </div>
                    <button type="submit" class="w-full sm:w-auto px-5 py-2.5 rounded-xl bg-gradient-to-r from-blue-500 to-cyan-500 text-white font-medium text-sm shadow-lg shadow-blue-500/25 hover:shadow-xl hover:-translate-y-0.5 transition-all duration-200">Save Setting</button>
                </div>
            </form>
            <p class="mt-3 text-xs text-gray-400 dark:text-gray-500">Or run manual cleanup via command: <code class="px-1.5 py-0.5 bg-gray-100 dark:bg-gray-800 rounded text-xs font-mono">php artisan logs:clean</code></p>
        </div>
    </section>

    {{-- ★ NEW: Free Trial Settings --}}
    @include('settings.partials.trial-settings')

    @include('settings.partials.legal-settings')

    {{-- Notification Templates Section --}}
    @include('settings.partials.notification-templates')
</div>

<script>
function logoUploader() {
    return {
        dragging: false, previewUrl: null, fileName: '', fileSize: '',
        handleFile(event) { const file = event.target.files[0]; if (file) this.processFile(file); },
        handleDrop(event) { const file = event.dataTransfer.files[0]; if (file) { this.processFile(file); this.$refs.fileInput.files = event.dataTransfer.files; } },
        processFile(file) {
            if (!file.type.startsWith('image/')) { alert('Please select an image file.'); return; }
            if (file.size > 2 * 1024 * 1024) { alert('File size must be less than 2MB.'); return; }
            this.fileName = file.name;
            this.fileSize = (file.size / 1024).toFixed(1) + ' KB';
            const reader = new FileReader();
            reader.onload = (e) => { this.previewUrl = e.target.result; };
            reader.readAsDataURL(file);
        }
    };
}

function fontPreview() {
    return {
        selected: '{{ $currentFont }}',
        previewFamily: {!! json_encode(site_font()['family']) !!},
    };
}
</script>

@endsection