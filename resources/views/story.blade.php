@extends('layouts.app')

@section('title', 'The Foundry Story — Heritage Sand-Casting & Metalcraft')

@section('content')
<div class="px-4 md:px-10 py-6 md:py-8 max-w-5xl mx-auto">
    
    <!-- Hero Header -->
    <div class="text-center max-w-2xl mx-auto mb-8">
        <span class="font-hand text-3xl text-[#C49746] block mb-2">Rooted in fire and earth</span>
        <h1 class="text-title-lg text-[#1A1715]">THE LOHAR HERITAGE</h1>
        <p class="font-sans text-base md:text-lg text-[#6E685F] mt-4 leading-relaxed font-light">
            Before modern factories began coating flimsy pans with synthetic chemicals, generation after generation of Indian families cooked in heavy cast iron and hand-beaten brass. We are bringing that sacred metalcraft back to the modern kitchen.
        </p>
    </div>

    <!-- Workshop Hero Image -->
    <div class="rounded-3xl overflow-hidden border-4 border-[#1A1715] shadow-2xl mb-16">
        <img src="{{ asset('images/artisan_workshop.jpg') }}" alt="Our foundry masters crafting iron tawas" class="w-full h-auto object-cover">
    </div>

    <!-- Manifesto & Pillars -->
    <div class="space-y-16">
        
        <div class="grid grid-cols-1 md:grid-cols-12 gap-8 items-center">
            <div class="md:col-span-5">
                <span class="font-khand text-xl font-bold uppercase tracking-widest text-[#C49746]">Pillar I</span>
                <h2 class="font-khand text-4xl uppercase font-bold text-[#1A1715] mt-1">Virgin Grey Iron & River Sand Moulds</h2>
            </div>
            <div class="md:col-span-7 text-sm md:text-base text-[#6E685F] leading-relaxed space-y-3">
                <p>
                    Every Lohar & Co. tawa begins as raw virgin pig iron, melted at 1,450°C and poured into single-use river sand moulds. Unlike modern mass-produced stamped cookware, sand casting gives the iron its characteristic micro-roughness.
                </p>
                <p>
                    These microscopic pores are the secret to legendary seasoning: they trap oil molecules during cooking, creating a natural polymer glaze that is 100% non-stick and completely chemical-free.
                </p>
            </div>
        </div>

        <div class="border-t border-[#1A1715]/10 pt-12 grid grid-cols-1 md:grid-cols-12 gap-8 items-center">
            <div class="md:col-span-5">
                <span class="font-khand text-xl font-bold uppercase tracking-widest text-[#C49746]">Pillar II</span>
                <h2 class="font-khand text-4xl uppercase font-bold text-[#1A1715] mt-1">Triple Cured in Wood-Fired Kilns</h2>
            </div>
            <div class="md:col-span-7 text-sm md:text-base text-[#6E685F] leading-relaxed space-y-3">
                <p>
                    Most commercial cast iron pans come unseasoned or coated in cheap petroleum-based wax. We refuse shortcuts.
                </p>
                <p>
                    Every tawa is hand-rubbed with cold-pressed gingelly (sesame) and mustard oil, then baked in wood-fired ovens at 450°C. We repeat this three times until the pan achieves its deep, obsidian-black patina, ready to cook out of the box.
                </p>
            </div>
        </div>

        <div class="border-t border-[#1A1715]/10 pt-12 grid grid-cols-1 md:grid-cols-12 gap-8 items-center">
            <div class="md:col-span-5">
                <span class="font-khand text-xl font-bold uppercase tracking-widest text-[#C49746]">Pillar III</span>
                <h2 class="font-khand text-4xl uppercase font-bold text-[#1A1715] mt-1">The 100-Year Promise</h2>
            </div>
            <div class="md:col-span-7 text-sm md:text-base text-[#6E685F] leading-relaxed space-y-3">
                <p>
                    Cookware was never meant to be disposable. A pan should not end up in a landfill after 18 months because its teflon peeled off.
                </p>
                <p>
                    When you invest in a Lohar & Co. tawa or kadhai, you are buying an heirloom. With basic care and love, this cookware will be used by your children, your grandchildren, and generations yet to come.
                </p>
            </div>
        </div>

    </div>

    <!-- Foundry CTA -->
    <div class="mt-20 p-12 rounded-3xl bg-[#EFECE0] border border-[#1A1715]/10 text-center space-y-4">
        <h3 class="font-khand text-3xl uppercase font-bold text-[#1A1715]">Experience The Difference In Your Kitchen</h3>
        <p class="text-sm text-[#6E685F] max-w-lg mx-auto">Hand-poured in limited batches each month. Browse our available foundry allocations.</p>
        <div class="pt-2">
            <a href="{{ route('catalog') }}" class="btn-hand-drawn text-lg">
                <span>View Current Castings</span>
                <svg class="border-path" viewBox="0 0 200 60" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M10 50 C 40 55, 160 55, 190 48 C 198 42, 198 18, 190 12 C 160 6, 40 6, 10 12 C 2 18, 2 42, 10 50 Z"/>
                </svg>
            </a>
        </div>
    </div>

</div>
@endsection
