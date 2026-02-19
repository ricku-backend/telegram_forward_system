@props(['user' => null, 'size' => 'md', 'class' => ''])

@php
    $sizeClasses = match($size) {
        'xs' => 'w-6 h-6 text-xs',
        'sm' => 'w-8 h-8 text-sm',
        'md' => 'w-9 h-9 text-sm',
        'lg' => 'w-12 h-12 text-lg',
        'xl' => 'w-16 h-16 text-xl',
        '2xl' => 'w-24 h-24 text-2xl',
        default => 'w-9 h-9 text-sm',
    };
    $u = $user ?? auth()->user();
@endphp

@if($u->avatar_url)
    <img src="{{ $u->avatar_url }}" alt="{{ $u->name }}" class="{{ $sizeClasses }} rounded-full object-cover shadow-lg shadow-blue-500/30 flex-shrink-0 {{ $class }}">
@else
    <div class="{{ $sizeClasses }} rounded-full bg-gradient-to-br from-blue-500 via-blue-600 to-cyan-500 dark:from-blue-600 dark:via-blue-700 dark:to-cyan-600 flex items-center justify-center text-white font-semibold shadow-lg shadow-blue-500/30 flex-shrink-0 {{ $class }}">
        {{ $u->initials }}
    </div>
@endif