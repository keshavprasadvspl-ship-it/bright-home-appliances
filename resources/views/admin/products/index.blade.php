@extends('admin.layout')

@section('title', 'Manage Products')
@section('page_title', 'Products & 3D Catalog Management')

@section('content')
<div class="space-y-6">

    <!-- Header Actions -->
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div>
            <h3 class="text-xl font-bold text-white">All Cookware & Appliances</h3>
            <p class="text-xs text-slate-400 mt-1">Manage specifications, images, pricing, stock availability, 3D model assignments, and bulk Excel (.xlsx/.csv) import/export.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2.5">
            <button type="button" onclick="document.getElementById('excel-import-panel').classList.toggle('hidden')" class="px-4 py-2.5 rounded-xl bg-emerald-600/20 hover:bg-emerald-600 text-emerald-300 hover:text-white border border-emerald-500/40 font-semibold text-xs sm:text-sm transition-all flex items-center gap-2 cursor-pointer">
                <span>📊 Upload / Export Excel</span>
            </button>
            <a href="{{ route('admin.products.create') }}" class="px-5 py-2.5 rounded-xl bg-red-600 hover:bg-red-500 text-white font-semibold text-xs sm:text-sm transition-all shadow-lg shadow-red-600/30 flex items-center gap-2">
                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                </svg>
                <span>Add New Product</span>
            </a>
        </div>
    </div>

    <!-- Excel Bulk Upload / Template / Export Panel -->
    <div id="excel-import-panel" class="hidden rounded-2xl bg-[#1E293B] border border-emerald-500/30 p-5 sm:p-6 shadow-xl space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-800 pb-3">
            <div>
                <h4 class="font-bold text-base text-white">Bulk Upload &amp; Update Products via Excel (.xlsx / .csv)</h4>
                <p class="text-xs text-slate-400 mt-0.5">Download the sample template or export your current catalog, edit products &amp; image paths in Excel, and upload to bulk create/update.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2 shrink-0">
                <a href="{{ route('admin.products.excel-template') }}" class="px-3.5 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-amber-300 border border-amber-500/30 text-xs font-semibold transition-colors">
                    ⬇ Sample Template (.xlsx)
                </a>
                <a href="{{ route('admin.products.excel-export') }}" class="px-3.5 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-emerald-300 border border-emerald-500/30 text-xs font-semibold transition-colors">
                    ⬇ Export Catalog (.xlsx)
                </a>
                <a href="{{ route('admin.products.excel-export', ['format' => 'csv']) }}" class="px-3 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 border border-slate-700 text-xs font-semibold transition-colors">
                    CSV
                </a>
            </div>
        </div>

        <form action="{{ route('admin.products.excel-import') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
            @csrf
            <div class="md:col-span-6">
                <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5">Choose Excel (.xlsx) or CSV File *</label>
                <input type="file" name="excel_file" required accept=".xlsx,.csv,.txt,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,text/csv" class="w-full text-xs text-slate-300 bg-slate-900 border border-slate-700 rounded-xl p-2 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-emerald-600 file:text-white hover:file:bg-emerald-500">
            </div>
            <div class="md:col-span-4">
                <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5">Import Mode</label>
                <select name="import_mode" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white focus:outline-none focus:border-emerald-500">
                    <option value="upsert">Create New &amp; Update Matching (ID / SKU / Slug)</option>
                    <option value="create_only">Create All Rows as New Products</option>
                </select>
            </div>
            <div class="md:col-span-2">
                <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs uppercase tracking-wider cursor-pointer transition-colors shadow-lg shadow-emerald-600/20">
                    ⬆ Upload &amp; Import
                </button>
            </div>
        </form>
        <p class="text-[11px] text-slate-400">
            Required columns: <code class="text-slate-200">name</code>, <code class="text-slate-200">price</code>. Optional: <code class="text-slate-200">id, sku, subtitle, category, series, product_type, original_price, gst_rate, diameter, thickness, weight, material, induction_compatible (yes/no), in_stock, image, gallery_images (separate with |), description, benefits (separate with |)</code>.
        </p>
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
                                    @if(!empty($p['iso_certified'])) • ISI @endif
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
                                <div class="flex items-center justify-end gap-1.5 flex-wrap">
                                    <button type="button"
                                            onclick="openQuickImageModal({{ (int) $p['id'] }}, @js($p['name'] ?? ''), @js($p['image'] ?? '/images/bright_kadai.jpg'), @js(is_array($p['images'] ?? null) ? $p['images'] : [($p['image'] ?? '/images/bright_kadai.jpg')]))"
                                            class="px-2.5 py-1.5 rounded-lg bg-amber-500/15 hover:bg-amber-500/30 text-amber-300 text-xs font-semibold border border-amber-500/30 transition-colors cursor-pointer"
                                            title="Update, Reorder or Remove Images">
                                        🖼 Images ({{ count($p['images'] ?? []) ?: 1 }})
                                    </button>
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

<!-- Quick Product Image Update / Remove / Media Picker Modal -->
<div id="quick-image-modal" class="hidden fixed inset-0 z-50 bg-black/75 backdrop-blur-xs flex items-center justify-center p-4 overflow-y-auto">
    <div class="w-full max-w-3xl rounded-2xl bg-[#1E293B] border border-slate-700 shadow-2xl overflow-hidden my-auto">
        <div class="px-6 py-4 border-b border-slate-800 flex items-center justify-between bg-slate-900/60">
            <div>
                <h4 class="font-bold text-base text-white">Manage Product Images</h4>
                <p id="qim-product-title" class="text-xs text-amber-300 font-semibold mt-0.5"></p>
            </div>
            <button type="button" onclick="closeQuickImageModal()" class="px-3 py-1 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-300 text-xs font-bold cursor-pointer">Close ✕</button>
        </div>

        <form id="qim-form" action="" method="POST" enctype="multipart/form-data" class="p-6 space-y-5 max-h-[82vh] overflow-y-auto">
            @csrf

            <!-- Active Images Grid with Set Primary / Reorder / Remove -->
            <div>
                <div class="flex items-center justify-between mb-2">
                    <label class="text-xs font-semibold text-slate-300 uppercase tracking-wider">Current Images (First image = Primary)</label>
                    <button type="button" onclick="clearAllQuickImages()" class="text-[11px] font-bold text-rose-400 hover:text-rose-300 cursor-pointer">Remove All Gallery Images</button>
                </div>
                <div id="qim-gallery-grid" class="grid grid-cols-2 sm:grid-cols-4 gap-3"></div>
            </div>

            <!-- Update Primary URL or Upload Replacement -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-3 border-t border-slate-800">
                <div>
                    <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5">Set Primary Image URL (Optional)</label>
                    <div class="flex gap-1.5">
                        <input type="text" name="primary_image" id="qim-primary-input" placeholder="/images/..." class="flex-1 px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-xs font-mono text-white">
                        <button type="button" onclick="document.getElementById('qim-primary-input').value=''" class="px-2.5 py-1 rounded-lg bg-slate-800 text-slate-400 hover:text-white text-xs cursor-pointer" title="Clear">✕</button>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5">Upload New Primary Photo</label>
                    <input type="file" name="image_file" accept="image/*" class="w-full text-xs text-slate-400 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-slate-800 file:text-slate-200 hover:file:bg-slate-700">
                </div>
            </div>

            <!-- Upload Extra Gallery Files + Paste Extra URLs -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5">Add Extra Gallery URLs (One per line)</label>
                    <textarea name="extra_urls" rows="2" placeholder="/images/angle2.jpg" class="w-full px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-xs font-mono text-white"></textarea>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5">Upload Multiple Gallery Photos</label>
                    <input type="file" name="gallery_files[]" multiple accept="image/*" class="w-full text-xs text-slate-400 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-slate-800 file:text-slate-200 hover:file:bg-slate-700">
                </div>
            </div>

            <!-- Media Library Quick Picker -->
            @if(!empty($mediaFiles))
                <div class="pt-3 border-t border-slate-800">
                    <span class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Pick Existing Image from Media Library (Click to Add)</span>
                    <div class="grid grid-cols-4 sm:grid-cols-6 md:grid-cols-8 gap-2 max-h-36 overflow-y-auto p-2 rounded-xl bg-slate-900/70 border border-slate-800">
                        @foreach($mediaFiles as $mFile)
                            <button type="button" onclick="addQuickGalleryImage(@js($mFile['url']))" class="group relative aspect-square rounded-lg overflow-hidden bg-white border border-slate-700 hover:border-amber-400 cursor-pointer" title="Add {{ $mFile['name'] }}">
                                <img src="{{ asset($mFile['url']) }}" alt="{{ $mFile['name'] }}" loading="lazy" class="size-full object-cover">
                                <span class="hidden group-hover:flex absolute inset-0 bg-black/60 text-white text-[9px] font-bold items-center justify-center">+ Add</span>
                            </button>
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="pt-3 border-t border-slate-800 flex items-center justify-end gap-3">
                <button type="button" onclick="closeQuickImageModal()" class="px-4 py-2 rounded-xl bg-slate-800 text-slate-300 text-xs font-semibold cursor-pointer">Cancel</button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-red-600 hover:bg-red-500 text-white text-xs font-bold uppercase tracking-wider cursor-pointer shadow-lg">Save Image Changes</button>
            </div>
        </form>
    </div>
</div>

<script>
let qimImages = [];
const qimUpdateUrlBase = @json(url('/admin/products'));

function openQuickImageModal(id, name, primaryImg, imagesArr) {
    const list = Array.isArray(imagesArr) ? imagesArr.filter(Boolean) : [];
    if (primaryImg && !list.includes(primaryImg)) {
        list.unshift(primaryImg);
    }
    qimImages = [...new Set(list)];
    document.getElementById('qim-product-title').textContent = name;
    document.getElementById('qim-form').action = qimUpdateUrlBase + '/' + id + '/images';
    document.getElementById('qim-primary-input').value = '';
    renderQuickImageGrid();
    document.getElementById('quick-image-modal').classList.remove('hidden');
}

function closeQuickImageModal() {
    document.getElementById('quick-image-modal').classList.add('hidden');
}

function addQuickGalleryImage(url) {
    if (url && !qimImages.includes(url)) {
        qimImages.push(url);
        renderQuickImageGrid();
    }
}

function clearAllQuickImages() {
    qimImages = [];
    document.getElementById('qim-primary-input').value = '';
    renderQuickImageGrid();
}

function setQuickPrimary(idx) {
    if (idx > 0 && idx < qimImages.length) {
        const [picked] = qimImages.splice(idx, 1);
        qimImages.unshift(picked);
        renderQuickImageGrid();
    }
}

function removeQuickImage(idx) {
    qimImages.splice(idx, 1);
    renderQuickImageGrid();
}

function renderQuickImageGrid() {
    const grid = document.getElementById('qim-gallery-grid');
    if (!qimImages.length) {
        grid.innerHTML = '<div class="col-span-full py-5 text-center text-xs text-slate-400 border border-dashed border-slate-700 rounded-xl">No existing images kept — upload a photo or add a URL below.</div>';
        return;
    }
    grid.innerHTML = qimImages.map((imgUrl, idx) => `
        <div class="p-2 rounded-xl bg-slate-900 border ${idx === 0 ? 'border-amber-500/70' : 'border-slate-700'} space-y-2">
            <input type="hidden" name="existing_images[]" value="${imgUrl.replace(/"/g, '&quot;')}">
            <div class="relative aspect-square rounded-lg overflow-hidden bg-white">
                <img src="${imgUrl}" alt="Product Image" class="size-full object-cover">
                ${idx === 0 ? '<span class="absolute top-1 left-1 px-1.5 py-0.5 rounded bg-amber-500 text-slate-950 text-[9px] font-extrabold uppercase">Primary</span>' : ''}
            </div>
            <div class="flex items-center justify-between gap-1">
                ${idx > 0 ? `<button type="button" onclick="setQuickPrimary(${idx})" class="flex-1 py-1 rounded bg-slate-800 hover:bg-amber-600 text-[10px] font-bold text-slate-200 cursor-pointer">★ Primary</button>` : '<span class="flex-1 text-[10px] text-amber-300 font-semibold text-center">Main</span>'}
                <button type="button" onclick="removeQuickImage(${idx})" class="px-2 py-1 rounded bg-rose-950 hover:bg-rose-600 text-rose-300 hover:text-white text-[10px] font-bold cursor-pointer" title="Remove image">✕</button>
            </div>
        </div>
    `).join('');
}
</script>
@endsection
