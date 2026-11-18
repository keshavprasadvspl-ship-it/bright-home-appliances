@extends('layouts.app')

@section('title', 'Order Placed Successfully — LOHAR & CO.')

@section('content')
<div class="px-6 md:px-16 py-12 max-w-4xl mx-auto">
    
    <div class="p-8 md:p-14 rounded-3xl bg-white border border-[#1A1715]/10 shadow-xl space-y-8">
        
        <!-- Success Seal -->
        <div class="text-center space-y-3">
            <div class="size-20 rounded-full bg-emerald-100 text-emerald-800 flex items-center justify-center mx-auto shadow-sm">
                <svg class="size-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
            </div>
            <span class="font-hand text-2xl text-[#C49746]">Foundry allocation confirmed</span>
            <h1 class="text-title-md text-[#1A1715]">THANK YOU, {{ strtoupper($order['customer']['first_name']) }}!</h1>
            <p class="text-xs md:text-sm text-[#6E685F] max-w-md mx-auto leading-relaxed">
                Your heirloom cookware has been assigned serial allocation <strong>#{{ $order['order_number'] }}</strong>. We are hand-checking the seasoning before packing in unbleached organic cotton.
            </p>
        </div>

        <!-- Order Snapshot -->
        <div class="p-6 rounded-2xl bg-[#EFECE0] border border-[#1A1715]/10 grid grid-cols-2 md:grid-cols-4 gap-4 text-xs">
            <div>
                <span class="text-[#6E685F] block font-mono uppercase text-[10px]">Order Number</span>
                <span class="font-khand text-lg font-bold text-[#1A1715]">{{ $order['order_number'] }}</span>
            </div>
            <div>
                <span class="text-[#6E685F] block font-mono uppercase text-[10px]">Date Placed</span>
                <span class="font-khand text-base font-bold text-[#1A1715]">{{ $order['date'] }}</span>
            </div>
            <div>
                <span class="text-[#6E685F] block font-mono uppercase text-[10px]">Est. Delivery</span>
                <span class="font-khand text-base font-bold text-emerald-800">{{ $order['estimated_delivery'] }}</span>
            </div>
            <div>
                <span class="text-[#6E685F] block font-mono uppercase text-[10px]">Payment</span>
                <span class="font-khand text-base font-bold text-[#1A1715] truncate">{{ $order['payment_method'] }}</span>
            </div>
        </div>

        <!-- Items Table -->
        <div class="border-t border-[#1A1715]/10 pt-6">
            <h3 class="font-khand text-xl uppercase font-bold text-[#1A1715] mb-4">Ordered Cookware</h3>
            <div class="divide-y divide-[#1A1715]/10">
                @foreach ($order['items'] as $item)
                    <div class="py-4 flex items-center justify-between gap-4">
                        <div class="flex items-center gap-4">
                            <img src="{{ asset($item['image']) }}" alt="{{ $item['name'] }}" class="size-16 rounded-xl object-cover bg-[#EFECE0] border border-[#1A1715]/10">
                            <div>
                                <span class="font-khand text-lg font-bold uppercase text-[#1A1715] block leading-tight">{{ $item['name'] }}</span>
                                <span class="text-xs text-[#6E685F]">Quantity: {{ $item['quantity'] }} • {{ $item['weight'] }}</span>
                            </div>
                        </div>
                        <span class="font-khand text-xl font-bold text-[#1A1715]">₹{{ number_format($item['price'] * $item['quantity']) }}</span>
                    </div>
                @endforeach
            </div>

            <!-- Total Calculation -->
            <div class="border-t border-[#1A1715]/10 pt-4 space-y-1.5 text-xs text-right">
                <div class="flex justify-between text-[#6E685F]">
                    <span>Subtotal</span>
                    <span class="font-medium text-[#1A1715]">₹{{ number_format($order['subtotal']) }}</span>
                </div>
                @if ($order['discount'] > 0)
                    <div class="flex justify-between text-emerald-700 font-medium">
                        <span>Heritage Promo</span>
                        <span>-₹{{ number_format($order['discount']) }}</span>
                    </div>
                @endif
                <div class="flex justify-between text-[#6E685F]">
                    <span>Shipping</span>
                    <span class="font-medium text-[#1A1715]">{{ $order['shipping'] === 0 ? 'FREE' : '₹' . $order['shipping'] }}</span>
                </div>
                <div class="border-t border-[#1A1715]/10 pt-2 flex justify-between font-khand text-2xl font-bold text-[#1A1715]">
                    <span>Total Paid</span>
                    <span>₹{{ number_format($order['total']) }}</span>
                </div>
            </div>
        </div>

        <!-- Shipping Destination -->
        <div class="border-t border-[#1A1715]/10 pt-6 text-xs text-[#6E685F] leading-relaxed">
            <strong class="font-khand text-base uppercase text-[#1A1715] block mb-1">Delivering To:</strong>
            <p>{{ $order['customer']['first_name'] }} {{ $order['customer']['last_name'] }}</p>
            <p>{{ $order['customer']['address'] }}, {{ $order['customer']['city'] }}, {{ $order['customer']['state'] }} — {{ $order['customer']['pincode'] }}</p>
            <p>Phone: {{ $order['customer']['phone'] }} • Email: {{ $order['customer']['email'] }}</p>
        </div>

        <!-- Action Buttons -->
        <div class="pt-6 flex flex-col md:flex-row items-center justify-between gap-4 border-t border-[#1A1715]/10">
            <button type="button" onclick="window.print()" class="px-6 py-3 border border-[#1A1715]/30 rounded-xl font-khand text-base uppercase tracking-wider font-bold text-[#1A1715] hover:bg-[#EFECE0] transition-colors cursor-pointer">
                🖨️ Print Tax Invoice
            </button>
            <div class="flex gap-4">
                <a href="{{ route('warranty') }}" class="px-6 py-3 bg-[#EFECE0] text-[#1A1715] rounded-xl font-khand text-base uppercase tracking-wider font-bold hover:bg-[#C49746] hover:text-[#1A1715] transition-colors">
                    Register 100-Year Warranty
                </a>
                <a href="{{ route('home') }}" class="px-6 py-3 bg-[#1A1715] text-[#F7F5EE] rounded-xl font-khand text-base uppercase tracking-wider font-bold hover:bg-[#C49746] hover:text-[#1A1715] transition-colors">
                    Back To Home
                </a>
            </div>
        </div>

    </div>

</div>
@endsection
