@extends('layouts.app')

@section('title', 'Shopping Bag & Checkout — ' . ($settings['brand_name'] ?? 'Bright Home Appliances'))

@section('content')
<div class="px-4 md:px-10 py-6 md:py-8 max-w-6xl mx-auto">
    
    <div class="mb-6">
        <span class="font-hand text-2xl text-[#ED1C24] block">Direct From Manufacturer</span>
        <h1 class="text-title-lg text-[#1A1715]">YOUR SHOPPING BAG</h1>
    </div>

    @if (empty($cart['items']))
        <div class="p-8 sm:p-16 rounded-3xl bg-white border border-[#1A1715]/10 text-center max-w-lg mx-auto shadow-sm">
            <div class="size-20 rounded-full bg-[#EFECE0] text-[#ED1C24] flex items-center justify-center mx-auto mb-4">
                <svg class="size-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
            </div>
            <h3 class="font-khand text-2xl uppercase font-bold text-[#1A1715]">Your Bag is Currently Empty</h3>
            <p class="text-sm text-[#6E685F] mt-1 mb-8">Explore our non-stick tawas, hard anodised cookware, and tri-ply kadhais.</p>
            <a href="{{ route('catalog') }}" class="btn-hand-drawn text-lg">
                <span>Explore Cookware</span>
                <svg class="border-path" viewBox="0 0 200 60" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M10 50 C 40 55, 160 55, 190 48 C 198 42, 198 18, 190 12 C 160 6, 40 6, 10 12 C 2 18, 2 42, 10 50 Z"/>
                </svg>
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-12 items-start">
            
            <!-- Items Column -->
            <div class="lg:col-span-7 space-y-4">
                <div class="p-4 sm:p-6 rounded-3xl bg-white border border-[#1A1715]/10 shadow-sm divide-y divide-[#1A1715]/10">
                    @foreach ($cart['items'] as $cartKey => $item)
                        @php
                            $itemKey = $item['cart_key'] ?? $cartKey;
                        @endphp
                        <div class="py-4 sm:py-6 first:pt-0 last:pb-0 flex gap-3 sm:gap-5 items-start sm:items-center">
                            <a href="{{ route('product.show', $item['slug']) }}" class="size-16 sm:size-24 rounded-xl sm:rounded-2xl overflow-hidden bg-[#EFECE0] shrink-0 border border-[#1A1715]/10">
                                <img src="{{ asset($item['image']) }}" alt="{{ $item['name'] }}" class="size-full object-cover">
                            </a>

                            <div class="flex-1 min-w-0">
                                <span class="text-[10px] sm:text-xs font-khand uppercase tracking-widest text-[#C49746] font-bold block">
                                    {{ $item['category'] }} @if(!empty($item['series'])) • {{ $item['series'] }} @endif
                                </span>
                                <a href="{{ route('product.show', $item['slug']) }}" class="font-khand text-base sm:text-xl font-bold uppercase text-[#1A1715] hover:underline block leading-tight">
                                    {{ $item['name'] }}
                                </a>
                                <p class="text-[11px] sm:text-xs text-[#6E685F] mt-1 flex flex-wrap items-center gap-1">
                                    @if(!empty($item['size']))
                                        <span class="inline-block px-2 py-0.5 rounded bg-black/5 border border-black/10 font-semibold">{{ $item['size'] }}</span>
                                    @endif
                                    @if(!empty($item['sku']))
                                        <span class="font-mono text-[10px] sm:text-[11px]">SKU: {{ $item['sku'] }}</span>
                                    @endif
                                    <span class="inline-block px-2 py-0.5 rounded bg-amber-50 text-amber-800 border border-amber-200 font-mono text-[10px] font-bold">GST {{ rtrim(rtrim(number_format((float) ($item['gst_rate'] ?? 12), 2), '0'), '.') }}%</span>
                                    <span>{{ $item['weight'] ?? '' }}</span>
                                </p>

                                <div class="flex flex-wrap items-center justify-between gap-2 mt-3">
                                    <div class="inline-flex items-center border border-[#1A1715]/20 rounded-lg bg-[#F7F5EE]">
                                        <button type="button" onclick="updateCartItem('{{ $itemKey }}', {{ $item['quantity'] - 1 }}).then(() => window.location.reload());" class="px-2.5 sm:px-3 py-1 text-sm hover:bg-[#1A1715]/10 rounded-l-lg transition cursor-pointer">−</button>
                                        <span class="px-2.5 sm:px-3 text-xs sm:text-sm font-semibold tabular-nums">{{ $item['quantity'] }}</span>
                                        <button type="button" onclick="updateCartItem('{{ $itemKey }}', {{ $item['quantity'] + 1 }}).then(() => window.location.reload());" class="px-2.5 sm:px-3 py-1 text-sm hover:bg-[#1A1715]/10 rounded-r-lg transition cursor-pointer">+</button>
                                    </div>

                                    <div class="text-right flex items-center gap-2">
                                        <span class="font-khand text-xl sm:text-2xl font-bold text-[#1A1715]">₹{{ number_format($item['price'] * $item['quantity']) }}</span>
                                        <button type="button" onclick="removeCartItem('{{ $itemKey }}').then(() => window.location.reload());" class="text-[#6E685F] hover:text-red-600 transition p-1.5 cursor-pointer" title="Remove item">
                                            <svg class="size-4 sm:size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Shipping perks banner -->
                <div class="p-6 rounded-2xl bg-[#EFECE0] border border-[#1A1715]/10 flex items-center gap-4">
                    <div class="size-10 rounded-xl bg-[#1A1715] text-[#FFB900] flex items-center justify-center shrink-0">
                        <svg class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/></svg>
                    </div>
                    <div class="text-xs">
                        <strong class="text-[#1A1715] font-bold block">Factory-Direct Quality Packaging</strong>
                        <span class="text-[#6E685F]">Every piece of cookware is individually inspected for ISI quality standards and cushioned for safe delivery across India.</span>
                    </div>
                </div>
            </div>

            <!-- Order Summary & Checkout -->
            <div class="lg:col-span-5 space-y-6">
                <div class="p-5 sm:p-8 rounded-3xl bg-white border border-[#1A1715]/10 shadow-lg space-y-6">
                    <h3 class="font-khand text-2xl uppercase font-bold text-[#1A1715]">Order Summary</h3>

                    <!-- Promo Code Form -->
                    <form onsubmit="applyPageCoupon(event)" class="flex gap-2">
                        <input type="text" id="page-coupon-input" value="{{ $cart['coupon'] ?? '' }}" placeholder="Coupon code (BRIGHT10)" class="flex-1 px-4 py-2.5 text-xs uppercase tracking-wider rounded-xl border border-[#1A1715]/20 bg-[#F7F5EE] focus:outline-none focus:ring-1 focus:ring-[#ED1C24]">
                        <button type="submit" class="px-5 py-2.5 bg-[#1A1715] text-[#F7F5EE] font-khand text-sm uppercase tracking-wider font-bold rounded-xl hover:bg-[#ED1C24] hover:text-white transition-colors cursor-pointer">Apply</button>
                    </form>
                    <div id="page-coupon-msg" class="text-xs text-emerald-700 font-medium">
                        @if (!empty($cart['coupon']))
                            Coupon {{ $cart['coupon'] }} active!
                        @endif
                    </div>

                    <div class="space-y-2.5 text-sm border-t border-[#1A1715]/10 pt-4">
                        <div class="flex justify-between text-[#6E685F]">
                            <span>Items Subtotal</span>
                            <span class="font-medium text-[#1A1715]">₹{{ number_format($cart['subtotal']) }}</span>
                        </div>
                        @if ($cart['discount'] > 0)
                            <div class="flex justify-between text-emerald-700 font-medium">
                                <span>Promo Discount ({{ $cart['coupon'] }})</span>
                                <span>-₹{{ number_format($cart['discount']) }}</span>
                            </div>
                        @endif
                        @php
                            $isExclusiveGst = ($cart['gst_mode'] ?? 'inclusive') === 'exclusive';
                        @endphp
                        @if (!empty($cart['gst_breakdown']))
                            <div class="py-1.5 border-y border-dashed border-[#1A1715]/15 space-y-1 text-xs">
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
                            <span>Insured Pan-India Shipping</span>
                            <span class="font-medium text-[#1A1715]">{{ $cart['shipping'] === 0 ? 'FREE' : '₹' . $cart['shipping'] }}</span>
                        </div>
                        <div class="border-t border-[#1A1715]/10 pt-4 flex justify-between items-baseline">
                            <span class="font-khand text-2xl uppercase font-bold text-[#1A1715]">Total</span>
                            <span class="font-khand text-3xl font-bold text-[#1A1715]">₹{{ number_format($cart['total'], ($isExclusiveGst && fmod((float) $cart['total'], 1.0) !== 0.0) ? 2 : 0) }}</span>
                        </div>
                    </div>

                    <!-- Proceed to Checkout (PhonePe Test / Configured Gateways) -->
                    <a href="{{ route('checkout') }}" class="w-full py-4 bg-[#ED1C24] hover:bg-red-700 text-white font-khand text-xl uppercase tracking-wider font-bold rounded-xl transition-all cursor-pointer shadow-xl flex items-center justify-center gap-2 active:scale-98">
                        <span>Proceed to Checkout</span>
                        <svg class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a>

                    <p class="text-[11px] text-center text-[#6E685F] pt-2">
                        🔒 Encrypted checkout • Test PhonePe UPI, Cards, NetBanking &amp; COD available
                    </p>
                </div>
            </div>

        </div>
    @endif

</div>

<script>
    async function applyPageCoupon(e) {
        e.preventDefault();
        const code = document.getElementById('page-coupon-input').value;
        const msgEl = document.getElementById('page-coupon-msg');
        try {
            const res = await fetch('/api/coupon/apply', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ code })
            });
            const data = await res.json();
            if (data.success) {
                window.location.reload();
            } else {
                msgEl.className = 'text-xs text-red-600 font-medium';
                msgEl.textContent = data.message;
            }
        } catch (err) {
            console.error(err);
        }
    }
</script>
@endsection
