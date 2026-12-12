@extends('layouts.app')

@section('title', 'Warranty Registration & Certificate — ' . ($settings['site_name'] ?? 'Bright Home Appliances'))

@section('content')
<div class="px-4 md:px-10 py-6 md:py-8 max-w-4xl mx-auto">
    
    <div class="text-center max-w-2xl mx-auto mb-7">
        <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider mb-3 text-white" style="background-color: var(--primary-color);">
            🛡️ 5-Year Comprehensive Warranty Protection
        </span>
        <h1 class="text-title-lg text-[#1A1715]">REGISTER YOUR {{ strtoupper($settings['brand_name'] ?? 'BRIGHT HOME') }} COOKWARE</h1>
        <p class="font-sans text-sm md:text-base text-[#6E685F] mt-2">
            Every product manufactured by {{ $settings['site_name'] ?? 'Bright Home Appliances' }} undergoes rigorous quality checks. Register your purchase below to activate your replacement warranty and generate your official Certificate of Authenticity.
        </p>
    </div>

    @if ($registered && $certificate)
        <!-- Generated Certificate View -->
        <div class="p-8 md:p-14 rounded-3xl bg-[#FFFDF9] border-4 shadow-2xl relative overflow-hidden mb-12" style="border-color: var(--primary-color);">
            <div class="absolute inset-4 border pointer-events-none rounded-2xl" style="border-color: rgba(237, 28, 36, 0.2);"></div>

            <div class="text-center space-y-4 relative z-10">
                <div class="size-16 rounded-full text-white flex items-center justify-center mx-auto shadow-md" style="background-color: var(--primary-color);">
                    <svg class="size-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="9"/>
                        <path d="M12 7v10M7 12h10"/>
                    </svg>
                </div>
                
                <h3 class="font-khand text-4xl uppercase font-bold tracking-widest text-[#1A1715]">CERTIFICATE OF AUTHENTICITY</h3>
                <p class="font-hand text-xl" style="color: var(--primary-color);">{{ $settings['site_name'] ?? 'Bright Home Appliances' }} • Manufacturer Warranty Deed</p>
                
                <div class="my-8 py-6 border-y border-black/10 grid grid-cols-2 md:grid-cols-4 gap-6 text-left">
                    <div>
                        <span class="text-[10px] uppercase font-mono text-[#6E685F] block">Certificate Serial</span>
                        <span class="font-khand text-lg font-bold text-[#1A1715]">{{ $certificate['serial_number'] }}</span>
                    </div>
                    <div>
                        <span class="text-[10px] uppercase font-mono text-[#6E685F] block">Registered Custodian</span>
                        <span class="font-khand text-lg font-bold text-[#1A1715]">{{ $certificate['customer_name'] }}</span>
                    </div>
                    <div>
                        <span class="text-[10px] uppercase font-mono text-[#6E685F] block">Cookware Model</span>
                        <span class="font-khand text-base font-bold text-[#1A1715] leading-tight">{{ $certificate['product_name'] }}</span>
                    </div>
                    <div>
                        <span class="text-[10px] uppercase font-mono text-[#6E685F] block">Warranty Period</span>
                        <span class="font-khand text-lg font-bold text-emerald-800">5 Years</span>
                    </div>
                </div>

                <p class="text-xs text-[#6E685F] max-w-xl mx-auto leading-relaxed italic">
                    "This deed certifies that this product was engineered using certified Food-Grade Stainless Steel and precision metallurgy according to the manufacturing standards of {{ $settings['site_name'] ?? 'Bright Home Appliances' }}. It is warranted against manufacturing defects for 5 years."
                </p>

                <div class="pt-8 flex flex-col md:flex-row items-center justify-between text-xs text-[#1A1715]/70 gap-4">
                    <div class="text-left">
                        <span class="block font-bold">Issued on: {{ $certificate['issued_at'] }}</span>
                        <span>Order Reference: {{ $certificate['order_id'] }}</span>
                    </div>
                    <div class="text-center md:text-right">
                        <span class="font-hand text-2xl text-[#1A1715] block">{{ $certificate['foundry_signature'] ?? 'Quality Director Seal' }}</span>
                        <span class="text-[10px] uppercase tracking-wider font-bold" style="color: var(--primary-color);">Chief Quality Controller</span>
                    </div>
                </div>
            </div>

            <!-- Print button -->
            <div class="mt-8 text-center relative z-10 pt-4 border-t border-black/10">
                <button type="button" onclick="window.print()" class="px-6 py-2.5 text-white font-khand text-lg uppercase tracking-wider font-bold rounded-xl transition-all cursor-pointer shadow-md hover:opacity-90" style="background-color: var(--primary-color);">
                    🖨️ Print Warranty Deed
                </button>
            </div>
        </div>
    @else
        <!-- Registration Form -->
        <div class="p-8 md:p-12 rounded-3xl bg-white border border-[#1A1715]/10 shadow-xl">
            <form action="{{ route('warranty') }}" method="POST" class="space-y-6">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-xs uppercase font-khand font-bold tracking-wider text-[#1A1715] mb-2">Full Customer Name</label>
                        <input type="text" name="customer_name" required placeholder="e.g. Ramesh Patel" class="w-full px-4 py-3 rounded-xl border border-[#1A1715]/20 bg-[#F7F5EE] text-sm focus:outline-none focus:ring-1 focus:ring-red-500">
                    </div>
                    <div>
                        <label class="block text-xs uppercase font-khand font-bold tracking-wider text-[#1A1715] mb-2">Email Address</label>
                        <input type="email" name="email" required placeholder="e.g. ramesh@example.com" class="w-full px-4 py-3 rounded-xl border border-[#1A1715]/20 bg-[#F7F5EE] text-sm focus:outline-none focus:ring-1 focus:ring-red-500">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-xs uppercase font-khand font-bold tracking-wider text-[#1A1715] mb-2">Contact Phone</label>
                        <input type="tel" name="phone" required placeholder="+91 98765 43210" class="w-full px-4 py-3 rounded-xl border border-[#1A1715]/20 bg-[#F7F5EE] text-sm focus:outline-none focus:ring-1 focus:ring-red-500">
                    </div>
                    <div>
                        <label class="block text-xs uppercase font-khand font-bold tracking-wider text-[#1A1715] mb-2">Registered Product</label>
                        <select name="product_name" required class="w-full px-4 py-3 rounded-xl border border-[#1A1715]/20 bg-[#F7F5EE] text-sm focus:outline-none focus:ring-1 focus:ring-red-500">
                            <option value="Bright S.A.S Tri-Ply Deep Kadai (24cm)">Bright S.A.S Tri-Ply Deep Kadai (24cm)</option>
                            <option value="Bright Concave Dosa & Roti Tawa (4mm Heavy Gauge)">Bright Concave Dosa & Roti Tawa (4mm Heavy Gauge)</option>
                            <option value="Bright S.A.S Tri-Ply Outer Lid Pressure Cooker (5 Litre)">Bright S.A.S Tri-Ply Outer Lid Pressure Cooker (5 Litre)</option>
                            <option value="Bright Tri-Ply Hexa Honeycomb Non-Stick Fry Pan (24cm)">Bright Tri-Ply Hexa Honeycomb Non-Stick Fry Pan (24cm)</option>
                            <option value="Bright Heavy Duty Commercial Mixer Grinder (1000W)">Bright Heavy Duty Commercial Mixer Grinder (1000W)</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-xs uppercase font-khand font-bold tracking-wider text-[#1A1715] mb-2">Purchase Date</label>
                        <input type="date" name="purchase_date" value="{{ date('Y-m-d') }}" required class="w-full px-4 py-3 rounded-xl border border-[#1A1715]/20 bg-[#F7F5EE] text-sm focus:outline-none focus:ring-1 focus:ring-red-500">
                    </div>
                    <div>
                        <label class="block text-xs uppercase font-khand font-bold tracking-wider text-[#1A1715] mb-2">Invoice / Order ID</label>
                        <input type="text" name="order_id" required placeholder="e.g. BHT-84920" class="w-full px-4 py-3 rounded-xl border border-[#1A1715]/20 bg-[#F7F5EE] text-sm focus:outline-none focus:ring-1 focus:ring-red-500">
                    </div>
                </div>

                <div class="pt-4">
                    <button type="submit" class="w-full py-4 text-white font-khand text-xl uppercase tracking-wider font-bold rounded-xl transition-all cursor-pointer shadow-lg hover:opacity-90 active:scale-98" style="background-color: var(--primary-color);">
                        Activate 5-Year Warranty & Generate Certificate
                    </button>
                </div>
            </form>
        </div>
    @endif

</div>
@endsection
