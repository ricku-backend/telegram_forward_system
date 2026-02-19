<x-guest-layout>
    <div class="min-h-screen py-8 sm:py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-4xl mx-auto">

            <!-- Navigation Bar -->
            <div class="flex items-center justify-between mb-8">
                <a href="{{ route('landing') }}" class="inline-flex items-center space-x-2 text-sm text-gray-500 dark:text-gray-400 hover:text-blue-600 dark:hover:text-blue-400 transition-colors group">
                    <svg class="w-4 h-4 group-hover:-translate-x-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    <span>Back to Home</span>
                </a>
                <div class="flex items-center space-x-3">
                    @if($title === 'Terms & Conditions')
                        <a href="{{ route('legal.privacy') }}" class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-medium text-gray-500 dark:text-gray-400 hover:text-blue-600 dark:hover:text-blue-400 hover:bg-blue-50 dark:hover:bg-blue-900/20 ring-1 ring-gray-200/60 dark:ring-gray-700/40 transition-all">
                            <svg class="w-3.5 h-3.5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                            Privacy Policy
                        </a>
                    @else
                        <a href="{{ route('legal.terms') }}" class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-medium text-gray-500 dark:text-gray-400 hover:text-blue-600 dark:hover:text-blue-400 hover:bg-blue-50 dark:hover:bg-blue-900/20 ring-1 ring-gray-200/60 dark:ring-gray-700/40 transition-all">
                            <svg class="w-3.5 h-3.5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            Terms & Conditions
                        </a>
                    @endif
                </div>
            </div>

            <!-- Header Card -->
            <div class="glass-card overflow-hidden mb-8">
                <div class="relative px-8 sm:px-12 py-10 sm:py-14 text-center overflow-hidden">
                    <!-- Background decoration -->
                    <div class="absolute inset-0 {{ $icon === 'terms' ? 'bg-gradient-to-br from-blue-50 via-indigo-50/50 to-cyan-50/30 dark:from-blue-900/20 dark:via-indigo-900/10 dark:to-cyan-900/5' : 'bg-gradient-to-br from-green-50 via-emerald-50/50 to-teal-50/30 dark:from-green-900/20 dark:via-emerald-900/10 dark:to-teal-900/5' }}"></div>
                    <div class="absolute top-0 right-0 w-64 h-64 {{ $icon === 'terms' ? 'bg-blue-400/5 dark:bg-blue-400/10' : 'bg-green-400/5 dark:bg-green-400/10' }} rounded-full blur-3xl -translate-y-1/2 translate-x-1/2"></div>
                    <div class="absolute bottom-0 left-0 w-48 h-48 {{ $icon === 'terms' ? 'bg-indigo-400/5 dark:bg-indigo-400/10' : 'bg-emerald-400/5 dark:bg-emerald-400/10' }} rounded-full blur-3xl translate-y-1/2 -translate-x-1/2"></div>

                    <div class="relative">
                        <!-- Logo -->
                        <a href="{{ route('landing') }}" class="inline-flex items-center space-x-3 mb-6 group">
                            @if($logoUrl)
                            <img src="{{ $logoUrl }}" alt="{{ $siteName }}" class="w-10 h-10 rounded-xl object-contain shadow-md">
                            @else
                            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-blue-500 via-blue-600 to-cyan-500 flex items-center justify-center shadow-lg shadow-blue-500/30">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                            </div>
                            @endif
                            <span class="text-lg font-bold bg-gradient-to-r from-blue-600 via-blue-700 to-cyan-600 dark:from-blue-400 dark:via-blue-500 dark:to-cyan-400 bg-clip-text text-transparent group-hover:opacity-80 transition-opacity">{{ $siteName }}</span>
                        </a>

                        <!-- Icon -->
                        <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl mb-5 {{ $icon === 'terms' ? 'bg-blue-100 dark:bg-blue-500/15 shadow-lg shadow-blue-500/10' : 'bg-green-100 dark:bg-green-500/15 shadow-lg shadow-green-500/10' }}">
                            @if($icon === 'terms')
                            <svg class="w-8 h-8 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            @else
                            <svg class="w-8 h-8 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                            </svg>
                            @endif
                        </div>

                        <!-- Title -->
                        <h1 class="text-3xl sm:text-4xl font-extrabold text-gray-900 dark:text-white mb-3">{{ $title }}</h1>
                        <div class="inline-flex items-center space-x-2 px-4 py-1.5 rounded-full {{ $icon === 'terms' ? 'bg-blue-100/80 dark:bg-blue-500/10 text-blue-700 dark:text-blue-400 ring-1 ring-blue-200/60 dark:ring-blue-500/20' : 'bg-green-100/80 dark:bg-green-500/10 text-green-700 dark:text-green-400 ring-1 ring-green-200/60 dark:ring-green-500/20' }} text-xs font-semibold">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span>Last updated: {{ \Carbon\Carbon::parse($lastUpdated)->format('F d, Y') }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Content Card -->
            <div class="glass-card overflow-hidden">
                <div class="px-8 sm:px-12 py-8 sm:py-10">
                    <div class="prose prose-gray dark:prose-invert max-w-none
                                prose-headings:font-bold prose-headings:text-gray-900 dark:prose-headings:text-white
                                prose-h2:text-lg prose-h2:mt-8 prose-h2:mb-4 prose-h2:pb-3 prose-h2:border-b prose-h2:border-gray-100 dark:prose-h2:border-gray-800
                                prose-h3:text-base prose-h3:mt-6 prose-h3:mb-3
                                prose-p:text-gray-600 dark:prose-p:text-gray-400 prose-p:leading-[1.8] prose-p:mb-4 prose-p:text-[0.9375rem]
                                prose-li:text-gray-600 dark:prose-li:text-gray-400 prose-li:text-[0.9375rem] prose-li:leading-[1.8]
                                prose-strong:text-gray-900 dark:prose-strong:text-white prose-strong:font-semibold
                                prose-a:text-blue-600 dark:prose-a:text-blue-400 prose-a:no-underline hover:prose-a:underline prose-a:font-medium
                                prose-ul:space-y-1 prose-ol:space-y-1">
                        {!! $content !!}
                    </div>
                </div>
            </div>

            <!-- Bottom Navigation -->
            <div class="mt-8 glass-card overflow-hidden">
                <div class="px-8 py-5 flex flex-col sm:flex-row items-center justify-between gap-4">
                    <div class="flex items-center space-x-4">
                        <a href="{{ route('legal.terms') }}" class="inline-flex items-center text-sm {{ $title === 'Terms & Conditions' ? 'font-semibold text-gray-900 dark:text-white' : 'text-gray-500 dark:text-gray-400 hover:text-blue-600 dark:hover:text-blue-400' }} transition-colors">
                            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            Terms
                        </a>
                        <span class="text-gray-300 dark:text-gray-700">|</span>
                        <a href="{{ route('legal.privacy') }}" class="inline-flex items-center text-sm {{ $title === 'Privacy Policy' ? 'font-semibold text-gray-900 dark:text-white' : 'text-gray-500 dark:text-gray-400 hover:text-blue-600 dark:hover:text-blue-400' }} transition-colors">
                            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                            Privacy
                        </a>
                    </div>
                    <div class="flex items-center space-x-4">
                        <a href="{{ route('login') }}" class="text-sm text-gray-500 dark:text-gray-400 hover:text-blue-600 dark:hover:text-blue-400 transition-colors">Login</a>
                        <a href="{{ route('register') }}" class="inline-flex items-center px-4 py-2 rounded-xl bg-gradient-to-r from-blue-500 to-cyan-500 text-white font-medium text-sm shadow-lg shadow-blue-500/25 hover:shadow-xl hover:-translate-y-0.5 transition-all duration-200">
                            Sign Up
                            <svg class="w-4 h-4 ml-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Copyright -->
            <p class="mt-6 text-center text-xs text-gray-400 dark:text-gray-500">
                &copy; {{ date('Y') }} {{ $siteName }}. All rights reserved.
            </p>
        </div>
    </div>
</x-guest-layout>