@extends('layouts.app')

@section('title', 'Cookware & Appliances Catalog — ' . ($settings['site_name'] ?? 'Bright Home Appliances'))
@section('meta_desc', 'Explore Bright Home Appliances catalog: S.A.S Tri-Ply Kadai, Induction Tawas, Outer Lid Pressure Cookers, and Non-Stick Cookware.')

@section('content')
<div class="w-full max-w-[1600px] mx-auto px-3 sm:px-4 md:px-5 py-8 md:py-10">
    
    <!-- Header -->
    <div class="text-center max-w-3xl mx-auto mb-8">
        <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider mb-2 text-white" style="background-color: var(--primary-color);">
            ✨ Certified BIS & Food-Grade Standard
        </span>
        <h1 class="text-title-lg text-[#1A1715]">ALL PRODUCTS & COOKWARE</h1>
        <p class="font-sans text-sm md:text-base text-[#6E685F] mt-1.5">
            Engineered with high-grade Stainless Steel, pure aluminium thermal cores, and precision magnetic induction bases for superior everyday cooking.
        </p>
    </div>

    <!-- Category Filters Dynamic -->
    <div class="flex flex-wrap items-center justify-center gap-2 md:gap-2.5 mb-10">
        <a href="{{ route('catalog') }}" class="px-4 py-2 rounded-full font-khand text-sm md:text-base uppercase tracking-wider font-semibold transition-all shadow-xs {{ $selectedCategory === 'all' && $selectedMaterial === 'all' ? 'text-white shadow-md' : 'bg-[#EFECE0] text-[#1A1715] hover:bg-white' }}" style="{{ $selectedCategory === 'all' && $selectedMaterial === 'all' ? 'background-color: var(--primary-color);' : '' }}">
            All Products ({{ $allProductsCount }})
        </a>
        @if(!empty($categories))
            @foreach($categories as $cat)
                <a href="{{ route('catalog', ['category' => $cat['slug']]) }}" class="px-4 py-2 rounded-full font-khand text-sm md:text-base uppercase tracking-wider font-semibold transition-all shadow-xs {{ $selectedCategory === $cat['slug'] ? 'text-white shadow-md' : 'bg-[#EFECE0] text-[#1A1715] hover:bg-white' }}" style="{{ $selectedCategory === $cat['slug'] ? 'background-color: var(--primary-color);' : '' }}">
                    {{ $cat['icon'] ?? '✨' }} {{ $cat['name'] }}
                </a>
            @endforeach
        @endif
    </div>

    <!-- Products Grid -->
    @if (count($products) === 0)
        <div class="text-center py-20 bg-white rounded-3xl border border-[#1A1715]/10 max-w-md mx-auto shadow-sm">
            <span class="text-4xl block mb-2">🔍</span>
            <p class="font-khand text-2xl uppercase font-bold text-[#1A1715]">No items match this filter</p>
            <p class="text-xs text-[#6E685F] mt-1 mb-4">Try selecting "All Products" to browse the full catalog.</p>
            <a href="{{ route('catalog') }}" class="inline-block px-6 py-2.5 rounded-full text-white font-khand uppercase tracking-wider font-bold transition-all hover:opacity-90 shadow-md" style="background-color: var(--primary-color);">
                View Full Catalog
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4 md:gap-5">
            @foreach ($products as $product)
                <div class="product-showcase-card flex flex-col justify-between group bg-white rounded-2xl overflow-hidden border border-[#1A1715]/10 shadow-sm hover:shadow-xl transition-all">
                    <div class="relative w-full aspect-square bg-[#EFECE0] p-6 overflow-hidden flex items-center justify-center">
                        <div class="product-card-circle-bg" style="background-color: {{ $product['accent_color'] ?? '#ED1C24' }}; opacity: 0.12;"></div>
                        <img src="{{ asset($product['image']) }}" alt="{{ $product['name'] }}" class="relative z-10 size-full object-cover rounded-xl transform group-hover:scale-108 transition-transform duration-500 shadow-md">
                        
                        <div class="absolute top-4 left-4 z-20 flex flex-col gap-1.5">
                            <span class="px-2.5 py-1 rounded-md text-white font-khand text-xs uppercase tracking-wider font-bold shadow-xs" style="background-color: var(--primary-color);">
                                {{ $product['badge'] ?? 'Featured' }}
                            </span>
                            @if (!empty($product['accent_tag']))
                                <span class="px-2 py-0.5 rounded-md bg-white/90 backdrop-blur-xs text-[#1A1715] text-[10px] font-bold border border-black/5">
                                    {{ $product['accent_tag'] }}
                                </span>
                            @endif
                        </div>

                        @if (!empty($product['model_key']))
                            <div class="absolute bottom-3 right-3 z-20">
                                <span class="px-2 py-0.5 rounded-full bg-black/60 text-white backdrop-blur-xs text-[10px] font-mono flex items-center gap-1">
                                    <span class="size-1.5 rounded-full bg-emerald-400 animate-pulse"></span> 3D Ready
                                </span>
                            </div>
                        @endif
                    </div>

                    <div class="p-6 flex-1 flex flex-col justify-between bg-white">
                        <div>
                            <span class="text-xs uppercase font-khand tracking-widest font-bold block mb-1" style="color: var(--primary-color);">
                                {{ $product['category_name'] ?? 'Cookware' }} • {{ $product['weight'] ?? '' }}
                            </span>
                            <h3 class="font-khand text-2xl font-bold uppercase leading-tight text-[#1A1715]">
                                <a href="{{ route('product.show', $product['slug']) }}" class="hover:underline">
                                    {{ $product['name'] }}
                                </a>
                            </h3>
                            <p class="text-xs text-[#6E685F] mt-1.5 line-clamp-2">
                                {{ $product['subtitle'] ?? '' }}
                            </p>
                        </div>

                        <div class="pt-4 mt-6 border-t border-[#1A1715]/10 flex items-center justify-between">
                            <div>
                                <span class="font-khand text-2xl font-bold text-[#1A1715]">₹{{ number_format($product['price'] ?? 0) }}</span>
                                @if (!empty($product['original_price']))
                                    <span class="text-xs text-[#6E685F] line-through ml-1.5">₹{{ number_format($product['original_price']) }}</span>
                                @endif
                            </div>
                            <a href="{{ route('product.show', $product['slug']) }}" class="px-4 py-2 text-white text-xs font-khand uppercase tracking-wider font-bold rounded-lg transition-all cursor-pointer shadow-xs active:scale-95 hover:opacity-90" style="background-color: var(--primary-color);">
                                View Details →
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

</div>
@endsection
