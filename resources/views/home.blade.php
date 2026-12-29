@extends('layouts.app')

@section('title', ($settings['brand_name'] ?? 'Bright Home Appliances') . ' — Tri-Ply Cookware, Non-Stick Dosa Tawa, Kadai & Pressure Cookers')
@section('meta_desc', 'Explore Bright Home Appliances Tri-Ply cookware, Non-Stick Dosa Tawa, Hard Anodised Kadai, Handi, Appam Patra, Hand Toaster, Mini Uttapam, Pressure Cookers & Mixers.')
@section('canonical', route('home'))

@push('head')
@php
    $orgSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'HomeGoodsStore',
        'name' => $settings['brand_name'] ?? 'Bright Home Appliances',
        'url' => route('home'),
        'logo' => asset($settings['logo_url'] ?? '/images/bright_logo.png'),
        'image' => asset($settings['logo_url'] ?? '/images/bright_logo.png'),
        'telephone' => $settings['phone'] ?? '+91 9322233356',
        'email' => $settings['email'] ?? 'marketing.brighthomeappliances@gmail.com',
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => '1/6, Road No. 09, Old Siddharth Nagar, Goregaon (West)',
            'addressLocality' => 'Mumbai',
            'addressRegion' => 'Maharashtra',
            'postalCode' => '400104',
            'addressCountry' => 'IN',
        ],
    ];
    $websiteSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'WebSite',
        'name' => $settings['brand_name'] ?? 'Bright Home Appliances',
        'url' => route('home'),
        'potentialAction' => [
            '@type' => 'SearchAction',
            'target' => route('catalog') . '?q={search_term_string}',
            'query-input' => 'required name=search_term_string',
        ],
    ];
    $faqSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => [
            [
                '@type' => 'Question',
                'name' => 'What are the 3 layers in Bright Tri-Ply cookware?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Bright Tri-Ply cookware features a Food Grade SS304 cooking surface with a protective etched hexagonal matrix, a 19500 aluminium core for fast even heat conduction, and a Magnetic SS 430 induction base.',
                ],
            ],
            [
                '@type' => 'Question',
                'name' => 'Are Bright Non-Stick Dosa Tawas and Appam Patras PFOA-free and induction compatible?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Yes, Bright Non-Stick cookware uses PFOA-free multi-layer release coatings across Classic, Gold, Hexa, and Unique series, with induction-ready models engineered for gas and induction stoves.',
                ],
            ],
            [
                '@type' => 'Question',
                'name' => 'How do I register my Bright Home Appliances 5-year warranty?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'You can register your cookware online using your invoice/order number on the Warranty Registration page to generate an official printable Certificate of Authenticity.',
                ],
            ],
        ],
    ];
@endphp
<script type="application/ld+json">{!! json_encode($orgSchema, JSON_UNESCAPED_SLASHES) !!}</script>
<script type="application/ld+json">{!! json_encode($websiteSchema, JSON_UNESCAPED_SLASHES) !!}</script>
<script type="application/ld+json">{!! json_encode($faqSchema, JSON_UNESCAPED_SLASHES) !!}</script>
@endpush

@section('content')

    <!-- ========================================================================= -->
    <!-- PALMO-AUTHENTIC 3D UTENSIL SEQUENCE (Continuous sticky scrollytelling)      -->
    <!-- Encompasses Hero -> Benefits Orbit -> 3D Cutaway Metallurgy Dissection   -->
    <!-- ========================================================================= -->
    <div id="utensil-sequence" class="hero-yellow-zone relative w-full z-10">
        
        <!-- Pinned Utensil 3D WebGL Canvas Stage (Sticky Top 0 across sequence sections; NO negative margin on sticky box) -->
        <div id="utensil-canvas-pin" class="sticky top-0 left-0 w-full h-screen z-2 pointer-events-none flex items-center justify-center overflow-hidden">
            
            <!-- WebGL 3D Canvas Rendering the Cookware Object -->
            <canvas id="palmo-3d-utensil-canvas" class="size-full block pointer-events-none"></canvas>

            <!-- Ambient Thermal Core Glow (subtle warm gold pulse during 3D cutaway dissection) -->
            <div id="utensil-ambient-glow" class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[300px] md:w-[520px] h-[300px] md:h-[520px] rounded-full bg-gradient-to-tr from-yellow-400/25 via-amber-300/15 to-transparent blur-3xl pointer-events-none transition-opacity duration-700 opacity-0"></div>

            <!-- High-Precision SVG Leader Lines & Callout Points (Centered in middle clear zone between top title and bottom switcher bar) -->
            <svg id="utensil-callout-lines" class="hidden md:block absolute inset-0 size-full pointer-events-none z-20 transition-all duration-300 opacity-0" viewBox="0 0 1200 720" preserveAspectRatio="xMidYMid meet">
                <!-- Leader Line 1: Outer Induction Base (Bottom-Left middle zone — Content preserved) -->
                <g class="transition-all duration-300">
                    <line x1="340" y1="440" x2="510" y2="400" stroke="#475569" stroke-width="2" stroke-dasharray="5,5" />
                    <circle cx="510" cy="400" r="5.5" fill="#FFFFFF" stroke="#475569" stroke-width="2.5" />
                    <circle cx="340" cy="440" r="4" fill="#475569" />
                    <text x="65" y="434" fill="var(--fg-dark, #1F2937)" font-family="'Plus Jakarta Sans', sans-serif" font-weight="700" font-size="13.5">{{ $settings['layer_1_title'] ?? 'LAYER 1: INDUCTION 430 ARMOR' }}</text>
                    <text id="seq-leader-1-text" x="65" y="453" fill="var(--fg-muted, #52525B)" font-family="'Inter', sans-serif" font-size="11.5">{{ $settings['layer_1_desc'] ?? 'Magnetic 430 stainless steel armor' }}</text>
                </g>

                <!-- Leader Line 2: Yellow-Golden 19500 Aluminium Core (Mid-Left middle zone) -->
                <g class="transition-all duration-300">
                    <line x1="340" y1="315" x2="490" y2="325" stroke="#CA8A04" stroke-width="2.5" stroke-dasharray="5,5" />
                    <circle cx="490" cy="325" r="7.5" fill="#FACC15" stroke="#FFFFFF" stroke-width="2" class="animate-ping" style="animation-duration: 2s;" />
                    <circle cx="490" cy="325" r="5.5" fill="#FFFFFF" stroke="#CA8A04" stroke-width="2.5" />
                    <circle cx="340" cy="315" r="4.5" fill="#CA8A04" />
                    <text x="65" y="309" fill="#B45309" font-family="'Plus Jakarta Sans', sans-serif" font-weight="800" font-size="13.5">{{ $settings['layer_2_title'] ?? 'LAYER 2: 19500 ALUMINIUM CORE' }}</text>
                    <text id="seq-leader-2-text" x="65" y="328" fill="var(--fg-muted, #52525B)" font-family="'Inter', sans-serif" font-size="11.5">{{ $settings['layer_2_desc'] ?? 'Aluminium Core for Heat Conduction' }}</text>
                </g>

                <!-- Leader Line 3: Top Layer Food Grade SS304 + Hexagonal Matrix (Right middle zone) -->
                <g class="transition-all duration-300">
                    <line x1="835" y1="325" x2="700" y2="345" stroke="#92400E" stroke-width="2" stroke-dasharray="5,5" />
                    <circle cx="700" cy="345" r="5.5" fill="#FEF08A" stroke="#92400E" stroke-width="2.5" />
                    <circle cx="835" cy="325" r="4" fill="#92400E" />
                    <text x="850" y="319" fill="var(--fg-dark, #1F2937)" font-family="'Plus Jakarta Sans', sans-serif" font-weight="800" font-size="13.5">{{ $settings['layer_3_title'] ?? 'LAYER 3: FOOD GRADE SS304' }}</text>
                    <text id="seq-leader-3-text" x="850" y="338" fill="var(--fg-muted, #52525B)" font-family="'Inter', sans-serif" font-size="11.5">{{ $settings['layer_3_desc'] ?? 'Food Grade SS304 – Protective Etched Hexagonal Matrix' }}</text>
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
                     class="absolute inset-x-3 bottom-[165px] h-[220px] md:inset-y-0 md:top-4 md:bottom-20 md:left-[44%] md:right-0 md:h-auto z-5 cursor-grab active:cursor-grabbing select-none"
                     style="touch-action: pan-y;"></div>

                @php
                    $featuredProd = $defaultHomeProduct ?? ($heroProduct ?? null);
                    $activeModelKey = $defaultModelKey ?? ($featuredProd['model_key'] ?? 'frypan');
                @endphp

                <div class="relative z-10 max-w-xl pt-2 md:pt-4">
                    <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-white/95 border border-[#27272A]/15 text-[11px] font-bold uppercase tracking-wider text-[#252525] mb-3 shadow-xs">
                        <span class="size-2 rounded-full bg-[#E4000F]"></span>
                        <span>Be Right Buy Bright</span>
                        @if(!empty($featuredProd['series']))
                            <span class="text-[#CA8A04]">•</span>
                            <span class="text-[#B45309]">{{ $featuredProd['series'] }}</span>
                        @endif
                    </div>

                    <h1 class="text-title-xl text-[#1F2937]">
                        {{ $settings['banner_title'] ?? 'Bring Quality to Every Kitchen.' }}
                        <span class="block text-xl sm:text-2xl lg:text-[26px] font-bold text-[#B91C1C] mt-1.5 tracking-tight normal-case">{{ $featuredProd['name'] ?? 'Tri-Ply Cookware' }}</span>
                    </h1>

                    <p class="mt-3 text-sm sm:text-base text-[#27272A] leading-relaxed max-w-lg font-medium">
                        {{ $featuredProd['subtitle'] ?? ($settings['banner_subtitle'] ?? 'Discover thoughtfully designed cookware and appliances crafted for healthier everyday cooking.') }}
                    </p>

                    <div class="mt-4 p-3.5 sm:p-4 rounded-2xl bg-white/90 backdrop-blur-sm border border-[#27272A]/10 shadow-sm space-y-1.5 font-medium text-xs sm:text-[13.5px] text-[#1F2937] max-w-lg">
                        <div class="flex items-start gap-2">
                            <span class="text-[#B45309] font-extrabold mt-0.5">✓</span>
                            <span>{{ $settings['hero_bullet_1'] ?? 'Food Grade SS304 – Protective Etched Hexagonal Matrix' }}</span>
                        </div>
                        <div class="flex items-start gap-2">
                            <span class="text-[#B45309] font-extrabold mt-0.5">✓</span>
                            <span>{{ $settings['hero_bullet_2'] ?? '19500 aluminium core for faster heat conduction & zero hotspots' }}</span>
                        </div>
                        <div class="flex items-start gap-2">
                            <span class="text-[#B45309] font-extrabold mt-0.5">✓</span>
                            <span>{{ $settings['hero_bullet_3'] ?? 'Magnetic 430 induction base — Gas, Induction & Dishwasher ready' }}</span>
                        </div>
                    </div>

                    <!-- Category Quick Navigation Pills -->
                    <div class="mt-3.5 flex flex-wrap items-center gap-2">
                        <a href="{{ route('catalog', ['category' => 'non-stick']) }}" class="px-3.5 py-1.5 rounded-full bg-white hover:bg-[#252525] hover:text-white text-[#1F2937] text-xs font-bold tracking-wide border border-[#252525]/15 shadow-xs transition-all">Non-Stick</a>
                        <a href="{{ route('catalog', ['category' => 'hard-anodised']) }}" class="px-3.5 py-1.5 rounded-full bg-white hover:bg-[#252525] hover:text-white text-[#1F2937] text-xs font-bold tracking-wide border border-[#252525]/15 shadow-xs transition-all">Hard Anodised</a>
                        <a href="{{ route('catalog', ['category' => 'tri-ply']) }}" class="px-3.5 py-1.5 rounded-full bg-white hover:bg-[#252525] hover:text-white text-[#1F2937] text-xs font-bold tracking-wide border border-[#252525]/15 shadow-xs transition-all">Tri-Ply</a>
                    </div>
                </div>

                <!-- Dedicated Mobile Open Visual Stage for 3D Cookware (zero text collision) -->
                <div class="h-[210px] sm:h-[235px] md:hidden pointer-events-none" aria-hidden="true"></div>

                <!-- Hero Bottom Details & Informational CTAs -->
                <div class="relative z-10 flex flex-col md:flex-row items-stretch md:items-end justify-between gap-3 pt-3 sm:pt-4 border-t border-[#252525]/15 mt-auto">
                    <div class="max-w-xl w-full md:w-auto">
                        <p class="text-xs sm:text-[13px] text-[#27272A] leading-relaxed font-medium">
                            Quality Cookware. Thoughtful Design. Better Everyday Living — crafted with multi-layer metallurgy and a 5-year warranty.
                        </p>
                        <div class="mt-2.5 grid grid-cols-1 sm:flex sm:flex-wrap items-center gap-2 sm:gap-2.5">
                            <a href="{{ route('catalog') }}" class="px-4 py-2 min-h-[42px] rounded-xl bg-[#252525] hover:bg-[#E4000F] text-white font-semibold text-xs sm:text-sm transition-all shadow-sm flex items-center justify-center gap-1.5 active:scale-95">
                                <span>Explore Cookware Catalog</span>
                                <svg class="size-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                            </a>
                            <a href="{{ $featuredProd ? route('product.show', $featuredProd['slug']) : route('catalog') }}" class="px-4 py-2 min-h-[42px] rounded-xl bg-white hover:bg-[#F7F5F0] text-[#1F2937] border border-[#252525]/15 font-semibold text-xs sm:text-sm transition-colors flex items-center justify-center gap-1.5 shadow-xs min-w-0">
                                <span class="truncate">View {{ \Illuminate\Support\Str::limit($featuredProd['name'] ?? 'Specifications', 30) }}</span>
                            </a>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center justify-start md:justify-end gap-2 w-full md:w-auto">
                        <!-- Live 3D Model Selector (Hero Instant Switch) -->
                        <div class="inline-flex flex-wrap items-center gap-1 p-1 rounded-2xl sm:rounded-full bg-white/95 backdrop-blur-md border border-black/15 shadow-sm text-[10.5px] sm:text-[11px] max-w-full">
                            <button type="button" data-sequence-product="frypan" class="px-2 sm:px-2.5 py-1 rounded-full cursor-pointer transition-all {{ $activeModelKey === 'frypan' ? 'bg-[#ED1C24] text-white font-bold' : 'bg-white/40 text-[#1A1715] hover:bg-black/5 font-semibold' }}">✨ Fry Pan</button>
                            <button type="button" data-sequence-product="tawa" class="px-2 sm:px-2.5 py-1 rounded-full cursor-pointer transition-all {{ $activeModelKey === 'tawa' ? 'bg-[#ED1C24] text-white font-bold' : 'bg-white/40 text-[#1A1715] hover:bg-black/5 font-semibold' }}">🍳 Hexa Tawa 28cm</button>
                            <button type="button" data-sequence-product="kadhai" class="px-2 sm:px-2.5 py-1 rounded-full cursor-pointer transition-all {{ $activeModelKey === 'kadhai' ? 'bg-[#ED1C24] text-white font-bold' : 'bg-white/40 text-[#1A1715] hover:bg-black/5 font-semibold' }}">🍲 Kadai</button>
                            <button type="button" data-sequence-product="cooker" class="px-2 sm:px-2.5 py-1 rounded-full cursor-pointer transition-all {{ $activeModelKey === 'cooker' ? 'bg-[#ED1C24] text-white font-bold' : 'bg-white/40 text-[#1A1715] hover:bg-black/5 font-semibold' }}">💨 Cooker</button>
                        </div>

                        <!-- 360° 3D Roll Controls -->
                        <div id="hero-3d-controls" class="inline-flex flex-wrap items-center gap-1.5 px-3 py-1.5 rounded-full bg-white/95 backdrop-blur-md border border-black/15 shadow-sm text-[11px] sm:text-xs font-semibold text-[#1F2937] max-w-full">
                            <span class="px-1 text-[#B45309] font-bold">⟳ 3D Roll</span>
                            <button type="button" id="hero-spin-toggle" class="px-2.5 py-0.5 rounded-full bg-[#252525] hover:bg-[#E4000F] text-white text-[11px] font-bold cursor-pointer transition-colors">Auto Spin</button>
                            <button type="button" id="hero-spin-reset" class="px-2.5 py-0.5 rounded-full bg-black/5 hover:bg-black/15 text-[#1F2937] text-[11px] font-bold cursor-pointer transition-colors">Reset</button>
                            <span id="hero-spin-angle" class="font-mono text-[11px] text-[#52525B] min-w-[32px] text-right tabular-nums">0°</span>
                        </div>
                    </div>
                </div>

            </section>

            <!-- SECTION 2: BENEFITS (Compact 120vh sticky orbit) -->
            <section id="benefits" class="relative w-full px-3 sm:px-4 md:px-5 max-w-[1600px] mx-auto" style="height: 120vh;">
                
                <!-- Section Sticky Header -->
                <div class="sticky top-0 h-screen w-full flex flex-col justify-between overflow-hidden pointer-events-none pt-20 sm:pt-24 md:pt-[96px] pb-20 md:pb-5">

                    <div class="relative z-20 max-w-xl">
                        <span class="text-xs font-bold text-[#B45309] uppercase tracking-widest block mb-1.5">Metallurgical Excellence</span>
                        <h2 class="text-title-lg text-[#1F2937]">
                            {{ $settings['benefits_title'] ?? 'Precision Crafted for Indian Kitchens.' }}
                        </h2>
                        <p class="text-xs sm:text-sm text-[#27272A] mt-2 max-w-md font-medium leading-relaxed">
                            {{ $settings['benefits_subtitle'] ?? 'Bonded under 1000-tonne hydraulic pressure to eliminate hotspots, cut fuel consumption, and protect authentic regional flavors.' }}
                        </p>
                    </div>

                    <!-- 4 Orbiting Circular Badges (Lower zone below headline so badges never cover heading text) -->
                    <div class="absolute inset-x-0 top-[28vh] bottom-16 md:bottom-6 flex items-center justify-center pointer-events-none z-10">

                        <!-- Badge 1: 5 YR Warranty -->
                        <div id="benefit-badge-1" class="curved-floating-badge size-20 sm:size-28 md:size-30 p-2 sm:p-2.5 absolute transition-transform duration-75 shadow-xl border-[3px] sm:border-4 border-[#1A1715] bg-white text-[#1A1715]">
                            <span class="font-heading text-base sm:text-2xl md:text-3xl font-extrabold leading-none text-[#ED1C24]">{{ $settings['badge_1_val'] ?? '5YR' }}</span>
                            <span class="font-heading text-[8.5px] sm:text-[11px] font-bold uppercase tracking-wider text-[#1A1715] mt-0.5 sm:mt-1">{{ $settings['badge_1_label'] ?? ($settings['badge_1_lbl'] ?? 'Warranty') }}</span>
                            <span class="hidden sm:inline text-[9px] text-[#4C5462]">{{ $settings['badge_1_desc'] ?? ($settings['badge_1_sub'] ?? 'Full replacement') }}</span>
                        </div>

                        <!-- Badge 2: 2.5 MM Tri-Ply Clad -->
                        <div id="benefit-badge-2" class="curved-floating-badge size-20 sm:size-28 md:size-30 p-2 sm:p-2.5 absolute transition-transform duration-75 shadow-xl border-[3px] sm:border-4 border-[#ED1C24] bg-[#1A1715] text-white">
                            <span class="font-heading text-base sm:text-2xl md:text-3xl font-extrabold text-[#FF5A1F] leading-none">{{ $settings['badge_2_val'] ?? '2.5MM' }}</span>
                            <span class="font-heading text-[8.5px] sm:text-[11px] font-bold uppercase tracking-wider text-white mt-0.5 sm:mt-1">{{ $settings['badge_2_label'] ?? ($settings['badge_2_lbl'] ?? 'Tri-Ply Cladding') }}</span>
                            <span class="hidden sm:inline text-[9px] text-slate-300">{{ $settings['badge_2_desc'] ?? ($settings['badge_2_sub'] ?? 'Zero hotspots') }}</span>
                        </div>

                        <!-- Badge 3: 100% SS 304 -->
                        <div id="benefit-badge-3" class="curved-floating-badge size-20 sm:size-28 md:size-30 p-2 sm:p-2.5 absolute transition-transform duration-75 shadow-xl border-[3px] sm:border-4 border-[#1A1715] bg-white text-[#1A1715]">
                            <span class="font-heading text-base sm:text-2xl md:text-3xl font-extrabold leading-none text-[#1A1715]">{{ $settings['badge_3_val'] ?? '100%' }}</span>
                            <span class="font-heading text-[8.5px] sm:text-[11px] font-bold uppercase tracking-wider text-[#ED1C24] mt-0.5 sm:mt-1">{{ $settings['badge_3_label'] ?? ($settings['badge_3_lbl'] ?? 'Food Grade') }}</span>
                            <span class="hidden sm:inline text-[9px] text-[#4C5462]">{{ $settings['badge_3_desc'] ?? ($settings['badge_3_sub'] ?? 'Surgical 304 safe') }}</span>
                        </div>

                        <!-- Badge 4: 25% Fuel Savings -->
                        <div id="benefit-badge-4" class="curved-floating-badge size-20 sm:size-28 md:size-30 p-2 sm:p-2.5 absolute transition-transform duration-75 shadow-xl border-[3px] sm:border-4 border-[#FFB900] bg-[#1A1715] text-white">
                            <span class="font-heading text-base sm:text-2xl md:text-3xl font-extrabold text-[#FFB900] leading-none">{{ $settings['badge_4_val'] ?? '25%' }}</span>
                            <span class="font-heading text-[8.5px] sm:text-[11px] font-bold uppercase tracking-wider text-white mt-0.5 sm:mt-1">{{ $settings['badge_4_label'] ?? ($settings['badge_4_lbl'] ?? 'Fuel Saved') }}</span>
                            <span class="hidden sm:inline text-[9px] text-slate-300">{{ $settings['badge_4_desc'] ?? ($settings['badge_4_sub'] ?? 'Rapid conduction') }}</span>
                        </div>

                    </div>

                    <div class="text-right relative z-20">
                        <span class="text-[11px] sm:text-xs font-semibold text-[#ED1C24]">Continuously orbiting as radiant heat spreads...</span>
                    </div>

                </div>

            </section>

            <!-- SECTION 3: SEQUENCE ANIMATION / DISSECTION (Snappy 170vh sticky hold for 3D Layer dissection) -->
            <section id="sequence-animation" class="relative w-full bg-transparent" style="height: 170vh;">
                <div class="sticky top-0 h-screen w-full overflow-hidden px-3 sm:px-4 md:px-5 flex flex-col justify-between pt-20 sm:pt-24 md:pt-[96px] pb-20 md:pb-5">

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

                    <!-- Bottom Zone: Mobile 3-Layer Legend + Single-Row Product Switcher + Progress -->
                    <div class="w-full max-w-[1600px] mx-auto z-20 space-y-2">
                        <!-- Mobile 3-Layer Legend Strip (Replaces desktop-only SVG leader callouts) -->
                        <div class="md:hidden grid grid-cols-3 gap-1.5 text-[9.5px] leading-tight">
                            <div class="px-2 py-1.5 rounded-lg bg-white/90 border border-[#B45309]/30 shadow-xs">
                                <span class="font-bold text-[#92400E] block uppercase">1. SS 304</span>
                                <span class="text-[#52525B] line-clamp-1">Hexa Matrix</span>
                            </div>
                            <div class="px-2 py-1.5 rounded-lg bg-[#FEF9C3]/95 border border-[#CA8A04]/40 shadow-xs">
                                <span class="font-bold text-[#854D0E] block uppercase">2. 19500 Al</span>
                                <span class="text-[#713F12] line-clamp-1">Heat Core</span>
                            </div>
                            <div class="px-2 py-1.5 rounded-lg bg-white/90 border border-slate-300 shadow-xs">
                                <span class="font-bold text-[#1F2937] block uppercase">3. SS 430</span>
                                <span class="text-[#52525B] line-clamp-1">Induction</span>
                            </div>
                        </div>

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
                                    🍳 Hexa Tawa 28cm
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
                'eyebrow' => 'Tri-Ply • Hexa Tri-Ply Series',
                'title' => $settings['cat_triply_title'] ?? 'Tri-Ply Cookware',
                'subtitle' => $settings['cat_triply_subtitle'] ?? 'Food Grade SS304 interior bonded to a 19500 aluminium core for heat conduction and SS 430 induction base.',
                'banner' => $settings['cat_triply_banner'] ?? '/images/bright_kadai.jpg',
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
    <section id="category-showcases" class="relative z-20 w-full py-8 md:py-10 bg-white">
        <div class="w-full max-w-[1320px] mx-auto px-3 sm:px-4 md:px-5 space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2">
                <div>
                    <span class="text-xs font-bold uppercase tracking-widest text-[#CA8A04] block mb-1">Explore by Construction</span>
                    <h2 class="text-title-lg text-[#252525]">Cookware, Pressure Cookers &amp; Kitchen Appliances</h2>
                </div>
                <a href="{{ route('catalog') }}" class="text-xs font-bold uppercase text-[#E4000F] hover:underline">Explore All Cookware →</a>
            </div>

            <!-- Primary 3-Column Category Row -->
            <div class="grid grid-cols-1 {{ $gridColsClass }} gap-3 rounded-2xl">
                @foreach($homeSections as $sec)
                    <a href="{{ route('catalog', ['category' => $sec['slug']]) }}"
                       class="group relative block h-[230px] sm:h-[260px] lg:h-[285px] overflow-hidden rounded-xl border border-[#252525]/10 shadow-sm {{ $sec['slug'] === 'tri-ply' ? 'bg-white' : 'bg-[#252525]' }}">
                        <img src="{{ asset($sec['banner']) }}"
                             alt="{{ $sec['title'] }}"
                             loading="lazy"
                             decoding="async"
                             class="size-full {{ $sec['slug'] === 'tri-ply' ? 'object-contain p-3 pb-16' : 'object-cover' }} transition-transform duration-700 ease-out group-hover:scale-105">

                        <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/45 to-black/15 group-hover:from-black/90 transition-all duration-500"></div>

                        <div class="absolute inset-x-0 bottom-0 p-5 sm:p-6 flex flex-col items-center justify-end text-center">
                            <span class="text-[11px] font-bold uppercase tracking-[0.14em] text-[#FACC15] mb-1">
                                {{ $sec['eyebrow'] }}
                            </span>
                            <h3 class="font-heading text-lg sm:text-xl lg:text-2xl font-bold tracking-tight text-white drop-shadow-md">
                                {{ $sec['title'] }}
                            </h3>
                            <p class="mt-1.5 text-xs text-white/90 max-w-sm leading-relaxed line-clamp-2 drop-shadow-xs">
                                {{ $sec['subtitle'] }}
                            </p>
                            <span class="mt-3 inline-flex items-center gap-1.5 text-xs font-bold text-white border-b-2 border-[#FACC15]/80 group-hover:text-[#FACC15] pb-0.5 tracking-wide transition-all duration-300">
                                <span>Explore Range</span>
                                <span class="text-[11px] opacity-85">({{ $sec['total'] }} items)</span>
                                <span class="inline-block transform group-hover:translate-x-1 transition-transform duration-300">→</span>
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>

            <!-- 4-Category Quick Discovery Cards (Cookware, Pressure Cookers, Authentic Indian Cookware, Kitchen Appliances) -->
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
                <a href="{{ route('catalog', ['category' => 'non-stick']) }}" class="p-4 rounded-xl bg-[#F7F5F0] hover:bg-[#E8E3DA] border border-[#252525]/10 transition-colors flex items-center justify-between gap-2 group">
                    <div>
                        <span class="text-[10px] font-bold uppercase tracking-wider text-[#C4A16A] block leading-snug">Handi • Appam Patra • Hand Toaster • Mini Uttapam • Patri • Tawa</span>
                        <span class="font-heading font-semibold text-sm sm:text-base text-[#252525]">Authentic Indian Cookware</span>
                    </div>
                    <span class="text-xl group-hover:translate-x-0.5 transition-transform shrink-0">🥘</span>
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
                    <p class="text-xs sm:text-sm text-[#686868] mt-1">Explore Classique, Unique, Gold, Hexa, Tri-Ply, and Marvel collections crafted for everyday Indian kitchens.</p>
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
                    <span class="text-xs font-bold uppercase tracking-widest text-[#CA8A04] block mb-1">Product Engineering Showcase</span>
                    <h2 class="text-title-lg text-[#252525]">Signature Bright Cookware</h2>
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
                <div class="inline-flex flex-wrap justify-center p-1.5 rounded-2xl bg-[#EFECE0] border border-black/10 gap-1 w-full sm:w-auto">
                    <button type="button" data-layer-tab="triply" class="layer-tab-btn px-3 sm:px-4 py-2 rounded-xl bg-[#ED1C24] text-white font-heading text-[11px] sm:text-xs uppercase font-bold tracking-wider cursor-pointer transition-all">
                        ✨ Tri-Ply 3-Layer Clad
                    </button>
                    <button type="button" data-layer-tab="nonstick" class="layer-tab-btn px-3 sm:px-4 py-2 rounded-xl text-[#1A1715] font-heading text-[11px] sm:text-xs uppercase font-bold tracking-wider cursor-pointer transition-all hover:bg-white/70">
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

                    <div id="triply-stack-visual" class="py-4 sm:py-8 flex flex-col items-center justify-center transition-all duration-500 space-y-4 sm:space-y-6" data-exploded="1">
                        <!-- Top Layer: Food Grade SS304 (Slightly golden metallic + Hexagonal matrix pattern) -->
                        <div class="triply-disc relative overflow-hidden w-full sm:w-4/5 max-w-sm p-3.5 sm:p-4 rounded-2xl bg-gradient-to-r from-[#F3E2B3] via-[#FDF5DC] to-[#EBD399] border-2 border-[#B45309]/50 shadow-lg text-center transition-all duration-500 cursor-pointer" data-triply-layer="1" style="background-image: radial-gradient(circle at 1px 1px, rgba(146, 64, 14, 0.22) 1px, transparent 0), linear-gradient(90deg, #F3E2B3 0%, #FDF5DC 50%, #EBD399 100%); background-size: 12px 12px, 100% 100%;">
                            <span class="text-[10.5px] font-bold uppercase tracking-widest text-[#92400E] block">Top Layer — Cooking Surface</span>
                            <span class="font-heading text-sm sm:text-base font-extrabold text-[#1F2937]">Food Grade SS304 – Protective Etched Hexagonal Matrix</span>
                        </div>
                        <!-- Middle Layer: 19500 Aluminium Core (Yellow / Golden Metallic) -->
                        <div class="triply-disc w-full sm:w-[84%] max-w-sm p-3.5 sm:p-4 rounded-2xl bg-gradient-to-r from-[#EAB308] via-[#FACC15] to-[#D97706] border-2 border-[#92400E]/60 shadow-lg text-center transition-all duration-500 cursor-pointer" data-triply-layer="2">
                            <span class="text-[10.5px] font-bold uppercase tracking-widest text-[#422006] block">Middle Layer — 19500 Aluminium Core</span>
                            <span class="font-heading text-sm sm:text-base font-extrabold text-[#1F2937]">Aluminium Core for Heat Conduction</span>
                        </div>
                        <!-- Bottom Layer: Outer SS 430 (Preserved) -->
                        <div class="triply-disc w-full sm:w-[88%] max-w-sm p-3.5 sm:p-4 rounded-2xl bg-gradient-to-r from-slate-700 via-slate-600 to-slate-800 border-2 border-slate-900 shadow-lg text-center transition-all duration-500 cursor-pointer" data-triply-layer="3">
                            <span class="text-[10.5px] font-bold uppercase tracking-widest text-[#FACC15] block">Bottom Layer — Outer Induction Armor</span>
                            <span class="font-heading text-sm sm:text-base font-extrabold text-white">Magnetic SS 430 Induction Base</span>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-6 space-y-4">
                    <div class="p-5 rounded-2xl bg-[#EFECE0] border border-black/10 space-y-2">
                        <span class="px-2.5 py-0.5 rounded bg-[#B45309] text-white text-[10px] font-bold uppercase">Top Layer — SS304</span>
                        <h3 class="font-heading text-lg sm:text-xl font-bold text-[#1A1715]">Food Grade SS304 – Protective Etched Hexagonal Matrix</h3>
                        <p class="text-xs sm:text-sm text-[#4C5462] leading-relaxed">
                            Slightly golden metallic SS304 culinary surface featuring a precision etched hexagonal matrix that shields cooking surfaces from utensil abrasion while remaining 100% food-grade and non-reactive.
                        </p>
                    </div>
                    <div class="p-5 rounded-2xl bg-[#EFECE0] border border-black/10 space-y-2">
                        <span class="px-2.5 py-0.5 rounded bg-[#CA8A04] text-white text-[10px] font-bold uppercase">Middle Layer — 19500 Aluminium</span>
                        <h3 class="font-heading text-lg sm:text-xl font-bold text-[#1A1715]">Aluminium Core for Heat Conduction</h3>
                        <p class="text-xs sm:text-sm text-[#4C5462] leading-relaxed">
                            19500 aluminium core encapsulated edge-to-edge between stainless layers to eliminate localized hot spots, distribute heat evenly up to the rim, and cut fuel usage efficiently.
                        </p>
                    </div>
                    <div class="p-5 rounded-2xl bg-[#EFECE0] border border-black/10 space-y-2">
                        <span class="px-2.5 py-0.5 rounded bg-[#1A1715] text-[#FFB900] text-[10px] font-bold uppercase">Bottom Layer — Exterior</span>
                        <h3 class="font-heading text-lg sm:text-xl font-bold text-[#1A1715]">Magnetic SS 430 Induction Armor</h3>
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
    <section id="isi-quality" class="w-full py-10 md:py-12 px-3 sm:px-4 md:px-5 bg-white text-[#252525] border-t border-[#252525]/10">
        <div class="w-full max-w-[1320px] mx-auto">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center p-6 sm:p-8 rounded-2xl bg-[#FEF9E7]/70 border border-[#FACC15]/40">
                <div class="lg:col-span-7 space-y-3">
                    <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-[#252525] text-[#FACC15] text-[11px] font-bold uppercase tracking-widest">
                        <span>✓ {{ !empty($settings['isi_number']) ? 'ISI Certified (' . $settings['isi_number'] . ')' : 'ISI Certified Quality Standard' }}</span>
                    </div>
                    <h2 class="text-title-lg text-[#1F2937]">
                        Designed Around Quality &amp; Metallurgy.
                    </h2>
                    <p class="text-sm md:text-base text-[#4B5563] leading-relaxed">
                        {{ $settings['isi_description'] ?? 'Every Bright Home cookware vessel is manufactured under strict quality management controls for hydraulic cladding bond strength, thermal durability, and safe culinary contact.' }}
                    </p>
                    <div class="flex flex-wrap gap-3 pt-2">
                        <a href="{{ route('about.quality') }}" class="px-5 py-2.5 min-h-[44px] rounded-xl bg-[#252525] hover:bg-[#E4000F] text-white font-semibold text-xs uppercase tracking-wider transition-colors inline-flex items-center">
                            Quality &amp; R&amp;D Standards →
                        </a>
                        <a href="{{ route('warranty') }}" class="px-5 py-2.5 min-h-[44px] rounded-xl bg-white hover:bg-[#F7F5F0] text-[#1F2937] font-semibold text-xs uppercase tracking-wider transition-colors border border-[#252525]/15 inline-flex items-center">
                            5-Year Product Warranty
                        </a>
                    </div>
                </div>
                <div class="lg:col-span-5 grid grid-cols-2 gap-3.5">
                    <div class="p-4 rounded-xl bg-white border border-[#252525]/10 space-y-1 shadow-xs">
                        <span class="text-base sm:text-lg font-bold text-[#B45309] font-heading block">Multi-Layer Tech</span>
                        <span class="text-xs font-semibold text-[#1F2937] block">SS304 + 19500 Aluminium</span>
                        <span class="text-[11px] text-[#52525B]">1000-tonne hydraulic cladding &amp; even conduction</span>
                    </div>
                    <div class="p-4 rounded-xl bg-white border border-[#252525]/10 space-y-1 shadow-xs">
                        <span class="text-base sm:text-lg font-bold text-[#E4000F] font-heading block">{{ !empty($settings['isi_number']) ? $settings['isi_number'] : 'ISI Certified' }}</span>
                        <span class="text-xs font-semibold text-[#1F2937] block">Verified Standards</span>
                        <span class="text-[11px] text-[#52525B]">Batch inspection &amp; ISI quality assurance</span>
                    </div>
                    <div class="p-4 rounded-xl bg-white border border-[#252525]/10 space-y-1 shadow-xs">
                        <span class="text-base sm:text-lg font-bold text-[#B45309] font-heading block">Food-Safe Metals</span>
                        <span class="text-xs font-semibold text-[#1F2937] block">SS 304 &amp; PFOA-Free</span>
                        <span class="text-[11px] text-[#52525B]">Non-reactive culinary contact surfaces</span>
                    </div>
                    <div class="p-4 rounded-xl bg-white border border-[#252525]/10 space-y-1 shadow-xs">
                        <span class="text-base sm:text-lg font-bold text-[#1F2937] font-heading block">5-Year Warranty</span>
                        <span class="text-xs font-semibold text-[#1F2937] block">Product Guarantee</span>
                        <span class="text-[11px] text-[#52525B]">Reliable pan-India replacement support</span>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @endif

    <!-- 7. THE BRIGHT STORY (White Section — Lower Homepage) -->
    @if(!empty($settings['show_vision_section'] ?? true))
    <section class="relative bg-white text-[#252525] py-10 md:py-12 px-3 sm:px-4 md:px-5 w-full overflow-hidden border-t border-[#252525]/10">
        <div class="max-w-[1320px] mx-auto grid grid-cols-1 md:grid-cols-2 gap-8 items-center">
            <div class="space-y-3">
                <span class="text-xs font-bold uppercase tracking-widest text-[#CA8A04] block">THE BRIGHT STORY</span>
                <h2 class="text-title-lg text-[#252525]">
                    Trust, Quality &amp; Innovation in Every Home
                </h2>
                <p class="text-[#52525B] text-sm md:text-base leading-relaxed">
                    {{ $settings['about_vision'] ?? 'The word Bright is synonymous with trust and quality. A brand gives all its stakeholders an assurance in quality and innovation.' }}
                </p>
                <div class="pt-2">
                    <a href="{{ route('about.profile') }}" class="inline-flex items-center gap-2 px-5 py-2.5 min-h-[44px] rounded-xl bg-[#252525] hover:bg-[#E4000F] text-white font-semibold text-xs uppercase tracking-wider transition-colors">
                        <span>Know More About Us →</span>
                    </a>
                </div>
            </div>
            <div class="p-6 md:p-8 rounded-2xl bg-[#F8FAFC] border border-[#252525]/10 space-y-4 shadow-xs">
                <span class="text-xs font-bold uppercase tracking-widest text-[#E4000F] block">OUR MISSION</span>
                <p class="text-[#252525] text-sm md:text-base leading-relaxed">
                    {{ $settings['about_mission'] ?? 'To manufacture products that bring high utility and value to our customers in pursuit of nutritious and wholesome Indian cooking. To always innovate and develop while holding onto the roots.' }}
                </p>
                <div class="pt-2 flex flex-wrap items-center gap-4 text-xs text-[#52525B] font-medium">
                    <span>✓ {{ !empty($settings['isi_number']) ? 'ISI Certified (' . $settings['isi_number'] . ')' : 'ISI Certified' }}</span>
                    <span>•</span>
                    <span>✓ Food-Grade SS304 &amp; Alloys</span>
                    <span>•</span>
                    <span>✓ 5-Year Replacement Warranty</span>
                </div>
            </div>
        </div>
    </section>
    @endif

    <!-- 8. CONNECT WITH BRIGHT (Contact, Free Express Shipping Notice & Bulk Enquiry CTA) -->
    <section id="connect-with-bright" class="w-full py-10 px-3 sm:px-4 md:px-5 bg-white border-t border-[#252525]/10">
        <div class="w-full max-w-[1320px] mx-auto p-6 md:p-8 rounded-2xl bg-[#F8FAFC] border border-[#252525]/10 shadow-xs flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
            <div class="space-y-2 max-w-2xl">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="text-xs font-bold uppercase tracking-widest text-[#CA8A04]">Connect with Bright</span>
                    <span class="text-slate-300">•</span>
                    <span class="text-xs font-semibold text-[#1F2937]">{{ $settings['announcement'] ?? 'Free Express Shipping Across India on Orders Above ₹999 | 5-Year Replacement Warranty' }}</span>
                </div>
                <h2 class="text-title-md sm:text-title-lg text-[#252525]">Product Enquiries, Dealerships &amp; Bulk Specifications</h2>
                <p class="text-sm text-[#52525B] leading-relaxed">Explore detailed technical specifications, corporate gifting packs, or retail distribution support with our Mumbai engineering &amp; support desk.</p>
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
                    {{ $settings['why_title'] ?? 'WHY TRI-PLY REPLACES TRADITIONAL NON-STICK PANS' }}
                </h2>
                <p class="text-sm md:text-base text-[#4C5462] leading-relaxed">
                    {{ $settings['why_desc_1'] ?? 'Conventional non-stick pans utilize thin synthetic sprays that scratch and degrade at high temperatures. Bright Home Appliances Tri-Ply bonds surgical 304 stainless steel with a high-conductivity aluminium core under extreme hydraulic pressure.' }}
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
