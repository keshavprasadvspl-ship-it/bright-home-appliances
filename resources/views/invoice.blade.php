<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tax Invoice {{ $invoice['invoice_number'] }} — {{ $invoice['seller']['legal_name'] }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css'])
    <style>
        @page {
            size: A4 portrait;
            margin: 6mm;
        }
        body {
            font-family: 'Inter', ui-sans-serif, system-ui, sans-serif;
            color: #111827 !important;
            background: #EEF0F3 !important;
            font-size: 11px !important;
            line-height: 1.35 !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
        .invoice-sheet {
            width: 100%;
            max-width: 210mm;
            margin: 0 auto;
            background: #FFFFFF !important;
            color: #111827 !important;
            box-shadow: 0 20px 50px rgba(15, 23, 42, 0.10);
        }
        .tabular-nums {
            font-variant-numeric: tabular-nums;
        }
        .print-break-avoid {
            break-inside: avoid;
            page-break-inside: avoid;
        }
        @media print {
            html, body {
                background: #FFFFFF !important;
                margin: 0 !important;
                padding: 0 !important;
                width: 100% !important;
                height: 100% !important;
                font-size: 10.5px !important;
                line-height: 1.32 !important;
            }
            .no-print {
                display: none !important;
            }
            .invoice-sheet {
                width: 100% !important;
                max-width: 100% !important;
                min-height: 281mm !important;
                height: 281mm !important;
                display: flex !important;
                flex-direction: column !important;
                box-shadow: none !important;
                border: 1px solid #94A3B8 !important;
                border-radius: 4px !important;
                margin: 0 !important;
                overflow: hidden !important;
                box-sizing: border-box !important;
                page-break-after: avoid !important;
                break-after: avoid !important;
            }
            .invoice-inner {
                flex: 1 1 auto !important;
                height: 100% !important;
                display: flex !important;
                flex-direction: column !important;
                justify-content: space-between !important;
                gap: 10px !important;
                padding: 14px 16px !important;
            }
            .invoice-table-wrap {
                flex: 1 1 auto !important;
                display: flex !important;
                flex-direction: column !important;
                overflow: visible !important;
            }
            .invoice-table-wrap table {
                height: 100% !important;
            }
            .invoice-filler-row {
                display: table-row !important;
                height: 100% !important;
            }
            .invoice-print-row {
                display: flex !important;
                flex-direction: row !important;
                align-items: flex-start !important;
                justify-content: space-between !important;
            }
            .invoice-print-grid {
                display: grid !important;
                grid-template-columns: repeat(12, minmax(0, 1fr)) !important;
            }
            .invoice-col-7 {
                grid-column: span 7 / span 7 !important;
            }
            .invoice-col-5 {
                grid-column: span 5 / span 5 !important;
            }
            .invoice-col-8 {
                grid-column: span 8 / span 8 !important;
            }
            .invoice-col-4 {
                grid-column: span 4 / span 4 !important;
                text-align: right !important;
                align-items: flex-end !important;
            }
            .invoice-bill-box {
                border-right: 1px solid #CBD5E1 !important;
                border-bottom: 0 !important;
            }
        }
    </style>
</head>
<body class="py-4 px-3 sm:px-5">

@php
    $seller = $invoice['seller'];
    $cust = $invoice['customer'];
    $isIntra = $invoice['is_intra_state'];
    $isExclusive = $invoice['gst_mode'] === 'exclusive';
    $paymentStatus = strtolower((string) ($order['payment_status'] ?? 'paid'));
    $statusBadge = match (true) {
        $paymentStatus === 'paid' => ['label' => 'PAID', 'cls' => 'bg-emerald-50 text-emerald-700 border-emerald-300'],
        $paymentStatus === 'failed' => ['label' => 'PAYMENT FAILED', 'cls' => 'bg-rose-50 text-rose-700 border-rose-300'],
        default => ['label' => 'COD / PENDING', 'cls' => 'bg-amber-50 text-amber-800 border-amber-300'],
    };
@endphp

<!-- Top Action Toolbar (Hidden in Print) -->
<div class="no-print max-w-[210mm] mx-auto mb-4 flex flex-wrap items-center justify-between gap-3 bg-slate-900 text-white px-4 py-3 rounded-xl shadow-lg">
    <div class="flex items-center gap-3">
        @if(!empty($isAdmin))
            <a href="{{ route('admin.orders') }}" class="px-3 py-1.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-xs font-semibold text-slate-200 border border-slate-700 transition-colors">
                ← Back to Admin Orders
            </a>
        @else
            <a href="{{ route('order.confirmation') }}" class="px-3 py-1.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-xs font-semibold text-slate-200 border border-slate-700 transition-colors">
                ← Back to Order
            </a>
        @endif
        <span class="text-xs font-mono text-slate-400 hidden sm:inline">{{ $invoice['invoice_number'] }}</span>
    </div>

    <div class="flex flex-wrap items-center gap-2.5">
        <label class="text-[11px] text-slate-400 flex items-center gap-1.5">
            <span>Copy:</span>
            <select id="invoice-copy-select" onchange="document.getElementById('invoice-copy-label').textContent = this.value" class="px-2.5 py-1.5 rounded-lg bg-slate-800 border border-slate-700 text-xs text-white font-semibold">
                <option value="ORIGINAL FOR RECIPIENT">Original for Recipient</option>
                <option value="DUPLICATE FOR TRANSPORTER">Duplicate for Transporter</option>
                <option value="TRIPLICATE FOR SUPPLIER">Triplicate for Supplier</option>
            </select>
        </label>
        <button type="button" onclick="printSinglePageInvoice()" class="px-4 py-1.5 rounded-lg bg-[#ED1C24] hover:bg-red-700 text-white text-xs font-bold uppercase tracking-wider cursor-pointer shadow transition-colors flex items-center gap-1.5">
            <span>🖨️ Print / Save A4 PDF</span>
        </button>
    </div>
</div>

<!-- Printable A4 Tax Invoice Sheet -->
<div id="invoice-sheet" class="invoice-sheet rounded-xl border border-slate-300 overflow-hidden">
    <div class="invoice-inner p-4 sm:p-5 space-y-3 text-[11px] leading-snug">

        <!-- 1. Seller Header & TAX INVOICE Banner -->
        <div class="invoice-print-row print-break-avoid flex flex-col sm:flex-row sm:items-start justify-between gap-3 pb-2.5 border-b-2 border-slate-900">
            <div class="space-y-1 max-w-md">
                <div class="flex items-center gap-2.5">
                    <img src="{{ asset($seller['logo_url']) }}" alt="{{ $seller['brand_name'] }}" class="h-8 w-auto object-contain">
                    <span class="px-2 py-0.5 rounded border border-slate-300 bg-slate-50 text-[9.5px] font-bold uppercase tracking-wider text-slate-700 whitespace-nowrap">
                        {{ !empty($seller['isi_number']) ? 'ISI Certified (' . $seller['isi_number'] . ')' : 'ISI Certified Quality' }}
                    </span>
                </div>
                <div class="text-xs font-extrabold uppercase tracking-tight text-slate-900 pt-0.5">
                    {{ $seller['legal_name'] }}
                </div>
                <p class="text-[10px] text-slate-600 leading-snug">
                    {{ $seller['address'] }}
                </p>
                <div class="flex flex-wrap gap-x-3 gap-y-0.5 text-[10px] text-slate-700">
                    <span><strong>GSTIN:</strong> <span class="font-mono font-bold text-slate-900">{{ $seller['gstin'] }}</span></span>
                    <span><strong>State:</strong> {{ $seller['state'] }} ({{ $seller['state_code'] }})</span>
                    @if(!empty($seller['phone']))<span><strong>Tel:</strong> {{ $seller['phone'] }}</span>@endif
                    @if(!empty($seller['email']))<span><strong>Email:</strong> {{ $seller['email'] }}</span>@endif
                </div>
            </div>

            <div class="sm:text-right print:text-right space-y-1 shrink-0">
                <div class="inline-block px-2 py-0.5 rounded bg-slate-900 text-white text-[9px] font-bold tracking-widest uppercase" id="invoice-copy-label">
                    ORIGINAL FOR RECIPIENT
                </div>
                <h1 class="text-xl sm:text-2xl font-extrabold tracking-tight text-[#ED1C24] uppercase leading-none">
                    TAX INVOICE
                </h1>
                <div>
                    <span class="inline-block px-2 py-0.5 rounded-full border text-[9px] font-bold tracking-wider uppercase {{ $statusBadge['cls'] }}">
                        {{ $statusBadge['label'] }}
                    </span>
                </div>
            </div>
        </div>

        <!-- 2. Invoice Metadata & Customer Address Grid -->
        <div class="invoice-print-grid print-break-avoid grid grid-cols-1 sm:grid-cols-12 border border-slate-300 rounded-lg overflow-hidden">
            <!-- Billed To / Shipped To -->
            <div class="invoice-col-7 invoice-bill-box sm:col-span-7 p-2.5 sm:border-r border-b sm:border-b-0 border-slate-300 space-y-0.5 bg-slate-50/60">
                <div class="text-[9.5px] font-bold uppercase tracking-wider text-slate-500">Billed &amp; Shipped To</div>
                <div class="text-xs font-bold text-slate-900">
                    {{ trim(($cust['first_name'] ?? '') . ' ' . ($cust['last_name'] ?? '')) ?: 'Valued Customer' }}
                </div>
                <p class="text-[10px] text-slate-700 leading-snug">
                    {{ $cust['address'] ?? '' }} — {{ $cust['city'] ?? '' }}{{ !empty($cust['state']) ? ', ' . $cust['state'] : '' }}{{ !empty($cust['pincode']) ? ' ' . $cust['pincode'] : '' }}
                </p>
                <div class="text-[10px] text-slate-700 flex flex-wrap gap-x-3 gap-y-0.5 pt-0.5">
                    @if(!empty($cust['phone']))<span><strong>Tel:</strong> {{ $cust['phone'] }}</span>@endif
                    @if(!empty($cust['email']))<span><strong>Email:</strong> {{ $cust['email'] }}</span>@endif
                </div>
                <div class="text-[10px] text-slate-700">
                    <strong>Place of Supply:</strong> {{ $invoice['place_of_supply'] }} ({{ $isIntra ? 'Intra-State: CGST + SGST' : 'Inter-State: IGST' }})
                </div>
            </div>

            <!-- Invoice Details -->
            <div class="invoice-col-5 sm:col-span-5 p-2.5 grid grid-cols-2 gap-y-1.5 gap-x-2 text-[10px] content-start">
                <div>
                    <span class="text-[9px] uppercase font-semibold text-slate-500 block">Invoice No.</span>
                    <span class="font-mono font-bold text-slate-900">{{ $invoice['invoice_number'] }}</span>
                </div>
                <div>
                    <span class="text-[9px] uppercase font-semibold text-slate-500 block">Order No.</span>
                    <span class="font-mono font-bold text-slate-900">{{ $order['order_number'] ?? '-' }}</span>
                </div>
                <div>
                    <span class="text-[9px] uppercase font-semibold text-slate-500 block">Invoice Date</span>
                    <span class="font-semibold text-slate-900">{{ $order['date'] ?? date('d M Y') }}</span>
                </div>
                <div>
                    <span class="text-[9px] uppercase font-semibold text-slate-500 block">Est. Delivery</span>
                    <span class="font-semibold text-slate-900">{{ $order['estimated_delivery'] ?? '-' }}</span>
                </div>
                <div class="col-span-2 pt-1 border-t border-slate-200 flex items-center justify-between gap-2 flex-wrap">
                    <span class="font-semibold text-slate-900">{{ $order['payment_method'] ?? 'Online Payment' }}</span>
                    @if(!empty($order['transaction_id']))
                        <span class="font-mono text-[9.5px] text-slate-600">Ref: {{ $order['transaction_id'] }}</span>
                    @endif
                </div>
            </div>
        </div>

        <!-- 3. Itemized Product & GST Breakdown Table -->
        <div class="invoice-table-wrap border border-slate-300 rounded-lg overflow-x-auto">
            <table class="w-full min-w-[600px] print:min-w-full text-left border-collapse text-[10px]">
                <thead>
                    <tr class="bg-slate-900 text-white uppercase tracking-wider text-[9px]">
                        <th class="py-1.5 px-1.5 w-6 text-center">#</th>
                        <th class="py-1.5 px-2">Item Description</th>
                        <th class="py-1.5 px-1.5 text-center">HSN</th>
                        <th class="py-1.5 px-1 text-center">Qty</th>
                        <th class="py-1.5 px-1.5 text-right">Rate (₹)</th>
                        <th class="py-1.5 px-1.5 text-right">Taxable (₹)</th>
                        <th class="py-1.5 px-1 text-center">GST</th>
                        @if($isIntra)
                            <th class="py-1.5 px-1.5 text-right">CGST (₹)</th>
                            <th class="py-1.5 px-1.5 text-right">SGST (₹)</th>
                        @else
                            <th class="py-1.5 px-1.5 text-right">IGST (₹)</th>
                        @endif
                        <th class="py-1.5 px-2 text-right">Total (₹)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @foreach($invoice['lines'] as $line)
                        @php
                            $rateStr = rtrim(rtrim(number_format($line['gst_rate'], 2), '0'), '.');
                            $halfRateStr = rtrim(rtrim(number_format($line['gst_rate'] / 2, 2), '0'), '.');
                        @endphp
                        <tr class="align-top">
                            <td class="py-1.5 px-1.5 text-center font-mono text-slate-500">{{ $line['sr'] }}</td>
                            <td class="py-1.5 px-2">
                                <div class="font-bold text-slate-900 leading-tight">{{ $line['name'] }}</div>
                                <div class="text-[9px] text-slate-500">
                                    @if(!empty($line['size'])) {{ $line['size'] }} @endif
                                    @if(!empty($line['sku'])) • {{ $line['sku'] }} @endif
                                    @if(!empty($line['series'])) • {{ $line['series'] }} @endif
                                    @if($line['discount'] > 0) • Disc: -₹{{ number_format($line['discount'], 2) }} @endif
                                </div>
                            </td>
                            <td class="py-1.5 px-1.5 text-center font-mono text-slate-700">{{ $line['hsn'] }}</td>
                            <td class="py-1.5 px-1 text-center font-semibold tabular-nums">{{ $line['qty'] }}</td>
                            <td class="py-1.5 px-1.5 text-right tabular-nums">{{ number_format($line['unit_price'], 2) }}</td>
                            <td class="py-1.5 px-1.5 text-right tabular-nums">{{ number_format($line['taxable'], 2) }}</td>
                            <td class="py-1.5 px-1 text-center font-mono font-semibold">{{ $rateStr }}%</td>
                            @if($isIntra)
                                <td class="py-1.5 px-1.5 text-right tabular-nums whitespace-nowrap">
                                    {{ number_format($line['cgst'], 2) }} <span class="text-[8.5px] text-slate-400">({{ $halfRateStr }}%)</span>
                                </td>
                                <td class="py-1.5 px-1.5 text-right tabular-nums whitespace-nowrap">
                                    {{ number_format($line['sgst'], 2) }} <span class="text-[8.5px] text-slate-400">({{ $halfRateStr }}%)</span>
                                </td>
                            @else
                                <td class="py-1.5 px-1.5 text-right tabular-nums whitespace-nowrap">
                                    {{ number_format($line['igst'], 2) }} <span class="text-[8.5px] text-slate-400">({{ $rateStr }}%)</span>
                                </td>
                            @endif
                            <td class="py-1.5 px-2 text-right font-bold text-slate-900 tabular-nums whitespace-nowrap">{{ number_format($line['total'], 2) }}</td>
                        </tr>
                    @endforeach
                    <tr class="invoice-filler-row hidden">
                        <td colspan="{{ $isIntra ? 10 : 9 }}" class="h-full p-0 border-0"></td>
                    </tr>
                </tbody>
                <tfoot>
                    <tr class="bg-slate-100 border-t-2 border-slate-300 font-bold text-slate-900 text-[10px]">
                        <td colspan="3" class="py-1.5 px-2 text-right uppercase text-[9px] text-slate-600">Items Subtotals</td>
                        <td class="py-1.5 px-1 text-center tabular-nums">{{ collect($invoice['lines'])->sum('qty') }}</td>
                        <td class="py-1.5 px-1.5"></td>
                        <td class="py-1.5 px-1.5 text-right tabular-nums">{{ number_format($invoice['taxable_total'], 2) }}</td>
                        <td class="py-1.5 px-1.5"></td>
                        @if($isIntra)
                            <td class="py-1.5 px-1.5 text-right tabular-nums">{{ number_format($invoice['cgst_total'], 2) }}</td>
                            <td class="py-1.5 px-1.5 text-right tabular-nums">{{ number_format($invoice['sgst_total'], 2) }}</td>
                        @else
                            <td class="py-1.5 px-1.5 text-right tabular-nums">{{ number_format($invoice['igst_total'], 2) }}</td>
                        @endif
                        <td class="py-1.5 px-2 text-right tabular-nums">{{ number_format(collect($invoice['lines'])->sum('total'), 2) }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <!-- 4. GST Rate-Wise Summary + Grand Totals -->
        <div class="invoice-print-grid print-break-avoid grid grid-cols-1 sm:grid-cols-12 gap-3 items-stretch">
            <!-- Left: Tax Slab Breakdown + Amount in Words -->
            <div class="invoice-col-7 sm:col-span-7 flex flex-col justify-between gap-2">
                @if(!empty($invoice['slabs']))
                    <div class="border border-slate-300 rounded-lg overflow-hidden">
                        <div class="bg-slate-100 px-2.5 py-1 text-[9.5px] font-bold uppercase tracking-wider text-slate-700 border-b border-slate-300">
                            GST Tax Summary ({{ $isExclusive ? 'Exclusive Pricing' : 'MRP Inclusive of GST' }})
                        </div>
                        <table class="w-full text-[10px] text-right">
                            <thead class="bg-slate-50 text-slate-500 text-[9px] border-b border-slate-200">
                                <tr>
                                    <th class="py-1 px-2 text-left">GST Slab</th>
                                    <th class="py-1 px-2">Taxable Value</th>
                                    @if($isIntra)
                                        <th class="py-1 px-2">CGST</th>
                                        <th class="py-1 px-2">SGST</th>
                                    @else
                                        <th class="py-1 px-2">IGST</th>
                                    @endif
                                    <th class="py-1 px-2">Total Tax</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-200 tabular-nums">
                                @foreach($invoice['slabs'] as $slab)
                                    <tr>
                                        <td class="py-1 px-2 text-left font-mono font-semibold">{{ rtrim(rtrim(number_format($slab['rate'], 2), '0'), '.') }}% GST</td>
                                        <td class="py-1 px-2">₹{{ number_format($slab['taxable'], 2) }}</td>
                                        @if($isIntra)
                                            <td class="py-1 px-2">₹{{ number_format($slab['cgst'], 2) }}</td>
                                            <td class="py-1 px-2">₹{{ number_format($slab['sgst'], 2) }}</td>
                                        @else
                                            <td class="py-1 px-2">₹{{ number_format($slab['igst'], 2) }}</td>
                                        @endif
                                        <td class="py-1 px-2 font-bold">₹{{ number_format($slab['gst'], 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif

                <div class="p-2 rounded-lg bg-slate-50 border border-slate-300">
                    <span class="text-[9px] uppercase font-bold tracking-wider text-slate-500 block">Amount Chargeable (in Words)</span>
                    <span class="text-[11px] font-bold text-slate-900">{{ $invoice['amount_in_words'] }}</span>
                </div>
            </div>

            <!-- Right: Summary Totals -->
            <div class="invoice-col-5 sm:col-span-5 border border-slate-300 rounded-lg p-2.5 flex flex-col justify-between bg-slate-50/70 space-y-1.5 text-[10px]">
                <div class="space-y-1">
                    <div class="flex justify-between text-slate-600">
                        <span>Items Gross Subtotal</span>
                        <span class="font-semibold text-slate-900 tabular-nums">₹{{ number_format($invoice['subtotal'], 2) }}</span>
                    </div>
                    @if($invoice['discount'] > 0)
                        <div class="flex justify-between text-emerald-700 font-medium">
                            <span>Promo Discount</span>
                            <span class="tabular-nums">-₹{{ number_format($invoice['discount'], 2) }}</span>
                        </div>
                    @endif
                    <div class="flex justify-between text-slate-600 border-t border-dashed border-slate-300 pt-1">
                        <span>Total Taxable Value</span>
                        <span class="font-semibold text-slate-900 tabular-nums">₹{{ number_format($invoice['taxable_total'], 2) }}</span>
                    </div>
                    @if($isIntra)
                        <div class="flex justify-between text-slate-600">
                            <span>CGST {{ $isExclusive ? '(Added)' : '(Incl.)' }}</span>
                            <span class="font-semibold text-slate-900 tabular-nums">₹{{ number_format($invoice['cgst_total'], 2) }}</span>
                        </div>
                        <div class="flex justify-between text-slate-600">
                            <span>SGST {{ $isExclusive ? '(Added)' : '(Incl.)' }}</span>
                            <span class="font-semibold text-slate-900 tabular-nums">₹{{ number_format($invoice['sgst_total'], 2) }}</span>
                        </div>
                    @else
                        <div class="flex justify-between text-slate-600">
                            <span>IGST {{ $isExclusive ? '(Added)' : '(Incl.)' }}</span>
                            <span class="font-semibold text-slate-900 tabular-nums">₹{{ number_format($invoice['igst_total'], 2) }}</span>
                        </div>
                    @endif
                    <div class="flex justify-between text-slate-600">
                        <span>Shipping &amp; Packaging</span>
                        <span class="font-semibold text-slate-900 tabular-nums">{{ $invoice['shipping'] <= 0 ? 'FREE' : '₹' . number_format($invoice['shipping'], 2) }}</span>
                    </div>
                    @if(abs($invoice['round_off'] ?? 0) >= 0.01)
                        <div class="flex justify-between text-slate-500">
                            <span>Rounding Adj.</span>
                            <span class="tabular-nums">{{ ($invoice['round_off'] > 0 ? '+' : '') . '₹' . number_format($invoice['round_off'], 2) }}</span>
                        </div>
                    @endif
                </div>

                <div class="border-t-2 border-slate-900 pt-1.5 flex justify-between items-baseline">
                    <span class="text-[11px] font-extrabold uppercase tracking-wider text-slate-900">Grand Total</span>
                    <span class="text-lg font-extrabold text-[#ED1C24] tabular-nums">₹{{ number_format($invoice['grand_total'], 2) }}</span>
                </div>
            </div>
        </div>

        <!-- 5. Declaration, Warranty & Signatory -->
        <div class="invoice-print-grid print-break-avoid grid grid-cols-1 sm:grid-cols-12 gap-3 pt-2 border-t border-slate-300 text-[9.5px] text-slate-600">
            <div class="invoice-col-8 sm:col-span-8 space-y-1">
                <div>
                    <strong class="uppercase text-slate-800 block">Declaration &amp; Warranty Terms:</strong>
                    <p class="leading-snug">{{ $seller['terms'] }} Backed by {{ $seller['warranty_years'] }}-Year Manufacturer Replacement Warranty on manufacturing defects. We declare that this invoice shows the actual price of the goods described and that all particulars are true and correct.</p>
                </div>
            </div>
            <div class="invoice-col-4 sm:col-span-4 sm:text-right flex flex-col justify-between items-start sm:items-end border-t sm:border-t-0 pt-1.5 sm:pt-0 border-slate-200">
                <div class="font-bold text-slate-900 text-[10px]">For {{ $seller['legal_name'] }}</div>
                <div class="my-1.5 text-[9px] font-mono text-emerald-700 border border-emerald-300 bg-emerald-50 px-2 py-0.5 rounded">
                    VERIFIED ELECTRONICALLY
                </div>
                <div class="text-[9.5px] text-slate-500">Authorised Signatory</div>
            </div>
        </div>

        <div class="text-center text-[9.5px] text-slate-400 pt-1.5 border-t border-slate-200">
            This is a computer-generated GST Tax Invoice and does not require a physical signature. Thank you for choosing {{ $seller['brand_name'] }}!
        </div>
    </div>
</div>

<script>
    function applyA4SinglePageFit() {
        const sheet = document.getElementById('invoice-sheet');
        if (!sheet) return;
        sheet.style.zoom = '';
        sheet.style.height = '';
        sheet.style.minHeight = '';
        // A4 printable height at 96 DPI (~283mm minus 12mm margin) is ~1040px
        const maxA4HeightPx = 1040;
        const naturalHeight = sheet.scrollHeight;
        if (naturalHeight > maxA4HeightPx) {
            sheet.style.height = 'auto';
            sheet.style.minHeight = '0';
            const scale = Math.max(0.62, Math.floor((maxA4HeightPx / naturalHeight) * 100) / 100);
            sheet.style.zoom = String(scale);
        }
    }

    function resetA4Scale() {
        const sheet = document.getElementById('invoice-sheet');
        if (sheet) {
            sheet.style.zoom = '';
            sheet.style.height = '';
            sheet.style.minHeight = '';
        }
    }

    function printSinglePageInvoice() {
        applyA4SinglePageFit();
        window.print();
    }

    window.addEventListener('beforeprint', applyA4SinglePageFit);
    window.addEventListener('afterprint', resetA4Scale);
</script>

</body>
</html>
