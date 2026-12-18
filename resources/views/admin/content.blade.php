@extends('admin.layout')

@section('title', 'Manage Frontend Content & Sections')
@section('page_title', 'Homepage Content & Section Texts Manager')

@section('content')
<div class="max-w-6xl mx-auto space-y-8">

    <!-- Top Card -->
    <div class="bg-[#1E293B] p-6 rounded-2xl border border-slate-800 shadow-sm flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div>
            <h3 class="text-xl font-bold text-white">Dynamic Frontend Section Manager</h3>
            <p class="text-xs text-slate-400 mt-1">Control all text, banners, hero copy, 3D layer descriptions, orbiting badges, and store announcements.</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('home') }}" target="_blank" class="px-4 py-2 bg-slate-800 hover:bg-slate-700 text-white text-xs font-semibold rounded-xl transition-colors border border-slate-700 flex items-center gap-1.5">
                <span>View Live Site</span>
                <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
            </a>
        </div>
    </div>

    <!-- Master Content Form -->
    <form action="{{ route('admin.content.update') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
        @csrf

        <!-- 1. Hero Banner & Feature Bullets -->
        <div class="bg-[#1E293B] rounded-2xl border border-slate-800 p-6 md:p-8 space-y-6 shadow-sm">
            <div class="border-b border-slate-800 pb-4">
                <span class="text-xs font-bold uppercase tracking-wider text-red-400 block mb-1">Section 1</span>
                <h4 class="text-lg font-bold text-white">Hero Header & Key Selling Points</h4>
                <p class="text-xs text-slate-400">Displayed prominently on the homepage hero fold beside the 3D utensil model.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-300 mb-1.5">Hero Headline Title</label>
                    <input type="text" name="banner_title" value="{{ old('banner_title', $settings['banner_title'] ?? 'WELCOME TO BRIGHT') }}" required class="w-full px-4 py-2.5 rounded-xl bg-slate-800 border border-slate-700 text-sm text-white focus:outline-none focus:border-red-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-300 mb-1.5">Hero Subtitle</label>
                    <input type="text" name="banner_subtitle" value="{{ old('banner_subtitle', $settings['banner_subtitle'] ?? 'Engineered For Healthier, Faster Indian Cooking with Tri-Ply Cladding') }}" required class="w-full px-4 py-2.5 rounded-xl bg-slate-800 border border-slate-700 text-sm text-white focus:outline-none focus:border-red-500">
                </div>
            </div>

            <div class="space-y-3 pt-2">
                <label class="block text-xs font-semibold uppercase text-slate-300">Hero Checklist Bullets (3 Key Highlights)</label>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <span class="text-[11px] text-slate-400 block mb-1">Bullet 1</span>
                        <input type="text" name="hero_bullet_1" value="{{ old('hero_bullet_1', $settings['hero_bullet_1'] ?? 'Food Grade SS 304 cooking surface — 100% reaction-free') }}" class="w-full px-3.5 py-2 rounded-xl bg-slate-800 border border-slate-700 text-xs text-white focus:outline-none focus:border-red-500">
                    </div>
                    <div>
                        <span class="text-[11px] text-slate-400 block mb-1">Bullet 2</span>
                        <input type="text" name="hero_bullet_2" value="{{ old('hero_bullet_2', $settings['hero_bullet_2'] ?? '99.5% pure aluminium thermal core — 25% faster heat, zero hotspots') }}" class="w-full px-3.5 py-2 rounded-xl bg-slate-800 border border-slate-700 text-xs text-white focus:outline-none focus:border-red-500">
                    </div>
                    <div>
                        <span class="text-[11px] text-slate-400 block mb-1">Bullet 3</span>
                        <input type="text" name="hero_bullet_3" value="{{ old('hero_bullet_3', $settings['hero_bullet_3'] ?? 'Magnetic induction base — Gas, Induction & Dishwasher ready') }}" class="w-full px-3.5 py-2 rounded-xl bg-slate-800 border border-slate-700 text-xs text-white focus:outline-none focus:border-red-500">
                    </div>
                </div>
            </div>

            <!-- Hero Product Showcase Image, Positioning & Rotation Controls -->
            <div class="pt-4 border-t border-slate-800 space-y-4">
                <div>
                    <h5 class="text-sm font-bold text-amber-400 uppercase tracking-wider">Default Home Screen Product, Hero Showcase & Section Visibility</h5>
                    <p class="text-xs text-slate-400">Choose which product is featured by default on the home screen, configure hero alignment/rotation, and show or hide homepage sections.</p>
                </div>

                <!-- Default Home Product Selector -->
                <div class="p-4 rounded-xl bg-slate-900/70 border border-amber-500/30">
                    <label class="block text-xs font-semibold uppercase text-amber-300 mb-1.5">★ Default Home Screen Featured Product (Hero & 3D Showcase)</label>
                    <select name="default_home_product_id" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-800 border border-slate-700 text-xs text-white font-semibold">
                        @foreach(($products ?? []) as $hp)
                            <option value="{{ $hp['id'] }}" {{ (int) ($settings['default_home_product_id'] ?? 9) === (int) $hp['id'] ? 'selected' : '' }}>
                                {{ $hp['name'] }} ({{ $hp['series'] ?? 'Classic' }} • {{ $hp['model_key'] ?? 'kadhai' }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Show / Hide Homepage Sections -->
                <div class="p-4 rounded-xl bg-slate-900/70 border border-slate-800 space-y-2.5">
                    <span class="block text-xs font-semibold uppercase text-slate-300">Which Sections Show on Home Screen</span>
                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3 text-xs text-slate-200">
                        <label class="inline-flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="show_hero_showcase" value="1" {{ ($settings['show_hero_showcase'] ?? true) ? 'checked' : '' }} class="accent-red-600 rounded">
                            <span>Hero Product Box</span>
                        </label>
                        <label class="inline-flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="show_3d_sequence" value="1" {{ ($settings['show_3d_sequence'] ?? true) ? 'checked' : '' }} class="accent-red-600 rounded">
                            <span>3D Dissection Sequence</span>
                        </label>
                        <label class="inline-flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="show_nonstick_section" value="1" {{ ($settings['show_nonstick_section'] ?? true) ? 'checked' : '' }} class="accent-red-600 rounded">
                            <span>Non-Stick Category</span>
                        </label>
                        <label class="inline-flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="show_anodised_section" value="1" {{ ($settings['show_anodised_section'] ?? true) ? 'checked' : '' }} class="accent-red-600 rounded">
                            <span>Hard Anodised Category</span>
                        </label>
                        <label class="inline-flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="show_triply_section" value="1" {{ ($settings['show_triply_section'] ?? true) ? 'checked' : '' }} class="accent-red-600 rounded">
                            <span>Tri-Ply Category</span>
                        </label>
                        <label class="inline-flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="show_layer_section" value="1" {{ ($settings['show_layer_section'] ?? true) ? 'checked' : '' }} class="accent-red-600 rounded">
                            <span>Layer Visualizations</span>
                        </label>
                        <label class="inline-flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="show_iso_section" value="1" {{ ($settings['show_iso_section'] ?? true) ? 'checked' : '' }} class="accent-red-600 rounded">
                            <span>ISI Quality Section</span>
                        </label>
                        <label class="inline-flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="show_vision_section" value="1" {{ ($settings['show_vision_section'] ?? true) ? 'checked' : '' }} class="accent-red-600 rounded">
                            <span>Vision & Mission</span>
                        </label>
                        <label class="inline-flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="show_catalog_section" value="1" {{ ($settings['show_catalog_section'] ?? true) ? 'checked' : '' }} class="accent-red-600 rounded">
                            <span>Signature Products Grid</span>
                        </label>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-semibold uppercase text-slate-300 mb-1.5">Showcase Layout Position</label>
                        <select name="hero_layout_position" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-800 border border-slate-700 text-xs text-white">
                            <option value="right" {{ ($settings['hero_layout_position'] ?? 'right') === 'right' ? 'selected' : '' }}>Right of Headline (Default)</option>
                            <option value="left" {{ ($settings['hero_layout_position'] ?? '') === 'left' ? 'selected' : '' }}>Left of Headline</option>
                            <option value="center" {{ ($settings['hero_layout_position'] ?? '') === 'center' ? 'selected' : '' }}>Balanced Split</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase text-slate-300 mb-1.5">Primary Hero Image URL</label>
                        <input type="text" name="hero_showcase_image" value="{{ old('hero_showcase_image', $settings['hero_showcase_image'] ?? '/images/bright_kadai.jpg') }}" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-800 border border-slate-700 text-xs font-mono text-white">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase text-slate-300 mb-1.5">Or Upload Hero Image</label>
                        <input type="file" name="hero_showcase_file" accept="image/*" class="w-full text-xs text-slate-400 file:mr-2 file:py-2 file:px-3 file:rounded-lg file:border-0 file:bg-slate-700 file:text-white">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 items-center">
                    <div class="flex items-center gap-2 pt-3">
                        <input type="checkbox" name="hero_auto_rotate" id="hero_auto_rotate" value="1" {{ !empty($settings['hero_auto_rotate']) ? 'checked' : '' }} class="size-4 accent-red-600 rounded">
                        <label for="hero_auto_rotate" class="text-xs font-semibold text-white">Enable Auto-Rotation</label>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase text-slate-300 mb-1">Rotation Speed (1–12)</label>
                        <input type="number" name="hero_rotation_speed" min="0" max="12" value="{{ old('hero_rotation_speed', $settings['hero_rotation_speed'] ?? 4) }}" class="w-full px-3 py-2 rounded-xl bg-slate-800 border border-slate-700 text-xs text-white">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase text-slate-300 mb-1">Horizontal Offset X (px)</label>
                        <input type="number" name="hero_image_offset_x" min="-200" max="200" value="{{ old('hero_image_offset_x', $settings['hero_image_offset_x'] ?? 0) }}" class="w-full px-3 py-2 rounded-xl bg-slate-800 border border-slate-700 text-xs text-white">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase text-slate-300 mb-1">Vertical Offset Y (px)</label>
                        <input type="number" name="hero_image_offset_y" min="-200" max="200" value="{{ old('hero_image_offset_y', $settings['hero_image_offset_y'] ?? 0) }}" class="w-full px-3 py-2 rounded-xl bg-slate-800 border border-slate-700 text-xs text-white">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-300 mb-1.5">Hero Multi-Angle Gallery URLs (One per line)</label>
                    @php
                        $heroGalText = is_array($settings['hero_gallery_images'] ?? null)
                            ? implode("\n", $settings['hero_gallery_images'])
                            : "/images/bright_kadai.jpg\n/images/triply_kadhai.jpg\n/images/cast_iron_tawa.jpg\n/images/brass_cookware.jpg";
                    @endphp
                    <textarea name="hero_gallery_raw" rows="3" class="w-full px-3.5 py-2 rounded-xl bg-slate-800 border border-slate-700 text-xs font-mono text-white">{{ old('hero_gallery_raw', $heroGalText) }}</textarea>
                </div>
            </div>
        </div>

        <!-- 1B. Homepage Category Banners & ISI Certification -->
        <div class="bg-[#1E293B] rounded-2xl border border-slate-800 p-6 md:p-8 space-y-6 shadow-sm">
            <div class="border-b border-slate-800 pb-4">
                <span class="text-xs font-bold uppercase tracking-wider text-red-400 block mb-1">Homepage Category Sections & ISI</span>
                <h4 class="text-lg font-bold text-white">Non-Stick, Hard Anodised & Tri-Ply Banners + ISI Certification</h4>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="p-4 rounded-xl bg-slate-800/70 border border-slate-700/60 space-y-2">
                    <span class="text-xs font-bold text-red-400">1. Non-Stick Banner</span>
                    <input type="text" name="cat_nonstick_title" value="{{ old('cat_nonstick_title', $settings['cat_nonstick_title'] ?? 'Non-Stick Cookware') }}" class="w-full px-3 py-1.5 rounded-lg bg-slate-900 border border-slate-700 text-xs text-white" placeholder="Title">
                    <input type="text" name="cat_nonstick_banner" value="{{ old('cat_nonstick_banner', $settings['cat_nonstick_banner'] ?? '/images/cast_iron_tawa.jpg') }}" class="w-full px-3 py-1.5 rounded-lg bg-slate-900 border border-slate-700 text-xs font-mono text-white" placeholder="Banner URL">
                    <textarea name="cat_nonstick_subtitle" rows="2" class="w-full px-3 py-1.5 rounded-lg bg-slate-900 border border-slate-700 text-xs text-slate-300">{{ old('cat_nonstick_subtitle', $settings['cat_nonstick_subtitle'] ?? '') }}</textarea>
                </div>
                <div class="p-4 rounded-xl bg-slate-800/70 border border-slate-700/60 space-y-2">
                    <span class="text-xs font-bold text-slate-300">2. Hard Anodised Banner</span>
                    <input type="text" name="cat_anodised_title" value="{{ old('cat_anodised_title', $settings['cat_anodised_title'] ?? 'Hard Anodised Cookware') }}" class="w-full px-3 py-1.5 rounded-lg bg-slate-900 border border-slate-700 text-xs text-white" placeholder="Title">
                    <input type="text" name="cat_anodised_banner" value="{{ old('cat_anodised_banner', $settings['cat_anodised_banner'] ?? '/images/bright_banner_anodized.jpg') }}" class="w-full px-3 py-1.5 rounded-lg bg-slate-900 border border-slate-700 text-xs font-mono text-white" placeholder="Banner URL">
                    <textarea name="cat_anodised_subtitle" rows="2" class="w-full px-3 py-1.5 rounded-lg bg-slate-900 border border-slate-700 text-xs text-slate-300">{{ old('cat_anodised_subtitle', $settings['cat_anodised_subtitle'] ?? '') }}</textarea>
                </div>
                <div class="p-4 rounded-xl bg-slate-800/70 border border-slate-700/60 space-y-2">
                    <span class="text-xs font-bold text-amber-400">3. Tri-Ply Banner</span>
                    <input type="text" name="cat_triply_title" value="{{ old('cat_triply_title', $settings['cat_triply_title'] ?? 'Tri-Ply Cookware') }}" class="w-full px-3 py-1.5 rounded-lg bg-slate-900 border border-slate-700 text-xs text-white" placeholder="Title">
                    <input type="text" name="cat_triply_banner" value="{{ old('cat_triply_banner', $settings['cat_triply_banner'] ?? '/images/bright_kadai.jpg') }}" class="w-full px-3 py-1.5 rounded-lg bg-slate-900 border border-slate-700 text-xs font-mono text-white" placeholder="Banner URL">
                    <textarea name="cat_triply_subtitle" rows="2" class="w-full px-3 py-1.5 rounded-lg bg-slate-900 border border-slate-700 text-xs text-slate-300">{{ old('cat_triply_subtitle', $settings['cat_triply_subtitle'] ?? '') }}</textarea>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 pt-2 border-t border-slate-800">
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-300 mb-1.5">Verified ISI Certification Number</label>
                    <input type="text" name="isi_number" value="{{ old('isi_number', $settings['isi_number'] ?? '') }}" placeholder="Enter verified client ISI / CM/L number" class="w-full px-3.5 py-2 rounded-xl bg-slate-800 border border-slate-700 text-xs text-white">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-xs font-semibold uppercase text-slate-300 mb-1.5">ISI Section Headline</label>
                    <input type="text" name="isi_title" value="{{ old('isi_title', $settings['isi_title'] ?? '') }}" class="w-full px-3.5 py-2 rounded-xl bg-slate-800 border border-slate-700 text-xs text-white">
                </div>
                <div class="md:col-span-3">
                    <label class="block text-xs font-semibold uppercase text-slate-300 mb-1.5">ISI Quality Description</label>
                    <textarea name="isi_description" rows="2" class="w-full px-3.5 py-2 rounded-xl bg-slate-800 border border-slate-700 text-xs text-slate-300">{{ old('isi_description', $settings['isi_description'] ?? '') }}</textarea>
                </div>
            </div>
        </div>

        <!-- 2. Orbiting Benefits Badges (Section 2) -->
        <div class="bg-[#1E293B] rounded-2xl border border-slate-800 p-6 md:p-8 space-y-6 shadow-sm">
            <div class="border-b border-slate-800 pb-4">
                <span class="text-xs font-bold uppercase tracking-wider text-red-400 block mb-1">Section 2</span>
                <h4 class="text-lg font-bold text-white">4 Orbiting Circular Badges</h4>
                <p class="text-xs text-slate-400">These 4 circular badges dynamically orbit around the 3D model during scroll in the benefits section.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-300 mb-1.5">Section Title</label>
                    <input type="text" name="benefits_title" value="{{ old('benefits_title', $settings['benefits_title'] ?? 'PRECISION CRAFTED FOR INDIAN KITCHENS') }}" class="w-full px-4 py-2.5 rounded-xl bg-slate-800 border border-slate-700 text-sm text-white focus:outline-none focus:border-red-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-300 mb-1.5">Section Subtitle</label>
                    <input type="text" name="benefits_subtitle" value="{{ old('benefits_subtitle', $settings['benefits_subtitle'] ?? 'Bonded under 1000-tonne hydraulic pressure to eliminate hotspots, cut fuel consumption, and protect authentic regional flavors.') }}" class="w-full px-4 py-2.5 rounded-xl bg-slate-800 border border-slate-700 text-sm text-white focus:outline-none focus:border-red-500">
                </div>
            </div>

            <!-- 4 Badges Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 pt-2">
                <!-- Badge 1 -->
                <div class="p-4 rounded-xl bg-slate-800/80 border border-slate-700/60 space-y-2">
                    <span class="text-xs font-bold text-red-400">Badge 1</span>
                    <input type="text" name="badge_1_val" value="{{ old('badge_1_val', $settings['badge_1_val'] ?? '5YR') }}" placeholder="Val: 5YR" class="w-full px-3 py-1.5 rounded-lg bg-slate-900 border border-slate-700 text-xs text-white">
                    <input type="text" name="badge_1_label" value="{{ old('badge_1_label', $settings['badge_1_label'] ?? 'Warranty') }}" placeholder="Label: Warranty" class="w-full px-3 py-1.5 rounded-lg bg-slate-900 border border-slate-700 text-xs text-white">
                    <input type="text" name="badge_1_desc" value="{{ old('badge_1_desc', $settings['badge_1_desc'] ?? 'Full replacement') }}" placeholder="Desc: Full replacement" class="w-full px-3 py-1.5 rounded-lg bg-slate-900 border border-slate-700 text-xs text-white">
                </div>

                <!-- Badge 2 -->
                <div class="p-4 rounded-xl bg-slate-800/80 border border-slate-700/60 space-y-2">
                    <span class="text-xs font-bold text-red-400">Badge 2</span>
                    <input type="text" name="badge_2_val" value="{{ old('badge_2_val', $settings['badge_2_val'] ?? '2.5MM') }}" placeholder="Val: 2.5MM" class="w-full px-3 py-1.5 rounded-lg bg-slate-900 border border-slate-700 text-xs text-white">
                    <input type="text" name="badge_2_label" value="{{ old('badge_2_label', $settings['badge_2_label'] ?? 'Tri-Ply Cladding') }}" placeholder="Label: Tri-Ply Clad" class="w-full px-3 py-1.5 rounded-lg bg-slate-900 border border-slate-700 text-xs text-white">
                    <input type="text" name="badge_2_desc" value="{{ old('badge_2_desc', $settings['badge_2_desc'] ?? 'Zero hotspots') }}" placeholder="Desc: Zero hotspots" class="w-full px-3 py-1.5 rounded-lg bg-slate-900 border border-slate-700 text-xs text-white">
                </div>

                <!-- Badge 3 -->
                <div class="p-4 rounded-xl bg-slate-800/80 border border-slate-700/60 space-y-2">
                    <span class="text-xs font-bold text-red-400">Badge 3</span>
                    <input type="text" name="badge_3_val" value="{{ old('badge_3_val', $settings['badge_3_val'] ?? '100%') }}" placeholder="Val: 100%" class="w-full px-3 py-1.5 rounded-lg bg-slate-900 border border-slate-700 text-xs text-white">
                    <input type="text" name="badge_3_label" value="{{ old('badge_3_label', $settings['badge_3_label'] ?? 'Food Grade') }}" placeholder="Label: Food Grade" class="w-full px-3 py-1.5 rounded-lg bg-slate-900 border border-slate-700 text-xs text-white">
                    <input type="text" name="badge_3_desc" value="{{ old('badge_3_desc', $settings['badge_3_desc'] ?? 'Surgical 304 safe') }}" placeholder="Desc: Surgical safe" class="w-full px-3 py-1.5 rounded-lg bg-slate-900 border border-slate-700 text-xs text-white">
                </div>

                <!-- Badge 4 -->
                <div class="p-4 rounded-xl bg-slate-800/80 border border-slate-700/60 space-y-2">
                    <span class="text-xs font-bold text-red-400">Badge 4</span>
                    <input type="text" name="badge_4_val" value="{{ old('badge_4_val', $settings['badge_4_val'] ?? '25%') }}" placeholder="Val: 25%" class="w-full px-3 py-1.5 rounded-lg bg-slate-900 border border-slate-700 text-xs text-white">
                    <input type="text" name="badge_4_label" value="{{ old('badge_4_label', $settings['badge_4_label'] ?? 'Fuel Saved') }}" placeholder="Label: Fuel Saved" class="w-full px-3 py-1.5 rounded-lg bg-slate-900 border border-slate-700 text-xs text-white">
                    <input type="text" name="badge_4_desc" value="{{ old('badge_4_desc', $settings['badge_4_desc'] ?? 'Rapid conduction') }}" placeholder="Desc: Rapid conduction" class="w-full px-3 py-1.5 rounded-lg bg-slate-900 border border-slate-700 text-xs text-white">
                </div>
            </div>
        </div>

        <!-- 3. 3D Cutaway Metallurgy Layers (Section 3) -->
        <div class="bg-[#1E293B] rounded-2xl border border-slate-800 p-6 md:p-8 space-y-6 shadow-sm">
            <div class="border-b border-slate-800 pb-4">
                <span class="text-xs font-bold uppercase tracking-wider text-red-400 block mb-1">Section 3</span>
                <h4 class="text-lg font-bold text-white">3D Dissection Metallurgy Leader Lines</h4>
                <p class="text-xs text-slate-400">These titles and descriptions are pointed to directly by the SVG leader lines pointing to the 3D model.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <!-- Layer 1 -->
                <div class="p-4 rounded-xl bg-slate-800/80 border border-slate-700/60 space-y-2">
                    <span class="text-xs font-bold text-slate-300">Outer Magnetic Layer</span>
                    <input type="text" name="layer_1_title" value="{{ old('layer_1_title', $settings['layer_1_title'] ?? 'LAYER 1: INDUCTION 430 ARMOR') }}" class="w-full px-3.5 py-2 rounded-lg bg-slate-900 border border-slate-700 text-xs text-white">
                    <input type="text" name="layer_1_desc" value="{{ old('layer_1_desc', $settings['layer_1_desc'] ?? 'Magnetic 430 stainless steel armor') }}" class="w-full px-3.5 py-2 rounded-lg bg-slate-900 border border-slate-700 text-xs text-slate-300">
                </div>

                <!-- Layer 2 -->
                <div class="p-4 rounded-xl bg-slate-800/80 border border-slate-700/60 space-y-2">
                    <span class="text-xs font-bold text-amber-400">Pure Aluminium Thermal Core</span>
                    <input type="text" name="layer_2_title" value="{{ old('layer_2_title', $settings['layer_2_title'] ?? 'LAYER 2: 99.5% PURE AL CORE') }}" class="w-full px-3.5 py-2 rounded-lg bg-slate-900 border border-slate-700 text-xs text-white">
                    <input type="text" name="layer_2_desc" value="{{ old('layer_2_desc', $settings['layer_2_desc'] ?? 'Orange aluminum thermal core') }}" class="w-full px-3.5 py-2 rounded-lg bg-slate-900 border border-slate-700 text-xs text-slate-300">
                </div>

                <!-- Layer 3 -->
                <div class="p-4 rounded-xl bg-slate-800/80 border border-slate-700/60 space-y-2">
                    <span class="text-xs font-bold text-slate-300">Inner Food Contact Surface</span>
                    <input type="text" name="layer_3_title" value="{{ old('layer_3_title', $settings['layer_3_title'] ?? 'LAYER 3: FOOD GRADE 304') }}" class="w-full px-3.5 py-2 rounded-lg bg-slate-900 border border-slate-700 text-xs text-white">
                    <input type="text" name="layer_3_desc" value="{{ old('layer_3_desc', $settings['layer_3_desc'] ?? 'Hygienic, zero-reaction steel') }}" class="w-full px-3.5 py-2 rounded-lg bg-slate-900 border border-slate-700 text-xs text-slate-300">
                </div>
            </div>
        </div>

        <!-- 4. Vision & Mission (Section 4) -->
        <div class="bg-[#1E293B] rounded-2xl border border-slate-800 p-6 md:p-8 space-y-6 shadow-sm">
            <div class="border-b border-slate-800 pb-4">
                <span class="text-xs font-bold uppercase tracking-wider text-red-400 block mb-1">Section 4</span>
                <h4 class="text-lg font-bold text-white">Company Vision & Mission</h4>
                <p class="text-xs text-slate-400">Extracted from brighthomeappliances.in to communicate authentic brand heritage.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-300 mb-1.5">Our Vision Statement</label>
                    <textarea name="about_vision" rows="3" class="w-full px-4 py-2.5 rounded-xl bg-slate-800 border border-slate-700 text-sm text-white focus:outline-none focus:border-red-500">{{ old('about_vision', $settings['about_vision'] ?? '') }}</textarea>
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-300 mb-1.5">Our Mission Statement</label>
                    <textarea name="about_mission" rows="3" class="w-full px-4 py-2.5 rounded-xl bg-slate-800 border border-slate-700 text-sm text-white focus:outline-none focus:border-red-500">{{ old('about_mission', $settings['about_mission'] ?? '') }}</textarea>
                </div>
            </div>
        </div>

        <!-- 5. Signature Products Section (Section 5) -->
        <div class="bg-[#1E293B] rounded-2xl border border-slate-800 p-6 md:p-8 space-y-6 shadow-sm">
            <div class="border-b border-slate-800 pb-4">
                <span class="text-xs font-bold uppercase tracking-wider text-red-400 block mb-1">Section 5</span>
                <h4 class="text-lg font-bold text-white">Catalog Grid Section Headings</h4>
                <p class="text-xs text-slate-400">Headings above the full-width product catalog showcase on the homepage.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-300 mb-1.5">Top Tagline / Subtitle</label>
                    <input type="text" name="catalog_tagline" value="{{ old('catalog_tagline', $settings['catalog_tagline'] ?? 'CERTIFIED COOKWARE & APPLIANCES') }}" class="w-full px-4 py-2.5 rounded-xl bg-slate-800 border border-slate-700 text-sm text-white focus:outline-none focus:border-red-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-300 mb-1.5">Main Section Heading</label>
                    <input type="text" name="catalog_title" value="{{ old('catalog_title', $settings['catalog_title'] ?? 'SIGNATURE BRIGHT PRODUCTS') }}" class="w-full px-4 py-2.5 rounded-xl bg-slate-800 border border-slate-700 text-sm text-white focus:outline-none focus:border-red-500">
                </div>
            </div>
        </div>

        <!-- 6. Why Tri-Ply Section (Section 6) -->
        <div class="bg-[#1E293B] rounded-2xl border border-slate-800 p-6 md:p-8 space-y-6 shadow-sm">
            <div class="border-b border-slate-800 pb-4">
                <span class="text-xs font-bold uppercase tracking-wider text-red-400 block mb-1">Section 6</span>
                <h4 class="text-lg font-bold text-white">Features & Metallurgy Explanation</h4>
                <p class="text-xs text-slate-400">Explains why food grade Tri-Ply is superior to chemical non-stick pans.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-300 mb-1.5">Tagline</label>
                    <input type="text" name="why_tagline" value="{{ old('why_tagline', $settings['why_tagline'] ?? 'HEALTHIER COOKING') }}" class="w-full px-4 py-2.5 rounded-xl bg-slate-800 border border-slate-700 text-sm text-white">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-300 mb-1.5">Main Title</label>
                    <input type="text" name="why_title" value="{{ old('why_title', $settings['why_title'] ?? 'WHY TRI-PLY REPLACES TRADITIONAL NON-STICK PANS') }}" class="w-full px-4 py-2.5 rounded-xl bg-slate-800 border border-slate-700 text-sm text-white">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-300 mb-1.5">First Paragraph</label>
                    <textarea name="why_desc1" rows="3" class="w-full px-4 py-2.5 rounded-xl bg-slate-800 border border-slate-700 text-sm text-white">{{ old('why_desc1', $settings['why_desc1'] ?? '') }}</textarea>
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-300 mb-1.5">Second Paragraph</label>
                    <textarea name="why_desc2" rows="3" class="w-full px-4 py-2.5 rounded-xl bg-slate-800 border border-slate-700 text-sm text-white">{{ old('why_desc2', $settings['why_desc2'] ?? '') }}</textarea>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-300 mb-1.5">Checkmark 1</label>
                    <input type="text" name="why_bullet1" value="{{ old('why_bullet1', $settings['why_bullet1'] ?? 'Zero Toxic PFAS / PFOA') }}" class="w-full px-3.5 py-2 rounded-xl bg-slate-800 border border-slate-700 text-xs text-white">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-300 mb-1.5">Checkmark 2</label>
                    <input type="text" name="why_bullet2" value="{{ old('why_bullet2', $settings['why_bullet2'] ?? 'Metal Spoon Safe') }}" class="w-full px-3.5 py-2 rounded-xl bg-slate-800 border border-slate-700 text-xs text-white">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-300 mb-1.5">Checkmark 3</label>
                    <input type="text" name="why_bullet3" value="{{ old('why_bullet3', $settings['why_bullet3'] ?? 'Induction & Gas Friendly') }}" class="w-full px-3.5 py-2 rounded-xl bg-slate-800 border border-slate-700 text-xs text-white">
                </div>
            </div>
        </div>

        <!-- 7. Commercial Offers, Coupons & Shipping -->
        <div class="bg-[#1E293B] rounded-2xl border border-slate-800 p-6 md:p-8 space-y-6 shadow-sm">
            <div class="border-b border-slate-800 pb-4">
                <span class="text-xs font-bold uppercase tracking-wider text-emerald-400 block mb-1">Store Offers & Commercials</span>
                <h4 class="text-lg font-bold text-white">Promos, Shipping Threshold & Warranty Duration</h4>
                <p class="text-xs text-slate-400">Controls top announcement strip, cart free shipping progress bar, and warranty deed certificate duration.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-5">
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-300 mb-1.5">Free Shipping Min (₹)</label>
                    <input type="number" name="free_shipping_min" value="{{ old('free_shipping_min', $settings['free_shipping_min'] ?? 999) }}" class="w-full px-4 py-2.5 rounded-xl bg-slate-800 border border-slate-700 text-sm text-white">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-300 mb-1.5">Promo Coupon Code</label>
                    <input type="text" name="coupon_code" value="{{ old('coupon_code', $settings['coupon_code'] ?? 'BRIGHT10') }}" class="w-full px-4 py-2.5 rounded-xl bg-slate-800 border border-slate-700 text-sm font-mono text-white">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-300 mb-1.5">Coupon Discount (%)</label>
                    <input type="number" name="coupon_discount" value="{{ old('coupon_discount', $settings['coupon_discount'] ?? 10) }}" min="1" max="100" class="w-full px-4 py-2.5 rounded-xl bg-slate-800 border border-slate-700 text-sm text-white">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-300 mb-1.5">Warranty Duration (Years)</label>
                    <input type="number" name="warranty_years" value="{{ old('warranty_years', $settings['warranty_years'] ?? 5) }}" min="1" max="100" class="w-full px-4 py-2.5 rounded-xl bg-slate-800 border border-slate-700 text-sm text-white">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase text-slate-300 mb-1.5">Announcement Strip Message</label>
                <input type="text" name="announcement" value="{{ old('announcement', $settings['announcement'] ?? '') }}" class="w-full px-4 py-2.5 rounded-xl bg-slate-800 border border-slate-700 text-sm text-white">
            </div>
        </div>

        <!-- Sticky Save Button -->
        <div class="sticky bottom-6 z-20 flex items-center justify-between p-4 rounded-2xl bg-[#0F172A]/90 backdrop-blur-xl border border-slate-700 shadow-2xl">
            <span class="text-xs text-slate-400">All modifications immediately update live pages upon save.</span>
            <button type="submit" class="px-8 py-3 bg-red-600 hover:bg-red-500 text-white font-bold text-sm uppercase tracking-wider rounded-xl transition-all shadow-lg shadow-red-600/30 cursor-pointer">
                Save Frontend Content
            </button>
        </div>

    </form>
</div>
@endsection
