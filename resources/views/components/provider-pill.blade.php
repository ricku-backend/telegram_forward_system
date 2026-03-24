@props(['provider' => 'email'])

@php
    $provider = strtolower((string) $provider);

    $meta = match($provider) {
        'google' => [
            'label' => 'Google',
            'class' => 'bg-red-100 text-red-700 dark:bg-red-500/20 dark:text-red-300',
            'svg' => 'google',
        ],
        'facebook' => [
            'label' => 'Facebook',
            'class' => 'bg-blue-100 text-blue-700 dark:bg-blue-500/20 dark:text-blue-300',
            'svg' => 'facebook',
        ],
        'telegram' => [
            'label' => 'Telegram',
            'class' => 'bg-cyan-100 text-cyan-700 dark:bg-cyan-500/20 dark:text-cyan-300',
            'svg' => 'telegram',
        ],
        'twitter' => [
            'label' => 'X',
            'class' => 'bg-slate-100 text-slate-700 dark:bg-slate-500/20 dark:text-slate-300',
            'svg' => 'x',
        ],
        default => [
            'label' => 'Email',
            'class' => 'bg-white/10 text-gray-300 dark:bg-gray-500/20 dark:text-gray-300',
            'svg' => 'email',
        ],
    };
@endphp

<span class="inline-flex items-center gap-1.5 px-2 py-1 rounded-lg text-[11px] font-semibold {{ $meta['class'] }}">
    @if($meta['svg'] === 'google')
        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
            <path d="M21.805 10.023h-9.792v3.955h5.622c-.245 1.25-.98 2.311-2.091 3.022v2.51h3.383c1.98-1.823 3.122-4.505 3.122-7.687 0-.633-.056-1.243-.244-1.8z" fill="currentColor" />
            <path d="M12.013 22c2.824 0 5.198-.933 6.931-2.49l-3.383-2.51c-.933.622-2.122.999-3.548.999-2.733 0-5.053-1.845-5.88-4.323H2.63v2.578C4.353 19.678 7.943 22 12.013 22z" fill="currentColor" opacity="0.8" />
            <path d="M6.133 13.676a5.98 5.98 0 010-3.81V7.287H2.63a9.986 9.986 0 000 8.967l3.503-2.578z" fill="currentColor" opacity="0.6" />
            <path d="M12.013 5.999c1.535 0 2.912.533 3.993 1.578l2.99-2.99C17.2 2.91 14.827 2 12.013 2 7.943 2 4.353 4.322 2.63 7.287l3.503 2.579c.827-2.478 3.147-4.324 5.88-4.324z" fill="currentColor" opacity="0.9" />
        </svg>
    @elseif($meta['svg'] === 'facebook')
        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
            <path d="M24 12.073C24 5.405 18.627 0 12 0S0 5.405 0 12.073c0 6.025 4.388 11.019 10.125 11.927v-8.437H7.078v-3.49h3.047V9.412c0-3.007 1.792-4.67 4.533-4.67 1.312 0 2.686.235 2.686.235V7.93h-1.514c-1.49 0-1.956.926-1.956 1.874v2.25h3.328l-.532 3.49h-2.796V24C19.612 23.092 24 18.098 24 12.073z"/>
        </svg>
    @elseif($meta['svg'] === 'telegram')
        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
            <path d="M9.78 15.45l-.39 5.49c.56 0 .81-.24 1.11-.53l2.67-2.55 5.53 4.05c1.01.56 1.73.27 2-.93l3.62-16.95v-.01c.32-1.5-.54-2.09-1.52-1.73L1.55 9.47c-1.45.56-1.43 1.37-.25 1.74l5.54 1.73L19.7 4.82c.61-.37 1.17-.16.71.21"/>
        </svg>
    @elseif($meta['svg'] === 'x')
        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
            <path d="M18.901 1.153h3.68l-8.04 9.19L24 22.846h-7.406l-5.8-7.584-6.636 7.584H.478l8.599-9.827L0 1.153h7.594l5.243 6.932 6.064-6.932zm-1.291 19.49h2.039L6.486 3.25H4.3z"/>
        </svg>
    @else
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
        </svg>
    @endif
    <span>{{ $meta['label'] }}</span>
</span>
