@extends('layouts.app')

@php
    $hasSeriesFilter = $selectedSeries !== '' && $selectedSeries !== 'all';
    $catTitleLabel = $searchQuery !== ''
        ? 'Search: ' . $searchQuery
        : ($hasSeriesFilter
            ? $selectedSeries . ' Cookware'
            : ($selectedCategory !== 'all' ? ucwords(str_replace('-', ' ', $selectedCategory)) . ' Cookware' : 'All Cookware & Kitchen Appliances'));
    $canonicalCatUrl = $selectedCategory !== 'all'
        ? route('catalog', ['category' => $selectedCategory])
        : ($hasSeriesFilter ? route('catalog', ['series' => $selectedSeries]) : route('catalog'));
@endphp

@section('title', $catTitleLabel . ' — ' . ($settings['brand_name'] ?? 'Bright Home Appliances'))
@section('meta_desc', 'Explore ' . $catTitleLabel . ' by Bright Home Appliances: Tri-Ply Stainless Steel, Non-Stick Dosa Tawa, Hard Anodised Kadai, Handi, Appam Patra, Mini Uttapam, Patri Tawa & Pressure Cookers.')
@section('canonical', $canonicalCatUrl)
@if($searchQuery !== '')
    @section('robots', 'noindex, follow')
@endif

@push('head')
@php
    $breadcrumbCatalogSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => route('home')],
            ['@type' => 'ListItem', 'position' => 2, 'name' => $catTitleLabel, 'item' => $canonicalCatUrl],
        ],
    ];
    $itemListElements = [];
    foreach (array_slice($paginatedProducts ?? ($products ?? []), 0, 12) as $idx => $itemProd) {
        if (!empty($itemProd['slug'])) {
            $itemListElements[] = [
                '@type' => 'ListItem',
                'position' => $idx + 1,
                'url' => route('product.show', $itemProd['slug']),
                'name' => $itemProd['name'] ?? 'Bright Cookware',
            ];
        }
    }
    $catalogItemListSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'CollectionPage',
        'name' => $catTitleLabel,
        'url' => $canonicalCatUrl,
        'mainEntity' => [
            '@type' => 'ItemList',
            'itemListElement' => $itemListElements,
        ],
    ];
@endphp
<script type="application/ld+json">{!! json_encode($breadcrumbCatalogSchema, JSON_UNESCAPED_SLASHES) !!}</script>
<script type="application/ld+json">{!! json_encode($catalogItemListSchema, JSON_UNESCAPED_SLASHES) !!}</script>
@endpush

@section('content')
<div class="w-full max-w-[1320px] mx-auto px-3 sm:px-4 md:px-5 py-4 md:py-5">
    <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs text-[#686868] mb-3">
        <a href="{{ route('home') }}" class="hover:text-[#E4000F] transition-colors">Home</a>
        <span>/</span>
        <a href="{{ route('catalog') }}" class="hover:text-[#E4000F] transition-colors">Cookware</a>
        @if($selectedCategory !== 'all')
            <span>/</span>
            <span class="text-[#252525] font-semibold">{{ ucwords(str_replace('-', ' ', $selectedCategory)) }}</span>
        @endif
    </nav>

    <!-- Top Catalog Header & Global Search Bar -->
    <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4 pb-4 border-b border-black/10 mb-4">
        <div class="space-y-1.5 max-w-2xl">
            <div class="flex flex-wrap items-center gap-2">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider text-white bg-[#252525]">
                    ✓ {{ !empty($settings['isi_number']) ? 'ISI Certified (' . $settings['isi_number'] . ')' : 'ISI Certified' }}
                </span>
                @if($inductionOnly)
                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider bg-amber-500/20 text-amber-800 border border-amber-500/30">
                        ⚡ Induction Compatible Filter Active
                    </span>
                @endif
            </div>
            <h1 id="catalog-page-title" class="text-title-lg text-[#1A1715]">
                @if($searchQuery !== '')
                    SEARCH: "{{ strtoupper($searchQuery) }}"
                @elseif($selectedCategory !== 'all')
                    @php
                        $activeCatObj = collect($categories)->firstWhere('slug', $selectedCategory);
                    @endphp
                    {{ strtoupper($activeCatObj['name'] ?? str_replace('-', ' ', $selectedCategory)) }}
                @else
                    ALL COOKWARE & APPLIANCES
                @endif
            </h1>
            <p class="text-xs sm:text-sm text-[#4C5462] leading-relaxed">
                Explore complete cookware lines across Classic, Gold, Hexa, Unique, Marvel, and Tri-Ply series. Filter by category, vessel type, series, or induction compatibility.
            </p>
        </div>

        <!-- Inline Catalog Search & Sort Controls -->
        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 w-full lg:w-auto">
            <form action="{{ route('catalog') }}" method="GET" id="catalog-search-form" class="relative flex-1 sm:w-72">
                @if($selectedCategory !== 'all')
                    <input type="hidden" name="category" value="{{ $selectedCategory }}">
                @endif
                @if($inductionOnly)
                    <input type="hidden" name="induction" value="1">
                @endif
                <input
                    type="search"
                    name="q"
                    id="catalog-search-input"
                    value="{{ $searchQuery }}"
                    placeholder="Search Tawa, Dosa Tawa, Kadai, Gold..."
                    class="w-full pl-9 pr-20 py-2.5 rounded-xl border border-black/15 bg-white text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-[#ED1C24]"
                >
                <svg class="size-4 absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <button type="submit" class="absolute right-1.5 top-1/2 -translate-y-1/2 px-3 py-1 rounded-lg bg-[#ED1C24] text-white text-xs font-bold uppercase cursor-pointer hover:bg-red-700">
                    Search
                </button>
            </form>

            <!-- Sort Dropdown -->
            <select id="catalog-sort-select" aria-label="Sort products" class="px-3.5 py-2.5 rounded-xl border border-black/15 bg-white text-xs sm:text-sm font-semibold text-[#1A1715] focus:outline-none focus:ring-2 focus:ring-[#ED1C24] cursor-pointer">
                <option value="featured" {{ $sortBy === 'featured' ? 'selected' : '' }}>Sort: Featured</option>
                <option value="relevance" {{ $sortBy === 'relevance' ? 'selected' : '' }}>Sort: Relevance</option>
                <option value="price_asc" {{ $sortBy === 'price_asc' ? 'selected' : '' }}>Price: Low to High</option>
                <option value="price_desc" {{ $sortBy === 'price_desc' ? 'selected' : '' }}>Price: High to Low</option>
                <option value="rating" {{ $sortBy === 'rating' ? 'selected' : '' }}>Top Rated</option>
                <option value="name_asc" {{ $sortBy === 'name_asc' ? 'selected' : '' }}>Name: A to Z</option>
            </select>

            <!-- Mobile Filter Sidebar Toggle -->
            <button type="button" id="mobile-sidebar-toggle" class="lg:hidden px-4 py-2.5 rounded-xl bg-[#1A1715] text-white text-xs font-heading font-bold uppercase tracking-wider flex items-center justify-center gap-2 cursor-pointer">
                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
                <span>Categories & Filters</span>
            </button>
        </div>
    </div>

    @if(!empty($legacyInductionRedirectNotice))
        <div class="mb-6 p-4 rounded-2xl bg-amber-500/10 border border-amber-500/30 text-xs sm:text-sm flex flex-wrap items-center justify-between gap-2">
            <span>⚡ Induction compatibility is now a feature filter across <strong>Non-Stick</strong>, <strong>Hard Anodised</strong>, and <strong>Tri-Ply</strong> cookware. Showing all induction-ready products.</span>
            <a href="{{ route('catalog') }}" class="font-bold text-[#ED1C24] hover:underline">Clear Filter</a>
        </div>
    @endif

    <!-- Main 2-Column Layout: Left Category Sidebar + Right Product Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-start">

        <!-- LEFT SIDEBAR: Responsive Mobile Slide-Over Filter Drawer & Desktop Sticky Sidebar -->
        <aside id="catalog-sidebar" class="hidden lg:block fixed inset-0 z-960 bg-black/55 backdrop-blur-xs p-3 sm:p-5 overflow-y-auto lg:static lg:bg-transparent lg:backdrop-blur-none lg:p-0 lg:z-auto lg:overflow-visible lg:col-span-3 space-y-4 lg:sticky lg:top-24">
            <div class="rounded-2xl bg-white border border-black/10 shadow-sm overflow-hidden">
                <div class="p-4 border-b border-black/10 flex items-center justify-between bg-[#EFECE0] sticky top-0 z-10 lg:static">
                    <h2 class="font-heading text-base font-extrabold uppercase tracking-wider text-[#1A1715]">Categories &amp; Filters</h2>
                    <button type="button" id="mobile-sidebar-close" class="lg:hidden px-3 py-1 rounded-lg bg-[#252525] text-white text-xs font-bold cursor-pointer">Apply &amp; Close ✕</button>
                </div>

                <nav class="p-2.5 space-y-1 text-xs sm:text-sm" aria-label="Product Category Navigation">
                    <!-- All Products -->
                    <a href="{{ route('catalog') }}" data-filter-cat="all" class="catalog-cat-link flex items-center justify-between px-3 py-2.5 rounded-xl font-bold transition-all {{ $selectedCategory === 'all' && !$inductionOnly && $searchQuery === '' ? 'bg-[#ED1C24] text-white shadow-sm' : 'text-[#1A1715] hover:bg-black/5' }}">
                        <span>All Cookware & Appliances</span>
                        <span class="text-[11px] px-2 py-0.5 rounded-full {{ $selectedCategory === 'all' && !$inductionOnly && $searchQuery === '' ? 'bg-white/20 text-white' : 'bg-black/5 text-slate-500' }}">{{ $allProductsCount }}</span>
                    </a>

                    <!-- Hierarchical Category Tree (Customer-Facing Only — Induction Base Excluded) -->
                    @foreach($categoryTree as $node)
                        @php
                            $isActiveNode = ($selectedCategory === $node['slug']);
                            $hasActiveChild = collect($node['children'] ?? [])->contains(fn($ch) => $ch['slug'] === $selectedCategory);
                        @endphp
                        <div class="space-y-1 pt-0.5">
                            <a href="{{ route('catalog', ['category' => $node['slug']]) }}" data-filter-cat="{{ $node['slug'] }}" class="catalog-cat-link flex items-center justify-between px-3 py-2 rounded-xl font-bold transition-all {{ $isActiveNode ? 'bg-[#ED1C24] text-white shadow-sm' : ($hasActiveChild ? 'bg-red-50 text-[#ED1C24]' : 'text-[#1A1715] hover:bg-black/5') }}">
                                <span class="flex items-center gap-2 truncate">
                                    <span>{{ $node['icon'] ?? '🍳' }}</span>
                                    <span class="truncate">{{ $node['name'] }}</span>
                                </span>
                                <span class="text-[11px] px-2 py-0.5 rounded-full shrink-0 {{ $isActiveNode ? 'bg-white/20 text-white' : 'bg-black/5 text-slate-500' }}">{{ $node['product_count'] ?? 0 }}</span>
                            </a>

                            @if(!empty($node['children']))
                                <div class="pl-4 ml-3 border-l-2 border-black/10 space-y-0.5">
                                    @foreach($node['children'] as $child)
                                        @php $isChildActive = ($selectedCategory === $child['slug']); @endphp
                                        <a href="{{ route('catalog', ['category' => $child['slug']]) }}" data-filter-cat="{{ $child['slug'] }}" class="catalog-cat-link flex items-center justify-between px-2.5 py-1.5 rounded-lg text-xs font-semibold transition-all {{ $isChildActive ? 'bg-[#ED1C24] text-white shadow-xs' : 'text-[#4C5462] hover:bg-black/5 hover:text-[#1A1715]' }}">
                                            <span class="truncate">{{ $child['name'] }}</span>
                                            <span class="text-[10px] opacity-75 shrink-0">{{ $child['product_count'] ?? 0 }}</span>
                                        </a>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    @endforeach
                </nav>
            </div>

            <!-- Induction Compatibility Feature Filter -->
            <div class="rounded-2xl bg-white border border-black/10 p-4 shadow-sm space-y-3">
                <h3 class="font-heading text-sm font-extrabold uppercase tracking-wider text-[#1A1715]">Stove & Feature Filter</h3>
                <label class="flex items-center justify-between gap-3 p-3 rounded-xl bg-[#EFECE0] border border-black/10 cursor-pointer hover:border-[#ED1C24] transition-colors">
                    <div class="flex items-center gap-2.5">
                        <input type="checkbox" id="filter-induction-checkbox" {{ $inductionOnly ? 'checked' : '' }} class="size-4 accent-[#ED1C24] rounded cursor-pointer">
                        <div>
                            <span class="text-xs font-bold text-[#1A1715] block">⚡ Induction Compatible</span>
                            <span class="text-[10px] text-[#4C5462]">Works on Induction & Gas</span>
                        </div>
                    </div>
                    <span id="sidebar-induction-count" class="text-[11px] font-bold text-[#ED1C24]">{{ $inductionCount }}</span>
                </label>
            </div>

            <!-- Series Filter Box -->
            <div class="rounded-2xl bg-white border border-black/10 p-4 shadow-sm space-y-2.5">
                <div class="flex items-center justify-between">
                    <h3 class="font-heading text-sm font-extrabold uppercase tracking-wider text-[#1A1715]">Filter by Series</h3>
                    <button type="button" id="series-reset-btn" data-filter-series="all" class="text-[11px] font-bold text-[#ED1C24] hover:underline cursor-pointer {{ $selectedSeries === 'all' ? 'hidden' : '' }}">Reset</button>
                </div>
                <div class="flex flex-wrap gap-1.5" id="sidebar-series-list">
                    <button type="button" data-filter-series="all" class="catalog-series-btn px-2.5 py-1 rounded-lg text-[11px] font-bold cursor-pointer transition-all {{ $selectedSeries === 'all' ? 'bg-[#1A1715] text-white' : 'bg-[#EFECE0] text-[#1A1715] hover:bg-black/10' }}">
                        All Series
                    </button>
                    @foreach($seriesCounts as $sName => $sCount)
                        @php $isSActive = (strtolower($selectedSeries) === strtolower($sName) || \Illuminate\Support\Str::slug($sName) === strtolower($selectedSeries)); @endphp
                        <button type="button" data-filter-series="{{ $sName }}" class="catalog-series-btn px-2.5 py-1 rounded-lg text-[11px] font-bold cursor-pointer transition-all {{ $isSActive ? 'bg-[#ED1C24] text-white' : 'bg-[#EFECE0] text-[#1A1715] hover:bg-black/10' }}">
                            {{ $sName }} ({{ $sCount }})
                        </button>
                    @endforeach
                </div>
            </div>

            <!-- Kadai & Deep + Product Type Grouping Filter -->
            <div class="rounded-2xl bg-white border border-black/10 p-4 shadow-sm space-y-2.5">
                <div class="flex items-center justify-between">
                    <h3 class="font-heading text-sm font-extrabold uppercase tracking-wider text-[#1A1715]">Product Type</h3>
                    <button type="button" id="type-reset-btn" data-filter-type="all" class="text-[11px] font-bold text-[#ED1C24] hover:underline cursor-pointer {{ $selectedProductType === 'all' ? 'hidden' : '' }}">Reset</button>
                </div>
                <div class="flex flex-wrap gap-1.5" id="sidebar-type-list">
                    <button type="button" data-filter-type="all" class="catalog-type-btn px-2.5 py-1 rounded-lg text-[11px] font-semibold cursor-pointer {{ $selectedProductType === 'all' ? 'bg-[#1A1715] text-white' : 'bg-[#EFECE0] text-[#1A1715]' }}">All</button>
                    <button type="button" data-filter-type="kadai-deep" class="catalog-type-btn px-2.5 py-1 rounded-lg text-[11px] font-semibold cursor-pointer {{ $selectedProductType === 'kadai-deep' ? 'bg-[#ED1C24] text-white' : 'bg-[#EFECE0] text-[#1A1715]' }}">Kadai & Deep Group</button>
                    @foreach($productTypeCounts as $ptName => $ptCount)
                        @php $isPtActive = (strtolower($selectedProductType) === strtolower($ptName)); @endphp
                        <button type="button" data-filter-type="{{ $ptName }}" class="catalog-type-btn px-2.5 py-1 rounded-lg text-[11px] font-semibold cursor-pointer {{ $isPtActive ? 'bg-[#ED1C24] text-white' : 'bg-[#EFECE0] text-[#1A1715]' }}">
                            {{ $ptName }} ({{ $ptCount }})
                        </button>
                    @endforeach
                </div>
            </div>
        </aside>

        <!-- RIGHT MAIN AREA: Active Filter Chips, Multi-Series Summary & Product Grid -->
        <div class="lg:col-span-9 space-y-5">

            <!-- Status & Active Filters Summary Bar -->
            <div class="flex flex-wrap items-center justify-between gap-3 p-4 rounded-2xl bg-white border border-black/10 shadow-xs">
                <div class="text-xs sm:text-sm text-[#4C5462]">
                    Showing <strong id="catalog-count-label" class="text-[#1A1715]">{{ $totalFiltered }}</strong> matching products
                    @if($searchQuery !== '')
                        for <strong class="text-[#ED1C24]">"{{ $searchQuery }}"</strong> across all series
                    @endif
                </div>

                <div class="flex flex-wrap items-center gap-2 text-[11px]" id="catalog-active-chips">
                    <button type="button" id="catalog-clear-all-btn" class="px-3 py-1 rounded-full bg-red-50 text-[#ED1C24] font-bold hover:bg-[#ED1C24] hover:text-white transition-colors cursor-pointer {{ ($selectedCategory !== 'all' || $selectedSeries !== 'all' || $selectedProductType !== 'all' || $inductionOnly || $searchQuery !== '') ? '' : 'hidden' }}">
                        ✕ Clear All Filters
                    </button>
                </div>
            </div>

            <!-- Multi-Series Breakdown (when viewing search results or multi-series category) -->
            @if(!empty($groupedBySeries) && count($groupedBySeries) > 1 && $searchQuery !== '')
                <div class="p-4 rounded-2xl bg-[#EFECE0] border border-black/10 space-y-2">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-[#1A1715] block">Matching Results Found Across {{ count($groupedBySeries) }} Series:</span>
                    <div class="flex flex-wrap gap-2">
                        @foreach($groupedBySeries as $sLabel => $sItems)
                            <button type="button" data-filter-series="{{ $sLabel }}" class="catalog-series-btn px-3 py-1 rounded-full bg-white text-[#1A1715] hover:bg-[#ED1C24] hover:text-white text-xs font-bold border border-black/10 cursor-pointer transition-colors">
                                {{ $sLabel }} ({{ count($sItems) }})
                            </button>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Products Grid Container (dynamically updated via AJAX or SSR) -->
            <div id="catalog-products-container">
                @if (count($products) === 0)
                    <div class="text-center py-16 bg-white rounded-3xl border border-black/10 shadow-sm px-6">
                        <span class="text-4xl block mb-2">🔍</span>
                        <p class="font-heading text-2xl uppercase font-bold text-[#1A1715]">No cookware matches these filters</p>
                        <p class="text-xs sm:text-sm text-[#4C5462] mt-1 mb-5">Try clearing your search or selecting "All Cookware & Appliances" to explore every series.</p>
                        <a href="{{ route('catalog') }}" class="inline-block px-6 py-2.5 rounded-xl bg-[#ED1C24] text-white font-heading uppercase tracking-wider font-bold text-xs shadow-md hover:bg-red-700 transition-colors">
                            View Full Catalog
                        </a>
                    </div>
                @else
                    <div class="grid grid-cols-2 lg:grid-cols-3 gap-3 sm:gap-4 md:gap-5">
                        @foreach ($products as $product)
                            @include('partials.product-card', ['product' => $product])
                        @endforeach
                    </div>

                    @if($paginator->hasPages())
                        <div class="mt-8 pt-6 border-t border-black/10 flex justify-center">
                            {{ $paginator->links() }}
                        </div>
                    @endif
                @endif
            </div>

        </div>
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const sidebar = document.getElementById('catalog-sidebar');
    const mobToggle = document.getElementById('mobile-sidebar-toggle');
    const mobClose = document.getElementById('mobile-sidebar-close');
    const sortSelect = document.getElementById('catalog-sort-select');
    const inductionBox = document.getElementById('filter-induction-checkbox');
    const searchInput = document.getElementById('catalog-search-input');
    const searchForm = document.getElementById('catalog-search-form');
    const container = document.getElementById('catalog-products-container');
    const countLabel = document.getElementById('catalog-count-label');
    const pageTitle = document.getElementById('catalog-page-title');

    if (mobToggle && sidebar) {
        mobToggle.addEventListener('click', () => {
            sidebar.classList.toggle('hidden');
        });
    }
    if (mobClose && sidebar) {
        mobClose.addEventListener('click', () => {
            sidebar.classList.add('hidden');
        });
    }

    const state = {
        category: @json($selectedCategory),
        series: @json($selectedSeries),
        product_type: @json($selectedProductType),
        induction: @json($inductionOnly),
        q: @json($searchQuery),
        sort: @json($sortBy),
        page: {{ $paginator->currentPage() }},
    };

    let activeAbort = null;
    const clearAllBtn = document.getElementById('catalog-clear-all-btn');
    const seriesListEl = document.getElementById('sidebar-series-list');
    const typeListEl = document.getElementById('sidebar-type-list');
    const seriesResetBtn = document.getElementById('series-reset-btn');
    const typeResetBtn = document.getElementById('type-reset-btn');
    const indCountEl = document.getElementById('sidebar-induction-count');

    function buildQueryString() {
        const params = new URLSearchParams();
        if (state.category && state.category !== 'all') params.set('category', state.category);
        if (state.series && state.series !== 'all') params.set('series', state.series);
        if (state.product_type && state.product_type !== 'all') params.set('product_type', state.product_type);
        if (state.induction) params.set('induction', '1');
        if (state.q) params.set('q', state.q);
        if (state.sort && state.sort !== 'featured') params.set('sort', state.sort);
        if (state.page > 1) params.set('page', String(state.page));
        return params.toString();
    }

    function syncSidebarHighlights() {
        const catSlug = state.category || 'all';
        document.querySelectorAll('.catalog-cat-link').forEach(el => {
            const elSlug = el.getAttribute('data-filter-cat') || 'all';
            const isActive = (elSlug === catSlug && !state.induction && !state.q && elSlug === 'all') || (elSlug === catSlug && elSlug !== 'all');
            el.classList.remove('bg-[#ED1C24]', 'bg-red-50', 'text-white', 'text-[#ED1C24]', 'shadow-sm', 'shadow-xs');
            if (isActive) {
                el.classList.add('bg-[#ED1C24]', 'text-white', 'shadow-sm');
            } else if (el.classList.contains('text-xs')) {
                el.classList.add('text-[#4C5462]');
            } else {
                el.classList.add('text-[#1A1715]');
            }
        });

        if (clearAllBtn) {
            const hasFilter = (state.category && state.category !== 'all') ||
                (state.series && state.series !== 'all') ||
                (state.product_type && state.product_type !== 'all') ||
                Boolean(state.induction) ||
                Boolean(state.q);
            clearAllBtn.classList.toggle('hidden', !hasFilter);
        }
        if (seriesResetBtn) seriesResetBtn.classList.toggle('hidden', !state.series || state.series === 'all');
        if (typeResetBtn) typeResetBtn.classList.toggle('hidden', !state.product_type || state.product_type === 'all');
    }

    function renderDynamicFacets(data) {
        if (indCountEl && typeof data.induction_count === 'number') {
            indCountEl.textContent = data.induction_count;
        }
        if (seriesListEl && data.series_counts) {
            const activeLower = String(state.series || 'all').toLowerCase();
            let html = `<button type="button" data-filter-series="all" class="catalog-series-btn px-2.5 py-1 rounded-lg text-[11px] font-bold cursor-pointer transition-all ${activeLower === 'all' ? 'bg-[#1A1715] text-white' : 'bg-[#EFECE0] text-[#1A1715] hover:bg-black/10'}">All Series</button>`;
            Object.entries(data.series_counts).forEach(([sName, sCount]) => {
                const isAct = activeLower === sName.toLowerCase();
                html += `<button type="button" data-filter-series="${esc(sName)}" class="catalog-series-btn px-2.5 py-1 rounded-lg text-[11px] font-bold cursor-pointer transition-all ${isAct ? 'bg-[#ED1C24] text-white' : 'bg-[#EFECE0] text-[#1A1715] hover:bg-black/10'}">${esc(sName)} (${sCount})</button>`;
            });
            seriesListEl.innerHTML = html;
        }
        if (typeListEl && data.product_type_counts) {
            const activeType = String(state.product_type || 'all').toLowerCase();
            let html = `<button type="button" data-filter-type="all" class="catalog-type-btn px-2.5 py-1 rounded-lg text-[11px] font-semibold cursor-pointer ${activeType === 'all' ? 'bg-[#1A1715] text-white' : 'bg-[#EFECE0] text-[#1A1715]'}">All</button>`;
            html += `<button type="button" data-filter-type="kadai-deep" class="catalog-type-btn px-2.5 py-1 rounded-lg text-[11px] font-semibold cursor-pointer ${activeType === 'kadai-deep' ? 'bg-[#ED1C24] text-white' : 'bg-[#EFECE0] text-[#1A1715]'}">Kadai &amp; Deep Group</button>`;
            Object.entries(data.product_type_counts).forEach(([ptName, ptCount]) => {
                const isAct = activeType === ptName.toLowerCase();
                html += `<button type="button" data-filter-type="${esc(ptName)}" class="catalog-type-btn px-2.5 py-1 rounded-lg text-[11px] font-semibold cursor-pointer ${isAct ? 'bg-[#ED1C24] text-white' : 'bg-[#EFECE0] text-[#1A1715]'}">${esc(ptName)} (${ptCount})</button>`;
            });
            typeListEl.innerHTML = html;
        }
    }

    async function fetchAndRenderCatalog(pushHistory = true) {
        const qs = buildQueryString();
        const apiUrl = '/api/products' + (qs ? '?' + qs : '');
        const pageUrl = '/cookware' + (qs ? '?' + qs : '');

        if (activeAbort) activeAbort.abort();
        activeAbort = new AbortController();
        if (container) container.style.opacity = '0.55';

        try {
            const res = await fetch(apiUrl, {
                signal: activeAbort.signal,
                headers: { 'Accept': 'application/json' },
            });
            if (!res.ok) throw new Error('HTTP ' + res.status);
            const data = await res.json();
            if (!data || !data.success) throw new Error('Invalid API payload');

            if (pushHistory) {
                history.pushState({ ...state }, '', pageUrl);
            }

            if (countLabel) countLabel.textContent = data.total;
            if (pageTitle) {
                if (state.q) {
                    pageTitle.textContent = `SEARCH: "${state.q.toUpperCase()}"`;
                } else if (state.category && state.category !== 'all') {
                    pageTitle.textContent = String(data.category_name || state.category.replace(/-/g, ' ')).toUpperCase();
                } else {
                    pageTitle.textContent = 'ALL COOKWARE & APPLIANCES';
                }
            }

            syncSidebarHighlights();
            renderDynamicFacets(data);

            if (!Array.isArray(data.products) || data.products.length === 0) {
                container.innerHTML = `
                    <div class="text-center py-16 bg-white rounded-3xl border border-black/10 shadow-sm px-6">
                        <span class="text-4xl block mb-2">🔍</span>
                        <p class="font-heading text-2xl uppercase font-bold text-[#1A1715]">No cookware matches these filters</p>
                        <p class="text-xs sm:text-sm text-[#4C5462] mt-1 mb-5">Try clearing your search or selecting "All Cookware & Appliances".</p>
                        <a href="/cookware" class="inline-block px-6 py-2.5 rounded-xl bg-[#ED1C24] text-white font-heading uppercase tracking-wider font-bold text-xs shadow-md">View Full Catalog</a>
                    </div>
                `;
                return;
            }

            const cardsHtml = data.products.map(p => renderProductCard(p)).join('');
            const paginationHtml = data.last_page > 1 ? renderPagination(data.current_page, data.last_page) : '';
            container.innerHTML = `<div class="grid grid-cols-2 lg:grid-cols-3 gap-3 sm:gap-4 md:gap-5">${cardsHtml}</div>${paginationHtml}`;
        } catch (e) {
            if (e && e.name === 'AbortError') return;
            // Fallback cleanly to full server render if API request fails
            window.location.href = pageUrl;
        } finally {
            if (container) container.style.opacity = '1';
        }
    }

    function esc(s) {
        return String(s ?? '').replace(/[&<>"']/g, m => ({ '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;' }[m]));
    }

    function renderProductCard(p) {
        const variantCount = Array.isArray(p.variants) && p.variants.length ? p.variants.length : 1;
        const sizeLabel = variantCount > 1 ? `${variantCount} Sizes Available` : esc(p.diameter || 'Standard');
        const origHtml = (p.original_price && p.original_price > p.price)
            ? `<span class="text-xs text-slate-400 line-through ml-1">₹${Number(p.original_price).toLocaleString('en-IN')}</span>` : '';
        const isoBadge = p.iso_certified ? `<span class="px-2 py-0.5 rounded-md bg-emerald-700/90 text-white text-[9px] font-bold uppercase tracking-wider">{{ !empty($settings['isi_number']) ? 'ISI ' . addslashes($settings['isi_number']) : 'ISI Certified' }}</span>` : '';
        const indBadge = p.induction_compatible ? `<span class="px-2 py-0.5 rounded-md bg-[#E8E3DA] text-[#252525] border border-[#C4A16A]/40 text-[9px] font-bold uppercase tracking-wider">⚡ Induction</span>` : '';

        return `
        <div class="product-showcase-card flex flex-col justify-between bg-white rounded-xl border border-[#252525]/10 overflow-hidden shadow-xs hover:shadow-md transition-all duration-300 group">
            <div class="relative w-full aspect-square bg-[#F7F5F0] p-3 overflow-hidden flex items-center justify-center">
                <a href="/cookware/${esc(p.slug)}" class="relative z-10 size-full flex items-center justify-center">
                    <img src="${esc(p.image)}" alt="${esc(p.name)}" loading="lazy" decoding="async" class="size-full object-contain rounded-lg transform group-hover:scale-105 transition-transform duration-500">
                </a>
                <div class="absolute top-2.5 left-2.5 z-20 flex flex-col gap-1 items-start">
                    ${p.series ? `<span class="px-2 py-0.5 rounded-md bg-[#252525]/90 text-[#C4A16A] border border-[#C4A16A]/35 text-[10px] uppercase tracking-wider font-bold">${esc(p.series)}</span>` : ''}
                    ${p.badge ? `<span class="px-2 py-0.5 rounded-md bg-[#E4000F] text-white text-[10px] uppercase tracking-wider font-bold">${esc(p.badge)}</span>` : ''}
                </div>
                <div class="absolute top-2.5 right-2.5 z-20 flex flex-col gap-1 items-end">${isoBadge}${indBadge}</div>
                <div class="absolute bottom-2 left-2.5 z-20">
                    <span class="px-2 py-0.5 rounded-md bg-white/95 text-[#252525] text-[10px] font-semibold border border-[#252525]/10">${sizeLabel}</span>
                </div>
            </div>
            <div class="p-3.5 flex-1 flex flex-col justify-between bg-white">
                <div>
                    <div class="flex items-center justify-between gap-2 mb-1">
                        <span class="text-[10px] uppercase tracking-wider text-[#E4000F] font-bold truncate">${esc(p.category_name || p.category)}</span>
                        <span class="text-[10px] font-medium text-[#686868] shrink-0">${esc(p.product_type || '')}</span>
                    </div>
                    <h3 class="font-heading text-[15px] sm:text-[17px] font-semibold leading-snug text-[#252525] line-clamp-2 min-h-[2.4rem]">
                        <a href="/cookware/${esc(p.slug)}" class="hover:text-[#E4000F] transition-colors">${esc(p.name)}</a>
                    </h3>
                    <p class="text-xs text-[#686868] mt-1 line-clamp-2 leading-snug">${esc(p.subtitle || p.description)}</p>
                </div>
                <div class="pt-2.5 mt-2.5 border-t border-[#F0F0EE] flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                    <div class="min-w-0">
                        <span class="font-heading text-base sm:text-lg font-bold text-[#252525]">₹${Number(p.price).toLocaleString('en-IN')}</span>
                        ${origHtml}
                    </div>
                    <div class="grid grid-cols-2 sm:flex items-center gap-1.5 shrink-0 w-full sm:w-auto">
                        <a href="/cookware/${esc(p.slug)}" class="text-center px-2 sm:px-2.5 py-1.5 bg-[#F7F5F0] hover:bg-[#E8E3DA] text-[#252525] text-[11px] sm:text-xs font-semibold rounded-lg border border-[#252525]/10 transition-colors">Sizes</a>
                        <button type="button" data-add-to-cart data-product-id="${p.id}" class="px-2 sm:px-3 py-1.5 bg-[#E4000F] hover:bg-red-700 text-white text-[11px] sm:text-xs font-semibold rounded-lg transition-colors cursor-pointer whitespace-nowrap">+ Bag</button>
                    </div>
                </div>
            </div>
        </div>`;
    }

    function renderPagination(current, last) {
        let btns = '';
        for (let i = 1; i <= last; i++) {
            btns += `<button type="button" data-ajax-page="${i}" class="px-3.5 py-1.5 rounded-lg text-xs font-bold cursor-pointer ${i === current ? 'bg-[#ED1C24] text-white' : 'bg-white border border-black/15 text-[#1A1715] hover:bg-black/5'}">${i}</button>`;
        }
        return `<div class="mt-8 pt-6 border-t border-black/10 flex items-center justify-center gap-2">${btns}</div>`;
    }

    // Bind dynamic sidebar category links
    document.querySelectorAll('.catalog-cat-link').forEach(link => {
        link.addEventListener('click', (e) => {
            e.preventDefault();
            state.category = link.getAttribute('data-filter-cat') || 'all';
            state.series = 'all';
            state.product_type = 'all';
            state.q = '';
            state.page = 1;
            if (searchInput) searchInput.value = '';
            fetchAndRenderCatalog(true);
            if (window.innerWidth < 1024 && sidebar) sidebar.classList.add('hidden');
        });
    });

    if (clearAllBtn) {
        clearAllBtn.addEventListener('click', () => {
            state.category = 'all';
            state.series = 'all';
            state.product_type = 'all';
            state.induction = false;
            state.q = '';
            state.sort = 'featured';
            state.page = 1;
            if (inductionBox) inductionBox.checked = false;
            if (searchInput) searchInput.value = '';
            if (sortSelect) sortSelect.value = 'featured';
            fetchAndRenderCatalog(true);
        });
    }

    document.addEventListener('click', (e) => {
        const sBtn = e.target.closest('[data-filter-series]');
        if (sBtn) {
            state.series = sBtn.getAttribute('data-filter-series') || 'all';
            state.page = 1;
            fetchAndRenderCatalog(true);
            return;
        }

        const tBtn = e.target.closest('[data-filter-type]');
        if (tBtn) {
            state.product_type = tBtn.getAttribute('data-filter-type') || 'all';
            state.page = 1;
            fetchAndRenderCatalog(true);
            return;
        }

        const pBtn = e.target.closest('[data-ajax-page]');
        if (pBtn) {
            state.page = parseInt(pBtn.getAttribute('data-ajax-page'), 10) || 1;
            fetchAndRenderCatalog(true);
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
    });

    window.addEventListener('popstate', (e) => {
        if (e.state) {
            Object.assign(state, e.state);
            if (inductionBox) inductionBox.checked = Boolean(state.induction);
            if (searchInput) searchInput.value = state.q || '';
            if (sortSelect) sortSelect.value = state.sort || 'featured';
            fetchAndRenderCatalog(false);
        }
    });

    if (inductionBox) {
        inductionBox.addEventListener('change', () => {
            state.induction = inductionBox.checked;
            state.page = 1;
            fetchAndRenderCatalog(true);
        });
    }

    if (sortSelect) {
        sortSelect.addEventListener('change', () => {
            state.sort = sortSelect.value;
            state.page = 1;
            fetchAndRenderCatalog(true);
        });
    }

    if (searchForm && searchInput) {
        searchForm.addEventListener('submit', (e) => {
            e.preventDefault();
            state.q = searchInput.value.trim();
            state.page = 1;
            fetchAndRenderCatalog(true);
        });
    }
});
</script>
@endsection
