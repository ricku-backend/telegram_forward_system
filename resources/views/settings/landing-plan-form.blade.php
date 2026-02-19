@extends('layouts.app')

@section('title', $plan ? 'Edit Plan' : 'Create Plan')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div>
        <a href="{{ route('settings.landing') }}" class="inline-flex items-center text-sm text-gray-500 dark:text-gray-400 hover:text-blue-600 dark:hover:text-blue-400 transition-colors">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Back to Landing Settings
        </a>
    </div>

    <div class="glass-card overflow-hidden">
        <div class="px-6 sm:px-8 py-5 border-b border-blue-100/50 dark:border-blue-900/30 bg-gradient-to-r from-purple-50/50 to-violet-50/30 dark:from-purple-900/20 dark:to-violet-900/10">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">{{ $plan ? 'Edit' : 'Create' }} Pricing Plan</h3>
        </div>

        <form action="{{ $plan ? route('settings.landing.plans.update', $plan) : route('settings.landing.plans.store') }}" method="POST" class="p-6 sm:p-8 space-y-6">
            @csrf
            @if($plan) @method('PUT') @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Plan Name</label>
                    <input type="text" name="name" value="{{ old('name', $plan?->name) }}" required maxlength="50" placeholder="Pro" class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-600 bg-white/50 dark:bg-gray-800/50 text-gray-900 dark:text-white text-sm focus:ring-2 focus:ring-blue-500">
                    @error('name')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Price</label>
                    <input type="number" name="price" value="{{ old('price', $plan?->price ?? 0) }}" required min="0" step="0.01" class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-600 bg-white/50 dark:bg-gray-800/50 text-gray-900 dark:text-white text-sm focus:ring-2 focus:ring-blue-500">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Description</label>
                <input type="text" name="description" value="{{ old('description', $plan?->description) }}" maxlength="255" placeholder="Perfect for growing teams" class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-600 bg-white/50 dark:bg-gray-800/50 text-gray-900 dark:text-white text-sm focus:ring-2 focus:ring-blue-500">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Billing Period</label>
                    <select name="billing_period" class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-600 bg-white/50 dark:bg-gray-800/50 text-gray-900 dark:text-white text-sm focus:ring-2 focus:ring-blue-500">
                        <option value="month" {{ old('billing_period', $plan?->billing_period) === 'month' ? 'selected' : '' }}>Monthly</option>
                        <option value="year" {{ old('billing_period', $plan?->billing_period) === 'year' ? 'selected' : '' }}>Yearly</option>
                        <option value="one-time" {{ old('billing_period', $plan?->billing_period) === 'one-time' ? 'selected' : '' }}>One-time</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Currency</label>
                    <select name="currency" class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-600 bg-white/50 dark:bg-gray-800/50 text-gray-900 dark:text-white text-sm focus:ring-2 focus:ring-blue-500">
                        <option value="USD" {{ old('currency', $plan?->currency) === 'USD' ? 'selected' : '' }}>USD ($)</option>
                        <option value="EUR" {{ old('currency', $plan?->currency) === 'EUR' ? 'selected' : '' }}>EUR (€)</option>
                        <option value="GBP" {{ old('currency', $plan?->currency) === 'GBP' ? 'selected' : '' }}>GBP (£)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Sort Order</label>
                    <input type="number" name="sort_order" value="{{ old('sort_order', $plan?->sort_order ?? 0) }}" required min="0" class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-600 bg-white/50 dark:bg-gray-800/50 text-gray-900 dark:text-white text-sm focus:ring-2 focus:ring-blue-500">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Features (one per line)</label>
                <textarea name="features" rows="6" placeholder="Unlimited Bots&#10;Unlimited Groups&#10;Priority Support" class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-600 bg-white/50 dark:bg-gray-800/50 text-gray-900 dark:text-white text-sm focus:ring-2 focus:ring-blue-500 font-mono">{{ old('features', $plan ? implode("\n", $plan->features ?? []) : '') }}</textarea>
                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Enter each feature on a new line.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">CTA Button Text</label>
                    <input type="text" name="cta_text" value="{{ old('cta_text', $plan?->cta_text ?? 'Get Started') }}" required maxlength="50" class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-600 bg-white/50 dark:bg-gray-800/50 text-gray-900 dark:text-white text-sm focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">CTA URL</label>
                    <input type="text" name="cta_url" value="{{ old('cta_url', $plan?->cta_url ?? '/register') }}" maxlength="255" placeholder="/register" class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-600 bg-white/50 dark:bg-gray-800/50 text-gray-900 dark:text-white text-sm focus:ring-2 focus:ring-blue-500">
                </div>
            </div>

            <div class="flex items-center space-x-6">
                <label class="flex items-center">
                    <input type="checkbox" name="is_popular" value="1" {{ old('is_popular', $plan?->is_popular) ? 'checked' : '' }} class="h-4 w-4 rounded border-gray-300 dark:border-gray-600 text-blue-600 focus:ring-blue-500">
                    <span class="ml-2 text-sm text-gray-900 dark:text-gray-300">⭐ Mark as Popular</span>
                </label>
                <label class="flex items-center">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $plan?->is_active ?? true) ? 'checked' : '' }} class="h-4 w-4 rounded border-gray-300 dark:border-gray-600 text-blue-600 focus:ring-blue-500">
                    <span class="ml-2 text-sm text-gray-900 dark:text-gray-300">Active</span>
                </label>
            </div>

            <div class="flex justify-end space-x-3 pt-4 border-t border-gray-200/60 dark:border-gray-700/40">
                <a href="{{ route('settings.landing') }}" class="px-5 py-2.5 rounded-xl text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700/50 ring-1 ring-gray-200 dark:ring-gray-700">Cancel</a>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-blue-500 to-cyan-500 text-white font-medium text-sm shadow-lg shadow-blue-500/25 hover:shadow-xl hover:-translate-y-0.5 transition-all duration-200">
                    {{ $plan ? 'Update Plan' : 'Create Plan' }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection