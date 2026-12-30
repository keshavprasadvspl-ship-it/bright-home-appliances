@extends('layouts.app')

@section('title', 'Site Map — ' . ($settings['brand_name'] ?? 'Bright Home Appliances'))
@section('meta_desc', 'Complete Site Map of Bright Home Appliances: browse every cookware category, collection series, individual cookware model, warranty registration, and buyer account link.')
@section('canonical', route('sitemap.html'))

@section('content')
<div class="w-full max-w-[1280px] mx-auto px-3 sm:px-4 md:px-5 py-6 md:py-10 space-y-8">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 pb-5 border-b border-[#252525]/10">
        <div>
            <span class="inline-flex items-center gap-1.5 px-3 py-0.5 rounded-full text-[11px] font-bold uppercase tracking-wider bg-[#FEF9C3] text-[#854D0E] border border-[#FACC15]/60 mb-2">
                🗺️ Complete Website Directory
            </span>
            <h1 class="text-title-lg text-[#1F2937]">Bright Home Appliances Site Map</h1>
            <p class="text-xs sm:text-sm text-[#52525B] mt-1">
                Quick index to all product categories, cookware series, product specifications, warranty registration, and customer support pages.
            </p>
        </div>
        <a href="{{ route('sitemap') }}" target="_blank" class="px-4 py-2 rounded-xl bg-[#252525] hover:bg-[#E4000F] text-white text-xs font-bold uppercase tracking-wider transition-colors self-start sm:self-auto">
            View XML Sitemap (sitemap.xml) ↗
        </a>
    </div>

    <!-- Top Directory Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        <!-- Main Storefront & Customer Portal -->
        <div class="p-5 rounded-2xl bg-white border border-[#252525]/10 shadow-xs space-y-3">
            <h2 class="font-heading text-lg font-bold uppercase text-[#E4000F] border-b border-[#252525]/10 pb-2">Main Pages &amp; Customer Portal</h2>
            <ul class="space-y-2 text-xs sm:text-sm font-medium text-[#1F2937]">
                <li><a href="{{ route('home') }}" class="hover:text-[#E4000F] hover:underline">🏠 Home Showcase (3D Cookware)</a></li>
                <li><a href="{{ route('catalog') }}" class="hover:text-[#E4000F] hover:underline">📦 All Cookware &amp; Appliances Catalog</a></li>
                <li><a href="{{ route('buyer.account') }}" class="hover:text-[#E4000F] hover:underline">👤 Buyer Portal (Order History &amp; Tracking)</a></li>
                <li><a href="{{ route('warranty') }}" class="hover:text-[#E4000F] hover:underline">🛡️ 5-Year Warranty Registration &amp; Certificate</a></li>
                <li><a href="{{ route('cart.index') }}" class="hover:text-[#E4000F] hover:underline">🛍️ Shopping Bag</a></li>
                <li><a href="{{ route('contact') }}" class="hover:text-[#E4000F] hover:underline">📞 Contact &amp; Customer Support</a></li>
                <li><a href="{{ route('bulk.order') }}" class="hover:text-[#E4000F] hover:underline">🏭 Corporate &amp; Wholesale Bulk Enquiries</a></li>
            </ul>
        </div>

        <!-- Cookware Categories -->
        <div class="p-5 rounded-2xl bg-white border border-[#252525]/10 shadow-xs space-y-3">
            <h2 class="font-heading text-lg font-bold uppercase text-[#E4000F] border-b border-[#252525]/10 pb-2">Categories</h2>
            <ul class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs sm:text-sm font-medium text-[#1F2937]">
                @foreach($categories as $cat)
                    @if(($cat['slug'] ?? '') !== 'induction-base')
                        <li>
                            <a href="{{ route('catalog', ['category' => $cat['slug']]) }}" class="hover:text-[#E4000F] hover:underline flex items-center justify-between gap-2">
                                <span>{{ $cat['name'] }}</span>
                                <span class="text-[10px] px-1.5 py-0.5 rounded bg-slate-100 text-[#686868]">{{ $cat['product_count'] ?? 0 }}</span>
                            </a>
                        </li>
                    @endif
                @endforeach
            </ul>
        </div>

        <!-- Collections & Informational Guides -->
        <div class="p-5 rounded-2xl bg-white border border-[#252525]/10 shadow-xs space-y-4">
            <div class="space-y-2.5">
                <h2 class="font-heading text-lg font-bold uppercase text-[#E4000F] border-b border-[#252525]/10 pb-2">Series &amp; Collections</h2>
                <div class="flex flex-wrap gap-1.5">
                    @foreach($seriesList as $ser)
                        @if(($ser['product_count'] ?? 0) > 0)
                            <a href="{{ route('catalog', ['series' => $ser['name']]) }}" class="px-2.5 py-1 rounded-lg bg-[#F7F5F0] hover:bg-[#E4000F] text-[#1F2937] hover:text-white text-xs font-semibold border border-[#252525]/10 transition-colors">
                                {{ $ser['name'] }} ({{ $ser['product_count'] }})
                            </a>
                        @endif
                    @endforeach
                </div>
            </div>

            <div class="space-y-2 pt-2 border-t border-[#252525]/10">
                <h3 class="font-heading text-sm font-bold uppercase text-[#252525]">Company &amp; Guides</h3>
                <ul class="grid grid-cols-2 gap-1.5 text-xs font-medium text-[#52525B]">
                    <li><a href="{{ route('about.profile') }}" class="hover:text-[#E4000F]">Company Profile</a></li>
                    <li><a href="{{ route('about.quality') }}" class="hover:text-[#E4000F]">Quality, ISI &amp; R&amp;D</a></li>
                    <li><a href="{{ route('about.team') }}" class="hover:text-[#E4000F]">Our Team</a></li>
                    <li><a href="{{ route('about.portfolio') }}" class="hover:text-[#E4000F]">Product Portfolio</a></li>
                    <li><a href="{{ route('story') }}" class="hover:text-[#E4000F]">Our Heritage Story</a></li>
                    <li><a href="{{ route('seasoning') }}" class="hover:text-[#E4000F]">Care &amp; Seasoning</a></li>
                    <li><a href="{{ route('recipes') }}" class="hover:text-[#E4000F]">Heirloom Recipes</a></li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Full Product Catalog Index Grouped by Category -->
    <div class="p-6 rounded-2xl bg-white border border-[#252525]/10 shadow-xs space-y-5">
        <div class="flex items-center justify-between border-b border-[#252525]/10 pb-3">
            <h2 class="font-heading text-xl font-bold uppercase text-[#1F2937]">All Products ({{ count($products) }})</h2>
            <a href="{{ route('catalog') }}" class="text-xs font-bold text-[#E4000F] hover:underline">Open Filterable Catalog →</a>
        </div>

        @php
            $grouped = collect($products)->groupBy(fn ($p) => $p['category_name'] ?? ucfirst($p['category'] ?? 'Cookware'));
        @endphp
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($grouped as $groupName => $items)
                <div class="space-y-2">
                    <h3 class="font-heading text-sm font-extrabold uppercase tracking-wider text-[#B45309] border-b border-[#252525]/10 pb-1">
                        {{ $groupName }} ({{ $items->count() }})
                    </h3>
                    <ul class="space-y-1.5 text-xs text-[#1F2937]">
                        @foreach($items as $prod)
                            <li>
                                <a href="{{ route('product.show', $prod['slug']) }}" class="hover:text-[#E4000F] hover:underline flex items-baseline justify-between gap-2">
                                    <span>{{ $prod['name'] }}</span>
                                    <span class="text-[10px] font-mono text-[#686868] shrink-0">₹{{ number_format($prod['price'] ?? 0) }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        </div>
    </div>

</div>
@endsection
