@php
    $settings = $settings ?? \App\Services\SiteConfigService::getSettings();
    $adminUrl = static fn (string $name, string $path) => \Illuminate\Support\Facades\Route::has($name) ? route($name) : url($path);
    $routeCacheStale = !\Illuminate\Support\Facades\Route::has('admin.payments') || !\Illuminate\Support\Facades\Route::has('admin.deploy');
@endphp
<!DOCTYPE html>
<html lang="en" class="h-full bg-slate-900 text-slate-100 antialiased">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Dashboard') — {{ $settings['brand_name'] ?? 'Bright Home Appliances' }}</title>

    <!-- Google Fonts for typography preview -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Khand:wght@500;600;700&family=Montserrat:wght@400;600;700&family=Poppins:wght@400;600;700&family=Raleway:wght@400;600;700;800&family=Syne:wght@700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --admin-primary: {{ $settings['primary_color'] ?? '#ED1C24' }};
            --admin-accent: {{ $settings['accent_color'] ?? '#FFB900' }};
            --admin-secondary: {{ $settings['secondary_color'] ?? '#4C5462' }};
        }
    </style>
</head>
<body class="admin-body min-h-full flex flex-col md:flex-row bg-[#0F172A] text-slate-200 font-sans">

    <!-- Sidebar Navigation -->
    <aside class="w-full md:w-64 lg:w-[270px] md:h-screen md:sticky md:top-0 bg-[#1E293B] border-b md:border-b-0 md:border-r border-slate-800 flex flex-col shrink-0 z-40">
        <!-- Brand Header -->
        <div class="px-4 py-3 border-b border-slate-800 flex items-center justify-between shrink-0">
            <a href="{{ $adminUrl('admin.dashboard', '/admin') }}" class="flex items-center gap-2">
                <div class="p-1 rounded-lg bg-white shadow-sm">
                    <img src="{{ asset($settings['logo_url'] ?? '/images/bright_logo.png') }}" alt="Bright" class="h-6 w-auto object-contain">
                </div>
                <span class="px-2 py-0.5 rounded-full bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 text-[10px] font-mono font-semibold flex items-center gap-1">
                    <span class="size-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                    Admin Suite
                </span>
            </a>
            <button type="button" onclick="document.getElementById('admin-sidebar-body').classList.toggle('hidden')" class="md:hidden px-2.5 py-1 rounded-lg bg-slate-800 text-slate-200 text-xs font-semibold border border-slate-700 cursor-pointer">
                Menu
            </button>
        </div>

        <div id="admin-sidebar-body" class="hidden md:flex md:flex-col md:flex-1 md:min-h-0">
        <!-- Navigation Links -->
        <nav class="flex-1 min-h-0 overflow-y-auto px-3 py-2.5 space-y-0.5 text-[13px] font-medium">
            <a href="{{ $adminUrl('admin.dashboard', '/admin') }}" class="flex items-center gap-2.5 px-3 py-1.5 rounded-lg transition-all {{ request()->routeIs('admin.dashboard') ? 'bg-red-600 text-white font-semibold shadow-md shadow-red-600/25' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                <svg class="size-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                </svg>
                <span>Dashboard Overview</span>
            </a>

            <a href="{{ $adminUrl('admin.settings', '/admin/settings') }}" class="flex items-center gap-2.5 px-3 py-1.5 rounded-lg transition-all {{ request()->routeIs('admin.settings') ? 'bg-red-600 text-white font-semibold shadow-md shadow-red-600/25' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                <svg class="size-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01" />
                </svg>
                <span>Theme, Colors & 3D Scale</span>
            </a>

            <a href="{{ $adminUrl('admin.content', '/admin/content') }}" class="flex items-center gap-2.5 px-3 py-1.5 rounded-lg transition-all {{ request()->routeIs('admin.content') ? 'bg-red-600 text-white font-semibold shadow-md shadow-red-600/25' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                <svg class="size-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                </svg>
                <span>Frontend Content & Sections</span>
            </a>

            <a href="{{ $adminUrl('admin.pages', '/admin/pages') }}" class="flex items-center gap-2.5 px-3 py-1.5 rounded-lg transition-all {{ request()->routeIs('admin.pages*') ? 'bg-red-600 text-white font-semibold shadow-md shadow-red-600/25' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                <svg class="size-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                <span class="truncate">Pages & WYSIWYG Editor</span>
                <span class="ml-auto text-[11px] px-1.5 py-0.5 rounded-full bg-slate-800 text-slate-300 font-bold">{{ count(\App\Services\SiteConfigService::getPages()) }}</span>
            </a>

            <a href="{{ $adminUrl('admin.categories', '/admin/categories') }}" class="flex items-center gap-2.5 px-3 py-1.5 rounded-lg transition-all {{ request()->routeIs('admin.categories') ? 'bg-red-600 text-white font-semibold shadow-md shadow-red-600/25' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                <svg class="size-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 10h16M4 14h16M4 18h16" />
                </svg>
                <span>Categories Manager</span>
                <span class="ml-auto text-[11px] px-1.5 py-0.5 rounded-full bg-slate-800 text-slate-300 font-bold">{{ count(\App\Services\SiteConfigService::getCategories()) }}</span>
            </a>

            <a href="{{ $adminUrl('admin.products', '/admin/products') }}" class="flex items-center gap-2.5 px-3 py-1.5 rounded-lg transition-all {{ request()->routeIs('admin.products*') ? 'bg-red-600 text-white font-semibold shadow-md shadow-red-600/25' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                <svg class="size-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                </svg>
                <span>Products Catalog</span>
                <span class="ml-auto text-[11px] px-1.5 py-0.5 rounded-full bg-slate-800 text-slate-300 font-bold">{{ count(\App\Services\SiteConfigService::getProducts()) }}</span>
            </a>

            <a href="{{ $adminUrl('admin.products.create', '/admin/products/create') }}" class="flex items-center gap-2 px-3 py-1 rounded-lg text-xs font-semibold text-emerald-400 hover:bg-emerald-950/40 hover:text-emerald-300 transition-colors ml-3">
                <svg class="size-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                </svg>
                <span>Add New Product</span>
            </a>

            <div class="pt-2.5 pb-0.5 px-3 text-[10px] font-bold uppercase tracking-wider text-slate-500">Storefront Operations</div>

            <a href="{{ $adminUrl('admin.orders', '/admin/orders') }}" class="flex items-center gap-2.5 px-3 py-1.5 rounded-lg transition-all {{ request()->routeIs('admin.orders') ? 'bg-red-600 text-white font-semibold shadow-md shadow-red-600/25' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                <svg class="size-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                </svg>
                <span>Orders &amp; Inquiries</span>
                <span class="ml-auto text-[11px] px-1.5 py-0.5 rounded-full bg-slate-800 text-slate-300 font-bold">{{ count(\App\Services\SiteConfigService::getOrders()) }}</span>
            </a>

            <a href="{{ $adminUrl('admin.coupons', '/admin/coupons') }}" class="flex items-center gap-2.5 px-3 py-1.5 rounded-lg transition-all {{ request()->routeIs('admin.coupons') ? 'bg-red-600 text-white font-semibold shadow-md shadow-red-600/25' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                <svg class="size-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                </svg>
                <span>Coupons, Shipping &amp; GST</span>
            </a>

            <a href="{{ $adminUrl('admin.payments', '/admin/payments') }}" class="flex items-center gap-2.5 px-3 py-1.5 rounded-lg transition-all {{ request()->routeIs('admin.payments*') ? 'bg-red-600 text-white font-semibold shadow-md shadow-red-600/25' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                <svg class="size-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                </svg>
                <span>Payment Gateways</span>
            </a>

            <a href="{{ $adminUrl('admin.recipes', '/admin/recipes') }}" class="flex items-center gap-2.5 px-3 py-1.5 rounded-lg transition-all {{ request()->routeIs('admin.recipes') ? 'bg-red-600 text-white font-semibold shadow-md shadow-red-600/25' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                <svg class="size-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </svg>
                <span>Heirloom Recipes</span>
            </a>

            <a href="{{ $adminUrl('admin.media', '/admin/media') }}" class="flex items-center gap-2.5 px-3 py-1.5 rounded-lg transition-all {{ request()->routeIs('admin.media') ? 'bg-red-600 text-white font-semibold shadow-md shadow-red-600/25' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                <svg class="size-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                <span>Media Library</span>
            </a>

            <div class="pt-2.5 pb-0.5 px-3 text-[10px] font-bold uppercase tracking-wider text-slate-500">System &amp; Deployment</div>

            <a href="{{ $adminUrl('admin.deploy', '/admin/deploy') }}" class="flex items-center gap-2.5 px-3 py-1.5 rounded-lg transition-all {{ request()->routeIs('admin.deploy') ? 'bg-red-600 text-white font-semibold shadow-md shadow-red-600/25' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                <svg class="size-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 9l3 3-3 3m5 0h3M5 20h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                <span>Git Deploy &amp; Cache</span>
            </a>

            <a href="{{ $adminUrl('admin.account', '/admin/account') }}" class="flex items-center gap-2.5 px-3 py-1.5 rounded-lg transition-all {{ request()->routeIs('admin.account') ? 'bg-red-600 text-white font-semibold shadow-md shadow-red-600/25' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                <svg class="size-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                </svg>
                <span>Account &amp; Security</span>
            </a>
        </nav>

        <!-- Compact Palette & User Profile Footer -->
        <div class="px-3 py-2.5 border-t border-slate-800 space-y-2 shrink-0 bg-[#1E293B]">
            <div class="px-2.5 py-2 rounded-lg bg-slate-800/75 border border-slate-700/60 flex items-center justify-between gap-2 text-[11px]">
                <div class="flex items-center gap-1.5">
                    <span class="size-3.5 rounded border border-white/20" style="background-color: {{ $settings['primary_color'] ?? '#ED1C24' }};" title="Primary"></span>
                    <span class="size-3.5 rounded border border-white/20" style="background-color: {{ $settings['secondary_color'] ?? '#4C5462' }};" title="Secondary"></span>
                    <span class="size-3.5 rounded border border-white/20" style="background-color: {{ $settings['accent_color'] ?? '#FFB900' }};" title="Accent"></span>
                    <span class="size-3.5 rounded border border-white/20" style="background-color: {{ $settings['bg_color'] ?? '#F8F8F4' }};" title="Background"></span>
                    <span class="text-slate-400 ml-1">{{ $settings['model_scale'] ?? 0.78 }}x</span>
                </div>
                <a href="{{ $adminUrl('admin.settings', '/admin/settings') }}" class="text-red-400 hover:underline font-semibold shrink-0">Theme</a>
            </div>

            <!-- Admin User Details -->
            <div class="px-2.5 py-2 rounded-lg bg-slate-800/90 border border-slate-700/60 flex items-center justify-between gap-2">
                <div class="flex items-center gap-2 min-w-0">
                    <div class="size-7 rounded-md bg-red-600 text-white font-bold text-xs flex items-center justify-center shrink-0">
                        {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
                    </div>
                    <div class="truncate">
                        <p class="text-xs font-semibold text-white truncate">{{ Auth::user()->name ?? 'Bright Admin' }}</p>
                        <p class="text-[10px] text-slate-400 truncate">{{ Auth::user()->email ?? 'admin@brighthome.in' }}</p>
                    </div>
                </div>

                <form action="{{ $adminUrl('admin.logout', '/admin/logout') }}" method="POST">
                    @csrf
                    <button type="submit" title="Sign Out" class="size-7 rounded-md bg-slate-700 hover:bg-red-600/80 text-slate-300 hover:text-white flex items-center justify-center transition-colors cursor-pointer">
                        <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    </button>
                </form>
            </div>

            <div class="flex items-center gap-1.5">
                <a href="{{ $adminUrl('home', '/') }}" target="_blank" class="flex-1 flex items-center justify-center gap-1.5 py-1.5 px-2.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-white text-[11px] font-semibold transition-colors border border-slate-700">
                    <span>Storefront</span>
                    <svg class="size-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                    </svg>
                </a>
                <form action="{{ $adminUrl('admin.reset.defaults', '/admin/reset-defaults') }}" method="POST" onsubmit="return confirm('Reset all settings & products to official Bright Home Appliances defaults?');">
                    @csrf
                    <button type="submit" title="Reset to Bright Home Defaults" class="py-1.5 px-2.5 rounded-lg bg-slate-800/70 hover:bg-red-950/60 text-[11px] text-slate-400 hover:text-red-300 border border-slate-700/60 transition-colors cursor-pointer">
                        ↺ Reset
                    </button>
                </form>
            </div>
        </div>
        </div>
    </aside>

    <!-- Main Content Area -->
    <main class="flex-1 flex flex-col min-w-0">
        <!-- Topbar -->
        <header class="h-16 bg-[#1E293B]/60 backdrop-blur-md border-b border-slate-800 px-6 flex items-center justify-between sticky top-0 z-30">
            <div>
                <h2 class="text-lg font-bold text-white">@yield('page_title', 'Admin Dashboard')</h2>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ $adminUrl('admin.settings', '/admin/settings') }}" class="text-xs bg-slate-800 hover:bg-slate-700 text-slate-200 px-3.5 py-1.5 rounded-lg border border-slate-700 transition-colors flex items-center gap-1.5">
                    <span class="size-2 rounded-full" style="background-color: {{ $settings['primary_color'] ?? '#ED1C24' }};"></span>
                    <span>Quick Theme Editor</span>
                </a>
                <a href="{{ $adminUrl('home', '/') }}" target="_blank" class="text-xs bg-red-600 hover:bg-red-500 text-white font-semibold px-3.5 py-1.5 rounded-lg transition-colors shadow-sm">
                    Open Store ↗
                </a>

                <!-- Topbar Logout Form -->
                <form action="{{ $adminUrl('admin.logout', '/admin/logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="text-xs bg-slate-800 hover:bg-red-600 text-slate-300 hover:text-white font-semibold px-3 py-1.5 rounded-lg transition-colors border border-slate-700 flex items-center gap-1.5 cursor-pointer">
                        <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                        <span>Sign Out</span>
                    </button>
                </form>
            </div>
        </header>

        <!-- Flash Messages -->
        <div class="p-6 pb-0">
            @if($routeCacheStale)
                <div class="p-4 rounded-xl bg-amber-500/10 border border-amber-500/30 text-amber-300 text-sm flex items-center justify-between gap-4 mb-4">
                    <div>
                        <strong class="font-bold">Stale Laravel Route Cache Detected:</strong> Please delete <code class="px-1.5 py-0.5 rounded bg-slate-900 text-amber-200">bootstrap/cache/routes-v7.php</code> (or run <code class="px-1.5 py-0.5 rounded bg-slate-900 text-amber-200">php artisan optimize:clear</code>) so newly deployed admin routes resolve cleanly.
                    </div>
                </div>
            @endif
            @if(session('success'))
                <div class="p-4 rounded-xl bg-emerald-500/10 border border-emerald-500/30 text-emerald-300 text-sm flex items-center justify-between mb-4">
                    <div class="flex items-center gap-3">
                        <svg class="size-5 shrink-0 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                        <span>{{ session('success') }}</span>
                    </div>
                    <button type="button" onclick="this.parentElement.remove()" class="text-emerald-400 hover:text-white">✕</button>
                </div>
            @endif

            @if(session('error'))
                <div class="p-4 rounded-xl bg-red-500/10 border border-red-500/30 text-red-300 text-sm flex items-center justify-between mb-4">
                    <div class="flex items-center gap-3">
                        <svg class="size-5 shrink-0 text-red-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                        <span>{{ session('error') }}</span>
                    </div>
                    <button type="button" onclick="this.parentElement.remove()" class="text-red-400 hover:text-white">✕</button>
                </div>
            @endif

            @if($errors->any())
                <div class="p-4 rounded-xl bg-amber-500/10 border border-amber-500/30 text-amber-300 text-sm mb-4">
                    <div class="font-semibold mb-1">Please correct the following errors:</div>
                    <ul class="list-disc list-inside space-y-0.5 text-xs text-amber-200">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>

        <!-- View Body -->
        <div class="p-6 flex-1">
            @yield('content')
        </div>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('[data-admin-filter-group]').forEach(function (group) {
                const searchInput = group.querySelector('[data-filter-search]');
                const selects = Array.from(group.querySelectorAll('[data-filter-select]'));
                const resetBtn = group.querySelector('[data-filter-reset]');
                const countEl = group.querySelector('[data-filter-count]');
                const emptyEl = group.querySelector('[data-filter-empty]');
                const items = Array.from(group.querySelectorAll('[data-filter-item]'));
                const total = items.length;

                function applyFilters() {
                    const q = (searchInput ? searchInput.value : '').trim().toLowerCase();
                    const activeSelects = selects.map(function (sel) {
                        return {
                            key: sel.getAttribute('data-filter-select'),
                            val: (sel.value || '').trim().toLowerCase()
                        };
                    });

                    let visible = 0;
                    items.forEach(function (item) {
                        let show = true;
                        if (q !== '') {
                            const haystack = ((item.getAttribute('data-search') || '') + ' ' + item.textContent).toLowerCase();
                            if (!haystack.includes(q)) {
                                show = false;
                            }
                        }
                        if (show) {
                            for (let i = 0; i < activeSelects.length; i++) {
                                const f = activeSelects[i];
                                if (!f.val || f.val === 'all') continue;
                                const attr = (item.getAttribute('data-filter-' + f.key) || '').toLowerCase();
                                const tokens = attr.split('|').map(function (s) { return s.trim(); });
                                if (attr !== f.val && !tokens.includes(f.val)) {
                                    show = false;
                                    break;
                                }
                            }
                        }
                        item.style.display = show ? '' : 'none';
                        if (show) visible++;
                    });

                    if (countEl) {
                        countEl.textContent = visible + ' / ' + total;
                    }
                    if (emptyEl) {
                        emptyEl.classList.toggle('hidden', visible > 0 || total === 0);
                    }
                }

                if (searchInput) searchInput.addEventListener('input', applyFilters);
                selects.forEach(function (sel) { sel.addEventListener('change', applyFilters); });
                if (resetBtn) {
                    resetBtn.addEventListener('click', function () {
                        if (searchInput) searchInput.value = '';
                        selects.forEach(function (sel) { sel.value = 'all'; });
                        applyFilters();
                    });
                }

                applyFilters();
            });
        });
    </script>

    @stack('scripts')
</body>
</html>
