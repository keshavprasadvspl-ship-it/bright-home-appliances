@extends('layouts.app')

@section('title', $product['name'] . ' — ' . ($settings['brand_name'] ?? 'Bright Home Appliances'))
@section('meta_desc', $product['description'] ?? $product['subtitle'] ?? '')

@section('content')
@php
    $galleryImages = !empty($product['images']) && is_array($product['images'])
        ? $product['images']
        : (!empty($product['image']) ? [$product['image']] : ['/images/bright_kadai.jpg']);
    $variants = !empty($product['variants']) && is_array($product['variants']) ? $product['variants'] : [[
        'id' => ($product['sku'] ?? 'BHA-' . $product['id']) . '-V1',
        'size' => $product['diameter'] ?? 'Standard',
        'sku' => $product['sku'] ?? ('BHA-' . $product['id']),
        'price' => $product['price'] ?? 0,
        'original_price' => $product['original_price'] ?? 0,
        'weight' => $product['weight'] ?? '1.2 kg',
        'thickness' => $product['thickness'] ?? '2.5 mm',
        'image' => $galleryImages[0],
        'in_stock' => $product['in_stock'] ?? true,
    ]];
    $defaultVariant = $variants[0];
    $certifications = $product['certifications'] ?? [];
    $coating = $product['coating_details'] ?? null;
@endphp

<div class="w-full max-w-[1600px] mx-auto px-3 sm:px-4 md:px-5 py-4 md:py-5">

    <!-- Breadcrumb -->
    <nav class="flex flex-wrap items-center gap-2 text-xs text-[#6E685F] uppercase font-khand tracking-wider mb-3.5">
        <a href="{{ route('home') }}" class="hover:text-[#ED1C24]">Home</a>
        <span>/</span>
        <a href="{{ route('catalog') }}" class="hover:text-[#ED1C24]">Products</a>
        <span>/</span>
        <a href="{{ route('catalog', ['category' => $product['category'] ?? 'all']) }}" class="hover:text-[#ED1C24]">{{ $product['category_name'] ?? 'Cookware' }}</a>
        @if(!empty($product['series']))
            <span>/</span>
            <a href="{{ route('catalog', ['category' => $product['category'] ?? 'all', 'series' => $product['series']]) }}" class="hover:text-[#ED1C24]">{{ $product['series'] }}</a>
        @endif
        <span>/</span>
        <span class="text-[#1A1715] font-bold">{{ $product['name'] }}</span>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-start">

        <!-- Left: Product Image Gallery, 3D Studio & Specs -->
        <div class="lg:col-span-7 space-y-5">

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
            <div id="product-photo-container" class="relative w-full aspect-[4/3] max-h-[420px] rounded-2xl overflow-hidden bg-[#EFECE0] border-2 border-[#1A1715]/15 shadow-lg p-3 sm:p-5 flex items-center justify-center group">
                <img id="main-product-img" src="{{ asset($defaultVariant['image'] ?? $galleryImages[0]) }}" alt="{{ $product['name'] }}" class="size-full object-contain rounded-2xl shadow-lg transition-transform duration-500 group-hover:scale-102">

                <div class="absolute top-5 left-5 flex flex-col gap-1.5 z-10 pointer-events-none items-start">
                    @if(!empty($product['series']))
                        <span class="px-3 py-1 rounded-lg bg-[#1A1715]/90 text-[#FFB900] font-heading text-xs uppercase tracking-wider font-bold shadow-md">
                            {{ $product['series'] }}
                        </span>
                    @endif
                    <span class="px-3.5 py-1 rounded-lg text-white font-heading text-xs uppercase tracking-wider font-bold shadow-md" style="background-color: var(--primary-color);">
                        {{ $product['badge'] ?? 'Authentic Bright Quality' }}
                    </span>
                </div>

                @if(!empty($product['iso_certified']))
                    <div class="absolute top-5 right-5 z-10 px-3 py-1.5 rounded-xl bg-emerald-700/95 text-white text-[11px] font-bold uppercase tracking-wider shadow-md">
                        ✓ ISO 9001:2015
                    </div>
                @endif

                <button type="button" id="floating-3d-btn" class="absolute bottom-5 right-5 z-20 px-4 py-2.5 rounded-2xl bg-[#1A1715]/90 hover:bg-[#ED1C24] text-white text-xs font-heading uppercase tracking-wider font-bold shadow-2xl flex items-center gap-2.5 backdrop-blur-md transition-all duration-300 hover:scale-105 active:scale-95 cursor-pointer border border-white/20">
                    <span class="size-2.5 rounded-full bg-emerald-400 animate-ping"></span>
                    <span>View in 3D Cutaway (360°)</span>
                </button>
            </div>

            <!-- Multiple Images Thumbnail Strip -->
            @if(count($galleryImages) > 1)
                <div class="space-y-2">
                    <div class="flex items-center justify-between text-xs text-slate-500 font-medium">
                        <span>Click to view photos ({{ count($galleryImages) }} angles available)</span>
                        <span class="text-[11px] text-slate-400">Multi-Angle Gallery</span>
                    </div>
                    <div class="flex items-center gap-3 overflow-x-auto pb-2 scrollbar-thin">
                        @foreach($galleryImages as $index => $img)
                            <button type="button" data-gallery-thumb="{{ asset($img) }}" class="gallery-thumb-btn size-18 sm:size-20 rounded-2xl overflow-hidden bg-white border-2 p-1 transition-all duration-200 cursor-pointer shrink-0 shadow-xs hover:border-[#ED1C24] {{ $index === 0 ? 'border-[#ED1C24] ring-2 ring-red-400/50 scale-102' : 'border-slate-200 opacity-80 hover:opacity-100' }}">
                                <img src="{{ asset($img) }}" alt="{{ $product['name'] }} angle {{ $index + 1 }}" class="size-full object-cover rounded-xl">
                            </button>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- View 2: Interactive 3D WebGL Cutaway Stage -->
            <div id="product-3d-container" class="hidden relative w-full aspect-[4/3] max-h-[420px] rounded-2xl overflow-hidden bg-[#0D0B0A] border-2 shadow-xl flex-col justify-between p-3 sm:p-4" style="border-color: var(--primary-color);">
                <div class="flex flex-wrap items-center justify-between z-10 text-xs text-[#F7F5EE]/90 px-2 pt-1 font-mono gap-2">
                    <span class="flex items-center gap-1.5 bg-black/60 backdrop-blur-md px-3 py-1 rounded-full border border-white/10">
                        <span class="size-2 rounded-full bg-emerald-400 animate-ping"></span>
                        <span>Drag to Rotate 360° • Scroll to Zoom</span>
                    </span>
                    <button type="button" id="3d-back-to-photo" class="px-3 py-1 rounded-lg bg-white/20 hover:bg-[#ED1C24] text-white font-heading font-bold text-xs uppercase tracking-wider transition-colors cursor-pointer flex items-center gap-1">
                        <span>✕ Back to Photos</span>
                    </button>
                </div>

                <div id="product-3d-stage" data-product-3d-key="{{ $product['model_key'] ?? ($product['subcategory'] === 'tawa' ? 'tawa' : ($product['subcategory'] === 'cooker' ? 'cooker' : 'kadhai')) }}" class="size-full flex-1 cursor-grab active:cursor-grabbing min-h-[300px]"></div>

                <div class="z-10 bg-[#1A1715]/95 backdrop-blur-md p-2.5 sm:p-3 rounded-2xl border border-white/10 flex flex-wrap items-center justify-between gap-2">
                    <div class="flex items-center gap-1.5 text-[11px] font-heading uppercase font-semibold">
                        <span class="text-slate-400 mr-1 hidden sm:inline">Inspection Mode:</span>
                        <button type="button" data-detail-3d-mode="cutaway" class="detail-mode-btn px-2.5 py-1 rounded-lg bg-[#ED1C24] text-white font-bold transition-all shadow-xs cursor-pointer">Cutaway Core</button>
                        <button type="button" data-detail-3d-mode="exploded" class="detail-mode-btn px-2.5 py-1 rounded-lg bg-white/10 hover:bg-white/20 text-slate-200 transition-all cursor-pointer">Exploded Layers</button>
                        <button type="button" data-detail-3d-mode="full" class="detail-mode-btn px-2.5 py-1 rounded-lg bg-white/10 hover:bg-white/20 text-slate-200 transition-all cursor-pointer">Full Product</button>
                        <button type="button" data-detail-3d-mode="thermal" class="detail-mode-btn px-2.5 py-1 rounded-lg bg-white/10 hover:bg-white/20 text-slate-200 transition-all cursor-pointer">Thermal Core</button>
                    </div>
                    <span class="text-[11px] font-bold text-emerald-400 hidden sm:inline">{{ $product['category_name'] ?? 'Bright Cookware' }}</span>
                </div>
            </div>

            <!-- Dynamic Technical Specification Highlights -->
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 pt-1">
                <div class="p-3.5 rounded-2xl bg-[#EFECE0] border border-[#1A1715]/10 text-center">
                    <span class="text-[10px] font-mono uppercase text-[#6E685F] block">Selected Size</span>
                    <span id="detail-diameter" class="font-heading text-sm sm:text-base font-bold text-[#1A1715]">{{ $defaultVariant['size'] ?? $product['diameter'] ?? 'Standard' }}</span>
                </div>
                <div class="p-3.5 rounded-2xl bg-[#EFECE0] border border-[#1A1715]/10 text-center">
                    <span class="text-[10px] font-mono uppercase text-[#6E685F] block">Gauge Thickness</span>
                    <span id="detail-thickness" class="font-heading text-sm sm:text-base font-bold text-[#1A1715]">{{ $defaultVariant['thickness'] ?? $product['thickness'] ?? '2.5 mm' }}</span>
                </div>
                <div class="p-3.5 rounded-2xl bg-[#EFECE0] border border-[#1A1715]/10 text-center">
                    <span class="text-[10px] font-mono uppercase text-[#6E685F] block">Net Weight</span>
                    <span id="detail-weight" class="font-heading text-sm sm:text-base font-bold text-[#1A1715]">{{ $defaultVariant['weight'] ?? $product['weight'] ?? '1.2 kg' }}</span>
                </div>
                <div class="p-3.5 rounded-2xl bg-[#EFECE0] border border-[#1A1715]/10 text-center">
                    <span class="text-[10px] font-mono uppercase text-[#6E685F] block">Induction Ready</span>
                    <span class="font-heading text-sm sm:text-base font-bold {{ !empty($product['induction_compatible']) ? 'text-emerald-700' : 'text-[#1A1715]' }}">
                        {{ !empty($product['induction_compatible']) ? 'Yes (Gas & Ind.)' : 'Gas & Ceramic' }}
                    </span>
                </div>
            </div>

            <!-- Coating Technology Card (Shown for Non-Stick / Coated Products) -->
            @if(!empty($coating))
                <div class="p-6 rounded-3xl bg-white border border-black/10 shadow-sm space-y-3">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <span class="text-xs font-bold uppercase tracking-widest text-[#ED1C24]">Non-Stick Coating Technology</span>
                        <div class="flex items-center gap-1.5">
                            @if(!empty($coating['pfoa_free']))
                                <span class="px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-[10px] font-bold uppercase">PFOA-Free</span>
                            @endif
                            @if(!empty($coating['metal_spoon_safe']))
                                <span class="px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-800 text-[10px] font-bold uppercase">Metal Spoon Safe</span>
                            @endif
                        </div>
                    </div>
                    <h3 class="font-heading text-xl font-bold text-[#1A1715]">{{ $coating['technology'] ?? 'Multi-Layer Non-Stick System' }}</h3>
                    <p class="text-xs sm:text-sm text-[#4C5462] leading-relaxed">{{ $coating['summary'] ?? '' }}</p>
                    <div class="grid grid-cols-3 gap-2 pt-2">
                        <div class="p-2.5 rounded-xl bg-[#EFECE0] text-center">
                            <span class="text-[10px] text-[#6E685F] block uppercase">Coating Layers</span>
                            <span class="font-bold text-sm text-[#1A1715]">{{ $coating['layers_count'] ?? 3 }} Coats</span>
                        </div>
                        <div class="p-2.5 rounded-xl bg-[#EFECE0] text-center">
                            <span class="text-[10px] text-[#6E685F] block uppercase">Base Gauge</span>
                            <span class="font-bold text-sm text-[#1A1715]">{{ $product['thickness'] ?? 'Heavy' }}</span>
                        </div>
                        <div class="p-2.5 rounded-xl bg-[#EFECE0] text-center">
                            <span class="text-[10px] text-[#6E685F] block uppercase">Oil Usage</span>
                            <span class="font-bold text-sm text-[#1A1715]">Low-Oil Release</span>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Full Technical Specifications Table -->
            <div class="p-6 rounded-3xl bg-white border border-black/10 shadow-sm space-y-3">
                <h3 class="font-heading text-lg uppercase font-bold text-[#1A1715]">Complete Product Specifications</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-2 text-xs">
                    <div class="flex justify-between py-2 border-b border-black/10">
                        <span class="text-[#6E685F]">Category</span>
                        <span class="font-bold text-[#1A1715]">{{ $product['category_name'] ?? 'Cookware' }}</span>
                    </div>
                    <div class="flex justify-between py-2 border-b border-black/10">
                        <span class="text-[#6E685F]">Series</span>
                        <span class="font-bold text-[#1A1715]">{{ $product['series'] ?? 'Classic Series' }}</span>
                    </div>
                    <div class="flex justify-between py-2 border-b border-black/10">
                        <span class="text-[#6E685F]">Product Type</span>
                        <span class="font-bold text-[#1A1715]">{{ $product['product_type'] ?? 'Cookware' }}</span>
                    </div>
                    <div class="flex justify-between py-2 border-b border-black/10">
                        <span class="text-[#6E685F]">Material Construction</span>
                        <span class="font-bold text-[#1A1715] text-right">{{ $product['material'] ?? '' }}</span>
                    </div>
                    <div class="flex justify-between py-2 border-b border-black/10">
                        <span class="text-[#6E685F]">Stove Compatibility</span>
                        <span class="font-bold text-[#1A1715] text-right">{{ $product['compatibility'] ?? 'Gas & Ceramic' }}</span>
                    </div>
                    <div class="flex justify-between py-2 border-b border-black/10">
                        <span class="text-[#6E685F]">Quality Standard</span>
                        <span class="font-bold text-emerald-700">{{ !empty($product['iso_certified']) ? 'ISO 9001:2015 Certified' : 'Bright Quality Tested' }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right: Size Selection, Pricing & Purchasing Details -->
        <div class="lg:col-span-5 space-y-5">
            <div>
                <div class="flex flex-wrap items-center gap-2 mb-1.5">
                    <span class="text-xs font-khand uppercase tracking-widest font-bold" style="color: var(--primary-color);">
                        {{ $product['category_name'] ?? 'Cookware' }}
                    </span>
                    @if(!empty($product['series']))
                        <span class="px-2 py-0.5 rounded bg-[#1A1715] text-[#FFB900] text-[10px] font-bold uppercase">{{ $product['series'] }}</span>
                    @endif
                    <span id="detail-stock" class="text-[11px] font-bold {{ ($defaultVariant['in_stock'] ?? true) ? 'text-emerald-700' : 'text-rose-600' }}">
                        • {{ ($defaultVariant['in_stock'] ?? true) ? 'In Stock' : 'Out of Stock' }}
                    </span>
                </div>
                <h1 class="text-title-md text-[#1A1715]">{{ $product['name'] }}</h1>
                <p class="text-sm text-[#6E685F] mt-2 leading-relaxed">{{ $product['subtitle'] ?? '' }}</p>

                <!-- Rating & SKU -->
                <div class="flex flex-wrap items-center justify-between gap-2 mt-3">
                    <div class="flex items-center gap-2">
                        <div class="flex text-amber-500">
                            @for ($i = 0; $i < 5; $i++)
                                <svg class="size-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            @endfor
                        </div>
                        <span class="text-xs font-bold text-[#1A1715]">{{ $product['rating'] ?? 4.9 }}</span>
                        <span class="text-xs text-[#6E685F]">({{ $product['reviews_count'] ?? 150 }} reviews)</span>
                    </div>
                    <span class="text-[11px] font-mono text-[#6E685F]">SKU: <strong id="detail-sku" class="text-[#1A1715]">{{ $defaultVariant['sku'] ?? $product['sku'] ?? '' }}</strong></span>
                </div>
            </div>

            <!-- Certifications Pills -->
            @if(!empty($certifications))
                <div class="flex flex-wrap gap-1.5">
                    @foreach($certifications as $cert)
                        <span class="px-2.5 py-1 rounded-lg bg-emerald-500/10 border border-emerald-500/25 text-emerald-800 text-[11px] font-bold">
                            ✓ {{ $cert }}
                        </span>
                    @endforeach
                </div>
            @endif

            <!-- Price & Offers -->
            <div class="p-5 rounded-2xl bg-[#EFECE0] border border-[#1A1715]/10">
                <div class="flex flex-wrap items-baseline gap-3">
                    <span id="detail-price" class="font-khand text-4xl font-bold text-[#1A1715]">₹{{ number_format($defaultVariant['price'] ?? $product['price'] ?? 0) }}</span>
                    @php
                        $orig = (float) ($defaultVariant['original_price'] ?? $product['original_price'] ?? 0);
                        $curr = (float) ($defaultVariant['price'] ?? $product['price'] ?? 0);
                    @endphp
                    <span id="detail-original-price" class="font-khand text-xl text-[#6E685F] line-through {{ $orig > $curr ? '' : 'hidden' }}">₹{{ number_format($orig) }}</span>
                    <span id="detail-savings" class="px-2 py-0.5 rounded bg-emerald-700 text-white font-bold text-xs uppercase font-khand {{ $orig > $curr ? '' : 'hidden' }}">
                        Save ₹{{ number_format(max(0, $orig - $curr)) }}
                    </span>
                </div>
                <p class="text-xs text-[#6E685F] mt-1">Inclusive of all taxes. Free shipping on orders above ₹{{ $settings['free_shipping_min'] ?? 999 }}.</p>
            </div>

            <!-- Size / Variant Selector -->
            <div class="p-5 rounded-2xl bg-white border border-[#1A1715]/10 space-y-3">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-heading font-bold uppercase tracking-wider text-[#1A1715]">
                        Select Available Size ({{ count($variants) }})
                    </span>
                    <span id="selected-size-label" class="text-xs font-bold text-[#ED1C24]">{{ $defaultVariant['size'] }}</span>
                </div>

                <div class="flex flex-wrap gap-2" id="variant-selector-group">
                    @foreach($variants as $vIdx => $v)
                        <button
                            type="button"
                            class="variant-size-btn px-3.5 py-2 rounded-xl border text-xs font-bold transition-all cursor-pointer {{ $vIdx === 0 ? 'bg-[#ED1C24] text-white border-[#ED1C24] shadow-md' : 'bg-[#EFECE0] text-[#1A1715] border-black/10 hover:border-[#ED1C24]' }}"
                            data-variant='@json($v)'
                        >
                            <span>{{ $v['size'] }}</span>
                            <span class="opacity-80 ml-1 font-normal">• ₹{{ number_format($v['price'] ?? $curr) }}</span>
                        </button>
                    @endforeach
                </div>
            </div>

            <!-- Description -->
            <div class="text-sm text-[#1A1715]/85 leading-relaxed bg-white p-5 rounded-2xl border border-[#1A1715]/10">
                <p>{{ $product['description'] ?? '' }}</p>
            </div>

            <!-- Quantity & Add to Cart -->
            <div class="space-y-3 pt-1">
                <div class="flex items-center gap-4">
                    <div class="flex items-center border border-[#1A1715]/20 rounded-xl bg-white px-2 py-1">
                        <button type="button" onclick="decrementQty({{ $product['id'] }})" class="px-3 py-1 text-base font-bold text-[#1A1715] hover:bg-[#EFECE0] rounded-lg cursor-pointer">−</button>
                        <input type="number" id="product-qty-{{ $product['id'] }}" data-product-qty="{{ $product['id'] }}" value="1" min="1" max="10" class="w-12 text-center font-khand text-lg font-bold bg-transparent focus:outline-none">
                        <button type="button" onclick="incrementQty({{ $product['id'] }})" class="px-3 py-1 text-base font-bold text-[#1A1715] hover:bg-[#EFECE0] rounded-lg cursor-pointer">+</button>
                    </div>

                    <button
                        type="button"
                        id="detail-add-to-cart-btn"
                        data-add-to-cart
                        data-product-id="{{ $product['id'] }}"
                        data-selected-variant-id="{{ $defaultVariant['id'] }}"
                        data-selected-size="{{ $defaultVariant['size'] }}"
                        class="flex-1 py-4 text-white font-khand text-xl uppercase tracking-wider font-bold rounded-xl transition-all cursor-pointer shadow-lg active:scale-98 flex items-center justify-center gap-2 hover:opacity-90"
                        style="background-color: var(--primary-color);"
                    >
                        <svg class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                        <span>Add To Cart</span>
                    </button>
                </div>

                <div class="flex items-center justify-center gap-6 text-xs text-[#6E685F] pt-2">
                    <span class="flex items-center gap-1">✓ {{ $settings['warranty_years'] ?? 5 }}-Year Warranty</span>
                    <span class="flex items-center gap-1">✓ Easy 7-Day Returns</span>
                    <span class="flex items-center gap-1">✓ Genuine Bright Brand</span>
                </div>
            </div>

            <!-- Benefit Checklist -->
            @if (!empty($product['benefits']) && is_array($product['benefits']))
                <div class="p-6 rounded-2xl bg-white border border-[#1A1715]/10 space-y-3">
                    <h4 class="font-khand text-lg uppercase font-bold text-[#1A1715]">Product Key Highlights:</h4>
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

            <!-- Construction / Tri-Ply Layers Breakdown -->
            @if (!empty($product['layers']) && is_array($product['layers']))
                <div class="p-6 rounded-2xl bg-white border border-[#1A1715]/10 space-y-3">
                    <h4 class="font-khand text-lg uppercase font-bold text-[#1A1715]">
                        {{ ($product['category'] ?? '') === 'tri-ply' ? 'Tri-Ply Layer Construction:' : 'Product Construction Layers:' }}
                    </h4>
                    <div class="space-y-3">
                        @foreach ($product['layers'] as $idx => $layer)
                            <div class="border-l-3 pl-3.5 py-0.5" style="border-color: var(--primary-color);">
                                <p class="text-xs font-bold uppercase font-khand text-[#1A1715]">Layer {{ $idx + 1 }}: {{ $layer['title'] ?? '' }}</p>
                                <p class="text-xs text-[#6E685F] mt-0.5">{{ $layer['desc'] ?? '' }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- Compare Similar Cookware Across Other Series -->
    @if(!empty($seriesAlternatives) && count($seriesAlternatives) > 0)
        <div class="mt-14 pt-10 border-t border-[#1A1715]/10">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2 mb-6">
                <div>
                    <span class="text-xs font-bold uppercase tracking-widest text-[#ED1C24] block">COMPARE ACROSS SERIES</span>
                    <h2 class="text-title-md text-[#1A1715]">SAME COOKWARE IN OTHER SERIES</h2>
                </div>
                <a href="{{ route('catalog', ['category' => $product['subcategory'] ?? 'all']) }}" class="text-xs font-bold uppercase text-[#ED1C24] hover:underline">View All →</a>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 md:gap-5">
                @foreach(array_slice($seriesAlternatives, 0, 4) as $alt)
                    @include('partials.product-card', ['product' => $alt])
                @endforeach
            </div>
        </div>
    @endif

    <!-- Complementary Cookware -->
    @if (count($related) > 0)
        <div class="mt-14 pt-10 border-t border-[#1A1715]/10">
            <h2 class="text-title-md text-[#1A1715] mb-6">COMPLEMENTARY COOKWARE & APPLIANCES</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 md:gap-5">
                @foreach (array_slice($related, 0, 3) as $rel)
                    @include('partials.product-card', ['product' => $rel])
                @endforeach
            </div>
        </div>
    @endif

</div>

<script>
function incrementQty(id) {
    const input = document.getElementById('product-qty-' + id);
    if (input) input.value = Math.min(10, (parseInt(input.value, 10) || 1) + 1);
}
function decrementQty(id) {
    const input = document.getElementById('product-qty-' + id);
    if (input) input.value = Math.max(1, (parseInt(input.value, 10) || 1) - 1);
}

document.addEventListener('DOMContentLoaded', function () {
    const sizeBtns = document.querySelectorAll('.variant-size-btn');
    const addBtn = document.getElementById('detail-add-to-cart-btn');
    const priceEl = document.getElementById('detail-price');
    const origEl = document.getElementById('detail-original-price');
    const savingsEl = document.getElementById('detail-savings');
    const skuEl = document.getElementById('detail-sku');
    const sizeLabel = document.getElementById('selected-size-label');
    const diaEl = document.getElementById('detail-diameter');
    const weightEl = document.getElementById('detail-weight');
    const thickEl = document.getElementById('detail-thickness');
    const stockEl = document.getElementById('detail-stock');
    const mainImg = document.getElementById('main-product-img');

    sizeBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            let v;
            try {
                v = JSON.parse(btn.getAttribute('data-variant') || '{}');
            } catch (e) { return; }

            sizeBtns.forEach(b => {
                b.classList.remove('bg-[#ED1C24]', 'text-white', 'border-[#ED1C24]', 'shadow-md');
                b.classList.add('bg-[#EFECE0]', 'text-[#1A1715]', 'border-black/10');
            });
            btn.classList.add('bg-[#ED1C24]', 'text-white', 'border-[#ED1C24]', 'shadow-md');
            btn.classList.remove('bg-[#EFECE0]', 'text-[#1A1715]', 'border-black/10');

            const price = Number(v.price || 0);
            const orig = Number(v.original_price || 0);
            if (priceEl) priceEl.textContent = '₹' + price.toLocaleString('en-IN');
            if (origEl && savingsEl) {
                if (orig > price) {
                    origEl.textContent = '₹' + orig.toLocaleString('en-IN');
                    origEl.classList.remove('hidden');
                    savingsEl.textContent = 'Save ₹' + (orig - price).toLocaleString('en-IN');
                    savingsEl.classList.remove('hidden');
                } else {
                    origEl.classList.add('hidden');
                    savingsEl.classList.add('hidden');
                }
            }
            if (skuEl && v.sku) skuEl.textContent = v.sku;
            if (sizeLabel && v.size) sizeLabel.textContent = v.size;
            if (diaEl && v.size) diaEl.textContent = v.size;
            if (weightEl && v.weight) weightEl.textContent = v.weight;
            if (thickEl && v.thickness) thickEl.textContent = v.thickness;
            if (stockEl) {
                const inStock = v.in_stock !== false;
                stockEl.textContent = inStock ? '• In Stock' : '• Out of Stock';
                stockEl.className = 'text-[11px] font-bold ' + (inStock ? 'text-emerald-700' : 'text-rose-600');
            }
            if (mainImg && v.image) {
                mainImg.src = v.image;
            }
            if (addBtn) {
                addBtn.setAttribute('data-selected-variant-id', v.id || '');
                addBtn.setAttribute('data-selected-size', v.size || '');
                addBtn.disabled = (v.in_stock === false);
            }
        });
    });
});
</script>
@endsection
