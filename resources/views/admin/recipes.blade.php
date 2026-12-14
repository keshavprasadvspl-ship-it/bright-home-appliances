@extends('admin.layout')

@section('title', 'Heirloom Recipes Manager')
@section('page_title', 'Culinary Recipes & Guides Manager')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Add / Update Recipe Form -->
    <div class="p-6 rounded-2xl bg-[#1E293B] border border-slate-800">
        <h3 class="text-base font-bold text-white mb-4">Add New Recipe</h3>
        <form action="{{ route('admin.recipes.store') }}" method="POST" class="space-y-3">
            @csrf
            <div>
                <label class="block text-xs text-slate-400 mb-1">Recipe Title</label>
                <input type="text" name="title" required placeholder="e.g. Crispy Butter Dosa on Hexa Tawa" class="w-full px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-sm text-white">
            </div>
            <div>
                <label class="block text-xs text-slate-400 mb-1">Recommended Cookware</label>
                <input type="text" name="cookware" required placeholder="Bright Hexa-Grid Honeycomb Fry Pan" class="w-full px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-sm text-white">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs text-slate-400 mb-1">Prep Time</label>
                    <input type="text" name="prep_time" value="15 mins" class="w-full px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-sm text-white">
                </div>
                <div>
                    <label class="block text-xs text-slate-400 mb-1">Cook Time</label>
                    <input type="text" name="cook_time" value="15 mins" class="w-full px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-sm text-white">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs text-slate-400 mb-1">Category / Difficulty</label>
                    <input type="text" name="difficulty" value="Classic Indian" class="w-full px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-sm text-white">
                </div>
                <div>
                    <label class="block text-xs text-slate-400 mb-1">Image Path</label>
                    <input type="text" name="image" value="/images/bright_kadai.jpg" class="w-full px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-xs font-mono text-white">
                </div>
            </div>
            <div>
                <label class="block text-xs text-slate-400 mb-1">Short Description</label>
                <textarea name="description" rows="2" required class="w-full px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white"></textarea>
            </div>
            <div>
                <label class="block text-xs text-slate-400 mb-1">Ingredients (one per line)</label>
                <textarea name="ingredients" rows="3" placeholder="250g Paneer&#10;2 tbsp Cold-pressed Oil" class="w-full px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white"></textarea>
            </div>
            <div>
                <label class="block text-xs text-slate-400 mb-1">Cooking Steps (one per line)</label>
                <textarea name="steps" rows="3" placeholder="Preheat pan on medium flame&#10;Saute spices until aromatic" class="w-full px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white"></textarea>
            </div>
            <button type="submit" class="w-full py-2.5 rounded-xl bg-red-600 hover:bg-red-500 text-white text-sm font-semibold cursor-pointer">
                Publish Recipe
            </button>
        </form>
    </div>

    <!-- Existing Recipes List -->
    <div data-admin-filter-group class="lg:col-span-2 space-y-4">
        @php
            $recipeCategories = collect($recipes)->pluck('difficulty')->filter()->unique()->sort()->values();
        @endphp
        <div class="p-4 rounded-2xl bg-[#1E293B] border border-slate-800 flex flex-wrap items-center gap-2.5">
            <input type="search" data-filter-search placeholder="Search recipes, cookware, ingredients..." class="flex-1 min-w-[180px] px-3 py-1.5 rounded-lg bg-slate-900 border border-slate-700 text-xs text-white placeholder-slate-400">
            <select data-filter-select="difficulty" class="px-2.5 py-1.5 rounded-lg bg-slate-900 border border-slate-700 text-xs text-white">
                <option value="all">All Categories</option>
                @foreach($recipeCategories as $rc)
                    <option value="{{ strtolower($rc) }}">{{ $rc }}</option>
                @endforeach
            </select>
            <span data-filter-count class="text-[11px] font-mono px-2 py-1 rounded bg-slate-800 text-slate-300 border border-slate-700"></span>
            <button type="button" data-filter-reset class="px-2.5 py-1.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-xs text-slate-300 border border-slate-700 cursor-pointer">Reset</button>
        </div>
        @foreach($recipes as $idx => $recipe)
            <div data-filter-item data-search="{{ ($recipe['title'] ?? '') . ' ' . ($recipe['cookware'] ?? '') . ' ' . ($recipe['difficulty'] ?? '') . ' ' . ($recipe['description'] ?? '') }}" data-filter-difficulty="{{ strtolower($recipe['difficulty'] ?? 'recipe') }}" class="p-5 rounded-2xl bg-[#1E293B] border border-slate-800 flex flex-col sm:flex-row gap-4 justify-between">
                <div class="flex gap-4">
                    <img src="{{ asset($recipe['image'] ?? '/images/bright_kadai.jpg') }}" alt="{{ $recipe['title'] }}" class="size-20 rounded-xl object-cover border border-slate-700 shrink-0">
                    <div>
                        <span class="text-[10px] font-bold uppercase tracking-wider text-amber-400">{{ $recipe['difficulty'] ?? 'Recipe' }}</span>
                        <h4 class="text-sm font-bold text-white mt-0.5">{{ $recipe['title'] }}</h4>
                        <p class="text-xs text-slate-400 mt-1">Cookware: {{ $recipe['cookware'] }}</p>
                        <p class="text-xs text-slate-300 mt-2">{{ $recipe['description'] }}</p>
                        <div class="text-[11px] text-slate-400 mt-2">
                            Prep: {{ $recipe['prep_time'] ?? '-' }} • Cook: {{ $recipe['cook_time'] ?? '-' }} • {{ count($recipe['steps'] ?? []) }} steps
                        </div>
                    </div>
                </div>
                <form action="{{ route('admin.recipes.delete', $recipe['id'] ?? ($idx + 1)) }}" method="POST" onsubmit="return confirm('Delete this recipe?');" class="shrink-0">
                    @csrf
                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-slate-800 hover:bg-red-600 text-xs text-red-400 hover:text-white border border-slate-700 cursor-pointer">Delete</button>
                </form>
            </div>
        @endforeach
        <div data-filter-empty class="hidden p-8 rounded-2xl bg-[#1E293B] border border-slate-800 text-center text-xs text-slate-400">No recipes match your search or category filter.</div>
    </div>
</div>
@endsection
