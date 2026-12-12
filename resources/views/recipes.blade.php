@extends('layouts.app')

@section('title', 'Heirloom Masterclass & Recipes — LOHAR & CO.')

@section('content')
<div class="px-4 md:px-10 py-6 md:py-8 max-w-6xl mx-auto">
    
    <div class="text-center max-w-2xl mx-auto mb-8">
        <span class="font-hand text-2xl text-[#C49746] block mb-1">The kitchen masterclass</span>
        <h1 class="text-title-lg text-[#1A1715]">SLOW COOKING WISDOM</h1>
        <p class="font-sans text-xs sm:text-sm text-[#6E685F] mt-2">
            Heirloom cookware unlocks culinary dimensions that coated synthetic pans simply cannot reach. Discover the time-honored techniques perfected across generations.
        </p>
    </div>

    <!-- Recipes List -->
    <div class="space-y-8">
        @foreach ($recipes as $index => $recipe)
            <div class="p-5 md:p-7 rounded-2xl bg-white border border-[#1A1715]/10 shadow-md grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
                
                <!-- Recipe Image & Meta -->
                <div class="lg:col-span-5 relative aspect-[4/3] max-h-[300px] rounded-2xl overflow-hidden bg-[#EFECE0] border-2 border-[#1A1715] shadow-md">
                    <img src="{{ asset($recipe['image']) }}" alt="{{ $recipe['title'] }}" class="size-full object-cover">
                    <div class="absolute top-4 left-4">
                        <span class="px-3 py-1 rounded-md bg-[#1A1715] text-[#F7F5EE] font-khand text-xs uppercase tracking-wider font-bold">
                            {{ $recipe['difficulty'] }}
                        </span>
                    </div>
                    <div class="absolute bottom-4 left-4 right-4 p-3 rounded-xl bg-[#1A1715]/85 backdrop-blur-xs text-[#F7F5EE] text-xs flex justify-between">
                        <span>Prep: {{ $recipe['prep_time'] }}</span>
                        <span>Cook: {{ $recipe['cook_time'] }}</span>
                    </div>
                </div>

                <!-- Recipe Content -->
                <div class="lg:col-span-7 space-y-5">
                    <div>
                        <span class="text-xs uppercase font-khand tracking-widest text-[#C49746] font-bold block mb-1">
                            Recommended Cookware: {{ $recipe['cookware'] }}
                        </span>
                        <h2 class="font-khand text-3xl md:text-4xl font-bold uppercase text-[#1A1715] leading-tight">
                            {{ $recipe['title'] }}
                        </h2>
                        <p class="text-xs md:text-sm text-[#6E685F] mt-2 leading-relaxed">
                            {{ $recipe['description'] }}
                        </p>
                    </div>

                    <!-- Ingredients Grid -->
                    <div class="p-5 rounded-2xl bg-[#EFECE0] border border-[#1A1715]/10">
                        <h4 class="font-khand text-lg uppercase font-bold text-[#1A1715] mb-2">Key Ingredients:</h4>
                        <ul class="grid grid-cols-1 md:grid-cols-2 gap-1.5 text-xs text-[#1A1715]/80">
                            @foreach ($recipe['ingredients'] as $ing)
                                <li class="flex items-center gap-2">
                                    <span class="size-1.5 rounded-full bg-[#C49746]"></span>
                                    <span>{{ $ing }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <!-- Steps -->
                    <div>
                        <h4 class="font-khand text-lg uppercase font-bold text-[#1A1715] mb-3">Preparation Technique:</h4>
                        <ol class="space-y-2 text-xs md:text-sm text-[#6E685F]">
                            @foreach ($recipe['steps'] as $stepIdx => $step)
                                <li class="flex items-start gap-3">
                                    <span class="size-6 rounded-full bg-[#1A1715] text-[#F7F5EE] flex items-center justify-center font-khand font-bold text-xs shrink-0 mt-0.5">
                                        {{ $stepIdx + 1 }}
                                    </span>
                                    <span class="leading-relaxed">{{ $step }}</span>
                                </li>
                            @endforeach
                        </ol>
                    </div>

                    <div class="pt-2">
                        <a href="{{ route('catalog') }}?category=tawa" class="inline-flex items-center gap-2 font-khand text-lg uppercase tracking-wider font-bold text-[#1A1715] hover:text-[#C49746] transition-colors">
                            <span>Get The Recommended Cookware</span>
                            <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </a>
                    </div>
                </div>

            </div>
        @endforeach
    </div>

</div>
@endsection
