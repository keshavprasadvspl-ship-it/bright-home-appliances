@extends('layouts.app')

@section('title', $product['name'] . ' — ' . ($settings['site_name'] ?? 'Bright Home Appliances'))
@section('meta_desc', $product['description'] ?? $product['subtitle'] ?? '')

@section('content')
<div class="w-full max-w-[1600px] mx-auto px-3 sm:px-4 md:px-5 py-6 md:py-8">
    
    <!-- Breadcrumb -->
    <nav class="flex items-center gap-2 text-xs text-[#6E685F] uppercase font-khand tracking-wider mb-6">
        <a href="{{ route('home') }}" class="hover:text-[#1A1715]">Home</a>
        <span>/</span>
        <a href="{{ route('catalog') }}" class="hover:text-[#1A1715]">Products</a>
        <span>/</span>
        <a href="{{ route('catalog', ['category' => $product['category'] ?? 'all']) }}" class="hover:text-[#1A1715]">{{ $product['category_name'] ?? 'Cookware' }}</a>
        <span>/</span>
        <span class="text-[#1A1715] font-bold">{{ $product['name'] }}</span>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-start">
        
        @php
            $galleryImages = !empty($product['images']) && is_array($product['images']) ? $product['images'] : (!empty($product['image']) ? [$product['image']] : ['/images/bright_kadai.jpg']);
        @endphp

        <!-- Left: Product Image & Gallery -->
        <div class="lg:col-span-7 space-y-4">
            
            <!-- Photography & 3D Interactive View Switcher Bar -->
            <div class="flex flex-wrap items-center justify-between gap-3 pb-1">
                <div class="inline-flex p-1.5 rounded-2xl bg-[#EFECE0] border border-[#1A1715]/10 text-xs font-heading uppercase tracking-wider font-bold shadow-xs">
                    <button type="button" id="toggle-photo-view" class="px-4 py-2 rounded-xl text-white shadow-md transition-all cursor-pointer flex items-center gap-2" style="background-color: var(--primary-color);">
                        <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <span>Photo Gallery ({{ count($galleryImages) }})</span>
                    </button>
                    <button type="button" id="toggle-3d-view" class="px-4 py-2 rounded-xl text-[#1A1715] hover:bg-white/80 transition-all cursor-pointer flex items-center gap-2 font-bold">
                        <span class="relative flex size-2.5">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full size-2.5 bg-[#ED1C24]"></span>
                        </span>
                        <span>✨ 3D Interactive Model (360°)</span>
                    </button>
                </div>
                <span class="text-xs font-mono text-[#6E685F] hidden sm:inline-flex items-center gap-1.5 bg-white/70 px-3 py-1 rounded-full border border-black/5">
                    <span class="size-2 rounded-full bg-emerald-500"></span>
                    <span>WebGL 360° Studio Ready</span>
                </span>
            </div>

            <!-- View 1: Main Photo Container -->
            <div id="product-photo-container" class="relative w-full aspect-square rounded-3xl overflow-hidden bg-[#EFECE0] border-2 border-[#1A1715]/15 shadow-xl p-4 sm:p-8 flex items-center justify-center group">
                <img id="main-product-img" src="{{ asset($galleryImages[0]) }}" alt="{{ $product['name'] }}" class="size-full object-contain rounded-2xl shadow-lg transition-transform duration-500 group-hover:scale-102">
                
                <div class="absolute top-6 left-6 flex flex-col gap-2 z-10 pointer-events-none">
                    <span class="px-3.5 py-1.5 rounded-lg text-white font-heading text-xs uppercase tracking-wider font-bold shadow-md" style="background-color: var(--primary-color);">
                        {{ $product['badge'] ?? 'Authentic Bright Quality' }}
                    </span>
                    @if (!empty($product['accent_tag']))
                        <span class="px-3 py-1 rounded-lg bg-white/95 backdrop-blur-xs text-[#1A1715] font-bold text-xs border border-black/10 shadow-xs">
                            {{ $product['accent_tag'] }}
                        </span>
                    @endif
                </div>

                <!-- Floating 3D Badge Button (Unmissable click-to-view 3D) -->
                <button type="button" id="floating-3d-btn" class="absolute bottom-5 right-5 z-20 px-4 py-2.5 rounded-2xl bg-[#1A1715]/90 hover:bg-[#ED1C24] text-white text-xs font-heading uppercase tracking-wider font-bold shadow-2xl flex items-center gap-2.5 backdrop-blur-md transition-all duration-300 hover:scale-105 active:scale-95 cursor-pointer border border-white/20">
                    <span class="size-2.5 rounded-full bg-emerald-400 animate-ping"></span>
                    <span>View in 3D Cutaway (360°)</span>
                    <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </button>
            </div>

            <!-- Multiple Images Thumbnail Strip -->
            @if(count($galleryImages) > 1)
                <div class="space-y-2">
                    <div class="flex items-center justify-between text-xs text-slate-500 font-medium">
                        <span>Click to view photos ({{ count($galleryImages) }} angles available)</span>
                        <span class="text-[11px] text-slate-400">High-Resolution Gallery</span>
                    </div>
                    <div class="flex items-center gap-3 overflow-x-auto pb-2 scrollbar-thin">
                        @foreach($galleryImages as $index => $img)
                            <button type="button" data-gallery-thumb="{{ asset($img) }}" class="gallery-thumb-btn size-18 sm:size-20 rounded-2xl overflow-hidden bg-white border-2 p-1 transition-all duration-200 cursor-pointer shrink-0 shadow-xs hover:border-[#ED1C24] {{ $index === 0 ? 'border-[#ED1C24] ring-2 ring-red-400/50 scale-102' : 'border-slate-200 opacity-80 hover:opacity-100' }}">
                                <img src="{{ asset($img) }}" alt="{{ $product['name'] }} photo {{ $index + 1 }}" class="size-full object-cover rounded-xl">
                            </button>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- View 2: Interactive 3D WebGL Cutaway Stage -->
            <div id="product-3d-container" class="hidden relative w-full aspect-square rounded-3xl overflow-hidden bg-[#0D0B0A] border-2 shadow-2xl flex-col justify-between p-4" style="border-color: var(--primary-color);">
                
                <!-- 3D Stage Top Toolbar -->
                <div class="flex flex-wrap items-center justify-between z-10 text-xs text-[#F7F5EE]/90 px-2 pt-1 font-mono gap-2">
                    <span class="flex items-center gap-1.5 bg-black/60 backdrop-blur-md px-3 py-1 rounded-full border border-white/10">
                        <span class="size-2 rounded-full bg-emerald-400 animate-ping"></span>
                        <span>Drag to Rotate 360° • Scroll to Zoom</span>
                    </span>
                    <button type="button" id="3d-back-to-photo" class="px-3 py-1 rounded-lg bg-white/20 hover:bg-[#ED1C24] text-white font-heading font-bold text-xs uppercase tracking-wider transition-colors cursor-pointer flex items-center gap-1">
                        <span>✕ Back to Photos</span>
                    </button>
                </div>

                <!-- Three.js Canvas Injection Stage -->
                <div id="product-3d-stage" data-product-3d-key="{{ $product['model_key'] ?? ($product['category'] === 'tawa' ? 'tawa' : ($product['category'] === 'cooker' ? 'cooker' : 'kadhai')) }}" class="size-full flex-1 cursor-grab active:cursor-grabbing min-h-[300px]">
                    <!-- WebGL Canvas injected here by Three.js -->
                </div>

                <!-- 3D Mode Selector Toolbar (Cutaway, Exploded, Full, Thermal) -->
                <div class="z-10 bg-[#1A1715]/95 backdrop-blur-md p-2.5 sm:p-3 rounded-2xl border border-white/10 flex flex-wrap items-center justify-between gap-2">
                    <div class="flex items-center gap-1.5 text-[11px] font-heading uppercase font-semibold">
                        <span class="text-slate-400 mr-1 hidden sm:inline">Inspection Mode:</span>
                        <button type="button" data-detail-3d-mode="cutaway" class="detail-mode-btn px-2.5 py-1 rounded-lg bg-[#ED1C24] text-white font-bold transition-all shadow-xs cursor-pointer">
                            Cutaway Core
                        </button>
                        <button type="button" data-detail-3d-mode="exploded" class="detail-mode-btn px-2.5 py-1 rounded-lg bg-white/10 hover:bg-white/20 text-slate-200 transition-all cursor-pointer">
                            Exploded Layers
                        </button>
                        <button type="button" data-detail-3d-mode="full" class="detail-mode-btn px-2.5 py-1 rounded-lg bg-white/10 hover:bg-white/20 text-slate-200 transition-all cursor-pointer">
                            Full Product
                        </button>
                        <button type="button" data-detail-3d-mode="thermal" class="detail-mode-btn px-2.5 py-1 rounded-lg bg-white/10 hover:bg-white/20 text-slate-200 transition-all cursor-pointer">
                            Thermal Core
                        </button>
                    </div>
                    <span class="text-[11px] font-bold text-emerald-400 hidden sm:inline">100% Food Grade 304</span>
                </div>
            </div>

            <!-- Technical Specification Highlights -->
            <div class="grid grid-cols-3 gap-3 sm:gap-4 pt-1">
                <div class="p-3.5 sm:p-4 rounded-2xl bg-[#EFECE0] border border-[#1A1715]/10 text-center">
                    <span class="text-[11px] font-mono uppercase text-[#6E685F] block">Gauge Thickness</span>
                    <span class="font-heading text-lg sm:text-xl font-bold text-[#1A1715]">{{ $product['thickness'] ?? '2.5 mm' }}</span>
                </div>
                <div class="p-3.5 sm:p-4 rounded-2xl bg-[#EFECE0] border border-[#1A1715]/10 text-center">
                    <span class="text-[11px] font-mono uppercase text-[#6E685F] block">Net Weight</span>
                    <span class="font-heading text-lg sm:text-xl font-bold text-[#1A1715]">{{ $product['weight'] ?? '1.2 kg' }}</span>
                </div>
                <div class="p-3.5 sm:p-4 rounded-2xl bg-[#EFECE0] border border-[#1A1715]/10 text-center">
                    <span class="text-[11px] font-mono uppercase text-[#6E685F] block">Compatibility</span>
                    <span class="font-heading text-sm sm:text-base font-bold text-[#1A1715] leading-tight">Induction & Gas</span>
                </div>
            </div>
        </div>

        <!-- Right: Purchasing Details -->
        <div class="lg:col-span-5 space-y-6">
            <div>
                <span class="text-xs font-khand uppercase tracking-widest font-bold block mb-1" style="color: var(--primary-color);">
                    {{ $product['category_name'] ?? 'Cookware' }} • In Stock & Ready to Dispatch
                </span>
                <h1 class="text-title-md text-[#1A1715]">{{ $product['name'] }}</h1>
                <p class="text-sm text-[#6E685F] mt-2 leading-relaxed">{{ $product['subtitle'] ?? '' }}</p>

                <!-- Reviews rating badge -->
                <div class="flex items-center gap-2 mt-3">
                    <div class="flex text-amber-500">
                        @for ($i = 0; $i < 5; $i++)
                            <svg class="size-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        @endfor
                    </div>
                    <span class="text-xs font-bold text-[#1A1715]">{{ $product['rating'] ?? 4.9 }}</span>
                    <span class="text-xs text-[#6E685F]">({{ $product['reviews_count'] ?? 150 }} verified kitchen reviews)</span>
                </div>
            </div>

            <!-- Price & Offers -->
            <div class="p-5 rounded-2xl bg-[#EFECE0] border border-[#1A1715]/10 flex items-center justify-between">
                <div>
                    <div class="flex items-baseline gap-3">
                        <span class="font-khand text-4xl font-bold text-[#1A1715]">₹{{ number_format($product['price'] ?? 0) }}</span>
                        @if (!empty($product['original_price']))
                            <span class="font-khand text-xl text-[#6E685F] line-through">₹{{ number_format($product['original_price']) }}</span>
                            <span class="px-2 py-0.5 rounded bg-emerald-700 text-white font-bold text-xs uppercase font-khand">
                                Save ₹{{ number_format($product['original_price'] - $product['price']) }}
                            </span>
                        @endif
                    </div>
                    <p class="text-xs text-[#6E685F] mt-1">Inclusive of all taxes. Free doorstep shipping across India.</p>
                </div>
            </div>

            <!-- Description -->
            <div class="text-sm text-[#1A1715]/85 leading-relaxed bg-white p-5 rounded-2xl border border-[#1A1715]/10">
                <p>{{ $product['description'] ?? '' }}</p>
            </div>

            <!-- Quantity & Actions -->
            <div class="space-y-3 pt-1">
                <div class="flex items-center gap-4">
                    <div class="flex items-center border border-[#1A1715]/20 rounded-xl bg-white px-2 py-1">
                        <button type="button" onclick="decrementQty({{ $product['id'] }})" class="px-3 py-1 text-base font-bold text-[#1A1715] hover:bg-[#EFECE0] rounded-lg cursor-pointer">−</button>
                        <input type="number" id="product-qty-{{ $product['id'] }}" data-product-qty="{{ $product['id'] }}" value="1" min="1" max="10" class="w-12 text-center font-khand text-lg font-bold bg-transparent focus:outline-none">
                        <button type="button" onclick="incrementQty({{ $product['id'] }})" class="px-3 py-1 text-base font-bold text-[#1A1715] hover:bg-[#EFECE0] rounded-lg cursor-pointer">+</button>
                    </div>

                    <button type="button" data-add-to-cart data-product-id="{{ $product['id'] }}" class="flex-1 py-4 text-white font-khand text-xl uppercase tracking-wider font-bold rounded-xl transition-all cursor-pointer shadow-lg active:scale-98 flex items-center justify-center gap-2 hover:opacity-90" style="background-color: var(--primary-color);">
                        <svg class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                        <span>Add To Cart</span>
                    </button>
                </div>

                <div class="flex items-center justify-center gap-6 text-xs text-[#6E685F] pt-2">
                    <span class="flex items-center gap-1">✓ 5-Year Warranty</span>
                    <span class="flex items-center gap-1">✓ Easy 7-Day Returns</span>
                    <span class="flex items-center gap-1">✓ 100% Genuine Bright Brand</span>
                </div>
            </div>

            <!-- Benefit Checklist -->
            @if (!empty($product['benefits']) && is_array($product['benefits']))
                <div class="p-6 rounded-2xl bg-white border border-[#1A1715]/10 space-y-3">
                    <h4 class="font-khand text-lg uppercase font-bold text-[#1A1715]">Product Key Benefits:</h4>
                    <ul class="space-y-2 text-xs md:text-sm text-[#1A1715]/90">
                        @foreach ($product['benefits'] as $benefit)
                            <li class="flex items-start gap-2.5">
                                <span class="size-5 rounded-full bg-[#EFECE0] flex items-center justify-center shrink-0 mt-0.5 font-bold text-xs" style="color: var(--primary-color);">✓</span>
                                <span>{{ $benefit }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Metal Layers Breakdown -->
            @if (!empty($product['layers']) && is_array($product['layers']))
                <div class="p-6 rounded-2xl bg-white border border-[#1A1715]/10 space-y-3">
                    <h4 class="font-khand text-lg uppercase font-bold text-[#1A1715]">Metal Construction Anatomy:</h4>
                    <div class="space-y-3">
                        @foreach ($product['layers'] as $idx => $layer)
                            <div class="border-l-2 pl-3" style="border-color: var(--primary-color);">
                                <p class="text-xs font-bold uppercase font-khand text-[#1A1715]">Layer {{ $idx + 1 }}: {{ $layer['title'] ?? '' }}</p>
                                <p class="text-xs text-[#6E685F] mt-0.5">{{ $layer['desc'] ?? '' }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

        </div>

    </div>

    <!-- Related Cookware -->
    @if (count($related) > 0)
        <div class="mt-16 pt-10 border-t border-[#1A1715]/10">
            <h2 class="text-title-md text-[#1A1715] mb-6">COMPLEMENTARY COOKWARE & APPLIANCES</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4 md:gap-5">
                @foreach ($related as $rel)
                    <div class="product-showcase-card flex flex-col justify-between bg-white rounded-2xl overflow-hidden border border-[#1A1715]/10 shadow-sm hover:shadow-xl transition-all">
                        <div class="relative w-full aspect-square bg-[#EFECE0] p-4 sm:p-5 overflow-hidden flex items-center justify-center">
                            <img src="{{ asset($rel['image']) }}" alt="{{ $rel['name'] }}" class="size-full object-cover rounded-xl shadow-md">
                        </div>
                        <div class="p-4 sm:p-5">
                            <span class="text-xs uppercase font-khand tracking-widest font-bold block mb-1" style="color: var(--primary-color);">
                                {{ $rel['category_name'] ?? 'Cookware' }}
                            </span>
                            <h3 class="font-khand text-xl font-bold uppercase leading-tight text-[#1A1715]">
                                <a href="{{ route('product.show', $rel['slug']) }}" class="hover:underline">
                                    {{ $rel['name'] }}
                                </a>
                            </h3>
                            <div class="mt-4 flex items-center justify-between">
                                <span class="font-khand text-2xl font-bold text-[#1A1715]">₹{{ number_format($rel['price']) }}</span>
                                <a href="{{ route('product.show', $rel['slug']) }}" class="px-3 py-1.5 text-white text-xs font-khand uppercase font-bold rounded-lg transition-all hover:opacity-90" style="background-color: var(--primary-color);">
                                    View →
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

</div>
@endsection
