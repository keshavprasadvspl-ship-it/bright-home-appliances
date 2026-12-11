@extends('admin.layout')

@section('title', 'Orders, Inquiries & Warranty Center')
@section('page_title', 'Orders, Bulk Inquiries & Warranty Center')

@section('content')
<div class="space-y-8">
    <!-- Storefront Orders -->
    <div class="p-6 rounded-2xl bg-[#1E293B] border border-slate-800">
        <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
            <div>
                <h3 class="text-base font-bold text-white">Customer Orders ({{ count($orders) }})</h3>
                <p class="text-xs text-slate-400">Orders placed through checkout with instant fulfillment status tracking.</p>
            </div>
            <a href="{{ route('admin.orders.export') }}" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-semibold">
                Export Orders CSV
            </a>
        </div>

        @if(empty($orders))
            <p class="text-xs text-slate-400 py-4">No orders have been placed yet.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="text-slate-400 border-b border-slate-800">
                        <tr>
                            <th class="py-2.5 pr-4">Order #</th>
                            <th class="py-2.5 pr-4">Customer</th>
                            <th class="py-2.5 pr-4">Items</th>
                            <th class="py-2.5 pr-4">Total</th>
                            <th class="py-2.5 pr-4">Status</th>
                            <th class="py-2.5">Update</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/70">
                        @foreach($orders as $order)
                            @php($cust = $order['customer'] ?? [])
                            <tr>
                                <td class="py-3 pr-4">
                                    <div class="font-bold text-white font-mono">{{ $order['order_number'] ?? '-' }}</div>
                                    <div class="text-[11px] text-slate-400">{{ $order['date'] ?? '' }}</div>
                                </td>
                                <td class="py-3 pr-4">
                                    <div class="font-semibold text-slate-200">{{ trim(($cust['first_name'] ?? '') . ' ' . ($cust['last_name'] ?? '')) }}</div>
                                    <div class="text-[11px] text-slate-400">{{ $cust['phone'] ?? '' }} • {{ $cust['city'] ?? '' }}</div>
                                </td>
                                <td class="py-3 pr-4 text-slate-300">
                                    @foreach(($order['items'] ?? []) as $item)
                                        <div>{{ $item['name'] ?? 'Item' }} × {{ $item['quantity'] ?? 1 }}</div>
                                    @endforeach
                                </td>
                                <td class="py-3 pr-4 font-bold text-white whitespace-nowrap">
                                    Rs. {{ number_format((float) ($order['total'] ?? 0)) }}
                                    <div class="text-[10px] font-normal text-slate-400 uppercase">{{ $order['payment_method'] ?? '' }}</div>
                                </td>
                                <td class="py-3 pr-4">
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase bg-slate-800 text-slate-200 border border-slate-700">
                                        {{ $order['status'] ?? 'pending' }}
                                    </span>
                                </td>
                                <td class="py-3">
                                    <form action="{{ route('admin.orders.status', $order['order_number']) }}" method="POST" class="flex items-center gap-2">
                                        @csrf
                                        <select name="status" class="px-2 py-1 rounded-lg bg-slate-900 border border-slate-700 text-xs text-white">
                                            @foreach(['pending', 'confirmed', 'shipped', 'delivered', 'cancelled'] as $st)
                                                <option value="{{ $st }}" {{ ($order['status'] ?? 'pending') === $st ? 'selected' : '' }}>{{ ucfirst($st) }}</option>
                                            @endforeach
                                        </select>
                                        <button type="submit" class="px-2.5 py-1 rounded-lg bg-red-600 hover:bg-red-500 text-white text-[11px] font-semibold cursor-pointer">Save</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Bulk Inquiries -->
        <div class="p-6 rounded-2xl bg-[#1E293B] border border-slate-800">
            <h3 class="text-base font-bold text-white mb-4">Institutional &amp; Bulk Inquiries ({{ count($bulkInquiries) }})</h3>
            @if(empty($bulkInquiries))
                <p class="text-xs text-slate-400">No bulk order inquiries received yet.</p>
            @else
                <div class="space-y-3">
                    @foreach($bulkInquiries as $inq)
                        <div class="p-4 rounded-xl bg-slate-900/70 border border-slate-800 flex flex-col gap-2">
                            <div class="flex items-center justify-between gap-2">
                                <div>
                                    <div class="text-sm font-bold text-white">{{ $inq['company'] ?? 'Buyer' }}</div>
                                    <div class="text-xs text-slate-400">{{ $inq['name'] ?? '' }} • {{ $inq['phone'] ?? '' }} • {{ $inq['email'] ?? '' }}</div>
                                </div>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase bg-amber-500/15 text-amber-300">{{ $inq['quantity'] ?? '' }} units</span>
                            </div>
                            @if(!empty($inq['notes']))
                                <p class="text-xs text-slate-300">{{ $inq['notes'] }}</p>
                            @endif
                            <form action="{{ route('admin.bulk.status', $inq['id']) }}" method="POST" class="flex items-center justify-between pt-2 border-t border-slate-800/80 text-xs">
                                @csrf
                                <span class="text-slate-400">{{ $inq['created_at'] ?? '' }}</span>
                                <div class="flex items-center gap-2">
                                    <select name="status" class="px-2 py-1 rounded-lg bg-slate-900 border border-slate-700 text-xs text-white">
                                        @foreach(['new', 'quoted', 'closed'] as $st)
                                            <option value="{{ $st }}" {{ ($inq['status'] ?? 'new') === $st ? 'selected' : '' }}>{{ ucfirst($st) }}</option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="px-2.5 py-1 rounded-lg bg-slate-800 hover:bg-slate-700 text-white border border-slate-700 cursor-pointer">Update</button>
                                </div>
                            </form>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Contact Messages -->
        <div class="p-6 rounded-2xl bg-[#1E293B] border border-slate-800">
            <h3 class="text-base font-bold text-white mb-4">Contact Messages ({{ count($contacts) }})</h3>
            @if(empty($contacts))
                <p class="text-xs text-slate-400">No contact messages submitted yet.</p>
            @else
                <div class="space-y-3">
                    @foreach($contacts as $msg)
                        <div class="p-4 rounded-xl bg-slate-900/70 border border-slate-800 space-y-2">
                            <div class="flex items-center justify-between">
                                <div>
                                    <div class="text-sm font-bold text-white">{{ $msg['name'] ?? '' }}</div>
                                    <div class="text-xs text-slate-400">{{ $msg['phone'] ?? '' }} • {{ $msg['email'] ?? '' }}</div>
                                </div>
                                <form action="{{ route('admin.contacts.delete', $msg['id']) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="text-xs text-red-400 hover:text-red-300 cursor-pointer">Delete</button>
                                </form>
                            </div>
                            <p class="text-xs text-slate-300">{{ $msg['message'] ?? '' }}</p>
                            <div class="text-[11px] text-slate-500">{{ $msg['created_at'] ?? '' }}</div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <!-- Warranty Registrations -->
    <div class="p-6 rounded-2xl bg-[#1E293B] border border-slate-800">
        <h3 class="text-base font-bold text-white mb-4">Warranty Registrations ({{ count($warranties) }})</h3>
        @if(empty($warranties))
            <p class="text-xs text-slate-400">No warranty certificates registered yet.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="text-slate-400 border-b border-slate-800">
                        <tr>
                            <th class="py-2 pr-4">Serial #</th>
                            <th class="py-2 pr-4">Customer</th>
                            <th class="py-2 pr-4">Product</th>
                            <th class="py-2 pr-4">Order ID</th>
                            <th class="py-2">Issued At</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/70">
                        @foreach($warranties as $w)
                            <tr>
                                <td class="py-2.5 pr-4 font-mono font-bold text-emerald-300">{{ $w['serial_number'] ?? '-' }}</td>
                                <td class="py-2.5 pr-4 text-white">{{ $w['customer_name'] ?? '' }}</td>
                                <td class="py-2.5 pr-4 text-slate-300">{{ $w['product_name'] ?? '' }}</td>
                                <td class="py-2.5 pr-4 font-mono text-slate-400">{{ $w['order_id'] ?? '' }}</td>
                                <td class="py-2.5 text-slate-400">{{ $w['issued_at'] ?? '' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
