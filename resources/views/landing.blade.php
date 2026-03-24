<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $settings['site_name'] }} — {{ $settings['hero_title'] }}</title>
    <meta name="description" content="{{ $settings['hero_subtitle'] }}">

    {{-- CRITICAL: Apply dark mode BEFORE anything renders to prevent white flash --}}
    <script>
        (function() {
            var theme = localStorage.getItem('themeMode') || '{{ ($appSettings?->default_theme_mode ?? $settings["default_theme"]) === "dark" ? "dark" : "light" }}';
            if (theme !== 'dark' && theme !== 'light') {
                theme = 'light';
            }
            localStorage.setItem('themeMode', theme);
            localStorage.setItem('landing-theme', theme);
            if (theme === 'dark') document.documentElement.classList.add('dark');
            document.documentElement.dataset.animations = {{ ($appSettings?->enable_animations ?? true) ? '"on"' : '"off"' }};
        })();
    </script>

    {{-- Google Font (dynamic — global site font for landing) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="{{ $settings['font_url'] }}" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <script src="https://cdn.jsdelivr.net/npm/gsap@3/dist/gsap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3/dist/ScrollTrigger.min.js"></script>
    <style>
        [x-cloak] { display: none !important; }
        html { scroll-behavior: smooth; }
        html.dark { background: #010313; }
        html.dark body { background: #010313; }
        body { font-family: {!! json_encode($settings['font_family']) !!}, sans-serif; }
        :root {
            --color-primary: {{ $appSettings?->primary_color ?? '#3b82f6' }};
            --color-secondary: {{ $appSettings?->secondary_color ?? '#06b6d4' }};
            --color-accent: {{ $appSettings?->accent_color ?? '#22d3ee' }};
            --glass-bg: rgba(255, 255, 255, {{ $appSettings?->glass_opacity ?? '0.08' }});
        }
        .glass { background: rgba(255,255,255,0.03); backdrop-filter: blur(20px); border: 1px solid rgba(255,255,255,0.05); }
        .dark .glass { background: rgba(15,23,42,0.6); }
        .gradient-text { background: linear-gradient(135deg, #3b82f6, #06b6d4, #8b5cf6); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; }
        .glow { box-shadow: 0 0 60px rgba(59,130,246,0.15); }
        .dark .glow { box-shadow: 0 0 80px rgba(59,130,246,0.2); }
        .hero-grid { background-image: radial-gradient(circle, rgba(59,130,246,0.08) 1px, transparent 1px); background-size: 40px 40px; }
        .dark .hero-grid { background-image: radial-gradient(circle, rgba(59,130,246,0.12) 1px, transparent 1px); }
        .float-animation { animation: float 6s ease-in-out infinite; }
        @keyframes float { 0%,100% { transform: translateY(0px); } 50% { transform: translateY(-20px); } }
        .pricing-popular { position: relative; }
        .pricing-popular::before { content: ''; position: absolute; inset: -2px; background: linear-gradient(135deg, #3b82f6, #06b6d4, #8b5cf6); border-radius: 1.25rem; z-index: -1; }
        .gsap-hidden { opacity: 0; }

        @if(($appSettings?->background_pattern ?? 'gradient') === 'dots')
        body {
            background-image: radial-gradient(circle, rgba(148, 163, 184, 0.18) 1px, transparent 1px);
            background-size: 28px 28px;
        }
        @elseif(($appSettings?->background_pattern ?? 'gradient') === 'grid')
        body {
            background-image:
                linear-gradient(rgba(148, 163, 184, 0.18) 1px, transparent 1px),
                linear-gradient(90deg, rgba(148, 163, 184, 0.18) 1px, transparent 1px);
            background-size: 30px 30px;
        }
        @elseif(($appSettings?->background_pattern ?? 'gradient') === 'none')
        body {
            background-image: none !important;
        }
        @endif

        @if(!empty($appSettings?->custom_css))
        {!! $appSettings->custom_css !!}
        @endif
    </style>
</head>
<body class="bg-white/5 dark:bg-dark-950 text-gray-200 dark:text-gray-100 transition-colors duration-300 overflow-x-hidden"
      x-data="landingPage()">

    <!-- ═══════════════════════ NAVBAR ═══════════════════════ -->
    <nav class="fixed top-0 w-full z-50 transition-all duration-300"
         :class="scrolled ? 'bg-white/80 dark:bg-dark-900/80 backdrop-blur-xl shadow-lg shadow-black/5 dark:shadow-black/20' : 'bg-transparent'">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16 lg:h-20">
                <div class="flex items-center space-x-3">
                    @if($settings['logo_url'])
                    <img src="{{ $settings['logo_url'] }}" alt="{{ $settings['site_name'] }}" class="w-9 h-9 rounded-xl object-contain">
                    @else
                    <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-blue-500 via-blue-600 to-cyan-500 flex items-center justify-center shadow-lg shadow-blue-500/30">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    </div>
                    @endif
                    <span class="text-xl font-bold gradient-text">{{ $settings['site_name'] }}</span>
                </div>

                <div class="hidden md:flex items-center space-x-8">
                    <a href="#features" class="text-sm font-medium text-gray-300 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400 transition-colors">Features</a>
                    <a href="#pricing" class="text-sm font-medium text-gray-300 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400 transition-colors">Pricing</a>
                    <a href="#privacy" class="text-sm font-medium text-gray-300 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400 transition-colors">Security</a>
                    <a href="#about" class="text-sm font-medium text-gray-300 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400 transition-colors">About</a>
                </div>

                <div class="flex items-center space-x-3">
                    <button @click="toggleTheme()" class="p-2 rounded-xl text-gray-400 dark:text-gray-400 hover:bg-white/10 dark:hover:bg-gray-800 transition-colors">
                        <svg x-show="theme === 'dark'" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                        <svg x-show="theme === 'light'" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
                    </button>
                    <a href="{{ route('login') }}" class="hidden sm:inline-flex text-sm font-medium text-gray-300 hover:text-blue-600 dark:hover:text-blue-400 px-4 py-2">Login</a>
                    <a href="{{ route('register') }}" class="inline-flex items-center px-5 py-2.5 rounded-xl bg-gradient-to-r from-blue-500 to-cyan-500 text-white text-sm font-semibold shadow-lg shadow-blue-500/25 hover:shadow-xl hover:-translate-y-0.5 transition-all duration-200">Sign Up</a>
                    <button @click="mobileMenu = !mobileMenu" class="md:hidden p-2 rounded-xl text-gray-400 dark:text-gray-400">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                </div>
            </div>
            <div x-show="mobileMenu" x-cloak x-transition class="md:hidden pb-4 space-y-2">
                <a href="#features" @click="mobileMenu=false" class="block px-4 py-2 rounded-xl text-sm text-gray-300 dark:text-gray-300 hover:bg-white/10 dark:hover:bg-gray-800">Features</a>
                <a href="#pricing" @click="mobileMenu=false" class="block px-4 py-2 rounded-xl text-sm text-gray-300 dark:text-gray-300 hover:bg-white/10 dark:hover:bg-gray-800">Pricing</a>
                <a href="#privacy" @click="mobileMenu=false" class="block px-4 py-2 rounded-xl text-sm text-gray-300 dark:text-gray-300 hover:bg-white/10 dark:hover:bg-gray-800">Security</a>
                <a href="#about" @click="mobileMenu=false" class="block px-4 py-2 rounded-xl text-sm text-gray-300 dark:text-gray-300 hover:bg-white/10 dark:hover:bg-gray-800">About</a>
                <a href="{{ route('login') }}" class="block px-4 py-2 rounded-xl text-sm text-blue-600 dark:text-blue-400 font-medium">Login</a>
            </div>
        </div>
    </nav>

    <!-- ═══════════════════════ HERO ═══════════════════════ -->
    <section class="relative min-h-screen flex items-center justify-center hero-grid pt-20" id="hero">
        <div class="absolute top-20 left-1/4 w-96 h-96 bg-blue-500/10 dark:bg-blue-500/20 rounded-full blur-3xl"></div>
        <div class="absolute bottom-20 right-1/4 w-80 h-80 bg-cyan-500/10 dark:bg-cyan-500/15 rounded-full blur-3xl"></div>
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] bg-purple-500/5 dark:bg-purple-500/10 rounded-full blur-3xl"></div>

        <div class="relative max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="gsap-hidden" data-anim="hero">
                <div class="inline-flex items-center px-4 py-1.5 rounded-full text-xs font-semibold bg-blue-100/80 dark:bg-blue-500/10 text-blue-700 dark:text-blue-400 ring-1 ring-blue-200/60 dark:ring-blue-500/20 mb-8">
                    <span class="w-2 h-2 rounded-full bg-green-500 mr-2 animate-pulse"></span>
                    {{ $settings['hero_badge'] }}
                </div>
            </div>
            <h1 class="gsap-hidden text-4xl sm:text-5xl md:text-6xl lg:text-7xl font-extrabold tracking-tight leading-tight mb-6" data-anim="hero">
                <span class="gradient-text">{{ $settings['hero_title'] }}</span>
            </h1>
            <p class="gsap-hidden text-lg sm:text-xl text-gray-300 dark:text-gray-400 max-w-2xl mx-auto mb-10 leading-relaxed" data-anim="hero">
                {{ $settings['hero_subtitle'] }}
            </p>
            <div class="gsap-hidden flex flex-col sm:flex-row items-center justify-center gap-4" data-anim="hero">
                <a href="{{ route('register') }}" class="w-full sm:w-auto inline-flex items-center justify-center px-8 py-4 rounded-2xl bg-gradient-to-r from-blue-500 via-blue-600 to-cyan-500 text-white font-bold text-lg shadow-2xl shadow-blue-500/30 hover:shadow-blue-500/50 hover:-translate-y-1 transition-all duration-300">
                    {{ $settings['hero_cta_primary'] }}
                    <svg class="ml-2 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                </a>
                <a href="#features" class="w-full sm:w-auto inline-flex items-center justify-center px-8 py-4 rounded-2xl text-gray-300 font-semibold text-lg ring-1 ring-gray-300 dark:ring-gray-700 hover:bg-white/10 dark:hover:bg-gray-800/50 transition-all">
                    {{ $settings['hero_cta_secondary'] }}
                </a>
            </div>
            <div class="gsap-hidden mt-16 relative" data-anim="hero">
                <div class="glass glow rounded-2xl p-6 sm:p-8 max-w-3xl mx-auto float-animation">
                    <div class="grid grid-cols-3 gap-4">
                        <div class="p-4 rounded-xl bg-blue-500/10 dark:bg-blue-500/15 text-center">
                            <p class="text-2xl sm:text-3xl font-bold gradient-text">{{ $settings['hero_stat_1_value'] }}</p>
                            <p class="text-xs sm:text-sm text-gray-400 dark:text-gray-400 mt-1">{{ $settings['hero_stat_1_label'] }}</p>
                        </div>
                        <div class="p-4 rounded-xl bg-cyan-500/10 dark:bg-cyan-500/15 text-center">
                            <p class="text-2xl sm:text-3xl font-bold gradient-text">{{ $settings['hero_stat_2_value'] }}</p>
                            <p class="text-xs sm:text-sm text-gray-400 dark:text-gray-400 mt-1">{{ $settings['hero_stat_2_label'] }}</p>
                        </div>
                        <div class="p-4 rounded-xl bg-purple-500/10 dark:bg-purple-500/15 text-center">
                            <p class="text-2xl sm:text-3xl font-bold gradient-text">{{ $settings['hero_stat_3_value'] }}</p>
                            <p class="text-xs sm:text-sm text-gray-400 dark:text-gray-400 mt-1">{{ $settings['hero_stat_3_label'] }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ═══════════════════════ FEATURES ═══════════════════════ -->
    @if($features->count())
    <section class="py-24 sm:py-32 relative" id="features">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="gsap-hidden text-3xl sm:text-4xl font-bold text-white mb-4" data-anim="features">{{ $settings['features_title'] }}</h2>
                <p class="gsap-hidden text-lg text-gray-300 dark:text-gray-400 max-w-2xl mx-auto" data-anim="features">{{ $settings['features_subtitle'] }}</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8">
                @foreach($features as $feature)
                @php $cc = $feature->color_classes; @endphp
                <div class="gsap-hidden group p-6 rounded-2xl bg-white/5 dark:bg-white/5 ring-1 ring-white/10 dark:ring-white/10 {{ $cc['ring'] }} hover:shadow-xl {{ $cc['shadow'] }} transition-all duration-300" data-anim="features">
                    <div class="w-12 h-12 rounded-2xl {{ $cc['bg'] }} flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                        <span class="text-2xl">{{ $feature->icon }}</span>
                    </div>
                    <h3 class="text-lg font-semibold text-white mb-2">{{ $feature->title }}</h3>
                    <p class="text-sm text-gray-300 dark:text-gray-400 leading-relaxed">{{ $feature->description }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

        <!-- ═══════════════════════ PRICING ═══════════════════════ -->
    @if($plans->count())
    <section class="py-24 sm:py-32 relative bg-white/5/50 dark:bg-gray-900/30" id="pricing">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="gsap-hidden text-3xl sm:text-4xl font-bold text-white mb-4" data-anim="pricing">{{ $settings['pricing_title'] }}</h2>
                <p class="gsap-hidden text-lg text-gray-300 dark:text-gray-400 max-w-2xl mx-auto" data-anim="pricing">{{ $settings['pricing_subtitle'] }}</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-{{ min($plans->count(), 3) }} gap-8 max-w-5xl mx-auto">
                @foreach($plans as $plan)
                @php
                    $isPopular = $plan->is_popular ?? false;
                    $planFeatures = $plan->features ?? [];
                    // Flatten the grouped registry into a single-level array
                    $registry = [];
                    foreach (\App\Services\FeatureRegistry::all() as $group => $groupFeatures) {
                        foreach ($groupFeatures as $featureKey => $featureMeta) {
                            $registry[$featureKey] = $featureMeta;
                        }
                    }
                @endphp
                <div class="gsap-hidden {{ $isPopular ? 'pricing-popular' : '' }}" data-anim="pricing">
                    @if($isPopular)
                    <div class="absolute -top-4 left-1/2 -translate-x-1/2 z-10">
                        <span class="inline-flex items-center px-4 py-1 rounded-full text-xs font-bold bg-gradient-to-r from-blue-500 to-cyan-500 text-white shadow-lg shadow-blue-500/30">⭐ Most Popular</span>
                    </div>
                    @endif
                    <div class="h-full p-8 rounded-2xl bg-white/5 dark:bg-white/5 ring-1 {{ $isPopular ? 'ring-transparent' : 'ring-white/10 dark:ring-white/10' }} flex flex-col">
                        <div class="mb-6">
                            <h3 class="text-xl font-bold text-white">{{ $plan->name }}</h3>
                            <p class="text-sm text-gray-400 dark:text-gray-400 mt-1">{{ $plan->description }}</p>
                        </div>
                        <div class="mb-8">
                            <div class="flex items-baseline">
                                <span class="text-4xl sm:text-5xl font-extrabold {{ $isPopular ? 'gradient-text' : 'text-white' }}">{{ $plan->formatted_price }}</span>
                                @if($plan->billing_label)<span class="ml-2 text-sm text-gray-400 dark:text-gray-400">{{ $plan->billing_label }}</span>@endif
                            </div>
                        </div>
                        <ul class="space-y-3 mb-8 flex-1">
                            @foreach($registry as $key => $meta)
                                @php
                                    $value = $planFeatures[$key] ?? $meta['default'];
                                    $type = $meta['type'];
                                @endphp
                                @if($type === 'boolean')
                                    <li class="flex items-start text-sm {{ $value ? '' : 'opacity-40 line-through' }}">
                                        @if($value)
                                            <svg class="w-5 h-5 {{ $isPopular ? 'text-blue-500' : 'text-green-500' }} flex-shrink-0 mr-3 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                        @else
                                            <svg class="w-5 h-5 text-red-400 flex-shrink-0 mr-3 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                        @endif
                                        <span class="text-gray-300">{{ $meta['label'] }}</span>
                                    </li>
                                @elseif($type === 'limit')
                                    <li class="flex items-start text-sm">
                                        <svg class="w-5 h-5 {{ $isPopular ? 'text-blue-500' : 'text-green-500' }} flex-shrink-0 mr-3 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                        <span class="text-gray-300">
                                            {{ $meta['label'] }}:
                                            <strong class="{{ $isPopular ? 'text-blue-600 dark:text-blue-400' : 'text-white' }}">
                                                {{ $value == -1 ? 'Unlimited' : $value }}
                                            </strong>
                                        </span>
                                    </li>
                                @endif
                            @endforeach
                        </ul>
                        <a href="{{ route('register') }}?plan={{ $plan->id }}"
                           class="w-full inline-flex items-center justify-center px-6 py-3.5 rounded-xl font-semibold text-sm transition-all duration-200
                           {{ $isPopular ? 'bg-gradient-to-r from-blue-500 to-cyan-500 text-white shadow-lg shadow-blue-500/25 hover:shadow-xl hover:-translate-y-0.5' : 'ring-1 ring-gray-300 dark:ring-gray-700 text-gray-300 hover:bg-white/10 dark:hover:bg-gray-800' }}">
                            {{ $plan->price == 0 ? 'Get Started Free' : 'Start ' . $plan->name }}
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- ═══════════════════════ PRIVACY & SECURITY ═══════════════════════ -->
    @if($privacyCards->count())
    <section class="py-24 sm:py-32 relative" id="privacy">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <div class="gsap-hidden inline-flex items-center px-4 py-1.5 rounded-full text-xs font-semibold bg-green-100/80 dark:bg-green-500/10 text-green-700 dark:text-green-400 ring-1 ring-green-200/60 dark:ring-green-500/20 mb-4" data-anim="privacy">
                    🔒 Privacy First
                </div>
                <h2 class="gsap-hidden text-3xl sm:text-4xl font-bold text-white mb-4" data-anim="privacy">{{ $settings['privacy_title'] }}</h2>
                <p class="gsap-hidden text-lg text-gray-300 dark:text-gray-400 max-w-2xl mx-auto" data-anim="privacy">{{ $settings['privacy_subtitle'] }}</p>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-{{ min($privacyCards->count(), 4) }} gap-6">
                @foreach($privacyCards as $card)
                @php $cc = $card->color_classes; @endphp
                <div class="gsap-hidden p-6 rounded-2xl bg-white/5 dark:bg-white/5 ring-1 ring-white/10 dark:ring-white/10 hover:shadow-xl transition-all duration-300 text-center" data-anim="privacy">
                    <div class="w-14 h-14 rounded-2xl {{ $cc['bg'] }} flex items-center justify-center mx-auto mb-4">
                        <span class="text-2xl">{{ $card->icon }}</span>
                    </div>
                    <h3 class="text-base font-semibold text-white mb-2">{{ $card->title }}</h3>
                    <p class="text-sm text-gray-300 dark:text-gray-400 leading-relaxed">{{ $card->description }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- ═══════════════════════ ABOUT ═══════════════════════ -->
    @if($aboutCards->count())
    <section class="py-24 sm:py-32 relative bg-white/5/50 dark:bg-gray-900/30" id="about">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="gsap-hidden text-3xl sm:text-4xl font-bold text-white mb-4" data-anim="about">{{ $settings['about_title'] }}</h2>
                <p class="gsap-hidden text-lg text-gray-300 dark:text-gray-400 max-w-2xl mx-auto" data-anim="about">{{ $settings['about_description'] }}</p>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-{{ min($aboutCards->count(), 3) }} gap-8">
                @foreach($aboutCards as $card)
                @php $cc = $card->color_classes; @endphp
                <div class="gsap-hidden text-center p-6" data-anim="about">
                    <div class="w-16 h-16 rounded-2xl {{ $cc['bg'] }} flex items-center justify-center mx-auto mb-4">
                        <span class="text-3xl">{{ $card->icon }}</span>
                    </div>
                    <h3 class="text-lg font-bold text-white mb-2">{{ $card->title }}</h3>
                    <p class="text-sm text-gray-300 dark:text-gray-400">{{ $card->description }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- ═══════════════════════ CUSTOM SECTIONS ═══════════════════════ -->
    @if($customSections->count())
    <section class="py-24 sm:py-32 relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($customSections as $section)
                @php $cc = $section->color_classes; @endphp
                <div class="gsap-hidden p-6 rounded-2xl bg-white/5 dark:bg-white/5 ring-1 ring-white/10 dark:ring-white/10 hover:shadow-xl transition-all duration-300" data-anim="about">
                    <div class="w-12 h-12 rounded-2xl {{ $cc['bg'] }} flex items-center justify-center mb-4">
                        <span class="text-2xl">{{ $section->icon }}</span>
                    </div>
                    <h3 class="text-lg font-semibold text-white mb-2">{{ $section->title }}</h3>
                    <p class="text-sm text-gray-300 dark:text-gray-400 leading-relaxed">{{ $section->description }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- ═══════════════════════ CTA ═══════════════════════ -->
    <section class="py-24 sm:py-32 relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-blue-600 via-blue-700 to-cyan-600 dark:from-blue-900 dark:via-blue-950 dark:to-cyan-900"></div>
        <div class="absolute inset-0 hero-grid opacity-20"></div>
        <div class="relative max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="gsap-hidden text-3xl sm:text-4xl lg:text-5xl font-extrabold text-white mb-6" data-anim="cta">{{ $settings['cta_title'] }}</h2>
            <p class="gsap-hidden text-lg text-blue-100/80 max-w-2xl mx-auto mb-10" data-anim="cta">{{ $settings['cta_description'] }}</p>
            <div class="gsap-hidden flex flex-col sm:flex-row items-center justify-center gap-4" data-anim="cta">
                <a href="{{ route('register') }}" class="w-full sm:w-auto inline-flex items-center justify-center px-8 py-4 rounded-2xl bg-white/5 text-blue-600 font-bold text-lg shadow-2xl shadow-black/20 hover:-translate-y-1 transition-all duration-300">
                    {{ $settings['cta_btn_primary'] }}
                    <svg class="ml-2 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                </a>
                <a href="{{ route('login') }}" class="w-full sm:w-auto inline-flex items-center justify-center px-8 py-4 rounded-2xl text-white font-semibold text-lg ring-2 ring-white/30 hover:bg-white/10 transition-all">
                    {{ $settings['cta_btn_secondary'] }}
                </a>
            </div>
        </div>
    </section>

        <!-- ═══════════════════════ FOOTER ═══════════════════════ -->
    <footer class="py-12 bg-white/5 dark:bg-dark-900 border-t border-white/10/60 dark:border-gray-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col items-center gap-6">
                {{-- Top row: logo + nav --}}
                <div class="flex flex-col md:flex-row items-center justify-between w-full gap-6">
                    <div class="flex items-center space-x-3">
                        @if($settings['logo_url'])
                        <img src="{{ $settings['logo_url'] }}" alt="{{ $settings['site_name'] }}" class="w-8 h-8 rounded-lg object-contain">
                        @else
                        <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-blue-500 to-cyan-500 flex items-center justify-center">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        </div>
                        @endif
                        <span class="text-sm font-semibold text-white">{{ $settings['site_name'] }}</span>
                    </div>
                    <div class="flex items-center space-x-6">
                        <a href="#features" class="text-sm text-gray-400 dark:text-gray-400 hover:text-blue-600 dark:hover:text-blue-400 transition-colors">Features</a>
                        <a href="#pricing" class="text-sm text-gray-400 dark:text-gray-400 hover:text-blue-600 dark:hover:text-blue-400 transition-colors">Pricing</a>
                        <a href="#privacy" class="text-sm text-gray-400 dark:text-gray-400 hover:text-blue-600 dark:hover:text-blue-400 transition-colors">Security</a>
                        <a href="{{ route('login') }}" class="text-sm text-gray-400 dark:text-gray-400 hover:text-blue-600 dark:hover:text-blue-400 transition-colors">Login</a>
                    </div>
                </div>

                {{-- Divider --}}
                <div class="w-full border-t border-white/10/60 dark:border-gray-800"></div>

                {{-- Bottom row: legal links + copyright --}}
                <div class="flex flex-col md:flex-row items-center justify-between w-full gap-4">
                    <div class="flex items-center space-x-4">
                        <a href="{{ route('legal.terms') }}" class="text-xs text-gray-400 dark:text-gray-400 hover:text-blue-600 dark:hover:text-blue-400 transition-colors">Terms & Conditions</a>
                        <span class="text-gray-300 dark:text-gray-300">·</span>
                        <a href="{{ route('legal.privacy') }}" class="text-xs text-gray-400 dark:text-gray-400 hover:text-blue-600 dark:hover:text-blue-400 transition-colors">Privacy Policy</a>
                    </div>
                    <p class="text-xs text-gray-400 dark:text-gray-400">
                        {{ $settings['footer_text'] ?: '© ' . date('Y') . ' ' . $settings['site_name'] . '. All rights reserved.' }}
                    </p>
                </div>
            </div>
        </div>
    </footer>

    <script>
    function landingPage() {
        return {
            theme: localStorage.getItem('themeMode') || '{{ ($appSettings?->default_theme_mode ?? $settings["default_theme"]) === "dark" ? "dark" : "light" }}',
            scrolled: false,
            mobileMenu: false,
            gsapInitialized: false,
            speeds: {
                hero: {{ $settings['anim_hero'] }},
                features: {{ $settings['anim_features'] }},
                pricing: {{ $settings['anim_pricing'] }},
                about: {{ $settings['anim_about'] }},
                privacy: {{ $settings['anim_privacy'] }},
                cta: {{ $settings['anim_cta'] }},
            },
            init() {
                window.addEventListener('scroll', () => { this.scrolled = window.scrollY > 20; }, { passive: true });
                if (this.gsapInitialized || document.body.dataset.gsapInitDone === '1') {
                    return;
                }
                this.gsapInitialized = true;
                document.body.dataset.gsapInitDone = '1';
                this.$nextTick(() => { this.initGSAP(); });
            },
            toggleTheme() {
                this.theme = this.theme === 'dark' ? 'light' : 'dark';
                document.documentElement.classList.toggle('dark', this.theme === 'dark');
                localStorage.setItem('themeMode', this.theme);
                localStorage.setItem('landing-theme', this.theme);
            },
            initGSAP() {
                if (document.documentElement.dataset.animations === 'off') {
                    document.querySelectorAll('[data-anim]').forEach((el) => {
                        el.style.opacity = 1;
                        el.style.transform = 'none';
                    });
                    return;
                }

                gsap.registerPlugin(ScrollTrigger);
                ScrollTrigger.getAll().forEach((trigger) => trigger.kill());
                gsap.killTweensOf('[data-anim]');

                const self = this;
                const heroEls = document.querySelectorAll('[data-anim="hero"]');
                if (heroEls.length) {
                    gsap.set(heroEls, { opacity: 0, y: 40 });
                    const tl = gsap.timeline({ defaults: { ease: 'power3.out', duration: self.speeds.hero } });
                    heroEls.forEach((el, i) => {
                        tl.to(el, { opacity: 1, y: 0, duration: self.speeds.hero }, i * 0.15);
                    });
                }
                ['features', 'pricing', 'about', 'privacy', 'cta'].forEach(section => {
                    const els = document.querySelectorAll(`[data-anim="${section}"]`);
                    els.forEach((el, i) => {
                        gsap.set(el, { opacity: 0, y: 40 });
                        gsap.to(el, {
                            scrollTrigger: { trigger: el, start: 'top 88%', toggleActions: 'play none none none' },
                            opacity: 1, y: 0,
                            duration: self.speeds[section] || 0.8,
                            delay: i * 0.1, ease: 'power3.out',
                        });
                    });
                });
            }
        }
    }
    </script>
    {{-- Free Trial Popup for Landing Page Visitors --}}
@include('components.landing-trial-popup')
</body>
</html>