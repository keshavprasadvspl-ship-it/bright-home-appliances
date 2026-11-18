@extends('layouts.app')

@section('title', ($settings['brand_name'] ?? 'Bright Home Appliances') . ' — S.A.S Tri-Ply Cookware, Dosa Tawa & Pressure Cookers')

@section('content')

    <!-- ========================================================================= -->
    <!-- PALMO-AUTHENTIC 3D UTENSIL SEQUENCE (620vh continuous sticky scrollytelling) -->
    <!-- Encompasses Hero -> Benefits Orbit -> 3D Cutaway Metallurgy Dissection -->
    <!-- ========================================================================= -->
    <div id="utensil-sequence" class="relative w-full z-1" style="height: 620vh;">
        
        <!-- Pinned Utensil 3D WebGL Canvas Stage (Sticky Top 0, pinned across all 620vh) -->
        <div id="utensil-canvas-pin" class="sticky top-0 left-0 w-full h-screen z-2 pointer-events-none flex items-center justify-center overflow-hidden">
            
            <!-- WebGL 3D Canvas Rendering the Cookware Object -->
            <canvas id="palmo-3d-utensil-canvas" class="size-full block pointer-events-none"></canvas>

            <!-- Ambient Thermal Core Glow (pulses during 3D cutaway dissection) -->
            <div id="utensil-ambient-glow" class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[340px] md:w-[620px] h-[340px] md:h-[620px] rounded-full bg-gradient-to-tr from-red-600/30 via-amber-500/20 to-transparent blur-3xl pointer-events-none transition-opacity duration-700 opacity-0"></div>

            <!-- High-Precision SVG Leader Lines & Callout Points (Tracking the 3D model) -->
            <svg id="utensil-callout-lines" class="absolute inset-0 size-full pointer-events-none z-20 transition-all duration-300 opacity-0" viewBox="0 0 680 510">
                <!-- Leader Line 1: Outer Induction Base -->
                <g class="transition-all duration-300">
                    <line x1="130" y1="410" x2="250" y2="340" stroke="#ED1C24" stroke-width="2" stroke-dasharray="4,4" />
                    <circle cx="250" cy="340" r="5" fill="#FFFFFF" stroke="#ED1C24" stroke-width="2" />
                    <circle cx="130" cy="410" r="4" fill="#ED1C24" />
                    <text x="50" y="435" fill="#1A1715" font-family="'Raleway', sans-serif" font-weight="700" font-size="15" letter-spacing="0.5">{{ $settings['layer_1_title'] ?? 'LAYER 1: INDUCTION 430 ARMOR' }}</text>
                    <text id="seq-leader-1-text" x="50" y="452" fill="#4C5462" font-family="sans-serif" font-size="11">{{ $settings['layer_1_desc'] ?? 'Magnetic 430 stainless steel armor' }}</text>
                </g>

                <!-- Leader Line 2: Orange Aluminum Thermal Core (Pulsing Highlight on Left Side!) -->
                <g class="transition-all duration-300">
                    <line x1="245" y1="320" x2="340" y2="230" stroke="#FF5A1F" stroke-width="2" stroke-dasharray="4,4" />
                    <circle cx="340" cy="230" r="7" fill="#FF5A1F" stroke="#FFFFFF" stroke-width="2" class="animate-ping" style="animation-duration: 2s;" />
                    <circle cx="340" cy="230" r="5" fill="#FFFFFF" stroke="#FF5A1F" stroke-width="2" />
                    <circle cx="245" cy="320" r="4" fill="#FF5A1F" />
                    <text x="45" y="315" fill="#FF5A1F" font-family="'Raleway', sans-serif" font-weight="700" font-size="15" letter-spacing="0.5">{{ $settings['layer_2_title'] ?? 'LAYER 2: 99.5% PURE AL CORE' }}</text>
                    <text id="seq-leader-2-text" x="45" y="333" fill="#4C5462" font-family="sans-serif" font-size="11">{{ $settings['layer_2_desc'] ?? 'Orange aluminum thermal core' }}</text>
                </g>

                <!-- Leader Line 3: Inner Surgical Steel Food Contact -->
                <g class="transition-all duration-300">
                    <line x1="560" y1="170" x2="430" y2="245" stroke="#1A1715" stroke-width="2" stroke-dasharray="4,4" />
                    <circle cx="430" cy="245" r="5" fill="#FFFFFF" stroke="#1A1715" stroke-width="2" />
                    <circle cx="560" cy="170" r="4" fill="#1A1715" />
                    <text x="500" y="145" fill="#1A1715" font-family="'Raleway', sans-serif" font-weight="700" font-size="15" letter-spacing="0.5">{{ $settings['layer_3_title'] ?? 'LAYER 3: FOOD GRADE 304' }}</text>
                    <text id="seq-leader-3-text" x="500" y="162" fill="#4C5462" font-family="sans-serif" font-size="11">{{ $settings['layer_3_desc'] ?? 'Hygienic, zero-reaction steel' }}</text>
                </g>
            </svg>

        </div>

        <!-- Scroll Content Track (Absolute top-0, overlays text and interactions across the 620vh) -->
        <div class="absolute top-0 left-0 w-full h-fit pointer-events-auto z-10">
            
            <!-- SECTION 1: HERO (h-screen) -->
            <section id="Hero" class="min-h-screen w-full px-3 sm:px-4 md:px-5 bg-transparent flex flex-col justify-between py-6 md:py-8 relative max-w-[1600px] mx-auto">
                
                <div class="relative z-10 max-w-2xl pt-6">
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-red-500/10 border border-red-500/20 text-xs font-semibold text-[#ED1C24] mb-4">
                        <span class="size-2 rounded-full bg-[#ED1C24] animate-ping"></span>
                        <span>{{ $settings['brand_tagline'] ?? 'Trust, Quality & Innovation in Indian Kitchens' }}</span>
                    </div>

                    <h1 class="text-4xl sm:text-6xl md:text-7xl font-extrabold uppercase leading-[0.95] tracking-tight text-[#1A1715]">
                        {{ $settings['banner_title'] ?? 'WELCOME TO BRIGHT' }} <br>
                        <span class="text-[#ED1C24]">S.A.S TRI-PLY CLAD.</span>
                    </h1>

                    <p class="mt-4 text-base md:text-xl text-[#4C5462] font-medium leading-relaxed max-w-xl">
                        {{ $settings['banner_subtitle'] ?? 'Engineered For Healthier, Faster Indian Cooking with S.A.S Tri-Ply Cladding' }}.
                    </p>

                    <div class="mt-4 space-y-2 font-semibold text-sm md:text-base text-slate-800">
                        <div class="flex items-center gap-2">
                            <span class="text-[#ED1C24] font-bold">✓</span>
                            <span>{{ $settings['hero_bullet_1'] ?? 'Food Grade SS 304 cooking surface — 100% reaction-free' }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="text-[#ED1C24] font-bold">✓</span>
                            <span>{{ $settings['hero_bullet_2'] ?? '99.5% pure aluminium thermal core — 25% faster heat, zero hotspots' }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="text-[#ED1C24] font-bold">✓</span>
                            <span>{{ $settings['hero_bullet_3'] ?? 'Magnetic induction base — Gas, Induction & Dishwasher ready' }}</span>
                        </div>
                    </div>
                </div>

                <!-- Hero Bottom Details & CTAs -->
                <div class="relative z-10 flex flex-col md:flex-row items-start md:items-end justify-between gap-6 pt-6 border-t border-black/10 mt-auto">
                    <div class="max-w-md">
                        <p class="text-xs md:text-sm text-[#4C5462] leading-relaxed">
                            Experience cookware engineered with metallurgical precision. 5-year replacement guarantee on all S.A.S Tri-Ply kadhais, dosa tawas, and cookers.
                        </p>
                        <div class="mt-4 flex flex-wrap items-center gap-3">
                            <a href="{{ route('catalog') }}" class="px-6 py-3 rounded-xl bg-[#ED1C24] hover:bg-red-700 text-white font-bold text-sm transition-all shadow-lg shadow-red-600/30 flex items-center gap-2 active:scale-95">
                                <span>Shop S.A.S Collection</span>
                                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                            </a>
                            <a href="{{ route('admin.dashboard') }}" class="px-4 py-3 rounded-xl bg-slate-900 hover:bg-black text-white font-semibold text-xs transition-colors flex items-center gap-1.5 shadow-sm">
                                <span>⚙ Theme Controls</span>
                            </a>
                        </div>
                    </div>

                    <div class="flex items-center gap-2 text-xs font-heading uppercase tracking-widest text-[#1A1715] font-bold">
                        <span>SCROLL DOWN TO DISSECT IN 3D</span>
                        <svg class="size-4 animate-bounce text-[#ED1C24]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 14l-7 7m0 0l-7-7m7 7V3"/>
                        </svg>
                    </div>
                </div>

            </section>

            <!-- SECTION 2: BENEFITS (h-[320vh]) (Palmo Curved Orbiting Badges) -->
            <section id="benefits" class="relative w-full px-3 sm:px-4 md:px-5 max-w-[1600px] mx-auto" style="height: 320vh;">
                
                <!-- Section Sticky Header -->
                <div class="sticky top-0 h-screen w-full flex flex-col justify-between overflow-hidden pointer-events-none" style="padding-top: 135px; padding-bottom: 40px;">
                    
                    <div class="max-w-4xl">
                        <span class="text-xs font-bold text-[#ED1C24] uppercase tracking-widest block mb-1">METALLURGICAL EXCELLENCE</span>
                        <h2 class="text-3xl sm:text-5xl md:text-6xl font-extrabold text-[#1A1715] leading-[0.9] uppercase">
                            {{ $settings['benefits_title'] ?? 'PRECISION CRAFTED FOR INDIAN KITCHENS.' }}
                        </h2>
                        <p class="text-sm md:text-base text-[#4C5462] mt-3 max-w-md font-medium">
                            {{ $settings['benefits_subtitle'] ?? 'Bonded under 1000-tonne hydraulic pressure to eliminate hotspots, cut fuel consumption, and protect authentic regional flavors.' }}
                        </p>
                    </div>

                    <!-- 4 Orbiting Circular Badges (Positioned absolutely around the pinned utensil!) -->
                    <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
                        
                        <!-- Badge 1: 5 YR Warranty -->
                        <div id="benefit-badge-1" class="curved-floating-badge size-32 md:size-44 p-3 md:p-4 absolute transition-transform duration-75 shadow-xl border-4 border-[#1A1715] bg-white text-[#1A1715]">
                            <span class="font-heading text-3xl md:text-5xl font-extrabold leading-none text-[#ED1C24]">{{ $settings['badge_1_val'] ?? '5YR' }}</span>
                            <span class="font-heading text-xs md:text-sm font-bold uppercase tracking-wider text-[#1A1715] mt-1">{{ $settings['badge_1_lbl'] ?? 'Warranty' }}</span>
                            <span class="text-[11px] text-[#4C5462]">{{ $settings['badge_1_sub'] ?? 'Full replacement' }}</span>
                        </div>

                        <!-- Badge 2: 2.5 MM S.A.S Clad -->
                        <div id="benefit-badge-2" class="curved-floating-badge size-32 md:size-44 p-3 md:p-4 absolute transition-transform duration-75 shadow-xl border-4 border-[#ED1C24] bg-[#1A1715] text-white">
                            <span class="font-heading text-3xl md:text-5xl font-extrabold text-[#FF5A1F] leading-none">{{ $settings['badge_2_val'] ?? '2.5MM' }}</span>
                            <span class="font-heading text-xs md:text-sm font-bold uppercase tracking-wider text-white mt-1">{{ $settings['badge_2_lbl'] ?? 'S.A.S Cladding' }}</span>
                            <span class="text-[11px] text-slate-300">{{ $settings['badge_2_sub'] ?? 'Zero hotspots' }}</span>
                        </div>

                        <!-- Badge 3: 100% SS 304 -->
                        <div id="benefit-badge-3" class="curved-floating-badge size-32 md:size-44 p-3 md:p-4 absolute transition-transform duration-75 shadow-xl border-4 border-[#1A1715] bg-white text-[#1A1715]">
                            <span class="font-heading text-3xl md:text-5xl font-extrabold leading-none text-[#1A1715]">{{ $settings['badge_3_val'] ?? '100%' }}</span>
                            <span class="font-heading text-xs md:text-sm font-bold uppercase tracking-wider text-[#ED1C24] mt-1">{{ $settings['badge_3_lbl'] ?? 'Food Grade' }}</span>
                            <span class="text-[11px] text-[#4C5462]">{{ $settings['badge_3_sub'] ?? 'Surgical 304 safe' }}</span>
                        </div>

                        <!-- Badge 4: 25% Fuel Savings -->
                        <div id="benefit-badge-4" class="curved-floating-badge size-32 md:size-44 p-3 md:p-4 absolute transition-transform duration-75 shadow-xl border-4 border-[#FFB900] bg-[#1A1715] text-white">
                            <span class="font-heading text-3xl md:text-5xl font-extrabold text-[#FFB900] leading-none">{{ $settings['badge_4_val'] ?? '25%' }}</span>
                            <span class="font-heading text-xs md:text-sm font-bold uppercase tracking-wider text-white mt-1">{{ $settings['badge_4_lbl'] ?? 'Fuel Saved' }}</span>
                            <span class="text-[11px] text-slate-300">{{ $settings['badge_4_sub'] ?? 'Rapid conduction' }}</span>
                        </div>

                    </div>

                    <div class="text-right">
                        <span class="text-sm md:text-base font-semibold text-[#ED1C24]">Continuously orbiting as radiant heat spreads...</span>
                    </div>

                </div>

            </section>

            <!-- SECTION 3: SEQUENCE ANIMATION / DISSECTION -->
            <section id="sequence-animation" class="relative w-full bg-transparent" style="height: calc(100vh + 25vw);">
                <div class="sticky top-0 h-screen w-full overflow-hidden px-3 sm:px-4 md:px-5 flex flex-col justify-between" style="padding-top: 135px; padding-bottom: 30px;">
                    
                    <!-- Top Bar: Product Name & Tabs -->
                    <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4 max-w-[1600px] mx-auto w-full z-20">
                        <div>
                            <h2 id="sequence-product-title" class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-[#1A1715] uppercase leading-none">
                                Bright S.A.S Tri-Ply Deep Kadai (2.6L)
                            </h2>
                            <p id="sequence-product-desc" class="mt-2 w-full max-w-lg text-xs md:text-sm text-[#4C5462] font-medium leading-relaxed">
                                Constructed with food grade 304 surgical steel, a high-efficiency 99.5% pure aluminium core, and induction magnetic 430 outer armor. Distributes radiant heat 360° up to the flared rim.
                            </p>
                        </div>

                        <!-- Product Switcher Tabs -->
                        <div class="flex flex-wrap items-center gap-2 p-1.5 rounded-2xl bg-white/80 backdrop-blur-md border border-black/10 shadow-sm">
                            <button type="button" data-sequence-product="kadhai" class="px-3.5 py-1.5 rounded-xl font-heading text-xs md:text-sm uppercase tracking-wider font-bold transition-all bg-[#ED1C24] text-white cursor-pointer shadow-sm">
                                🍲 Tri-Ply Kadai
                            </button>
                            <button type="button" data-sequence-product="tawa" class="px-3.5 py-1.5 rounded-xl font-heading text-xs md:text-sm uppercase tracking-wider font-semibold transition-all bg-white/40 text-[#1A1715] hover:bg-white cursor-pointer">
                                🍳 Dosa Tawa
                            </button>
                            <button type="button" data-sequence-product="cooker" class="px-3.5 py-1.5 rounded-xl font-heading text-xs md:text-sm uppercase tracking-wider font-semibold transition-all bg-white/40 text-[#1A1715] hover:bg-white cursor-pointer">
                                💨 Pressure Cooker
                            </button>
                            <button type="button" data-sequence-product="frypan" class="px-3.5 py-1.5 rounded-xl font-heading text-xs md:text-sm uppercase tracking-wider font-semibold transition-all bg-white/40 text-[#1A1715] hover:bg-white cursor-pointer">
                                ✨ Hexa Honeycomb
                            </button>
                        </div>
                    </div>

                    <!-- Bottom Bar: Palmo-Style Progress Counter & Explanations -->
                    <div class="flex flex-col md:flex-row items-start md:items-end justify-between gap-6 max-w-[1600px] mx-auto w-full z-20 border-t border-black/10 pt-4">
                        
                        <!-- Left: Phase Title, Counter 000, Progress Line -->
                        <div class="w-full md:w-80">
                            <div class="flex items-end justify-between mb-2 font-heading font-bold uppercase leading-none">
                                <span id="sequence-phase-title" class="text-lg md:text-xl text-[#1A1715]">Whole Cookware</span>
                                <span id="sequence-counter" class="tabular-nums text-2xl md:text-3xl text-[#ED1C24]">000</span>
                            </div>
                            <div class="h-1.5 w-full rounded-full bg-black/10 overflow-hidden">
                                <span id="sequence-progress-bar" class="block h-full w-0 bg-gradient-to-r from-[#ED1C24] to-[#FF5A1F] rounded-full transition-all duration-75"></span>
                            </div>
                        </div>

                        <!-- Right: Story note & Discover Collection Button -->
                        <div class="max-w-md text-right hidden md:block">
                            <p class="text-xs md:text-sm text-[#4C5462] font-medium leading-relaxed">
                                Four signature series engineered by Bright Home Appliances. Kadai, Dosa Tawa, Tri-Ply Pressure Cooker and Hexa-Grid Fry Pan.
                            </p>
                            <a href="{{ route('catalog') }}" class="mt-3 inline-block">
                                <button type="button" class="px-5 py-2.5 rounded-xl bg-[#1A1715] hover:bg-[#ED1C24] text-white font-bold text-xs uppercase tracking-wider transition-colors shadow-md">
                                    <span>Explore Full Catalog →</span>
                                </button>
                            </a>
                        </div>

                    </div>

                </div>
            </section>

        </div>

    </div>

    <!-- 4. Official Brand Vision & Mission Section (From brighthomeappliances.in) -->
    <section class="relative bg-[#1A1715] text-white py-14 md:py-16 px-3 sm:px-4 md:px-5 w-full overflow-hidden">
        <div class="max-w-[1600px] mx-auto grid grid-cols-1 md:grid-cols-2 gap-8 md:gap-12 items-center">
            <div class="space-y-4">
                <span class="text-xs font-bold uppercase tracking-widest text-[#ED1C24] block">OUR VISION</span>
                <h2 class="text-3xl md:text-4xl font-extrabold text-white leading-tight">
                    TRUST, QUALITY & INNOVATION IN EVERY HOME
                </h2>
                <p class="text-slate-300 text-sm md:text-base leading-relaxed">
                    {{ $settings['about_vision'] ?? 'The word Bright is synonymous with trust and quality. A brand gives all its stakeholders an assurance in quality and innovation. Providing value on the basis of robust and inclusive business practices.' }}
                </p>
            </div>
            <div class="p-6 md:p-8 rounded-2xl bg-white/5 border border-white/10 space-y-4 backdrop-blur-md">
                <span class="text-xs font-bold uppercase tracking-widest text-[#FFB900] block">OUR MISSION</span>
                <p class="text-slate-200 text-sm md:text-base leading-relaxed font-light">
                    {{ $settings['about_mission'] ?? 'To manufacture products that bring high utility and value to our customers in pursuit of nutritious and wholesome Indian cooking. To always innovate and develop while holding onto the roots.' }}
                </p>
                <div class="pt-2 flex items-center gap-4 text-xs text-slate-400">
                    <span>✓ ISO Certified</span>
                    <span>•</span>
                    <span>✓ Virgin Metals</span>
                    <span>•</span>
                    <span>✓ 5-Year Replacement Warranty</span>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. Cookware Collection Showcase (Explore All Products) -->
    <section id="catalog" class="w-full py-12 md:py-16 px-3 sm:px-4 md:px-5">
        <div class="w-full max-w-[1600px] mx-auto">
            
            <div class="flex flex-col sm:flex-row items-start sm:items-end justify-between mb-8 gap-4">
                <div>
                    <span class="text-xs font-bold uppercase tracking-widest text-[#ED1C24] block">{{ $settings['catalog_tagline'] ?? 'CERTIFIED COOKWARE & APPLIANCES' }}</span>
                    <h2 class="text-3xl md:text-4xl font-extrabold text-[#1A1715]">{{ $settings['catalog_title'] ?? 'SIGNATURE BRIGHT PRODUCTS' }}</h2>
                </div>
                <a href="{{ route('catalog') }}" class="font-bold text-sm uppercase tracking-wider text-[#ED1C24] hover:underline flex items-center gap-1">
                    <span>View All Catalog Items ({{ count($products) }}) →</span>
                </a>
            </div>

            <!-- Product Showcase Grid - 4 columns on xl with clean 16-20px gaps -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4 md:gap-5">
                @foreach ($products as $product)
                    <div class="flex flex-col justify-between bg-white rounded-2xl border border-black/10 overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 group">
                        
                        <!-- Top Image -->
                        <div class="relative w-full aspect-square bg-slate-50 p-4 sm:p-5 overflow-hidden flex items-center justify-center">
                            <img src="{{ asset($product['image'] ?? '/images/bright_kadai.jpg') }}" alt="{{ $product['name'] }}" class="size-full object-contain transform group-hover:scale-108 transition-transform duration-500">
                            
                            <!-- Badges -->
                            <div class="absolute top-3 left-3 z-20 flex flex-col gap-1.5">
                                @if(!empty($product['badge']))
                                    <span class="px-2.5 py-1 rounded-md bg-[#ED1C24] text-white text-[11px] uppercase tracking-wider font-bold shadow-sm">
                                        {{ $product['badge'] }}
                                    </span>
                                @endif
                                @if(!empty($product['accent_tag']))
                                    <span class="px-2 py-0.5 rounded-md bg-slate-900/80 backdrop-blur-xs text-white text-[10px] font-medium">
                                        {{ $product['accent_tag'] }}
                                    </span>
                                @endif
                            </div>

                            @if(!empty($product['model_key']))
                                <div class="absolute bottom-2.5 right-2.5 z-20">
                                    <span class="px-2 py-0.5 rounded-full bg-black/60 text-white backdrop-blur-xs text-[10px] font-mono flex items-center gap-1">
                                        <span class="size-1.5 rounded-full bg-emerald-400 animate-pulse"></span> 3D Ready
                                    </span>
                                </div>
                            @endif
                        </div>

                        <!-- Card Body -->
                        <div class="p-4 sm:p-5 flex-1 flex flex-col justify-between">
                            <div>
                                <span class="text-[11px] uppercase tracking-widest text-[#ED1C24] font-bold block mb-1">
                                    {{ $product['category_name'] ?? ucfirst($product['category'] ?? '') }}
                                </span>
                                <h3 class="font-heading text-lg sm:text-xl font-bold uppercase leading-tight text-[#1A1715] line-clamp-1">
                                    <a href="{{ route('product.show', $product['slug']) }}" class="hover:text-[#ED1C24] transition-colors">
                                        {{ $product['name'] }}
                                    </a>
                                </h3>
                                <p class="text-xs text-[#4C5462] mt-1.5 line-clamp-2 leading-relaxed">
                                    {{ $product['subtitle'] ?? $product['description'] }}
                                </p>
                            </div>

                            <div class="pt-3.5 mt-3.5 border-t border-black/10 flex items-center justify-between">
                                <div>
                                    <span class="font-heading text-xl font-bold text-[#1A1715]">₹{{ number_format($product['price']) }}</span>
                                    @if(!empty($product['original_price']))
                                        <span class="text-xs text-slate-400 line-through ml-1.5">₹{{ number_format($product['original_price']) }}</span>
                                    @endif
                                </div>
                                <div class="flex items-center gap-1.5">
                                    <a href="{{ route('product.show', $product['slug']) }}" class="px-3 py-1.5 bg-slate-100 hover:bg-slate-200 text-[#1A1715] text-xs uppercase tracking-wider font-bold rounded-lg transition-colors">
                                        View
                                    </a>
                                    <button type="button" data-add-to-cart data-product-id="{{ $product['id'] }}" class="px-3 py-1.5 bg-[#1A1715] hover:bg-[#ED1C24] text-white text-xs uppercase tracking-wider font-bold rounded-lg transition-colors cursor-pointer shadow-sm active:scale-95">
                                        + Bag
                                    </button>
                                </div>
                            </div>
                        </div>

                    </div>
                @endforeach
            </div>

        </div>
    </section>

    <!-- 6. Features & Metallurgy Section -->
    <section class="w-full py-14 md:py-16 px-3 sm:px-4 md:px-5 bg-white border-t border-black/10">
        <div class="w-full max-w-[1600px] mx-auto grid grid-cols-1 lg:grid-cols-12 gap-8 md:gap-12 items-center">
            
            <div class="lg:col-span-6 relative aspect-video md:aspect-4/3 rounded-3xl overflow-hidden shadow-2xl border-4 border-[#1A1715]">
                <img src="{{ asset('images/bright_banner_anodized.jpg') }}" alt="Bright Cookware Hard Anodized Line" class="size-full object-cover">
                <div class="absolute bottom-4 left-4 right-4 p-4 rounded-2xl bg-[#1A1715]/90 backdrop-blur-md text-white text-xs">
                    <p class="font-bold text-sm text-[#FFB900]">Tri-Ply & Hard Anodized Precision</p>
                    <p class="text-slate-300 mt-0.5">Every unit undergoes ultrasonic flaw detection and pressure-leak calibration before boxing.</p>
                </div>
            </div>

            <div class="lg:col-span-6 space-y-5">
                <span class="text-xs font-bold uppercase tracking-widest text-[#ED1C24]">HEALTHIER COOKING</span>
                <h2 class="text-3xl md:text-4xl font-extrabold text-[#1A1715] leading-tight">
                    {{ $settings['why_title'] ?? 'WHY S.A.S TRI-PLY REPLACES TRADITIONAL NON-STICK PANS' }}
                </h2>
                <p class="text-sm md:text-base text-[#4C5462] leading-relaxed">
                    {{ $settings['why_desc_1'] ?? 'Conventional non-stick pans utilize thin synthetic sprays that scratch and degrade at high temperatures. Bright Home Appliances S.A.S Tri-Ply bonds surgical 304 stainless steel with a high-conductivity aluminium core under extreme hydraulic pressure.' }}
                </p>
                <p class="text-sm md:text-base text-[#4C5462] leading-relaxed">
                    {{ $settings['why_desc_2'] ?? 'The result is a low-stick, indestructible cooking surface that will never peel or leach toxic fumes, backed by an authentic 5-year manufacturer replacement guarantee.' }}
                </p>
                <div class="pt-2 flex flex-wrap items-center gap-6 text-sm font-bold text-[#1A1715]">
                    <div class="flex items-center gap-2">
                        <span class="text-[#ED1C24]">✓</span>
                        <span>{{ $settings['why_bullet_1'] ?? 'Zero Toxic PFAS / PFOA' }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-[#ED1C24]">✓</span>
                        <span>{{ $settings['why_bullet_2'] ?? 'Metal Spoon Safe' }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-[#ED1C24]">✓</span>
                        <span>{{ $settings['why_bullet_3'] ?? 'Induction & Gas Friendly' }}</span>
                    </div>
                    @if(!empty($settings['why_bullet_4']))
                        <div class="flex items-center gap-2">
                            <span class="text-[#ED1C24]">✓</span>
                            <span>{{ $settings['why_bullet_4'] }}</span>
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </section>

@endsection
