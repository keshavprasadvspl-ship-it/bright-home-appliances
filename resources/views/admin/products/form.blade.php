@extends('admin.layout')

@section('title', ($product ? 'Edit ' . $product['name'] : 'Add New Product'))
@section('page_title', ($product ? 'Edit Product: ' . $product['name'] : 'Create New Product'))

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-6 flex items-center justify-between">
        <a href="{{ route('admin.products') }}" class="text-xs text-slate-400 hover:text-white flex items-center gap-1.5 transition-colors">
            ← Back to Products Catalog
        </a>
        @if($product)
            <a href="{{ route('product.show', $product['slug']) }}" target="_blank" class="text-xs text-red-400 hover:underline">
                View on Storefront ↗
            </a>
        @endif
    </div>

    <form action="{{ $product ? route('admin.products.update', $product['id']) : route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <div class="p-6 md:p-8 rounded-2xl bg-[#1E293B] border border-slate-800 shadow-xl space-y-6">

            <!-- Basic Details -->
            <div>
                <h3 class="font-bold text-lg text-white border-b border-slate-800 pb-3 mb-4">Product Details & Categorization</h3>
                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5">Product Title *</label>
                        <input type="text" name="name" required value="{{ old('name', $product['name'] ?? '') }}" placeholder="e.g. Bright Tri-Ply Deep Kadai (with Glass Lid)" class="w-full px-4 py-2.5 rounded-lg bg-slate-900 border border-slate-700 text-white text-sm focus:ring-2 focus:ring-red-500 outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5">Subtitle / Feature Tagline</label>
                        <input type="text" name="subtitle" value="{{ old('subtitle', $product['subtitle'] ?? '') }}" placeholder="e.g. 2.5mm Stainless-Aluminium-Stainless Tri-Ply with Stay-Cool Cast Handles" class="w-full px-4 py-2.5 rounded-lg bg-slate-900 border border-slate-700 text-white text-sm focus:ring-2 focus:ring-red-500 outline-none">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <div class="flex items-center justify-between mb-1.5">
                                <label class="text-xs font-semibold text-slate-300 uppercase tracking-wider">Primary Category *</label>
                                <a href="{{ route('admin.categories') }}" target="_blank" class="text-[10px] text-red-400 hover:text-red-300 underline font-semibold">+ Manage Taxonomy</a>
                            </div>
                            <select name="category" id="categorySelect" required class="w-full px-3.5 py-2.5 rounded-lg bg-slate-900 border border-slate-700 text-white text-sm focus:ring-2 focus:ring-red-500 outline-none" onchange="const selected = this.options[this.selectedIndex]; document.getElementById('categoryNameInput').value = selected.getAttribute('data-name') || '';">
                                @foreach($categories as $cat)
                                    @if(($cat['slug'] ?? '') !== 'induction-base')
                                        <option value="{{ $cat['slug'] }}" data-name="{{ $cat['name'] }}" {{ old('category', $product['category'] ?? '') === $cat['slug'] ? 'selected' : '' }}>
                                            {{ $cat['name'] }}
                                        </option>
                                    @endif
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5">Subcategory / Vessel Group</label>
                            <select name="subcategory" class="w-full px-3.5 py-2.5 rounded-lg bg-slate-900 border border-slate-700 text-white text-sm focus:ring-2 focus:ring-red-500 outline-none">
                                @foreach($categories as $subCat)
                                    @if(($subCat['slug'] ?? '') !== 'induction-base')
                                        <option value="{{ $subCat['slug'] }}" {{ old('subcategory', $product['subcategory'] ?? '') === $subCat['slug'] ? 'selected' : '' }}>
                                            {{ $subCat['name'] }} ({{ $subCat['slug'] }})
                                        </option>
                                    @endif
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5">Category Display Label</label>
                            <input type="text" id="categoryNameInput" name="category_name" value="{{ old('category_name', $product['category_name'] ?? '') }}" placeholder="e.g. Non-Stick, Tri-Ply" class="w-full px-3.5 py-2.5 rounded-lg bg-slate-900 border border-slate-700 text-white text-sm focus:ring-2 focus:ring-red-500 outline-none">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5">Product Series</label>
                            <select name="series" class="w-full px-3.5 py-2.5 rounded-lg bg-slate-900 border border-slate-700 text-white text-sm focus:ring-2 focus:ring-red-500 outline-none">
                                @foreach(($seriesList ?? []) as $ser)
                                    <option value="{{ $ser['name'] }}" {{ old('series', $product['series'] ?? '') === $ser['name'] ? 'selected' : '' }}>
                                        {{ $ser['name'] }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5">Product Type</label>
                            <select name="product_type" class="w-full px-3.5 py-2.5 rounded-lg bg-slate-900 border border-slate-700 text-white text-sm focus:ring-2 focus:ring-red-500 outline-none">
                                @foreach(($productTypes ?? []) as $pt)
                                    <option value="{{ $pt['name'] }}" {{ old('product_type', $product['product_type'] ?? '') === $pt['name'] ? 'selected' : '' }}>
                                        {{ $pt['name'] }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5">3D Model Animation Key *</label>
                            <select name="model_key" required class="w-full px-3.5 py-2.5 rounded-lg bg-slate-900 border border-slate-700 text-sm font-mono text-purple-300 font-bold focus:ring-2 focus:ring-red-500 outline-none">
                                <option value="kadhai" {{ old('model_key', $product['model_key'] ?? '') === 'kadhai' ? 'selected' : '' }}>kadhai (Tri-Ply Deep Kadai 3D)</option>
                                <option value="tawa" {{ old('model_key', $product['model_key'] ?? '') === 'tawa' ? 'selected' : '' }}>tawa (Concave / Flat Dosa Tawa 3D)</option>
                                <option value="cooker" {{ old('model_key', $product['model_key'] ?? '') === 'cooker' ? 'selected' : '' }}>cooker (Tri-Ply Pressure Cooker 3D)</option>
                                <option value="frypan" {{ old('model_key', $product['model_key'] ?? '') === 'frypan' ? 'selected' : '' }}>frypan (Hexa Honeycomb Fry Pan 3D)</option>
                            </select>
                        </div>
                    </div>

                    <!-- Secondary Category Mapping (No Duplicate Products Needed) -->
                    <div class="p-3.5 rounded-xl bg-slate-900/70 border border-slate-800 space-y-2">
                        <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider">Additional Category Appearances (Optional — Avoids Duplicate Products)</label>
                        <div class="flex flex-wrap gap-3 text-xs text-slate-300">
                            @php $secCats = old('secondary_categories', $product['secondary_categories'] ?? []); @endphp
                            @foreach($categories as $sCat)
                                @if(($sCat['slug'] ?? '') !== 'induction-base')
                                    <label class="inline-flex items-center gap-1.5 cursor-pointer">
                                        <input type="checkbox" name="secondary_categories[]" value="{{ $sCat['slug'] }}" {{ in_array($sCat['slug'], $secCats, true) ? 'checked' : '' }} class="accent-red-600 rounded">
                                        <span>{{ $sCat['name'] }}</span>
                                    </label>
                                @endif
                            @endforeach
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-5 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5">Base SKU</label>
                            <input type="text" name="sku" value="{{ old('sku', $product['sku'] ?? '') }}" placeholder="e.g. BHA-TP-001" class="w-full px-3.5 py-2.5 rounded-lg bg-slate-900 border border-slate-700 text-white font-mono text-xs focus:ring-2 focus:ring-red-500 outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5">Selling Price (₹) *</label>
                            <input type="number" step="1" name="price" required value="{{ old('price', $product['price'] ?? 2450) }}" class="w-full px-3.5 py-2.5 rounded-lg bg-slate-900 border border-slate-700 text-white font-bold text-sm focus:ring-2 focus:ring-red-500 outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5">Original / MRP (₹)</label>
                            <input type="number" step="1" name="original_price" value="{{ old('original_price', $product['original_price'] ?? 3200) }}" class="w-full px-3.5 py-2.5 rounded-lg bg-slate-900 border border-slate-700 text-slate-400 text-sm focus:ring-2 focus:ring-red-500 outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5">GST Rate (%)</label>
                            @php
                                $customGstVal = old('gst_rate', $product['gst_custom_rate'] ?? '');
                                $resolvedGstHint = $product['gst_rate'] ?? null;
                            @endphp
                            <input type="number" step="0.01" min="0" max="100" list="gst-slab-presets" name="gst_rate" value="{{ $customGstVal }}" placeholder="Auto{{ $resolvedGstHint !== null ? ' (' . $resolvedGstHint . '%)' : ' (Cat.)' }}" class="w-full px-3.5 py-2.5 rounded-lg bg-slate-900 border border-slate-700 text-amber-300 font-mono text-sm focus:ring-2 focus:ring-red-500 outline-none">
                            <datalist id="gst-slab-presets">
                                <option value="0">0% GST (Exempt)</option>
                                <option value="5">5% GST (Non-Stick Cookware)</option>
                                <option value="12">12% GST (Standard Cookware)</option>
                                <option value="18">18% GST (Mixers &amp; Electronics)</option>
                                <option value="28">28% GST</option>
                            </datalist>
                            <span class="block text-[10px] text-slate-400 mt-1">Leave blank to auto-use Category GST (5% Non-Stick / 18% Mixers).</span>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5">Badge (Optional)</label>
                            <input type="text" name="badge" value="{{ old('badge', $product['badge'] ?? 'Bestseller') }}" placeholder="e.g. Bestseller, New Launch" class="w-full px-3.5 py-2.5 rounded-lg bg-slate-900 border border-slate-700 text-white text-sm focus:ring-2 focus:ring-red-500 outline-none">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Technical Specifications -->
            <div>
                <h3 class="font-bold text-lg text-white border-b border-slate-800 pb-3 mb-4">Technical Specifications</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5">Material</label>
                        <input type="text" name="material" value="{{ old('material', $product['material'] ?? 'Tri-Ply Clad') }}" class="w-full px-3.5 py-2 rounded-lg bg-slate-900 border border-slate-700 text-white text-xs focus:ring-2 focus:ring-red-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5">Size / Capacity</label>
                        <input type="text" name="diameter" value="{{ old('diameter', $product['diameter'] ?? '24 cm (2.6 Litre)') }}" class="w-full px-3.5 py-2 rounded-lg bg-slate-900 border border-slate-700 text-white text-xs focus:ring-2 focus:ring-red-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5">Thickness</label>
                        <input type="text" name="thickness" value="{{ old('thickness', $product['thickness'] ?? '2.5 mm') }}" class="w-full px-3.5 py-2 rounded-lg bg-slate-900 border border-slate-700 text-white text-xs focus:ring-2 focus:ring-red-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5">Weight</label>
                        <input type="text" name="weight" value="{{ old('weight', $product['weight'] ?? '1.2 kg') }}" class="w-full px-3.5 py-2 rounded-lg bg-slate-900 border border-slate-700 text-white text-xs focus:ring-2 focus:ring-red-500 outline-none">
                    </div>
                </div>

                <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5">Stove Compatibility</label>
                        <input type="text" name="compatibility" value="{{ old('compatibility', $product['compatibility'] ?? 'Gas, Induction, Ceramic, Electric') }}" class="w-full px-3.5 py-2.5 rounded-lg bg-slate-900 border border-slate-700 text-white text-sm focus:ring-2 focus:ring-red-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5">Certifications (Comma Separated)</label>
                        @php $certStr = implode(', ', $product['certifications'] ?? ['ISI Certified']); @endphp
                        <input type="text" name="certifications_raw" value="{{ old('certifications_raw', $certStr) }}" placeholder="ISI Certified, Food Grade SS 304, PFOA-Free Non-Stick" class="w-full px-3.5 py-2.5 rounded-lg bg-slate-900 border border-slate-700 text-white text-xs focus:ring-2 focus:ring-red-500 outline-none">
                    </div>
                </div>

                <div class="mt-4 flex flex-wrap gap-6 text-xs text-slate-200">
                    <label class="inline-flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="induction_compatible" value="1" {{ old('induction_compatible', $product['induction_compatible'] ?? false) ? 'checked' : '' }} class="size-4 accent-amber-500 rounded">
                        <span class="font-semibold">⚡ Induction Compatible</span>
                    </label>
                    <label class="inline-flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="iso_certified" value="1" {{ old('iso_certified', $product['iso_certified'] ?? true) ? 'checked' : '' }} class="size-4 accent-emerald-500 rounded">
                        <span class="font-semibold">✓ ISI Certified Standard</span>
                    </label>
                </div>
            </div>

            <!-- Size Variants Manager -->
            <div>
                <div class="flex items-center justify-between border-b border-slate-800 pb-3 mb-4">
                    <div>
                        <h3 class="font-bold text-lg text-white">Product Sizes & Variants</h3>
                        <p class="text-xs text-slate-400">Define available sizes (e.g., 24 cm, 26 cm, 28 cm, 30 cm, 3L, 5L) with SKU, price, and weight.</p>
                    </div>
                    <button type="button" id="add-variant-row" class="px-3.5 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold cursor-pointer">
                        + Add Size Variant
                    </button>
                </div>

                <div id="variants-repeater" class="space-y-3">
                    @php
                        $vList = !empty($product['variants']) && is_array($product['variants']) ? $product['variants'] : [[
                            'size' => $product['diameter'] ?? '24 cm',
                            'sku' => $product['sku'] ?? '',
                            'price' => $product['price'] ?? 1450,
                            'original_price' => $product['original_price'] ?? 1890,
                            'weight' => $product['weight'] ?? '1.2 kg',
                            'thickness' => $product['thickness'] ?? '3.0 mm',
                            'image' => $product['image'] ?? '',
                            'in_stock' => true,
                        ]];
                    @endphp
                    @foreach($vList as $vIdx => $vRow)
                        <div class="variant-row grid grid-cols-2 sm:grid-cols-4 md:grid-cols-7 gap-2.5 p-3 rounded-xl bg-slate-900 border border-slate-800 items-end">
                            <div>
                                <label class="text-[10px] text-slate-400 uppercase block mb-1">Size *</label>
                                <input type="text" name="variant_size[]" value="{{ $vRow['size'] ?? '' }}" placeholder="26 cm" class="w-full px-2.5 py-1.5 rounded-lg bg-slate-800 border border-slate-700 text-xs text-white">
                            </div>
                            <div>
                                <label class="text-[10px] text-slate-400 uppercase block mb-1">SKU</label>
                                <input type="text" name="variant_sku[]" value="{{ $vRow['sku'] ?? '' }}" placeholder="BHA-26" class="w-full px-2.5 py-1.5 rounded-lg bg-slate-800 border border-slate-700 text-xs font-mono text-white">
                            </div>
                            <div>
                                <label class="text-[10px] text-slate-400 uppercase block mb-1">Price (₹)</label>
                                <input type="number" name="variant_price[]" value="{{ $vRow['price'] ?? '' }}" class="w-full px-2.5 py-1.5 rounded-lg bg-slate-800 border border-slate-700 text-xs text-white font-bold">
                            </div>
                            <div>
                                <label class="text-[10px] text-slate-400 uppercase block mb-1">MRP (₹)</label>
                                <input type="number" name="variant_original_price[]" value="{{ $vRow['original_price'] ?? '' }}" class="w-full px-2.5 py-1.5 rounded-lg bg-slate-800 border border-slate-700 text-xs text-slate-300">
                            </div>
                            <div>
                                <label class="text-[10px] text-slate-400 uppercase block mb-1">Weight</label>
                                <input type="text" name="variant_weight[]" value="{{ $vRow['weight'] ?? '' }}" class="w-full px-2.5 py-1.5 rounded-lg bg-slate-800 border border-slate-700 text-xs text-white">
                            </div>
                            <div>
                                <label class="text-[10px] text-slate-400 uppercase block mb-1">Variant Image URL</label>
                                <input type="text" name="variant_image[]" value="{{ $vRow['image'] ?? ($product['image'] ?? '') }}" placeholder="/images/..." class="w-full px-2.5 py-1.5 rounded-lg bg-slate-800 border border-slate-700 text-[11px] font-mono text-white">
                            </div>
                            <div class="flex items-center gap-2">
                                <input type="hidden" name="variant_thickness[]" value="{{ $vRow['thickness'] ?? ($product['thickness'] ?? '3.0 mm') }}">
                                <select name="variant_in_stock[]" class="px-2 py-1 rounded bg-slate-800 border border-slate-700 text-[11px] text-emerald-300">
                                    <option value="1" {{ ($vRow['in_stock'] ?? true) ? 'selected' : '' }}>In Stock</option>
                                    <option value="0" {{ ($vRow['in_stock'] ?? true) ? '' : 'selected' }}>Out</option>
                                </select>
                                <button type="button" onclick="this.closest('.variant-row').remove()" class="ml-auto px-2 py-1 rounded bg-red-950 hover:bg-red-900 text-red-300 text-[10px] font-bold cursor-pointer">✕</button>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Non-Stick Coating Details (Optional) -->
            <div>
                <h3 class="font-bold text-lg text-white border-b border-slate-800 pb-3 mb-4">Coating Technology Details (For Non-Stick / Coated Cookware)</h3>
                @php $coat = $product['coating_details'] ?? []; @endphp
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5">Coating Technology Name</label>
                        <input type="text" name="coating_technology" value="{{ old('coating_technology', $coat['technology'] ?? '') }}" placeholder="e.g. 3-Layer PFOA-Free Non-Stick Coating" class="w-full px-3.5 py-2 rounded-lg bg-slate-900 border border-slate-700 text-white text-xs">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5">Coating Layers</label>
                        <input type="number" name="coating_layers_count" min="1" max="10" value="{{ old('coating_layers_count', $coat['layers_count'] ?? 3) }}" class="w-full px-3.5 py-2 rounded-lg bg-slate-900 border border-slate-700 text-white text-xs">
                    </div>
                    <div class="sm:col-span-3">
                        <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5">Coating Summary & Benefits</label>
                        <input type="text" name="coating_summary" value="{{ old('coating_summary', $coat['summary'] ?? '') }}" class="w-full px-3.5 py-2 rounded-lg bg-slate-900 border border-slate-700 text-white text-xs">
                    </div>
                </div>
                <div class="mt-3 flex flex-wrap gap-6 text-xs text-slate-200">
                    <label class="inline-flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="coating_pfoa_free" value="1" {{ !empty($coat['pfoa_free']) ? 'checked' : '' }} class="size-4 accent-emerald-500 rounded">
                        <span>PFOA-Free Certified</span>
                    </label>
                    <label class="inline-flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="coating_metal_spoon_safe" value="1" {{ !empty($coat['metal_spoon_safe']) ? 'checked' : '' }} class="size-4 accent-amber-500 rounded">
                        <span>Metal Spoon Safe (e.g. Hexa)</span>
                    </label>
                </div>
            </div>

            <!-- Description & Marketing Content -->
            <div>
                <h3 class="font-bold text-lg text-white border-b border-slate-800 pb-3 mb-4">Description & Highlights</h3>
                
                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5">Detailed Description *</label>
                        <textarea name="description" rows="4" required class="w-full px-4 py-2.5 rounded-lg bg-slate-900 border border-slate-700 text-white text-sm focus:ring-2 focus:ring-red-500 outline-none leading-relaxed">{{ old('description', $product['description'] ?? '') }}</textarea>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5">
                            Key Benefits (Enter one benefit per line)
                        </label>
                        @php
                            $benefitsText = '';
                            if(!empty($product['benefits']) && is_array($product['benefits'])) {
                                $benefitsText = implode("\n", $product['benefits']);
                            }
                        @endphp
                        <textarea name="benefits_raw" rows="4" class="w-full px-4 py-2.5 rounded-lg bg-slate-900 border border-slate-700 text-white text-xs font-mono focus:ring-2 focus:ring-red-500 outline-none leading-relaxed">{{ old('benefits_raw', $benefitsText) }}</textarea>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5">
                            3D Metallurgical Layers (Format: Title | Description - One per line)
                        </label>
                        @php
                            $layersText = '';
                            if(!empty($product['layers']) && is_array($product['layers'])) {
                                $lines = [];
                                foreach($product['layers'] as $l) {
                                    $lines[] = ($l['title'] ?? '') . ' | ' . ($l['desc'] ?? '');
                                }
                                $layersText = implode("\n", $lines);
                            }
                        @endphp
                        <textarea name="layers_raw" rows="3" class="w-full px-4 py-2.5 rounded-lg bg-slate-900 border border-slate-700 text-white text-xs font-mono focus:ring-2 focus:ring-red-500 outline-none leading-relaxed">{{ old('layers_raw', $layersText) }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Interactive Image & Gallery Management -->
            <div>
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-800 pb-3 mb-4">
                    <div>
                        <h3 class="font-bold text-lg text-white">Imagery &amp; Gallery Management</h3>
                        <p class="text-xs text-slate-400">Upload, update, reorder, set primary photo, pick from Media Library, or remove images individually.</p>
                    </div>
                    <button type="button" onclick="openFormMediaPicker('primary')" class="px-3.5 py-1.5 rounded-lg bg-slate-800 hover:bg-amber-600 text-amber-300 hover:text-white border border-amber-500/30 text-xs font-bold cursor-pointer transition-colors">
                        📁 Pick from Media Library
                    </button>
                </div>

                @php
                    $initialGallery = [];
                    if (!empty($product['images']) && is_array($product['images'])) {
                        $initialGallery = array_values(array_unique(array_filter($product['images'])));
                    } elseif (!empty($product['image'])) {
                        $initialGallery = [$product['image']];
                    }
                @endphp
                <input type="hidden" name="gallery_managed" value="1">
                <div id="form-existing-images-inputs"></div>

                <!-- Interactive Visual Gallery Manager -->
                <div class="mb-5 p-4 rounded-xl bg-slate-900/70 border border-slate-800 space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-semibold text-slate-300 uppercase tracking-wider">Active Product Images (<span id="form-gallery-count">{{ count($initialGallery) }}</span>)</span>
                        <div class="flex items-center gap-3">
                            <button type="button" onclick="openFormMediaPicker('gallery')" class="text-[11px] font-bold text-amber-300 hover:underline cursor-pointer">+ Add from Media Library</button>
                            <button type="button" onclick="clearFormGallery()" class="text-[11px] font-bold text-rose-400 hover:text-rose-300 cursor-pointer">Remove All Images</button>
                        </div>
                    </div>
                    <div id="form-gallery-grid" class="grid grid-cols-2 sm:grid-cols-4 md:grid-cols-5 gap-3"></div>
                </div>

                <!-- Primary Image -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 items-center">
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5">Primary Featured Image URL</label>
                        <div class="flex gap-1.5">
                            <input type="text" id="primary-image-url-input" name="image" value="{{ old('image', $product['image'] ?? '/images/bright_kadai.jpg') }}" class="flex-1 px-3.5 py-2 rounded-lg bg-slate-900 border border-slate-700 text-white text-xs font-mono focus:ring-2 focus:ring-red-500 outline-none">
                            <button type="button" onclick="clearPrimaryImageInput()" class="px-3 py-2 rounded-lg bg-slate-800 hover:bg-rose-600 text-slate-300 hover:text-white text-xs font-bold cursor-pointer" title="Clear primary image URL">✕</button>
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5">Or Upload Replacement Primary Image</label>
                        <input type="file" name="image_file" accept="image/*" class="w-full text-xs text-slate-400 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-slate-800 file:text-slate-200 hover:file:bg-slate-700">
                    </div>
                </div>

                <!-- Additional Gallery Images -->
                <div class="mt-4 space-y-3">
                    <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider">
                        Add More Gallery Image URLs (One URL per line)
                    </label>
                    <textarea name="gallery_raw" rows="2" placeholder="https://example.com/photo2.jpg&#10;/images/angle3.jpg" class="w-full px-4 py-2 rounded-lg bg-slate-900 border border-slate-700 text-white text-xs font-mono focus:ring-2 focus:ring-red-500 outline-none leading-relaxed">{{ old('gallery_raw', '') }}</textarea>

                    <div>
                        <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5">Or Upload Multiple Additional Gallery Files</label>
                        <input type="file" name="gallery_files[]" multiple accept="image/*" class="w-full text-xs text-slate-400 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-slate-800 file:text-slate-200 hover:file:bg-slate-700">
                    </div>
                </div>

                <div class="mt-4 p-4 rounded-xl bg-slate-900/60 border border-slate-800 space-y-3">
                    <h4 class="text-xs font-bold uppercase tracking-wider text-amber-300">Search Engine Optimization (SEO Meta Tags)</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-300 mb-1">Custom SEO Meta Title</label>
                            <input type="text" name="meta_title" value="{{ old('meta_title', $product['meta_title'] ?? '') }}" placeholder="Leave blank to use product name" class="w-full px-3.5 py-2 rounded-lg bg-slate-900 border border-slate-700 text-white text-xs focus:ring-2 focus:ring-red-500 outline-none">
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-300 mb-1">Custom SEO Meta Description</label>
                            <input type="text" name="meta_description" value="{{ old('meta_description', $product['meta_description'] ?? '') }}" placeholder="Leave blank to use product description" class="w-full px-3.5 py-2 rounded-lg bg-slate-900 border border-slate-700 text-white text-xs focus:ring-2 focus:ring-red-500 outline-none">
                        </div>
                    </div>
                </div>

                <div class="mt-4 flex flex-wrap items-center gap-6">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="in_stock" id="in_stock" value="1" {{ old('in_stock', $product['in_stock'] ?? true) ? 'checked' : '' }} class="size-4 rounded accent-red-600 cursor-pointer">
                        <span class="text-xs font-semibold text-white">Available In Stock for Purchase</span>
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_visible" value="1" {{ old('is_visible', $product['is_visible'] ?? true) ? 'checked' : '' }} class="size-4 rounded accent-blue-500 cursor-pointer">
                        <span class="text-xs font-semibold text-blue-300">Show on Storefront (Catalog & Search)</span>
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="show_on_home" value="1" {{ old('show_on_home', $product['show_on_home'] ?? true) ? 'checked' : '' }} class="size-4 rounded accent-emerald-500 cursor-pointer">
                        <span class="text-xs font-semibold text-emerald-300">Show on Home Screen</span>
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="make_default" value="1" {{ ((int) ($settings['default_home_product_id'] ?? 9) === (int) ($product['id'] ?? 0)) ? 'checked' : '' }} class="size-4 rounded accent-amber-500 cursor-pointer">
                        <span class="text-xs font-semibold text-amber-300">★ Make Default on Home Screen</span>
                    </label>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="pt-4 border-t border-slate-800 flex items-center justify-end gap-3">
                <a href="{{ route('admin.products') }}" class="px-5 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 text-sm font-semibold transition-colors">
                    Cancel
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-red-600 hover:bg-red-500 text-white font-bold text-sm transition-all shadow-lg shadow-red-600/30">
                    {{ $product ? 'Update Product' : 'Add to Catalog' }}
                </button>
            </div>

        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const addBtn = document.getElementById('add-variant-row');
    const repeater = document.getElementById('variants-repeater');
    if (addBtn && repeater) {
        addBtn.addEventListener('click', () => {
            const idx = repeater.querySelectorAll('.variant-row').length;
            const row = document.createElement('div');
            row.className = 'variant-row grid grid-cols-2 sm:grid-cols-4 md:grid-cols-7 gap-2.5 p-3 rounded-xl bg-slate-900 border border-slate-800 items-end';
            row.innerHTML = `
                <div>
                    <label class="text-[10px] text-slate-400 uppercase block mb-1">Size *</label>
                    <input type="text" name="variant_size[]" placeholder="28 cm" class="w-full px-2.5 py-1.5 rounded-lg bg-slate-800 border border-slate-700 text-xs text-white">
                </div>
                <div>
                    <label class="text-[10px] text-slate-400 uppercase block mb-1">SKU</label>
                    <input type="text" name="variant_sku[]" placeholder="BHA-28" class="w-full px-2.5 py-1.5 rounded-lg bg-slate-800 border border-slate-700 text-xs font-mono text-white">
                </div>
                <div>
                    <label class="text-[10px] text-slate-400 uppercase block mb-1">Price (₹)</label>
                    <input type="number" name="variant_price[]" class="w-full px-2.5 py-1.5 rounded-lg bg-slate-800 border border-slate-700 text-xs text-white font-bold">
                </div>
                <div>
                    <label class="text-[10px] text-slate-400 uppercase block mb-1">MRP (₹)</label>
                    <input type="number" name="variant_original_price[]" class="w-full px-2.5 py-1.5 rounded-lg bg-slate-800 border border-slate-700 text-xs text-slate-300">
                </div>
                <div>
                    <label class="text-[10px] text-slate-400 uppercase block mb-1">Weight</label>
                    <input type="text" name="variant_weight[]" value="1.3 kg" class="w-full px-2.5 py-1.5 rounded-lg bg-slate-800 border border-slate-700 text-xs text-white">
                </div>
                <div class="flex items-center gap-2">
                    <label class="text-[10px] text-slate-400 uppercase block mb-1">Variant Image URL</label>
                    <input type="text" name="variant_image[]" placeholder="/images/..." class="w-full px-2.5 py-1.5 rounded-lg bg-slate-800 border border-slate-700 text-[11px] font-mono text-white">
                </div>
                <div class="flex items-center gap-2">
                    <select name="variant_in_stock[]" class="px-2 py-1 rounded bg-slate-800 border border-slate-700 text-[11px] text-emerald-300">
                        <option value="1" selected>In Stock</option>
                        <option value="0">Out</option>
                    </select>
                    <button type="button" onclick="this.closest('.variant-row').remove()" class="ml-auto px-2 py-1 rounded bg-red-950 hover:bg-red-900 text-red-300 text-[10px] font-bold cursor-pointer">✕</button>
                </div>
            `;
            repeater.appendChild(row);
        });
    }
});

// Interactive Gallery Manager State
let formGallery = @json($initialGallery ?? []);
let mediaPickerMode = 'gallery';

function syncFormGalleryUI() {
    const grid = document.getElementById('form-gallery-grid');
    const hiddenWrap = document.getElementById('form-existing-images-inputs');
    const countEl = document.getElementById('form-gallery-count');
    if (!grid || !hiddenWrap) return;

    countEl.textContent = String(formGallery.length);
    hiddenWrap.innerHTML = formGallery.map(u => `<input type="hidden" name="existing_images[]" value="${u.replace(/"/g, '&quot;')}">`).join('');

    if (!formGallery.length) {
        grid.innerHTML = '<div class="col-span-full py-5 text-center text-xs text-slate-400 border border-dashed border-slate-700 rounded-xl">No active images kept — upload files or pick from Media Library.</div>';
        return;
    }

    grid.innerHTML = formGallery.map((url, idx) => `
        <div class="p-2 rounded-xl bg-slate-800/80 border ${idx === 0 ? 'border-amber-500/70' : 'border-slate-700'} space-y-2">
            <div class="relative aspect-square rounded-lg overflow-hidden bg-white">
                <img src="${url}" alt="Product Image" class="size-full object-cover">
                ${idx === 0 ? '<span class="absolute top-1 left-1 px-1.5 py-0.5 rounded bg-amber-500 text-slate-950 text-[9px] font-extrabold uppercase">Primary</span>' : ''}
            </div>
            <div class="flex items-center gap-1">
                ${idx > 0 ? `<button type="button" onclick="moveFormGalleryImage(${idx}, -1)" class="px-1.5 py-1 rounded bg-slate-700 hover:bg-slate-600 text-[10px] text-white cursor-pointer" title="Move left">◀</button>` : ''}
                ${idx < formGallery.length - 1 ? `<button type="button" onclick="moveFormGalleryImage(${idx}, 1)" class="px-1.5 py-1 rounded bg-slate-700 hover:bg-slate-600 text-[10px] text-white cursor-pointer" title="Move right">▶</button>` : ''}
                ${idx > 0 ? `<button type="button" onclick="promoteFormGalleryPrimary(${idx})" class="flex-1 py-1 rounded bg-amber-600/20 hover:bg-amber-600 text-amber-300 hover:text-white text-[10px] font-bold cursor-pointer" title="Set Primary">★</button>` : '<span class="flex-1 text-[10px] text-amber-300 font-semibold text-center">Main</span>'}
                <button type="button" onclick="removeFormGalleryImage(${idx})" class="px-2 py-1 rounded bg-rose-950 hover:bg-rose-600 text-rose-300 hover:text-white text-[10px] font-bold cursor-pointer" title="Remove image">✕</button>
            </div>
        </div>
    `).join('');
}

function removeFormGalleryImage(idx) {
    const removed = formGallery.splice(idx, 1)[0];
    const primaryInput = document.getElementById('primary-image-url-input');
    if (primaryInput && primaryInput.value === removed) {
        primaryInput.value = formGallery[0] || '';
    }
    syncFormGalleryUI();
}

function clearFormGallery() {
    formGallery = [];
    const primaryInput = document.getElementById('primary-image-url-input');
    if (primaryInput) primaryInput.value = '';
    syncFormGalleryUI();
}

function clearPrimaryImageInput() {
    const primaryInput = document.getElementById('primary-image-url-input');
    if (!primaryInput) return;
    const oldVal = primaryInput.value;
    primaryInput.value = '';
    if (oldVal) {
        formGallery = formGallery.filter(u => u !== oldVal);
        if (formGallery.length) {
            primaryInput.value = formGallery[0];
        }
        syncFormGalleryUI();
    }
}

function promoteFormGalleryPrimary(idx) {
    if (idx > 0 && idx < formGallery.length) {
        const [item] = formGallery.splice(idx, 1);
        formGallery.unshift(item);
        const primaryInput = document.getElementById('primary-image-url-input');
        if (primaryInput) primaryInput.value = item;
        syncFormGalleryUI();
    }
}

function moveFormGalleryImage(idx, delta) {
    const nextIdx = idx + delta;
    if (nextIdx < 0 || nextIdx >= formGallery.length) return;
    const tmp = formGallery[idx];
    formGallery[idx] = formGallery[nextIdx];
    formGallery[nextIdx] = tmp;
    const primaryInput = document.getElementById('primary-image-url-input');
    if (primaryInput && formGallery.length) {
        primaryInput.value = formGallery[0];
    }
    syncFormGalleryUI();
}

function openFormMediaPicker(mode) {
    mediaPickerMode = mode || 'gallery';
    const modal = document.getElementById('form-media-picker-modal');
    if (modal) modal.classList.remove('hidden');
}

function closeFormMediaPicker() {
    const modal = document.getElementById('form-media-picker-modal');
    if (modal) modal.classList.add('hidden');
}

function selectFormMediaAsset(url) {
    if (!url) return;
    if (mediaPickerMode === 'primary') {
        formGallery = formGallery.filter(u => u !== url);
        formGallery.unshift(url);
        const primaryInput = document.getElementById('primary-image-url-input');
        if (primaryInput) primaryInput.value = url;
    } else {
        if (!formGallery.includes(url)) {
            formGallery.push(url);
        }
        const primaryInput = document.getElementById('primary-image-url-input');
        if (primaryInput && !primaryInput.value) {
            primaryInput.value = url;
        }
    }
    syncFormGalleryUI();
    closeFormMediaPicker();
}

syncFormGalleryUI();
</script>

<!-- Media Library Picker Modal -->
<div id="form-media-picker-modal" class="hidden fixed inset-0 z-50 bg-black/75 backdrop-blur-xs flex items-center justify-center p-4 overflow-y-auto">
    <div class="w-full max-w-3xl rounded-2xl bg-[#1E293B] border border-slate-700 shadow-2xl overflow-hidden my-auto">
        <div class="px-5 py-4 border-b border-slate-800 flex items-center justify-between bg-slate-900/60">
            <div>
                <h4 class="font-bold text-base text-white">Choose Image from Media Library</h4>
                <p class="text-xs text-slate-400">Click any image below to add it to this product.</p>
            </div>
            <button type="button" onclick="closeFormMediaPicker()" class="px-3 py-1 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-300 text-xs font-bold cursor-pointer">Close ✕</button>
        </div>
        <div class="p-5 grid grid-cols-3 sm:grid-cols-5 md:grid-cols-6 gap-3 max-h-[65vh] overflow-y-auto">
            @foreach(($mediaFiles ?? []) as $mFile)
                <button type="button" onclick="selectFormMediaAsset(@js($mFile['url']))" class="group text-left p-1.5 rounded-xl bg-slate-900 border border-slate-700 hover:border-amber-400 cursor-pointer space-y-1">
                    <div class="aspect-square rounded-lg overflow-hidden bg-white">
                        <img src="{{ asset($mFile['url']) }}" alt="{{ $mFile['name'] }}" loading="lazy" class="size-full object-cover group-hover:scale-105 transition-transform">
                    </div>
                    <span class="block text-[10px] text-slate-300 truncate">{{ $mFile['name'] }}</span>
                </button>
            @endforeach
        </div>
    </div>
</div>
@endsection
