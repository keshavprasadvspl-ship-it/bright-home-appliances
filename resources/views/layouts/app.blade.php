<!DOCTYPE html>
<html lang="en" data-theme="{{ $activeTheme ?? 'day' }}" class="h-full scroll-smooth antialiased">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=5">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', ($settings['brand_name'] ?? 'Bright Home Appliances') . ' — S.A.S Tri-Ply Cookware, Tawas & Pressure Cookers')</title>
    <meta name="description" content="@yield('meta_desc', ($settings['brand_tagline'] ?? 'Trust, Quality & Innovation in Indian Kitchens') . ' — Stainless-Aluminium-Stainless Tri-Ply kadhais, induction dosa tawas, and heavy duty cookers.')">
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='16' fill='%231A1715'/%3E%3Ccircle cx='28' cy='32' r='16' fill='none' stroke='%23ED1C24' stroke-width='4'/%3E%3Ccircle cx='28' cy='32' r='9' fill='%23FFB900' opacity='0.9'/%3E%3Cpath d='M44 32h12' stroke='%23FFFFFF' stroke-width='5' stroke-linecap='round'/%3E%3C/svg%3E">

    <!-- Zero-flash persisted theme & repeat-visit loader skip -->
    <script>
        (function () {
            try {
                var saved = localStorage.getItem('bright_theme');
                if (saved && ['day', 'night', 'bright', 'light'].indexOf(saved) !== -1) {
                    document.documentElement.setAttribute('data-theme', saved);
                }
                if (sessionStorage.getItem('bright_intro_seen') === '1') {
                    document.documentElement.classList.add('loader-finished');
                }
            } catch (e) {}
        })();
    </script>

    <!-- Fonts (Lean weights for fast first paint) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Khand:wght@600;700&family=Patrick+Hand&family=Raleway:wght@600;700;800&display=swap" rel="stylesheet">

    <!-- Open Graph -->
    <meta property="og:title" content="{{ $settings['brand_name'] ?? 'Bright Home Appliances' }}">
    <meta property="og:description" content="{{ $settings['brand_tagline'] ?? 'Trust, Quality & Innovation in Indian Kitchens' }}">
    <meta property="og:type" content="website">
    <meta property="og:image" content="{{ asset($settings['logo_url'] ?? '/images/bright_logo.png') }}">

    <!-- Dynamic Theme Styling & CSS Variables -->
    <style>
        :root {
            --primary-color: {{ $settings['primary_color'] ?? '#ED1C24' }};
            --secondary-color: {{ $settings['secondary_color'] ?? '#4C5462' }};
            --accent-color: {{ $settings['accent_color'] ?? '#FFB900' }};
            --bg-color: {{ $settings['bg_color'] ?? '#F8F8F4' }};
            --text-color: {{ $settings['text_color'] ?? '#1A1715' }};
            --font-heading: '{{ $settings['font_heading'] ?? 'Raleway' }}', sans-serif;
            --font-body: '{{ $settings['font_body'] ?? 'Inter' }}', sans-serif;
            --model-scale: {{ $settings['model_scale'] ?? 0.78 }};
        }

        [data-theme="night"] {
            --bg-color: #0D0C0B;
            --text-color: #F5F2EB;
        }

        [data-theme="bright"] {
            --bg-color: #FFFBF2;
            --text-color: #1A120E;
        }

        [data-theme="light"] {
            --bg-color: #FFFFFF;
            --text-color: #0F172A;
        }

        body {
            background-color: var(--bg-main, var(--bg-color));
            color: var(--fg-dark, var(--text-color));
            font-family: var(--font-body) !important;
        }

        h1, h2, h3, h4, .font-khand, .font-heading {
            font-family: var(--font-heading) !important;
        }

        /* Dynamic Brand Utilities */
        .bg-brand-primary { background-color: var(--primary-color) !important; }
        .text-brand-primary { color: var(--primary-color) !important; }
        .border-brand-primary { border-color: var(--primary-color) !important; }
        .bg-brand-accent { background-color: var(--accent-color) !important; }
        .text-brand-accent { color: var(--accent-color) !important; }
        .border-brand-accent { border-color: var(--accent-color) !important; }
        .btn-brand { background-color: var(--primary-color) !important; color: #FFFFFF !important; }
        .btn-brand:hover { opacity: 0.92; }
    </style>

    <!-- Global JS settings for Three.js 3D WebGL engine -->
    <script>
        window.MODEL_SCALE_FACTOR = {{ $settings['model_scale'] ?? 0.78 }};
        window.MODEL_SMOOTHNESS = {{ $settings['transition_smoothness'] ?? 0.055 }};
        window.BRAND_PRIMARY = '{{ $settings['primary_color'] ?? '#ED1C24' }}';
        window.BRAND_ACCENT = '{{ $settings['accent_color'] ?? '#FFB900' }}';
        window.DEFAULT_3D_PRODUCT = '{{ $defaultModelKey ?? 'frypan' }}';
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full flex flex-col font-sans selection:bg-[#ED1C24] selection:text-white">

    <!-- 1. Palmo-Style Signature Split-Curtain Loader -->
    <section id="palmo-loader" aria-label="Loading Page" class="fixed inset-0 z-9999 flex items-center justify-center overflow-hidden pointer-events-auto bg-[#1A1715]">
        <div class="loader-curtain-left"></div>
        <div class="loader-curtain-right"></div>
        
        <div class="relative z-10 flex flex-col items-center justify-center text-white px-6 text-center">
            <!-- Brand Crucible Emblem -->
            <div class="mb-4 text-[#ED1C24]">
                <img src="{{ asset($settings['emblem_url'] ?? '/images/bright_emblem.png') }}" alt="Emblem" class="size-16 md:size-20 object-contain drop-shadow-lg mx-auto">
            </div>
            <h2 class="font-heading text-3xl md:text-5xl uppercase tracking-widest text-white font-extrabold">{{ $settings['brand_name'] ?? 'BRIGHT HOME' }}</h2>
            <p class="font-hand text-lg md:text-xl text-[#FFB900] tracking-wide mt-1">{{ $settings['brand_tagline'] ?? 'Trust, Quality & Innovation in Indian Kitchens' }}</p>
        </div>

        <!-- Tabular Percent Counter -->
        <div class="fixed bottom-8 left-8 md:bottom-12 md:left-12 z-20 flex items-baseline gap-1 text-white font-heading font-bold text-5xl md:text-7xl tabular-nums leading-none">
            <span id="loader-counter">000</span>
            <span class="text-xl md:text-2xl text-[#ED1C24] font-normal">%</span>
        </div>
        <div class="fixed bottom-8 right-8 md:bottom-12 md:right-12 z-20 hidden md:block text-xs uppercase tracking-widest text-white/60 font-heading">
            S.A.S Tri-Ply Cookware & Appliances
        </div>
    </section>

    <!-- 2. Announcement Strip -->
    <div class="bg-[#1A1715] text-white py-1 px-3 sm:px-4 md:px-5 text-[11px] font-medium border-b border-white/10 flex items-center justify-between sticky top-0 z-910">
        <div class="w-full max-w-[1600px] mx-auto flex items-center justify-between">
            <div class="flex items-center gap-3 truncate">
                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-[#ED1C24] text-white uppercase tracking-wider shrink-0">Official Store</span>
                <span class="text-slate-200 truncate">{{ $settings['announcement'] ?? 'Free Shipping Across India on Orders Above ₹999 | 5-Year Replacement Warranty' }}</span>
            </div>
            <div class="flex items-center gap-2 md:gap-3 shrink-0 text-slate-300 text-xs">
                <span class="hidden lg:inline">📞 <a href="tel:{{ $settings['phone'] ?? '+919322233356' }}" class="hover:text-white">{{ $settings['phone'] ?? '+91 9322233356' }}</a></span>

                <!-- 4-Mode Theme Selector (Day / Night / Bright / Light) -->
                <div class="inline-flex items-center gap-0.5 p-0.5 rounded-full bg-white/10 border border-white/15" role="group" aria-label="Website Theme Selector">
                    <button type="button" data-theme-option="day" class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wide transition-all cursor-pointer {{ ($activeTheme ?? 'day') === 'day' ? 'bg-[#ED1C24] text-white shadow-xs' : 'text-slate-300 hover:text-white' }}" title="Day Mode (Warm Porcelain)">
                        ☀ Day
                    </button>
                    <button type="button" data-theme-option="night" class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wide transition-all cursor-pointer {{ ($activeTheme ?? 'day') === 'night' ? 'bg-[#ED1C24] text-white shadow-xs' : 'text-slate-300 hover:text-white' }}" title="Night Mode (Dark Theme)">
                        🌙 Night
                    </button>
                    <button type="button" data-theme-option="bright" class="hidden sm:inline-flex px-2 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wide transition-all cursor-pointer {{ ($activeTheme ?? 'day') === 'bright' ? 'bg-[#FFB900] text-[#1A1715] shadow-xs' : 'text-slate-300 hover:text-white' }}" title="Bright Color Theme">
                        🔥 Bright
                    </button>
                    <button type="button" data-theme-option="light" class="hidden sm:inline-flex px-2 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wide transition-all cursor-pointer {{ ($activeTheme ?? 'day') === 'light' ? 'bg-white text-[#0F172A] shadow-xs' : 'text-slate-300 hover:text-white' }}" title="Light Minimal Theme">
                        ✨ Light
                    </button>
                </div>

                <!-- Cursor Preference Switcher: Kitchen Spatula Turner vs Default Mouse Pointer -->
                <button type="button" id="cursor-toggle-btn" class="hidden md:flex px-2.5 py-0.5 rounded-full bg-white/10 hover:bg-[#ED1C24] text-white text-[11px] font-semibold transition-all items-center gap-1.5 cursor-pointer shadow-sm border border-white/15 hover:border-transparent active:scale-95" title="Switch between Culinary Spatula cursor and standard mouse pointer">
                    <span id="cursor-toggle-icon" class="inline-flex items-center">
                        <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 3h10l-1.5 9.5a2 2 0 0 1-2 1.5h-3a2 2 0 0 1-2-1.5L7 3z"/><path d="M10.5 6.5v4M13.5 6.5v4"/><path d="M12 14v7"/></svg>
                    </span>
                    <span id="cursor-toggle-label">Spatula Cursor</span>
                </button>

                <a href="{{ route('admin.dashboard') }}" class="hidden md:flex px-2.5 py-0.5 rounded bg-white/10 hover:bg-[#ED1C24] text-white text-[11px] font-semibold transition-colors items-center gap-1">
                    <svg class="size-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    <span>Admin Panel</span>
                </a>
            </div>
        </div>
    </div>

    <!-- 3. Sticky Navigation Bar -->
    <header class="theme-header sticky top-6 left-0 w-full z-900 transition-all duration-300 px-3 sm:px-4 md:px-5 py-2 flex flex-col gap-1.5 pointer-events-auto backdrop-blur-md border-b shadow-sm">
        <div class="w-full max-w-[1600px] mx-auto flex items-center justify-between gap-3">
            <!-- Brand Logo + Kitchen Utensil Icon -->
            <a href="{{ route('home') }}" class="group flex items-center gap-2 shrink-0" aria-label="Bright Home Appliances">
                <span class="size-8 rounded-xl bg-[#ED1C24]/10 border border-[#ED1C24]/25 flex items-center justify-center text-[#ED1C24] group-hover:bg-[#ED1C24] group-hover:text-white transition-all duration-300 shrink-0" title="Bright Cookware Craft">
                    <!-- Kitchen Tawa & Spatula Icon -->
                    <svg class="size-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="10" cy="12" r="7"/>
                        <circle cx="10" cy="12" r="3" opacity="0.5"/>
                        <path d="M17 12h5"/>
                        <path d="M8 7.5l4-4" stroke-width="1.6"/>
                    </svg>
                </span>
                <img src="{{ asset($settings['logo_url'] ?? '/images/bright_logo.png') }}" alt="{{ $settings['brand_name'] ?? 'Bright Home' }}" class="h-7 md:h-8 w-auto object-contain group-hover:scale-105 transition-transform duration-300">
            </a>

            <!-- Desktop Navigation Links (Data-Driven Categories — Induction Base Removed) -->
            <nav class="hidden xl:flex items-center gap-4 text-[12.5px] font-semibold tracking-wide uppercase font-heading">
                <a href="{{ route('home') }}" class="transition-colors hover:text-[#ED1C24] py-1 {{ request()->routeIs('home') ? 'text-[#ED1C24] font-bold border-b-2 border-[#ED1C24]' : 'text-slate-800' }}">Home</a>

                <!-- About Us Dropdown -->
                <div class="relative group">
                    <a href="{{ route('about.profile') }}" class="flex items-center gap-1 transition-colors hover:text-[#ED1C24] py-2 text-slate-800 {{ request()->routeIs('about.*') ? 'text-[#ED1C24] font-bold' : '' }}">
                        <span>About Us</span>
                        <svg class="size-3 text-slate-400 group-hover:text-[#ED1C24] group-hover:rotate-180 transition-transform duration-200" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/></svg>
                    </a>
                    <div class="absolute left-0 top-full pt-1.5 w-52 opacity-0 translate-y-2 pointer-events-none group-hover:opacity-100 group-hover:translate-y-0 group-hover:pointer-events-auto transition-all duration-200 z-950">
                        <div class="bg-white rounded-xl shadow-2xl border border-black/10 py-1.5 overflow-hidden text-xs normal-case font-sans">
                            <a href="{{ route('about.profile') }}" class="block px-4 py-2 hover:bg-red-50 hover:text-[#ED1C24] text-slate-700 font-medium transition-colors border-b border-slate-100">Company Profile</a>
                            <a href="{{ route('about.quality') }}" class="block px-4 py-2 hover:bg-red-50 hover:text-[#ED1C24] text-slate-700 font-medium transition-colors border-b border-slate-100">Quality, ISO & R&D</a>
                            <a href="{{ route('about.team') }}" class="block px-4 py-2 hover:bg-red-50 hover:text-[#ED1C24] text-slate-700 font-medium transition-colors border-b border-slate-100">Our Team</a>
                            <a href="{{ route('about.portfolio') }}" class="block px-4 py-2 hover:bg-red-50 hover:text-[#ED1C24] text-slate-700 font-medium transition-colors">Product Portfolio</a>
                        </div>
                    </div>
                </div>

                <!-- All Products -->
                <a href="{{ route('catalog') }}" class="transition-colors hover:text-[#ED1C24] py-1 {{ request()->routeIs('catalog') && !request()->has('category') ? 'text-[#ED1C24] font-bold border-b-2 border-[#ED1C24]' : 'text-slate-800' }}">All Products</a>

                <!-- Cookware Mega Dropdown (Non-Stick, Hard Anodised, Tri-Ply + Subcategories) -->
                <div class="relative group">
                    <a href="{{ route('catalog', ['category' => 'non-stick']) }}" class="flex items-center gap-1 transition-colors hover:text-[#ED1C24] py-2 text-slate-800 {{ in_array(request()->input('category'), ['non-stick', 'hard-anodised', 'tri-ply', 'tawa', 'frypan', 'kadhai', 'hexa', 'appam', 'toaster']) ? 'text-[#ED1C24] font-bold' : '' }}">
                        <span>Cookware</span>
                        <svg class="size-3 text-slate-400 group-hover:text-[#ED1C24] group-hover:rotate-180 transition-transform duration-200" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/></svg>
                    </a>
                    <div class="absolute left-0 top-full pt-1.5 w-72 opacity-0 translate-y-2 pointer-events-none group-hover:opacity-100 group-hover:translate-y-0 group-hover:pointer-events-auto transition-all duration-200 z-950">
                        <div class="bg-white rounded-2xl shadow-2xl border border-black/10 p-2 overflow-hidden text-xs normal-case font-sans space-y-1">
                            <div class="px-3 py-1 text-[10px] font-bold uppercase tracking-widest text-[#ED1C24]">Core Cookware Lines</div>
                            @foreach(collect($categories)->whereIn('slug', ['non-stick', 'hard-anodised', 'tri-ply']) as $coreCat)
                                <a href="{{ route('catalog', ['category' => $coreCat['slug']]) }}" class="flex items-center justify-between px-3 py-2 rounded-lg hover:bg-red-50 hover:text-[#ED1C24] text-slate-800 font-bold transition-colors">
                                    <span>{{ $coreCat['icon'] ?? '✨' }} {{ $coreCat['name'] }}</span>
                                    <span class="text-[10px] px-1.5 py-0.5 rounded bg-slate-100 text-slate-600">{{ $coreCat['product_count'] ?? 0 }}</span>
                                </a>
                            @endforeach
                            <div class="border-t border-slate-100 my-1 pt-1 px-3 text-[10px] font-bold uppercase tracking-widest text-slate-400">By Vessel Type</div>
                            @foreach(collect($categories)->whereIn('slug', ['tawa', 'frypan', 'kadhai', 'hexa', 'appam', 'toaster']) as $subCat)
                                <a href="{{ route('catalog', ['category' => $subCat['slug']]) }}" class="flex items-center justify-between px-3 py-1.5 rounded-lg hover:bg-red-50 hover:text-[#ED1C24] text-slate-700 font-medium transition-colors">
                                    <span>{{ $subCat['name'] }}</span>
                                    <span class="text-[10px] text-slate-400">{{ $subCat['product_count'] ?? 0 }}</span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Cookers -->
                <a href="{{ route('catalog', ['category' => 'cooker']) }}" class="transition-colors hover:text-[#ED1C24] py-1 {{ request()->input('category') === 'cooker' ? 'text-[#ED1C24] font-bold border-b-2 border-[#ED1C24]' : 'text-slate-800' }}">Cookers</a>

                <!-- Kitchen Appliances Dropdown -->
                <div class="relative group">
                    <a href="{{ route('catalog', ['category' => 'mixers']) }}" class="flex items-center gap-1 transition-colors hover:text-[#ED1C24] py-2 text-slate-800 {{ in_array(request()->input('category'), ['mixers', 'blenders']) ? 'text-[#ED1C24] font-bold' : '' }}">
                        <span>Appliances</span>
                        <svg class="size-3 text-slate-400 group-hover:text-[#ED1C24] group-hover:rotate-180 transition-transform duration-200" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/></svg>
                    </a>
                    <div class="absolute left-0 top-full pt-1.5 w-52 opacity-0 translate-y-2 pointer-events-none group-hover:opacity-100 group-hover:translate-y-0 group-hover:pointer-events-auto transition-all duration-200 z-950">
                        <div class="bg-white rounded-xl shadow-2xl border border-black/10 py-1.5 overflow-hidden text-xs normal-case font-sans">
                            @foreach(collect($categories)->whereIn('slug', ['mixers', 'blenders', 'gift-set']) as $appCat)
                                <a href="{{ route('catalog', ['category' => $appCat['slug']]) }}" class="flex items-center justify-between px-4 py-2 hover:bg-red-50 hover:text-[#ED1C24] text-slate-700 font-medium transition-colors border-b border-slate-100 last:border-b-0">
                                    <span>{{ $appCat['name'] }}</span>
                                    <span class="text-[10px] text-slate-400">{{ $appCat['product_count'] ?? 0 }}</span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>

                <a href="{{ route('contact') }}" class="transition-colors hover:text-[#ED1C24] py-1 {{ request()->routeIs('contact') ? 'text-[#ED1C24] font-bold border-b-2 border-[#ED1C24]' : 'text-slate-800' }}">Contact</a>

                <a href="{{ route('bulk.order') }}" class="px-3 py-1.5 rounded-lg bg-[#ED1C24] hover:bg-red-700 text-white font-bold transition-all shadow-xs {{ request()->routeIs('bulk.order') ? 'ring-2 ring-red-400' : '' }}">
                    Bulk Order
                </a>
            </nav>

            <!-- Global Search Bar (Desktop) -->
            <div class="hidden md:block relative flex-1 max-w-xs xl:max-w-sm">
                <form action="{{ route('catalog') }}" method="GET" class="relative" id="global-search-form">
                    <input
                        type="search"
                        name="q"
                        id="global-search-input"
                        value="{{ request('q', '') }}"
                        autocomplete="off"
                        placeholder="Search Dosa Tawa, Kadai, Gold Series..."
                        class="w-full pl-9 pr-10 py-2 rounded-xl border border-black/15 bg-black/5 text-xs font-medium placeholder:text-slate-500 focus:outline-none focus:ring-2 focus:ring-[#ED1C24] focus:bg-white focus:text-slate-900 transition-all"
                    >
                    <svg class="size-4 absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <button type="submit" class="absolute right-1.5 top-1/2 -translate-y-1/2 px-2 py-1 rounded-lg bg-[#ED1C24] text-white text-[10px] font-bold uppercase cursor-pointer hover:bg-red-700">
                        Go
                    </button>
                </form>
                <!-- Live Search Dropdown -->
                <div id="global-search-results" class="hidden absolute left-0 right-0 top-full mt-2 bg-white rounded-2xl shadow-2xl border border-black/10 overflow-hidden z-960 max-h-96 overflow-y-auto"></div>
            </div>

            <!-- Right Side Actions -->
            <div class="flex items-center gap-2 shrink-0">
                <!-- Admin direct button -->
                <a href="{{ route('admin.dashboard') }}" title="Admin Panel" class="size-9 rounded-xl bg-slate-100 hover:bg-[#ED1C24] text-slate-700 hover:text-white flex items-center justify-center transition-colors shadow-xs">
                    <svg class="size-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </a>

                <!-- Cart / Bag Trigger -->
                <button type="button" data-open-cart aria-label="Open Cart Bag" class="group relative size-9 rounded-xl bg-[#1A1715] text-white flex items-center justify-center transition-all duration-300 hover:bg-[#ED1C24] cursor-pointer shadow-xs active:scale-95">
                    <svg class="size-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/>
                        <line x1="3" y1="6" x2="21" y2="6"/>
                        <path d="M16 10a4 4 0 0 1-8 0"/>
                    </svg>
                    <span class="cart-count-badge absolute -top-1.5 -right-1.5 size-5 bg-[#ED1C24] text-white text-[11px] font-bold rounded-full items-center justify-center border-2 border-white shadow-sm {{ session('cart.item_count', 0) > 0 ? 'flex' : 'hidden' }}">
                        {{ session('cart.item_count', 0) }}
                    </span>
                </button>

                <!-- Fullscreen Menu Toggle -->
                <button type="button" id="nav-menu-toggle" aria-expanded="false" aria-label="Toggle navigation menu" class="relative px-3.5 py-1.5 bg-[#1A1715] text-white rounded-xl font-heading text-xs sm:text-sm uppercase tracking-wider font-semibold cursor-pointer overflow-hidden transition-colors hover:bg-[#ED1C24] active:scale-95">
                    <span class="grid">
                        <span class="menu-open-text col-start-1 row-start-1 transition-all duration-300 transform translate-y-0 opacity-100">Menu</span>
                        <span class="menu-close-text col-start-1 row-start-1 transition-all duration-300 transform translate-y-full opacity-0 text-[#FFB900]">Close</span>
                    </span>
                </button>
            </div>
        </div>

        <!-- Mobile Search Row -->
        <form action="{{ route('catalog') }}" method="GET" class="md:hidden w-full relative">
            <input type="search" name="q" value="{{ request('q', '') }}" placeholder="Search cookware across all series..." class="w-full pl-9 pr-14 py-2 rounded-xl border border-black/15 bg-black/5 text-xs focus:outline-none focus:ring-2 focus:ring-[#ED1C24]">
            <svg class="size-4 absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            <button type="submit" class="absolute right-1.5 top-1/2 -translate-y-1/2 px-2.5 py-1 rounded-lg bg-[#ED1C24] text-white text-[10px] font-bold uppercase">Search</button>
        </form>
    </header>

    <!-- 4. Fullscreen Menu Overlay -->
    <div id="mobile-menu-overlay" class="fixed inset-0 z-850 bg-[#1A1715] text-white flex flex-col justify-between p-6 md:p-14 overflow-y-auto transition-all duration-700 pointer-events-none opacity-0" style="clip-path: circle(0% at 95% 5%);">
        <div class="flex items-center justify-between border-b border-white/10 pb-4 pt-2">
            <span class="font-heading text-2xl uppercase tracking-widest text-[#ED1C24] font-bold">{{ $settings['brand_name'] ?? 'Bright Home' }}</span>
            <span class="font-hand text-base text-white/70">{{ $settings['brand_tagline'] ?? 'Trust & Quality' }}</span>
        </div>

        <nav class="flex flex-col items-start gap-4 my-auto py-6">
            <a href="{{ route('home') }}" data-menu-link class="font-heading text-2xl md:text-3xl font-bold uppercase tracking-tight hover:text-[#ED1C24] transition-colors">
                Home
            </a>
            
            <!-- About Us Group -->
            <div class="space-y-1.5">
                <span class="text-xs uppercase font-mono tracking-widest text-[#ED1C24] font-bold block">About Us</span>
                <div class="pl-3 border-l border-white/20 flex flex-col gap-1.5 text-base md:text-lg">
                    <a href="{{ route('about.profile') }}" data-menu-link class="hover:text-[#ED1C24] transition-colors">Company Profile</a>
                    <a href="{{ route('about.quality') }}" data-menu-link class="hover:text-[#ED1C24] transition-colors">Quality & R&D</a>
                    <a href="{{ route('about.team') }}" data-menu-link class="hover:text-[#ED1C24] transition-colors">Our Team</a>
                    <a href="{{ route('about.portfolio') }}" data-menu-link class="hover:text-[#ED1C24] transition-colors">Product Portfolio</a>
                </div>
            </div>

            <a href="{{ route('catalog') }}" data-menu-link class="font-heading text-2xl md:text-3xl font-bold uppercase tracking-tight hover:text-[#ED1C24] transition-colors">
                All Products Catalog
            </a>

            <!-- Cookware Group (Induction Base Removed; Core Categories Added) -->
            <div class="space-y-1.5">
                <span class="text-xs uppercase font-mono tracking-widest text-[#ED1C24] font-bold block">Cookware Categories</span>
                <div class="pl-3 border-l border-white/20 grid grid-cols-2 sm:grid-cols-3 gap-x-4 gap-y-1.5 text-sm md:text-base">
                    <a href="{{ route('catalog', ['category' => 'non-stick']) }}" data-menu-link class="hover:text-[#ED1C24] transition-colors font-semibold text-white">Non-Stick</a>
                    <a href="{{ route('catalog', ['category' => 'hard-anodised']) }}" data-menu-link class="hover:text-[#ED1C24] transition-colors font-semibold text-white">Hard Anodised</a>
                    <a href="{{ route('catalog', ['category' => 'tri-ply']) }}" data-menu-link class="hover:text-[#ED1C24] transition-colors font-semibold text-white">Tri-Ply</a>
                    <a href="{{ route('catalog', ['category' => 'tawa']) }}" data-menu-link class="hover:text-[#ED1C24] transition-colors">Tawas & Griddles</a>
                    <a href="{{ route('catalog', ['category' => 'frypan']) }}" data-menu-link class="hover:text-[#ED1C24] transition-colors">Fry & Saute Pan</a>
                    <a href="{{ route('catalog', ['category' => 'kadhai']) }}" data-menu-link class="hover:text-[#ED1C24] transition-colors">Kadai & Deep</a>
                    <a href="{{ route('catalog', ['category' => 'hexa']) }}" data-menu-link class="hover:text-[#ED1C24] transition-colors">Hexa Cookware</a>
                    <a href="{{ route('catalog', ['category' => 'appam']) }}" data-menu-link class="hover:text-[#ED1C24] transition-colors">Appam Series</a>
                    <a href="{{ route('catalog', ['category' => 'toaster']) }}" data-menu-link class="hover:text-[#ED1C24] transition-colors">Toaster Series</a>
                </div>
            </div>

            <!-- Theme Selector Inside Menu -->
            <div class="space-y-1.5 pt-1">
                <span class="text-xs uppercase font-mono tracking-widest text-[#FFB900] font-bold block">Website Theme</span>
                <div class="flex flex-wrap gap-2">
                    <button type="button" data-theme-option="day" class="px-3 py-1 rounded-lg bg-white/10 hover:bg-[#ED1C24] text-xs font-bold cursor-pointer">☀ Day</button>
                    <button type="button" data-theme-option="night" class="px-3 py-1 rounded-lg bg-white/10 hover:bg-[#ED1C24] text-xs font-bold cursor-pointer">🌙 Night</button>
                    <button type="button" data-theme-option="bright" class="px-3 py-1 rounded-lg bg-white/10 hover:bg-[#FFB900] hover:text-black text-xs font-bold cursor-pointer">🔥 Bright</button>
                    <button type="button" data-theme-option="light" class="px-3 py-1 rounded-lg bg-white/10 hover:bg-white hover:text-black text-xs font-bold cursor-pointer">✨ Light</button>
                </div>
            </div>

            <!-- Cookers & Appliances -->
            <div class="flex flex-wrap gap-x-8 gap-y-4">
                <div>
                    <span class="text-xs uppercase font-mono tracking-widest text-[#ED1C24] font-bold block mb-1">Cookers</span>
                    <a href="{{ route('catalog') }}?category=cooker" data-menu-link class="text-sm md:text-base hover:text-[#ED1C24] transition-colors block">Pressure Cooker</a>
                </div>
                <div>
                    <span class="text-xs uppercase font-mono tracking-widest text-[#ED1C24] font-bold block mb-1">Kitchen Appliances</span>
                    <div class="flex gap-4 text-sm md:text-base">
                        <a href="{{ route('catalog') }}?category=mixers" data-menu-link class="hover:text-[#ED1C24] transition-colors">Mixers New</a>
                        <a href="{{ route('catalog') }}?category=blenders" data-menu-link class="hover:text-[#ED1C24] transition-colors">Blenders New</a>
                    </div>
                </div>
                <div>
                    <span class="text-xs uppercase font-mono tracking-widest text-[#ED1C24] font-bold block mb-1">Gift Sets</span>
                    <a href="{{ route('catalog') }}?category=gift-set" data-menu-link class="text-sm md:text-base hover:text-[#ED1C24] transition-colors block">Gift Set</a>
                </div>
            </div>

            <div class="flex items-center gap-4 pt-2">
                <a href="{{ route('contact') }}" data-menu-link class="font-heading text-lg font-bold uppercase tracking-tight hover:text-[#ED1C24] transition-colors">
                    Contact Us
                </a>
                <a href="{{ route('bulk.order') }}" data-menu-link class="px-4 py-1.5 rounded-lg bg-[#ED1C24] text-white font-heading text-sm font-bold uppercase tracking-wider">
                    Bulk Order
                </a>
            </div>
        </nav>

        <div class="flex flex-col md:flex-row items-start md:items-center justify-between pt-4 border-t border-white/10 gap-4 text-xs sm:text-sm text-white/70">
            <div>
                <p class="font-hand text-lg text-[#FFB900]">Customer Support & Inquiries</p>
                <p>{{ $settings['email'] ?? 'marketing.brighthomeappliances@gmail.com' }} • {{ $settings['phone'] ?? '+91 9322233356' }}</p>
            </div>
            <div class="flex gap-4 font-heading uppercase tracking-widest text-xs text-white/80">
                <a href="{{ route('cart.index') }}" class="hover:text-[#ED1C24]">Cart</a>
                <a href="{{ route('warranty') }}" class="hover:text-[#ED1C24]">Warranty</a>
                <a href="{{ route('admin.dashboard') }}" class="hover:text-[#ED1C24]">Admin Panel</a>
            </div>
        </div>
    </div>

    <!-- 5. Slide-Out Cart Drawer -->
    <div id="cart-overlay" class="fixed inset-0 bg-black/60 z-9990 backdrop-blur-xs transition-opacity duration-300 opacity-0 pointer-events-none"></div>

    <aside id="cart-drawer" class="fixed top-0 right-0 h-full w-full max-w-md bg-white z-9995 shadow-2xl flex flex-col justify-between transition-transform duration-400 ease-out transform translate-x-full border-l border-black/10">
        <!-- Drawer Header -->
        <div class="p-6 border-b border-black/10 flex items-center justify-between bg-slate-50">
            <div>
                <h3 class="font-heading text-2xl uppercase font-bold tracking-wide text-[#1A1715]">Your Shopping Bag</h3>
                <p class="text-xs text-[#4C5462]">Bright Home Appliances Direct Delivery</p>
            </div>
            <button type="button" id="cart-close-btn" class="size-9 rounded-xl border border-black/20 flex items-center justify-center text-[#1A1715] hover:bg-[#ED1C24] hover:text-white transition-colors cursor-pointer" aria-label="Close cart">
                <svg class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <!-- Free shipping progress bar -->
        <div class="bg-red-50 p-4 border-b border-red-100">
            <div class="flex items-center justify-between text-xs text-slate-800 mb-2 font-medium" id="free-shipping-text">
                Add <strong>₹310</strong> more to unlock <strong>FREE Express Delivery</strong>
            </div>
            <div class="h-2 w-full bg-slate-200 rounded-full overflow-hidden">
                <div id="free-shipping-progress" class="h-full bg-[#ED1C24] rounded-full transition-all duration-500" style="width: 75%;"></div>
            </div>
        </div>

        <!-- Cart Items Scroll Area -->
        <div class="flex-1 overflow-y-auto px-6 py-2" id="cart-items-wrapper">
            <div id="cart-empty-state" class="{{ session('cart.item_count', 0) > 0 ? 'hidden' : '' }} flex flex-col items-center justify-center text-center py-16">
                <div class="size-20 rounded-full bg-slate-100 flex items-center justify-center text-[#ED1C24] mb-4">
                    <svg class="size-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                </div>
                <h4 class="font-heading text-xl uppercase font-bold text-[#1A1715]">Your Bag is Empty</h4>
                <p class="text-xs text-[#4C5462] max-w-xs mt-1 mb-6">Explore our S.A.S Tri-Ply Kadhais, induction dosa tawas, and cookers.</p>
                <a href="{{ route('catalog') }}" class="px-6 py-2.5 rounded-xl bg-[#ED1C24] text-white font-bold text-sm shadow-md hover:bg-red-700 transition-colors">
                    Explore Catalog
                </a>
            </div>

            <div id="cart-items-container">
                <!-- Injected via JavaScript -->
            </div>
        </div>

        <!-- Drawer Footer / Summary -->
        <div id="cart-summary-container" class="{{ session('cart.item_count', 0) > 0 ? '' : 'hidden' }} p-6 bg-slate-50 border-t border-black/10 space-y-4">
            <div class="space-y-1.5 text-sm">
                <div class="flex justify-between text-slate-600">
                    <span>Subtotal</span>
                    <span id="cart-subtotal" class="font-medium text-[#1A1715]">₹0</span>
                </div>
                <div id="cart-discount-row" class="hidden flex justify-between text-emerald-700">
                    <span>Promo Discount</span>
                    <span id="cart-discount">-₹0</span>
                </div>
                <div id="cart-gst-row" class="hidden flex justify-between text-xs text-slate-500">
                    <span id="cart-gst-label">GST Breakdown</span>
                    <span id="cart-gst-total" class="font-medium text-[#1A1715]">₹0</span>
                </div>
                <div class="flex justify-between text-slate-600">
                    <span>Shipping</span>
                    <span id="cart-shipping" class="font-medium text-[#1A1715]">FREE</span>
                </div>
                <div class="border-t border-black/10 pt-2 flex justify-between items-baseline">
                    <span class="font-heading text-xl uppercase font-bold text-[#1A1715]">Total (Incl. Taxes)</span>
                    <span id="cart-total" class="font-heading text-2xl font-bold text-[#ED1C24]">₹0</span>
                </div>
            </div>

            <a href="{{ route('cart.index') }}" class="w-full py-3.5 bg-[#ED1C24] hover:bg-red-700 text-white font-heading text-xl uppercase tracking-wider font-bold rounded-xl flex items-center justify-center gap-2 transition-all duration-300 shadow-lg active:scale-98">
                <span>Proceed to Checkout</span>
                <svg class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
            </a>
            <p class="text-[11px] text-center text-slate-500">🔒 100% Genuine Bright Home Cookware • 5-Year Replacement Warranty</p>
        </div>
    </aside>

    <!-- 6. Main Page Content -->
    <main class="flex-1 w-full">
        @yield('content')
    </main>

    <!-- 7. Brand Footer -->
    <footer class="bg-[#1A1715] text-white border-t border-white/10 pt-10 pb-8 mt-10 w-full px-3 sm:px-4 md:px-5">
        <div class="w-full max-w-[1600px] mx-auto">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 pb-10 border-b border-white/10">
                <!-- Brand Info -->
                <div class="space-y-4 md:col-span-1">
                    <div class="flex items-center gap-3">
                        <img src="{{ asset($settings['logo_url'] ?? '/images/bright_logo.png') }}" alt="{{ $settings['brand_name'] ?? 'Bright Home' }}" class="h-10 w-auto bg-white/90 p-1 rounded-lg">
                    </div>
                    <p class="text-sm text-slate-300 leading-relaxed font-light">
                        {{ $settings['about_vision'] ?? 'The word Bright is synonymous with trust and quality. Providing value on the basis of robust, inclusive business practices.' }}
                    </p>
                    <p class="font-hand text-xl text-[#FFB900]">"{{ $settings['brand_tagline'] ?? 'Trust, Quality & Innovation in Indian Kitchens' }}"</p>
                    <div class="pt-2">
                        <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white/10 hover:bg-[#ED1C24] text-xs font-semibold text-white transition-colors">
                            <span>⚙ Admin Control Panel</span>
                        </a>
                    </div>
                </div>

                <!-- Cookware Categories -->
                <div>
                    <h4 class="font-heading text-xl uppercase font-bold text-[#ED1C24] tracking-wider mb-4">Cookware Categories</h4>
                    <ul class="space-y-2.5 text-sm text-slate-300">
                        <li><a href="{{ route('catalog', ['category' => 'non-stick']) }}" class="hover:text-[#ED1C24] transition-colors">Non-Stick Cookware</a></li>
                        <li><a href="{{ route('catalog', ['category' => 'hard-anodised']) }}" class="hover:text-[#ED1C24] transition-colors">Hard Anodised Series</a></li>
                        <li><a href="{{ route('catalog', ['category' => 'tri-ply']) }}" class="hover:text-[#ED1C24] transition-colors">S.A.S Tri-Ply Cookware</a></li>
                        <li><a href="{{ route('catalog', ['category' => 'tawa']) }}" class="hover:text-[#ED1C24] transition-colors">Tawas & Griddles</a></li>
                        <li><a href="{{ route('catalog', ['category' => 'kadhai']) }}" class="hover:text-[#ED1C24] transition-colors">Kadai & Deep Cookware</a></li>
                        <li><a href="{{ route('catalog', ['category' => 'cooker']) }}" class="hover:text-[#ED1C24] transition-colors">Pressure Cookers</a></li>
                        <li><a href="{{ route('catalog', ['category' => 'mixers']) }}" class="hover:text-[#ED1C24] transition-colors">Mixers & Blenders</a></li>
                    </ul>
                </div>

                <!-- Wisdom & Care -->
                <div>
                    <h4 class="font-heading text-xl uppercase font-bold text-[#ED1C24] tracking-wider mb-4">About & Quality</h4>
                    <ul class="space-y-2 text-sm text-slate-300">
                        <li><a href="{{ route('about.profile') }}" class="hover:text-[#ED1C24] transition-colors">Company Profile</a></li>
                        <li><a href="{{ route('about.quality') }}" class="hover:text-[#ED1C24] transition-colors">Quality & R&D</a></li>
                        <li><a href="{{ route('about.team') }}" class="hover:text-[#ED1C24] transition-colors font-semibold text-white">Our Team</a></li>
                        <li><a href="{{ route('about.portfolio') }}" class="hover:text-[#ED1C24] transition-colors">Product Portfolio</a></li>
                        <li><a href="{{ route('warranty') }}" class="hover:text-[#ED1C24] transition-colors">5-Year Replacement Warranty</a></li>
                    </ul>
                </div>

                <!-- Contact Details -->
                <div class="space-y-3">
                    <h4 class="font-heading text-xl uppercase font-bold text-[#ED1C24] tracking-wider mb-3">Head Office & Contact</h4>
                    <p class="text-xs text-slate-300 leading-relaxed">
                        📍 {{ $settings['address'] ?? '1/6, Road No. 09, Old Siddharth Nagar, Goregaon (West), Mumbai-400104, Maharashtra, India.' }}
                    </p>
                    <p class="text-xs text-slate-300">
                        ✉️ <a href="mailto:{{ $settings['email'] ?? 'marketing.brighthomeappliances@gmail.com' }}" class="hover:text-[#ED1C24] underline">{{ $settings['email'] ?? 'marketing.brighthomeappliances@gmail.com' }}</a>
                    </p>
                    <p class="text-xs text-slate-300">
                        📞 <a href="tel:{{ $settings['phone'] ?? '+919322233356' }}" class="hover:text-[#ED1C24]">{{ $settings['phone'] ?? '+91 9322233356' }}</a>
                    </p>
                </div>
            </div>

            <!-- Bottom Badges & Copyright -->
            <div class="pt-8 flex flex-col md:flex-row items-center justify-between text-xs text-slate-400 gap-4">
                <div class="flex items-center gap-4">
                    <span>© {{ date('Y') }} {{ $settings['brand_name'] ?? 'Bright Home Appliances' }}. All rights reserved.</span>
                    <span class="hidden md:inline">•</span>
                    <span>ISO 9001:2015 Certified Manufacturing</span>
                </div>
                <div class="flex items-center gap-6 font-heading text-sm uppercase tracking-wider text-[#FFB900]">
                    <span>100% Food Grade 304</span>
                    <span>•</span>
                    <span>Fuel Efficient Clad</span>
                    <span>•</span>
                    <span>Induction & Gas Ready</span>
                </div>
            </div>
        </div>
    </footer>

</body>
</html>
