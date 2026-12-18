@extends('admin.layout')

@section('title', 'Editing: ' . $page['title'])
@section('page_title', 'Page Visual Designer & Editor')

@section('content')
<!-- Quill.js Rich Text Editor Assets -->
<link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
<style>
    /* Custom Styling for Quill in Dark Admin Theme */
    .ql-toolbar.ql-snow {
        background-color: #1E293B;
        border-color: #334155 !important;
        border-top-left-radius: 0.75rem;
        border-top-right-radius: 0.75rem;
        padding: 10px;
    }
    .ql-toolbar.ql-snow .ql-stroke {
        stroke: #94A3B8;
    }
    .ql-toolbar.ql-snow .ql-fill {
        fill: #94A3B8;
    }
    .ql-toolbar.ql-snow .ql-picker {
        color: #94A3B8;
    }
    .ql-toolbar.ql-snow .ql-picker-options {
        background-color: #1E293B;
        border-color: #334155;
    }
    .ql-container.ql-snow {
        background-color: #0F172A;
        border-color: #334155 !important;
        border-bottom-left-radius: 0.75rem;
        border-bottom-right-radius: 0.75rem;
        color: #E2E8F0;
        font-family: inherit;
        font-size: 15px;
        min-height: 420px;
    }
    .ql-editor {
        min-height: 420px;
        line-height: 1.7;
    }
    .ql-editor p {
        margin-bottom: 1em;
    }
    .ql-editor h1, .ql-editor h2, .ql-editor h3 {
        color: #FFFFFF;
        font-weight: 700;
        margin-top: 1.2em;
        margin-bottom: 0.6em;
    }
    .ql-editor blockquote {
        border-left: 4px solid #ED1C24;
        padding-left: 1rem;
        color: #CBD5E1;
        font-style: italic;
    }
    .ql-editor a {
        color: #F87171;
    }
</style>

<div class="space-y-6">

    <!-- Top Action Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 p-5 rounded-2xl bg-[#1E293B] border border-slate-800">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.pages') }}" class="size-9 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 flex items-center justify-center transition-colors">
                <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
            </a>
            <div>
                <div class="flex items-center gap-2">
                    <h2 class="text-xl font-bold text-white">{{ $page['title'] }}</h2>
                    <span class="text-xs px-2 py-0.5 rounded-full bg-red-500/10 text-red-400 font-mono font-medium">/{{ $page['slug'] }}</span>
                </div>
                <p class="text-xs text-slate-400">Design layout, customize formatting and publish live changes.</p>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            @php
                $routeMap = [
                    'our-team' => route('about.team'),
                    'about-us' => route('about.profile'),
                    'quality-rd' => route('about.quality'),
                    'product-portfolio' => route('about.portfolio'),
                ];
                $frontendUrl = $routeMap[$page['slug']] ?? url('/' . $page['slug']);
            @endphp
            <a href="{{ $frontendUrl }}" target="_blank" class="px-3.5 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-200 text-xs font-semibold transition-colors flex items-center gap-1.5 border border-slate-700">
                <svg class="size-3.5 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                </svg>
                <span>View Live Page</span>
            </a>

            <form action="{{ route('admin.pages.reset', $page['slug']) }}" method="POST" onsubmit="return confirm('Restore this page to official live website content? Any custom unsaved changes will be replaced with brighthomeappliances.in authentic data.');">
                @csrf
                <button type="submit" class="px-3.5 py-2 rounded-xl bg-slate-800/80 hover:bg-red-950/40 text-slate-400 hover:text-red-300 text-xs font-semibold transition-colors border border-slate-700/60 flex items-center gap-1.5">
                    <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                    </svg>
                    <span>Restore Live Site Content</span>
                </button>
            </form>

            <button type="button" onclick="document.getElementById('page-editor-form').submit();" class="px-5 py-2 rounded-xl bg-red-600 hover:bg-red-500 text-white font-semibold text-xs transition-all shadow-lg shadow-red-600/30 flex items-center gap-2">
                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                </svg>
                <span>Save & Publish</span>
            </button>
        </div>
    </div>

    @if(session('success'))
        <div class="p-4 rounded-xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 text-sm flex items-center gap-2.5">
            <svg class="size-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <form id="page-editor-form" action="{{ route('admin.pages.update', $page['slug']) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <!-- Page Metadata Settings -->
        <div class="bg-[#1E293B] rounded-2xl border border-slate-800 p-6 space-y-5">
            <div class="flex items-center justify-between border-b border-slate-800 pb-3">
                <h3 class="text-base font-bold text-white flex items-center gap-2">
                    <span class="size-2 rounded-full bg-red-500"></span>
                    <span>Header Banner & Meta Information</span>
                </h3>
                <label class="flex items-center gap-2 text-xs text-slate-300 cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" {{ !empty($page['is_active']) ? 'checked' : '' }} class="rounded bg-slate-900 border-slate-700 text-red-600 focus:ring-red-500 size-4">
                    <span>Page Published & Active</span>
                </label>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <div>
                    <label class="block text-xs font-semibold text-slate-400 mb-1.5">Page Title</label>
                    <input type="text" name="title" value="{{ old('title', $page['title']) }}" required class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-white text-sm focus:border-red-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-400 mb-1.5">Banner Title (Hero)</label>
                    <input type="text" name="banner_title" value="{{ old('banner_title', $page['banner_title'] ?? $page['title']) }}" class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-white text-sm focus:border-red-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-400 mb-1.5">Section Badge</label>
                    <input type="text" name="badge" value="{{ old('badge', $page['badge'] ?? '') }}" class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-white text-sm focus:border-red-500 focus:outline-none">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-xs font-semibold text-slate-400 mb-1.5">Subtitle / Tagline</label>
                    <textarea name="tagline" rows="2" class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-white text-sm focus:border-red-500 focus:outline-none leading-relaxed">{{ old('tagline', $page['tagline'] ?? '') }}</textarea>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-400 mb-1.5">Meta Description (SEO)</label>
                    <textarea name="meta_description" rows="2" class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-white text-sm focus:border-red-500 focus:outline-none leading-relaxed">{{ old('meta_description', $page['meta_description'] ?? '') }}</textarea>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-xs font-semibold text-slate-400 mb-1.5">Banner Image URL</label>
                    <input type="text" name="banner_image" value="{{ old('banner_image', $page['banner_image'] ?? '') }}" class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-white text-sm focus:border-red-500 focus:outline-none font-mono text-xs">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-400 mb-1.5">Or Upload New Banner Image</label>
                    <input type="file" name="banner_file" accept="image/*" class="w-full px-3 py-1.5 rounded-xl bg-slate-900 border border-slate-700 text-slate-300 text-xs file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-red-600 file:text-white hover:file:bg-red-500">
                </div>
            </div>
        </div>

        <!-- Visual WYSIWYG Content Editor -->
        <div class="bg-[#1E293B] rounded-2xl border border-slate-800 p-6 space-y-4">
            
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-800 pb-4">
                <div>
                    <h3 class="text-base font-bold text-white flex items-center gap-2">
                        <svg class="size-4.5 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                        </svg>
                        <span>Page Layout & Rich Content Editor</span>
                    </h3>
                    <p class="text-xs text-slate-400">Design how the content should look with visual headings, bold/italics, colors, lists, and images.</p>
                </div>

                <!-- Mode Switcher & Snippets -->
                <div class="flex items-center gap-2">
                    <button type="button" id="btn-mode-wysiwyg" onclick="switchEditorMode('wysiwyg')" class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-red-600 text-white transition-all shadow-sm">
                        Visual Editor
                    </button>
                    <button type="button" id="btn-mode-code" onclick="switchEditorMode('code')" class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-slate-800 hover:bg-slate-700 text-slate-300 transition-all">
                        HTML Source
                    </button>
                    <button type="button" id="btn-mode-preview" onclick="togglePreviewPane()" class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-slate-800 hover:bg-slate-700 text-slate-300 transition-all flex items-center gap-1.5 border border-slate-700">
                        <svg class="size-3.5 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                        <span id="preview-btn-text">Show Live Preview</span>
                    </button>
                </div>
            </div>

            <!-- Quick Template Snippets Bar -->
            <div class="flex flex-wrap items-center gap-2 p-3 rounded-xl bg-slate-900/80 border border-slate-800 text-xs">
                <span class="text-slate-400 font-semibold text-[11px] uppercase tracking-wider mr-1">Quick Insert:</span>
                <button type="button" onclick="insertSnippet('partnership')" class="px-2.5 py-1 rounded bg-slate-800 hover:bg-slate-700 text-slate-200 transition-colors border border-slate-700/60">
                    + 2-Col Image & Text
                </button>
                <button type="button" onclick="insertSnippet('cards')" class="px-2.5 py-1 rounded bg-slate-800 hover:bg-slate-700 text-slate-200 transition-colors border border-slate-700/60">
                    + 4-Pillar Division Cards
                </button>
                <button type="button" onclick="insertSnippet('quote')" class="px-2.5 py-1 rounded bg-slate-800 hover:bg-slate-700 text-slate-200 transition-colors border border-slate-700/60">
                    + Leadership Quote
                </button>
                <button type="button" onclick="insertSnippet('banner')" class="px-2.5 py-1 rounded bg-slate-800 hover:bg-slate-700 text-slate-200 transition-colors border border-slate-700/60">
                    + Red Highlight Ribbon
                </button>
            </div>

            <!-- WYSIWYG Editor Container -->
            <div id="wysiwyg-wrapper" class="space-y-2">
                <div id="quill-editor">
                    {!! $page['content_html'] ?? '' !!}
                </div>
            </div>

            <!-- Direct HTML Code Textarea (hidden by default) -->
            <div id="code-wrapper" class="hidden space-y-2">
                <textarea id="raw-html-editor" name="content_html" rows="18" class="w-full p-4 rounded-xl bg-[#0F172A] border border-slate-700 font-mono text-xs text-emerald-400 leading-relaxed focus:border-red-500 focus:outline-none">{!! $page['content_html'] ?? '' !!}</textarea>
            </div>

            <!-- Interactive Live Preview Pane -->
            <div id="preview-wrapper" class="hidden mt-6 p-6 md:p-8 rounded-2xl bg-white text-slate-800 border-2 border-red-500/40 shadow-2xl space-y-4">
                <div class="flex items-center justify-between border-b border-slate-200 pb-3">
                    <div class="flex items-center gap-2">
                        <span class="size-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        <span class="text-xs font-bold uppercase tracking-wider text-slate-600">Live Visual Frontend Preview (Client View)</span>
                    </div>
                    <span class="text-xs text-slate-400 font-mono">Updates in real time</span>
                </div>
                <div id="live-preview-content" class="preview-render-area py-2">
                    {!! $page['content_html'] ?? '' !!}
                </div>
            </div>

        </div>

        <!-- Submit Bar -->
        <div class="flex items-center justify-between p-5 rounded-2xl bg-[#1E293B] border border-slate-800">
            <a href="{{ route('admin.pages') }}" class="text-xs font-semibold text-slate-400 hover:text-white transition-colors">
                ← Back to Pages
            </a>
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-red-600 hover:bg-red-500 text-white font-bold text-sm transition-all shadow-lg shadow-red-600/30 flex items-center gap-2">
                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                </svg>
                <span>Save and Update Live Page</span>
            </button>
        </div>
    </form>

</div>

<!-- Quill.js Library -->
<script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>
<script>
    let currentMode = 'wysiwyg';
    let isPreviewOpen = false;

    // Initialize Quill with comprehensive formatting options
    const quill = new Quill('#quill-editor', {
        theme: 'snow',
        modules: {
            toolbar: [
                [{ 'header': [1, 2, 3, 4, false] }],
                ['bold', 'italic', 'underline', 'strike'],
                [{ 'color': ['#ED1C24', '#FFB900', '#4C5462', '#1E293B', '#FFFFFF', '#10B981', '#3B82F6', '#6B7280'] }, 
                 { 'background': ['transparent', '#ED1C24', '#F8F8F4', '#1E293B', '#FEF3C7', '#DBEAFE', '#D1FAE5'] }],
                [{ 'align': [] }],
                [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                ['blockquote', 'code-block'],
                ['link', 'image'],
                ['clean']
            ]
        }
    });

    const rawTextarea = document.getElementById('raw-html-editor');
    const livePreviewContent = document.getElementById('live-preview-content');

    // Synchronize Quill changes with hidden textarea and preview
    quill.on('text-change', function() {
        const html = quill.root.innerHTML;
        rawTextarea.value = html;
        if (isPreviewOpen) {
            livePreviewContent.innerHTML = html;
        }
    });

    // Synchronize raw HTML textarea changes back to Quill and preview
    rawTextarea.addEventListener('input', function() {
        if (currentMode === 'code') {
            quill.root.innerHTML = rawTextarea.value;
            if (isPreviewOpen) {
                livePreviewContent.innerHTML = rawTextarea.value;
            }
        }
    });

    // Form submit hook: always make sure rawTextarea has the latest HTML
    document.getElementById('page-editor-form').addEventListener('submit', function() {
        if (currentMode === 'wysiwyg') {
            rawTextarea.value = quill.root.innerHTML;
        }
    });

    function switchEditorMode(mode) {
        currentMode = mode;
        const wysiwygWrapper = document.getElementById('wysiwyg-wrapper');
        const codeWrapper = document.getElementById('code-wrapper');
        const btnWysiwyg = document.getElementById('btn-mode-wysiwyg');
        const btnCode = document.getElementById('btn-mode-code');

        if (mode === 'code') {
            rawTextarea.value = quill.root.innerHTML;
            wysiwygWrapper.classList.add('hidden');
            codeWrapper.classList.remove('hidden');
            btnCode.className = 'px-3 py-1.5 rounded-lg text-xs font-semibold bg-red-600 text-white transition-all shadow-sm';
            btnWysiwyg.className = 'px-3 py-1.5 rounded-lg text-xs font-semibold bg-slate-800 hover:bg-slate-700 text-slate-300 transition-all';
        } else {
            quill.root.innerHTML = rawTextarea.value;
            codeWrapper.classList.add('hidden');
            wysiwygWrapper.classList.remove('hidden');
            btnWysiwyg.className = 'px-3 py-1.5 rounded-lg text-xs font-semibold bg-red-600 text-white transition-all shadow-sm';
            btnCode.className = 'px-3 py-1.5 rounded-lg text-xs font-semibold bg-slate-800 hover:bg-slate-700 text-slate-300 transition-all';
        }
    }

    function togglePreviewPane() {
        isPreviewOpen = !isPreviewOpen;
        const previewWrapper = document.getElementById('preview-wrapper');
        const btnText = document.getElementById('preview-btn-text');
        
        if (isPreviewOpen) {
            livePreviewContent.innerHTML = currentMode === 'wysiwyg' ? quill.root.innerHTML : rawTextarea.value;
            previewWrapper.classList.remove('hidden');
            btnText.innerText = 'Hide Preview';
            previewWrapper.scrollIntoView({ behavior: 'smooth' });
        } else {
            previewWrapper.classList.add('hidden');
            btnText.innerText = 'Show Live Preview';
        }
    }

    function insertSnippet(type) {
        let snippet = '';
        if (type === 'partnership') {
            snippet = `
<div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-center bg-white p-8 rounded-3xl border border-slate-200 shadow-sm my-6">
    <div class="rounded-2xl overflow-hidden shadow-md">
        <img src="https://brighthomeappliances.in/wp-content/uploads/2021/11/business-partnership-shaking-hands-for-signing-com-2021-09-03-09-42-06-utc-scaled-800x600.jpg" alt="Partnership" class="w-full h-auto object-cover">
    </div>
    <div class="space-y-4 text-slate-600">
        <h3 class="font-heading text-2xl font-bold text-slate-900 uppercase">Section Headline</h3>
        <p>Write your detailed department or team description here with authentic narrative.</p>
    </div>
</div>`;
        } else if (type === 'cards') {
            snippet = `
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 my-6">
    <div class="p-6 rounded-2xl bg-white border border-slate-200 shadow-sm">
        <div class="text-3xl mb-3">🏢</div>
        <h4 class="font-heading font-bold text-lg text-slate-900 mb-1">Division Title</h4>
        <p class="text-xs text-slate-500">Add operational description of responsibilities and achievements.</p>
    </div>
    <div class="p-6 rounded-2xl bg-white border border-slate-200 shadow-sm">
        <div class="text-3xl mb-3">⚙️</div>
        <h4 class="font-heading font-bold text-lg text-slate-900 mb-1">Engineering</h4>
        <p class="text-xs text-slate-500">Precision manufacturing and metallurgy audits.</p>
    </div>
</div>`;
        } else if (type === 'quote') {
            snippet = `
<div class="bg-red-50 border-l-4 border-[#ED1C24] p-6 rounded-r-2xl my-6">
    <p class="text-base text-slate-800 italic leading-relaxed">
        "Our ethical business policies and relentless focus on quality have marked our presence in both domestic and international markets."
    </p>
    <span class="block text-xs font-bold text-[#ED1C24] uppercase tracking-wider mt-2">— Founders, Bright Home Appliances</span>
</div>`;
        } else if (type === 'banner') {
            snippet = `
<div class="bg-[#ED1C24] text-white p-6 rounded-2xl text-center space-y-2 my-6 shadow-md">
    <h3 class="font-heading text-2xl font-extrabold uppercase">BRIGHT HOME APPLIANCES — ISI CERTIFIED QUALITY</h3>
    <p class="text-xs text-white/90">Over 30 years of unwavering commitment to Indian kitchens and homes.</p>
</div>`;
        }

        if (snippet) {
            const currentContent = currentMode === 'wysiwyg' ? quill.root.innerHTML : rawTextarea.value;
            const updated = currentContent + '\n' + snippet;
            quill.root.innerHTML = updated;
            rawTextarea.value = updated;
            if (isPreviewOpen) {
                livePreviewContent.innerHTML = updated;
            }
        }
    }
</script>
@endsection
