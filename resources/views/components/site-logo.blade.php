@props(['size' => 'md'])

@php
    use App\Models\SiteSetting;

    $sizes = [
        'sm' => 'w-8 h-8',
        'md' => 'w-11 h-11',
        'lg' => 'w-16 h-16',
    ];
    $iconSizes = [
        'sm' => 'w-4 h-4',
        'md' => 'w-6 h-6',
        'lg' => 'w-8 h-8',
    ];
    $sizeClass = $sizes[$size] ?? $sizes['md'];
    $iconSize = $iconSizes[$size] ?? $iconSizes['md'];

    try {
        $logoUrl = SiteSetting::logoUrl();
        $name = SiteSetting::siteName();
    } catch (\Exception $e) {
        $logoUrl = null;
        $name = config('app.name', 'ONE BOT');
    }
@endphp

@if($logoUrl)
    <div class="{{ $sizeClass }} rounded-xl overflow-hidden flex items-center justify-center flex-shrink-0 bg-gradient-to-br from-blue-500/20 via-blue-600/20 to-cyan-500/20 dark:from-blue-600/20 dark:via-blue-700/20 dark:to-cyan-600/20 shadow-lg shadow-blue-500/30">
        <img src="{{ $logoUrl }}"
             alt=""
             class="w-full h-full object-contain p-0.5"
             loading="eager"
             fetchpriority="high"
             decoding="sync">
    </div>
@else
    <div class="{{ $sizeClass }} rounded-xl overflow-hidden flex items-center justify-center flex-shrink-0 bg-gradient-to-br from-blue-500 via-blue-600 to-cyan-500 dark:from-blue-600 dark:via-blue-700 dark:to-cyan-600 shadow-lg shadow-blue-500/30">
        <svg class="{{ $iconSize }} text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
        </svg>
    </div>
@endif