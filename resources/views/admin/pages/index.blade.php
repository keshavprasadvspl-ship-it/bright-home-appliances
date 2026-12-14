@extends('admin.layout')

@section('title', 'Pages & WYSIWYG Editor')
@section('page_title', 'Pages Management & Visual Editor')

@section('content')
<div class="space-y-6">

    <!-- Header Description Card -->
    <div class="p-6 md:p-8 rounded-2xl bg-gradient-to-r from-slate-800 to-slate-850 border border-slate-700/80 shadow-xl relative overflow-hidden">
        <div class="absolute -right-12 -top-12 size-64 rounded-full bg-red-600/10 blur-3xl pointer-events-none"></div>
        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="max-w-3xl">
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-semibold bg-red-500/10 text-red-400 border border-red-500/20 mb-3">
                    <span class="size-1.5 rounded-full bg-red-500"></span>
                    Live Rich Text & Visual Layout Editor
                </span>
                <h2 class="text-2xl md:text-3xl font-extrabold text-white tracking-tight">
                    Manage Website Pages & Layout Design
                </h2>
                <p class="text-slate-400 text-sm mt-1.5 leading-relaxed">
                    All page content is copied directly from <span class="text-red-400 font-mono">brighthomeappliances.in</span>. You can customize headings, typography, photos, team members, and HTML styling using the integrated visual rich text editor.
                </p>
            </div>
            <div class="flex items-center gap-3 shrink-0">
                <a href="{{ route('about.team') }}" target="_blank" class="px-4 py-2.5 rounded-xl bg-slate-700 hover:bg-slate-600 text-white font-semibold text-xs transition-colors flex items-center gap-2 border border-slate-600">
                    <svg class="size-4 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                    </svg>
                    <span>View Frontend Team Page</span>
                </a>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="p-4 rounded-xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 text-sm flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <svg class="size-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>{{ session('success') }}</span>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="p-4 rounded-xl bg-red-500/10 border border-red-500/20 text-red-400 text-sm flex items-center gap-2.5">
            <svg class="size-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <!-- Pages List -->
    <div data-admin-filter-group class="space-y-4">
        <div class="p-4 rounded-2xl bg-[#1E293B] border border-slate-800 flex flex-wrap items-center gap-2.5">
            <input type="search" data-filter-search placeholder="Search page title, slug, tagline..." class="flex-1 min-w-[200px] px-3 py-1.5 rounded-lg bg-slate-900 border border-slate-700 text-xs text-white placeholder-slate-400">
            <select data-filter-select="status" class="px-2.5 py-1.5 rounded-lg bg-slate-900 border border-slate-700 text-xs text-white">
                <option value="all">All Status</option>
                <option value="active">Active</option>
                <option value="inactive">Inactive</option>
            </select>
            <span data-filter-count class="text-[11px] font-mono px-2 py-1 rounded bg-slate-800 text-slate-300 border border-slate-700"></span>
            <button type="button" data-filter-reset class="px-2.5 py-1.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-xs text-slate-300 border border-slate-700 cursor-pointer">Reset</button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @foreach($pages as $page)
                <div data-filter-item data-search="{{ ($page['title'] ?? '') . ' ' . ($page['slug'] ?? '') . ' ' . ($page['tagline'] ?? '') }}" data-filter-status="{{ ($page['is_active'] ?? true) ? 'active' : 'inactive' }}" class="bg-[#1E293B] rounded-2xl border border-slate-800 p-6 flex flex-col justify-between hover:border-slate-700 transition-all shadow-lg group">
                <div class="space-y-4">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <span class="text-[10px] font-mono uppercase tracking-wider px-2.5 py-0.5 rounded-full bg-red-500/10 text-red-400 border border-red-500/20 inline-block mb-1.5">
                                {{ $page['slug'] === 'our-team' ? 'Featured Live Page' : 'About Section Page' }}
                            </span>
                            <h3 class="text-xl font-bold text-white group-hover:text-red-400 transition-colors">
                                {{ $page['title'] }}
                            </h3>
                            <span class="text-xs text-slate-400 font-mono">/{{ $page['slug'] }}</span>
                        </div>
                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 flex items-center gap-1.5 shrink-0">
                            <span class="size-1.5 rounded-full bg-emerald-400"></span>
                            Active
                        </span>
                    </div>

                    <p class="text-xs text-slate-400 line-clamp-2 leading-relaxed">
                        {{ $page['tagline'] ?? $page['lead_quote'] ?? 'Content configured from official Bright Home Appliances site.' }}
                    </p>

                    @if(!empty($page['banner_image']))
                        <div class="h-28 w-full rounded-xl overflow-hidden relative border border-slate-700/60 bg-slate-900">
                            <img src="{{ $page['banner_image'] }}" alt="{{ $page['title'] }}" class="w-full h-full object-cover opacity-80 group-hover:opacity-100 group-hover:scale-105 transition-all duration-300">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent flex items-end p-3">
                                <span class="text-xs font-semibold text-white truncate">{{ $page['badge'] ?? $page['title'] }}</span>
                            </div>
                        </div>
                    @endif
                </div>

                <div class="pt-6 mt-4 border-t border-slate-800/80 flex items-center justify-between gap-3">
                    <div class="flex items-center gap-2">
                        @php
                            $routeMap = [
                                'our-team' => route('about.team'),
                                'about-us' => route('about.profile'),
                                'quality-rd' => route('about.quality'),
                                'product-portfolio' => route('about.portfolio'),
                            ];
                            $frontendUrl = $routeMap[$page['slug']] ?? url('/' . $page['slug']);
                        @endphp
                        <a href="{{ $frontendUrl }}" target="_blank" class="px-3 py-1.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-300 text-xs font-medium transition-colors flex items-center gap-1.5">
                            <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            <span>Preview</span>
                        </a>
                        <form action="{{ route('admin.pages.reset', $page['slug']) }}" method="POST" onsubmit="return confirm('Restore this page to original live website content?');">
                            @csrf
                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-slate-800/80 hover:bg-red-950/40 text-slate-400 hover:text-red-300 text-xs font-medium transition-colors">
                                Reset
                            </button>
                        </form>
                    </div>

                    <a href="{{ route('admin.pages.edit', $page['slug']) }}" class="px-4 py-2 rounded-xl bg-red-600 hover:bg-red-500 text-white font-semibold text-xs transition-all shadow-md shadow-red-600/30 flex items-center gap-2">
                        <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                        </svg>
                        <span>Design & Edit</span>
                    </a>
                </div>
            </div>
            @endforeach
        </div>
        <div data-filter-empty class="hidden p-8 rounded-2xl bg-[#1E293B] border border-slate-800 text-center text-xs text-slate-400">No pages match your search/filter.</div>
    </div>

</div>
@endsection
