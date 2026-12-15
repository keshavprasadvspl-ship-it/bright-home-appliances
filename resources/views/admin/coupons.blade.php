@extends('admin.layout')

@section('title', 'Coupons, Shipping & GST Manager')
@section('page_title', 'Promo Coupons, Shipping & GST Rules')

@section('content')
<div class="space-y-6">
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Create Coupon & Shipping Rule -->
    <div class="space-y-6">
        <div class="p-6 rounded-2xl bg-[#1E293B] border border-slate-800">
            <h3 class="text-base font-bold text-white mb-4">Add or Update Promo Coupon</h3>
            <form action="{{ route('admin.coupons.store') }}" method="POST" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-xs text-slate-400 mb-1">Coupon Code</label>
                    <input type="text" name="code" placeholder="e.g. FESTIVE15" required class="w-full px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-sm uppercase font-mono text-white">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs text-slate-400 mb-1">Discount Type</label>
                        <select name="type" class="w-full px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-sm text-white">
                            <option value="percent">Percentage (%)</option>
                            <option value="flat">Flat Amount (Rs.)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs text-slate-400 mb-1">Value</label>
                        <input type="number" step="0.01" name="value" placeholder="15" required class="w-full px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-sm text-white">
                    </div>
                </div>
                <div>
                    <label class="block text-xs text-slate-400 mb-1">Minimum Order Subtotal (Rs.)</label>
                    <input type="number" step="1" name="min_order" value="0" class="w-full px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-sm text-white">
                </div>
                <div>
                    <label class="block text-xs text-slate-400 mb-1">Description</label>
                    <input type="text" name="description" placeholder="15% off festive kitchenware upgrade" class="w-full px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-sm text-white">
                </div>
                <label class="flex items-center gap-2 text-xs text-slate-300 cursor-pointer pt-1">
                    <input type="checkbox" name="is_active" value="1" checked class="rounded bg-slate-800 border-slate-700 text-red-600">
                    <span>Active in Storefront Checkout</span>
                </label>
                <button type="submit" class="w-full py-2.5 rounded-xl bg-red-600 hover:bg-red-500 text-white text-sm font-semibold cursor-pointer">
                    Save Coupon
                </button>
            </form>
        </div>

        <div class="p-6 rounded-2xl bg-[#1E293B] border border-slate-800">
            <h3 class="text-base font-bold text-white mb-2">Free Shipping Threshold</h3>
            <p class="text-xs text-slate-400 mb-4">Orders above this amount receive complimentary shipping in Cart &amp; Checkout.</p>
            <form action="{{ route('admin.coupons.shipping') }}" method="POST" class="flex gap-2">
                @csrf
                <input type="number" name="free_shipping_min" value="{{ $settings['free_shipping_min'] ?? 999 }}" min="0" class="flex-1 px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-sm text-white">
                <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-semibold cursor-pointer">
                    Save
                </button>
            </form>
        </div>
    </div>

    <!-- Active Coupons List -->
    <div data-admin-filter-group class="lg:col-span-2 p-6 rounded-2xl bg-[#1E293B] border border-slate-800">
        <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
            <div class="flex items-center gap-2">
                <h3 class="text-base font-bold text-white">Configured Promo Codes ({{ count($coupons) }})</h3>
                <span data-filter-count class="text-[11px] font-mono px-2 py-0.5 rounded bg-slate-800 text-slate-300 border border-slate-700"></span>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <input type="search" data-filter-search placeholder="Search code or description..." class="px-3 py-1.5 rounded-lg bg-slate-900 border border-slate-700 text-xs text-white placeholder-slate-400">
                <select data-filter-select="type" class="px-2.5 py-1.5 rounded-lg bg-slate-900 border border-slate-700 text-xs text-white">
                    <option value="all">All Types</option>
                    <option value="percent">Percentage (%)</option>
                    <option value="flat">Flat (Rs.)</option>
                </select>
                <select data-filter-select="status" class="px-2.5 py-1.5 rounded-lg bg-slate-900 border border-slate-700 text-xs text-white">
                    <option value="all">All Status</option>
                    <option value="active">Active</option>
                    <option value="disabled">Disabled</option>
                </select>
                <button type="button" data-filter-reset class="px-2.5 py-1.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-xs text-slate-300 border border-slate-700 cursor-pointer">Reset</button>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="text-slate-400 border-b border-slate-800">
                    <tr>
                        <th class="py-2.5 pr-4">Code</th>
                        <th class="py-2.5 pr-4">Discount</th>
                        <th class="py-2.5 pr-4">Min Order</th>
                        <th class="py-2.5 pr-4">Status</th>
                        <th class="py-2.5 pr-4">Description</th>
                        <th class="py-2.5">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/70">
                    @foreach($coupons as $c)
                        <tr data-filter-item
                            data-search="{{ ($c['code'] ?? '') . ' ' . ($c['description'] ?? '') }}"
                            data-filter-type="{{ strtolower($c['type'] ?? 'percent') }}"
                            data-filter-status="{{ !empty($c['is_active']) ? 'active' : 'disabled' }}">
                            <td class="py-3 pr-4 font-mono font-bold text-white">{{ $c['code'] }}</td>
                            <td class="py-3 pr-4 text-emerald-300 font-semibold">
                                {{ ($c['type'] ?? 'percent') === 'percent' ? ($c['value'] . '% OFF') : ('Rs. ' . number_format((float) $c['value']) . ' OFF') }}
                            </td>
                            <td class="py-3 pr-4 text-slate-300">Rs. {{ number_format((float) ($c['min_order'] ?? 0)) }}</td>
                            <td class="py-3 pr-4">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ !empty($c['is_active']) ? 'bg-emerald-500/15 text-emerald-300' : 'bg-slate-800 text-slate-400' }}">
                                    {{ !empty($c['is_active']) ? 'ACTIVE' : 'DISABLED' }}
                                </span>
                            </td>
                            <td class="py-3 pr-4 text-slate-400">{{ $c['description'] ?? '' }}</td>
                            <td class="py-3">
                                <form action="{{ route('admin.coupons.delete', $c['code']) }}" method="POST" onsubmit="return confirm('Delete coupon {{ $c['code'] }}?');">
                                    @csrf
                                    <button type="submit" class="text-red-400 hover:text-red-300 cursor-pointer">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                    <tr data-filter-empty class="hidden">
                        <td colspan="6" class="py-8 text-center text-xs text-slate-400">No promo coupons match your filter.</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- GST Slabs & Category Rates Manager -->
<div class="p-6 rounded-2xl bg-[#1E293B] border border-slate-800 space-y-5">
    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-800 pb-4">
        <div>
            <h3 class="text-base font-bold text-white">GST Tax Configuration (Category &amp; Product Rules)</h3>
            <p class="text-xs text-slate-400 mt-0.5">Set Non-Stick (e.g. 5%), Mixers &amp; Electronic Items (e.g. 18%), and fallback slabs. You can also override GST on any individual product.</p>
        </div>
        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-amber-500/15 text-amber-300 border border-amber-500/30">
            Active Mode: {{ ucfirst($settings['gst_mode'] ?? 'inclusive') }} GST
        </span>
    </div>

    <form action="{{ route('admin.gst.update') }}" method="POST" class="space-y-5">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-slate-300 mb-1.5">GST Pricing Mode</label>
                <select name="gst_mode" class="w-full px-3 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-sm text-white">
                    <option value="inclusive" {{ ($settings['gst_mode'] ?? 'inclusive') === 'inclusive' ? 'selected' : '' }}>Inclusive of GST (MRP / Selling Price already includes GST — shows Tax Breakdown)</option>
                    <option value="exclusive" {{ ($settings['gst_mode'] ?? 'inclusive') === 'exclusive' ? 'selected' : '' }}>Exclusive of GST (Adds item GST on top of subtotal at Cart &amp; Checkout)</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-300 mb-1.5">Default Fallback GST Rate (%)</label>
                <input type="number" step="0.01" min="0" max="100" name="gst_default_rate" value="{{ $settings['gst_default_rate'] ?? 12 }}" required class="w-full px-3 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-sm text-white">
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 p-4 rounded-xl bg-slate-900/60 border border-slate-800">
            <div class="md:col-span-2">
                <label class="block text-xs font-semibold text-slate-300 mb-1">Seller Legal Name (Tax Invoice)</label>
                <input type="text" name="company_legal_name" value="{{ $settings['company_legal_name'] ?? ($settings['brand_name'] ?? 'Bright Home Appliances') }}" class="w-full px-3 py-2 rounded-lg bg-slate-950 border border-slate-700 text-xs text-white">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-300 mb-1">Company GSTIN</label>
                <input type="text" name="company_gstin" value="{{ $settings['company_gstin'] ?? '27AABCB1234F1Z5' }}" class="w-full px-3 py-2 rounded-lg bg-slate-950 border border-slate-700 text-xs font-mono uppercase text-white">
            </div>
            <div class="grid grid-cols-3 gap-2">
                <div class="col-span-2">
                    <label class="block text-xs font-semibold text-slate-300 mb-1">Seller State</label>
                    <input type="text" name="company_state" value="{{ $settings['company_state'] ?? 'Maharashtra' }}" class="w-full px-2.5 py-2 rounded-lg bg-slate-950 border border-slate-700 text-xs text-white">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1">Code</label>
                    <input type="text" name="company_state_code" value="{{ $settings['company_state_code'] ?? '27' }}" class="w-full px-2 py-2 rounded-lg bg-slate-950 border border-slate-700 text-xs font-mono text-white">
                </div>
            </div>
            <div class="md:col-span-4">
                <label class="block text-xs font-semibold text-slate-300 mb-1">Invoice Declaration / Footer Terms</label>
                <input type="text" name="invoice_terms" value="{{ $settings['invoice_terms'] ?? 'Goods once sold are covered under manufacturer replacement warranty terms. Subject to Mumbai jurisdiction.' }}" class="w-full px-3 py-2 rounded-lg bg-slate-950 border border-slate-700 text-xs text-white">
            </div>
        </div>

        <div>
            <div class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-3">Category-Wise GST Rates (%)</div>
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-3">
                @foreach(($categories ?? []) as $catItem)
                    @if(($catItem['slug'] ?? '') !== 'induction-base')
                        <div class="p-3 rounded-xl bg-slate-900/70 border border-slate-800 space-y-1.5">
                            <label class="block text-xs font-semibold text-white truncate" title="{{ $catItem['name'] }}">
                                {{ $catItem['icon'] ?? '' }} {{ $catItem['name'] }}
                            </label>
                            <div class="flex items-center gap-1">
                                <input type="number" step="0.01" min="0" max="100" name="category_gst[{{ $catItem['slug'] }}]" value="{{ $catItem['gst_rate'] ?? ($settings['gst_default_rate'] ?? 12) }}" class="w-full px-2.5 py-1.5 rounded-lg bg-slate-950 border border-slate-700 text-xs font-mono text-white">
                                <span class="text-xs text-slate-400 font-bold">%</span>
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
        </div>

        <div class="flex items-center justify-end pt-2">
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-red-600 hover:bg-red-500 text-white text-xs font-bold uppercase tracking-wider cursor-pointer shadow-lg shadow-red-600/25">
                Save GST Configuration
            </button>
        </div>
    </form>
</div>
</div>
@endsection
