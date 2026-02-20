{{-- Plan Form — used by create & edit --}}
<div class="space-y-6">
    {{-- Basic Info --}}
    <div class="bg-white dark:bg-gray-800/50 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
        <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Plan Details</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Plan Name *</label>
                <input type="text" name="name" value="{{ old('name', $plan->name ?? '') }}" required class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Base Monthly Price *</label>
                <div class="flex gap-2">
                    <input type="number" name="price" value="{{ old('price', $plan->price ?? 0) }}" step="0.01" min="0" required class="flex-1 rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                    <select name="currency" class="rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                        @foreach(['USD', 'EUR', 'GBP', 'THB'] as $cur)
                            <option value="{{ $cur }}" {{ old('currency', $plan->currency ?? 'USD') === $cur ? 'selected' : '' }}>{{ $cur }}</option>
                        @endforeach
                    </select>
                </div>
                <p class="text-xs text-gray-400 mt-1">Set to 0 for a free plan.</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Sort Order</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', $plan->sort_order ?? 0) }}" min="0" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">&nbsp;</label>
                <div class="flex items-center gap-6 pt-2">
                    <label class="flex items-center gap-2">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $plan->is_active ?? true) ? 'checked' : '' }} class="rounded border-gray-300 dark:border-gray-600 text-indigo-600 focus:ring-indigo-500">
                        <span class="text-sm text-gray-700 dark:text-gray-300">Active</span>
                    </label>
                    <label class="flex items-center gap-2">
                        <input type="checkbox" name="is_custom" value="1" {{ old('is_custom', $plan->is_custom ?? false) ? 'checked' : '' }} class="rounded border-gray-300 dark:border-gray-600 text-purple-600 focus:ring-purple-500">
                        <span class="text-sm text-gray-700 dark:text-gray-300">Custom Plan</span>
                    </label>
                </div>
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Description</label>
                <textarea name="description" rows="2" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:ring-indigo-500 focus:border-indigo-500">{{ old('description', $plan->description ?? '') }}</textarea>
            </div>
        </div>
    </div>

    {{-- Multi-Pricing --}}
    @php
        $existingPrices = old('prices', isset($plan) ? ($plan->prices ?? []) : []);
    @endphp
    <div class="bg-white dark:bg-gray-800/50 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
        <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-1">Billing Cycle Prices</h2>
        <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">
            Set different prices for each billing cycle. Leave empty to disable that cycle.
            The "1 Month" price should match the base price above.
        </p>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach([1 => 'Monthly', 3 => '3 Months', 6 => '6 Months', 12 => 'Yearly'] as $months => $label)
            <div class="p-4 rounded-lg border border-gray-200 dark:border-gray-700">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ $label }}</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400 text-sm">$</span>
                    <input type="number" name="prices[{{ $months }}]"
                           value="{{ $existingPrices[$months] ?? ($months === 1 ? old('price', $plan->price ?? '') : '') }}"
                           step="0.01" min="0" placeholder="—"
                           class="w-full pl-7 rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:ring-indigo-500 focus:border-indigo-500 text-sm">
                </div>
                @if($months > 1)
                <p class="text-xs text-gray-400 mt-1">Total for {{ $months }} months</p>
                @else
                <p class="text-xs text-gray-400 mt-1">Per month</p>
                @endif
            </div>
            @endforeach
        </div>
    </div>

    {{-- Features — Auto-generated from FeatureRegistry --}}
    @php
        $planFeatures = old('features', isset($plan) ? $plan->features ?? [] : ($defaults ?? []));
    @endphp

    @foreach($featureGroups as $groupName => $features)
        <div class="bg-white dark:bg-gray-800/50 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
            <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-1">{{ $groupName }}</h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">Configure limits and toggles for this category.</p>

            <div class="space-y-4">
                @foreach($features as $key => $config)
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 py-3 border-b border-gray-100 dark:border-gray-700 last:border-0">
                        <div class="flex-1">
                            <label class="text-sm font-medium text-gray-700 dark:text-gray-300">{{ $config['label'] }}</label>
                            <p class="text-xs text-gray-500 dark:text-gray-400">{{ $config['description'] }}</p>
                        </div>
                        <div class="sm:w-48">
                            @if($config['type'] === 'boolean')
                                <input type="hidden" name="features[{{ $key }}]" value="0">
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" name="features[{{ $key }}]" value="1"
                                        {{ !empty($planFeatures[$key]) ? 'checked' : '' }}
                                        class="sr-only peer">
                                    <div class="w-11 h-6 bg-gray-200 rounded-full peer dark:bg-gray-600 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-indigo-600"></div>
                                    <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">{{ !empty($planFeatures[$key]) ? 'Enabled' : 'Disabled' }}</span>
                                </label>
                            @else
                                <div class="flex items-center gap-2">
                                    <input type="number" name="features[{{ $key }}]"
                                        value="{{ $planFeatures[$key] ?? $config['default'] }}"
                                        min="-1"
                                        class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:ring-indigo-500 focus:border-indigo-500 text-sm">
                                    <span class="text-xs text-gray-400 whitespace-nowrap">-1 = ∞</span>
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endforeach

    {{-- Submit --}}
    <div class="flex justify-end gap-3">
        <a href="{{ route('plans.index') }}" class="px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700">Cancel</a>
        <button type="submit" class="px-6 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg shadow-sm">
            {{ isset($plan) && $plan->exists ? 'Update Plan' : 'Create Plan' }}
        </button>
    </div>
</div>