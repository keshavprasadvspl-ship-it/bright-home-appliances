@extends('admin.layout')

@section('title', 'Orders, Inquiries & Warranty Center')
@section('page_title', 'Orders, Bulk Inquiries & Warranty Center')

@section('content')
<div class="space-y-8">
    <!-- Storefront Orders -->
    <div data-admin-filter-group class="p-6 rounded-2xl bg-[#1E293B] border border-slate-800">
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
            <div class="mb-4 flex flex-wrap items-center gap-2.5">
                <input type="search" data-filter-search placeholder="Search order #, customer, phone, city, item..." class="flex-1 min-w-[200px] px-3 py-1.5 rounded-lg bg-slate-900 border border-slate-700 text-xs text-white placeholder-slate-400">
                <select data-filter-select="status" class="px-2.5 py-1.5 rounded-lg bg-slate-900 border border-slate-700 text-xs text-white">
                    <option value="all">All Statuses</option>
                    @foreach(['pending', 'confirmed', 'shipped', 'delivered', 'cancelled'] as $stOpt)
                        <option value="{{ $stOpt }}">{{ ucfirst($stOpt) }}</option>
                    @endforeach
                </select>
                <span data-filter-count class="text-[11px] font-mono px-2 py-1 rounded bg-slate-800 text-slate-300 border border-slate-700"></span>
                <button type="button" data-filter-reset class="px-2.5 py-1.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-xs text-slate-300 border border-slate-700 cursor-pointer">Reset</button>
            </div>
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
                            <tr data-filter-item
                                data-search="{{ ($order['order_number'] ?? '') . ' ' . ($cust['first_name'] ?? '') . ' ' . ($cust['last_name'] ?? '') . ' ' . ($cust['phone'] ?? '') . ' ' . ($cust['city'] ?? '') . ' ' . ($order['payment_method'] ?? '') }}"
                                data-filter-status="{{ strtolower($order['status'] ?? 'pending') }}">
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
                                    <div class="flex flex-wrap items-center gap-2">
                                        <a href="{{ route('admin.orders.invoice', $order['order_number']) }}" target="_blank" class="px-2.5 py-1 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-100 border border-slate-700 text-[11px] font-semibold">
                                            Invoice
                                        </a>
                                        <form action="{{ route('admin.orders.status', $order['order_number']) }}" method="POST" class="flex items-center gap-2">
                                            @csrf
                                            <select name="status" class="px-2 py-1 rounded-lg bg-slate-900 border border-slate-700 text-xs text-white">
                                                @foreach(['pending', 'confirmed', 'shipped', 'delivered', 'cancelled'] as $st)
                                                    <option value="{{ $st }}" {{ ($order['status'] ?? 'pending') === $st ? 'selected' : '' }}>{{ ucfirst($st) }}</option>
                                                @endforeach
                                            </select>
                                            <button type="submit" class="px-2.5 py-1 rounded-lg bg-red-600 hover:bg-red-500 text-white text-[11px] font-semibold cursor-pointer">Save</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                        <tr data-filter-empty class="hidden">
                            <td colspan="6" class="py-8 text-center text-xs text-slate-400">No orders match your search/status filter.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Bulk Inquiries -->
        <div data-admin-filter-group class="p-6 rounded-2xl bg-[#1E293B] border border-slate-800">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                <h3 class="text-base font-bold text-white">Institutional &amp; Bulk Inquiries ({{ count($bulkInquiries) }})</h3>
                <span data-filter-count class="text-[11px] font-mono px-2 py-0.5 rounded bg-slate-800 text-slate-300 border border-slate-700"></span>
            </div>
            @if(empty($bulkInquiries))
                <p class="text-xs text-slate-400">No bulk order inquiries received yet.</p>
            @else
                <div class="flex flex-wrap items-center gap-2 mb-3">
                    <input type="search" data-filter-search placeholder="Search company, contact, notes..." class="flex-1 min-w-[150px] px-3 py-1.5 rounded-lg bg-slate-900 border border-slate-700 text-xs text-white placeholder-slate-400">
                    <select data-filter-select="status" class="px-2.5 py-1.5 rounded-lg bg-slate-900 border border-slate-700 text-xs text-white">
                        <option value="all">All Status</option>
                        <option value="new">New</option>
                        <option value="quoted">Quoted</option>
                        <option value="closed">Closed</option>
                    </select>
                    <button type="button" data-filter-reset class="px-2.5 py-1.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-xs text-slate-300 border border-slate-700 cursor-pointer">Reset</button>
                </div>
                <div class="space-y-3">
                    @foreach($bulkInquiries as $inq)
                        <div data-filter-item data-search="{{ ($inq['company'] ?? '') . ' ' . ($inq['name'] ?? '') . ' ' . ($inq['phone'] ?? '') . ' ' . ($inq['email'] ?? '') }}" data-filter-status="{{ strtolower($inq['status'] ?? 'new') }}" class="p-4 rounded-xl bg-slate-900/70 border border-slate-800 flex flex-col gap-2">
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
                    <div data-filter-empty class="hidden py-6 text-center text-xs text-slate-400">No bulk inquiries match your filter.</div>
                </div>
            @endif
        </div>

        <!-- Contact Messages -->
        <div data-admin-filter-group class="p-6 rounded-2xl bg-[#1E293B] border border-slate-800">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                <h3 class="text-base font-bold text-white">Contact Messages ({{ count($contacts) }})</h3>
                <span data-filter-count class="text-[11px] font-mono px-2 py-0.5 rounded bg-slate-800 text-slate-300 border border-slate-700"></span>
            </div>
            @if(empty($contacts))
                <p class="text-xs text-slate-400">No contact messages submitted yet.</p>
            @else
                <div class="flex items-center gap-2 mb-3">
                    <input type="search" data-filter-search placeholder="Search sender, email, message..." class="flex-1 px-3 py-1.5 rounded-lg bg-slate-900 border border-slate-700 text-xs text-white placeholder-slate-400">
                    <button type="button" data-filter-reset class="px-2.5 py-1.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-xs text-slate-300 border border-slate-700 cursor-pointer">Reset</button>
                </div>
                <div class="space-y-3">
                    @foreach($contacts as $msg)
                        <div data-filter-item data-search="{{ ($msg['name'] ?? '') . ' ' . ($msg['email'] ?? '') . ' ' . ($msg['phone'] ?? '') . ' ' . ($msg['message'] ?? '') }}" class="p-4 rounded-xl bg-slate-900/70 border border-slate-800 space-y-2">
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
                    <div data-filter-empty class="hidden py-6 text-center text-xs text-slate-400">No contact messages match your search.</div>
                </div>
            @endif
        </div>
    </div>

    <!-- Warranty Registrations -->
    <div data-admin-filter-group class="p-6 rounded-2xl bg-[#1E293B] border border-slate-800">
        <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
            <h3 class="text-base font-bold text-white">Warranty Registrations ({{ count($warranties) }})</h3>
            <span data-filter-count class="text-[11px] font-mono px-2 py-0.5 rounded bg-slate-800 text-slate-300 border border-slate-700"></span>
        </div>
        @if(empty($warranties))
            <p class="text-xs text-slate-400">No warranty certificates registered yet.</p>
        @else
            <div class="flex items-center gap-2 mb-3">
                <input type="search" data-filter-search placeholder="Search serial #, customer, product, order ID..." class="flex-1 max-w-md px-3 py-1.5 rounded-lg bg-slate-900 border border-slate-700 text-xs text-white placeholder-slate-400">
                <button type="button" data-filter-reset class="px-2.5 py-1.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-xs text-slate-300 border border-slate-700 cursor-pointer">Reset</button>
            </div>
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
                            <tr data-filter-item data-search="{{ ($w['serial_number'] ?? '') . ' ' . ($w['customer_name'] ?? '') . ' ' . ($w['product_name'] ?? '') . ' ' . ($w['order_id'] ?? '') }}">
                                <td class="py-2.5 pr-4 font-mono font-bold text-emerald-300">{{ $w['serial_number'] ?? '-' }}</td>
                                <td class="py-2.5 pr-4 text-white">{{ $w['customer_name'] ?? '' }}</td>
                                <td class="py-2.5 pr-4 text-slate-300">{{ $w['product_name'] ?? '' }}</td>
                                <td class="py-2.5 pr-4 font-mono text-slate-400">{{ $w['order_id'] ?? '' }}</td>
                                <td class="py-2.5 text-slate-400">{{ $w['issued_at'] ?? '' }}</td>
                            </tr>
                        @endforeach
                        <tr data-filter-empty class="hidden">
                            <td colspan="5" class="py-6 text-center text-xs text-slate-400">No warranty registrations match your search.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
