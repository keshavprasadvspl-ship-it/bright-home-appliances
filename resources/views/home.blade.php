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
                
                <!-- Hero Content + Configurable Interactive Product Showcase -->
                @php
                    $heroPos = $settings['hero_layout_position'] ?? 'right';
                    $featuredProd = $defaultHomeProduct ?? ($heroProduct ?? null);
                    $heroImg = $featuredProd['image'] ?? ($settings['hero_showcase_image'] ?? '/images/bright_banner_gold.jpg');
                    $heroGallery = !empty($featuredProd['images']) && is_array($featuredProd['images'])
                        ? $featuredProd['images']
                        : (!empty($settings['hero_gallery_images']) && is_array($settings['hero_gallery_images'])
                            ? $settings['hero_gallery_images']
                            : ['/images/bright_banner_gold.jpg', '/images/bright_kadai.jpg', '/images/triply_kadhai.jpg', '/images/cast_iron_tawa.jpg']);
                    $heroAutoRotate = !empty($settings['hero_auto_rotate']);
                    $heroRotSpeed = (int) ($settings['hero_rotation_speed'] ?? 4);
                    $heroOffX = (int) ($settings['hero_image_offset_x'] ?? 0);
                    $heroOffY = (int) ($settings['hero_image_offset_y'] ?? 0);
                    $showHeroShowcase = $settings['show_hero_showcase'] ?? true;
                    $activeModelKey = $defaultModelKey ?? ($featuredProd['model_key'] ?? 'frypan');
                @endphp

                <div class="relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-center pt-4 md:pt-6">
                    <!-- Hero Copy Column -->
                    <div class="{{ $showHeroShowcase ? ($heroPos === 'left' ? 'lg:col-span-6 lg:order-2' : ($heroPos === 'center' ? 'lg:col-span-7' : 'lg:col-span-7 lg:order-1')) : 'lg:col-span-12' }} max-w-2xl">
                        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-red-500/10 border border-red-500/20 text-xs font-semibold text-[#ED1C24] mb-4">
                            <span class="size-2 rounded-full bg-[#ED1C24] animate-ping"></span>
                            <span>{{ $featuredProd['series'] ?? ($settings['brand_tagline'] ?? 'Trust, Quality & Innovation in Indian Kitchens') }}</span>
                        </div>

                        <h1 class="text-4xl sm:text-5xl md:text-6xl xl:text-7xl font-extrabold uppercase leading-[0.95] tracking-tight text-[#1A1715]">
                            {{ $settings['banner_title'] ?? 'WELCOME TO BRIGHT' }} <br>
                            <span class="text-[#ED1C24]">{{ strtoupper($featuredProd['name'] ?? 'S.A.S TRI-PLY CLAD.') }}</span>
                        </h1>

                        <p class="mt-4 text-base md:text-lg text-[#4C5462] font-medium leading-relaxed max-w-xl">
                            {{ $featuredProd['subtitle'] ?? ($settings['banner_subtitle'] ?? 'Engineered For Healthier, Faster Indian Cooking with S.A.S Tri-Ply Cladding') }}.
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

                        <!-- Category Quick Pills -->
                        <div class="mt-5 flex flex-wrap items-center gap-2">
                            <a href="{{ route('catalog', ['category' => 'non-stick']) }}" class="px-3.5 py-1.5 rounded-full bg-white/90 hover:bg-[#ED1C24] hover:text-white text-[#1A1715] text-xs font-bold uppercase tracking-wider border border-black/10 shadow-xs transition-all">Non-Stick</a>
                            <a href="{{ route('catalog', ['category' => 'hard-anodised']) }}" class="px-3.5 py-1.5 rounded-full bg-white/90 hover:bg-[#ED1C24] hover:text-white text-[#1A1715] text-xs font-bold uppercase tracking-wider border border-black/10 shadow-xs transition-all">Hard Anodised</a>
                            <a href="{{ route('catalog', ['category' => 'tri-ply']) }}" class="px-3.5 py-1.5 rounded-full bg-white/90 hover:bg-[#ED1C24] hover:text-white text-[#1A1715] text-xs font-bold uppercase tracking-wider border border-black/10 shadow-xs transition-all">S.A.S Tri-Ply</a>
                        </div>
                    </div>

                    @if($showHeroShowcase)
                    <!-- Interactive Hero Cookware Product Visualizer & Rotator -->
                    <div class="{{ $heroPos === 'left' ? 'lg:col-span-6 lg:order-1' : ($heroPos === 'center' ? 'lg:col-span-5' : 'lg:col-span-5 lg:order-2') }} w-full flex justify-center">
                        <div id="hero-product-showcase"
                             class="w-full max-w-md rounded-3xl bg-white/85 backdrop-blur-md border border-black/10 shadow-2xl p-4 sm:p-5 space-y-3 pointer-events-auto transition-transform duration-300"
                             style="transform: translate({{ $heroOffX }}px, {{ $heroOffY }}px);"
                             data-auto-rotate="{{ $heroAutoRotate ? '1' : '0' }}"
                             data-rotate-speed="{{ $heroRotSpeed }}">
                            <div class="flex items-center justify-between text-[11px] font-heading uppercase tracking-wider gap-2">
                                <span class="px-2.5 py-0.5 rounded-full bg-[#ED1C24]/10 text-[#ED1C24] font-bold truncate">
                                    {{ $featuredProd['series'] ?? 'Featured Cookware' }}
                                </span>
                                <span id="hero-angle-readout" class="font-mono text-slate-500 font-semibold shrink-0">0° Angle</span>
                            </div>

                            <!-- Rotatable Product Stage -->
                            <div class="relative aspect-4/3 rounded-2xl bg-[#EFECE0] overflow-hidden flex items-center justify-center p-4 border border-black/5" style="perspective: 900px;">
                                <img id="hero-showcase-img"
                                     src="{{ asset($heroImg) }}"
                                     alt="{{ $featuredProd['name'] ?? 'Bright Cookware Showcase' }}"
                                     class="max-h-full max-w-full object-contain rounded-xl shadow-lg transition-transform duration-200 will-change-transform"
                                     style="transform: rotateY(0deg) rotate(0deg);">

                                <!-- Quick Reposition / Rotate Controls -->
                                <div class="absolute bottom-2.5 right-2.5 flex items-center gap-1.5">
                                    <button type="button" id="hero-rotate-left" class="size-8 rounded-lg bg-[#1A1715]/85 hover:bg-[#ED1C24] text-white text-xs font-bold flex items-center justify-center cursor-pointer transition-colors" title="Rotate Left">↺</button>
                                    <button type="button" id="hero-rotate-toggle" class="px-2.5 h-8 rounded-lg bg-[#1A1715]/85 hover:bg-[#ED1C24] text-white text-[10px] font-bold uppercase tracking-wider cursor-pointer transition-colors">{{ $heroAutoRotate ? 'Pause' : 'Auto 360°' }}</button>
                                    <button type="button" id="hero-rotate-right" class="size-8 rounded-lg bg-[#1A1715]/85 hover:bg-[#ED1C24] text-white text-xs font-bold flex items-center justify-center cursor-pointer transition-colors" title="Rotate Right">↻</button>
                                </div>
                            </div>

                            <!-- Default Featured Product Bar -->
                            @if($featuredProd)
                                <div class="flex items-center justify-between gap-2 pt-1 border-t border-black/10">
                                    <div class="min-w-0">
                                        <a href="{{ route('product.show', $featuredProd['slug']) }}" class="text-xs font-bold text-[#1A1715] hover:text-[#ED1C24] truncate block">
                                            {{ $featuredProd['name'] }}
                                        </a>
                                        <span class="text-xs font-heading font-extrabold text-[#ED1C24]">₹{{ number_format($featuredProd['price'] ?? 0) }}</span>
                                        <span class="text-[10px] text-slate-500 ml-1">{{ $featuredProd['diameter'] ?? '' }}</span>
                                    </div>
                                    <div class="flex items-center gap-1.5 shrink-0">
                                        <a href="{{ route('product.show', $featuredProd['slug']) }}" class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-slate-200 text-[#1A1715] text-[10px] font-bold uppercase">View</a>
                                        <button type="button" data-add-to-cart data-product-id="{{ $featuredProd['id'] }}" class="px-2.5 py-1 rounded-lg bg-[#ED1C24] hover:bg-red-700 text-white text-[10px] font-bold uppercase cursor-pointer">+ Bag</button>
                                    </div>
                                </div>
                            @endif

                            <!-- Angle Scrubber + Thumbnail Strip -->
                            <div class="space-y-2">
                                <div class="flex items-center gap-2">
                                    <span class="text-[10px] font-bold uppercase text-slate-500 shrink-0">Angle</span>
                                    <input type="range" id="hero-angle-slider" min="-180" max="180" value="0" class="w-full accent-[#ED1C24] cursor-pointer h-1.5">
                                </div>
                                <div class="flex items-center gap-2 overflow-x-auto pb-0.5">
                                    @foreach($heroGallery as $gIdx => $gImg)
                                        <button type="button" data-hero-thumb="{{ asset($gImg) }}" class="hero-thumb-btn size-12 rounded-xl overflow-hidden border-2 p-0.5 bg-white shrink-0 cursor-pointer transition-all {{ $gIdx === 0 ? 'border-[#ED1C24] ring-2 ring-red-400/40' : 'border-slate-200 opacity-80 hover:opacity-100' }}">
                                            <img src="{{ asset($gImg) }}" alt="Angle {{ $gIdx + 1 }}" class="size-full object-cover rounded-lg">
                                        </button>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>

                <!-- Hero Bottom Details & CTAs -->
                <div class="relative z-10 flex flex-col md:flex-row items-start md:items-end justify-between gap-6 pt-6 border-t border-black/10 mt-auto">
                    <div class="max-w-md">
                        <p class="text-xs md:text-sm text-[#4C5462] leading-relaxed">
                            Experience cookware engineered with metallurgical precision. 5-year replacement guarantee on all S.A.S Tri-Ply kadhais, dosa tawas, and cookers.
                        </p>
                        <div class="mt-4 flex flex-wrap items-center gap-3">
                            <a href="{{ $featuredProd ? route('product.show', $featuredProd['slug']) : route('catalog') }}" class="px-6 py-3 rounded-xl bg-[#ED1C24] hover:bg-red-700 text-white font-bold text-sm transition-all shadow-lg shadow-red-600/30 flex items-center gap-2 active:scale-95">
                                <span>Explore {{ $featuredProd['name'] ?? 'Collection' }}</span>
                                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                            </a>
                            <a href="{{ route('catalog') }}" class="px-4 py-3 rounded-xl bg-slate-900 hover:bg-black text-white font-semibold text-xs transition-colors flex items-center gap-1.5 shadow-sm">
                                <span>Browse Full Catalog</span>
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
                                {{ $featuredProd['name'] ?? 'Bright Hexa-Grid Honeycomb Fry Pan (24cm)' }}
                            </h2>
                            <p id="sequence-product-desc" class="mt-2 w-full max-w-lg text-xs md:text-sm text-[#4C5462] font-medium leading-relaxed">
                                {{ $featuredProd['description'] ?? 'Laser-etched stainless steel hexagonal ridges shield recessed German non-stick valleys against scratches. Metal spoon friendly with ergonomic cast hollow handle.' }}
                            </p>
                        </div>

                        <!-- Product Switcher Tabs -->
                        <div class="flex flex-wrap items-center gap-2 p-1.5 rounded-2xl bg-white/80 backdrop-blur-md border border-black/10 shadow-sm">
                            <button type="button" data-sequence-product="frypan" class="px-3.5 py-1.5 rounded-xl font-heading text-xs md:text-sm uppercase tracking-wider transition-all cursor-pointer shadow-sm {{ $activeModelKey === 'frypan' ? 'bg-[#ED1C24] text-white font-bold' : 'bg-white/40 text-[#1A1715] hover:bg-white font-semibold' }}">
                                ✨ Hexa Honeycomb
                            </button>
                            <button type="button" data-sequence-product="kadhai" class="px-3.5 py-1.5 rounded-xl font-heading text-xs md:text-sm uppercase tracking-wider transition-all cursor-pointer {{ $activeModelKey === 'kadhai' ? 'bg-[#ED1C24] text-white font-bold shadow-sm' : 'bg-white/40 text-[#1A1715] hover:bg-white font-semibold' }}">
                                🍲 Tri-Ply Kadai
                            </button>
                            <button type="button" data-sequence-product="tawa" class="px-3.5 py-1.5 rounded-xl font-heading text-xs md:text-sm uppercase tracking-wider transition-all cursor-pointer {{ $activeModelKey === 'tawa' ? 'bg-[#ED1C24] text-white font-bold shadow-sm' : 'bg-white/40 text-[#1A1715] hover:bg-white font-semibold' }}">
                                🍳 Dosa Tawa
                            </button>
                            <button type="button" data-sequence-product="cooker" class="px-3.5 py-1.5 rounded-xl font-heading text-xs md:text-sm uppercase tracking-wider transition-all cursor-pointer {{ $activeModelKey === 'cooker' ? 'bg-[#ED1C24] text-white font-bold shadow-sm' : 'bg-white/40 text-[#1A1715] hover:bg-white font-semibold' }}">
                                💨 Pressure Cooker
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

    <!-- ========================================================================= -->
    <!-- 4. THREE PROMINENT HOMEPAGE PRODUCT CATEGORY SECTIONS                      -->
    <!--    (1. Non-Stick, 2. Hard Anodised, 3. Tri-Ply)                           -->
    <!-- ========================================================================= -->
    @php
        $homeSections = array_values(array_filter([
            !empty($settings['show_nonstick_section'] ?? true) ? [
                'slug' => 'non-stick',
                'eyebrow' => 'Classic • Gold • Hexa • Unique Series',
                'title' => $settings['cat_nonstick_title'] ?? 'Non-Stick Cookware',
                'subtitle' => $settings['cat_nonstick_subtitle'] ?? 'Multi-series PFOA-free non-stick tawas, fry pans, kadhais, appam patras & grill pans.',
                'banner' => $settings['cat_nonstick_banner'] ?? '/images/cast_iron_tawa.jpg',
                'accent' => '#ED1C24',
                'items' => array_slice($nonStickProducts ?? [], 0, 4),
                'total' => count($nonStickProducts ?? []),
            ] : null,
            !empty($settings['show_anodised_section'] ?? true) ? [
                'slug' => 'hard-anodised',
                'eyebrow' => 'Marvel • Popular • Induction Series',
                'title' => $settings['cat_anodised_title'] ?? 'Hard Anodised Cookware',
                'subtitle' => $settings['cat_anodised_subtitle'] ?? 'Heavy-gauge 3.25mm–3.5mm thermally hardened aluminium kadhais and pressure cookers.',
                'banner' => $settings['cat_anodised_banner'] ?? '/images/bright_banner_anodized.jpg',
                'accent' => '#4C5462',
                'items' => array_slice($hardAnodisedProducts ?? [], 0, 4),
                'total' => count($hardAnodisedProducts ?? []),
            ] : null,
            !empty($settings['show_triply_section'] ?? true) ? [
                'slug' => 'tri-ply',
                'eyebrow' => 'S.A.S Tri-Ply • Hexa Tri-Ply Series',
                'title' => $settings['cat_triply_title'] ?? 'S.A.S Tri-Ply Cookware',
                'subtitle' => $settings['cat_triply_subtitle'] ?? 'Food-grade SS 304 interior bonded to a 99.5% pure aluminium core and SS 430 induction base.',
                'banner' => $settings['cat_triply_banner'] ?? '/images/triply_kadhai.jpg',
                'accent' => '#FFB900',
                'items' => array_slice($triPlyProducts ?? [], 0, 4),
                'total' => count($triPlyProducts ?? []),
            ] : null,
        ]));
    @endphp

    @if(count($homeSections) > 0)
    <section id="category-showcases" class="w-full py-12 md:py-16 px-3 sm:px-4 md:px-5 space-y-14">
        <div class="w-full max-w-[1600px] mx-auto space-y-14">
            @foreach($homeSections as $sec)
                <div class="space-y-6">
                    <!-- Category Banner Card -->
                    <div class="relative rounded-3xl overflow-hidden bg-[#1A1715] text-white border border-black/10 shadow-xl">
                        <div class="grid grid-cols-1 lg:grid-cols-12 items-center">
                            <div class="lg:col-span-8 p-6 sm:p-8 md:p-10 space-y-3 relative z-10">
                                <span class="inline-block px-3 py-1 rounded-full text-[11px] font-bold uppercase tracking-widest bg-white/10 text-[#FFB900] border border-white/15">
                                    {{ $sec['eyebrow'] }}
                                </span>
                                <h2 class="font-heading text-3xl md:text-4xl font-extrabold uppercase tracking-tight text-white">
                                    {{ $sec['title'] }}
                                </h2>
                                <p class="text-sm md:text-base text-slate-300 max-w-2xl leading-relaxed">
                                    {{ $sec['subtitle'] }}
                                </p>
                                <div class="pt-2 flex flex-wrap items-center gap-3">
                                    <a href="{{ route('catalog', ['category' => $sec['slug']]) }}" class="px-5 py-2.5 rounded-xl bg-[#ED1C24] hover:bg-red-700 text-white font-heading font-bold text-xs uppercase tracking-wider transition-all shadow-lg flex items-center gap-2">
                                        <span>View All {{ $sec['title'] }} ({{ $sec['total'] }})</span>
                                        <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                                    </a>
                                </div>
                            </div>
                            <div class="lg:col-span-4 h-48 lg:h-64 relative overflow-hidden">
                                <img src="{{ asset($sec['banner']) }}" alt="{{ $sec['title'] }}" loading="lazy" class="size-full object-cover opacity-90 hover:scale-105 transition-transform duration-700">
                                <div class="absolute inset-0 bg-gradient-to-r from-[#1A1715] via-[#1A1715]/40 to-transparent"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Representative Products Grid -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 md:gap-5">
                        @foreach($sec['items'] as $product)
                            @include('partials.product-card', ['product' => $product])
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </section>
    @endif

    <!-- ========================================================================= -->
    <!-- 5. INTERACTIVE PRODUCT LAYER VISUALIZATION (Tri-Ply & Non-Stick Coating)  -->
    <!-- ========================================================================= -->
    @if(!empty($settings['show_layer_section'] ?? true))
    <section id="layer-visualization" class="w-full py-12 md:py-16 px-3 sm:px-4 md:px-5 bg-white border-y border-black/10">
        <div class="w-full max-w-[1600px] mx-auto space-y-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
                <div>
                    <span class="text-xs font-bold uppercase tracking-widest text-[#ED1C24] block">COOKWARE CONSTRUCTION & COATING SCIENCE</span>
                    <h2 class="text-3xl md:text-4xl font-extrabold text-[#1A1715] uppercase">Explore How Bright Cookware Is Built</h2>
                </div>
                <div class="inline-flex p-1.5 rounded-2xl bg-[#EFECE0] border border-black/10 gap-1">
                    <button type="button" data-layer-tab="triply" class="layer-tab-btn px-4 py-2 rounded-xl bg-[#ED1C24] text-white font-heading text-xs uppercase font-bold tracking-wider cursor-pointer transition-all">
                        ✨ Tri-Ply 3-Layer Clad
                    </button>
                    <button type="button" data-layer-tab="nonstick" class="layer-tab-btn px-4 py-2 rounded-xl text-[#1A1715] font-heading text-xs uppercase font-bold tracking-wider cursor-pointer transition-all hover:bg-white/70">
                        🍳 Non-Stick Coating Stack
                    </button>
                </div>
            </div>

            <!-- Panel A: Tri-Ply Exploded 3-Layer Diagram -->
            <div id="layer-panel-triply" class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                <div class="lg:col-span-6 p-6 sm:p-8 rounded-3xl bg-[#EFECE0] border border-black/10 space-y-6">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold uppercase tracking-wider text-[#1A1715]">Exploded Tri-Ply Cross-Section</span>
                        <button type="button" id="toggle-triply-explode" class="px-3.5 py-1.5 rounded-lg bg-[#1A1715] hover:bg-[#ED1C24] text-white text-xs font-bold uppercase tracking-wider cursor-pointer transition-colors">
                            Assemble / Explode Layers
                        </button>
                    </div>

                    <div id="triply-stack-visual" class="py-8 flex flex-col items-center justify-center transition-all duration-500 space-y-6" data-exploded="1">
                        <!-- Layer 3: Inner SS 304 -->
                        <div class="triply-disc w-4/5 max-w-sm p-4 rounded-2xl bg-gradient-to-r from-slate-200 via-white to-slate-300 border-2 border-slate-400 shadow-lg text-center transition-all duration-500 cursor-pointer" data-triply-layer="1">
                            <span class="text-[10px] font-bold uppercase tracking-widest text-[#ED1C24] block">Inner Food Contact Layer</span>
                            <span class="font-heading text-base font-extrabold text-slate-900">Food-Grade SS 304 Surgical Steel</span>
                        </div>
                        <!-- Layer 2: Pure Aluminium Core -->
                        <div class="triply-disc w-[84%] max-w-sm p-4 rounded-2xl bg-gradient-to-r from-amber-500 via-orange-400 to-amber-500 border-2 border-orange-600 shadow-lg text-center transition-all duration-500 cursor-pointer" data-triply-layer="2">
                            <span class="text-[10px] font-bold uppercase tracking-widest text-white block">Middle Thermal Core</span>
                            <span class="font-heading text-base font-extrabold text-white">99.5% Pure Aluminium Core</span>
                        </div>
                        <!-- Layer 1: Outer SS 430 -->
                        <div class="triply-disc w-[88%] max-w-sm p-4 rounded-2xl bg-gradient-to-r from-slate-700 via-slate-600 to-slate-800 border-2 border-slate-900 shadow-lg text-center transition-all duration-500 cursor-pointer" data-triply-layer="3">
                            <span class="text-[10px] font-bold uppercase tracking-widest text-[#FFB900] block">Outer Induction Armor</span>
                            <span class="font-heading text-base font-extrabold text-white">Magnetic SS 430 Induction Base</span>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-6 space-y-4">
                    <div class="p-5 rounded-2xl bg-[#EFECE0] border border-black/10 space-y-2">
                        <span class="px-2.5 py-0.5 rounded bg-[#ED1C24] text-white text-[10px] font-bold uppercase">Layer 1 — Inner</span>
                        <h3 class="font-heading text-xl font-bold text-[#1A1715]">Surgical 304 Stainless Steel (18/8)</h3>
                        <p class="text-xs sm:text-sm text-[#4C5462] leading-relaxed">
                            100% food-grade, non-reactive cooking surface free of synthetic coatings. Ideal for slow-simmered acidic gravies, tamarind, tomato curries, and daily tadka.
                        </p>
                    </div>
                    <div class="p-5 rounded-2xl bg-[#EFECE0] border border-black/10 space-y-2">
                        <span class="px-2.5 py-0.5 rounded bg-orange-600 text-white text-[10px] font-bold uppercase">Layer 2 — Core</span>
                        <h3 class="font-heading text-xl font-bold text-[#1A1715]">99.5% Pure Aluminium Thermal Core</h3>
                        <p class="text-xs sm:text-sm text-[#4C5462] leading-relaxed">
                            Encapsulated edge-to-edge between stainless layers to eliminate localized hot spots, distribute heat evenly up to the rim, and cut fuel usage by up to 25%.
                        </p>
                    </div>
                    <div class="p-5 rounded-2xl bg-[#EFECE0] border border-black/10 space-y-2">
                        <span class="px-2.5 py-0.5 rounded bg-[#1A1715] text-[#FFB900] text-[10px] font-bold uppercase">Layer 3 — Exterior</span>
                        <h3 class="font-heading text-xl font-bold text-[#1A1715]">Magnetic SS 430 Induction Armor</h3>
                        <p class="text-xs sm:text-sm text-[#4C5462] leading-relaxed">
                            Heavy magnetic stainless steel exterior resists warping and provides responsive performance across gas flames, induction cooktops, ceramic, and electric hobs.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Panel B: Non-Stick Coating Technology Visualization -->
            <div id="layer-panel-nonstick" class="hidden grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                <div class="lg:col-span-6 p-6 sm:p-8 rounded-3xl bg-[#EFECE0] border border-black/10 space-y-5">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold uppercase tracking-wider text-[#1A1715]">Multi-Layer Non-Stick Coating Stack</span>
                        <span class="px-2.5 py-1 rounded-full bg-emerald-700 text-white text-[10px] font-bold uppercase">100% PFOA-Free</span>
                    </div>

                    <div class="space-y-3 py-2">
                        <div class="p-4 rounded-2xl bg-[#1A1715] text-white border border-amber-500/40 shadow-md">
                            <div class="flex items-center justify-between">
                                <span class="font-heading font-bold text-sm uppercase text-[#FFB900]">1. Top Release / Hexa Protective Matrix</span>
                                <span class="text-[10px] font-mono text-slate-300">Food Contact</span>
                            </div>
                            <p class="text-xs text-slate-300 mt-1">Ultra-smooth PFOA-free release coat for minimal-oil dosas & stir-fries. Hexa Series adds laser-etched steel ridges for metal-spoon protection.</p>
                        </div>
                        <div class="p-4 rounded-2xl bg-slate-800 text-white border border-slate-700 shadow-md">
                            <div class="flex items-center justify-between">
                                <span class="font-heading font-bold text-sm uppercase">2. Reinforced Abrasion Mid-Coat</span>
                                <span class="text-[10px] font-mono text-slate-300">Scratch Shield</span>
                            </div>
                            <p class="text-xs text-slate-300 mt-1">Mineral-reinforced intermediate coat engineered to withstand daily spatula movement and repeated thermal cycles.</p>
                        </div>
                        <div class="p-4 rounded-2xl bg-slate-600 text-white border border-slate-500 shadow-md">
                            <div class="flex items-center justify-between">
                                <span class="font-heading font-bold text-sm uppercase">3. High-Bond Anchor Primer</span>
                                <span class="text-[10px] font-mono text-slate-200">Peel Prevention</span>
                            </div>
                            <p class="text-xs text-slate-200 mt-1">Cured anchor layer locks the coating firmly onto the grit-blasted metal substrate to prevent blistering or peeling.</p>
                        </div>
                        <div class="p-4 rounded-2xl bg-gradient-to-r from-slate-300 to-slate-200 text-[#1A1715] border border-slate-400 shadow-md">
                            <div class="flex items-center justify-between">
                                <span class="font-heading font-bold text-sm uppercase">4. 3.0mm–4.5mm Heavy Gauge Alloy Base</span>
                                <span class="text-[10px] font-mono text-slate-700">Thermal Mass</span>
                            </div>
                            <p class="text-xs text-slate-700 mt-1">Extra-thick virgin aluminium or die-cast base (with magnetic steel plate on induction models) prevents center warping and oil pooling.</p>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-6 space-y-5">
                    <span class="px-3 py-1 rounded-full bg-red-500/10 text-[#ED1C24] text-xs font-bold uppercase tracking-wider inline-block">Series-Specific Engineering</span>
                    <h3 class="font-heading text-2xl md:text-3xl font-extrabold text-[#1A1715] uppercase">Tailored Coatings Across Classic, Gold & Hexa Series</h3>
                    <div class="space-y-3 text-sm text-[#4C5462]">
                        <div class="p-4 rounded-2xl bg-[#EFECE0] border border-black/10">
                            <strong class="text-[#1A1715] block">Classic & Unique Series (3mm–4.5mm Heavy Base)</strong>
                            <span>Multi-layer low-stick coating paired with virgin or die-cast aluminium for rotis, parathas, grill pans, and deep kadhais.</span>
                        </div>
                        <div class="p-4 rounded-2xl bg-[#EFECE0] border border-black/10">
                            <strong class="text-[#1A1715] block">Gold Series (Mineral-Reinforced Release)</strong>
                            <span>High-durability flat & dosa tawas (3.25mm–3.5mm) and 12-cavity appam patras built for effortless crisp batter release.</span>
                        </div>
                        <div class="p-4 rounded-2xl bg-[#EFECE0] border border-black/10">
                            <strong class="text-[#1A1715] block">Hexa Series (Laser-Etched Honeycomb Matrix)</strong>
                            <span>Raised stainless steel hexagon pillars protect recessed German non-stick valleys — oven safe up to 260°C and metal-spoon friendly.</span>
                        </div>
                    </div>
                    <a href="{{ route('catalog', ['category' => 'non-stick']) }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#ED1C24] hover:bg-red-700 text-white font-heading font-bold text-xs uppercase tracking-wider transition-all shadow-md">
                        <span>Explore All Non-Stick Series →</span>
                    </a>
                </div>
            </div>
        </div>
    </section>
    @endif

    <!-- ========================================================================= -->
    <!-- 6. ISO CERTIFICATION & PRODUCT QUALITY SECTION                            -->
    <!-- ========================================================================= -->
    @if(!empty($settings['show_iso_section'] ?? true))
    <section id="iso-quality" class="w-full py-12 md:py-16 px-3 sm:px-4 md:px-5">
        <div class="w-full max-w-[1600px] mx-auto rounded-3xl bg-[#1A1715] text-white p-8 md:p-12 border border-white/10 shadow-2xl">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                <div class="lg:col-span-7 space-y-4">
                    <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-emerald-500/15 border border-emerald-400/30 text-emerald-300 text-xs font-bold uppercase tracking-widest">
                        <span>✓ {{ $settings['iso_number'] ?? 'ISO 9001:2015' }} Verified</span>
                    </div>
                    <h2 class="font-heading text-3xl md:text-4xl font-extrabold uppercase leading-tight text-white">
                        {{ $settings['iso_title'] ?? 'ISO 9001:2015 Certified Manufacturing & Food-Grade Metallurgy' }}
                    </h2>
                    <p class="text-slate-300 text-sm md:text-base leading-relaxed">
                        {{ $settings['iso_description'] ?? 'Every Bright Home cookware vessel is manufactured under certified quality management controls for raw metal purity, hydraulic cladding bond strength, and safe culinary contact.' }}
                    </p>
                    <div class="flex flex-wrap gap-3 pt-2">
                        <a href="{{ route('about.quality') }}" class="px-5 py-2.5 rounded-xl bg-[#ED1C24] hover:bg-red-700 text-white font-heading font-bold text-xs uppercase tracking-wider transition-colors">
                            Quality & R&D Standards →
                        </a>
                        <a href="{{ route('warranty') }}" class="px-5 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 text-white font-heading font-semibold text-xs uppercase tracking-wider transition-colors border border-white/15">
                            5-Year Replacement Warranty
                        </a>
                    </div>
                </div>
                <div class="lg:col-span-5 grid grid-cols-2 gap-3.5">
                    <div class="p-4 rounded-2xl bg-white/5 border border-white/10 space-y-1">
                        <span class="text-lg font-extrabold text-[#FFB900] font-heading block">ISO 9001:2015</span>
                        <span class="text-xs font-semibold text-white block">Quality Management</span>
                        <span class="text-[11px] text-slate-400">Audited manufacturing & batch inspection</span>
                    </div>
                    <div class="p-4 rounded-2xl bg-white/5 border border-white/10 space-y-1">
                        <span class="text-lg font-extrabold text-emerald-400 font-heading block">SS 304</span>
                        <span class="text-xs font-semibold text-white block">Surgical Food Grade</span>
                        <span class="text-[11px] text-slate-400">Non-reactive interior on Tri-Ply range</span>
                    </div>
                    <div class="p-4 rounded-2xl bg-white/5 border border-white/10 space-y-1">
                        <span class="text-lg font-extrabold text-sky-400 font-heading block">PFOA-Free</span>
                        <span class="text-xs font-semibold text-white block">Safe Non-Stick</span>
                        <span class="text-[11px] text-slate-400">Tested release coatings across Non-Stick lines</span>
                    </div>
                    <div class="p-4 rounded-2xl bg-white/5 border border-white/10 space-y-1">
                        <span class="text-lg font-extrabold text-[#ED1C24] font-heading block">100% Virgin</span>
                        <span class="text-xs font-semibold text-white block">Pure Aluminium Core</span>
                        <span class="text-[11px] text-slate-400">High-conductivity rapid heat transfer</span>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @endif

    <!-- 7. Official Brand Vision & Mission Section (From brighthomeappliances.in) -->
    @if(!empty($settings['show_vision_section'] ?? true))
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
    @endif

    <!-- 5. Cookware Collection Showcase (Explore All Products) -->
    @if(!empty($settings['show_catalog_section'] ?? true))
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

            <!-- Product Showcase Grid - 4 columns on xl -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4 md:gap-5">
                @foreach (array_slice($products, 0, 8) as $product)
                    @include('partials.product-card', ['product' => $product])
                @endforeach
            </div>

        </div>
    </section>
    @endif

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

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // 1. Hero Interactive Product Showcase & Angle Rotator
            const showcase = document.getElementById('hero-product-showcase');
            const img = document.getElementById('hero-showcase-img');
            const slider = document.getElementById('hero-angle-slider');
            const readout = document.getElementById('hero-angle-readout');
            const rotLeft = document.getElementById('hero-rotate-left');
            const rotRight = document.getElementById('hero-rotate-right');
            const rotToggle = document.getElementById('hero-rotate-toggle');
            const thumbBtns = document.querySelectorAll('.hero-thumb-btn');

            if (showcase && img && slider) {
                let angle = 0;
                let autoRotate = showcase.getAttribute('data-auto-rotate') === '1';
                const speed = Math.max(1, parseInt(showcase.getAttribute('data-rotate-speed') || '4', 10));
                let rafId = null;

                function applyAngle(deg) {
                    angle = deg;
                    if (angle > 180) angle = -180;
                    if (angle < -180) angle = 180;
                    slider.value = Math.round(angle);
                    if (readout) readout.textContent = `${Math.round(angle)}° Angle`;
                    img.style.transform = `rotateY(${angle * 0.45}deg) rotate(${angle * 0.08}deg)`;
                }

                function tick() {
                    if (autoRotate) {
                        applyAngle(angle + speed * 0.12);
                    }
                    rafId = requestAnimationFrame(tick);
                }
                rafId = requestAnimationFrame(tick);

                slider.addEventListener('input', () => {
                    autoRotate = false;
                    if (rotToggle) rotToggle.textContent = 'Auto 360°';
                    applyAngle(parseFloat(slider.value) || 0);
                });

                if (rotLeft) rotLeft.addEventListener('click', () => { autoRotate = false; if (rotToggle) rotToggle.textContent = 'Auto 360°'; applyAngle(angle - 30); });
                if (rotRight) rotRight.addEventListener('click', () => { autoRotate = false; if (rotToggle) rotToggle.textContent = 'Auto 360°'; applyAngle(angle + 30); });
                if (rotToggle) {
                    rotToggle.addEventListener('click', () => {
                        autoRotate = !autoRotate;
                        rotToggle.textContent = autoRotate ? 'Pause' : 'Auto 360°';
                    });
                }

                thumbBtns.forEach(btn => {
                    btn.addEventListener('click', () => {
                        const src = btn.getAttribute('data-hero-thumb');
                        if (src) img.src = src;
                        thumbBtns.forEach(b => {
                            b.classList.remove('border-[#ED1C24]', 'ring-2', 'ring-red-400/40');
                            b.classList.add('border-slate-200', 'opacity-80');
                        });
                        btn.classList.add('border-[#ED1C24]', 'ring-2', 'ring-red-400/40');
                        btn.classList.remove('border-slate-200', 'opacity-80');
                    });
                });
            }

            // 2. Product Layer Visualization Tabs & Explode Animation
            const layerTabBtns = document.querySelectorAll('[data-layer-tab]');
            const triplyPanel = document.getElementById('layer-panel-triply');
            const nonstickPanel = document.getElementById('layer-panel-nonstick');

            layerTabBtns.forEach(btn => {
                btn.addEventListener('click', () => {
                    const tab = btn.getAttribute('data-layer-tab');
                    layerTabBtns.forEach(b => {
                        b.classList.remove('bg-[#ED1C24]', 'text-white');
                        b.classList.add('text-[#1A1715]');
                    });
                    btn.classList.add('bg-[#ED1C24]', 'text-white');
                    btn.classList.remove('text-[#1A1715]');

                    if (tab === 'triply') {
                        triplyPanel?.classList.remove('hidden');
                        nonstickPanel?.classList.add('hidden');
                    } else {
                        nonstickPanel?.classList.remove('hidden');
                        triplyPanel?.classList.add('hidden');
                    }
                });
            });

            const explodeBtn = document.getElementById('toggle-triply-explode');
            const stackVisual = document.getElementById('triply-stack-visual');
            if (explodeBtn && stackVisual) {
                explodeBtn.addEventListener('click', () => {
                    const isExploded = stackVisual.getAttribute('data-exploded') === '1';
                    if (isExploded) {
                        stackVisual.classList.remove('space-y-6', 'py-8');
                        stackVisual.classList.add('space-y-1', 'py-12');
                        stackVisual.setAttribute('data-exploded', '0');
                    } else {
                        stackVisual.classList.remove('space-y-1', 'py-12');
                        stackVisual.classList.add('space-y-6', 'py-8');
                        stackVisual.setAttribute('data-exploded', '1');
                    }
                });
            }
        });
    </script>
@endsection
