@extends('layouts.app')

@section('title', 'Warranty Registration & Certificate — ' . ($settings['brand_name'] ?? 'Bright Home Appliances'))

@section('content')
<style>
    @page {
        size: A4 portrait;
        margin: 8mm;
    }
    @media print {
        header, footer, nav, #palmo-loader, #mobile-menu-overlay, #cart-overlay, #cart-drawer, #karchi-cursor-wrapper, .no-print {
            display: none !important;
        }
        html, body, main {
            background: #FFFFFF !important;
            color: #1F2937 !important;
            margin: 0 !important;
            padding: 0 !important;
            width: 100% !important;
            height: 100% !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
        .warranty-page-wrap {
            max-width: 100% !important;
            width: 100% !important;
            padding: 0 !important;
            margin: 0 !important;
        }
        #warranty-certificate-card {
            box-shadow: none !important;
            margin: 0 !important;
            width: 100% !important;
            max-width: 100% !important;
            height: 277mm !important;
            min-height: 277mm !important;
            display: flex !important;
            flex-direction: column !important;
            background: #FFFFFF !important;
            color: #1F2937 !important;
            padding: 14px !important;
            box-sizing: border-box !important;
            page-break-inside: avoid;
            break-inside: avoid;
        }
        #warranty-certificate-card .warranty-print-inner {
            flex: 1 1 auto !important;
            display: flex !important;
            flex-direction: column !important;
            justify-content: space-between !important;
            padding: 28px 32px !important;
        }
        #warranty-certificate-card .warranty-print-row {
            display: flex !important;
            flex-direction: row !important;
            align-items: center !important;
            justify-content: space-between !important;
        }
        #warranty-certificate-card .warranty-sign-col {
            text-align: right !important;
        }
        #warranty-certificate-card .grid {
            display: grid !important;
            grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
            gap: 14px !important;
            padding-top: 20px !important;
            padding-bottom: 20px !important;
        }
        #warranty-certificate-card .warranty-span-2 {
            grid-column: span 2 / span 2 !important;
        }
        #warranty-certificate-card .warranty-record-badge {
            background-color: #FEF9C3 !important;
            color: #713F12 !important;
            border: 1px solid #CA8A04 !important;
        }
        #warranty-certificate-card .bg-\[\#F8FAFC\],
        #warranty-certificate-card .bg-\[\#FEF9E7\]\/60 {
            background: #F8FAFC !important;
            color: #1F2937 !important;
        }
        #warranty-certificate-card h2,
        #warranty-certificate-card p,
        #warranty-certificate-card strong {
            color: #1F2937 !important;
        }
        #warranty-certificate-card .grid span,
        #warranty-certificate-card .warranty-sign-col span {
            color: #1F2937 !important;
        }
    }
</style>

<div class="warranty-page-wrap w-full max-w-4xl mx-auto px-4 sm:px-6 md:px-8 py-6 md:py-10">

    <div class="no-print text-center max-w-2xl mx-auto mb-8">
        <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider mb-3 bg-[#FEF9C3] text-[#854D0E] border border-[#FACC15]/60">
            🛡️ {{ $settings['warranty_years'] ?? 5 }}-Year Comprehensive Warranty Protection
        </span>
        <h1 class="text-title-lg text-[#1F2937]">Register Your {{ $settings['brand_name'] ?? 'Bright Home' }} Cookware</h1>
        <p class="text-sm md:text-base text-[#52525B] mt-2 leading-relaxed">
            Every product manufactured by {{ $settings['brand_name'] ?? 'Bright Home Appliances' }} undergoes stringent metallurgical checks. Register your purchase below to activate your replacement warranty and generate your official Certificate of Authenticity.
        </p>
    </div>

    @if ($registered && $certificate)
        <!-- Official Certificate of Authenticity View -->
        <div id="warranty-certificate-card" class="relative rounded-2xl bg-white border-2 border-[#C4A16A] shadow-xl overflow-hidden mb-10 p-4 sm:p-6">
            <!-- Subtle Inner Gold/Slate Frame -->
            <div class="warranty-print-inner rounded-xl border border-[#252525]/15 p-6 sm:p-8 relative overflow-hidden">

                <!-- Certificate Top Header: Brand Logo + Official Warranty Seal -->
                <div class="warranty-print-row flex flex-col sm:flex-row items-center justify-between gap-4 pb-5 border-b border-[#252525]/10">
                    <div class="flex items-center gap-3">
                        <img src="{{ asset($settings['logo_url'] ?? '/images/bright_logo.png') }}" alt="{{ $settings['brand_name'] ?? 'Bright Home Appliances' }}" class="h-10 w-auto object-contain bg-white p-1 rounded-lg">
                        <div class="text-left">
                            <span class="text-xs font-bold uppercase tracking-widest text-[#CA8A04] block">Manufacturer Warranty Deed</span>
                            <span class="text-sm font-bold text-[#1F2937]">{{ $settings['brand_name'] ?? 'Bright Home Appliances' }}</span>
                        </div>
                    </div>

                    <div class="flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-emerald-50 border border-emerald-300 text-emerald-800 text-xs font-bold uppercase tracking-wider shrink-0">
                        <svg class="size-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>{{ !empty($settings['isi_number']) ? 'ISI (' . $settings['isi_number'] . ') Verified' : 'ISI Quality Verified' }}</span>
                    </div>
                </div>

                <!-- Main Certificate Title -->
                <div class="text-center py-4 sm:py-5 space-y-1.5">
                    <span class="warranty-record-badge inline-block px-3.5 py-1 rounded-full bg-[#FEF9C3] border border-[#CA8A04]/50 text-[#713F12] text-[11px] font-bold uppercase tracking-widest">
                        Official Registration Record
                    </span>
                    <h2 class="text-title-lg sm:text-3xl font-extrabold tracking-tight text-[#1F2937] uppercase">
                        Certificate of Authenticity
                    </h2>
                    <p class="text-xs sm:text-sm text-[#52525B] max-w-xl mx-auto">
                        Issued to verify authentic manufacturing quality and active replacement warranty coverage.
                    </p>
                </div>

                <!-- Structured Metadata Grid -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3.5 py-5 border-y border-[#252525]/10">
                    <div class="p-3.5 rounded-xl bg-[#F8FAFC] border border-[#252525]/10">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-[#686868] block">Certificate Serial</span>
                        <span class="font-mono text-sm font-extrabold text-[#1F2937] mt-1 block tracking-wide whitespace-nowrap">{{ $certificate['serial_number'] }}</span>
                    </div>
                    <div class="p-3.5 rounded-xl bg-[#F8FAFC] border border-[#252525]/10">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-[#686868] block">Registered Owner</span>
                        <span class="text-sm font-bold text-[#1F2937] mt-1 block">{{ $certificate['customer_name'] }}</span>
                        @if(!empty($certificate['phone']))
                            <span class="text-[11px] text-[#52525B] block">{{ $certificate['phone'] }}</span>
                        @endif
                    </div>
                    <div class="p-3.5 rounded-xl bg-[#F8FAFC] border border-[#252525]/10">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-[#686868] block">Warranty Coverage</span>
                        <span class="text-sm font-extrabold text-emerald-700 mt-1 block">{{ $certificate['warranty_period'] ?? '5 Years' }} Replacement</span>
                        @if(!empty($certificate['valid_until']))
                            <span class="text-[11px] text-[#52525B] block">Valid Until: {{ $certificate['valid_until'] }}</span>
                        @endif
                    </div>
                    <div class="warranty-span-2 p-3.5 rounded-xl bg-[#F8FAFC] border border-[#252525]/10 sm:col-span-2">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-[#686868] block">Registered Product Model</span>
                        <span class="text-sm font-bold text-[#1F2937] mt-1 block leading-snug">{{ $certificate['product_name'] }}</span>
                    </div>
                    <div class="p-3.5 rounded-xl bg-[#F8FAFC] border border-[#252525]/10">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-[#686868] block">Invoice / Order Reference</span>
                        <span class="font-mono text-sm font-bold text-[#1F2937] mt-1 block break-all">{{ $certificate['order_id'] }}</span>
                        @if(!empty($certificate['purchase_date']))
                            <span class="text-[11px] text-[#52525B] block">Purchased: {{ $certificate['purchase_date'] }}</span>
                        @endif
                    </div>
                </div>

                <!-- Certification Statement -->
                <div class="my-6 p-4 sm:p-5 rounded-xl bg-[#FEF9E7]/60 border border-[#FACC15]/40 text-center">
                    <p class="text-xs sm:text-sm text-[#374151] max-w-2xl mx-auto leading-relaxed">
                        "This certificate confirms that the product listed above was crafted using verified food-grade materials and precision metallurgy conforming to {{ $settings['brand_name'] ?? 'Bright Home Appliances' }} quality standards, and is covered against manufacturing defects for {{ $certificate['warranty_period'] ?? '5 Years' }} from the date of purchase."
                    </p>
                </div>

                <!-- Bottom Metadata & Signatory -->
                <div class="warranty-print-row pt-4 flex flex-col sm:flex-row items-start sm:items-end justify-between gap-6 border-t border-[#252525]/10 text-xs">
                    <div class="space-y-1 text-[#52525B]">
                        <p><strong class="text-[#1F2937]">Issued On:</strong> {{ $certificate['issued_at'] }}</p>
                        @if(!empty($certificate['email']))
                            <p><strong class="text-[#1F2937]">Registered Email:</strong> {{ $certificate['email'] }}</p>
                        @endif
                        <p class="text-[11px]">Customer Support: {{ $settings['phone'] ?? '+91 9322233356' }} • {{ $settings['email'] ?? 'marketing.brighthomeappliances@gmail.com' }}</p>
                    </div>

                    <div class="warranty-sign-col sm:text-right shrink-0">
                        <div class="inline-block border-b border-[#252525]/30 pb-1 mb-1">
                            <span class="font-heading text-base font-bold text-[#1F2937] tracking-wide">Bright Quality Control</span>
                        </div>
                        <span class="block text-xs font-semibold text-[#1F2937]">Quality Assurance Officer</span>
                        <span class="block text-[10px] font-bold uppercase tracking-wider text-[#E4000F]">{{ $settings['brand_name'] ?? 'Bright Home Appliances' }}</span>
                    </div>
                </div>
            </div>

            <!-- Action Buttons (Hidden in Print) -->
            <div class="no-print mt-6 flex flex-wrap items-center justify-center gap-3">
                <button type="button" onclick="window.print()" class="px-6 py-2.5 bg-[#E4000F] hover:bg-red-700 text-white font-heading text-sm uppercase tracking-wider font-bold rounded-xl transition-all cursor-pointer shadow-md flex items-center gap-2">
                    <span>🖨️ Print / Save PDF Certificate</span>
                </button>
                <a href="{{ route('warranty') }}" class="px-5 py-2.5 bg-[#F8FAFC] hover:bg-[#E8E3DA] text-[#1F2937] font-heading text-sm uppercase tracking-wider font-semibold rounded-xl border border-[#252525]/15 transition-colors">
                    Register Another Product
                </a>
                <a href="{{ route('buyer.account', ['tab' => 'warranties']) }}" class="px-5 py-2.5 bg-[#FEF9C3] hover:bg-[#FACC15] text-[#713F12] font-heading text-sm uppercase tracking-wider font-bold rounded-xl border border-[#CA8A04]/40 transition-colors">
                    My Account &amp; Warranties →
                </a>
            </div>
        </div>
    @else
        <!-- Registration Form Card -->
        <div class="p-6 sm:p-8 md:p-10 rounded-2xl bg-white border border-[#252525]/10 shadow-lg space-y-6">
            @if ($errors->any())
                <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs space-y-1">
                    <strong class="font-bold uppercase tracking-wider block">Please check the following details:</strong>
                    <ul class="list-disc pl-4 space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('warranty') }}" method="POST" class="space-y-5">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-xs uppercase font-heading font-bold tracking-wider text-[#1F2937] mb-1.5">Full Customer Name *</label>
                        <input type="text" name="customer_name" value="{{ old('customer_name', trim(($buyer['first_name'] ?? '') . ' ' . ($buyer['last_name'] ?? ''))) }}" required placeholder="e.g. Ramesh Patel" class="w-full px-4 py-2.5 rounded-xl border border-[#252525]/20 bg-[#F8FAFC] text-sm text-[#1F2937] focus:outline-none focus:ring-2 focus:ring-[#E4000F] focus:bg-white">
                    </div>
                    <div>
                        <label class="block text-xs uppercase font-heading font-bold tracking-wider text-[#1F2937] mb-1.5">Email Address *</label>
                        <input type="email" name="email" value="{{ old('email', $buyer['email'] ?? '') }}" required placeholder="e.g. ramesh@example.com" class="w-full px-4 py-2.5 rounded-xl border border-[#252525]/20 bg-[#F8FAFC] text-sm text-[#1F2937] focus:outline-none focus:ring-2 focus:ring-[#E4000F] focus:bg-white">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-xs uppercase font-heading font-bold tracking-wider text-[#1F2937] mb-1.5">Contact Phone *</label>
                        <input type="tel" name="phone" value="{{ old('phone', $buyer['phone'] ?? '') }}" required placeholder="+91 98765 43210" class="w-full px-4 py-2.5 rounded-xl border border-[#252525]/20 bg-[#F8FAFC] text-sm text-[#1F2937] focus:outline-none focus:ring-2 focus:ring-[#E4000F] focus:bg-white">
                    </div>
                    <div>
                        <label class="block text-xs uppercase font-heading font-bold tracking-wider text-[#1F2937] mb-1.5">Registered Product Model *</label>
                        <select name="product_name" required class="w-full px-4 py-2.5 rounded-xl border border-[#252525]/20 bg-[#F8FAFC] text-sm text-[#1F2937] focus:outline-none focus:ring-2 focus:ring-[#E4000F] focus:bg-white">
                            @foreach(($products ?? []) as $prodItem)
                                @php
                                    $optLabel = ($prodItem['name'] ?? 'Bright Cookware') . (!empty($prodItem['series']) ? ' — ' . $prodItem['series'] : '');
                                @endphp
                                <option value="{{ $optLabel }}" {{ old('product_name') === $optLabel ? 'selected' : '' }}>{{ $optLabel }}</option>
                            @endforeach
                            @if(empty($products))
                                <option value="Bright Hexa-Grid Honeycomb Fry Pan (24cm)">Bright Hexa-Grid Honeycomb Fry Pan (24cm)</option>
                                <option value="Bright Tri-Ply Deep Kadai">Bright Tri-Ply Deep Kadai</option>
                            @endif
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-xs uppercase font-heading font-bold tracking-wider text-[#1F2937] mb-1.5">Purchase Date *</label>
                        <input type="date" name="purchase_date" value="{{ old('purchase_date', date('Y-m-d')) }}" required class="w-full px-4 py-2.5 rounded-xl border border-[#252525]/20 bg-[#F8FAFC] text-sm text-[#1F2937] focus:outline-none focus:ring-2 focus:ring-[#E4000F] focus:bg-white">
                    </div>
                    <div>
                        <label class="block text-xs uppercase font-heading font-bold tracking-wider text-[#1F2937] mb-1.5">Invoice / Order ID *</label>
                        <input type="text" name="order_id" value="{{ old('order_id') }}" required placeholder="e.g. BRIGHT-84920" class="w-full px-4 py-2.5 rounded-xl border border-[#252525]/20 bg-[#F8FAFC] text-sm text-[#1F2937] focus:outline-none focus:ring-2 focus:ring-[#E4000F] focus:bg-white">
                    </div>
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full py-3.5 bg-[#E4000F] hover:bg-red-700 text-white font-heading text-base uppercase tracking-wider font-bold rounded-xl transition-all cursor-pointer shadow-md active:scale-99">
                        Activate {{ $settings['warranty_years'] ?? 5 }}-Year Warranty &amp; Generate Certificate
                    </button>
                </div>
            </form>
        </div>
    @endif

</div>
@endsection
