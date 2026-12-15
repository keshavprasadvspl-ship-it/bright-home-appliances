@extends('admin.layout')

@section('title', 'Manage Product Categories')
@section('page_title', 'Product Categories & Navigation Manager')

@section('content')
<div class="max-w-6xl mx-auto space-y-8">

    <!-- Header Description -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 bg-[#1E293B] p-6 rounded-2xl border border-slate-800 shadow-sm">
        <div>
            <h3 class="text-xl font-bold text-white">Dynamic Store Categories</h3>
            <p class="text-xs text-slate-400 mt-1">Manage categories used across catalog filters, product forms, and navigation menus.</p>
        </div>
        <button type="button" onclick="document.getElementById('new-category-form').scrollIntoView({behavior: 'smooth'})" class="px-4 py-2.5 rounded-xl bg-red-600 hover:bg-red-500 text-white font-semibold text-xs transition-colors flex items-center gap-2 shadow-sm cursor-pointer">
            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
            <span>Add New Category</span>
        </button>
    </div>

    <!-- Categories Grid / Table -->
    <div data-admin-filter-group class="bg-[#1E293B] rounded-2xl border border-slate-800 overflow-hidden shadow-sm">
        <div class="p-5 border-b border-slate-800 flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-2">
                <span class="size-2 rounded-full bg-emerald-400"></span>
                <h4 class="font-bold text-base text-white">Active Categories ({{ count($categories) }})</h4>
                <span data-filter-count class="text-[11px] font-mono px-2 py-0.5 rounded bg-slate-800 text-slate-300 border border-slate-700"></span>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <input type="search" data-filter-search placeholder="Search category, slug, badge..." class="px-3 py-1.5 rounded-lg bg-slate-900 border border-slate-700 text-xs text-white placeholder-slate-400 focus:outline-none focus:border-red-500">
                <select data-filter-select="visibility" class="px-2.5 py-1.5 rounded-lg bg-slate-900 border border-slate-700 text-xs text-white">
                    <option value="all">All Visibility</option>
                    <option value="visible">Visible</option>
                    <option value="hidden">Hidden</option>
                </select>
                <select data-filter-select="hierarchy" class="px-2.5 py-1.5 rounded-lg bg-slate-900 border border-slate-700 text-xs text-white">
                    <option value="all">All Levels</option>
                    <option value="top">Top-Level</option>
                    <option value="child">Subcategory</option>
                </select>
                <button type="button" data-filter-reset class="px-2.5 py-1.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-xs text-slate-300 border border-slate-700 cursor-pointer">Reset</button>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-300">
                <thead class="bg-slate-800/60 text-xs uppercase tracking-wider text-slate-400 border-b border-slate-800">
                    <tr>
                        <th class="py-3 px-6">Category</th>
                        <th class="py-3 px-6">Slug / Parent</th>
                        <th class="py-3 px-6">Visibility</th>
                        <th class="py-3 px-6">GST %</th>
                        <th class="py-3 px-6">Badge Tag</th>
                        <th class="py-3 px-6 text-center">Products</th>
                        <th class="py-3 px-6 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800">
                    @foreach ($categories as $cat)
                        <tr data-filter-item
                            data-search="{{ ($cat['name'] ?? '') . ' ' . ($cat['slug'] ?? '') . ' ' . ($cat['badge'] ?? '') . ' ' . ($cat['parent_slug'] ?? '') }}"
                            data-filter-visibility="{{ !empty($cat['is_visible']) ? 'visible' : 'hidden' }}"
                            data-filter-hierarchy="{{ empty($cat['parent_slug']) ? 'top' : 'child' }}"
                            class="hover:bg-slate-800/40 transition-colors">
                            <td class="py-4 px-6 font-semibold text-white">
                                <div class="flex items-center gap-3">
                                    <span class="text-xl size-9 rounded-xl bg-slate-800 flex items-center justify-center border border-slate-700/60">{{ $cat['icon'] ?? '🍲' }}</span>
                                    <span>{{ $cat['name'] }}</span>
                                </div>
                            </td>
                            <td class="py-4 px-6 font-mono text-xs text-slate-400">
                                <span class="px-2 py-0.5 rounded bg-slate-800 border border-slate-700/60">{{ $cat['slug'] }}</span>
                                @if(!empty($cat['parent_slug']))
                                    <span class="block text-[10px] text-amber-400 mt-1">↳ Child of: {{ $cat['parent_slug'] }}</span>
                                @endif
                            </td>
                            <td class="py-4 px-6 text-xs">
                                @if(!empty($cat['is_visible']))
                                    <span class="px-2 py-0.5 rounded-full bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 font-semibold">Visible</span>
                                @else
                                    <span class="px-2 py-0.5 rounded-full bg-slate-800 text-slate-400 border border-slate-700 font-semibold">Hidden</span>
                                @endif
                            </td>
                            <td class="py-4 px-6 text-xs">
                                <span class="px-2 py-0.5 rounded-md bg-amber-500/15 text-amber-300 border border-amber-500/30 font-mono font-bold">
                                    {{ rtrim(rtrim(number_format((float) ($cat['gst_rate'] ?? 12), 2), '0'), '.') }}%
                                </span>
                            </td>
                            <td class="py-4 px-6">
                                @if (!empty($cat['badge']))
                                    <span class="px-2.5 py-1 rounded-md text-[11px] font-bold text-white bg-red-600/80 shadow-xs">
                                        {{ $cat['badge'] }}
                                    </span>
                                @else
                                    <span class="text-xs text-slate-500">—</span>
                                @endif
                            </td>
                            <td class="py-4 px-6 text-center">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold {{ ($cat['product_count'] ?? 0) > 0 ? 'bg-emerald-950 text-emerald-400 border border-emerald-500/20' : 'bg-slate-800 text-slate-500' }}">
                                    {{ $cat['product_count'] ?? 0 }} items
                                </span>
                            </td>
                            <td class="py-4 px-6 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <button type="button" onclick="editCategory({{ json_encode($cat) }})" class="px-3 py-1 bg-slate-800 hover:bg-slate-700 text-slate-200 text-xs font-semibold rounded-lg transition-colors border border-slate-700 cursor-pointer">
                                        Edit
                                    </button>
                                    <form action="{{ route('admin.categories.delete', $cat['slug']) }}" method="POST" onsubmit="return confirm('Delete category {{ $cat['name'] }}?');" class="inline">
                                        @csrf
                                        <button type="submit" class="px-3 py-1 bg-red-950 hover:bg-red-900 text-red-300 text-xs font-semibold rounded-lg transition-colors border border-red-800/40 cursor-pointer">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    <tr data-filter-empty class="hidden">
                        <td colspan="7" class="py-8 text-center text-xs text-slate-400">No categories match your search/filter.</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Add / Edit Category Form -->
    <div id="new-category-form" class="bg-[#1E293B] rounded-2xl border border-slate-800 p-6 md:p-8 shadow-sm">
        <div class="mb-6 flex items-center justify-between">
            <div>
                <h4 id="form-heading" class="font-bold text-lg text-white">Create New Category</h4>
                <p class="text-xs text-slate-400 mt-0.5">Define category attributes, slug key, icon emoji, and badge</p>
            </div>
            <button type="button" id="reset-form-btn" onclick="resetCategoryForm()" class="hidden text-xs text-slate-400 hover:text-white underline cursor-pointer">
                Cancel Edit Mode
            </button>
        </div>

        <form action="{{ route('admin.categories.store') }}" method="POST" class="space-y-5">
            @csrf
            
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-300 mb-1.5">Category Name *</label>
                    <input type="text" id="cat-name" name="name" required placeholder="e.g. Copper Bottom Series" class="w-full px-4 py-2.5 rounded-xl bg-slate-800 border border-slate-700 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-red-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-300 mb-1.5">Slug / Identifier</label>
                    <input type="text" id="cat-slug" name="slug" placeholder="e.g. copper-bottom (auto from name)" class="w-full px-4 py-2.5 rounded-xl bg-slate-800 border border-slate-700 text-sm font-mono text-white placeholder-slate-500 focus:outline-none focus:border-red-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-300 mb-1.5">Icon / Emoji</label>
                    <input type="text" id="cat-icon" name="icon" placeholder="🍲 or 🍳 or ✨" class="w-full px-4 py-2.5 rounded-xl bg-slate-800 border border-slate-700 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-red-500">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-4 gap-5">
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-300 mb-1.5">Parent Category (Nested)</label>
                    <select id="cat-parent" name="parent_slug" class="w-full px-4 py-2.5 rounded-xl bg-slate-800 border border-slate-700 text-sm text-white focus:outline-none focus:border-red-500">
                        <option value="">Top-Level Category</option>
                        @foreach($categories as $pCat)
                            <option value="{{ $pCat['slug'] }}">{{ $pCat['name'] }} ({{ $pCat['slug'] }})</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-300 mb-1.5">GST Rate (%)</label>
                    <input type="number" step="0.01" min="0" max="100" id="cat-gst" name="gst_rate" value="12" placeholder="e.g. 5 or 18" class="w-full px-4 py-2.5 rounded-xl bg-slate-800 border border-slate-700 text-sm font-mono text-white placeholder-slate-500 focus:outline-none focus:border-red-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-300 mb-1.5">Badge Tag (Optional)</label>
                    <input type="text" id="cat-badge" name="badge" placeholder="e.g. Heavy Duty, Bestseller, 3-Ply" class="w-full px-4 py-2.5 rounded-xl bg-slate-800 border border-slate-700 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-red-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-300 mb-1.5">Description</label>
                    <input type="text" id="cat-desc" name="description" placeholder="Brief explanation of this cookware line" class="w-full px-4 py-2.5 rounded-xl bg-slate-800 border border-slate-700 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-red-500">
                </div>
            </div>

            <div class="flex items-center gap-2">
                <input type="checkbox" id="cat-visible" name="is_visible" value="1" checked class="size-4 accent-red-600 rounded cursor-pointer">
                <label for="cat-visible" class="text-xs font-semibold text-slate-200 cursor-pointer">Show in Customer-Facing Navigation & Sidebar</label>
            </div>

            <div class="pt-2 flex items-center justify-end gap-3">
                <button type="submit" id="cat-submit-btn" class="px-6 py-2.5 bg-red-600 hover:bg-red-500 text-white font-semibold text-xs uppercase tracking-wider rounded-xl transition-colors shadow-md cursor-pointer">
                    Save Category
                </button>
            </div>
        </form>
    </div>

    <!-- Product Series Manager -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div data-admin-filter-group class="bg-[#1E293B] rounded-2xl border border-slate-800 p-6 space-y-5 shadow-sm">
            <div class="border-b border-slate-800 pb-3 space-y-2.5">
                <div class="flex items-center justify-between gap-2">
                    <h4 class="font-bold text-lg text-white">Product Series Manager ({{ count($seriesList ?? []) }})</h4>
                    <span data-filter-count class="text-[11px] font-mono px-2 py-0.5 rounded bg-slate-800 text-slate-300 border border-slate-700"></span>
                </div>
                <p class="text-xs text-slate-400">Manage series like Classic Series, Gold Series, Hexa Series, S.A.S Tri-Ply Series.</p>
                <div class="flex items-center gap-2">
                    <input type="search" data-filter-search placeholder="Search series name or tag..." class="flex-1 px-3 py-1.5 rounded-lg bg-slate-900 border border-slate-700 text-xs text-white placeholder-slate-400">
                    <button type="button" data-filter-reset class="px-2.5 py-1.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-xs text-slate-300 border border-slate-700 cursor-pointer">Reset</button>
                </div>
            </div>

            <div class="max-h-72 overflow-y-auto divide-y divide-slate-800">
                @foreach(($seriesList ?? []) as $ser)
                    <div data-filter-item data-search="{{ ($ser['name'] ?? '') . ' ' . ($ser['badge'] ?? '') . ' ' . ($ser['category_slug'] ?? '') }}" class="py-2.5 flex items-center justify-between gap-3 text-xs">
                        <div>
                            <span class="font-bold text-white">{{ $ser['name'] }}</span>
                            <span class="text-slate-400 ml-1">({{ $ser['product_count'] ?? 0 }} products)</span>
                            @if(!empty($ser['badge']))
                                <span class="ml-2 px-2 py-0.5 rounded bg-slate-800 text-amber-300 text-[10px]">{{ $ser['badge'] }}</span>
                            @endif
                        </div>
                        <form action="{{ route('admin.series.delete', $ser['slug']) }}" method="POST" onsubmit="return confirm('Delete series {{ $ser['name'] }}?');">
                            @csrf
                            <button type="submit" class="px-2.5 py-1 rounded bg-red-950 hover:bg-red-900 text-red-300 text-[11px] font-semibold cursor-pointer">Delete</button>
                        </form>
                    </div>
                @endforeach
                <div data-filter-empty class="hidden py-6 text-center text-xs text-slate-400">No series match your search.</div>
            </div>

            <form action="{{ route('admin.series.store') }}" method="POST" class="pt-3 border-t border-slate-800 space-y-3">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <input type="text" name="name" required placeholder="Series Name (e.g. Royal Series)" class="px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-xs text-white">
                    <select name="category_slug" class="px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-xs text-white">
                        @foreach($categories as $c)
                            <option value="{{ $c['slug'] }}">{{ $c['name'] }}</option>
                        @endforeach
                    </select>
                    <input type="text" name="badge" placeholder="Tag (e.g. Heavy Base)" class="px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-xs text-white">
                </div>
                <button type="submit" class="px-4 py-2 rounded-lg bg-red-600 hover:bg-red-500 text-white text-xs font-bold cursor-pointer">+ Add / Update Series</button>
            </form>
        </div>

        <!-- Product Types Manager -->
        <div data-admin-filter-group class="bg-[#1E293B] rounded-2xl border border-slate-800 p-6 space-y-5 shadow-sm">
            @php
                $ptGroups = collect($productTypes ?? [])->pluck('group')->filter()->unique()->sort()->values();
            @endphp
            <div class="border-b border-slate-800 pb-3 space-y-2.5">
                <div class="flex items-center justify-between gap-2">
                    <h4 class="font-bold text-lg text-white">Product Types Manager ({{ count($productTypes ?? []) }})</h4>
                    <span data-filter-count class="text-[11px] font-mono px-2 py-0.5 rounded bg-slate-800 text-slate-300 border border-slate-700"></span>
                </div>
                <p class="text-xs text-slate-400">Manage product types including Kadai, Deep Kadai, Casserole, Handi, Dosa Tawa.</p>
                <div class="flex flex-wrap items-center gap-2">
                    <input type="search" data-filter-search placeholder="Search type..." class="flex-1 min-w-[140px] px-3 py-1.5 rounded-lg bg-slate-900 border border-slate-700 text-xs text-white placeholder-slate-400">
                    <select data-filter-select="group" class="px-2.5 py-1.5 rounded-lg bg-slate-900 border border-slate-700 text-xs text-white">
                        <option value="all">All Groups</option>
                        @foreach($ptGroups as $grp)
                            <option value="{{ strtolower($grp) }}">{{ $grp }}</option>
                        @endforeach
                    </select>
                    <button type="button" data-filter-reset class="px-2.5 py-1.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-xs text-slate-300 border border-slate-700 cursor-pointer">Reset</button>
                </div>
            </div>

            <div class="max-h-72 overflow-y-auto divide-y divide-slate-800">
                @foreach(($productTypes ?? []) as $pt)
                    <div data-filter-item data-search="{{ ($pt['name'] ?? '') . ' ' . ($pt['group'] ?? '') }}" data-filter-group="{{ strtolower($pt['group'] ?? '') }}" class="py-2.5 flex items-center justify-between gap-3 text-xs">
                        <div>
                            <span class="font-bold text-white">{{ $pt['name'] }}</span>
                            @if(!empty($pt['group']))
                                <span class="ml-2 px-2 py-0.5 rounded bg-slate-800 text-slate-300 font-mono text-[10px]">group: {{ $pt['group'] }}</span>
                            @endif
                        </div>
                        <form action="{{ route('admin.product-types.delete', $pt['slug']) }}" method="POST" onsubmit="return confirm('Delete product type {{ $pt['name'] }}?');">
                            @csrf
                            <button type="submit" class="px-2.5 py-1 rounded bg-red-950 hover:bg-red-900 text-red-300 text-[11px] font-semibold cursor-pointer">Delete</button>
                        </form>
                    </div>
                @endforeach
                <div data-filter-empty class="hidden py-6 text-center text-xs text-slate-400">No product types match your filter.</div>
            </div>

            <form action="{{ route('admin.product-types.store') }}" method="POST" class="pt-3 border-t border-slate-800 space-y-3">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <input type="text" name="name" required placeholder="Type Name (e.g. Casserole)" class="px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-xs text-white">
                    <select name="group" class="px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-xs text-white">
                        <option value="kadhai">Kadai & Deep Group (kadhai)</option>
                        <option value="tawa">Tawas & Griddles (tawa)</option>
                        <option value="frypan">Fry & Saute Pan (frypan)</option>
                        <option value="appam">Appam Series (appam)</option>
                        <option value="toaster">Toaster Series (toaster)</option>
                        <option value="cooker">Pressure Cooker (cooker)</option>
                        <option value="mixers">Mixers (mixers)</option>
                        <option value="blenders">Blenders (blenders)</option>
                        <option value="gift-set">Gift Set (gift-set)</option>
                    </select>
                </div>
                <button type="submit" class="px-4 py-2 rounded-lg bg-red-600 hover:bg-red-500 text-white text-xs font-bold cursor-pointer">+ Add / Update Product Type</button>
            </form>
        </div>
    </div>

</div>

<script>
    function editCategory(cat) {
        document.getElementById('cat-name').value = cat.name || '';
        document.getElementById('cat-slug').value = cat.slug || '';
        document.getElementById('cat-icon').value = cat.icon || '';
        document.getElementById('cat-badge').value = cat.badge || '';
        document.getElementById('cat-desc').value = cat.description || '';
        document.getElementById('cat-parent').value = cat.parent_slug || '';
        document.getElementById('cat-gst').value = cat.gst_rate !== undefined && cat.gst_rate !== null ? cat.gst_rate : 12;
        document.getElementById('cat-visible').checked = cat.is_visible !== false;
        document.getElementById('form-heading').textContent = 'Edit Category: ' + (cat.name || '');
        document.getElementById('cat-submit-btn').textContent = 'Update Category';
        document.getElementById('reset-form-btn').classList.remove('hidden');
        document.getElementById('new-category-form').scrollIntoView({behavior: 'smooth'});
    }

    function resetCategoryForm() {
        document.getElementById('cat-name').value = '';
        document.getElementById('cat-slug').value = '';
        document.getElementById('cat-icon').value = '';
        document.getElementById('cat-badge').value = '';
        document.getElementById('cat-desc').value = '';
        document.getElementById('cat-parent').value = '';
        document.getElementById('cat-gst').value = 12;
        document.getElementById('cat-visible').checked = true;
        document.getElementById('form-heading').textContent = 'Create New Category';
        document.getElementById('cat-submit-btn').textContent = 'Save Category';
        document.getElementById('reset-form-btn').classList.add('hidden');
    }
</script>
@endsection
