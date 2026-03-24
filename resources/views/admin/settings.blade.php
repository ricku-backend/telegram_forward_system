@extends('layouts.app')

@section('title', 'App Settings')

@section('content')
<div class="max-w-7xl mx-auto" x-data="{ tab: 'branding' }">
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-white">App Settings</h2>
        <p class="text-sm text-gray-400 mt-1">Manage branding, theme, background, and maintenance in one place.</p>
    </div>

    @if (session('status'))
        <div class="mb-4 glass-card p-4 border-l-4 border-green-500">
            <p class="text-sm text-green-400">{{ session('status') }}</p>
        </div>
    @endif

    <div class="glass-card p-2 mb-6">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-2">
            <button @click="tab = 'branding'" :class="tab === 'branding' ? 'nav-active-glass' : 'nav-hover-glass text-gray-300'" class="rounded-xl px-3 py-2 text-sm font-medium">Branding</button>
            <button @click="tab = 'theme'" :class="tab === 'theme' ? 'nav-active-glass' : 'nav-hover-glass text-gray-300'" class="rounded-xl px-3 py-2 text-sm font-medium">Theme</button>
            <button @click="tab = 'background'" :class="tab === 'background' ? 'nav-active-glass' : 'nav-hover-glass text-gray-300'" class="rounded-xl px-3 py-2 text-sm font-medium">Background</button>
            <button @click="tab = 'maintenance'" :class="tab === 'maintenance' ? 'nav-active-glass' : 'nav-hover-glass text-gray-300'" class="rounded-xl px-3 py-2 text-sm font-medium">Maintenance</button>
        </div>
    </div>

    <div x-show="tab === 'branding'" x-cloak>
        @livewire('admin.branding-settings')
    </div>

    <div x-show="tab === 'theme'" x-cloak>
        @livewire('admin.theme-settings')
    </div>

    <div x-show="tab === 'background'" x-cloak>
        @livewire('admin.background-settings')
    </div>

    <div x-show="tab === 'maintenance'" x-cloak>
        @livewire('admin.maintenance-settings')
    </div>
</div>
@endsection
