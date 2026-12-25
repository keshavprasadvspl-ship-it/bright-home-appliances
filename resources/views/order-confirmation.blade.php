@extends('layouts.app')

@php
    $isFailed = ($paymentOutcome ?? (($order['payment_status'] ?? '') === 'failed' ? 'failed' : 'success')) === 'failed';
@endphp

@section('title', ($isFailed ? 'Payment Failed' : 'Order Placed Successfully') . ' — ' . ($settings['brand_name'] ?? 'Bright Home Appliances'))

@section('content')
<style>
    @keyframes popSpring {
        0% { transform: scale(0.4); opacity: 0; }
        65% { transform: scale(1.1); opacity: 1; }
        100% { transform: scale(1); opacity: 1; }
    }
    @keyframes drawStroke {
        from { stroke-dashoffset: 60; }
        to { stroke-dashoffset: 0; }
    }
    @keyframes pulseRing {
        0% { transform: scale(0.95); opacity: 0.7; }
        100% { transform: scale(1.55); opacity: 0; }
    }
    @keyframes shakeFail {
        0%, 100% { transform: translateX(0); }
        20% { transform: translateX(-8px); }
        40% { transform: translateX(8px); }
        60% { transform: translateX(-5px); }
        80% { transform: translateX(5px); }
    }
    @keyframes confettiFall {
        0% { transform: translateY(-10px) rotate(0deg); opacity: 1; }
        100% { transform: translateY(70px) rotate(220deg); opacity: 0; }
    }
    .anim-pop-spring { animation: popSpring 0.55s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
    .anim-shake { animation: shakeFail 0.55s ease-in-out forwards; }
    .anim-stroke { stroke-dasharray: 60; stroke-dashoffset: 60; animation: drawStroke 0.6s ease-out 0.15s forwards; }
    .anim-ring { animation: pulseRing 1.6s ease-out infinite; }
    .anim-confetti { animation: confettiFall 1.8s ease-out forwards; }
</style>

<div class="px-4 md:px-10 py-6 md:py-8 max-w-4xl mx-auto">

    <div class="p-6 md:p-9 rounded-3xl bg-white border border-[#1A1715]/10 shadow-xl space-y-6 relative overflow-hidden">

        @if($isFailed)
            <!-- Animated Payment Failed Screen -->
            <div class="text-center space-y-3 relative">
                <div class="relative size-22 mx-auto flex items-center justify-center">
                    <span class="absolute inset-0 rounded-full bg-rose-500/25 anim-ring"></span>
                    <div class="relative size-20 rounded-full bg-rose-100 text-rose-600 flex items-center justify-center shadow-md border-2 border-rose-300 anim-shake">
                        <svg class="size-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path class="anim-stroke" stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </div>
                </div>
                <span class="font-hand text-2xl text-rose-600 block">Payment could not be completed</span>
                <h1 class="text-title-md text-[#1A1715]">PAYMENT FAILED FOR ORDER #{{ $order['order_number'] }}</h1>
                <p class="text-xs md:text-sm text-[#4C5462] max-w-lg mx-auto leading-relaxed">
                    {{ $order['failure_reason'] ?? 'Your transaction was cancelled or declined by your bank/UPI provider. No amount has been charged — your cart items are still saved.' }}
                </p>

                <div class="pt-3 flex flex-wrap items-center justify-center gap-3">
                    <a href="{{ route('payment.gateway') }}" class="px-6 py-2.5 rounded-xl bg-[#ED1C24] hover:bg-red-700 text-white font-khand text-lg uppercase tracking-wider font-bold shadow-md transition-all">
                        ↻ Retry Payment Now
                    </a>
                    <a href="{{ route('checkout') }}" class="px-5 py-2.5 rounded-xl bg-[#1A1715] hover:bg-black text-white font-khand text-lg uppercase tracking-wider font-bold transition-all">
                        Change Payment Method
                    </a>
                </div>
            </div>
        @else
            <!-- Animated Payment / Order Success Screen -->
            <div class="text-center space-y-3 relative">
                <!-- Subtle Confetti Sparkles -->
                <div class="pointer-events-none absolute inset-x-0 top-0 h-24 overflow-hidden">
                    <span class="anim-confetti absolute left-[22%] top-1 size-2 rounded-full bg-emerald-500"></span>
                    <span class="anim-confetti absolute left-[35%] top-3 size-2 rounded-sm bg-[#FFB900]" style="animation-delay:0.12s"></span>
                    <span class="anim-confetti absolute left-[50%] top-0 size-2.5 rounded-full bg-[#ED1C24]" style="animation-delay:0.06s"></span>
                    <span class="anim-confetti absolute left-[64%] top-2 size-2 rounded-sm bg-purple-500" style="animation-delay:0.18s"></span>
                    <span class="anim-confetti absolute left-[76%] top-1 size-2 rounded-full bg-emerald-400" style="animation-delay:0.10s"></span>
                </div>

                <div class="relative size-22 mx-auto flex items-center justify-center">
                    <span class="absolute inset-0 rounded-full bg-emerald-500/25 anim-ring"></span>
                    <div class="relative size-20 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center shadow-md border-2 border-emerald-300 anim-pop-spring">
                        <svg class="size-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path class="anim-stroke" stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                        </svg>
                    </div>
                </div>
                <span class="font-hand text-2xl text-[#ED1C24] block">Order confirmed — {{ $settings['brand_name'] ?? 'Bright Home Appliances' }}</span>
                <h1 class="text-title-md text-[#1A1715]">THANK YOU, {{ strtoupper($order['customer']['first_name'] ?? 'CUSTOMER') }}!</h1>
                <p class="text-xs md:text-sm text-[#4C5462] max-w-lg mx-auto leading-relaxed">
                    Your order <strong>#{{ $order['order_number'] }}</strong> is confirmed and queued for dispatch after our ISI final quality check.
                    @if(!empty($order['transaction_id']))
                        <br><span class="text-[11px] font-mono text-emerald-700">Transaction ID: {{ $order['transaction_id'] }}</span>
                    @endif
                </p>
            </div>
        @endif

        <!-- Order Snapshot -->
        <div class="p-4 md:p-5 rounded-2xl bg-[#EFECE0] border border-[#1A1715]/10 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 text-xs">
            <div class="min-w-0">
                <span class="text-[#6E685F] block font-mono uppercase text-[10px]">Order Number</span>
                <span class="font-khand text-lg font-bold text-[#1A1715] break-all">{{ $order['order_number'] }}</span>
            </div>
            <div class="min-w-0">
                <span class="text-[#6E685F] block font-mono uppercase text-[10px]">Date Placed</span>
                <span class="font-khand text-base font-bold text-[#1A1715] block">{{ $order['date'] }}</span>
            </div>
            <div class="min-w-0">
                <span class="text-[#6E685F] block font-mono uppercase text-[10px]">{{ $isFailed ? 'Payment Status' : 'Est. Delivery' }}</span>
                <span class="font-khand text-base font-bold {{ $isFailed ? 'text-rose-700' : 'text-emerald-800' }} block">
                    {{ $isFailed ? 'FAILED / UNPAID' : ($order['estimated_delivery'] ?? '3-5 Days') }}
                </span>
            </div>
            <div class="min-w-0">
                <span class="text-[#6E685F] block font-mono uppercase text-[10px]">Payment Method</span>
                <span class="font-khand text-base font-bold text-[#1A1715] block break-words">{{ $order['payment_method'] ?? 'Online Payment' }}</span>
            </div>
        </div>

        <!-- Ordered Items -->
        <div class="border-t border-[#1A1715]/10 pt-5">
            <h3 class="font-khand text-lg uppercase font-bold text-[#1A1715] mb-3">Ordered Cookware</h3>
            <div class="divide-y divide-[#1A1715]/10">
                @foreach (($order['items'] ?? []) as $item)
                    <div class="py-3 flex items-center justify-between gap-4">
                        <div class="flex items-center gap-3.5 min-w-0">
                            <img src="{{ asset($item['image'] ?? '/images/bright_kadai.jpg') }}" alt="{{ $item['name'] ?? 'Cookware' }}" class="size-14 rounded-xl object-cover bg-[#EFECE0] border border-[#1A1715]/10 shrink-0">
                            <div class="min-w-0">
                                <span class="font-khand text-base sm:text-lg font-bold uppercase text-[#1A1715] block leading-tight">{{ $item['name'] ?? 'Bright Cookware' }}</span>
                                <span class="text-xs text-[#6E685F]">
                                    Qty: {{ $item['quantity'] ?? 1 }}
                                    @if(!empty($item['size'])) • {{ $item['size'] }} @endif
                                    @if(!empty($item['weight'])) • {{ $item['weight'] }} @endif
                                    • GST {{ rtrim(rtrim(number_format((float) ($item['gst_rate'] ?? 12), 2), '0'), '.') }}%
                                </span>
                            </div>
                        </div>
                        <span class="font-khand text-lg font-bold text-[#1A1715] shrink-0">₹{{ number_format(((float) ($item['price'] ?? 0)) * ((int) ($item['quantity'] ?? 1))) }}</span>
                    </div>
                @endforeach
            </div>

            <!-- Total Calculation -->
            <div class="border-t border-[#1A1715]/10 pt-3.5 space-y-1 text-xs">
                <div class="flex justify-between text-[#6E685F]">
                    <span>Subtotal</span>
                    <span class="font-medium text-[#1A1715]">₹{{ number_format($order['subtotal'] ?? 0) }}</span>
                </div>
                @if (($order['discount'] ?? 0) > 0)
                    <div class="flex justify-between text-emerald-700 font-medium">
                        <span>Promo Discount</span>
                        <span>-₹{{ number_format($order['discount']) }}</span>
                    </div>
                @endif
                @php
                    $orderExclusiveGst = ($order['gst_mode'] ?? 'inclusive') === 'exclusive';
                @endphp
                @if (!empty($order['gst_breakdown']))
                    <div class="py-1.5 my-1 border-y border-dashed border-[#1A1715]/15 space-y-1">
                        <div class="flex justify-between text-[#6E685F]">
                            <span>Taxable Value</span>
                            <span class="font-medium text-[#1A1715]">₹{{ number_format($order['taxable_amount'] ?? ($order['subtotal'] ?? 0), 2) }}</span>
                        </div>
                        @foreach ($order['gst_breakdown'] as $slab)
                            <div class="flex justify-between text-[#6E685F]">
                                <span>GST @ {{ rtrim(rtrim(number_format((float) ($slab['rate'] ?? 0), 2), '0'), '.') }}% {{ $orderExclusiveGst ? '(Added)' : '(Incl.)' }}</span>
                                <span class="font-medium text-[#1A1715]">₹{{ number_format($slab['gst'] ?? 0, 2) }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif
                <div class="flex justify-between text-[#6E685F]">
                    <span>Shipping</span>
                    <span class="font-medium text-[#1A1715]">{{ ($order['shipping'] ?? 0) == 0 ? 'FREE' : '₹' . $order['shipping'] }}</span>
                </div>
                <div class="border-t border-[#1A1715]/10 pt-2 flex justify-between font-khand text-2xl font-bold text-[#1A1715]">
                    <span>{{ $isFailed ? 'Total Attempted' : (($order['payment_status'] ?? '') === 'cod_pending' ? 'Payable on Delivery' : 'Total Paid') }}</span>
                    <span class="{{ $isFailed ? 'text-rose-600' : 'text-emerald-700' }}">₹{{ number_format($order['total'] ?? 0) }}</span>
                </div>
            </div>
        </div>

        <!-- Shipping Destination -->
        <div class="border-t border-[#1A1715]/10 pt-4 text-xs text-[#6E685F] leading-relaxed">
            <strong class="font-khand text-base uppercase text-[#1A1715] block mb-1">Delivering To:</strong>
            <p>{{ $order['customer']['first_name'] ?? '' }} {{ $order['customer']['last_name'] ?? '' }}</p>
            <p>{{ $order['customer']['address'] ?? '' }}, {{ $order['customer']['city'] ?? '' }}, {{ $order['customer']['state'] ?? '' }} — {{ $order['customer']['pincode'] ?? '' }}</p>
            <p>Phone: {{ $order['customer']['phone'] ?? '' }} • Email: {{ $order['customer']['email'] ?? '' }}</p>
        </div>

        <!-- Action Buttons -->
        <div class="pt-4 flex flex-col sm:flex-row items-center justify-between gap-3 border-t border-[#1A1715]/10">
            @if(!$isFailed)
                <a href="{{ route('order.invoice', $order['order_number']) }}" target="_blank" class="px-5 py-2.5 border border-[#1A1715]/30 rounded-xl font-khand text-base uppercase tracking-wider font-bold text-[#1A1715] hover:bg-[#EFECE0] transition-colors inline-flex items-center gap-1.5">
                    🖨️ Print Tax Invoice
                </a>
            @else
                <a href="{{ route('cart.index') }}" class="px-5 py-2.5 border border-[#1A1715]/30 rounded-xl font-khand text-base uppercase tracking-wider font-bold text-[#1A1715] hover:bg-[#EFECE0] transition-colors">
                    View Shopping Bag
                </a>
            @endif
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('buyer.account') }}" class="px-5 py-2.5 bg-[#FEF9C3] text-[#713F12] border border-[#CA8A04]/40 rounded-xl font-khand text-base uppercase tracking-wider font-bold hover:bg-[#FACC15] transition-colors">
                    👤 Track in My Account
                </a>
                <a href="{{ route('warranty') }}" class="px-5 py-2.5 bg-[#EFECE0] text-[#1A1715] rounded-xl font-khand text-base uppercase tracking-wider font-bold hover:bg-[#ED1C24] hover:text-white transition-colors">
                    Register {{ $settings['warranty_years'] ?? 5 }}-Year Warranty
                </a>
                <a href="{{ route('home') }}" class="px-5 py-2.5 bg-[#1A1715] text-white rounded-xl font-khand text-base uppercase tracking-wider font-bold hover:bg-[#ED1C24] transition-colors">
                    Back To Home
                </a>
            </div>
        </div>

    </div>

</div>
@endsection
