@push('head')
@foreach(\App\Models\SiteSetting::fontOptions() as $font)
<link rel="preload" href="{{ $font['url'] }}" as="style" onload="this.onload=null;this.rel='stylesheet'">
<noscript><link rel="stylesheet" href="{{ $font['url'] }}"></noscript>
@endforeach
@endpush

@extends('layouts.app')

@section('title', 'Profile Settings')

@section('content')
<div class="space-y-8 min-w-0 max-w-4xl">

    <!-- Page Header -->
    <div>
        <h2 class="text-2xl sm:text-3xl font-bold bg-gradient-to-r from-blue-600 via-blue-700 to-cyan-600 dark:from-blue-400 dark:via-blue-500 dark:to-cyan-400 bg-clip-text text-transparent">
            Profile Settings
        </h2>
        <p class="mt-1 text-sm text-gray-400 dark:text-gray-400">Manage your account settings and security preferences.</p>
    </div>

    <!-- Success Messages -->
    @if(session('status') === 'avatar-updated')
    <div class="rounded-xl bg-green-50 dark:bg-green-900/20 p-4 ring-1 ring-green-200 dark:ring-green-800">
        <div class="flex items-center">
            <svg class="w-5 h-5 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            <p class="text-sm text-green-700 dark:text-green-400">Profile photo updated successfully.</p>
        </div>
    </div>
    @elseif(session('status') === 'avatar-removed')
    <div class="rounded-xl bg-green-50 dark:bg-green-900/20 p-4 ring-1 ring-green-200 dark:ring-green-800">
        <div class="flex items-center">
            <svg class="w-5 h-5 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            <p class="text-sm text-green-700 dark:text-green-400">Profile photo removed.</p>
        </div>
    </div>
    @elseif(session('status') === 'font-updated')
    <div class="rounded-xl bg-green-50 dark:bg-green-900/20 p-4 ring-1 ring-green-200 dark:ring-green-800">
        <div class="flex items-center">
            <svg class="w-5 h-5 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            <p class="text-sm text-green-700 dark:text-green-400">Font preference updated. Refresh the page to see the change.</p>
        </div>
    </div>
    @elseif(session('error'))
    <div class="rounded-xl bg-red-50 dark:bg-red-900/20 p-4 ring-1 ring-red-200 dark:ring-red-800">
        <div class="flex items-center">
            <svg class="w-5 h-5 text-red-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <p class="text-sm text-red-700 dark:text-red-400">{{ session('error') }}</p>
        </div>
    </div>
    @endif

    <!-- Profile Photo -->
    <section class="glass-card overflow-hidden">
        <div class="border-b border-blue-100/50 dark:border-blue-900/30 bg-gradient-to-r from-blue-50/50 to-cyan-50/30 dark:from-blue-900/20 dark:to-cyan-900/10 px-6 sm:px-8 py-4">
            <div class="flex items-center space-x-3">
                <div class="flex items-center justify-center w-10 h-10 rounded-xl bg-blue-100 dark:bg-blue-900/50">
                    <svg class="w-5 h-5 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-base font-semibold text-white">Profile Photo</h3>
                    <p class="text-xs text-gray-400 dark:text-gray-400">Upload a profile picture. Max 2MB. JPG, PNG, GIF, or WebP.</p>
                </div>
            </div>
        </div>
        <div class="p-6 sm:p-8">
            <div class="flex items-center space-x-6">
                <div class="relative group">
                    <x-user-avatar :user="$user" size="2xl" />
                    <label for="avatar-input" class="absolute inset-0 rounded-full bg-black/50 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity cursor-pointer">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </label>
                </div>
                <div class="flex-1 space-y-3">
                    <form method="POST" action="{{ route('profile.avatar') }}" enctype="multipart/form-data" id="avatar-form">
                        @csrf
                        <input type="file" name="avatar" id="avatar-input" accept="image/*" class="hidden" onchange="document.getElementById('avatar-form').submit()">
                        <label for="avatar-input" class="inline-flex items-center px-4 py-2 rounded-xl bg-gradient-to-r from-blue-500 to-cyan-500 text-white font-medium text-sm shadow-lg shadow-blue-500/25 hover:shadow-xl hover:-translate-y-0.5 transition-all duration-200 cursor-pointer">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                            Upload Photo
                        </label>
                    </form>
                    @if($user->avatar)
                    <form method="POST" action="{{ route('profile.avatar.remove') }}">
                        @csrf @method('DELETE')
                        <button type="submit" class="inline-flex items-center px-4 py-2 rounded-xl text-sm font-medium text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/20 ring-1 ring-red-200 dark:ring-red-800 transition-colors">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            Remove Photo
                        </button>
                    </form>
                    @endif
                    <p class="text-xs text-gray-400 dark:text-gray-400">Click the image or button to upload.</p>
                </div>
            </div>
            @error('avatar')<p class="mt-3 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>@enderror

            @if(($socialAccounts ?? collect())->isNotEmpty())
            <div class="mt-7 pt-6 border-t border-white/10/60 dark:dark:border-white/12/50">
                <h4 class="text-sm font-semibold text-white mb-3">Use Social Profile Image</h4>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                    @foreach($socialAccounts as $social)
                    <div class="rounded-xl border border-white/10 dark:dark:border-white/12 bg-white/5 dark:bg-white/5 p-3 flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3 min-w-0">
                            <img src="{{ $social->provider_avatar }}" alt="{{ $social->provider }} avatar" class="w-10 h-10 rounded-full object-cover">
                            <div class="min-w-0">
                                <p class="text-sm font-semibold text-white capitalize truncate">{{ $social->provider }}</p>
                                <p class="text-xs text-gray-400 dark:text-gray-400 truncate">{{ $social->provider_username ?: ($social->provider_email ?: 'Connected') }}</p>
                            </div>
                        </div>
                        <form method="POST" action="{{ route('profile.avatar.social') }}">
                            @csrf
                            <input type="hidden" name="social_account_id" value="{{ $social->id }}">
                            <button type="submit" class="text-xs px-2.5 py-1.5 rounded-lg bg-blue-600 text-white hover:bg-blue-700 transition-colors">Use</button>
                        </form>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </section>

    <!-- ═══════════════ Personal Font Preference ═══════════════ -->
    <section class="glass-card overflow-hidden">
        <div class="border-b border-blue-100/50 dark:border-blue-900/30 bg-gradient-to-r from-cyan-50/50 to-blue-50/30 dark:from-cyan-900/20 dark:to-blue-900/10 px-6 sm:px-8 py-4">
            <div class="flex items-center space-x-3">
                <div class="flex items-center justify-center w-10 h-10 rounded-xl bg-cyan-100 dark:bg-cyan-900/50">
                    <svg class="w-5 h-5 text-cyan-600 dark:text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h8m-8 6h16"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-base font-semibold text-white">Font Preference</h3>
                    <p class="text-xs text-gray-400 dark:text-gray-400">Choose a personal font. This only affects your own view. Other users won't see this change.</p>
                </div>
            </div>
        </div>
        <div class="p-6 sm:p-8">
            <form method="POST" action="{{ route('profile.font') }}" x-data="userFontPreview()">
                @csrf @method('PATCH')

                {{-- Use Global Default option --}}
                <div class="mb-4">
                    <label class="relative cursor-pointer group">
                        <input type="radio" name="font_preference" value="__global__"
                               {{ $currentFont === '__global__' ? 'checked' : '' }}
                               @change="selected = '__global__'; previewFamily = {!! json_encode(\App\Models\SiteSetting::fontConfig(\App\Models\SiteSetting::globalFont())['family']) !!}"
                               class="sr-only peer">
                        <div class="p-4 rounded-2xl ring-1 transition-all duration-200
                                    ring-white/10 dark:ring-gray-700/40
                                    peer-checked:ring-2 peer-checked:ring-blue-500 peer-checked:bg-blue-50/50 dark:peer-checked:bg-blue-900/20
                                    hover:ring-blue-300 dark:hover:ring-blue-600/40">
                            <div class="flex items-center space-x-3">
                                <span class="text-lg">🌐</span>
                                <div>
                                    <p class="text-sm font-semibold text-white">Use Global Default ({{ $globalFontName }})</p>
                                    <p class="text-xs text-gray-400 dark:text-gray-400">Follow whatever the admin sets as the site font.</p>
                                </div>
                            </div>
                        </div>
                        <div class="absolute top-3 right-3 w-5 h-5 rounded-full bg-blue-500 text-white items-center justify-center hidden peer-checked:flex">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                        </div>
                    </label>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 mb-6">
                    @foreach(\App\Models\SiteSetting::fontOptions() as $key => $font)
                    <label class="relative cursor-pointer group">
                        <input type="radio" name="font_preference" value="{{ $key }}"
                               {{ $currentFont === $key ? 'checked' : '' }}
                               @change="selected = @js($key); previewFamily = @js($font['family'])"
                               class="sr-only peer">
                        <div class="p-3 rounded-2xl ring-1 transition-all duration-200
                                    ring-white/10 dark:ring-gray-700/40
                                    peer-checked:ring-2 peer-checked:ring-blue-500 peer-checked:bg-blue-50/50 dark:peer-checked:bg-blue-900/20
                                    hover:ring-blue-300 dark:hover:ring-blue-600/40 hover:shadow-md">
                            <p class="text-sm font-semibold text-white" style="font-family: {{ $font['family'] }}">{{ $font['name'] }}</p>
                            <p class="text-xs text-gray-400 dark:text-gray-400 mt-0.5">{{ $font['preview'] }}</p>
                            <p class="text-xs text-gray-400 dark:text-gray-300 mt-1.5" style="font-family: {{ $font['family'] }}">Quick brown fox jumps.</p>
                        </div>
                        <div class="absolute top-2 right-2 w-4 h-4 rounded-full bg-blue-500 text-white items-center justify-center hidden peer-checked:flex">
                            <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                        </div>
                    </label>
                    @endforeach
                </div>

                <div class="p-4 rounded-xl bg-white/5 dark:bg-white/5 ring-1 ring-white/10 dark:ring-gray-700/40 mb-6"
                     :style="'font-family: ' + previewFamily">
                    <p class="text-xs text-gray-400 dark:text-gray-400 mb-2">Your Preview:</p>
                    <h3 class="text-lg font-bold text-white mb-1">Hello, {{ $user->name }}!</h3>
                    <p class="text-sm text-gray-400 dark:text-gray-400">This is how the dashboard will look with your chosen font.</p>
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-blue-500 to-cyan-500 text-white font-medium text-sm shadow-lg shadow-blue-500/25 hover:shadow-xl hover:-translate-y-0.5 transition-all duration-200">
                        Save Font Preference
                    </button>
                </div>
            </form>
        </div>
    </section>

    <!-- Profile Information -->
    <section class="glass-card overflow-hidden">
        <div class="border-b border-blue-100/50 dark:border-blue-900/30 bg-gradient-to-r from-blue-50/50 to-cyan-50/30 dark:from-blue-900/20 dark:to-cyan-900/10 px-6 sm:px-8 py-4">
            <div class="flex items-center space-x-3">
                <div class="flex items-center justify-center w-10 h-10 rounded-xl bg-blue-100 dark:bg-blue-900/50">
                    <svg class="w-5 h-5 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-base font-semibold text-white">Profile Information</h3>
                    <p class="text-xs text-gray-400 dark:text-gray-400">Update your name and email address.</p>
                </div>
            </div>
        </div>
        <div class="p-6 sm:p-8">
            @include('profile.partials.update-profile-information-form')
        </div>
    </section>

    <!-- Update Password -->
    <section class="glass-card overflow-hidden">
        <div class="border-b border-blue-100/50 dark:border-blue-900/30 bg-gradient-to-r from-amber-50/50 to-yellow-50/30 dark:from-amber-900/20 dark:to-yellow-900/10 px-6 sm:px-8 py-4">
            <div class="flex items-center space-x-3">
                <div class="flex items-center justify-center w-10 h-10 rounded-xl bg-amber-100 dark:bg-amber-900/50">
                    <svg class="w-5 h-5 text-amber-600 dark:text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-base font-semibold text-white">Update Password</h3>
                    <p class="text-xs text-gray-400 dark:text-gray-400">Use a strong, unique password to keep your account secure.</p>
                </div>
            </div>
        </div>
        <div class="p-6 sm:p-8">
            @include('profile.partials.update-password-form')
        </div>
    </section>

    <!-- Two-Factor Authentication -->
    <section class="glass-card overflow-hidden">
        <div class="border-b border-blue-100/50 dark:border-blue-900/30 bg-gradient-to-r from-green-50/50 to-emerald-50/30 dark:from-green-900/20 dark:to-emerald-900/10 px-6 sm:px-8 py-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="flex items-center justify-center w-10 h-10 rounded-xl bg-green-100 dark:bg-green-900/50">
                        <svg class="w-5 h-5 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-base font-semibold text-white">Two-Factor Authentication</h3>
                        <p class="text-xs text-gray-400 dark:text-gray-400">Add an extra layer of security to your account.</p>
                    </div>
                </div>
                @if(auth()->user()->hasTwoFactorEnabled())
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-green-100 dark:bg-green-500/15 text-green-700 dark:text-green-400 ring-1 ring-green-600/10 dark:ring-green-400/20">
                        <span class="w-1.5 h-1.5 rounded-full bg-green-500 dark:bg-green-400 mr-1.5 animate-pulse"></span>
                        Enabled
                    </span>
                @else
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-white/10 dark:bg-gray-500/15 text-gray-400 dark:text-gray-400 ring-1 ring-gray-600/10 dark:ring-gray-400/20">
                        Disabled
                    </span>
                @endif
            </div>
        </div>
        <div class="p-6 sm:p-8">
            @include('profile.partials.two-factor-form')
        </div>
    </section>

    <!-- Account Information -->
    <section class="glass-card overflow-hidden">
        <div class="border-b border-blue-100/50 dark:border-blue-900/30 bg-gradient-to-r from-purple-50/50 to-violet-50/30 dark:from-purple-900/20 dark:to-violet-900/10 px-6 sm:px-8 py-4">
            <div class="flex items-center space-x-3">
                <div class="flex items-center justify-center w-10 h-10 rounded-xl bg-purple-100 dark:bg-purple-900/50">
                    <svg class="w-5 h-5 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-base font-semibold text-white">Account Information</h3>
                    <p class="text-xs text-gray-400 dark:text-gray-400">Your account details and role.</p>
                </div>
            </div>
        </div>
        <div class="p-6 sm:p-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="p-4 rounded-xl bg-white/5/50 dark:bg-white/10 ring-1 ring-white/10 dark:ring-gray-700/40">
                    <p class="text-xs font-medium text-gray-400 dark:text-gray-400 uppercase tracking-wider mb-1">Role</p>
                    <p class="text-sm font-semibold text-white capitalize">{{ str_replace('_', ' ', auth()->user()->role) }}</p>
                </div>
                <div class="p-4 rounded-xl bg-white/5/50 dark:bg-white/10 ring-1 ring-white/10 dark:ring-gray-700/40">
                    <p class="text-xs font-medium text-gray-400 dark:text-gray-400 uppercase tracking-wider mb-1">Company</p>
                    <p class="text-sm font-semibold text-white">{{ auth()->user()->company->name ?? 'No Company' }}</p>
                </div>
                <div class="p-4 rounded-xl bg-white/5/50 dark:bg-white/10 ring-1 ring-white/10 dark:ring-gray-700/40">
                    <p class="text-xs font-medium text-gray-400 dark:text-gray-400 uppercase tracking-wider mb-1">Member Since</p>
                    <p class="text-sm font-semibold text-white">{{ auth()->user()->created_at->format('M d, Y') }}</p>
                </div>
                <div class="p-4 rounded-xl bg-white/5/50 dark:bg-white/10 ring-1 ring-white/10 dark:ring-gray-700/40">
                    <p class="text-xs font-medium text-gray-400 dark:text-gray-400 uppercase tracking-wider mb-1">2FA Status</p>
                    <p class="text-sm font-semibold {{ auth()->user()->hasTwoFactorEnabled() ? 'text-green-600 dark:text-green-400' : 'text-gray-400 dark:text-gray-400' }}">
                        {{ auth()->user()->hasTwoFactorEnabled() ? 'Protected' : 'Not Enabled' }}
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Delete Account -->
    <section class="glass-card overflow-hidden ring-1 ring-red-200/30 dark:ring-red-800/20">
        <div class="border-b border-red-100/50 dark:border-red-900/30 bg-gradient-to-r from-red-50/50 to-rose-50/30 dark:from-red-900/20 dark:to-rose-900/10 px-6 sm:px-8 py-4">
            <div class="flex items-center space-x-3">
                <div class="flex items-center justify-center w-10 h-10 rounded-xl bg-red-100 dark:bg-red-900/50">
                    <svg class="w-5 h-5 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-base font-semibold text-white">Danger Zone</h3>
                    <p class="text-xs text-gray-400 dark:text-gray-400">Permanently delete your account and all associated data.</p>
                </div>
            </div>
        </div>
        <div class="p-6 sm:p-8">
            @include('profile.partials.delete-user-form')
        </div>
    </section>
</div>

<script>
function userFontPreview() {
    return {
        selected: '{{ $currentFont }}',
        previewFamily: {!! json_encode(site_font()['family']) !!},
    };
}
</script>
@endsection