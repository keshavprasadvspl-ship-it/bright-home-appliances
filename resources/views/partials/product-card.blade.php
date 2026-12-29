@php
    $variantCount = !empty($product['variants']) && is_array($product['variants']) ? count($product['variants']) : 1;
    $isInduction = !empty($product['induction_compatible']);
    $isIso = !empty($product['iso_certified']);
    $isCompact = !empty($compact);
@endphp
<div class="product-showcase-card flex flex-col justify-between bg-white {{ $isCompact ? 'rounded-xl' : 'rounded-xl' }} border border-[#252525]/10 overflow-hidden shadow-xs hover:shadow-md transition-all duration-300 group">
    <!-- Top Image (1:1 Square Format) -->
    <div class="relative w-full aspect-square {{ $isCompact ? 'p-2' : 'p-3' }} bg-[#F7F5F0] overflow-hidden flex items-center justify-center">
        <div class="product-card-circle-bg" style="background-color: {{ $product['accent_color'] ?? '#E4000F' }}; opacity: 0.08;"></div>
        <a href="{{ route('product.show', $product['slug']) }}" class="relative z-10 size-full flex items-center justify-center">
            <img src="{{ asset($product['image'] ?? '/images/bright_kadai.jpg') }}" alt="{{ $product['name'] }}" loading="lazy" decoding="async" class="size-full object-contain rounded-lg transform group-hover:scale-105 transition-transform duration-500">
        </a>

        <!-- Top Left Badges (Champagne Gold #C4A16A accent for Collection + Brand Red) -->
        <div class="absolute {{ $isCompact ? 'top-2 left-2 gap-0.5' : 'top-2 left-2 sm:top-2.5 sm:left-2.5 gap-1' }} z-20 flex flex-col items-start max-w-[55%]">
            @if(!empty($product['series']))
                <span class="{{ $isCompact ? 'px-1.5 py-0.5 text-[8.5px]' : 'px-1.5 sm:px-2 py-0.5 text-[9px] sm:text-[10px]' }} rounded-md bg-[#252525]/90 text-[#C4A16A] border border-[#C4A16A]/35 uppercase tracking-wider font-bold shadow-xs truncate max-w-full">
                    {{ $product['series'] }}
                </span>
            @endif
            @if(!empty($product['badge']) && !$isCompact)
                <span class="hidden sm:inline-block px-2 py-0.5 rounded-md bg-[#E4000F] text-white text-[10px] uppercase tracking-wider font-bold shadow-xs">
                    {{ $product['badge'] }}
                </span>
            @endif
        </div>

        <!-- Top Right Quality / Induction Indicators -->
        <div class="absolute {{ $isCompact ? 'top-2 right-2 gap-0.5' : 'top-2 right-2 sm:top-2.5 sm:right-2.5 gap-1' }} z-20 flex flex-col items-end">
            @if($isIso)
                <span class="{{ $isCompact ? 'px-1.5 py-0.5 text-[8.5px]' : 'px-1.5 sm:px-2 py-0.5 text-[8.5px] sm:text-[9.5px]' }} rounded-md bg-emerald-700/90 text-white font-bold uppercase tracking-wider shadow-xs" title="ISI Certified Manufacturing Quality">
                    {{ !empty($settings['isi_number']) ? 'ISI' : 'ISI Certified' }}<span class="hidden sm:inline">{{ !empty($settings['isi_number']) ? ' ' . $settings['isi_number'] : '' }}</span>
                </span>
            @endif
            @if($isInduction && !$isCompact)
                <span class="hidden sm:inline-block px-2 py-0.5 rounded-md bg-[#E8E3DA] text-[#252525] border border-[#C4A16A]/40 text-[9px] font-bold uppercase tracking-wider shadow-xs" title="Induction & Gas Compatible">
                    ⚡ Induction
                </span>
            @endif
        </div>

        @if(!$isCompact)
            <!-- Bottom Left Size Count / Spec -->
            <div class="absolute bottom-2 left-2.5 z-20">
                <span class="px-2 py-0.5 rounded-md bg-white/95 text-[#252525] text-[10px] font-semibold border border-[#252525]/10 shadow-xs">
                    {{ $variantCount > 1 ? $variantCount . ' Sizes Available' : ($product['diameter'] ?? 'Standard') }}
                </span>
            </div>

            @if(!empty($product['model_key']))
                <div class="absolute bottom-2 right-2.5 z-20">
                    <span class="px-2 py-0.5 rounded-md bg-[#252525]/80 text-white backdrop-blur-xs text-[10px] font-mono flex items-center gap-1">
                        <span class="size-1.5 rounded-full bg-emerald-400"></span> 3D
                    </span>
                </div>
            @endif
        @endif
    </div>

    <!-- Card Body -->
    <div class="{{ $isCompact ? 'p-2.5' : 'p-3.5' }} flex-1 flex flex-col justify-between bg-white">
        <div>
            <div class="flex items-center justify-between gap-1.5 {{ $isCompact ? 'mb-0.5' : 'mb-1' }}">
                <span class="{{ $isCompact ? 'text-[9px]' : 'text-[10px]' }} uppercase tracking-wider text-[#E4000F] font-bold truncate">
                    {{ $product['category_name'] ?? ucfirst($product['category'] ?? '') }}
                </span>
                @if(!empty($product['product_type']) && !$isCompact)
                    <span class="text-[10px] font-medium text-[#686868] shrink-0">{{ $product['product_type'] }}</span>
                @endif
            </div>
            <h3 class="font-heading {{ $isCompact ? 'text-xs leading-snug min-h-[2rem]' : 'text-[15px] sm:text-[17px] leading-snug min-h-[2.4rem]' }} font-semibold text-[#252525] line-clamp-2">
                <a href="{{ route('product.show', $product['slug']) }}" class="hover:text-[#E4000F] transition-colors">
                    {{ $product['name'] }}
                </a>
            </h3>
            @if(!$isCompact)
                <p class="text-xs text-[#686868] mt-1 line-clamp-2 leading-snug">
                    {{ $product['subtitle'] ?? $product['description'] }}
                </p>
            @endif
        </div>

        <div class="{{ $isCompact ? 'pt-2 mt-2' : 'pt-2.5 mt-2.5' }} border-t border-[#F0F0EE] flex {{ $isCompact ? 'items-center justify-between gap-1.5' : 'flex-col sm:flex-row sm:items-center sm:justify-between gap-2' }}">
            <div class="min-w-0 flex items-baseline gap-1">
                <span class="font-heading {{ $isCompact ? 'text-sm' : 'text-base sm:text-lg' }} font-bold text-[#252525]">₹{{ number_format($product['price'] ?? 0) }}</span>
                @if(!empty($product['original_price']) && $product['original_price'] > ($product['price'] ?? 0) && !$isCompact)
                    <span class="text-[11px] sm:text-xs text-[#686868] line-through">₹{{ number_format($product['original_price']) }}</span>
                @endif
            </div>
            <div class="{{ $isCompact ? 'flex items-center gap-1.5 shrink-0' : 'grid grid-cols-2 sm:flex items-center gap-1.5 shrink-0 w-full sm:w-auto' }}">
                <a href="{{ route('product.show', $product['slug']) }}" class="text-center {{ $isCompact ? 'px-2 py-1 text-[10px]' : 'px-2 sm:px-3 py-1.5 text-[11px] sm:text-xs' }} bg-[#F7F5F0] hover:bg-[#252525] hover:text-white text-[#252525] font-semibold rounded-lg border border-[#252525]/10 transition-colors">
                    Specs
                </a>
                @if(!$isCompact)
                    <button type="button" data-add-to-cart data-product-id="{{ $product['id'] }}" class="px-2 sm:px-2.5 py-1.5 text-[11px] sm:text-xs rounded-lg bg-[#252525] hover:bg-[#E4000F] text-white font-semibold transition-colors cursor-pointer shadow-xs active:scale-95 whitespace-nowrap" title="Add to Enquiry Bag">
                        + Bag
                    </button>
                @endif
            </div>
        </div>
    </div>
</div>
