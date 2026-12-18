@extends('admin.layout')

@section('title', 'Theme & Dynamic Controls')
@section('page_title', 'Dynamic Theme, Colors & 3D Engine Customizer')

@section('content')
<form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" id="theme-settings-form" class="space-y-8">
    @csrf

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

        <!-- Left Column: Form Controls (8 Cols) -->
        <div class="lg:col-span-8 space-y-6">

            <!-- 1. Color Palette Customizer -->
            <div class="p-6 rounded-2xl bg-[#1E293B] border border-slate-800 shadow-xl">
                <div class="flex items-center gap-3 mb-6 pb-4 border-b border-slate-800">
                    <div class="size-10 rounded-xl bg-red-500/10 text-red-400 flex items-center justify-center">
                        <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-bold text-lg text-white">Dynamic Color Palette</h3>
                        <p class="text-xs text-slate-400">Controls the primary identity, buttons, badges, accents, and background across the whole site.</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <!-- Primary Color -->
                    <div class="p-4 rounded-xl bg-slate-850 border border-slate-800">
                        <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">
                            Primary Brand Color (Buttons & Badges)
                        </label>
                        <div class="flex items-center gap-3">
                            <input type="color" id="primary_color_picker" value="{{ $settings['primary_color'] ?? '#ED1C24' }}" class="size-11 rounded-lg border-0 cursor-pointer bg-transparent shrink-0">
                            <input type="text" name="primary_color" id="primary_color" value="{{ $settings['primary_color'] ?? '#ED1C24' }}" class="flex-1 px-3.5 py-2.5 rounded-lg bg-slate-900 border border-slate-700 text-white font-mono text-sm uppercase focus:ring-2 focus:ring-red-500 outline-none">
                        </div>
                        <span class="text-[11px] text-slate-400 mt-1.5 block">Official Bright Home signature red: #ED1C24</span>
                    </div>

                    <!-- Secondary Color -->
                    <div class="p-4 rounded-xl bg-slate-850 border border-slate-800">
                        <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">
                            Secondary / Slate Color
                        </label>
                        <div class="flex items-center gap-3">
                            <input type="color" id="secondary_color_picker" value="{{ $settings['secondary_color'] ?? '#4C5462' }}" class="size-11 rounded-lg border-0 cursor-pointer bg-transparent shrink-0">
                            <input type="text" name="secondary_color" id="secondary_color" value="{{ $settings['secondary_color'] ?? '#4C5462' }}" class="flex-1 px-3.5 py-2.5 rounded-lg bg-slate-900 border border-slate-700 text-white font-mono text-sm uppercase focus:ring-2 focus:ring-red-500 outline-none">
                        </div>
                        <span class="text-[11px] text-slate-400 mt-1.5 block">Official Slate Grey: #4C5462</span>
                    </div>

                    <!-- Accent Color -->
                    <div class="p-4 rounded-xl bg-slate-850 border border-slate-800">
                        <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">
                            Accent Gold / Highlight Color
                        </label>
                        <div class="flex items-center gap-3">
                            <input type="color" id="accent_color_picker" value="{{ $settings['accent_color'] ?? '#FFB900' }}" class="size-11 rounded-lg border-0 cursor-pointer bg-transparent shrink-0">
                            <input type="text" name="accent_color" id="accent_color" value="{{ $settings['accent_color'] ?? '#FFB900' }}" class="flex-1 px-3.5 py-2.5 rounded-lg bg-slate-900 border border-slate-700 text-white font-mono text-sm uppercase focus:ring-2 focus:ring-red-500 outline-none">
                        </div>
                        <span class="text-[11px] text-slate-400 mt-1.5 block">Used on stars, ratings & highlights: #FFB900</span>
                    </div>

                    <!-- Background Color -->
                    <div class="p-4 rounded-xl bg-slate-850 border border-slate-800">
                        <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">
                            Site Background Color
                        </label>
                        <div class="flex items-center gap-3">
                            <input type="color" id="bg_color_picker" value="{{ $settings['bg_color'] ?? '#F8F8F4' }}" class="size-11 rounded-lg border-0 cursor-pointer bg-transparent shrink-0">
                            <input type="text" name="bg_color" id="bg_color" value="{{ $settings['bg_color'] ?? '#F8F8F4' }}" class="flex-1 px-3.5 py-2.5 rounded-lg bg-slate-900 border border-slate-700 text-white font-mono text-sm uppercase focus:ring-2 focus:ring-red-500 outline-none">
                        </div>
                        <span class="text-[11px] text-slate-400 mt-1.5 block">Porcelain / warm white background: #F8F8F4</span>
                    </div>

                    <!-- Text Dark Color -->
                    <div class="p-4 rounded-xl bg-slate-850 border border-slate-800">
                        <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">
                            Body Text Dark Color
                        </label>
                        <div class="flex items-center gap-3">
                            <input type="color" id="text_color_picker" value="{{ $settings['text_color'] ?? '#1A1715' }}" class="size-11 rounded-lg border-0 cursor-pointer bg-transparent shrink-0">
                            <input type="text" name="text_color" id="text_color" value="{{ $settings['text_color'] ?? '#1A1715' }}" class="flex-1 px-3.5 py-2.5 rounded-lg bg-slate-900 border border-slate-700 text-white font-mono text-sm uppercase focus:ring-2 focus:ring-red-500 outline-none">
                        </div>
                    </div>

                    <!-- Default Storefront UI Theme -->
                    <div class="p-4 rounded-xl bg-slate-850 border border-slate-800">
                        <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">
                            Default Storefront Theme
                        </label>
                        <select name="default_theme" class="w-full px-3.5 py-2.5 rounded-lg bg-slate-900 border border-slate-700 text-white text-sm focus:ring-2 focus:ring-red-500 outline-none">
                            <option value="day" {{ ($settings['default_theme'] ?? 'day') === 'day' ? 'selected' : '' }}>☀ Day Mode (Warm Porcelain)</option>
                            <option value="night" {{ ($settings['default_theme'] ?? '') === 'night' ? 'selected' : '' }}>🌙 Night Mode (Dark Theme)</option>
                            <option value="bright" {{ ($settings['default_theme'] ?? '') === 'bright' ? 'selected' : '' }}>🔥 Bright Color Theme</option>
                            <option value="light" {{ ($settings['default_theme'] ?? '') === 'light' ? 'selected' : '' }}>✨ Light Minimal Theme</option>
                        </select>
                        <span class="text-[11px] text-slate-400 mt-1.5 block">Visitors can switch themes anytime in the header bar.</span>
                    </div>
                </div>
            </div>

            <!-- 2. Typography & Fonts Customizer -->
            <div class="p-6 rounded-2xl bg-[#1E293B] border border-slate-800 shadow-xl">
                <div class="flex items-center gap-3 mb-6 pb-4 border-b border-slate-800">
                    <div class="size-10 rounded-xl bg-amber-500/10 text-amber-400 flex items-center justify-center">
                        <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 5h12M9 5v14m0 0h3m-3 0H6" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-bold text-lg text-white">Typography & Fonts</h3>
                        <p class="text-xs text-slate-400">Select typography for headlines, navigation titles, and general body reading.</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <!-- Heading Font -->
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">
                            Heading Font Family
                        </label>
                        <select name="font_heading" id="font_heading_select" class="w-full px-3.5 py-2.5 rounded-lg bg-slate-900 border border-slate-700 text-white text-sm focus:ring-2 focus:ring-red-500 outline-none">
                            <option value="Raleway" {{ ($settings['font_heading'] ?? '') === 'Raleway' ? 'selected' : '' }}>Raleway (Official Bright Home Font)</option>
                            <option value="Khand" {{ ($settings['font_heading'] ?? '') === 'Khand' ? 'selected' : '' }}>Khand (Bold Condensed Indian Craft)</option>
                            <option value="Montserrat" {{ ($settings['font_heading'] ?? '') === 'Montserrat' ? 'selected' : '' }}>Montserrat (Modern Clean Geometric)</option>
                            <option value="Poppins" {{ ($settings['font_heading'] ?? '') === 'Poppins' ? 'selected' : '' }}>Poppins (Contemporary Rounded)</option>
                            <option value="Inter" {{ ($settings['font_heading'] ?? '') === 'Inter' ? 'selected' : '' }}>Inter (Clean Tech Precision)</option>
                            <option value="Syne" {{ ($settings['font_heading'] ?? '') === 'Syne' ? 'selected' : '' }}>Syne (Ultra Bold Editorial)</option>
                        </select>
                        <div class="mt-2.5 p-3 rounded-lg bg-slate-850 border border-slate-800 text-slate-300 text-sm">
                            Preview: <span id="heading-font-sample" class="font-bold text-white text-base">BRIGHT COOKWARE & APPLIANCES</span>
                        </div>
                    </div>

                    <!-- Body Font -->
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">
                            Body Text Font Family
                        </label>
                        <select name="font_body" id="font_body_select" class="w-full px-3.5 py-2.5 rounded-lg bg-slate-900 border border-slate-700 text-white text-sm focus:ring-2 focus:ring-red-500 outline-none">
                            <option value="Inter" {{ ($settings['font_body'] ?? '') === 'Inter' ? 'selected' : '' }}>Inter (Highly Legible Sans)</option>
                            <option value="Raleway" {{ ($settings['font_body'] ?? '') === 'Raleway' ? 'selected' : '' }}>Raleway (Elegant Sans)</option>
                            <option value="Roboto" {{ ($settings['font_body'] ?? '') === 'Roboto' ? 'selected' : '' }}>Roboto (Classic Neutral)</option>
                            <option value="Outfit" {{ ($settings['font_body'] ?? '') === 'Outfit' ? 'selected' : '' }}>Outfit (Crisp Modern)</option>
                        </select>
                        <div class="mt-2.5 p-3 rounded-lg bg-slate-850 border border-slate-800 text-slate-300 text-sm">
                            Preview: <span id="body-font-sample" class="text-slate-300 text-xs">Engineered with 3-ply stainless steel for fast, even thermal absorption.</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 3. 3D WebGL Engine & Animation Transition Controls -->
            <div class="p-6 rounded-2xl bg-[#1E293B] border border-slate-800 shadow-xl">
                <div class="flex items-center gap-3 mb-6 pb-4 border-b border-slate-800">
                    <div class="size-10 rounded-xl bg-purple-500/10 text-purple-400 flex items-center justify-center">
                        <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14 10l-2 1m0 0l-2-1m2 1v2.5M20 7l-2 1m2-1l-2-1m2 1v2.5M14 4l-2-1-2 1M4 7l2-1M4 7l2 1M4 7v2.5M12 21l-2-1m2 1l2-1m-2 1v-2.5M6 18l-2-1v-2.5M18 18l2-1v-2.5" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-bold text-lg text-white">3D Object Scale & Smooth Transitions</h3>
                        <p class="text-xs text-slate-400">Directly control the 3D utensil model sizing and camera interpolation damping.</p>
                    </div>
                </div>

                <div class="space-y-6">
                    <!-- Model Scale Slider -->
                    <div class="p-4 rounded-xl bg-slate-850 border border-slate-800">
                        <div class="flex items-center justify-between mb-2">
                            <label class="text-xs font-semibold text-slate-300 uppercase tracking-wider">
                                3D Model Scale Multiplier
                            </label>
                            <span id="model_scale_val" class="px-2.5 py-0.5 rounded-full bg-purple-500/20 text-purple-300 font-mono text-xs font-bold">
                                {{ $settings['model_scale'] ?? 0.78 }}x
                            </span>
                        </div>
                        <input type="range" name="model_scale" id="model_scale_input" min="0.40" max="1.30" step="0.02" value="{{ $settings['model_scale'] ?? 0.78 }}" class="w-full accent-purple-500 cursor-pointer">
                        <div class="flex justify-between text-[11px] text-slate-500 mt-1.5">
                            <span>0.40x (Very Compact)</span>
                            <span class="text-purple-400 font-medium">0.78x (Recommended Optimal)</span>
                            <span>1.30x (Extra Large)</span>
                        </div>
                    </div>

                    <!-- Smoothness Lerp Slider -->
                    <div class="p-4 rounded-xl bg-slate-850 border border-slate-800">
                        <div class="flex items-center justify-between mb-2">
                            <label class="text-xs font-semibold text-slate-300 uppercase tracking-wider">
                                Scroll Transition Smoothness (Damping)
                            </label>
                            <span id="transition_smoothness_val" class="px-2.5 py-0.5 rounded-full bg-emerald-500/20 text-emerald-300 font-mono text-xs font-bold">
                                {{ $settings['transition_smoothness'] ?? 0.055 }}
                            </span>
                        </div>
                        <input type="range" name="transition_smoothness" id="transition_smoothness_input" min="0.02" max="0.12" step="0.005" value="{{ $settings['transition_smoothness'] ?? 0.055 }}" class="w-full accent-emerald-500 cursor-pointer">
                        <div class="flex justify-between text-[11px] text-slate-500 mt-1.5">
                            <span>0.020 (Silky Slow Float)</span>
                            <span class="text-emerald-400 font-medium">0.055 (Ultra Smooth)</span>
                            <span>0.120 (Fast Snappy)</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 4. Brand Content & Details -->
            <div class="p-6 rounded-2xl bg-[#1E293B] border border-slate-800 shadow-xl">
                <div class="flex items-center gap-3 mb-6 pb-4 border-b border-slate-800">
                    <div class="size-10 rounded-xl bg-blue-500/10 text-blue-400 flex items-center justify-center">
                        <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-bold text-lg text-white">Brand Content & Contact Details</h3>
                        <p class="text-xs text-slate-400">Official texts from Bright Home Appliances, address, and announcement banner.</p>
                    </div>
                </div>

                <div class="space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5">Brand Name</label>
                            <input type="text" name="brand_name" id="brand_name_input" value="{{ $settings['brand_name'] ?? 'Bright Home Appliances' }}" class="w-full px-3.5 py-2.5 rounded-lg bg-slate-900 border border-slate-700 text-white text-sm focus:ring-2 focus:ring-red-500 outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5">Tagline</label>
                            <input type="text" name="brand_tagline" value="{{ $settings['brand_tagline'] ?? 'Trust, Quality & Innovation in Indian Kitchens' }}" class="w-full px-3.5 py-2.5 rounded-lg bg-slate-900 border border-slate-700 text-white text-sm focus:ring-2 focus:ring-red-500 outline-none">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5">Top Announcement Bar</label>
                        <input type="text" name="announcement" value="{{ $settings['announcement'] ?? 'Free Shipping Across India on Orders Above ₹999 | 5-Year Replacement Warranty' }}" class="w-full px-3.5 py-2.5 rounded-lg bg-slate-900 border border-slate-700 text-white text-sm focus:ring-2 focus:ring-red-500 outline-none">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5">Phone Number</label>
                            <input type="text" name="phone" value="{{ $settings['phone'] ?? '+91 9322233356' }}" class="w-full px-3.5 py-2.5 rounded-lg bg-slate-900 border border-slate-700 text-white text-sm focus:ring-2 focus:ring-red-500 outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5">Email Address</label>
                            <input type="email" name="email" value="{{ $settings['email'] ?? 'marketing.brighthomeappliances@gmail.com' }}" class="w-full px-3.5 py-2.5 rounded-lg bg-slate-900 border border-slate-700 text-white text-sm focus:ring-2 focus:ring-red-500 outline-none">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5">Registered Office Address</label>
                        <input type="text" name="address" value="{{ $settings['address'] ?? '1/6, Road No. 09, Old Siddharth Nagar, Goregaon (West), Mumbai-400104, Maharashtra, India' }}" class="w-full px-3.5 py-2.5 rounded-lg bg-slate-900 border border-slate-700 text-white text-sm focus:ring-2 focus:ring-red-500 outline-none">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2 border-t border-slate-800">
                        <div>
                            <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5">Google Search Console Verification Code</label>
                            <input type="text" name="google_site_verification" value="{{ $settings['google_site_verification'] ?? '' }}" placeholder="Paste Google HTML tag content token" class="w-full px-3.5 py-2 rounded-lg bg-slate-900 border border-slate-700 text-white text-xs font-mono focus:ring-2 focus:ring-red-500 outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5">Default SEO Keywords</label>
                            <input type="text" name="seo_keywords" value="{{ $settings['seo_keywords'] ?? 'Bright Home Appliances, Tri-Ply cookware, Non-Stick dosa tawa, Hard Anodised kadai, Appam patra, Handi, Mixer grinder, Mumbai cookware' }}" class="w-full px-3.5 py-2 rounded-lg bg-slate-900 border border-slate-700 text-white text-xs focus:ring-2 focus:ring-red-500 outline-none">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5">Logo URL / Path</label>
                            <input type="text" name="logo_url" value="{{ $settings['logo_url'] ?? '/images/bright_logo.png' }}" class="w-full px-3.5 py-2 rounded-lg bg-slate-900 border border-slate-700 text-white text-xs font-mono focus:ring-2 focus:ring-red-500 outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5">Or Upload New Logo</label>
                            <input type="file" name="logo_file" accept="image/*" class="w-full text-xs text-slate-400 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-slate-800 file:text-slate-200 hover:file:bg-slate-700">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sticky Save Bar -->
            <div class="p-5 rounded-2xl bg-[#1E293B] border border-slate-700 flex flex-col sm:flex-row items-center justify-between gap-4 sticky bottom-4 z-20 shadow-2xl backdrop-blur-md">
                <div class="text-xs text-slate-400">
                    Changes apply immediately to both the 3D engine canvas and all storefront pages.
                </div>
                <div class="flex items-center gap-3 w-full sm:w-auto">
                    <button type="submit" class="w-full sm:w-auto px-6 py-3 rounded-xl bg-red-600 hover:bg-red-500 text-white font-bold text-sm transition-all shadow-lg shadow-red-600/40 flex items-center justify-center gap-2">
                        <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                        <span>Save & Apply Changes</span>
                    </button>
                </div>
            </div>

        </div>

        <!-- Right Column: Interactive Real-Time Preview (4 Cols) -->
        <div class="lg:col-span-4 sticky top-20 space-y-5">
            <div class="p-5 rounded-2xl bg-[#1E293B] border border-slate-800 shadow-xl">
                <div class="flex items-center justify-between mb-4 pb-3 border-b border-slate-800">
                    <h4 class="font-bold text-sm text-white flex items-center gap-2">
                        <span class="size-2 rounded-full bg-emerald-400 animate-pulse"></span>
                        Live Storefront Preview
                    </h4>
                    <span class="text-[11px] text-slate-400">Real-time</span>
                </div>

                <!-- Miniature Mockup Card -->
                <div id="live-preview-box" class="p-5 rounded-xl transition-all duration-300 border border-slate-300 shadow-md" style="background-color: {{ $settings['bg_color'] ?? '#F8F8F4' }}; color: {{ $settings['text_color'] ?? '#1A1715' }};">
                    
                    <!-- Header Bar in Mockup -->
                    <div class="flex items-center justify-between pb-3 border-b border-slate-200">
                        <div class="flex items-center gap-2">
                            <span id="preview-logo-badge" class="size-6 rounded flex items-center justify-center text-white font-bold text-xs" style="background-color: {{ $settings['primary_color'] ?? '#ED1C24' }};">
                                B
                            </span>
                            <span id="preview-brand-name" class="font-bold text-sm" style="font-family: {{ $settings['font_heading'] ?? 'Raleway' }}, sans-serif;">
                                {{ $settings['brand_name'] ?? 'Bright Home' }}
                            </span>
                        </div>
                        <span class="size-2 rounded-full" style="background-color: {{ $settings['accent_color'] ?? '#FFB900' }};"></span>
                    </div>

                    <!-- 3D Utensil Mockup Simulation -->
                    <div class="my-4 py-4 flex flex-col items-center justify-center rounded-lg bg-white/70 border border-slate-200 text-center relative overflow-hidden">
                        <div id="preview-3d-disc" class="size-24 rounded-full border-4 shadow-inner flex items-center justify-center transition-transform duration-300" style="border-color: {{ $settings['primary_color'] ?? '#ED1C24' }}; background: radial-gradient(circle, #e2e8f0 30%, #94a3b8 100%); transform: scale({{ $settings['model_scale'] ?? 0.78 }});">
                            <div class="size-8 rounded-full" style="background-color: {{ $settings['accent_color'] ?? '#FFB900' }}; opacity: 0.85;"></div>
                        </div>
                        <span class="text-[11px] font-semibold text-slate-500 mt-2">
                            Scale: <span id="preview-scale-text">{{ $settings['model_scale'] ?? 0.78 }}x</span>
                        </span>
                    </div>

                    <!-- Headline & Button Mockup -->
                    <div class="space-y-3">
                        <div id="preview-heading" class="text-base font-extrabold uppercase tracking-wide leading-tight" style="font-family: {{ $settings['font_heading'] ?? 'Raleway' }}, sans-serif; color: {{ $settings['text_color'] ?? '#1A1715' }};">
                            Tri-Ply Deep Kadai
                        </div>
                        <div id="preview-body" class="text-xs text-slate-600" style="font-family: {{ $settings['font_body'] ?? 'Inter' }}, sans-serif;">
                            Food Grade SS 304 interior with high-efficiency aluminium core.
                        </div>
                        <div class="flex items-center justify-between pt-2">
                            <span class="font-bold text-sm" style="color: {{ $settings['text_color'] ?? '#1A1715' }};">₹2,690</span>
                            <button type="button" id="preview-btn" class="px-3.5 py-1.5 rounded-lg text-white text-xs font-bold shadow-md transition-colors" style="background-color: {{ $settings['primary_color'] ?? '#ED1C24' }};">
                                Add to Cart
                            </button>
                        </div>
                    </div>
                </div>

                <div class="mt-4 p-3 rounded-lg bg-slate-850 border border-slate-800 text-[11px] text-slate-400 space-y-1">
                    <div>✓ Color changes update CSS variables in &lt;head&gt;</div>
                    <div>✓ 3D Scale updates WebGL render loop immediately</div>
                    <div>✓ Heading font dynamically loaded from Google Fonts</div>
                </div>
            </div>
        </div>

    </div>
</form>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const primaryPicker = document.getElementById('primary_color_picker');
    const primaryInput = document.getElementById('primary_color');
    const secondaryPicker = document.getElementById('secondary_color_picker');
    const secondaryInput = document.getElementById('secondary_color');
    const accentPicker = document.getElementById('accent_color_picker');
    const accentInput = document.getElementById('accent_color');
    const bgPicker = document.getElementById('bg_color_picker');
    const bgInput = document.getElementById('bg_color');
    const textPicker = document.getElementById('text_color_picker');
    const textInput = document.getElementById('text_color');

    const fontHeadingSelect = document.getElementById('font_heading_select');
    const fontBodySelect = document.getElementById('font_body_select');
    const modelScaleInput = document.getElementById('model_scale_input');
    const modelScaleVal = document.getElementById('model_scale_val');
    const transitionInput = document.getElementById('transition_smoothness_input');
    const transitionVal = document.getElementById('transition_smoothness_val');
    const brandNameInput = document.getElementById('brand_name_input');

    // Preview elements
    const previewBox = document.getElementById('live-preview-box');
    const previewLogoBadge = document.getElementById('preview-logo-badge');
    const previewBrandName = document.getElementById('preview-brand-name');
    const preview3dDisc = document.getElementById('preview-3d-disc');
    const previewScaleText = document.getElementById('preview-scale-text');
    const previewHeading = document.getElementById('preview-heading');
    const previewBody = document.getElementById('preview-body');
    const previewBtn = document.getElementById('preview-btn');
    const headingFontSample = document.getElementById('heading-font-sample');
    const bodyFontSample = document.getElementById('body-font-sample');

    // Sync helper
    function syncColor(picker, input, updateFn) {
        picker.addEventListener('input', () => {
            input.value = picker.value.toUpperCase();
            if (updateFn) updateFn(picker.value);
        });
        input.addEventListener('input', () => {
            if (/^#[0-9A-Fa-f]{6}$/.test(input.value)) {
                picker.value = input.value;
                if (updateFn) updateFn(input.value);
            }
        });
    }

    syncColor(primaryPicker, primaryInput, (c) => {
        if (previewLogoBadge) previewLogoBadge.style.backgroundColor = c;
        if (previewBtn) previewBtn.style.backgroundColor = c;
        if (preview3dDisc) preview3dDisc.style.borderColor = c;
    });

    syncColor(accentPicker, accentInput, (c) => {
        // Accent elements
    });

    syncColor(bgPicker, bgInput, (c) => {
        if (previewBox) previewBox.style.backgroundColor = c;
    });

    syncColor(textPicker, textInput, (c) => {
        if (previewBox) previewBox.style.color = c;
        if (previewHeading) previewHeading.style.color = c;
    });

    // Font heading change
    fontHeadingSelect.addEventListener('change', () => {
        const font = fontHeadingSelect.value;
        if (headingFontSample) headingFontSample.style.fontFamily = `'${font}', sans-serif`;
        if (previewBrandName) previewBrandName.style.fontFamily = `'${font}', sans-serif`;
        if (previewHeading) previewHeading.style.fontFamily = `'${font}', sans-serif`;
    });

    // Font body change
    fontBodySelect.addEventListener('change', () => {
        const font = fontBodySelect.value;
        if (bodyFontSample) bodyFontSample.style.fontFamily = `'${font}', sans-serif`;
        if (previewBody) previewBody.style.fontFamily = `'${font}', sans-serif`;
    });

    // Model Scale slider
    modelScaleInput.addEventListener('input', () => {
        const val = parseFloat(modelScaleInput.value);
        if (modelScaleVal) modelScaleVal.textContent = val.toFixed(2) + 'x';
        if (previewScaleText) previewScaleText.textContent = val.toFixed(2) + 'x';
        if (preview3dDisc) preview3dDisc.style.transform = `scale(${val})`;
    });

    // Transition smoothness slider
    transitionInput.addEventListener('input', () => {
        const val = parseFloat(transitionInput.value);
        if (transitionVal) transitionVal.textContent = val.toFixed(3);
    });

    // Brand name input
    brandNameInput.addEventListener('input', () => {
        if (previewBrandName) previewBrandName.textContent = brandNameInput.value || 'Bright Home';
    });
});
</script>
@endpush
