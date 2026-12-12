@extends('layouts.app')

@section('title', 'Secure Checkout — LOHAR & CO.')

@section('content')
<div class="px-4 md:px-10 py-6 md:py-8 max-w-6xl mx-auto">
    
    <div class="mb-6">
        <span class="font-hand text-2xl text-[#C49746] block">Direct from the foundry</span>
        <h1 class="text-title-lg text-[#1A1715]">SECURE CHECKOUT</h1>
    </div>

    <form action="{{ route('checkout.process') }}" method="POST" class="grid grid-cols-1 lg:grid-cols-12 gap-12">
        @csrf
        
        <!-- Left: Shipping & Payment Details -->
        <div class="lg:col-span-7 space-y-8">
            
            <!-- Contact & Shipping Address -->
            <div class="p-8 rounded-3xl bg-white border border-[#1A1715]/10 shadow-sm space-y-6">
                <h3 class="font-khand text-2xl uppercase font-bold text-[#1A1715]">1. Delivery Details</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs uppercase font-khand font-bold tracking-wider text-[#1A1715] mb-1.5">First Name</label>
                        <input type="text" name="first_name" required value="Anand" class="w-full px-4 py-2.5 rounded-xl border border-[#1A1715]/20 bg-[#F7F5EE] text-sm focus:outline-none focus:ring-1 focus:ring-[#C49746]">
                    </div>
                    <div>
                        <label class="block text-xs uppercase font-khand font-bold tracking-wider text-[#1A1715] mb-1.5">Last Name</label>
                        <input type="text" name="last_name" required value="Deshmukh" class="w-full px-4 py-2.5 rounded-xl border border-[#1A1715]/20 bg-[#F7F5EE] text-sm focus:outline-none focus:ring-1 focus:ring-[#C49746]">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs uppercase font-khand font-bold tracking-wider text-[#1A1715] mb-1.5">Email for Tracking</label>
                        <input type="email" name="email" required value="anand@example.com" class="w-full px-4 py-2.5 rounded-xl border border-[#1A1715]/20 bg-[#F7F5EE] text-sm focus:outline-none focus:ring-1 focus:ring-[#C49746]">
                    </div>
                    <div>
                        <label class="block text-xs uppercase font-khand font-bold tracking-wider text-[#1A1715] mb-1.5">Phone (for courier SMS)</label>
                        <input type="tel" name="phone" required value="+91 98200 12345" class="w-full px-4 py-2.5 rounded-xl border border-[#1A1715]/20 bg-[#F7F5EE] text-sm focus:outline-none focus:ring-1 focus:ring-[#C49746]">
                    </div>
                </div>

                <div>
                    <label class="block text-xs uppercase font-khand font-bold tracking-wider text-[#1A1715] mb-1.5">Street Address & Landmark</label>
                    <input type="text" name="address" required value="Flat 402, Heritage Residency, 12th Main Road" class="w-full px-4 py-2.5 rounded-xl border border-[#1A1715]/20 bg-[#F7F5EE] text-sm focus:outline-none focus:ring-1 focus:ring-[#C49746]">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs uppercase font-khand font-bold tracking-wider text-[#1A1715] mb-1.5">City</label>
                        <input type="text" name="city" required value="Bengaluru" class="w-full px-4 py-2.5 rounded-xl border border-[#1A1715]/20 bg-[#F7F5EE] text-sm focus:outline-none focus:ring-1 focus:ring-[#C49746]">
                    </div>
                    <div>
                        <label class="block text-xs uppercase font-khand font-bold tracking-wider text-[#1A1715] mb-1.5">State</label>
                        <input type="text" name="state" required value="Karnataka" class="w-full px-4 py-2.5 rounded-xl border border-[#1A1715]/20 bg-[#F7F5EE] text-sm focus:outline-none focus:ring-1 focus:ring-[#C49746]">
                    </div>
                    <div>
                        <label class="block text-xs uppercase font-khand font-bold tracking-wider text-[#1A1715] mb-1.5">PIN Code</label>
                        <input type="text" name="pincode" required value="560001" class="w-full px-4 py-2.5 rounded-xl border border-[#1A1715]/20 bg-[#F7F5EE] text-sm focus:outline-none focus:ring-1 focus:ring-[#C49746]">
                    </div>
                </div>
            </div>

            <!-- Payment Method -->
            <div class="p-8 rounded-3xl bg-white border border-[#1A1715]/10 shadow-sm space-y-4">
                <h3 class="font-khand text-2xl uppercase font-bold text-[#1A1715]">2. Payment Method</h3>
                
                <div class="space-y-3">
                    <label class="flex items-center justify-between p-4 rounded-2xl border border-[#1A1715]/20 bg-[#F7F5EE] cursor-pointer hover:border-[#C49746]">
                        <div class="flex items-center gap-3">
                            <input type="radio" name="payment_method" value="UPI (Google Pay, PhonePe, Paytm)" checked class="text-[#C49746] focus:ring-[#C49746]">
                            <div>
                                <span class="font-bold text-sm text-[#1A1715] block">Instant UPI (0% Transaction Fee)</span>
                                <span class="text-xs text-[#6E685F]">Google Pay, PhonePe, BHIM, Paytm</span>
                            </div>
                        </div>
                        <span class="text-xs font-bold text-emerald-700 bg-emerald-100 px-2 py-0.5 rounded">Fastest</span>
                    </label>

                    <label class="flex items-center justify-between p-4 rounded-2xl border border-[#1A1715]/20 bg-[#F7F5EE] cursor-pointer hover:border-[#C49746]">
                        <div class="flex items-center gap-3">
                            <input type="radio" name="payment_method" value="Credit/Debit Cards & NetBanking" class="text-[#C49746] focus:ring-[#C49746]">
                            <div>
                                <span class="font-bold text-sm text-[#1A1715] block">Credit / Debit Cards & NetBanking</span>
                                <span class="text-xs text-[#6E685F]">Visa, MasterCard, RuPay, Amex</span>
                            </div>
                        </div>
                    </label>

                    <label class="flex items-center justify-between p-4 rounded-2xl border border-[#1A1715]/20 bg-[#F7F5EE] cursor-pointer hover:border-[#C49746]">
                        <div class="flex items-center gap-3">
                            <input type="radio" name="payment_method" value="Cash on Delivery (COD)" class="text-[#C49746] focus:ring-[#C49746]">
                            <div>
                                <span class="font-bold text-sm text-[#1A1715] block">Cash on Delivery (COD)</span>
                                <span class="text-xs text-[#6E685F]">Pay at your doorstep upon delivery</span>
                            </div>
                        </div>
                    </label>
                </div>
            </div>

        </div>

        <!-- Right: Order Breakdown -->
        <div class="lg:col-span-5 space-y-6">
            <div class="p-8 rounded-3xl bg-white border border-[#1A1715]/10 shadow-lg space-y-6 sticky top-28">
                <h3 class="font-khand text-2xl uppercase font-bold text-[#1A1715]">Items In Your Box</h3>

                <div class="divide-y divide-[#1A1715]/10 max-h-60 overflow-y-auto pr-1">
                    @foreach ($cart['items'] as $item)
                        <div class="py-3 flex items-center justify-between gap-3 text-xs">
                            <div class="flex items-center gap-3 min-w-0">
                                <img src="{{ asset($item['image']) }}" alt="{{ $item['name'] }}" class="size-12 rounded-lg object-cover bg-[#EFECE0] shrink-0 border border-[#1A1715]/10">
                                <div class="min-w-0">
                                    <span class="font-bold text-[#1A1715] block truncate">{{ $item['name'] }}</span>
                                    <span class="text-[#6E685F]">
                                        @if(!empty($item['size'])) Size: {{ $item['size'] }} • @endif Qty: {{ $item['quantity'] }}
                                    </span>
                                </div>
                            </div>
                            <span class="font-khand font-bold text-sm text-[#1A1715] shrink-0">₹{{ number_format($item['price'] * $item['quantity']) }}</span>
                        </div>
                    @endforeach
                </div>

                <div class="space-y-2 text-sm border-t border-[#1A1715]/10 pt-4">
                    <div class="flex justify-between text-[#6E685F]">
                        <span>Subtotal</span>
                        <span class="font-medium text-[#1A1715]">₹{{ number_format($cart['subtotal']) }}</span>
                    </div>
                    @if ($cart['discount'] > 0)
                        <div class="flex justify-between text-emerald-700 font-medium">
                            <span>Heritage Discount ({{ $cart['coupon'] }})</span>
                            <span>-₹{{ number_format($cart['discount']) }}</span>
                        </div>
                    @endif
                    <div class="flex justify-between text-[#6E685F]">
                        <span>Insured Pan-India Shipping</span>
                        <span class="font-medium text-[#1A1715]">{{ $cart['shipping'] === 0 ? 'FREE' : '₹' . $cart['shipping'] }}</span>
                    </div>
                    <div class="border-t border-[#1A1715]/10 pt-4 flex justify-between items-baseline">
                        <span class="font-khand text-2xl uppercase font-bold text-[#1A1715]">Total Due</span>
                        <span class="font-khand text-3xl font-bold text-[#1A1715]">₹{{ number_format($cart['total']) }}</span>
                    </div>
                </div>

                <button type="submit" class="w-full py-4 bg-[#1A1715] text-[#F7F5EE] font-khand text-xl uppercase tracking-wider font-bold rounded-xl hover:bg-[#C49746] hover:text-[#1A1715] transition-all cursor-pointer shadow-xl flex items-center justify-center gap-2 active:scale-98">
                    <span>Confirm & Place Order</span>
                    <svg class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </button>

                <p class="text-[11px] text-center text-[#6E685F]">
                    🛡️ Protected by 256-Bit SSL • 100-Year Heirloom Guarantee
                </p>
            </div>
        </div>

    </form>

</div>
@endsection
