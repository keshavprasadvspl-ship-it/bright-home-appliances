@extends('layouts.app')

@section('title', 'Bulk Orders & Institutional Inquiries — ' . ($settings['brand_name'] ?? 'Bright Home Appliances'))
@section('meta_desc', 'Special wholesale pricing and custom corporate branding on Bright Home Appliances S.A.S Tri-Ply Cookware, Pressure Cookers, and Kitchen Sets.')

@section('content')
<div class="w-full max-w-[1600px] mx-auto px-3 sm:px-4 md:px-5 py-4 md:py-6">
    
    <!-- Breadcrumb -->
    <nav class="flex items-center gap-2 text-xs text-slate-500 uppercase font-heading tracking-wider mb-4">
        <a href="{{ route('home') }}" class="hover:text-[#ED1C24]">Home</a>
        <span>/</span>
        <span class="text-slate-900 font-bold">Bulk Orders & Institutional Supply</span>
    </nav>

    <!-- Header Banner -->
    <div class="relative rounded-2xl overflow-hidden bg-[#1A1715] text-white p-6 md:p-9 mb-6 border border-white/10 shadow-xl">
        <div class="relative z-10 max-w-3xl space-y-2.5">
            <span class="px-3 py-0.5 rounded-full text-[11px] font-bold uppercase tracking-widest bg-[#ED1C24] text-white inline-block">
                Direct From Manufacturer
            </span>
            <h1 class="font-heading text-2xl md:text-3xl font-extrabold uppercase tracking-tight text-white leading-tight">
                Wholesale, Corporate Gifting & Institutional Bulk Supply
            </h1>
            <p class="text-slate-300 text-sm md:text-base leading-relaxed font-light">
                Equip your commercial kitchen, hotel chain, restaurant group, or delight employees & clients with authentic Bright Home Appliances S.A.S Tri-Ply cookware gift sets. Benefit from direct factory wholesale pricing and tailored logo embossing.
            </p>
        </div>
        <div class="absolute -right-20 -bottom-20 w-96 h-96 bg-red-600/10 rounded-full blur-3xl pointer-events-none"></div>
    </div>

    @if(session('success'))
        <div class="mb-8 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-semibold flex items-center gap-3">
            <span class="size-6 rounded-full bg-emerald-500 text-white flex items-center justify-center shrink-0">✓</span>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        
        <!-- Advantages for Bulk Buyers -->
        <div class="lg:col-span-5 space-y-6">
            <div class="p-6 md:p-8 rounded-3xl bg-white border border-slate-200 shadow-md space-y-5">
                <h2 class="font-heading text-2xl uppercase font-bold text-slate-900 border-b border-slate-100 pb-3">Why Partner With Bright?</h2>
                
                <div class="space-y-4 text-xs sm:text-sm">
                    <div class="flex items-start gap-3">
                        <span class="size-6 rounded-full bg-red-100 text-[#ED1C24] font-bold flex items-center justify-center shrink-0 mt-0.5">✓</span>
                        <div>
                            <strong class="text-slate-900 block font-heading text-base">Direct Factory Quotation</strong>
                            <span class="text-slate-600">Zero middlemen or broker markups. Transparent tier-based volume discounts directly from Mumbai manufacturing hub.</span>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <span class="size-6 rounded-full bg-red-100 text-[#ED1C24] font-bold flex items-center justify-center shrink-0 mt-0.5">✓</span>
                        <div>
                            <strong class="text-slate-900 block font-heading text-base">Custom Corporate Gifting & Packaging</strong>
                            <span class="text-slate-600">Laser-engraved company logos on handles or vessel bottoms, tailored festive packaging sleeves for Diwali & Annual Galas.</span>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <span class="size-6 rounded-full bg-red-100 text-[#ED1C24] font-bold flex items-center justify-center shrink-0 mt-0.5">✓</span>
                        <div>
                            <strong class="text-slate-900 block font-heading text-base">Commercial Culinary Durability</strong>
                            <span class="text-slate-600">Food-grade SS 304 and bonded 3-ply structures specifically built to endure continuous high-heat restaurant stove use.</span>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <span class="size-6 rounded-full bg-red-100 text-[#ED1C24] font-bold flex items-center justify-center shrink-0 mt-0.5">✓</span>
                        <div>
                            <strong class="text-slate-900 block font-heading text-base">Pan-India Freight Logistics</strong>
                            <span class="text-slate-600">Doorstep insured shipping to warehouses, regional distribution centres, and multi-location corporate offices.</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="p-6 rounded-3xl bg-slate-900 text-white space-y-3">
                <span class="text-xs font-mono uppercase tracking-widest text-[#FFB900]">Direct Procurement Desk</span>
                <p class="text-sm font-semibold text-white">Prefer to talk directly with our Head of Institutional Sales?</p>
                <p class="text-xs text-slate-300">Call: <a href="tel:{{ $settings['phone'] ?? '+919322233356' }}" class="text-[#FFB900] font-bold underline">{{ $settings['phone'] ?? '+91 9322233356' }}</a></p>
                <p class="text-xs text-slate-300">Email: <a href="mailto:{{ $settings['email'] ?? 'marketing.brighthomeappliances@gmail.com' }}" class="text-[#FFB900] underline">{{ $settings['email'] ?? 'marketing.brighthomeappliances@gmail.com' }}</a></p>
            </div>
        </div>

        <!-- Bulk Order Request Form -->
        <div class="lg:col-span-7">
            <div class="p-6 md:p-8 rounded-3xl bg-white border border-slate-200 shadow-xl space-y-6">
                <div>
                    <h2 class="font-heading text-2xl uppercase font-bold text-slate-900">Request Bulk Quotation</h2>
                    <p class="text-xs text-slate-500 mt-1">Specify your estimated quantity, product interests, and required timeline below.</p>
                </div>

                <form action="{{ route('bulk.order.submit') }}" method="POST" class="space-y-4">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Company / Organization *</label>
                            <input type="text" name="company" required placeholder="e.g. Taj Hotels / ABC Technologies" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-red-500 outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Contact Person Name *</label>
                            <input type="text" name="name" required placeholder="e.g. Vikram Mehta" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-red-500 outline-none">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Phone Number *</label>
                            <input type="tel" name="phone" required placeholder="e.g. +91 98765 43210" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-red-500 outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Official Work Email *</label>
                            <input type="email" name="email" required placeholder="e.g. purchase@company.com" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-red-500 outline-none">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Product Series of Interest *</label>
                            <select name="product_interest" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-red-500 outline-none bg-white">
                                <option value="S.A.S Tri-Ply Cookware (Kadai / Fry Pan)">S.A.S Tri-Ply Cookware (Kadai / Fry Pan)</option>
                                <option value="Induction Dosa & Roti Tawas">Induction Dosa & Roti Tawas</option>
                                <option value="Pressure Cookers (Marvel & Popular)">Pressure Cookers (Marvel & Popular)</option>
                                <option value="Commercial Mixer Grinders">Commercial Mixer Grinders</option>
                                <option value="3-Piece Festive Gift Sets">3-Piece Festive Gift Sets</option>
                                <option value="Custom Combo Mix">Custom Combo Mix</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Estimated Order Quantity *</label>
                            <select name="quantity" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-red-500 outline-none bg-white">
                                <option value="25 - 50 Units">25 - 50 Units</option>
                                <option value="50 - 100 Units">50 - 100 Units</option>
                                <option value="100 - 500 Units">100 - 500 Units</option>
                                <option value="500 - 2000 Units">500 - 2000 Units</option>
                                <option value="2000+ Units (Enterprise / Tender)">2000+ Units (Enterprise / Tender)</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Delivery City & State</label>
                        <input type="text" name="city" placeholder="e.g. Ahmedabad, Gujarat" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-red-500 outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Additional Requirements or Customization Notes</label>
                        <textarea name="notes" rows="4" placeholder="Any specific requirements regarding custom engraving, GST billing, or delivery deadline..." class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-red-500 outline-none"></textarea>
                    </div>

                    <button type="submit" class="w-full sm:w-auto px-8 py-3.5 bg-[#ED1C24] hover:bg-red-700 text-white font-heading font-bold uppercase tracking-wider text-sm rounded-xl transition-all shadow-lg active:scale-98">
                        Submit Bulk Inquiry
                    </button>
                </form>
            </div>
        </div>

    </div>

</div>
@endsection
