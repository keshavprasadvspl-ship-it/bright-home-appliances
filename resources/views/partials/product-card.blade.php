@php
    $variantCount = !empty($product['variants']) && is_array($product['variants']) ? count($product['variants']) : 1;
    $isInduction = !empty($product['induction_compatible']);
    $isIso = !empty($product['iso_certified']);
@endphp
<div class="product-showcase-card flex flex-col justify-between bg-white rounded-2xl border border-black/10 overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 group">
    <!-- Top Image -->
    <div class="relative w-full aspect-square bg-[#EFECE0] p-4 sm:p-5 overflow-hidden flex items-center justify-center">
        <div class="product-card-circle-bg" style="background-color: {{ $product['accent_color'] ?? '#ED1C24' }}; opacity: 0.10;"></div>
        <a href="{{ route('product.show', $product['slug']) }}" class="relative z-10 size-full flex items-center justify-center">
            <img src="{{ asset($product['image'] ?? '/images/bright_kadai.jpg') }}" alt="{{ $product['name'] }}" loading="lazy" decoding="async" class="size-full object-contain rounded-xl transform group-hover:scale-105 transition-transform duration-500">
        </a>

        <!-- Top Left Badges -->
        <div class="absolute top-3 left-3 z-20 flex flex-col gap-1 items-start">
            @if(!empty($product['series']))
                <span class="px-2.5 py-0.5 rounded-md bg-[#1A1715]/90 text-[#FFB900] text-[10px] uppercase tracking-wider font-bold shadow-sm">
                    {{ $product['series'] }}
                </span>
            @endif
            @if(!empty($product['badge']))
                <span class="px-2.5 py-0.5 rounded-md bg-[#ED1C24] text-white text-[10px] uppercase tracking-wider font-bold shadow-sm">
                    {{ $product['badge'] }}
                </span>
            @endif
        </div>

        <!-- Top Right Quality / Induction Indicators -->
        <div class="absolute top-3 right-3 z-20 flex flex-col gap-1 items-end">
            @if($isIso)
                <span class="px-2 py-0.5 rounded-md bg-emerald-700/90 text-white text-[9px] font-bold uppercase tracking-wider shadow-xs" title="ISO 9001:2015 Certified Manufacturing">
                    ISO 9001
                </span>
            @endif
            @if($isInduction)
                <span class="px-2 py-0.5 rounded-md bg-amber-500/95 text-[#1A1715] text-[9px] font-bold uppercase tracking-wider shadow-xs" title="Induction & Gas Compatible">
                    ⚡ Induction
                </span>
            @endif
        </div>

        <!-- Bottom Left Size Count / Spec -->
        <div class="absolute bottom-2.5 left-3 z-20">
            <span class="px-2 py-0.5 rounded-full bg-white/90 text-[#1A1715] text-[10px] font-semibold border border-black/10 shadow-xs">
                {{ $variantCount > 1 ? $variantCount . ' Sizes Available' : ($product['diameter'] ?? 'Standard') }}
            </span>
        </div>

        @if(!empty($product['model_key']))
            <div class="absolute bottom-2.5 right-2.5 z-20">
                <span class="px-2 py-0.5 rounded-full bg-black/65 text-white backdrop-blur-xs text-[10px] font-mono flex items-center gap-1">
                    <span class="size-1.5 rounded-full bg-emerald-400 animate-pulse"></span> 3D
                </span>
            </div>
        @endif
    </div>

    <!-- Card Body -->
    <div class="p-4 sm:p-5 flex-1 flex flex-col justify-between bg-white">
        <div>
            <div class="flex items-center justify-between gap-2 mb-1">
                <span class="text-[11px] uppercase tracking-widest text-[#ED1C24] font-bold truncate">
                    {{ $product['category_name'] ?? ucfirst($product['category'] ?? '') }}
                </span>
                @if(!empty($product['product_type']))
                    <span class="text-[10px] font-semibold text-slate-500 shrink-0">{{ $product['product_type'] }}</span>
                @endif
            </div>
            <h3 class="font-heading text-base sm:text-lg font-bold uppercase leading-snug text-[#1A1715] line-clamp-2 min-h-[2.6rem]">
                <a href="{{ route('product.show', $product['slug']) }}" class="hover:text-[#ED1C24] transition-colors">
                    {{ $product['name'] }}
                </a>
            </h3>
            <p class="text-xs text-[#4C5462] mt-1 line-clamp-2 leading-relaxed">
                {{ $product['subtitle'] ?? $product['description'] }}
            </p>
        </div>

        <div class="pt-3.5 mt-3.5 border-t border-black/10 flex items-center justify-between gap-2">
            <div>
                <span class="font-heading text-xl font-bold text-[#1A1715]">₹{{ number_format($product['price'] ?? 0) }}</span>
                @if(!empty($product['original_price']) && $product['original_price'] > ($product['price'] ?? 0))
                    <span class="text-xs text-slate-400 line-through ml-1">₹{{ number_format($product['original_price']) }}</span>
                @endif
            </div>
            <div class="flex items-center gap-1.5">
                <a href="{{ route('product.show', $product['slug']) }}" class="px-3 py-1.5 bg-slate-100 hover:bg-slate-200 text-[#1A1715] text-xs uppercase tracking-wider font-bold rounded-lg transition-colors">
                    Sizes
                </a>
                <button type="button" data-add-to-cart data-product-id="{{ $product['id'] }}" class="px-3 py-1.5 bg-[#1A1715] hover:bg-[#ED1C24] text-white text-xs uppercase tracking-wider font-bold rounded-lg transition-colors cursor-pointer shadow-sm active:scale-95">
                    + Bag
                </button>
            </div>
        </div>
    </div>
</div>
