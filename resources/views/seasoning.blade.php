@extends('layouts.app')

@section('title', 'The Art of Seasoning — Cast Iron & Cookware Care Guide')

@section('content')
<div class="px-4 md:px-10 py-6 md:py-8 max-w-5xl mx-auto">
    
    <div class="text-center max-w-2xl mx-auto mb-8">
        <span class="font-hand text-3xl text-[#C49746] block mb-2">Living cookware care</span>
        <h1 class="text-title-lg text-[#1A1715]">THE ART OF THE PATINA</h1>
        <p class="font-sans text-base md:text-lg text-[#6E685F] mt-3">
            Cast iron is not a passive tool — it is a living surface. Every time you cook with fat and heat, you are actively strengthening the natural non-stick glaze.
        </p>
    </div>

    <!-- The 4-Step Daily Ritual -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-20">
        <!-- Step 1 -->
        <div class="p-6 rounded-3xl bg-white border border-[#1A1715]/10 shadow-sm space-y-3">
            <div class="size-12 rounded-xl bg-[#1A1715] text-[#C49746] flex items-center justify-center font-khand font-bold text-2xl">
                01
            </div>
            <h3 class="font-khand text-2xl uppercase font-bold text-[#1A1715]">Gentle Wash</h3>
            <p class="text-xs text-[#6E685F] leading-relaxed">
                Rinse with warm water and a natural coconut fibre coir or soft sponge. Never use harsh metal wire scrubbers or soak in water overnight.
            </p>
        </div>

        <!-- Step 2 -->
        <div class="p-6 rounded-3xl bg-white border border-[#1A1715]/10 shadow-sm space-y-3">
            <div class="size-12 rounded-xl bg-[#1A1715] text-[#C49746] flex items-center justify-center font-khand font-bold text-2xl">
                02
            </div>
            <h3 class="font-khand text-2xl uppercase font-bold text-[#1A1715]">Heat & Dry</h3>
            <p class="text-xs text-[#6E685F] leading-relaxed">
                Towel dry immediately, then place on medium gas flame for 1-2 minutes until all residual moisture evaporates completely.
            </p>
        </div>

        <!-- Step 3 -->
        <div class="p-6 rounded-3xl bg-white border border-[#1A1715]/10 shadow-sm space-y-3">
            <div class="size-12 rounded-xl bg-[#1A1715] text-[#C49746] flex items-center justify-center font-khand font-bold text-2xl">
                03
            </div>
            <h3 class="font-khand text-2xl uppercase font-bold text-[#1A1715]">Oil Polish</h3>
            <p class="text-xs text-[#6E685F] leading-relaxed">
                Add 3-4 drops of cold-pressed gingelly (til), mustard, or groundnut oil. Use a cotton cloth to rub it thinly all over the cooking surface.
            </p>
        </div>

        <!-- Step 4 -->
        <div class="p-6 rounded-3xl bg-white border border-[#1A1715]/10 shadow-sm space-y-3">
            <div class="size-12 rounded-xl bg-[#1A1715] text-[#C49746] flex items-center justify-center font-khand font-bold text-2xl">
                04
            </div>
            <h3 class="font-khand text-2xl uppercase font-bold text-[#1A1715]">Smoke & Store</h3>
            <p class="text-xs text-[#6E685F] leading-relaxed">
                Heat until a faint wisp of smoke appears, then turn off flame and let it cool. Your tawa is now protected and ready for tomorrow's feast.
            </p>
        </div>
    </div>

    <!-- Frequently Asked Questions -->
    <div id="faq" class="space-y-6 max-w-3xl mx-auto">
        <h2 class="text-title-md text-[#1A1715] text-center mb-8">FREQUENTLY ASKED QUESTIONS</h2>

        <div class="p-6 rounded-2xl bg-[#EFECE0] border border-[#1A1715]/10 space-y-2">
            <h4 class="font-khand text-xl uppercase font-bold text-[#1A1715]">Can I wash my cast iron tawa with dish soap?</h4>
            <p class="text-xs md:text-sm text-[#6E685F] leading-relaxed">
                Yes, mild gentle dish soap will not hurt a well-polymerized seasoning. Modern dish soaps are gentle detergents, unlike antique lye soaps. However, warm water and a natural brush are usually all you need.
            </p>
        </div>

        <div class="p-6 rounded-2xl bg-[#EFECE0] border border-[#1A1715]/10 space-y-2">
            <h4 class="font-khand text-xl uppercase font-bold text-[#1A1715]">Can I cook acidic foods like tomato or tamarind in it?</h4>
            <p class="text-xs md:text-sm text-[#6E685F] leading-relaxed">
                Once your cast iron has developed a thick seasoning (after 1-2 months of regular use), brief tomato cooking is completely safe. For long-simmered acidic curries, we recommend our <strong>Tri-Ply Stainless Steel Kadhai</strong> or <strong>Tin-Lined Brass Patila</strong>.
            </p>
        </div>

        <div class="p-6 rounded-2xl bg-[#EFECE0] border border-[#1A1715]/10 space-y-2">
            <h4 class="font-khand text-xl uppercase font-bold text-[#1A1715]">Can I use metal turners and spatulas?</h4>
            <p class="text-xs md:text-sm text-[#6E685F] leading-relaxed">
                Absolutely! Unlike chemical teflon that flakes when touched by metal, seasoned cast iron actually loves flat-edged metal turners. They help scrape off carbon residue and smooth the iron patina over time.
            </p>
        </div>
    </div>

</div>
@endsection
