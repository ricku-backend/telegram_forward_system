@props(['avatarUrl' => null, 'username' => '', 'size' => 'sm', 'class' => ''])

@php
    $sizeClasses = match($size) {
        'xs' => 'w-6 h-6 text-xs',
        'sm' => 'w-8 h-8 text-xs',
        'md' => 'w-10 h-10 text-sm',
        'lg' => 'w-12 h-12 text-sm',
        default => 'w-8 h-8 text-xs',
    };
    $initial = strtoupper(substr($username ?: '?', 0, 1));
    $fullUrl = $avatarUrl ? asset('storage/' . $avatarUrl) : null;
@endphp

@if($fullUrl)
    <img src="{{ $fullUrl }}" alt="{{ $username }}" class="{{ $sizeClasses }} rounded-full object-cover ring-2 ring-gray-200 dark:ring-gray-700 flex-shrink-0 {{ $class }}">
@else
    <div class="{{ $sizeClasses }} rounded-full bg-gradient-to-br from-gray-400 to-gray-500 dark:from-gray-600 dark:to-gray-700 flex items-center justify-center text-white font-medium ring-2 ring-gray-200 dark:ring-gray-700 flex-shrink-0 {{ $class }}">
        {{ $initial }}
    </div>
@endif