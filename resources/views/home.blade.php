@extends('layouts.app')

@section('title', ($settings['brand_name'] ?? 'Bright Home Appliances') . ' — S.A.S Tri-Ply Cookware, Dosa Tawa & Pressure Cookers')

@section('content')

    <!-- ========================================================================= -->
    <!-- PALMO-AUTHENTIC 3D UTENSIL SEQUENCE (Continuous sticky scrollytelling)      -->
    <!-- Encompasses Hero -> Benefits Orbit -> 3D Cutaway Metallurgy Dissection   -->
    <!-- ========================================================================= -->
    <div id="utensil-sequence" class="relative w-full z-10" style="background-color: var(--bg-ivory, #F7F5F0);">
        
        <!-- Pinned Utensil 3D WebGL Canvas Stage (Sticky Top 0 across sequence sections; NO negative margin on sticky box) -->
        <div id="utensil-canvas-pin" class="sticky top-0 left-0 w-full h-screen z-2 pointer-events-none flex items-center justify-center overflow-hidden">
            
            <!-- WebGL 3D Canvas Rendering the Cookware Object -->
            <canvas id="palmo-3d-utensil-canvas" class="size-full block pointer-events-none"></canvas>

            <!-- Ambient Thermal Core Glow (pulses during 3D cutaway dissection) -->
            <div id="utensil-ambient-glow" class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[300px] md:w-[520px] h-[300px] md:h-[520px] rounded-full bg-gradient-to-tr from-red-600/25 via-amber-500/15 to-transparent blur-3xl pointer-events-none transition-opacity duration-700 opacity-0"></div>

            <!-- High-Precision SVG Leader Lines & Callout Points (Centered in middle clear zone between top title and bottom switcher bar) -->
            <svg id="utensil-callout-lines" class="hidden md:block absolute inset-0 size-full pointer-events-none z-20 transition-all duration-300 opacity-0" viewBox="0 0 1200 720" preserveAspectRatio="xMidYMid meet">
                <!-- Leader Line 1: Outer Induction Base (Bottom-Left middle zone) -->
                <g class="transition-all duration-300">
                    <line x1="340" y1="435" x2="510" y2="395" stroke="#ED1C24" stroke-width="2" stroke-dasharray="5,5" />
                    <circle cx="510" cy="395" r="5.5" fill="#FFFFFF" stroke="#ED1C24" stroke-width="2.5" />
                    <circle cx="340" cy="435" r="4" fill="#ED1C24" />
                    <text x="70" y="430" fill="var(--fg-dark, #252525)" font-family="'Poppins', sans-serif" font-weight="700" font-size="13.5" letter-spacing="0.4">{{ $settings['layer_1_title'] ?? 'LAYER 1: INDUCTION 430 ARMOR' }}</text>
                    <text id="seq-leader-1-text" x="70" y="448" fill="var(--fg-muted, #686868)" font-family="sans-serif" font-size="11">{{ $settings['layer_1_desc'] ?? 'Magnetic 430 stainless steel armor' }}</text>
                </g>

                <!-- Leader Line 2: Orange Aluminum Thermal Core (Mid-Left middle zone) -->
                <g class="transition-all duration-300">
                    <line x1="340" y1="315" x2="490" y2="325" stroke="#FF5A1F" stroke-width="2" stroke-dasharray="5,5" />
                    <circle cx="490" cy="325" r="7.5" fill="#FF5A1F" stroke="#FFFFFF" stroke-width="2" class="animate-ping" style="animation-duration: 2s;" />
                    <circle cx="490" cy="325" r="5.5" fill="#FFFFFF" stroke="#FF5A1F" stroke-width="2.5" />
                    <circle cx="340" cy="315" r="4" fill="#FF5A1F" />
                    <text x="70" y="310" fill="#FF5A1F" font-family="'Poppins', sans-serif" font-weight="700" font-size="13.5" letter-spacing="0.4">{{ $settings['layer_2_title'] ?? 'LAYER 2: 99.5% PURE AL CORE' }}</text>
                    <text id="seq-leader-2-text" x="70" y="328" fill="var(--fg-muted, #686868)" font-family="sans-serif" font-size="11">{{ $settings['layer_2_desc'] ?? 'Orange aluminum thermal core' }}</text>
                </g>

                <!-- Leader Line 3: Inner Surgical Steel Food Contact (Right middle zone) -->
                <g class="transition-all duration-300">
                    <line x1="860" y1="325" x2="700" y2="345" stroke="var(--fg-dark, #252525)" stroke-width="2" stroke-dasharray="5,5" />
                    <circle cx="700" cy="345" r="5.5" fill="#FFFFFF" stroke="var(--fg-dark, #252525)" stroke-width="2.5" />
                    <circle cx="860" cy="325" r="4" fill="var(--fg-dark, #252525)" />
                    <text x="875" y="320" fill="var(--fg-dark, #252525)" font-family="'Poppins', sans-serif" font-weight="700" font-size="13.5" letter-spacing="0.4">{{ $settings['layer_3_title'] ?? 'LAYER 3: FOOD GRADE 304' }}</text>
                    <text id="seq-leader-3-text" x="875" y="338" fill="var(--fg-muted, #686868)" font-family="sans-serif" font-size="11">{{ $settings['layer_3_desc'] ?? 'Hygienic, zero-reaction steel' }}</text>
                </g>
            </svg>

        </div>

        <!-- Scroll Content Track (Negative top margin overlaps the sticky canvas without shrinking sticky's own margin-box!) -->
        <div class="relative w-full pointer-events-auto z-10" style="margin-top: -100vh;">
            
            <!-- SECTION 1: HERO (Transparent over z-2 WebGL canvas so 3D object has zero white veil) -->
            <section id="Hero" class="min-h-[calc(100vh-100px)] w-full px-3 sm:px-4 md:px-5 bg-transparent flex flex-col justify-between py-2.5 md:py-4 relative max-w-[1320px] mx-auto">

                <!-- Interactive 360° Drag Hitbox over 3D Cookware Stage -->
                <div id="hero-3d-drag-zone"
                     title="Drag horizontally or vertically to rotate 3D cookware 360°"
                     class="absolute inset-x-0 md:left-[44%] top-4 bottom-20 z-5 cursor-grab active:cursor-grabbing select-none"
                     style="touch-action: pan-y;"></div>

                @php
                    $featuredProd = $defaultHomeProduct ?? ($heroProduct ?? null);
                    $activeModelKey = $defaultModelKey ?? ($featuredProd['model_key'] ?? 'frypan');
                @endphp

                <div class="relative z-10 max-w-xl pt-0.5 md:pt-1">
                    <div class="inline-flex items-center gap-2 px-3 py-0.5 rounded-full bg-white/95 border border-[#C4A16A]/50 text-[10.5px] font-bold uppercase tracking-wider text-[#252525] mb-2 shadow-xs">
                        <span class="size-1.5 rounded-full bg-[#E4000F] animate-ping"></span>
                        <span>Be Right Buy Bright</span>
                        @if(!empty($featuredProd['series']))
                            <span class="text-[#C4A16A]">•</span>
                            <span class="text-[#C4A16A]">{{ $featuredProd['series'] }}</span>
                        @endif
                    </div>

                    <h1 class="text-2xl sm:text-3xl lg:text-[38px] font-bold leading-[1.08] tracking-tight text-[#252525]">
                        {{ $settings['banner_title'] ?? 'Bring Quality to Every Kitchen.' }}
                        <span class="block text-lg sm:text-xl lg:text-[23px] font-extrabold text-[#E4000F] mt-1">{{ $featuredProd['name'] ?? 'S.A.S Tri-Ply Cookware' }}</span>
                    </h1>

                    <p class="mt-2 text-xs sm:text-sm text-[#686868] leading-snug max-w-lg">
                        {{ $featuredProd['subtitle'] ?? ($settings['banner_subtitle'] ?? 'Quality Cookware. Thoughtful Design. Better Everyday Living.') }}
                    </p>

                    <div class="mt-2.5 space-y-0.5 font-medium text-xs sm:text-[13px] text-[#252525]">
                        <div class="flex items-center gap-2">
                            <span class="text-[#E4000F] font-bold">✓</span>
                            <span>{{ $settings['hero_bullet_1'] ?? 'Food Grade SS 304 cooking surface — 100% reaction-free' }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="text-[#E4000F] font-bold">✓</span>
                            <span>{{ $settings['hero_bullet_2'] ?? '99.5% pure aluminium thermal core — 25% faster heat, zero hotspots' }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="text-[#E4000F] font-bold">✓</span>
                            <span>{{ $settings['hero_bullet_3'] ?? 'Magnetic induction base — Gas, Induction & Dishwasher ready' }}</span>
                        </div>
                    </div>

                    <!-- Category Quick Pills -->
                    <div class="mt-3 flex flex-wrap items-center gap-1.5">
                        <a href="{{ route('catalog', ['category' => 'non-stick']) }}" class="px-3 py-1 rounded-full bg-white hover:bg-[#E4000F] hover:text-white text-[#252525] text-[10.5px] font-bold uppercase tracking-wider border border-[#252525]/10 shadow-xs transition-all">Non-Stick</a>
                        <a href="{{ route('catalog', ['category' => 'hard-anodised']) }}" class="px-3 py-1 rounded-full bg-white hover:bg-[#E4000F] hover:text-white text-[#252525] text-[10.5px] font-bold uppercase tracking-wider border border-[#252525]/10 shadow-xs transition-all">Hard Anodised</a>
                        <a href="{{ route('catalog', ['category' => 'tri-ply']) }}" class="px-3 py-1 rounded-full bg-white hover:bg-[#E4000F] hover:text-white text-[#252525] text-[10.5px] font-bold uppercase tracking-wider border border-[#252525]/10 shadow-xs transition-all">S.A.S Tri-Ply</a>
                    </div>
                </div>

                <!-- Hero Bottom Details & CTAs -->
                <div class="relative z-10 flex flex-col md:flex-row items-start md:items-end justify-between gap-3 pt-3 border-t border-[#252525]/10 mt-auto">
                    <div class="max-w-xl">
                        <p class="text-[11px] sm:text-xs text-[#686868] leading-snug">
                            Quality Cookware. Thoughtful Design. Better Everyday Living. Backed by a 5-year manufacturer replacement warranty.
                        </p>
                        <div class="mt-2 flex flex-wrap items-center gap-2">
                            <a href="{{ route('catalog') }}" class="px-4 py-2 min-h-[40px] rounded-lg bg-[#E4000F] hover:bg-red-700 text-white font-semibold text-xs sm:text-sm transition-all shadow-sm flex items-center gap-1.5 active:scale-95 whitespace-nowrap">
                                <span>SHOP ALL PRODUCTS</span>
                                <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                            </a>
                            <a href="{{ $featuredProd ? route('product.show', $featuredProd['slug']) : route('catalog') }}" class="px-4 py-2 min-h-[40px] rounded-lg bg-[#252525] hover:bg-black text-white font-medium text-xs transition-colors flex items-center gap-1.5 shadow-xs whitespace-nowrap">
                                <span>Explore {{ \Illuminate\Support\Str::limit($featuredProd['name'] ?? 'Featured', 32) }}</span>
                            </a>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-3">
                        <!-- 360° 3D Roll Controls -->
                        <div id="hero-3d-controls" class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-white/90 backdrop-blur-md border border-black/10 shadow-sm text-[11px] font-semibold text-[#1A1715]">
                            <span class="px-1 text-[#ED1C24] font-bold">⟳ Drag 3D 360°</span>
                            <button type="button" id="hero-spin-toggle" class="px-2 py-0.5 rounded-full bg-[#1A1715] hover:bg-[#ED1C24] text-white text-[10px] font-bold uppercase cursor-pointer transition-colors">Auto Spin</button>
                            <button type="button" id="hero-spin-reset" class="px-2 py-0.5 rounded-full bg-black/5 hover:bg-black/15 text-[#1A1715] text-[10px] font-bold uppercase cursor-pointer transition-colors">Reset</button>
                            <span id="hero-spin-angle" class="font-mono text-[10px] text-slate-500 min-w-[30px] text-right tabular-nums">0°</span>
                        </div>

                        <div class="flex items-center gap-2 text-[11px] font-heading uppercase tracking-widest text-[#1A1715] font-bold">
                            <span>SCROLL DOWN TO DISSECT IN 3D</span>
                            <svg class="size-3.5 animate-bounce text-[#ED1C24]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 14l-7 7m0 0l-7-7m7 7V3"/>
                            </svg>
                        </div>
                    </div>
                </div>

            </section>

            <!-- SECTION 2: BENEFITS (Compact 120vh sticky orbit) -->
            <section id="benefits" class="relative w-full px-3 sm:px-4 md:px-5 max-w-[1600px] mx-auto" style="height: 120vh;">
                
                <!-- Section Sticky Header -->
                <div class="sticky top-0 h-screen w-full flex flex-col justify-between overflow-hidden pointer-events-none pt-24 md:pt-[96px] pb-5">

                    <div class="relative z-20 max-w-xl">
                        <span class="text-[11px] font-bold text-[#ED1C24] uppercase tracking-widest block mb-1">METALLURGICAL EXCELLENCE</span>
                        <h2 class="text-xl sm:text-3xl lg:text-4xl font-extrabold text-[#1A1715] leading-[0.98] uppercase">
                            {{ $settings['benefits_title'] ?? 'PRECISION CRAFTED FOR INDIAN KITCHENS.' }}
                        </h2>
                        <p class="text-xs sm:text-sm text-[#4C5462] mt-1.5 max-w-md font-medium">
                            {{ $settings['benefits_subtitle'] ?? 'Bonded under 1000-tonne hydraulic pressure to eliminate hotspots, cut fuel consumption, and protect authentic regional flavors.' }}
                        </p>
                    </div>

                    <!-- 4 Orbiting Circular Badges (Lower zone below headline so badges never cover heading text) -->
                    <div class="absolute inset-x-0 top-[28vh] bottom-6 flex items-center justify-center pointer-events-none z-10">

                        <!-- Badge 1: 5 YR Warranty -->
                        <div id="benefit-badge-1" class="curved-floating-badge size-24 sm:size-28 md:size-30 p-2.5 absolute transition-transform duration-75 shadow-xl border-4 border-[#1A1715] bg-white text-[#1A1715]">
                            <span class="font-heading text-xl sm:text-2xl md:text-3xl font-extrabold leading-none text-[#ED1C24]">{{ $settings['badge_1_val'] ?? '5YR' }}</span>
                            <span class="font-heading text-[10px] sm:text-[11px] font-bold uppercase tracking-wider text-[#1A1715] mt-1">{{ $settings['badge_1_label'] ?? ($settings['badge_1_lbl'] ?? 'Warranty') }}</span>
                            <span class="text-[9px] text-[#4C5462]">{{ $settings['badge_1_desc'] ?? ($settings['badge_1_sub'] ?? 'Full replacement') }}</span>
                        </div>

                        <!-- Badge 2: 2.5 MM S.A.S Clad -->
                        <div id="benefit-badge-2" class="curved-floating-badge size-24 sm:size-28 md:size-30 p-2.5 absolute transition-transform duration-75 shadow-xl border-4 border-[#ED1C24] bg-[#1A1715] text-white">
                            <span class="font-heading text-xl sm:text-2xl md:text-3xl font-extrabold text-[#FF5A1F] leading-none">{{ $settings['badge_2_val'] ?? '2.5MM' }}</span>
                            <span class="font-heading text-[10px] sm:text-[11px] font-bold uppercase tracking-wider text-white mt-1">{{ $settings['badge_2_label'] ?? ($settings['badge_2_lbl'] ?? 'S.A.S Cladding') }}</span>
                            <span class="text-[9px] text-slate-300">{{ $settings['badge_2_desc'] ?? ($settings['badge_2_sub'] ?? 'Zero hotspots') }}</span>
                        </div>

                        <!-- Badge 3: 100% SS 304 -->
                        <div id="benefit-badge-3" class="curved-floating-badge size-24 sm:size-28 md:size-30 p-2.5 absolute transition-transform duration-75 shadow-xl border-4 border-[#1A1715] bg-white text-[#1A1715]">
                            <span class="font-heading text-xl sm:text-2xl md:text-3xl font-extrabold leading-none text-[#1A1715]">{{ $settings['badge_3_val'] ?? '100%' }}</span>
                            <span class="font-heading text-[10px] sm:text-[11px] font-bold uppercase tracking-wider text-[#ED1C24] mt-1">{{ $settings['badge_3_label'] ?? ($settings['badge_3_lbl'] ?? 'Food Grade') }}</span>
                            <span class="text-[9px] text-[#4C5462]">{{ $settings['badge_3_desc'] ?? ($settings['badge_3_sub'] ?? 'Surgical 304 safe') }}</span>
                        </div>

                        <!-- Badge 4: 25% Fuel Savings -->
                        <div id="benefit-badge-4" class="curved-floating-badge size-24 sm:size-28 md:size-30 p-2.5 absolute transition-transform duration-75 shadow-xl border-4 border-[#FFB900] bg-[#1A1715] text-white">
                            <span class="font-heading text-xl sm:text-2xl md:text-3xl font-extrabold text-[#FFB900] leading-none">{{ $settings['badge_4_val'] ?? '25%' }}</span>
                            <span class="font-heading text-[10px] sm:text-[11px] font-bold uppercase tracking-wider text-white mt-1">{{ $settings['badge_4_label'] ?? ($settings['badge_4_lbl'] ?? 'Fuel Saved') }}</span>
                            <span class="text-[9px] text-slate-300">{{ $settings['badge_4_desc'] ?? ($settings['badge_4_sub'] ?? 'Rapid conduction') }}</span>
                        </div>

                    </div>

                    <div class="text-right relative z-20">
                        <span class="text-[11px] sm:text-xs font-semibold text-[#ED1C24]">Continuously orbiting as radiant heat spreads...</span>
                    </div>

                </div>

            </section>

            <!-- SECTION 3: SEQUENCE ANIMATION / DISSECTION (Snappy 170vh sticky hold for 3D Layer dissection) -->
            <section id="sequence-animation" class="relative w-full bg-transparent" style="height: 170vh;">
                <div class="sticky top-0 h-screen w-full overflow-hidden px-3 sm:px-4 md:px-5 flex flex-col justify-between pt-24 md:pt-[96px] pb-4 md:pb-5">

                    <!-- Top Bar: Active Product Title & Description Centered cleanly at Top -->
                    <div class="max-w-2xl mx-auto text-center w-full z-20">
                        <h2 id="sequence-product-title" class="text-base sm:text-lg lg:text-xl font-extrabold text-[#1A1715] uppercase leading-tight tracking-tight">
                            {{ $featuredProd['name'] ?? 'Bright Hexa-Grid Honeycomb Fry Pan (24cm)' }}
                        </h2>
                        <p id="sequence-product-desc" class="mt-1 mx-auto max-w-xl text-[11px] sm:text-xs text-[#4C5462] font-medium leading-snug line-clamp-2">
                            {{ $featuredProd['description'] ?? 'Laser-etched stainless steel hexagonal ridges shield recessed German non-stick valleys against scratches. Metal spoon friendly with ergonomic cast hollow handle.' }}
                        </p>
                    </div>

                    <!-- Interactive 360° Drag Zone for Cutaway 3D Object -->
                    <div id="sequence-3d-drag-zone"
                         title="Drag to rotate cutaway 3D object 360°"
                         class="hidden md:block absolute inset-x-[22%] top-[170px] bottom-[115px] z-10 cursor-grab active:cursor-grabbing select-none"
                         style="touch-action: pan-y;"></div>

                    <!-- Bottom Zone: Single-Row Product Switcher + Compact Cutaway Progress & CTA -->
                    <div class="w-full max-w-[1600px] mx-auto z-20 space-y-2.5">
                        <!-- Single-Row Product Switcher Tabs (Positioned in Bottom Zone) -->
                        <div class="flex justify-center w-full">
                            <div class="flex flex-nowrap items-center gap-1 p-1 rounded-2xl bg-white/90 backdrop-blur-md border border-black/10 shadow-sm overflow-x-auto max-w-full">
                                <button type="button" data-sequence-product="frypan" class="whitespace-nowrap px-2.5 py-1 rounded-xl font-heading text-[10px] sm:text-[11px] uppercase tracking-wider transition-all cursor-pointer shadow-sm {{ $activeModelKey === 'frypan' ? 'bg-[#ED1C24] text-white font-bold' : 'bg-white/40 text-[#1A1715] hover:bg-white font-semibold' }}">
                                    ✨ Hexa Honeycomb
                                </button>
                                <button type="button" data-sequence-product="kadhai" class="whitespace-nowrap px-2.5 py-1 rounded-xl font-heading text-[10px] sm:text-[11px] uppercase tracking-wider transition-all cursor-pointer {{ $activeModelKey === 'kadhai' ? 'bg-[#ED1C24] text-white font-bold shadow-sm' : 'bg-white/40 text-[#1A1715] hover:bg-white font-semibold' }}">
                                    🍲 Tri-Ply Kadai
                                </button>
                                <button type="button" data-sequence-product="tawa" class="whitespace-nowrap px-2.5 py-1 rounded-xl font-heading text-[10px] sm:text-[11px] uppercase tracking-wider transition-all cursor-pointer {{ $activeModelKey === 'tawa' ? 'bg-[#ED1C24] text-white font-bold shadow-sm' : 'bg-white/40 text-[#1A1715] hover:bg-white font-semibold' }}">
                                    🍳 Dosa Tawa
                                </button>
                                <button type="button" data-sequence-product="cooker" class="whitespace-nowrap px-2.5 py-1 rounded-xl font-heading text-[10px] sm:text-[11px] uppercase tracking-wider transition-all cursor-pointer {{ $activeModelKey === 'cooker' ? 'bg-[#ED1C24] text-white font-bold shadow-sm' : 'bg-white/40 text-[#1A1715] hover:bg-white font-semibold' }}">
                                    💨 Pressure Cooker
                                </button>
                            </div>
                        </div>

                        <!-- Bottom Strip: Progress Counter Left, Compact Caption & Button Right -->
                        <div class="flex flex-col sm:flex-row items-center justify-between gap-2.5 border-t border-black/10 pt-2">
                            <div class="w-full sm:w-64">
                                <div class="flex items-end justify-between mb-1 font-heading font-bold uppercase leading-none">
                                    <span id="sequence-phase-title" class="text-xs sm:text-sm text-[#1A1715]">Whole Cookware</span>
                                    <span id="sequence-counter" class="tabular-nums text-base sm:text-lg text-[#ED1C24]">000</span>
                                </div>
                                <div class="h-1 w-full rounded-full bg-black/10 overflow-hidden">
                                    <span id="sequence-progress-bar" class="block h-full w-0 bg-gradient-to-r from-[#ED1C24] to-[#FF5A1F] rounded-full transition-all duration-75"></span>
                                </div>
                            </div>

                            <div class="flex items-center gap-3">
                                <p class="text-[11px] text-[#4C5462] font-medium hidden lg:block max-w-md text-right">
                                    Four signature series engineered by Bright Home Appliances. Kadai, Dosa Tawa, Tri-Ply Pressure Cooker &amp; Hexa-Grid Fry Pan.
                                </p>
                                <a href="{{ route('catalog') }}" class="px-4 py-1.5 rounded-xl bg-[#1A1715] hover:bg-[#ED1C24] text-white font-bold text-[11px] uppercase tracking-wider transition-colors shadow-sm whitespace-nowrap">
                                    Explore Full Catalog →
                                </a>
                            </div>
                        </div>
                    </div>

                </div>
            </section>

        </div>

    </div>

    <!-- ========================================================================= -->
    <!-- 4. THREE PROMINENT COOKWARE LINE TILES (ONE ROW) + SHOP BY CATEGORY       -->
    <!-- ========================================================================= -->
    @php
        $homeSections = array_values(array_filter([
            !empty($settings['show_triply_section'] ?? true) ? [
                'slug' => 'tri-ply',
                'eyebrow' => 'S.A.S Tri-Ply • Hexa Tri-Ply Series',
                'title' => $settings['cat_triply_title'] ?? 'S.A.S Tri-Ply Cookware',
                'subtitle' => $settings['cat_triply_subtitle'] ?? 'Food-grade SS 304 interior bonded to a 99.5% pure aluminium core and SS 430 induction base.',
                'banner' => $settings['cat_triply_banner'] ?? '/images/triply_kadhai.jpg',
                'total' => count($triPlyProducts ?? []),
            ] : null,
            !empty($settings['show_anodised_section'] ?? true) ? [
                'slug' => 'hard-anodised',
                'eyebrow' => 'Marvel • Popular • Induction Series',
                'title' => $settings['cat_anodised_title'] ?? 'Hard Anodised Cookware',
                'subtitle' => $settings['cat_anodised_subtitle'] ?? 'Heavy-gauge 3.25mm–3.5mm thermally hardened aluminium kadhais and pressure cookers.',
                'banner' => $settings['cat_anodised_banner'] ?? '/images/bright_banner_anodized.jpg',
                'total' => count($hardAnodisedProducts ?? []),
            ] : null,
            !empty($settings['show_nonstick_section'] ?? true) ? [
                'slug' => 'non-stick',
                'eyebrow' => 'Classic • Gold • Hexa • Unique Series',
                'title' => $settings['cat_nonstick_title'] ?? 'Non-Stick Cookware',
                'subtitle' => $settings['cat_nonstick_subtitle'] ?? 'Multi-series PFOA-free non-stick tawas, fry pans, kadhais, appam patras & grill pans.',
                'banner' => $settings['cat_nonstick_banner'] ?? '/images/cast_iron_tawa.jpg',
                'total' => count($nonStickProducts ?? []),
            ] : null,
        ]));
    @endphp

    @if(count($homeSections) > 0)
    @php
        $gridColsClass = match (count($homeSections)) {
            1 => 'md:grid-cols-1',
            2 => 'md:grid-cols-2',
            default => 'md:grid-cols-3',
        };
    @endphp
    <section id="category-showcases" class="relative z-20 w-full py-6 md:py-8 bg-white">
        <div class="w-full max-w-[1320px] mx-auto px-3 sm:px-4 md:px-5 space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2">
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-widest text-[#C4A16A] block">Shop by Category</span>
                    <h2 class="text-title-lg text-[#252525]">Cookware, Pressure Cookers &amp; Kitchen Appliances</h2>
                </div>
                <a href="{{ route('catalog') }}" class="text-xs font-bold uppercase text-[#E4000F] hover:underline">View All Products →</a>
            </div>

            <!-- Primary 3-Column Category Row -->
            <div class="grid grid-cols-1 {{ $gridColsClass }} gap-2 rounded-xl overflow-hidden shadow-md border border-[#252525]/10">
                @foreach($homeSections as $sec)
                    <a href="{{ route('catalog', ['category' => $sec['slug']]) }}"
                       class="group relative block h-[210px] sm:h-[245px] lg:h-[270px] overflow-hidden bg-[#252525]">
                        <img src="{{ asset($sec['banner']) }}"
                             alt="{{ $sec['title'] }}"
                             loading="lazy"
                             decoding="async"
                             class="size-full object-cover transition-transform duration-700 ease-out group-hover:scale-110">

                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/45 to-black/35 group-hover:from-black/85 group-hover:via-black/55 transition-all duration-500"></div>

                        <div class="absolute inset-0 p-5 sm:p-6 flex flex-col items-center justify-center text-center">
                            <span class="text-[10px] font-bold uppercase tracking-[0.16em] text-[#C4A16A] mb-1.5">
                                {{ $sec['eyebrow'] }}
                            </span>
                            <h2 class="font-heading text-lg sm:text-xl lg:text-2xl font-bold uppercase tracking-tight text-white drop-shadow-md">
                                {{ $sec['title'] }}
                            </h2>
                            <p class="mt-1.5 text-xs text-white/90 max-w-sm leading-snug line-clamp-2 drop-shadow-xs">
                                {{ $sec['subtitle'] }}
                            </p>
                            <span class="mt-3 inline-flex items-center gap-1.5 text-xs font-bold text-white border-b-2 border-white/80 group-hover:border-[#E4000F] group-hover:text-[#C4A16A] pb-0.5 tracking-wide transition-all duration-300">
                                <span>Shop Line</span>
                                <span class="text-[11px] opacity-80">({{ $sec['total'] }})</span>
                                <span class="inline-block transform group-hover:translate-x-1 transition-transform duration-300">→</span>
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>

            <!-- 4-Category Quick Discovery Cards (Cookware, Pressure Cookers, Special Cookware, Kitchen Appliances) -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
                <a href="{{ route('catalog', ['category' => 'tawa']) }}" class="p-4 rounded-xl bg-[#F7F5F0] hover:bg-[#E8E3DA] border border-[#252525]/10 transition-colors flex items-center justify-between gap-2 group">
                    <div>
                        <span class="text-[10px] font-bold uppercase tracking-wider text-[#E4000F] block">Tawas &amp; Kadhais</span>
                        <span class="font-heading font-semibold text-sm sm:text-base text-[#252525]">Cookware</span>
                    </div>
                    <span class="text-xl group-hover:translate-x-0.5 transition-transform">🍳</span>
                </a>
                <a href="{{ route('catalog', ['category' => 'cooker']) }}" class="p-4 rounded-xl bg-[#F7F5F0] hover:bg-[#E8E3DA] border border-[#252525]/10 transition-colors flex items-center justify-between gap-2 group">
                    <div>
                        <span class="text-[10px] font-bold uppercase tracking-wider text-[#E4000F] block">3L / 5L Outer Lid</span>
                        <span class="font-heading font-semibold text-sm sm:text-base text-[#252525]">Pressure Cookers</span>
                    </div>
                    <span class="text-xl group-hover:translate-x-0.5 transition-transform">💨</span>
                </a>
                <a href="{{ route('catalog', ['category' => 'hexa']) }}" class="p-4 rounded-xl bg-[#F7F5F0] hover:bg-[#E8E3DA] border border-[#252525]/10 transition-colors flex items-center justify-between gap-2 group">
                    <div>
                        <span class="text-[10px] font-bold uppercase tracking-wider text-[#C4A16A] block">Hexa • Appam • Toaster</span>
                        <span class="font-heading font-semibold text-sm sm:text-base text-[#252525]">Special Cookware</span>
                    </div>
                    <span class="text-xl group-hover:translate-x-0.5 transition-transform">🔷</span>
                </a>
                <a href="{{ route('catalog', ['category' => 'mixers']) }}" class="p-4 rounded-xl bg-[#F7F5F0] hover:bg-[#E8E3DA] border border-[#252525]/10 transition-colors flex items-center justify-between gap-2 group">
                    <div>
                        <span class="text-[10px] font-bold uppercase tracking-wider text-[#E4000F] block">Mixers &amp; Blenders</span>
                        <span class="font-heading font-semibold text-sm sm:text-base text-[#252525]">Kitchen Appliances</span>
                    </div>
                    <span class="text-xl group-hover:translate-x-0.5 transition-transform">🌪️</span>
                </a>
            </div>
        </div>
    </section>
    @endif

    <!-- ========================================================================= -->
    <!-- 4B. FEATURED COLLECTIONS SHOWCASE (Warm Grey #F0F0EE + Champagne Gold)    -->
    <!-- ========================================================================= -->
    <section id="featured-collections" class="w-full py-8 md:py-10 px-3 sm:px-4 md:px-5 bg-[#F0F0EE] border-y border-[#252525]/10">
        <div class="w-full max-w-[1320px] mx-auto space-y-6">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-widest text-[#C4A16A] block">Our Featured Collections</span>
                    <h2 class="text-title-lg text-[#252525] mt-1">Find Your Perfect Collection.</h2>
                    <p class="text-xs sm:text-sm text-[#686868] mt-1">Explore Classique, Unique, Gold, Hexa, S.A.S Tri-Ply, and Marvel collections crafted for everyday Indian kitchens.</p>
                </div>
                <a href="{{ route('catalog') }}" class="px-5 py-2.5 min-h-[44px] rounded-lg bg-[#252525] hover:bg-[#E4000F] text-white font-semibold text-xs uppercase tracking-wider transition-colors inline-flex items-center gap-2 self-start md:self-auto">
                    <span>Explore Collections →</span>
                </a>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-3">
                @foreach(collect($seriesList ?? [])->filter(fn($s) => ($s['product_count'] ?? 0) > 0)->take(6) as $colItem)
                    <a href="{{ route('catalog', ['series' => $colItem['name']]) }}" class="p-4 rounded-xl bg-white hover:border-[#C4A16A] border border-[#252525]/10 shadow-xs hover:shadow-md transition-all flex flex-col justify-between gap-2 group">
                        <div>
                            <span class="inline-block px-2 py-0.5 rounded bg-[#F7F5F0] text-[#C4A16A] border border-[#C4A16A]/35 text-[10px] font-bold uppercase tracking-wider">
                                {{ $colItem['badge'] ?? 'Collection' }}
                            </span>
                            <h3 class="font-heading font-bold text-sm text-[#252525] group-hover:text-[#E4000F] mt-2">{{ $colItem['name'] }}</h3>
                        </div>
                        <span class="text-[11px] font-medium text-[#686868]">{{ $colItem['product_count'] }} items →</span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <!-- ========================================================================= -->
    <!-- 4C. POPULAR PRODUCTS (Pure White #FFFFFF — Real Catalogue Cards)          -->
    <!-- ========================================================================= -->
    @if(count($products ?? []) > 0)
    <section id="popular-products" class="w-full py-8 md:py-10 px-3 sm:px-4 md:px-5 bg-white">
        <div class="w-full max-w-[1320px] mx-auto space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3">
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-widest text-[#E4000F] block">Customer Bestsellers</span>
                    <h2 class="text-title-lg text-[#252525]">Popular Products</h2>
                </div>
                <a href="{{ route('catalog') }}" class="text-xs font-bold uppercase text-[#E4000F] hover:underline">View Full Catalog →</a>
            </div>
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 md:gap-5">
                @foreach(array_slice($products, 0, 4) as $popProd)
                    @include('partials.product-card', ['product' => $popProd])
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- ========================================================================= -->
    <!-- 5. INTERACTIVE PRODUCT LAYER VISUALIZATION (Tri-Ply & Non-Stick Coating)  -->
    <!-- ========================================================================= -->
    @if(!empty($settings['show_layer_section'] ?? true))
    <section id="layer-visualization" class="w-full py-8 md:py-10 px-3 sm:px-4 md:px-5 bg-white border-y border-black/10">
        <div class="w-full max-w-[1600px] mx-auto space-y-6">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-widest text-[#ED1C24] block">COOKWARE CONSTRUCTION & COATING SCIENCE</span>
                    <h2 class="text-2xl md:text-3xl font-extrabold text-[#1A1715] uppercase">Explore How Bright Cookware Is Built</h2>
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
    <!-- 6. DESIGNED AROUND QUALITY (Deep Charcoal #252525)                        -->
    <!-- ========================================================================= -->
    @if(!empty($settings['show_iso_section'] ?? true))
    <section id="iso-quality" class="w-full py-8 md:py-12 px-3 sm:px-4 md:px-5 bg-[#252525] text-white">
        <div class="w-full max-w-[1320px] mx-auto">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                <div class="lg:col-span-7 space-y-3">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-[#C4A16A]/40 text-[#C4A16A] text-[11px] font-bold uppercase tracking-widest">
                        <span>✓ {{ $settings['iso_number'] ?? 'ISO 9001:2015' }} Certified</span>
                    </div>
                    <h2 class="font-heading text-2xl md:text-[32px] font-bold leading-tight text-white">
                        Designed Around Quality.
                    </h2>
                    <p class="text-sm md:text-base text-slate-300 leading-relaxed">
                        {{ $settings['iso_description'] ?? 'Every Bright Home cookware vessel is manufactured under certified quality management controls for raw metal purity, hydraulic cladding bond strength, and safe culinary contact.' }}
                    </p>
                    <div class="flex flex-wrap gap-3 pt-2">
                        <a href="{{ route('about.quality') }}" class="px-5 py-2.5 min-h-[44px] rounded-lg bg-[#E4000F] hover:bg-red-700 text-white font-semibold text-xs uppercase tracking-wider transition-colors inline-flex items-center">
                            Quality &amp; R&amp;D Standards →
                        </a>
                        <a href="{{ route('warranty') }}" class="px-5 py-2.5 min-h-[44px] rounded-lg bg-white/10 hover:bg-white/20 text-white font-semibold text-xs uppercase tracking-wider transition-colors border border-white/15 inline-flex items-center">
                            5-Year Product Warranty
                        </a>
                    </div>
                </div>
                <div class="lg:col-span-5 grid grid-cols-2 gap-3.5">
                    <div class="p-4 rounded-xl bg-white/5 border border-white/10 space-y-1">
                        <span class="text-lg font-bold text-[#C4A16A] font-heading block">Product Technology</span>
                        <span class="text-xs font-semibold text-white block">Multi-Clad Precision</span>
                        <span class="text-[11px] text-slate-400">1000-tonne hydraulic cladding &amp; heavy bases</span>
                    </div>
                    <div class="p-4 rounded-xl bg-white/5 border border-white/10 space-y-1">
                        <span class="text-lg font-bold text-emerald-400 font-heading block">ISO 9001:2015</span>
                        <span class="text-xs font-semibold text-white block">Certifications</span>
                        <span class="text-[11px] text-slate-400">Audited manufacturing &amp; batch inspection</span>
                    </div>
                    <div class="p-4 rounded-xl bg-white/5 border border-white/10 space-y-1">
                        <span class="text-lg font-bold text-sky-400 font-heading block">Quality Standards</span>
                        <span class="text-xs font-semibold text-white block">SS 304 &amp; PFOA-Free</span>
                        <span class="text-[11px] text-slate-400">Food-safe non-reactive surfaces</span>
                    </div>
                    <div class="p-4 rounded-xl bg-white/5 border border-white/10 space-y-1">
                        <span class="text-lg font-bold text-[#E4000F] font-heading block">5-Year Warranty</span>
                        <span class="text-xs font-semibold text-white block">Product Guarantee</span>
                        <span class="text-[11px] text-slate-400">Full replacement support across India</span>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @endif

    <!-- 7. THE BRIGHT STORY (Warm Ivory #F7F5F0) -->
    @if(!empty($settings['show_vision_section'] ?? true))
    <section class="relative bg-[#F7F5F0] text-[#252525] py-10 md:py-12 px-3 sm:px-4 md:px-5 w-full overflow-hidden border-t border-[#252525]/10">
        <div class="max-w-[1320px] mx-auto grid grid-cols-1 md:grid-cols-2 gap-8 items-center">
            <div class="space-y-3">
                <span class="text-[11px] font-bold uppercase tracking-widest text-[#C4A16A] block">THE BRIGHT STORY</span>
                <h2 class="text-2xl md:text-[32px] font-bold text-[#252525] leading-tight">
                    Trust, Quality &amp; Innovation in Every Home
                </h2>
                <p class="text-[#686868] text-sm md:text-base leading-relaxed">
                    {{ $settings['about_vision'] ?? 'The word Bright is synonymous with trust and quality. A brand gives all its stakeholders an assurance in quality and innovation.' }}
                </p>
                <div class="pt-2">
                    <a href="{{ route('about.profile') }}" class="inline-flex items-center gap-2 px-5 py-2.5 min-h-[44px] rounded-lg bg-[#252525] hover:bg-[#E4000F] text-white font-semibold text-xs uppercase tracking-wider transition-colors">
                        <span>Know More About Us →</span>
                    </a>
                </div>
            </div>
            <div class="p-6 md:p-8 rounded-xl bg-white border border-[#252525]/10 space-y-4 shadow-xs">
                <span class="text-xs font-bold uppercase tracking-widest text-[#E4000F] block">OUR MISSION</span>
                <p class="text-[#252525] text-sm md:text-base leading-relaxed">
                    {{ $settings['about_mission'] ?? 'To manufacture products that bring high utility and value to our customers in pursuit of nutritious and wholesome Indian cooking. To always innovate and develop while holding onto the roots.' }}
                </p>
                <div class="pt-2 flex flex-wrap items-center gap-4 text-xs text-[#686868]">
                    <span>✓ ISO 9001:2015 Certified</span>
                    <span>•</span>
                    <span>✓ Virgin Food-Grade Metals</span>
                    <span>•</span>
                    <span>✓ 5-Year Replacement Warranty</span>
                </div>
            </div>
        </div>
    </section>
    @endif

    <!-- 8. CONNECT WITH BRIGHT (Contact & Bulk Enquiry CTA — Soft Grey #F0F0EE) -->
    <section id="connect-with-bright" class="w-full py-10 px-3 sm:px-4 md:px-5 bg-[#F0F0EE] border-t border-[#252525]/10">
        <div class="w-full max-w-[1320px] mx-auto p-6 md:p-8 rounded-xl bg-white border border-[#252525]/10 shadow-xs flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
            <div class="space-y-1.5 max-w-2xl">
                <span class="text-[11px] font-bold uppercase tracking-widest text-[#C4A16A] block">Connect with Bright</span>
                <h2 class="text-2xl md:text-[28px] font-bold text-[#252525]">Product Enquiries, Dealerships &amp; Bulk Orders</h2>
                <p class="text-sm text-[#686868]">Need wholesale pricing, corporate gifting packs, or retail distribution support? Reach our Mumbai sales team directly.</p>
            </div>
            <div class="flex flex-wrap items-center gap-3 shrink-0">
                <a href="{{ route('contact') }}" class="px-5 py-2.5 min-h-[44px] rounded-lg bg-[#E4000F] hover:bg-red-700 text-white font-semibold text-xs uppercase tracking-wider transition-colors inline-flex items-center">
                    Send an Enquiry
                </a>
                <a href="{{ route('bulk.order') }}" class="px-5 py-2.5 min-h-[44px] rounded-lg bg-[#252525] hover:bg-black text-white font-semibold text-xs uppercase tracking-wider transition-colors inline-flex items-center">
                    Bulk Order Desk →
                </a>
            </div>
        </div>
    </section>

    <!-- 6. Features & Metallurgy Section -->
    <section class="w-full py-8 md:py-10 px-3 sm:px-4 md:px-5 bg-white border-t border-black/10">
        <div class="w-full max-w-[1600px] mx-auto grid grid-cols-1 lg:grid-cols-12 gap-6 md:gap-10 items-center">
            
            <div class="lg:col-span-6 relative aspect-video md:aspect-[16/10] rounded-2xl overflow-hidden shadow-xl border-2 border-[#1A1715]">
                <img src="{{ asset('images/bright_banner_anodized.jpg') }}" alt="Bright Cookware Hard Anodized Line" loading="lazy" decoding="async" class="size-full object-cover">
                <div class="absolute bottom-3 left-3 right-3 p-3 rounded-xl bg-[#1A1715]/90 backdrop-blur-md text-white text-xs">
                    <p class="font-bold text-xs text-[#FFB900]">Tri-Ply & Hard Anodized Precision</p>
                    <p class="text-[11px] text-slate-300 mt-0.5">Every unit undergoes ultrasonic flaw detection and pressure-leak calibration before boxing.</p>
                </div>
            </div>

            <div class="lg:col-span-6 space-y-3.5">
                <span class="text-[11px] font-bold uppercase tracking-widest text-[#ED1C24]">HEALTHIER COOKING</span>
                <h2 class="text-2xl md:text-3xl font-extrabold text-[#1A1715] leading-tight">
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
