@extends('layouts.app')

@section('title', (!empty($product['meta_title']) ? $product['meta_title'] : $product['name']) . ' — ' . ($settings['brand_name'] ?? 'Bright Home Appliances'))
@section('meta_desc', !empty($product['meta_description']) ? $product['meta_description'] : ($product['description'] ?? $product['subtitle'] ?? ''))
@section('canonical', route('product.show', $product['slug']))
@section('og_type', 'product')
@section('og_image', asset($product['image'] ?? '/images/bright_kadai.jpg'))

@push('head')
@php
    $schemaVariants = !empty($product['variants']) && is_array($product['variants']) ? $product['variants'] : [];
    $firstSchemaPrice = (float) ($schemaVariants[0]['price'] ?? ($product['price'] ?? 0));
    $firstSchemaSku = $schemaVariants[0]['sku'] ?? ($product['sku'] ?? ('BHA-' . ($product['id'] ?? '1')));
    $productJsonLd = [
        '@context' => 'https://schema.org',
        '@type' => 'Product',
        'name' => $product['name'] ?? 'Bright Cookware',
        'image' => asset($product['image'] ?? '/images/bright_kadai.jpg'),
        'description' => $product['description'] ?? ($product['subtitle'] ?? ''),
        'sku' => $firstSchemaSku,
        'mpn' => $firstSchemaSku,
        'category' => $product['category_name'] ?? 'Cookware',
        'material' => $product['material'] ?? 'Food-Grade Stainless Steel / Aluminium',
        'brand' => [
            '@type' => 'Brand',
            'name' => $settings['brand_name'] ?? 'Bright Home Appliances',
        ],
        'offers' => [
            '@type' => 'Offer',
            'url' => route('product.show', $product['slug']),
            'priceCurrency' => 'INR',
            'price' => $firstSchemaPrice,
            'availability' => ($product['in_stock'] ?? true) ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock',
        ],
        'aggregateRating' => [
            '@type' => 'AggregateRating',
            'ratingValue' => (string) ($product['rating'] ?? 4.9),
            'reviewCount' => (int) ($product['reviews_count'] ?? 150),
        ],
    ];
    $breadcrumbProductLd = [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => route('home')],
            ['@type' => 'ListItem', 'position' => 2, 'name' => $product['category_name'] ?? 'Cookware', 'item' => route('catalog', ['category' => $product['category'] ?? 'all'])],
            ['@type' => 'ListItem', 'position' => 3, 'name' => $product['name'] ?? 'Product', 'item' => route('product.show', $product['slug'])],
        ],
    ];
@endphp
<script type="application/ld+json">{!! json_encode($productJsonLd, JSON_UNESCAPED_SLASHES) !!}</script>
<script type="application/ld+json">{!! json_encode($breadcrumbProductLd, JSON_UNESCAPED_SLASHES) !!}</script>
@endpush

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

        <!-- Left: Product Image Gallery & Specs -->
        <div class="lg:col-span-7 space-y-3.5">

            <!-- Gallery Wrapper: Left Vertical Supporting Thumbnails + Main Stage -->
            <div class="flex flex-col sm:flex-row gap-3 items-stretch">
                @if(count($galleryImages) > 0)
                    <div class="order-2 sm:order-1 flex flex-row sm:flex-col gap-2 sm:w-18 shrink-0 overflow-x-auto sm:overflow-y-auto sm:max-h-[360px] pb-1 sm:pb-0 scrollbar-thin" aria-label="Product supporting images">
                        @foreach($galleryImages as $index => $img)
                            <button type="button" data-gallery-thumb="{{ asset($img) }}" title="View image {{ $index + 1 }}" class="gallery-thumb-btn size-14 sm:size-16 rounded-xl overflow-hidden bg-white border-2 p-1 transition-all duration-200 cursor-pointer shrink-0 shadow-xs hover:border-[#ED1C24] {{ $index === 0 ? 'border-[#ED1C24] ring-2 ring-red-400/50' : 'border-slate-200 opacity-80 hover:opacity-100' }}">
                                <img src="{{ asset($img) }}" alt="{{ $product['name'] }} view {{ $index + 1 }}" loading="lazy" decoding="async" class="size-full object-cover rounded-lg">
                            </button>
                        @endforeach
                    </div>
                @endif

                <div class="order-1 sm:order-2 flex-1 min-w-0">
                    <!-- Main Photo Container with Interactive Hover Magnifier Zoom -->
                    <div id="product-photo-container" class="relative w-full aspect-[4/3] max-h-[360px] rounded-2xl overflow-hidden bg-[#EFECE0] border-2 border-[#1A1715]/15 shadow-lg p-3 sm:p-4 flex items-center justify-center group cursor-zoom-in">
                        <img id="main-product-img" src="{{ asset($defaultVariant['image'] ?? $galleryImages[0]) }}" alt="{{ $product['name'] }}" class="size-full object-contain rounded-xl transition-transform duration-150 ease-out will-change-transform select-none">

                        <div class="absolute top-4 left-4 flex flex-col gap-1.5 z-10 pointer-events-none items-start">
                            @if(!empty($product['series']))
                                <span class="px-2.5 py-0.5 rounded-lg bg-[#1A1715]/90 text-[#FFB900] font-heading text-[11px] uppercase tracking-wider font-bold shadow-md">
                                    {{ $product['series'] }}
                                </span>
                            @endif
                            <span class="px-3 py-0.5 rounded-lg text-white font-heading text-[11px] uppercase tracking-wider font-bold shadow-md" style="background-color: var(--primary-color);">
                                {{ $product['badge'] ?? 'Authentic Bright Quality' }}
                            </span>
                        </div>

                        @if(!empty($product['iso_certified']))
                            <div class="absolute top-4 right-4 z-10 px-2.5 py-1 rounded-xl bg-emerald-700/95 text-white text-[10px] font-bold uppercase tracking-wider shadow-md pointer-events-none">
                                ✓ {{ !empty($settings['isi_number']) ? 'ISI ' . $settings['isi_number'] : 'ISI Certified' }}
                            </div>
                        @endif

                        <span class="hidden sm:inline-flex items-center gap-1.5 absolute bottom-4 left-4 z-10 px-2.5 py-1 rounded-full bg-black/60 text-white text-[10px] font-semibold backdrop-blur-xs pointer-events-none">
                            🔍 Hover to Zoom
                        </span>
                    </div>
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
                        <span class="font-bold text-emerald-700">{{ !empty($product['iso_certified']) ? (!empty($settings['isi_number']) ? 'ISI Certified (' . $settings['isi_number'] . ')' : 'ISI Certified') : 'Bright Quality Tested' }}</span>
                    </div>
                    @if(!empty($product['specs']) && is_array($product['specs']))
                        @foreach($product['specs'] as $specKey => $specVal)
                            @if(!empty($specVal) && stripos((string) $specKey, 'MRP') === false)
                                <div class="flex justify-between py-2 border-b border-black/10 gap-3">
                                    <span class="text-[#6E685F]">{{ $specKey }}</span>
                                    <span class="font-bold text-[#1A1715] text-right">{{ $specVal }}</span>
                                </div>
                            @endif
                        @endforeach
                    @endif
                </div>
            </div>
        </div>

        <!-- Right: Size Selection, Pricing & Instant Purchase Controls (Above the Fold) -->
        <div class="lg:col-span-5 space-y-3">
            <div>
                <div class="flex flex-wrap items-center gap-1.5 mb-1">
                    <span class="text-[11px] font-khand uppercase tracking-widest font-bold" style="color: var(--primary-color);">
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
                <p class="text-sm text-[#52525B] mt-1.5 leading-relaxed">{{ $product['subtitle'] ?? '' }}</p>

                <!-- Rating, SKU & Compact Certifications -->
                <div class="flex flex-wrap items-center justify-between gap-2 mt-2">
                    <div class="flex items-center gap-1.5">
                        <div class="flex text-amber-500">
                            @for ($i = 0; $i < 5; $i++)
                                <svg class="size-3.5 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            @endfor
                        </div>
                        <span class="text-xs font-bold text-[#1A1715]">{{ $product['rating'] ?? 4.9 }}</span>
                        <span class="text-[11px] text-[#6E685F]">({{ $product['reviews_count'] ?? 150 }})</span>
                    </div>
                    <span class="text-[11px] font-mono text-[#6E685F]">SKU: <strong id="detail-sku" class="text-[#1A1715]">{{ $defaultVariant['sku'] ?? $product['sku'] ?? '' }}</strong></span>
                </div>

                @if(!empty($certifications))
                    <div class="flex flex-wrap gap-1 mt-2">
                        @foreach($certifications as $cert)
                            <span class="px-2 py-0.5 rounded-md bg-emerald-500/10 border border-emerald-500/25 text-emerald-800 text-[10px] font-bold">
                                ✓ {{ $cert }}
                            </span>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Price & Offers -->
                <div class="p-3.5 rounded-xl bg-[#EFECE0] border border-[#1A1715]/10">
                    <div class="flex flex-wrap items-baseline justify-between gap-2">
                        <div class="flex flex-wrap items-baseline gap-2.5">
                            <span id="detail-price" class="font-khand text-2xl sm:text-3xl font-bold text-[#1A1715]">₹{{ number_format($defaultVariant['price'] ?? $product['price'] ?? 0) }}</span>
                            @php
                                $orig = (float) ($defaultVariant['original_price'] ?? $product['original_price'] ?? 0);
                                $curr = (float) ($defaultVariant['price'] ?? $product['price'] ?? 0);
                            @endphp
                            <span id="detail-original-price" class="font-khand text-base text-[#6E685F] line-through {{ $orig > $curr ? '' : 'hidden' }}">₹{{ number_format($orig) }}</span>
                            <span id="detail-savings" class="px-2 py-0.5 rounded bg-emerald-700 text-white font-bold text-[10px] uppercase font-khand {{ $orig > $curr ? '' : 'hidden' }}">
                                MRP Diff ₹{{ number_format(max(0, $orig - $curr)) }}
                            </span>
                        </div>
                        <span class="text-[11px] font-semibold text-[#6E685F]">Recommended MRP</span>
                    </div>
                    @php
                        $productGstRate = rtrim(rtrim(number_format((float) ($product['gst_rate'] ?? ($settings['gst_default_rate'] ?? 12)), 2), '0'), '.');
                        $isExclusiveGst = ($settings['gst_mode'] ?? 'inclusive') === 'exclusive';
                    @endphp
                    <p class="text-[11.5px] text-[#6E685F] mt-1">
                        {{ $isExclusiveGst ? ('+ ' . $productGstRate . '% GST applicable') : ('Inclusive of ' . $productGstRate . '% GST') }}. Free Express delivery info available at enquiry.
                    </p>
                </div>

            <!-- Size / Variant Selector -->
            <div class="p-3.5 rounded-xl bg-white border border-[#1A1715]/10 space-y-2">
                <div class="flex items-center justify-between">
                    <span class="text-[11px] font-heading font-bold uppercase tracking-wider text-[#1A1715]">
                        Select Available Size ({{ count($variants) }})
                    </span>
                    <span id="selected-size-label" class="text-xs font-bold text-[#ED1C24]">{{ $defaultVariant['size'] }}</span>
                </div>

                <div class="flex flex-wrap gap-1.5" id="variant-selector-group">
                    @foreach($variants as $vIdx => $v)
                        <button
                            type="button"
                            class="variant-size-btn px-3 py-1.5 rounded-lg border text-xs font-bold transition-all cursor-pointer {{ $vIdx === 0 ? 'bg-[#ED1C24] text-white border-[#ED1C24] shadow-sm' : 'bg-[#EFECE0] text-[#1A1715] border-black/10 hover:border-[#ED1C24]' }}"
                            data-variant='@json($v)'
                        >
                            <span>{{ $v['size'] }}</span>
                            <span class="opacity-80 ml-1 font-normal">• ₹{{ number_format($v['price'] ?? $curr) }}</span>
                        </button>
                    @endforeach
                </div>
            </div>

            <!-- Quantity, Add to Cart & Buy Now (Immediately visible above the fold) -->
            <div class="space-y-2">
                <div class="flex flex-wrap sm:flex-nowrap items-center gap-2.5">
                    <div class="flex items-center border border-[#1A1715]/20 rounded-xl bg-white px-1.5 py-1 shrink-0">
                        <button type="button" onclick="decrementQty({{ $product['id'] }})" class="px-2 py-0.5 text-base font-bold text-[#1A1715] hover:bg-[#EFECE0] rounded-lg cursor-pointer">−</button>
                        <input type="number" id="product-qty-{{ $product['id'] }}" data-product-qty="{{ $product['id'] }}" value="1" min="1" max="10" class="w-9 text-center font-khand text-base font-bold bg-transparent focus:outline-none">
                        <button type="button" onclick="incrementQty({{ $product['id'] }})" class="px-2 py-0.5 text-base font-bold text-[#1A1715] hover:bg-[#EFECE0] rounded-lg cursor-pointer">+</button>
                    </div>

                    <button
                        type="button"
                        id="detail-add-to-cart-btn"
                        data-add-to-cart
                        data-product-id="{{ $product['id'] }}"
                        data-selected-variant-id="{{ $defaultVariant['id'] }}"
                        data-selected-size="{{ $defaultVariant['size'] }}"
                        class="flex-1 min-h-[44px] py-2.5 px-3 text-white font-heading text-sm sm:text-base uppercase tracking-wider font-bold rounded-lg transition-all cursor-pointer shadow-sm active:scale-98 flex items-center justify-center gap-1.5 hover:opacity-90"
                        style="background-color: var(--primary-color);"
                    >
                        <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                        <span>Add To Cart</span>
                    </button>

                    <button
                        type="button"
                        id="detail-buy-now-btn"
                        data-add-to-cart
                        data-buy-now="1"
                        data-checkout-url="{{ route('checkout') }}"
                        data-product-id="{{ $product['id'] }}"
                        data-selected-variant-id="{{ $defaultVariant['id'] }}"
                        data-selected-size="{{ $defaultVariant['size'] }}"
                        class="flex-1 min-h-[44px] py-2.5 px-3 bg-[#252525] hover:bg-black text-white font-heading text-sm sm:text-base uppercase tracking-wider font-bold rounded-lg transition-all cursor-pointer shadow-sm active:scale-98 flex items-center justify-center gap-1.5"
                    >
                        <span>⚡ Buy Now</span>
                    </button>
                </div>

                <div class="flex flex-wrap items-center justify-center gap-4 text-[11px] text-[#6E685F] pt-0.5">
                    <span class="flex items-center gap-1">✓ {{ $settings['warranty_years'] ?? 5 }}-Year Warranty</span>
                    <span class="flex items-center gap-1">✓ Easy 7-Day Returns</span>
                    <span class="flex items-center gap-1">✓ Genuine Bright Brand</span>
                </div>
            </div>

            <!-- Description -->
            <div class="text-sm text-[#1A1715]/90 leading-relaxed bg-white p-4 sm:p-5 rounded-xl border border-[#1A1715]/10">
                <p>{{ $product['description'] ?? '' }}</p>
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
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3">
                @foreach(array_slice($seriesAlternatives, 0, 5) as $alt)
                    @include('partials.product-card', ['product' => $alt, 'compact' => true])
                @endforeach
            </div>
        </div>
    @endif

    <!-- Complementary Cookware -->
    @if (count($related) > 0)
        <div class="mt-10 pt-8 border-t border-[#1A1715]/10">
            <h2 class="text-title-md text-[#1A1715] mb-4">COMPLEMENTARY COOKWARE & APPLIANCES</h2>
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3">
                @foreach (array_slice($related, 0, 5) as $rel)
                    @include('partials.product-card', ['product' => $rel, 'compact' => true])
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
    const buyBtn = document.getElementById('detail-buy-now-btn');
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
            if (buyBtn) {
                buyBtn.setAttribute('data-selected-variant-id', v.id || '');
                buyBtn.setAttribute('data-selected-size', v.size || '');
                buyBtn.disabled = (v.in_stock === false);
            }
        });
    });
});
</script>
@endsection
