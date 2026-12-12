@extends('layouts.app')

@section('title', ($page['title'] ?? ($pageTitle ?? 'About Us')) . ' — ' . ($settings['brand_name'] ?? 'Bright Home Appliances'))
@section('meta_desc', $page['meta_description'] ?? 'Learn about Bright Home Appliances — 30+ years of trust, precision manufacturing, and culinary innovation in Indian kitchens.')

@section('content')
<div class="w-full max-w-[1600px] mx-auto px-3 sm:px-4 md:px-5 py-4 md:py-6">
    
    <!-- Breadcrumb -->
    <nav class="flex items-center gap-2 text-xs text-slate-500 uppercase font-heading tracking-wider mb-4">
        <a href="{{ route('home') }}" class="hover:text-[#ED1C24] transition-colors">Home</a>
        <span>/</span>
        <a href="{{ route('about.profile') }}" class="hover:text-[#ED1C24] transition-colors">About Us</a>
        <span>/</span>
        <span class="text-slate-900 font-bold">{{ $page['title'] ?? ($pageTitle ?? 'About Us') }}</span>
    </nav>

    <!-- Page Header Banner -->
    <div class="relative rounded-2xl overflow-hidden bg-[#1A1715] text-white p-6 md:p-9 mb-6 border border-white/10 shadow-xl">
        <div class="relative z-10 max-w-3xl space-y-2.5">
            <span class="px-3 py-0.5 rounded-full text-[11px] font-bold uppercase tracking-widest bg-[#ED1C24] text-white inline-block shadow-md">
                {{ $page['badge'] ?? ($sectionBadge ?? 'About Bright Home Appliances') }}
            </span>
            <h1 class="font-heading text-2xl md:text-3xl font-extrabold uppercase tracking-tight text-white leading-tight">
                {{ $page['banner_title'] ?? ($heading ?? ($page['title'] ?? 'Over Three Decades of Culinary Excellence & Trust')) }}
            </h1>
            <p class="text-slate-300 text-sm md:text-base leading-relaxed font-light">
                {{ $page['tagline'] ?? ($subheading ?? 'The word Bright is synonymous with trust and uncompromising quality. We manufacture durable, fuel-efficient S.A.S Tri-Ply cookware and kitchen appliances engineered for authentic Indian cooking.') }}
            </p>
        </div>
        <div class="absolute -right-20 -bottom-20 w-96 h-96 bg-red-600/15 rounded-full blur-3xl pointer-events-none"></div>
    </div>

    <!-- Subpage Navigation Tabs -->
    <div class="flex flex-wrap items-center gap-2 pb-6 border-b border-black/10 mb-10 text-xs sm:text-sm font-heading font-semibold uppercase tracking-wider">
        <a href="{{ route('about.profile') }}" class="px-5 py-2.5 rounded-xl transition-all {{ request()->routeIs('about.profile') ? 'bg-[#ED1C24] text-white shadow-md' : 'bg-slate-100 hover:bg-slate-200 text-slate-700' }}">
            Company Profile
        </a>
        <a href="{{ route('about.quality') }}" class="px-5 py-2.5 rounded-xl transition-all {{ request()->routeIs('about.quality') ? 'bg-[#ED1C24] text-white shadow-md' : 'bg-slate-100 hover:bg-slate-200 text-slate-700' }}">
            Quality & R&D
        </a>
        <a href="{{ route('about.team') }}" class="px-5 py-2.5 rounded-xl transition-all {{ request()->routeIs('about.team') ? 'bg-[#ED1C24] text-white shadow-md' : 'bg-slate-100 hover:bg-slate-200 text-slate-700' }}">
            Our Team
        </a>
        <a href="{{ route('about.portfolio') }}" class="px-5 py-2.5 rounded-xl transition-all {{ request()->routeIs('about.portfolio') ? 'bg-[#ED1C24] text-white shadow-md' : 'bg-slate-100 hover:bg-slate-200 text-slate-700' }}">
            Product Portfolio
        </a>
        @if((auth()->check() || session('admin_logged_in')) && !empty($page['slug']))
            <a href="{{ route('admin.pages.edit', $page['slug']) }}" class="ml-auto inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-slate-900 text-amber-400 text-xs hover:bg-black transition-colors border border-amber-400/30">
                <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                </svg>
                <span>Edit in Admin</span>
            </a>
        @endif
    </div>

    <!-- Content: Render Dynamic Rich Content from Admin Editor if Available -->
    @if(!empty($page['content_html']))
        <div class="page-dynamic-content mb-16">
            {!! $page['content_html'] !!}
        </div>
    @else
        <!-- Fallback Static Content -->
        <div class="space-y-8 mb-16">
            <p class="text-slate-600 leading-relaxed">{{ $page['tagline'] ?? '' }}</p>
        </div>
    @endif

    <!-- Bottom Inquiry Callout -->
    <div class="rounded-3xl bg-gradient-to-r from-slate-900 via-zinc-900 to-slate-900 p-8 md:p-12 text-white border border-white/10 shadow-xl flex flex-col md:flex-row items-center justify-between gap-6">
        <div class="max-w-xl space-y-2 text-center md:text-left">
            <span class="px-3 py-1 rounded-full text-[11px] font-bold uppercase tracking-widest bg-amber-500/20 text-amber-300 border border-amber-500/30 inline-block">
                Authentic Indian Kitchenware
            </span>
            <h3 class="font-heading text-2xl md:text-3xl font-extrabold uppercase">Need Custom or Bulk Inquiries?</h3>
            <p class="text-xs md:text-sm text-slate-300 font-light leading-relaxed">
                We supply corporate gift sets, distributor wholesale cartons, and institutional kitchen supplies with fast shipping across India.
            </p>
        </div>
        <div class="flex flex-wrap items-center gap-4 shrink-0">
            <a href="{{ route('bulk.order') }}" class="px-7 py-3.5 rounded-xl bg-[#ED1C24] hover:bg-red-700 text-white font-heading font-bold text-xs uppercase tracking-wider transition-all shadow-lg hover:shadow-red-600/30">
                Bulk Order Inquiry
            </a>
            <a href="{{ route('catalog') }}" class="px-6 py-3.5 rounded-xl bg-white/10 hover:bg-white/20 text-white font-heading font-semibold text-xs uppercase tracking-wider transition-all border border-white/20">
                Explore Cookware
            </a>
        </div>
    </div>

</div>
@endsection
