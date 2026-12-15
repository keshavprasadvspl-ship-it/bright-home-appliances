@extends('admin.layout')

@section('title', 'Manage Products')
@section('page_title', 'Products & 3D Catalog Management')

@section('content')
<div class="space-y-6">

    <!-- Header Actions -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h3 class="text-xl font-bold text-white">All Cookware & Appliances</h3>
            <p class="text-xs text-slate-400 mt-1">Manage specifications, pricing, stock availability, and 3D procedural model assignments.</p>
        </div>
        <a href="{{ route('admin.products.create') }}" class="px-5 py-2.5 rounded-xl bg-red-600 hover:bg-red-500 text-white font-semibold text-sm transition-all shadow-lg shadow-red-600/30 flex items-center gap-2 self-start sm:self-auto">
            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
            </svg>
            <span>Add New Product</span>
        </a>
    </div>

    <!-- Products Table -->
    <div data-admin-filter-group class="rounded-2xl bg-[#1E293B] border border-slate-800 overflow-hidden shadow-xl">
        @php
            $prodCategories = collect($products)->map(fn($item) => $item['category_name'] ?? ucfirst($item['category'] ?? ''))->filter()->unique()->sort()->values();
            $prodSeries = collect($products)->map(fn($item) => $item['series'] ?? '')->filter()->unique()->sort()->values();
            $prodGstRates = collect($products)->map(fn($item) => (string) ($item['gst_rate'] ?? 12))->unique()->sort(SORT_NUMERIC)->values();
        @endphp
        <div class="p-4 border-b border-slate-800 bg-slate-900/40 flex flex-wrap items-center gap-2.5">
            <div class="relative flex-1 min-w-[200px]">
                <input type="search" data-filter-search placeholder="Search product name, SKU, series, material..." class="w-full pl-9 pr-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white placeholder-slate-400 focus:outline-none focus:border-red-500">
                <svg class="size-3.5 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </div>
            <select data-filter-select="category" class="px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white">
                <option value="all">All Categories</option>
                @foreach($prodCategories as $catLabel)
                    <option value="{{ strtolower($catLabel) }}">{{ $catLabel }}</option>
                @endforeach
            </select>
            <select data-filter-select="series" class="px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white">
                <option value="all">All Series</option>
                @foreach($prodSeries as $serLabel)
                    <option value="{{ strtolower($serLabel) }}">{{ $serLabel }}</option>
                @endforeach
            </select>
            <select data-filter-select="stock" class="px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white">
                <option value="all">All Stock</option>
                <option value="in_stock">In Stock</option>
                <option value="out_of_stock">Out of Stock</option>
            </select>
            <select data-filter-select="home" class="px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white">
                <option value="all">Home &amp; Store (All)</option>
                <option value="show">Home: Show</option>
                <option value="hide">Home: Hide</option>
            </select>
            <select data-filter-select="induction" class="px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white">
                <option value="all">Induction (All)</option>
                <option value="yes">Induction Ready</option>
                <option value="no">Non-Induction</option>
            </select>
            <select data-filter-select="gst" class="px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white">
                <option value="all">All GST Slabs</option>
                @foreach($prodGstRates as $gr)
                    <option value="{{ $gr }}">{{ $gr }}% GST</option>
                @endforeach
            </select>
            <span data-filter-count class="text-[11px] font-mono px-2.5 py-1.5 rounded-lg bg-slate-800 text-slate-300 border border-slate-700"></span>
            <button type="button" data-filter-reset class="px-3 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-xs font-semibold text-slate-300 border border-slate-700 cursor-pointer">Reset</button>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-300">
                <thead class="text-xs uppercase bg-slate-800/80 text-slate-400 border-b border-slate-800">
                    <tr>
                        <th class="py-4 px-4 font-semibold">Image & Product</th>
                        <th class="py-4 px-4 font-semibold">Category</th>
                        <th class="py-4 px-4 font-semibold">Price</th>
                        <th class="py-4 px-4 font-semibold">Home Default & Visibility</th>
                        <th class="py-4 px-4 font-semibold">Stock</th>
                        <th class="py-4 px-4 font-semibold text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800">
                    @forelse($products as $p)
                        @php
                            $rowCatName = $p['category_name'] ?? ucfirst($p['category'] ?? '');
                            $rowShowHome = !empty($p['show_on_home'] ?? true) ? 'show' : 'hide';
                        @endphp
                        <tr data-filter-item
                            data-search="{{ ($p['sku'] ?? '') . ' ' . ($p['name'] ?? '') . ' ' . ($p['series'] ?? '') . ' ' . ($p['product_type'] ?? '') . ' ' . ($p['material'] ?? '') }}"
                            data-filter-category="{{ strtolower($rowCatName) }}"
                            data-filter-series="{{ strtolower($p['series'] ?? '') }}"
                            data-filter-stock="{{ ($p['in_stock'] ?? true) ? 'in_stock' : 'out_of_stock' }}"
                            data-filter-home="{{ $rowShowHome }}"
                            data-filter-induction="{{ !empty($p['induction_compatible']) ? 'yes' : 'no' }}"
                            data-filter-gst="{{ (string) ($p['gst_rate'] ?? 12) }}"
                            class="hover:bg-slate-800/40 transition-colors">
                            <td class="py-3.5 px-4">
                                <div class="flex items-center gap-3">
                                    <img src="{{ asset($p['image'] ?? '/images/bright_kadai.jpg') }}" alt="{{ $p['name'] }}" class="size-14 rounded-xl object-cover bg-white p-1 border border-slate-700 shrink-0">
                                    <div class="min-w-0">
                                        <div class="font-bold text-white text-base">{{ $p['name'] }}</div>
                                        <div class="text-xs text-slate-400 mt-0.5 line-clamp-1">{{ $p['subtitle'] ?? $p['material'] ?? '' }}</div>
                                        <div class="text-[11px] text-slate-500 mt-1 flex items-center gap-2">
                                            <span>Size: {{ $p['diameter'] ?? 'Standard' }}</span>
                                            <span>•</span>
                                            <span>Thickness: {{ $p['thickness'] ?? '2.5mm' }}</span>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="px-2.5 py-1 rounded-lg text-xs font-semibold bg-slate-800 text-slate-300 border border-slate-700">
                                    {{ $p['category_name'] ?? ucfirst($p['category'] ?? '') }}
                                </span>
                                <div class="text-[11px] text-amber-300 mt-1 font-semibold">
                                    {{ $p['series'] ?? 'Classic Series' }} • {{ $p['product_type'] ?? 'Cookware' }}
                                </div>
                                <div class="text-[10px] text-slate-400 mt-0.5">
                                    {{ count($p['variants'] ?? []) ?: 1 }} size(s)
                                    @if(!empty($p['induction_compatible'])) • ⚡ Induction @endif
                                    @if(!empty($p['iso_certified'])) • ISO @endif
                                </div>
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="font-bold text-white text-base">₹{{ number_format($p['price']) }}</div>
                                @if(!empty($p['original_price']))
                                    <div class="text-xs text-slate-500 line-through">₹{{ number_format($p['original_price']) }}</div>
                                @endif
                                <div class="mt-1">
                                    <span class="px-2 py-0.5 rounded text-[10px] font-mono font-bold bg-amber-500/15 text-amber-300 border border-amber-500/30">
                                        {{ rtrim(rtrim(number_format((float) ($p['gst_rate'] ?? 12), 2), '0'), '.') }}% GST{{ ($p['gst_custom_rate'] ?? null) !== null ? ' (Custom)' : '' }}
                                    </span>
                                </div>
                            </td>
                            <td class="py-3.5 px-4">
                                @php
                                    $isDefaultHome = (int) ($settings['default_home_product_id'] ?? 9) === (int) ($p['id'] ?? 0);
                                    $showOnHome = !empty($p['show_on_home'] ?? true);
                                    $isVisible = !empty($p['is_visible'] ?? true);
                                @endphp
                                <div class="flex flex-col gap-1.5 items-start">
                                    @if($isDefaultHome)
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-[11px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/40">
                                            ★ Default on Home
                                        </span>
                                    @else
                                        <form action="{{ route('admin.products.make-default', $p['id']) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="px-2.5 py-1 rounded-lg text-[11px] font-semibold bg-slate-800 hover:bg-amber-600 text-slate-300 hover:text-white border border-slate-700 transition-colors cursor-pointer">
                                                ☆ Make Default
                                            </button>
                                        </form>
                                    @endif

                                    <div class="flex items-center gap-1.5">
                                        <form action="{{ route('admin.products.toggle-visibility', $p['id']) }}" method="POST" class="inline">
                                            @csrf
                                            <input type="hidden" name="field" value="show_on_home">
                                            <button type="submit" class="px-2 py-0.5 rounded text-[10px] font-bold cursor-pointer border transition-colors {{ $showOnHome ? 'bg-emerald-500/15 text-emerald-300 border-emerald-500/30 hover:bg-emerald-500/25' : 'bg-slate-800 text-slate-400 border-slate-700 hover:text-white' }}" title="Toggle whether this product appears on the Home screen">
                                                Home: {{ $showOnHome ? 'Show' : 'Hide' }}
                                            </button>
                                        </form>

                                        <form action="{{ route('admin.products.toggle-visibility', $p['id']) }}" method="POST" class="inline">
                                            @csrf
                                            <input type="hidden" name="field" value="is_visible">
                                            <button type="submit" class="px-2 py-0.5 rounded text-[10px] font-bold cursor-pointer border transition-colors {{ $isVisible ? 'bg-blue-500/15 text-blue-300 border-blue-500/30 hover:bg-blue-500/25' : 'bg-rose-950/60 text-rose-300 border-rose-500/30' }}" title="Toggle storefront catalog visibility">
                                                Store: {{ $isVisible ? 'Show' : 'Hide' }}
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3.5 px-4">
                                @if($p['in_stock'] ?? true)
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">
                                        <span class="size-1.5 rounded-full bg-emerald-400"></span>
                                        In Stock
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-rose-500/10 text-rose-400 border border-rose-500/20">
                                        <span class="size-1.5 rounded-full bg-rose-400"></span>
                                        Out of Stock
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.products.edit', $p['id']) }}" class="px-3 py-1.5 rounded-lg bg-blue-600/10 hover:bg-blue-600/20 text-blue-400 hover:text-blue-300 text-xs font-semibold border border-blue-500/20 transition-colors">
                                        Edit
                                    </a>
                                    <form action="{{ route('admin.products.duplicate', $p['id']) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="px-3 py-1.5 rounded-lg bg-slate-700/60 hover:bg-slate-700 text-slate-200 text-xs font-semibold border border-slate-600 transition-colors cursor-pointer" title="Clone product to edit SKU/sizes">
                                            Duplicate
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.products.delete', $p['id']) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this product?');" class="inline">
                                        @csrf
                                        <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-600/10 hover:bg-rose-600/20 text-rose-400 hover:text-rose-300 text-xs font-semibold border border-rose-500/20 transition-colors">
                                            Delete
                                        </button>
                                    </form>
                                    <a href="{{ route('product.show', $p['slug']) }}" target="_blank" class="p-1.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-400 hover:text-white transition-colors" title="View on Storefront">
                                        <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                        </svg>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-slate-400">
                                <p class="text-base font-semibold">No products found in the catalog.</p>
                                <p class="text-xs text-slate-500 mt-1">Click "Add New Product" or reset to official Bright Home defaults.</p>
                            </td>
                        </tr>
                    @endforelse
                    <tr data-filter-empty class="hidden">
                        <td colspan="6" class="py-10 text-center text-xs text-slate-400">
                            No products match the active search or filter criteria.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
