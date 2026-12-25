@extends('layouts.app')

@section('title', 'Secure Checkout — ' . ($settings['brand_name'] ?? 'Bright Home Appliances'))

@section('content')
<div class="px-4 md:px-10 py-6 md:py-8 max-w-6xl mx-auto">
    
    <div class="mb-5">
        <span class="font-hand text-xl text-[#ED1C24] block">Direct From Manufacturer</span>
        <h1 class="text-title-lg text-[#1A1715]">SECURE CHECKOUT</h1>
    </div>

    @if(session('error'))
        <div class="mb-5 p-3.5 rounded-xl bg-red-50 border border-red-200 text-red-700 text-xs font-semibold">
            {{ session('error') }}
        </div>
    @endif

    <form action="{{ route('checkout.process') }}" method="POST" class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        @csrf
        
        <!-- Left: Shipping & Dynamic Payment Gateways -->
        <div class="lg:col-span-7 space-y-6">
            
            <!-- Contact & Shipping Address -->
            <div class="p-6 rounded-2xl bg-white border border-[#1A1715]/10 shadow-sm space-y-4">
                <h3 class="font-khand text-xl uppercase font-bold text-[#1A1715]">1. Delivery Details</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3.5">
                    <div>
                        <label class="block text-xs uppercase font-khand font-bold tracking-wider text-[#1A1715] mb-1">First Name</label>
                        <input type="text" name="first_name" required value="{{ old('first_name', $buyer['first_name'] ?? 'Anand') }}" placeholder="Enter first name" class="w-full px-3.5 py-2 rounded-xl border border-[#1A1715]/20 bg-[#F8F8F4] text-sm focus:outline-none focus:ring-2 focus:ring-[#ED1C24]">
                    </div>
                    <div>
                        <label class="block text-xs uppercase font-khand font-bold tracking-wider text-[#1A1715] mb-1">Last Name</label>
                        <input type="text" name="last_name" required value="{{ old('last_name', $buyer['last_name'] ?? 'Deshmukh') }}" placeholder="Enter last name" class="w-full px-3.5 py-2 rounded-xl border border-[#1A1715]/20 bg-[#F8F8F4] text-sm focus:outline-none focus:ring-2 focus:ring-[#ED1C24]">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-3.5">
                    <div>
                        <label class="block text-xs uppercase font-khand font-bold tracking-wider text-[#1A1715] mb-1">Email for Tracking</label>
                        <input type="email" name="email" required value="{{ old('email', $buyer['email'] ?? 'anand@example.com') }}" placeholder="you@example.com" class="w-full px-3.5 py-2 rounded-xl border border-[#1A1715]/20 bg-[#F8F8F4] text-sm focus:outline-none focus:ring-2 focus:ring-[#ED1C24]">
                    </div>
                    <div>
                        <label class="block text-xs uppercase font-khand font-bold tracking-wider text-[#1A1715] mb-1">Phone (for courier SMS)</label>
                        <input type="tel" name="phone" required value="{{ old('phone', $buyer['phone'] ?? '+91 98200 12345') }}" placeholder="+91 98XXXXXXXX" class="w-full px-3.5 py-2 rounded-xl border border-[#1A1715]/20 bg-[#F8F8F4] text-sm focus:outline-none focus:ring-2 focus:ring-[#ED1C24]">
                    </div>
                </div>

                <div>
                    <label class="block text-xs uppercase font-khand font-bold tracking-wider text-[#1A1715] mb-1">Street Address &amp; Landmark</label>
                    <input type="text" name="address" required value="{{ old('address', $buyer['address'] ?? 'Flat 402, Heritage Residency, 12th Main Road') }}" placeholder="House no., street, landmark" class="w-full px-3.5 py-2 rounded-xl border border-[#1A1715]/20 bg-[#F8F8F4] text-sm focus:outline-none focus:ring-2 focus:ring-[#ED1C24]">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-3.5">
                    <div>
                        <label class="block text-xs uppercase font-khand font-bold tracking-wider text-[#1A1715] mb-1">City</label>
                        <input type="text" name="city" required value="{{ old('city', $buyer['city'] ?? 'Mumbai') }}" placeholder="City" class="w-full px-3.5 py-2 rounded-xl border border-[#1A1715]/20 bg-[#F8F8F4] text-sm focus:outline-none focus:ring-2 focus:ring-[#ED1C24]">
                    </div>
                    <div>
                        <label class="block text-xs uppercase font-khand font-bold tracking-wider text-[#1A1715] mb-1">State</label>
                        <input type="text" name="state" required value="{{ old('state', $buyer['state'] ?? 'Maharashtra') }}" placeholder="State" class="w-full px-3.5 py-2 rounded-xl border border-[#1A1715]/20 bg-[#F8F8F4] text-sm focus:outline-none focus:ring-2 focus:ring-[#ED1C24]">
                    </div>
                    <div>
                        <label class="block text-xs uppercase font-khand font-bold tracking-wider text-[#1A1715] mb-1">PIN Code</label>
                        <input type="text" name="pincode" required value="{{ old('pincode', $buyer['pincode'] ?? '400104') }}" placeholder="400104" class="w-full px-3.5 py-2 rounded-xl border border-[#1A1715]/20 bg-[#F8F8F4] text-sm focus:outline-none focus:ring-2 focus:ring-[#ED1C24]">
                    </div>
                </div>
            </div>

            <!-- Dynamic Enabled Payment Gateways -->
            <div class="p-6 rounded-2xl bg-white border border-[#1A1715]/10 shadow-sm space-y-3.5">
                <div class="flex items-center justify-between">
                    <h3 class="font-khand text-xl uppercase font-bold text-[#1A1715]">2. Payment Gateway</h3>
                    <span class="text-[11px] font-semibold text-emerald-700">256-Bit Encrypted</span>
                </div>
                
                <div class="space-y-2.5">
                    @php
                        $hasDefault = collect($gateways)->contains(fn ($g) => !empty($g['is_default']));
                    @endphp
                    @foreach($gateways as $idx => $gw)
                        @php
                            $isChecked = !empty($gw['is_default']) || (!$hasDefault && $loop->first);
                        @endphp
                        <label class="flex items-center justify-between gap-3 p-3.5 rounded-xl border border-[#1A1715]/15 bg-[#F8F8F4] cursor-pointer hover:border-[#ED1C24] transition-colors">
                            <div class="flex items-center gap-3 min-w-0">
                                <input type="radio" name="payment_gateway" value="{{ $gw['key'] }}" {{ $isChecked ? 'checked' : '' }} class="accent-[#ED1C24] size-4 shrink-0">
                                <div class="min-w-0">
                                    <div class="flex items-center gap-2 flex-wrap">
                                        <span class="font-bold text-sm text-[#1A1715]">{{ $gw['label'] }}</span>
                                        @if(($gw['mode'] ?? '') === 'dummy' || ($gw['mode'] ?? '') === 'sandbox')
                                            <span class="text-[9px] uppercase font-mono font-bold px-1.5 py-0.5 rounded bg-purple-100 text-purple-800">{{ strtoupper($gw['mode']) }} MODE</span>
                                        @endif
                                    </div>
                                    <span class="text-xs text-[#4C5462] block truncate">{{ $gw['description'] }}</span>
                                </div>
                            </div>
                            @if(!empty($gw['badge']))
                                <span class="text-[10px] font-bold px-2 py-0.5 rounded-full shrink-0 text-white" style="background-color: {{ $gw['brand_color'] ?? '#1A1715' }};">{{ $gw['badge'] }}</span>
                            @endif
                        </label>
                    @endforeach
                </div>
            </div>

        </div>

        <!-- Right: Order Breakdown -->
        <div class="lg:col-span-5 space-y-6">
            <div class="p-6 rounded-2xl bg-white border border-[#1A1715]/10 shadow-lg space-y-5 sticky top-24">
                <h3 class="font-khand text-xl uppercase font-bold text-[#1A1715]">Items In Your Order</h3>

                <div class="divide-y divide-[#1A1715]/10 max-h-56 overflow-y-auto pr-1">
                    @foreach ($cart['items'] as $item)
                        <div class="py-2.5 flex items-center justify-between gap-3 text-xs">
                            <div class="flex items-center gap-3 min-w-0">
                                <img src="{{ asset($item['image']) }}" alt="{{ $item['name'] }}" class="size-11 rounded-lg object-cover bg-[#EFECE0] shrink-0 border border-[#1A1715]/10">
                                <div class="min-w-0">
                                    <span class="font-bold text-[#1A1715] block truncate">{{ $item['name'] }}</span>
                                    <span class="text-[#6E685F]">
                                        @if(!empty($item['size'])) Size: {{ $item['size'] }} • @endif Qty: {{ $item['quantity'] }} • GST {{ rtrim(rtrim(number_format((float) ($item['gst_rate'] ?? 12), 2), '0'), '.') }}%
                                    </span>
                                </div>
                            </div>
                            <span class="font-khand font-bold text-sm text-[#1A1715] shrink-0">₹{{ number_format($item['price'] * $item['quantity']) }}</span>
                        </div>
                    @endforeach
                </div>

                <div class="space-y-1.5 text-sm border-t border-[#1A1715]/10 pt-3.5">
                    <div class="flex justify-between text-[#6E685F]">
                        <span>Subtotal</span>
                        <span class="font-medium text-[#1A1715]">₹{{ number_format($cart['subtotal']) }}</span>
                    </div>
                    @if (($cart['discount'] ?? 0) > 0)
                        <div class="flex justify-between text-emerald-700 font-medium">
                            <span>Promo Discount ({{ $cart['coupon'] }})</span>
                            <span>-₹{{ number_format($cart['discount']) }}</span>
                        </div>
                    @endif
                    @php
                        $isExclusiveGst = ($cart['gst_mode'] ?? 'inclusive') === 'exclusive';
                    @endphp
                    @if (!empty($cart['gst_breakdown']))
                        <div class="py-1.5 my-1 border-y border-dashed border-[#1A1715]/15 space-y-1 text-xs">
                            <div class="flex justify-between text-[#6E685F]">
                                <span>Taxable Value</span>
                                <span class="font-medium text-[#1A1715]">₹{{ number_format($cart['taxable_amount'] ?? $cart['subtotal'], 2) }}</span>
                            </div>
                            @foreach ($cart['gst_breakdown'] as $slab)
                                <div class="flex justify-between text-[#6E685F]">
                                    <span>GST @ {{ rtrim(rtrim(number_format((float) ($slab['rate'] ?? 0), 2), '0'), '.') }}% {{ $isExclusiveGst ? '(Added)' : '(Incl.)' }}</span>
                                    <span class="font-medium text-[#1A1715]">₹{{ number_format($slab['gst'] ?? 0, 2) }}</span>
                                </div>
                            @endforeach
                        </div>
                    @endif
                    <div class="flex justify-between text-[#6E685F]">
                        <span>Pan-India Shipping</span>
                        <span class="font-medium text-[#1A1715]">{{ ($cart['shipping'] ?? 0) === 0 ? 'FREE' : '₹' . $cart['shipping'] }}</span>
                    </div>
                    <div class="border-t border-[#1A1715]/10 pt-3 flex justify-between items-baseline">
                        <span class="font-khand text-xl uppercase font-bold text-[#1A1715]">Total Payable</span>
                        <span class="font-khand text-3xl font-bold text-[#ED1C24]">₹{{ number_format($cart['total'], ($isExclusiveGst && fmod((float) $cart['total'], 1.0) !== 0.0) ? 2 : 0) }}</span>
                    </div>
                </div>

                <button type="submit" class="w-full py-3.5 bg-[#ED1C24] hover:bg-red-700 text-white font-khand text-xl uppercase tracking-wider font-bold rounded-xl transition-all cursor-pointer shadow-lg flex items-center justify-center gap-2 active:scale-98">
                    <span>Proceed to Payment</span>
                    <svg class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </button>

                <p class="text-[11px] text-center text-[#6E685F]">
                    🛡️ Protected by 256-Bit SSL • {{ $settings['warranty_years'] ?? 5 }}-Year Bright Warranty
                </p>
            </div>
        </div>

    </form>

</div>
@endsection
