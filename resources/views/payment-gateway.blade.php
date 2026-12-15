@extends('layouts.app')

@section('title', ($gateway['name'] ?? 'PhonePe Payment') . ' — Secure Payment')

@section('content')
@php
    $gwKey = $gateway['key'] ?? 'phonepe';
    $brandColor = $gateway['brand_color'] ?? '#5F259F';
    $fields = $gateway['fields'] ?? [];
    $modeLabel = strtoupper($gateway['mode'] ?? 'dummy');
@endphp
<div class="px-4 md:px-10 py-6 md:py-10 max-w-2xl mx-auto">
    <div class="rounded-3xl bg-white border border-black/10 shadow-2xl overflow-hidden">
        <!-- Gateway Brand Header -->
        <div class="p-6 text-white flex flex-wrap items-center justify-between gap-4" style="background: linear-gradient(135deg, {{ $brandColor }}, #1A1715);">
            <div class="flex items-center gap-3">
                <div class="size-11 rounded-2xl bg-white text-[#1A1715] font-extrabold text-lg flex items-center justify-center shadow-md">
                    {{ strtoupper(substr($gateway['name'] ?? 'P', 0, 1)) }}
                </div>
                <div>
                    <div class="text-xs font-mono uppercase tracking-widest opacity-80">{{ $modeLabel }} GATEWAY SIMULATOR</div>
                    <h1 class="font-heading text-xl font-extrabold">{{ $gateway['name'] ?? 'PhonePe UPI Gateway' }}</h1>
                </div>
            </div>
            <div class="text-right">
                @php
                    $orderTotal = (float) ($order['total'] ?? 0);
                    $totalDecimals = fmod($orderTotal, 1.0) !== 0.0 ? 2 : 0;
                @endphp
                <span class="text-[10px] uppercase tracking-wider opacity-80 block">Amount Payable</span>
                <span class="font-khand text-3xl font-bold">₹{{ number_format($orderTotal, $totalDecimals) }}</span>
            </div>
        </div>

        <div class="p-6 md:p-8 space-y-6">
            <!-- Merchant & Order Metadata -->
            <div class="p-4 rounded-2xl bg-[#F8F8F4] border border-black/10 grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
                <div>
                    <span class="text-[10px] uppercase font-mono text-slate-500 block">Order Reference</span>
                    <strong class="text-[#1A1715] font-mono">{{ $order['order_number'] }}</strong>
                </div>
                <div>
                    <span class="text-[10px] uppercase font-mono text-slate-500 block">Merchant ID</span>
                    <strong class="text-[#1A1715] font-mono truncate block">{{ $fields['merchant_id'] ?? ($fields['key_id'] ?? ($fields['app_id'] ?? ($fields['publishable_key'] ?? 'BRIGHT-TEST-MERCHANT'))) }}</strong>
                </div>
                <div>
                    <span class="text-[10px] uppercase font-mono text-slate-500 block">UPI / Handle</span>
                    <strong class="text-[#1A1715] font-mono truncate block">{{ $fields['upi_vpa'] ?? 'brighthome@ybl' }}</strong>
                </div>
            </div>

            <!-- Simulated PhonePe / UPI QR Payment Prompt -->
            <div class="grid grid-cols-1 md:grid-cols-12 gap-5 items-center p-5 rounded-2xl border border-dashed border-purple-300 bg-purple-50/50">
                <div class="md:col-span-4 flex flex-col items-center">
                    <div class="size-32 rounded-2xl bg-white p-2.5 border border-purple-200 shadow-sm flex items-center justify-center">
                        <!-- Clean SVG Mock QR Matrix -->
                        <svg viewBox="0 0 100 100" class="size-full text-[#1A1715]">
                            <rect x="6" y="6" width="26" height="26" rx="4" fill="none" stroke="currentColor" stroke-width="5"/>
                            <rect x="14" y="14" width="10" height="10" fill="{{ $brandColor }}"/>
                            <rect x="68" y="6" width="26" height="26" rx="4" fill="none" stroke="currentColor" stroke-width="5"/>
                            <rect x="76" y="14" width="10" height="10" fill="{{ $brandColor }}"/>
                            <rect x="6" y="68" width="26" height="26" rx="4" fill="none" stroke="currentColor" stroke-width="5"/>
                            <rect x="14" y="76" width="10" height="10" fill="{{ $brandColor }}"/>
                            <path d="M42 12h12v12H42zM42 36h18v12H42zM14 44h16v12H14zM68 44h20v12H68zM44 64h14v14H44zM68 68h12v12H68zM84 82h10v10H84z" fill="currentColor"/>
                        </svg>
                    </div>
                    <span class="text-[10px] font-bold uppercase tracking-wider mt-2" style="color: {{ $brandColor }};">Scan or Test Below</span>
                </div>

                <div class="md:col-span-8 space-y-2">
                    <div class="text-sm font-bold text-[#1A1715]">Test {{ $gateway['name'] }} Transaction</div>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        You are in <strong>{{ $modeLabel }}</strong> mode. Choose an outcome below to test the animated Order Success or Payment Failed flow for <strong>{{ $order['customer']['first_name'] ?? 'Customer' }}</strong>.
                    </p>
                    <div class="text-[11px] font-mono text-slate-500">
                        Paying: <strong>₹{{ number_format($orderTotal, $totalDecimals) }}</strong> • {{ count($order['items'] ?? []) }} item(s)
                    </div>
                </div>
            </div>

            <!-- Interactive Gateway Outcome Buttons -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                <!-- Simulate Payment Success -->
                <form action="{{ route('payment.complete') }}" method="POST" id="sim-success-form">
                    @csrf
                    <input type="hidden" name="status" value="success">
                    <button type="submit" id="sim-success-btn" class="w-full py-3.5 px-5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-khand text-lg uppercase tracking-wider font-bold shadow-lg flex items-center justify-center gap-2 cursor-pointer transition-all active:scale-98">
                        <span>✓ Simulate Payment Success</span>
                    </button>
                </form>

                <!-- Simulate Payment Failed -->
                <form action="{{ route('payment.complete') }}" method="POST" class="space-y-2">
                    @csrf
                    <input type="hidden" name="status" value="failed">
                    <input type="hidden" name="failure_reason" value="UPI PIN / Bank server declined transaction (Simulated Failure).">
                    <button type="submit" id="sim-fail-btn" class="w-full py-3.5 px-5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-khand text-lg uppercase tracking-wider font-bold shadow-lg flex items-center justify-center gap-2 cursor-pointer transition-all active:scale-98">
                        <span>✕ Simulate Payment Failed</span>
                    </button>
                </form>
            </div>

            <div class="pt-3 border-t border-black/10 flex items-center justify-between text-xs text-slate-500">
                <a href="{{ route('checkout') }}" class="hover:text-[#ED1C24] font-semibold">← Back to Checkout</a>
                <span>Encrypted {{ ucfirst($gwKey) }} Bridge</span>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const okForm = document.getElementById('sim-success-form');
    const okBtn = document.getElementById('sim-success-btn');
    if (okForm && okBtn) {
        okForm.addEventListener('submit', (e) => {
            if (okForm.dataset.submitted === '1') return;
            e.preventDefault();
            okForm.dataset.submitted = '1';
            okBtn.disabled = true;
            okBtn.innerHTML = '<span class="inline-flex items-center gap-2"><span class="size-4 rounded-full border-2 border-white border-t-transparent animate-spin"></span> Verifying with PhonePe...</span>';
            setTimeout(() => okForm.submit(), 420);
        });
    }
});
</script>
@endsection
