@extends('admin.layout')

@section('title', 'Admin Dashboard Overview')
@section('page_title', 'Overview & Storefront Metrics')

@section('content')
@php
    $stats = $stats ?? [];
    $products = $products ?? [];
    $adminDashUrl = static fn (string $name, string $path) => \Illuminate\Support\Facades\Route::has($name) ? route($name) : url($path);
@endphp
<div class="space-y-6">

    <!-- Hero Welcome Banner -->
    <div class="p-6 md:p-8 rounded-2xl bg-gradient-to-r from-slate-800 to-slate-850 border border-slate-700/80 shadow-xl relative overflow-hidden">
        <div class="absolute -right-12 -top-12 size-64 rounded-full bg-red-600/10 blur-3xl pointer-events-none"></div>
        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="max-w-2xl">
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-semibold bg-red-500/10 text-red-400 border border-red-500/20 mb-3">
                    <span class="size-1.5 rounded-full bg-red-500"></span>
                    Live Continuous 3D Experience Engine
                </span>
                <h2 class="text-2xl md:text-3xl font-extrabold text-white tracking-tight">
                    Welcome to {{ $settings['brand_name'] ?? 'Bright Home Appliances' }}
                </h2>
                <p class="text-slate-400 text-sm mt-1.5 leading-relaxed">
                    {{ $settings['brand_tagline'] ?? 'Trust, Quality & Innovation in Indian Kitchens' }}. Manage your product catalog, tune your 3D procedural WebGL engine, and customize theme colors dynamically in real time.
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-3">
                <a href="{{ $adminDashUrl('admin.settings', '/admin/settings') }}" class="px-5 py-2.5 rounded-xl bg-red-600 hover:bg-red-500 text-white font-semibold text-sm transition-all shadow-lg shadow-red-600/30 flex items-center gap-2">
                    <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" />
                    </svg>
                    <span>Customize Theme & Colors</span>
                </a>
                <a href="{{ $adminDashUrl('admin.products.create', '/admin/products/create') }}" class="px-4 py-2.5 rounded-xl bg-slate-700/80 hover:bg-slate-700 text-slate-200 font-semibold text-sm transition-colors border border-slate-600 flex items-center gap-2">
                    <svg class="size-4 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>
                    <span>Add Product</span>
                </a>
                <a href="{{ $adminDashUrl('admin.deploy', '/admin/deploy') }}" class="px-4 py-2.5 rounded-xl bg-slate-700/80 hover:bg-slate-700 text-slate-200 font-semibold text-sm transition-colors border border-slate-600 flex items-center gap-2">
                    <span>Git Deploy &amp; Backup</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Operations & Git Quick Bar -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <a href="{{ $adminDashUrl('admin.orders', '/admin/orders') }}" class="p-4 rounded-2xl bg-[#1E293B] border border-slate-800 hover:border-slate-700 transition-colors flex items-center justify-between">
            <div>
                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider block">Customer Orders</span>
                <span class="text-2xl font-extrabold text-white mt-1 block">{{ $stats['orders_count'] ?? 0 }}</span>
                <span class="text-xs text-amber-400 mt-0.5 block">{{ $stats['pending_orders'] ?? 0 }} pending</span>
            </div>
            <span class="text-xs px-2.5 py-1 rounded-lg bg-slate-800 text-slate-300 font-semibold">Manage →</span>
        </a>

        <a href="{{ $adminDashUrl('admin.orders', '/admin/orders') }}" class="p-4 rounded-2xl bg-[#1E293B] border border-slate-800 hover:border-slate-700 transition-colors flex items-center justify-between">
            <div>
                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider block">Leads &amp; Warranties</span>
                <span class="text-2xl font-extrabold text-white mt-1 block">{{ $stats['inquiries_count'] ?? 0 }}</span>
                <span class="text-xs text-emerald-400 mt-0.5 block">{{ $stats['warranties_count'] ?? 0 }} warranties</span>
            </div>
            <span class="text-xs px-2.5 py-1 rounded-lg bg-slate-800 text-slate-300 font-semibold">View →</span>
        </a>

        <a href="{{ $adminDashUrl('admin.coupons', '/admin/coupons') }}" class="p-4 rounded-2xl bg-[#1E293B] border border-slate-800 hover:border-slate-700 transition-colors flex items-center justify-between">
            <div>
                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider block">Active Coupons</span>
                <span class="text-2xl font-extrabold text-white mt-1 block">{{ $stats['active_coupons'] ?? 0 }}</span>
                <span class="text-xs text-slate-400 mt-0.5 block">Free ship ≥ Rs. {{ $settings['free_shipping_min'] ?? 999 }}</span>
            </div>
            <span class="text-xs px-2.5 py-1 rounded-lg bg-slate-800 text-slate-300 font-semibold">Edit →</span>
        </a>

        <a href="{{ $adminDashUrl('admin.deploy', '/admin/deploy') }}" class="p-4 rounded-2xl bg-[#1E293B] border border-slate-800 hover:border-slate-700 transition-colors flex items-center justify-between">
            <div>
                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider block">Git Branch ({{ $settings['git_branch'] ?? 'main' }})</span>
                <span class="text-lg font-extrabold text-emerald-400 mt-1 block font-mono">{{ $stats['latest_deploy']['commit'] ?? 'Ready' }}</span>
                <span class="text-xs text-slate-400 mt-0.5 block truncate max-w-[160px]">{{ $stats['latest_deploy']['timestamp'] ?? 'No deploy logged' }}</span>
            </div>
            <span class="text-xs px-2.5 py-1 rounded-lg bg-red-600/20 text-red-300 border border-red-500/30 font-semibold">Deploy →</span>
        </a>
    </div>

    <!-- Metric Cards Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Metric 1: Products -->
        <div class="p-5 rounded-2xl bg-[#1E293B] border border-slate-800 flex items-center justify-between">
            <div>
                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider block">Total Catalog Items</span>
                <span class="text-3xl font-extrabold text-white mt-1 block">{{ count($products) }}</span>
                <span class="text-xs text-emerald-400 mt-1 block font-medium">All with 3D model mapping</span>
            </div>
            <div class="size-12 rounded-xl bg-blue-500/10 text-blue-400 flex items-center justify-center">
                <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                </svg>
            </div>
        </div>

        <!-- Metric 2: 3D Scale Factor -->
        <div class="p-5 rounded-2xl bg-[#1E293B] border border-slate-800 flex items-center justify-between">
            <div>
                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider block">3D Model Scale</span>
                <span class="text-3xl font-extrabold text-white mt-1 block">{{ $settings['model_scale'] ?? 0.78 }}x</span>
                <span class="text-xs text-emerald-400 mt-1 block font-medium">Smoothness: {{ $settings['transition_smoothness'] ?? 0.055 }}</span>
            </div>
            <div class="size-12 rounded-xl bg-purple-500/10 text-purple-400 flex items-center justify-center">
                <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4" />
                </svg>
            </div>
        </div>

        <!-- Metric 3: Active Brand Color -->
        <div class="p-5 rounded-2xl bg-[#1E293B] border border-slate-800 flex items-center justify-between">
            <div>
                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider block">Primary Brand Color</span>
                <div class="flex items-center gap-2 mt-1">
                    <span class="size-6 rounded-md shadow-sm border border-white/20 shrink-0" style="background-color: {{ $settings['primary_color'] ?? '#ED1C24' }};"></span>
                    <span class="text-xl font-bold font-mono text-white">{{ $settings['primary_color'] ?? '#ED1C24' }}</span>
                </div>
                <span class="text-xs text-slate-400 mt-1 block">Accent: {{ $settings['accent_color'] ?? '#FFB900' }}</span>
            </div>
            <div class="size-12 rounded-xl bg-red-500/10 text-red-400 flex items-center justify-center">
                <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01" />
                </svg>
            </div>
        </div>

        <!-- Metric 4: Active Font -->
        <div class="p-5 rounded-2xl bg-[#1E293B] border border-slate-800 flex items-center justify-between">
            <div>
                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider block">Heading Typography</span>
                <span class="text-2xl font-extrabold text-white mt-1 block" style="font-family: {{ $settings['font_heading'] ?? 'Raleway' }}, sans-serif;">
                    {{ $settings['font_heading'] ?? 'Raleway' }}
                </span>
                <span class="text-xs text-slate-400 mt-1 block">Body: {{ $settings['font_body'] ?? 'Inter' }}</span>
            </div>
            <div class="size-12 rounded-xl bg-amber-500/10 text-amber-400 flex items-center justify-center">
                <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 5h12M9 5v14m0 0h3m-3 0H6" />
                </svg>
            </div>
        </div>
    </div>

    <!-- Products Quick Overview Table -->
    <div data-admin-filter-group class="rounded-2xl bg-[#1E293B] border border-slate-800 overflow-hidden shadow-lg">
        @php
            $dashCategories = collect($products)->map(fn($item) => $item['category_name'] ?? ucfirst($item['category'] ?? ''))->filter()->unique()->sort()->values();
            $dashModels = collect($products)->map(fn($item) => $item['model_key'] ?? 'kadhai')->filter()->unique()->sort()->values();
        @endphp
        <div class="p-5 border-b border-slate-800 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-2">
                    <h3 class="font-bold text-lg text-white">Active Catalog Products</h3>
                    <span data-filter-count class="text-[11px] font-mono px-2 py-0.5 rounded bg-slate-800 text-slate-300 border border-slate-700"></span>
                </div>
                <p class="text-xs text-slate-400 mt-0.5">Bright Home Appliances products loaded in the continuous 3D showcase and store catalog.</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ $adminDashUrl('admin.products', '/admin/products') }}" class="text-xs text-slate-300 hover:text-white px-3 py-1.5 rounded-lg bg-slate-800 hover:bg-slate-700 transition-colors">
                    Manage All ({{ count($products) }}) →
                </a>
                <a href="{{ $adminDashUrl('admin.products.create', '/admin/products/create') }}" class="text-xs bg-red-600 hover:bg-red-500 text-white font-semibold px-3 py-1.5 rounded-lg transition-colors flex items-center gap-1.5">
                    <span>+ Add Product</span>
                </a>
            </div>
        </div>
        <div class="px-5 py-3 border-b border-slate-800 bg-slate-900/40 flex flex-wrap items-center gap-2.5">
            <input type="search" data-filter-search placeholder="Search product, SKU, series, material..." class="flex-1 min-w-[180px] px-3 py-1.5 rounded-lg bg-slate-900 border border-slate-700 text-xs text-white placeholder-slate-400">
            <select data-filter-select="category" class="px-2.5 py-1.5 rounded-lg bg-slate-900 border border-slate-700 text-xs text-white">
                <option value="all">All Categories</option>
                @foreach($dashCategories as $dc)
                    <option value="{{ strtolower($dc) }}">{{ $dc }}</option>
                @endforeach
            </select>
            <select data-filter-select="model" class="px-2.5 py-1.5 rounded-lg bg-slate-900 border border-slate-700 text-xs text-white">
                <option value="all">All 3D Models</option>
                @foreach($dashModels as $dm)
                    <option value="{{ strtolower($dm) }}">{{ $dm }}</option>
                @endforeach
            </select>
            <select data-filter-select="stock" class="px-2.5 py-1.5 rounded-lg bg-slate-900 border border-slate-700 text-xs text-white">
                <option value="all">All Stock</option>
                <option value="in_stock">In Stock</option>
                <option value="out_of_stock">Out of Stock</option>
            </select>
            <button type="button" data-filter-reset class="px-2.5 py-1.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-xs text-slate-300 border border-slate-700 cursor-pointer">Reset</button>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-300">
                <thead class="text-xs uppercase bg-slate-800/60 text-slate-400 border-b border-slate-800">
                    <tr>
                        <th class="py-3.5 px-4 font-semibold">Product</th>
                        <th class="py-3.5 px-4 font-semibold">Category</th>
                        <th class="py-3.5 px-4 font-semibold">Price</th>
                        <th class="py-3.5 px-4 font-semibold">3D Model</th>
                        <th class="py-3.5 px-4 font-semibold">Status</th>
                        <th class="py-3.5 px-4 font-semibold text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800">
                    @foreach($products as $p)
                        @php($dashCat = $p['category_name'] ?? ucfirst($p['category'] ?? ''))
                        <tr data-filter-item
                            data-search="{{ ($p['name'] ?? '') . ' ' . ($p['subtitle'] ?? '') . ' ' . ($p['material'] ?? '') . ' ' . ($p['series'] ?? '') . ' ' . ($p['sku'] ?? '') }}"
                            data-filter-category="{{ strtolower($dashCat) }}"
                            data-filter-model="{{ strtolower($p['model_key'] ?? 'kadhai') }}"
                            data-filter-stock="{{ ($p['in_stock'] ?? true) ? 'in_stock' : 'out_of_stock' }}"
                            class="hover:bg-slate-800/40 transition-colors">
                            <td class="py-3 px-4">
                                <div class="flex items-center gap-3">
                                    <img src="{{ asset($p['image'] ?? '/images/bright_kadai.jpg') }}" alt="{{ $p['name'] }}" class="size-11 rounded-lg object-cover bg-white p-0.5 border border-slate-700 shrink-0">
                                    <div class="min-w-0">
                                        <div class="font-semibold text-white truncate max-w-xs">{{ $p['name'] }}</div>
                                        <div class="text-xs text-slate-400 truncate max-w-xs">{{ $p['subtitle'] ?? $p['material'] ?? '' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3 px-4">
                                <span class="px-2.5 py-1 rounded-md text-xs font-medium bg-slate-800 text-slate-300 border border-slate-700">
                                    {{ $p['category_name'] ?? ucfirst($p['category'] ?? '') }}
                                </span>
                            </td>
                            <td class="py-3 px-4 font-bold text-white">
                                ₹{{ number_format($p['price']) }}
                                @if(!empty($p['original_price']))
                                    <span class="text-xs font-normal text-slate-500 line-through ml-1">₹{{ number_format($p['original_price']) }}</span>
                                @endif
                            </td>
                            <td class="py-3 px-4">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-semibold bg-red-500/10 text-red-400 border border-red-500/20 font-mono">
                                    <span class="size-1.5 rounded-full bg-red-400"></span>
                                    {{ $p['model_key'] ?? 'kadhai' }}
                                </span>
                            </td>
                            <td class="py-3 px-4">
                                @if($p['in_stock'] ?? true)
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-xs font-medium bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">
                                        In Stock
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-xs font-medium bg-rose-500/10 text-rose-400 border border-rose-500/20">
                                        Out of Stock
                                    </span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-right space-x-2">
                                <a href="{{ route('admin.products.edit', $p['id']) }}" class="text-xs text-blue-400 hover:text-blue-300 font-medium hover:underline">
                                    Edit
                                </a>
                                <span class="text-slate-600">|</span>
                                <a href="{{ route('product.show', $p['slug']) }}" target="_blank" class="text-xs text-slate-400 hover:text-white font-medium hover:underline">
                                    View ↗
                                </a>
                            </td>
                        </tr>
                    @endforeach
                    <tr data-filter-empty class="hidden">
                        <td colspan="6" class="py-8 text-center text-xs text-slate-400">No catalog products match your search or filter.</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
