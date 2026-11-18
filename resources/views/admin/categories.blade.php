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
    <div class="bg-[#1E293B] rounded-2xl border border-slate-800 overflow-hidden shadow-sm">
        <div class="p-6 border-b border-slate-800 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <span class="size-2 rounded-full bg-emerald-400"></span>
                <h4 class="font-bold text-base text-white">Active Categories ({{ count($categories) }})</h4>
            </div>
            <span class="text-xs text-slate-400">Linked to product catalog</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-300">
                <thead class="bg-slate-800/60 text-xs uppercase tracking-wider text-slate-400 border-b border-slate-800">
                    <tr>
                        <th class="py-3 px-6">Category</th>
                        <th class="py-3 px-6">Slug (Key)</th>
                        <th class="py-3 px-6">Badge Tag</th>
                        <th class="py-3 px-6">Description</th>
                        <th class="py-3 px-6 text-center">Products</th>
                        <th class="py-3 px-6 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800">
                    @foreach ($categories as $cat)
                        <tr class="hover:bg-slate-800/40 transition-colors">
                            <td class="py-4 px-6 font-semibold text-white">
                                <div class="flex items-center gap-3">
                                    <span class="text-xl size-9 rounded-xl bg-slate-800 flex items-center justify-center border border-slate-700/60">{{ $cat['icon'] ?? '🍲' }}</span>
                                    <span>{{ $cat['name'] }}</span>
                                </div>
                            </td>
                            <td class="py-4 px-6 font-mono text-xs text-slate-400">
                                <span class="px-2 py-0.5 rounded bg-slate-800 border border-slate-700/60">{{ $cat['slug'] }}</span>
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
                            <td class="py-4 px-6 text-xs text-slate-400 max-w-xs truncate">
                                {{ $cat['description'] ?? 'No description provided.' }}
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

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-300 mb-1.5">Badge Tag (Optional)</label>
                    <input type="text" id="cat-badge" name="badge" placeholder="e.g. Heavy Duty, Bestseller, 3-Ply" class="w-full px-4 py-2.5 rounded-xl bg-slate-800 border border-slate-700 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-red-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-300 mb-1.5">Description</label>
                    <input type="text" id="cat-desc" name="description" placeholder="Brief explanation of this cookware line" class="w-full px-4 py-2.5 rounded-xl bg-slate-800 border border-slate-700 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-red-500">
                </div>
            </div>

            <div class="pt-2 flex items-center justify-end gap-3">
                <button type="submit" id="cat-submit-btn" class="px-6 py-2.5 bg-red-600 hover:bg-red-500 text-white font-semibold text-xs uppercase tracking-wider rounded-xl transition-colors shadow-md cursor-pointer">
                    Save Category
                </button>
            </div>
        </form>
    </div>

</div>

<script>
    function editCategory(cat) {
        document.getElementById('cat-name').value = cat.name || '';
        document.getElementById('cat-slug').value = cat.slug || '';
        document.getElementById('cat-icon').value = cat.icon || '';
        document.getElementById('cat-badge').value = cat.badge || '';
        document.getElementById('cat-desc').value = cat.description || '';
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
        document.getElementById('form-heading').textContent = 'Create New Category';
        document.getElementById('cat-submit-btn').textContent = 'Save Category';
        document.getElementById('reset-form-btn').classList.add('hidden');
    }
</script>
@endsection
