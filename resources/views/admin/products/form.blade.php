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
                        <input type="text" name="name" required value="{{ old('name', $product['name'] ?? '') }}" placeholder="e.g. Bright S.A.S Tri-Ply Deep Kadai (with Glass Lid)" class="w-full px-4 py-2.5 rounded-lg bg-slate-900 border border-slate-700 text-white text-sm focus:ring-2 focus:ring-red-500 outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5">Subtitle / Feature Tagline</label>
                        <input type="text" name="subtitle" value="{{ old('subtitle', $product['subtitle'] ?? '') }}" placeholder="e.g. 2.5mm Stainless-Aluminium-Stainless Tri-Ply with Stay-Cool Cast Handles" class="w-full px-4 py-2.5 rounded-lg bg-slate-900 border border-slate-700 text-white text-sm focus:ring-2 focus:ring-red-500 outline-none">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <div class="flex items-center justify-between mb-1.5">
                                <label class="text-xs font-semibold text-slate-300 uppercase tracking-wider">Category *</label>
                                <a href="{{ route('admin.categories') }}" target="_blank" class="text-[10px] text-red-400 hover:text-red-300 underline font-semibold">+ Manage Categories</a>
                            </div>
                            <select name="category" id="categorySelect" required class="w-full px-3.5 py-2.5 rounded-lg bg-slate-900 border border-slate-700 text-white text-sm focus:ring-2 focus:ring-red-500 outline-none" onchange="const selected = this.options[this.selectedIndex]; document.getElementById('categoryNameInput').value = selected.getAttribute('data-name') || '';">
                                @if(empty($categories))
                                    <option value="kadhai">Kadai & Deep Cookware</option>
                                    <option value="tawa">Tawas & Griddles</option>
                                    <option value="cooker">Pressure Cookers</option>
                                    <option value="appliances">Kitchen Appliances</option>
                                @else
                                    @foreach($categories as $cat)
                                        <option value="{{ $cat['slug'] }}" data-name="{{ $cat['name'] }}" {{ old('category', $product['category'] ?? '') === $cat['slug'] ? 'selected' : '' }}>
                                            {{ $cat['name'] }}
                                        </option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5">Category Display Label</label>
                            <input type="text" id="categoryNameInput" name="category_name" value="{{ old('category_name', $product['category_name'] ?? '') }}" placeholder="e.g. Tri-Ply Kadhai" class="w-full px-3.5 py-2.5 rounded-lg bg-slate-900 border border-slate-700 text-white text-sm focus:ring-2 focus:ring-red-500 outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5">3D Model Animation Key *</label>
                            <select name="model_key" required class="w-full px-3.5 py-2.5 rounded-lg bg-slate-900 border border-slate-700 text-white text-sm font-mono text-purple-300 font-bold focus:ring-2 focus:ring-red-500 outline-none">
                                <option value="kadhai" {{ old('model_key', $product['model_key'] ?? '') === 'kadhai' ? 'selected' : '' }}>kadhai (S.A.S Deep Kadai 3D)</option>
                                <option value="tawa" {{ old('model_key', $product['model_key'] ?? '') === 'tawa' ? 'selected' : '' }}>tawa (Concave / Flat Dosa Tawa 3D)</option>
                                <option value="cooker" {{ old('model_key', $product['model_key'] ?? '') === 'cooker' ? 'selected' : '' }}>cooker (Tri-Ply Pressure Cooker 3D)</option>
                                <option value="frypan" {{ old('model_key', $product['model_key'] ?? '') === 'frypan' ? 'selected' : '' }}>frypan (Hexa Honeycomb Fry Pan 3D)</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5">Selling Price (₹) *</label>
                            <input type="number" step="1" name="price" required value="{{ old('price', $product['price'] ?? 2450) }}" class="w-full px-3.5 py-2.5 rounded-lg bg-slate-900 border border-slate-700 text-white font-bold text-sm focus:ring-2 focus:ring-red-500 outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5">Original / MRP (₹)</label>
                            <input type="number" step="1" name="original_price" value="{{ old('original_price', $product['original_price'] ?? 3200) }}" class="w-full px-3.5 py-2.5 rounded-lg bg-slate-900 border border-slate-700 text-slate-400 text-sm focus:ring-2 focus:ring-red-500 outline-none">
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
                        <input type="text" name="material" value="{{ old('material', $product['material'] ?? 'S.A.S Tri-Ply Clad') }}" class="w-full px-3.5 py-2 rounded-lg bg-slate-900 border border-slate-700 text-white text-xs focus:ring-2 focus:ring-red-500 outline-none">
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

                <div class="mt-4">
                    <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5">Stove Compatibility</label>
                    <input type="text" name="compatibility" value="{{ old('compatibility', $product['compatibility'] ?? 'Gas, Induction, Ceramic, Electric') }}" class="w-full px-3.5 py-2.5 rounded-lg bg-slate-900 border border-slate-700 text-white text-sm focus:ring-2 focus:ring-red-500 outline-none">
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

            <!-- Image & Stock Settings -->
            <div>
                <h3 class="font-bold text-lg text-white border-b border-slate-800 pb-3 mb-4">Imagery & Gallery Management</h3>
                
                <!-- Primary Image -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 items-center">
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5">Primary Featured Image URL</label>
                        <input type="text" name="image" value="{{ old('image', $product['image'] ?? '/images/bright_kadai.jpg') }}" class="w-full px-3.5 py-2 rounded-lg bg-slate-900 border border-slate-700 text-white text-xs font-mono focus:ring-2 focus:ring-red-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5">Or Upload Primary Image</label>
                        <input type="file" name="image_file" accept="image/*" class="w-full text-xs text-slate-400 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-slate-800 file:text-slate-200 hover:file:bg-slate-700">
                    </div>
                </div>

                <!-- Additional Gallery Images -->
                <div class="mt-4 space-y-3">
                    <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider">
                        Additional Gallery Images (Enter one image URL per line for multiple angles/views)
                    </label>
                    @php
                        $galleryText = '';
                        if (!empty($product['images']) && is_array($product['images'])) {
                            // exclude primary image from the raw textarea if it's identical
                            $extraImgs = array_filter($product['images'], fn($img) => $img !== ($product['image'] ?? ''));
                            $galleryText = implode("\n", $extraImgs);
                        }
                    @endphp
                    <textarea name="gallery_raw" rows="3" placeholder="https://example.com/photo2.jpg&#10;https://example.com/photo3.jpg" class="w-full px-4 py-2 rounded-lg bg-slate-900 border border-slate-700 text-white text-xs font-mono focus:ring-2 focus:ring-red-500 outline-none leading-relaxed">{{ old('gallery_raw', $galleryText) }}</textarea>

                    <div>
                        <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5">Or Upload Multiple Gallery Files</label>
                        <input type="file" name="gallery_files[]" multiple accept="image/*" class="w-full text-xs text-slate-400 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-slate-800 file:text-slate-200 hover:file:bg-slate-700">
                    </div>

                    @if(!empty($product['images']) && is_array($product['images']))
                        <div class="pt-2">
                            <span class="text-xs text-slate-400 block mb-2 font-semibold">Active Gallery Preview ({{ count($product['images']) }} images):</span>
                            <div class="flex items-center gap-2.5 flex-wrap">
                                @foreach($product['images'] as $pImg)
                                    <div class="relative size-16 rounded-xl overflow-hidden bg-slate-800 border border-slate-700 p-1 shrink-0">
                                        <img src="{{ asset($pImg) }}" alt="Gallery Image" class="size-full object-cover rounded-lg">
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                <div class="mt-4 flex items-center gap-2">
                    <input type="checkbox" name="in_stock" id="in_stock" value="1" {{ old('in_stock', $product['in_stock'] ?? true) ? 'checked' : '' }} class="size-4 rounded accent-red-600 cursor-pointer">
                    <label for="in_stock" class="text-xs font-semibold text-white cursor-pointer">Available In Stock for Purchase</label>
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
@endsection
