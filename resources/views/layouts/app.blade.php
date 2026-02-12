<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Telegram Forward System') }} - @yield('title', 'Dashboard')</title>

    <!-- Preconnect to External Resources -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="dns-prefetch" href="https://fonts.googleapis.com">
    
    <!-- Fonts -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap">

    <!-- Critical Inline CSS - Prevents FOUC and White Flash -->
    <style>
        /* Set background immediately - prevents white flash */
        html, body {
            background-color: #f3f4f6; /* Tailwind gray-100 */
            margin: 0;
            padding: 0;
        }
        
        /* Prevent layout shift during load */
        * {
            box-sizing: border-box;
        }
        
        /* Smooth fade-in on page load */
        body {
            opacity: 0;
            transition: opacity 0.15s ease-in;
        }
        
        body.loaded {
            opacity: 1;
        }
        
        /* Navigation bar background (prevents flash) */
        nav {
            background-color: #1f2937; /* Tailwind gray-800 */
        }
        
        /* Smooth page transitions */
        body.page-transitioning {
            opacity: 0.97;
            transition: opacity 0.1s ease-out;
        }
    </style>

    <!-- Vite CSS (Production ready) -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Additional Styles -->
    @stack('styles')
</head>
<body class="h-full font-sans antialiased bg-gray-100">
    <div class="min-h-full">
        <!-- Navigation -->
        @include('layouts.navigation')

        <!-- Page Heading -->
        @if (isset($header))
            <header class="bg-white shadow">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                    {{ $header }}
                </div>
            </header>
        @endif

        <!-- Page Content -->
        <main class="py-6">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <!-- Flash Messages -->
                @if (session('success'))
                    <div class="mb-4 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg relative" role="alert">
                        <span class="block sm:inline">{{ session('success') }}</span>
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg relative" role="alert">
                        <span class="block sm:inline">{{ session('error') }}</span>
                    </div>
                @endif

                @if (session('warning'))
                    <div class="mb-4 bg-yellow-50 border border-yellow-200 text-yellow-700 px-4 py-3 rounded-lg relative" role="alert">
                        <span class="block sm:inline">{{ session('warning') }}</span>
                    </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>

    <!-- Scripts -->
    @stack('scripts')
    
    <!-- Page Load & Transition Handler -->
    <script>
        (function() {
            // Fade in when page is ready
            function showPage() {
                document.body.classList.add('loaded');
            }
            
            // Handle page load
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', showPage);
            } else {
                showPage();
            }
            
            // Smooth transitions on navigation (optional)
            document.addEventListener('click', function(e) {
                const link = e.target.closest('a');
                
                // Only apply to internal links
                if (link && 
                    link.href && 
                    !link.target && 
                    !link.href.includes('#') && 
                    link.href.startsWith(window.location.origin)) {
                    
                    // Add slight fade during navigation
                    document.body.classList.add('page-transitioning');
                }
            });
        })();
    </script>
</body>
</html>
