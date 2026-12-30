@extends('layouts.app')

@section('title', 'My Account — Orders, Invoices & Warranties — ' . ($settings['brand_name'] ?? 'Bright Home Appliances'))

@section('content')
<div class="w-full max-w-[1280px] mx-auto px-4 sm:px-6 md:px-8 py-6 md:py-10 space-y-6">

    <!-- Page Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 pb-5 border-b border-[#252525]/10">
        <div>
            <span class="inline-flex items-center gap-1.5 px-3 py-0.5 rounded-full text-[11px] font-bold uppercase tracking-wider bg-[#FEF9C3] text-[#854D0E] border border-[#FACC15]/60 mb-2">
                👤 Customer &amp; Buyer Portal
            </span>
            <h1 class="text-title-lg text-[#1F2937]">
                @if($buyer)
                    Welcome, {{ $buyer['first_name'] ?: 'Customer' }}{{ !empty($buyer['last_name']) ? ' ' . $buyer['last_name'] : '' }}
                @else
                    Orders, Tracking &amp; Warranty Portal
                @endif
            </h1>
            <p class="text-xs sm:text-sm text-[#52525B] mt-1">
                @if($buyer)
                    Viewing history linked to <strong>{{ $buyer['email'] }}</strong>
                    @if(!empty($buyer['phone']))
                        • <span>{{ $buyer['phone'] }}</span>
                    @endif
                    @if(!empty($buyer['is_registered_account']))
                        <span class="ml-1.5 inline-flex items-center px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-[10px] font-bold uppercase">Verified Account</span>
                    @else
                        <span class="ml-1.5 inline-flex items-center px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 text-[10px] font-bold uppercase">Guest Lookup Session</span>
                    @endif
                @else
                    Track live order status, download A4 GST tax invoices, and access your {{ $settings['warranty_years'] ?? 5 }}-year warranty certificates anytime.
                @endif
            </p>
        </div>

        @if($buyer)
            <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                <a href="{{ route('warranty') }}" class="px-4 py-2 rounded-xl bg-white hover:bg-[#FEF9C3] text-[#1F2937] border border-[#252525]/15 text-xs font-bold uppercase tracking-wider transition-colors shadow-xs">
                    + Register Warranty
                </a>
                <a href="{{ route('catalog') }}" class="px-4 py-2 rounded-xl bg-[#252525] hover:bg-[#E4000F] text-white text-xs font-bold uppercase tracking-wider transition-colors shadow-xs">
                    Browse Catalog
                </a>
                <form action="{{ route('buyer.logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="px-4 py-2 rounded-xl bg-rose-50 hover:bg-rose-600 text-rose-700 hover:text-white border border-rose-200 text-xs font-bold uppercase tracking-wider transition-colors cursor-pointer">
                        Sign Out
                    </button>
                </form>
            </div>
        @endif
    </div>

    <!-- Flash Notifications -->
    @if(session('success'))
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs sm:text-sm font-semibold flex items-center gap-2 shadow-xs">
            <span>✅</span>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs sm:text-sm space-y-1 shadow-xs">
            @foreach($errors->all() as $error)
                <p class="font-semibold">⚠️ {{ $error }}</p>
            @endforeach
        </div>
    @endif

    @if(!$buyer)
        <!-- AUTHENTICATION / GUEST LOOKUP LANDING -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

            <!-- Left Column: Account Sign In & Registration -->
            <div class="lg:col-span-7 p-6 sm:p-8 rounded-2xl bg-white border border-[#252525]/10 shadow-lg space-y-6">
                <div class="flex items-center gap-2 border-b border-[#252525]/10 pb-3" id="buyer-auth-tabs">
                    <button type="button" data-auth-tab="signin" class="auth-tab-btn px-4 py-2 rounded-xl text-xs font-bold uppercase tracking-wider bg-[#E4000F] text-white cursor-pointer transition-all">
                        Sign In
                    </button>
                    <button type="button" data-auth-tab="register" class="auth-tab-btn px-4 py-2 rounded-xl text-xs font-bold uppercase tracking-wider bg-[#F8FAFC] text-[#1F2937] hover:bg-black/5 cursor-pointer transition-all">
                        Create Buyer Account
                    </button>
                </div>

                <!-- Sign In Form -->
                <form action="{{ route('buyer.login') }}" method="POST" id="auth-panel-signin" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs uppercase font-heading font-bold tracking-wider text-[#1F2937] mb-1.5">Email Address</label>
                        <input type="email" name="email" value="{{ old('email') }}" required placeholder="you@example.com" class="w-full px-4 py-2.5 rounded-xl border border-[#252525]/20 bg-[#F8FAFC] text-sm focus:outline-none focus:ring-2 focus:ring-[#E4000F]">
                    </div>
                    <div>
                        <label class="block text-xs uppercase font-heading font-bold tracking-wider text-[#1F2937] mb-1.5">Password</label>
                        <input type="password" name="password" required placeholder="••••••••" class="w-full px-4 py-2.5 rounded-xl border border-[#252525]/20 bg-[#F8FAFC] text-sm focus:outline-none focus:ring-2 focus:ring-[#E4000F]">
                    </div>
                    <button type="submit" class="w-full py-3 rounded-xl bg-[#E4000F] hover:bg-red-700 text-white font-heading text-base uppercase tracking-wider font-bold cursor-pointer shadow-md transition-all">
                        Sign In to Buyer Portal →
                    </button>
                    <p class="text-[11px] text-[#52525B]">
                        Checked out earlier as a guest? Use the <strong>Quick Order &amp; Warranty Lookup</strong> on the right — or create an account with the same email to link your past orders automatically.
                    </p>
                </form>

                <!-- Register Form -->
                <form action="{{ route('buyer.register') }}" method="POST" id="auth-panel-register" class="hidden space-y-4">
                    @csrf
                    <input type="hidden" name="_form" value="register">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs uppercase font-heading font-bold tracking-wider text-[#1F2937] mb-1.5">First Name *</label>
                            <input type="text" name="first_name" value="{{ old('first_name') }}" required placeholder="First name" class="w-full px-4 py-2.5 rounded-xl border border-[#252525]/20 bg-[#F8FAFC] text-sm focus:outline-none focus:ring-2 focus:ring-[#E4000F]">
                        </div>
                        <div>
                            <label class="block text-xs uppercase font-heading font-bold tracking-wider text-[#1F2937] mb-1.5">Last Name</label>
                            <input type="text" name="last_name" value="{{ old('last_name') }}" placeholder="Last name" class="w-full px-4 py-2.5 rounded-xl border border-[#252525]/20 bg-[#F8FAFC] text-sm focus:outline-none focus:ring-2 focus:ring-[#E4000F]">
                        </div>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs uppercase font-heading font-bold tracking-wider text-[#1F2937] mb-1.5">Email Address *</label>
                            <input type="email" name="email" value="{{ old('email') }}" required placeholder="you@example.com" class="w-full px-4 py-2.5 rounded-xl border border-[#252525]/20 bg-[#F8FAFC] text-sm focus:outline-none focus:ring-2 focus:ring-[#E4000F]">
                        </div>
                        <div>
                            <label class="block text-xs uppercase font-heading font-bold tracking-wider text-[#1F2937] mb-1.5">Phone Number *</label>
                            <input type="tel" name="phone" value="{{ old('phone') }}" required placeholder="+91 98XXXXXXXX" class="w-full px-4 py-2.5 rounded-xl border border-[#252525]/20 bg-[#F8FAFC] text-sm focus:outline-none focus:ring-2 focus:ring-[#E4000F]">
                        </div>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs uppercase font-heading font-bold tracking-wider text-[#1F2937] mb-1.5">Password (min 6 chars) *</label>
                            <input type="password" name="password" required minlength="6" placeholder="Create password" class="w-full px-4 py-2.5 rounded-xl border border-[#252525]/20 bg-[#F8FAFC] text-sm focus:outline-none focus:ring-2 focus:ring-[#E4000F]">
                        </div>
                        <div>
                            <label class="block text-xs uppercase font-heading font-bold tracking-wider text-[#1F2937] mb-1.5">Confirm Password *</label>
                            <input type="password" name="password_confirmation" required minlength="6" placeholder="Confirm password" class="w-full px-4 py-2.5 rounded-xl border border-[#252525]/20 bg-[#F8FAFC] text-sm focus:outline-none focus:ring-2 focus:ring-[#E4000F]">
                        </div>
                    </div>
                    <button type="submit" class="w-full py-3 rounded-xl bg-[#252525] hover:bg-[#E4000F] text-white font-heading text-base uppercase tracking-wider font-bold cursor-pointer shadow-md transition-all">
                        Create Buyer Account &amp; Link Orders →
                    </button>
                </form>
            </div>

            <!-- Right Column: Instant Passwordless Guest Lookup -->
            <div class="lg:col-span-5 p-6 sm:p-8 rounded-2xl bg-[#FEF9E7] border border-[#FACC15]/60 shadow-lg space-y-5">
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-widest text-[#B45309] block">No Password Required</span>
                    <h2 class="font-heading text-2xl font-bold text-[#1F2937] mt-1">Quick Order &amp; Warranty Lookup</h2>
                    <p class="text-xs text-[#4B5563] mt-1 leading-relaxed">
                        Already placed an order or registered a warranty as a guest? Enter your email along with your Phone Number or Order ID (<code class="px-1.5 py-0.5 rounded bg-black/10 font-mono text-[11px]">BRIGHT-XXXXXX</code>) to view all your orders, invoices, and certificates instantly.
                    </p>
                </div>

                <form action="{{ route('buyer.lookup') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs uppercase font-heading font-bold tracking-wider text-[#1F2937] mb-1.5">Email Used on Order / Warranty *</label>
                        <input type="email" name="lookup_email" value="{{ old('lookup_email') }}" required placeholder="you@example.com" class="w-full px-4 py-2.5 rounded-xl border border-[#252525]/20 bg-white text-sm focus:outline-none focus:ring-2 focus:ring-[#E4000F]">
                    </div>
                    <div>
                        <label class="block text-xs uppercase font-heading font-bold tracking-wider text-[#1F2937] mb-1.5">Phone Number OR Order ID / Serial *</label>
                        <input type="text" name="lookup_secret" required placeholder="e.g. 9820012345 or BRIGHT-050E98" class="w-full px-4 py-2.5 rounded-xl border border-[#252525]/20 bg-white text-sm focus:outline-none focus:ring-2 focus:ring-[#E4000F]">
                    </div>
                    <button type="submit" class="w-full py-3 rounded-xl bg-[#252525] hover:bg-[#E4000F] text-white font-heading text-base uppercase tracking-wider font-bold cursor-pointer shadow-md transition-all">
                        Find My Orders &amp; Warranties →
                    </button>
                </form>
            </div>
        </div>

        <script>
            (function () {
                const btns = document.querySelectorAll('[data-auth-tab]');
                const signinPanel = document.getElementById('auth-panel-signin');
                const regPanel = document.getElementById('auth-panel-register');
                const activate = (key) => {
                    btns.forEach(b => {
                        const isActive = b.getAttribute('data-auth-tab') === key;
                        b.classList.toggle('bg-[#E4000F]', isActive);
                        b.classList.toggle('text-white', isActive);
                        b.classList.toggle('bg-[#F8FAFC]', !isActive);
                        b.classList.toggle('text-[#1F2937]', !isActive);
                    });
                    if (signinPanel) signinPanel.classList.toggle('hidden', key !== 'signin');
                    if (regPanel) regPanel.classList.toggle('hidden', key !== 'register');
                };
                btns.forEach(b => b.addEventListener('click', () => activate(b.getAttribute('data-auth-tab'))));
                @if($errors->has('register') || old('_form') === 'register')
                    activate('register');
                @endif
            })();
        </script>
    @else
        <!-- AUTHENTICATED / VERIFIED BUYER DASHBOARD -->

        <!-- 1. KPI Summary Strip -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="p-4 sm:p-5 rounded-2xl bg-white border border-[#252525]/10 shadow-xs">
                <span class="text-[11px] font-bold uppercase tracking-wider text-[#686868] block">Total Orders</span>
                <span class="font-heading text-3xl font-extrabold text-[#1F2937] mt-1 block tabular-nums">{{ $stats['total_orders'] }}</span>
            </div>
            <div class="p-4 sm:p-5 rounded-2xl bg-white border border-[#252525]/10 shadow-xs">
                <span class="text-[11px] font-bold uppercase tracking-wider text-[#686868] block">Delivered Orders</span>
                <span class="font-heading text-3xl font-extrabold text-emerald-700 mt-1 block tabular-nums">{{ $stats['delivered_orders'] }}</span>
            </div>
            <div class="p-4 sm:p-5 rounded-2xl bg-white border border-[#252525]/10 shadow-xs">
                <span class="text-[11px] font-bold uppercase tracking-wider text-[#686868] block">Warranty Deeds</span>
                <span class="font-heading text-3xl font-extrabold text-[#B45309] mt-1 block tabular-nums">{{ $stats['active_warranties'] }}</span>
            </div>
            <div class="p-4 sm:p-5 rounded-2xl bg-white border border-[#252525]/10 shadow-xs">
                <span class="text-[11px] font-bold uppercase tracking-wider text-[#686868] block">Total Ordered Value</span>
                <span class="font-heading text-3xl font-extrabold text-[#E4000F] mt-1 block tabular-nums">₹{{ number_format($stats['total_spent']) }}</span>
            </div>
        </div>

        <!-- 2. Navigation Tabs -->
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3 border-b border-[#252525]/10 pb-3">
            <div class="grid grid-cols-3 sm:flex sm:flex-wrap items-center gap-1.5 sm:gap-2 w-full lg:w-auto">
                <a href="{{ route('buyer.account', ['tab' => 'orders']) }}" class="text-center px-2 sm:px-4 py-2 rounded-xl text-[10.5px] sm:text-xs font-bold uppercase tracking-wider transition-all {{ $activeTab === 'orders' ? 'bg-[#E4000F] text-white shadow-sm' : 'bg-white text-[#1F2937] border border-[#252525]/15 hover:bg-black/5' }}">
                    📦 Orders ({{ $stats['total_orders'] }})
                </a>
                <a href="{{ route('buyer.account', ['tab' => 'warranties']) }}" class="text-center px-2 sm:px-4 py-2 rounded-xl text-[10.5px] sm:text-xs font-bold uppercase tracking-wider transition-all {{ $activeTab === 'warranties' ? 'bg-[#E4000F] text-white shadow-sm' : 'bg-white text-[#1F2937] border border-[#252525]/15 hover:bg-black/5' }}">
                    🛡️ Warranties ({{ $stats['active_warranties'] }})
                </a>
                <a href="{{ route('buyer.account', ['tab' => 'profile']) }}" class="text-center px-2 sm:px-4 py-2 rounded-xl text-[10.5px] sm:text-xs font-bold uppercase tracking-wider transition-all {{ $activeTab === 'profile' ? 'bg-[#E4000F] text-white shadow-sm' : 'bg-white text-[#1F2937] border border-[#252525]/15 hover:bg-black/5' }}">
                    ⚙️ Profile
                </a>
            </div>

            @if($activeTab !== 'profile')
                <form action="{{ route('buyer.account') }}" method="GET" class="flex flex-col sm:flex-row sm:flex-wrap items-stretch sm:items-center gap-2 w-full lg:w-auto">
                    <input type="hidden" name="tab" value="{{ $activeTab }}">
                    @if($activeTab === 'orders')
                        <select name="status" onchange="this.form.submit()" class="px-3 py-2 sm:py-1.5 rounded-xl border border-[#252525]/15 bg-white text-xs font-semibold text-[#1F2937] focus:outline-none focus:ring-2 focus:ring-[#E4000F] w-full sm:w-auto">
                            <option value="">All Statuses</option>
                            @foreach(['pending' => 'Pending', 'confirmed' => 'Confirmed', 'processing' => 'Processing', 'shipped' => 'Shipped', 'delivered' => 'Delivered', 'cancelled' => 'Cancelled'] as $stKey => $stLabel)
                                <option value="{{ $stKey }}" {{ strtolower($statusFilter) === $stKey ? 'selected' : '' }}>{{ $stLabel }}</option>
                            @endforeach
                        </select>
                    @endif
                    <div class="relative flex-1 sm:w-56">
                        <input type="search" name="q" value="{{ $searchQuery }}" placeholder="{{ $activeTab === 'warranties' ? 'Search serial or cookware...' : 'Search Order ID or item...' }}" class="w-full pl-3 pr-14 py-2 sm:py-1.5 rounded-xl border border-[#252525]/15 bg-white text-xs focus:outline-none focus:ring-2 focus:ring-[#E4000F]">
                        <button type="submit" class="absolute right-1 top-1/2 -translate-y-1/2 px-2.5 py-1 sm:py-0.5 rounded-lg bg-[#252525] text-white text-[10px] font-bold uppercase cursor-pointer">Go</button>
                    </div>
                </form>
            @endif
        </div>

        <!-- 3A. ORDER HISTORY TAB -->
        @if($activeTab === 'orders')
            @if(empty($orders))
                <div class="p-10 rounded-2xl bg-white border border-[#252525]/10 text-center space-y-3">
                    <p class="font-heading text-xl font-bold text-[#1F2937]">No Orders Found</p>
                    <p class="text-xs text-[#52525B] max-w-md mx-auto">
                        No orders matched your current account or filter criteria.
                    </p>
                    <div class="flex flex-wrap items-center justify-center gap-2.5">
                        @if($statusFilter !== '' || $searchQuery !== '')
                            <a href="{{ route('buyer.account', ['tab' => 'orders']) }}" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-black/10 text-[#1F2937] text-xs font-bold uppercase tracking-wider">Clear Search &amp; Filters</a>
                        @endif
                        <a href="{{ route('catalog') }}" class="inline-block px-5 py-2.5 rounded-xl bg-[#E4000F] text-white text-xs font-bold uppercase tracking-wider">Browse Catalog →</a>
                    </div>
                </div>
            @else
                <div class="space-y-4">
                    @foreach($orders as $order)
                        @php
                            $st = strtolower((string) ($order['status'] ?? 'pending'));
                            $paySt = strtolower((string) ($order['payment_status'] ?? 'pending'));
                            $stStep = match($st) {
                                'delivered' => 4,
                                'shipped' => 3,
                                'confirmed', 'processing' => 2,
                                'cancelled', 'payment_failed' => 0,
                                default => 1,
                            };
                            $stBadge = match($st) {
                                'delivered' => 'bg-emerald-100 text-emerald-800 border-emerald-300',
                                'shipped' => 'bg-blue-100 text-blue-800 border-blue-300',
                                'confirmed', 'processing' => 'bg-amber-100 text-amber-800 border-amber-300',
                                'cancelled', 'payment_failed' => 'bg-rose-100 text-rose-800 border-rose-300',
                                default => 'bg-slate-100 text-slate-700 border-slate-300',
                            };
                        @endphp
                        <div class="p-5 sm:p-6 rounded-2xl bg-white border border-[#252525]/10 shadow-sm space-y-4">
                            <!-- Top Meta Row -->
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-[#252525]/10">
                                <div class="flex flex-wrap items-center gap-3">
                                    <span class="font-mono text-base font-extrabold text-[#1F2937]">#{{ $order['order_number'] }}</span>
                                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold uppercase border {{ $stBadge }}">
                                        {{ strtoupper(str_replace('_', ' ', $st)) }}
                                    </span>
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $paySt === 'paid' ? 'bg-emerald-50 text-emerald-700' : ($paySt === 'failed' ? 'bg-rose-50 text-rose-700' : 'bg-amber-50 text-amber-800') }}">
                                        Payment: {{ strtoupper(str_replace('_', ' ', $paySt)) }}
                                    </span>
                                </div>
                                <div class="flex flex-wrap items-center gap-2 text-xs text-[#52525B]">
                                    <span>Placed: <strong class="text-[#1F2937]">{{ $order['date'] ?? ($order['created_at'] ?? '') }}</strong></span>
                                    <span>•</span>
                                    <span class="font-heading text-lg font-extrabold text-[#E4000F]">₹{{ number_format($order['total'] ?? 0) }}</span>
                                    @if($st !== 'cancelled' && $paySt !== 'failed')
                                        <a href="{{ route('order.invoice', $order['order_number']) }}" target="_blank" class="ml-1 px-3 py-1.5 rounded-xl bg-[#252525] hover:bg-[#E4000F] text-white text-[11px] font-bold uppercase tracking-wider transition-colors">
                                            🖨️ A4 Tax Invoice
                                        </a>
                                    @endif
                                    <form action="{{ route('buyer.order.reorder', $order['order_number']) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="px-3 py-1.5 rounded-xl bg-[#FEF9C3] hover:bg-[#FACC15] text-[#713F12] border border-[#CA8A04]/40 text-[11px] font-bold uppercase tracking-wider cursor-pointer transition-colors">
                                            🛒 Buy Again
                                        </button>
                                    </form>
                                    @if(in_array($st, ['pending', 'confirmed', 'processing'], true))
                                        <form action="{{ route('buyer.order.cancel', $order['order_number']) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to cancel order #{{ $order['order_number'] }}?');">
                                            @csrf
                                            <button type="submit" class="px-3 py-1.5 rounded-xl bg-rose-50 hover:bg-rose-600 text-rose-700 hover:text-white border border-rose-200 text-[11px] font-bold uppercase tracking-wider cursor-pointer transition-colors">
                                                Cancel
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>

                            <!-- 4-Step Delivery Progress Timeline -->
                            @if($stStep > 0)
                                <div class="grid grid-cols-4 gap-1 sm:gap-2 text-center py-2 px-2 sm:px-3 rounded-xl bg-[#F8FAFC] border border-[#252525]/10 text-[9.5px] sm:text-xs leading-tight">
                                    @foreach([1 => 'Order Placed', 2 => 'Confirmed / QC', 3 => 'Shipped', 4 => 'Delivered'] as $idx => $label)
                                        <div class="flex flex-col items-center gap-1">
                                            <span class="size-4.5 sm:size-5 rounded-full flex items-center justify-center font-bold text-[9.5px] sm:text-[10px] {{ $stStep >= $idx ? 'bg-emerald-600 text-white' : 'bg-slate-200 text-slate-500' }}">
                                                {{ $stStep >= $idx ? '✓' : $idx }}
                                            </span>
                                            <span class="font-semibold {{ $stStep >= $idx ? 'text-[#1F2937]' : 'text-[#686868]' }}">{{ $label }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            @endif

                            <!-- Items List + 1-Click Warranty Activation -->
                            <div class="space-y-2.5">
                                @php
                                    $orderCerts = $warrantiesByOrder[strtoupper($order['order_number'])] ?? [];
                                @endphp
                                @foreach(($order['items'] ?? []) as $item)
                                    @php
                                        $itemName = (string) ($item['name'] ?? 'Bright Cookware');
                                        $itemQty = (int) ($item['quantity'] ?? $item['qty'] ?? 1);
                                        $itemNameLower = strtolower(trim($itemName));
                                        $existingSerial = null;
                                        foreach ($orderCerts as $oc) {
                                            $ocName = strtolower(trim((string) ($oc['product_name'] ?? '')));
                                            if ($ocName === $itemNameLower || ($itemNameLower !== '' && str_starts_with($ocName, $itemNameLower))) {
                                                $existingSerial = $oc['serial_number'] ?? null;
                                                break;
                                            }
                                        }
                                    @endphp
                                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 p-3 rounded-xl bg-[#F9FAFB] border border-[#252525]/10 text-xs">
                                        <div class="min-w-0">
                                            <p class="font-bold text-[#1F2937]">{{ $itemName }}</p>
                                            <p class="text-[11px] text-[#52525B]">
                                                Qty: {{ $itemQty }}
                                                @if(!empty($item['size'])) • Size: {{ $item['size'] }} @endif
                                                @if(!empty($item['price'])) • ₹{{ number_format((float)$item['price']) }} each @endif
                                            </p>
                                        </div>
                                        <div class="shrink-0 flex flex-wrap items-center gap-1.5">
                                            @if($st !== 'cancelled' && $st !== 'payment_failed' && !empty($item['slug']))
                                                <a href="{{ route('product.show', $item['slug']) }}#verified-reviews" class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg bg-slate-100 hover:bg-[#252525] text-[#1F2937] hover:text-white text-[11px] font-bold transition-colors">
                                                    ⭐ Rate &amp; Review
                                                </a>
                                            @endif
                                            @if($existingSerial)
                                                <a href="{{ route('warranty', ['serial' => $existingSerial]) }}" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-emerald-100 hover:bg-emerald-200 text-emerald-800 text-[11px] font-bold transition-colors">
                                                    🛡️ Active ({{ $existingSerial }}) — Print Certificate
                                                </a>
                                            @elseif($st !== 'cancelled' && $st !== 'payment_failed')
                                                <form action="{{ route('buyer.order.warranty', $order['order_number']) }}" method="POST" class="inline">
                                                    @csrf
                                                    <input type="hidden" name="product_name" value="{{ $itemName }}">
                                                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-[#FEF9C3] hover:bg-[#FACC15] text-[#713F12] border border-[#CA8A04]/40 text-[11px] font-bold cursor-pointer transition-colors">
                                                        🛡️ Activate 5-Year Warranty
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <!-- Shipping & Payment Breakdown Snippet -->
                            <div class="text-[11px] text-[#52525B] flex flex-col sm:flex-row sm:items-center justify-between gap-2 pt-2 border-t border-[#252525]/10">
                                <div>
                                    @if(!empty($order['customer']['address']))
                                        <span>📍 <strong>Ship To:</strong> {{ $order['customer']['address'] }}, {{ $order['customer']['city'] ?? '' }}, {{ $order['customer']['state'] ?? '' }} {{ $order['customer']['pincode'] ?? '' }}</span>
                                    @endif
                                    @if(!empty($order['transaction_id']))
                                        <span class="block font-mono text-[10px] mt-0.5">Txn ID: {{ $order['transaction_id'] }} ({{ $order['payment_method'] ?? 'Online' }})</span>
                                    @endif
                                </div>
                                <div class="flex flex-wrap items-center gap-3 shrink-0">
                                    @if(!empty($order['gst_total']))
                                        <span>GST: ₹{{ number_format((float)$order['gst_total'], 2) }}</span>
                                    @endif
                                    <span>Shipping: {{ ($order['shipping'] ?? 0) == 0 ? 'FREE' : '₹' . number_format((float)$order['shipping']) }}</span>
                                    @if(!empty($order['estimated_delivery']) && $st !== 'delivered' && $stStep > 0)
                                        <span>🚚 Est. Delivery: <strong class="text-[#1F2937]">{{ $order['estimated_delivery'] }}</strong></span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        @endif

        <!-- 3B. MY WARRANTIES TAB -->
        @if($activeTab === 'warranties')
            @if(empty($warranties))
                <div class="p-10 rounded-2xl bg-white border border-[#252525]/10 text-center space-y-3">
                    <p class="font-heading text-xl font-bold text-[#1F2937]">No Registered Warranties Yet</p>
                    <p class="text-xs text-[#52525B] max-w-md mx-auto">
                        Register any Bright cookware piece in 30 seconds (or click "Activate 5-Year Warranty" directly inside your Orders tab) to download your official Certificate of Authenticity.
                    </p>
                    <a href="{{ route('warranty') }}" class="inline-block px-5 py-2.5 rounded-xl bg-[#E4000F] text-white text-xs font-bold uppercase tracking-wider">Register a Product →</a>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach($warranties as $cert)
                        <div class="p-5 rounded-2xl bg-white border-2 border-[#C4A16A]/50 shadow-sm flex flex-col justify-between gap-4">
                            <div class="space-y-2">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="font-mono text-xs font-extrabold px-2.5 py-1 rounded-lg bg-[#FEF9C3] text-[#713F12] border border-[#CA8A04]/40">
                                        {{ $cert['serial_number'] }}
                                    </span>
                                    <span class="text-[11px] font-bold uppercase text-emerald-700 bg-emerald-50 px-2.5 py-0.5 rounded-full border border-emerald-200">
                                        {{ $cert['warranty_period'] ?? '5 Years' }} Active
                                    </span>
                                </div>
                                <h3 class="font-heading text-lg font-bold text-[#1F2937] leading-snug">{{ $cert['product_name'] }}</h3>
                                <div class="grid grid-cols-2 gap-2 text-xs text-[#52525B] pt-1">
                                    <div>
                                        <span class="text-[10px] uppercase font-bold block text-[#686868]">Purchased</span>
                                        <strong class="text-[#1F2937]">{{ $cert['purchase_date'] ?? 'N/A' }}</strong>
                                    </div>
                                    <div>
                                        <span class="text-[10px] uppercase font-bold block text-[#686868]">Valid Until</span>
                                        <strong class="text-emerald-700">{{ $cert['valid_until'] ?? '5 Years' }}</strong>
                                    </div>
                                    <div>
                                        <span class="text-[10px] uppercase font-bold block text-[#686868]">Order Reference</span>
                                        <strong class="font-mono text-[#1F2937]">{{ $cert['order_id'] ?? 'N/A' }}</strong>
                                    </div>
                                    <div>
                                        <span class="text-[10px] uppercase font-bold block text-[#686868]">Issued On</span>
                                        <strong class="text-[#1F2937]">{{ $cert['issued_at'] ?? 'N/A' }}</strong>
                                    </div>
                                </div>
                            </div>

                            <div class="pt-3 border-t border-[#252525]/10 flex items-center justify-between gap-2">
                                <span class="text-[11px] text-[#52525B]">Owner: {{ $cert['customer_name'] ?? '' }}</span>
                                <a href="{{ route('warranty', ['serial' => $cert['serial_number']]) }}" class="px-3.5 py-2 rounded-xl bg-[#E4000F] hover:bg-red-700 text-white text-xs font-bold uppercase tracking-wider transition-colors">
                                    🖨️ View / Print Certificate
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        @endif

        <!-- 3C. PROFILE & DEFAULT ADDRESS TAB -->
        @if($activeTab === 'profile')
            @if(!empty($buyer['is_registered_account']))
                <form action="{{ route('buyer.profile.update') }}" method="POST" class="p-6 sm:p-8 rounded-2xl bg-white border border-[#252525]/10 shadow-sm space-y-5 max-w-3xl">
                    @csrf
                    <div>
                        <h2 class="font-heading text-xl font-bold text-[#1F2937]">Profile &amp; Default Delivery Address</h2>
                        <p class="text-xs text-[#52525B]">These details automatically prefill at Checkout and Warranty Registration.</p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs uppercase font-heading font-bold text-[#1F2937] mb-1">First Name *</label>
                            <input type="text" name="first_name" value="{{ old('first_name', $buyer['first_name'] ?? '') }}" required class="w-full px-4 py-2.5 rounded-xl border border-[#252525]/20 bg-[#F8FAFC] text-sm">
                        </div>
                        <div>
                            <label class="block text-xs uppercase font-heading font-bold text-[#1F2937] mb-1">Last Name</label>
                            <input type="text" name="last_name" value="{{ old('last_name', $buyer['last_name'] ?? '') }}" class="w-full px-4 py-2.5 rounded-xl border border-[#252525]/20 bg-[#F8FAFC] text-sm">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs uppercase font-heading font-bold text-[#1F2937] mb-1">Email (Account Login)</label>
                            <input type="email" value="{{ $buyer['email'] }}" disabled class="w-full px-4 py-2.5 rounded-xl border border-[#252525]/10 bg-slate-100 text-sm text-slate-500">
                        </div>
                        <div>
                            <label class="block text-xs uppercase font-heading font-bold text-[#1F2937] mb-1">Phone Number *</label>
                            <input type="tel" name="phone" value="{{ old('phone', $buyer['phone'] ?? '') }}" required class="w-full px-4 py-2.5 rounded-xl border border-[#252525]/20 bg-[#F8FAFC] text-sm">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs uppercase font-heading font-bold text-[#1F2937] mb-1">Street Address</label>
                        <input type="text" name="address" value="{{ old('address', $buyer['address'] ?? '') }}" placeholder="House no., street, landmark" class="w-full px-4 py-2.5 rounded-xl border border-[#252525]/20 bg-[#F8FAFC] text-sm">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs uppercase font-heading font-bold text-[#1F2937] mb-1">City</label>
                            <input type="text" name="city" value="{{ old('city', $buyer['city'] ?? '') }}" class="w-full px-4 py-2.5 rounded-xl border border-[#252525]/20 bg-[#F8FAFC] text-sm">
                        </div>
                        <div>
                            <label class="block text-xs uppercase font-heading font-bold text-[#1F2937] mb-1">State</label>
                            <input type="text" name="state" value="{{ old('state', $buyer['state'] ?? '') }}" class="w-full px-4 py-2.5 rounded-xl border border-[#252525]/20 bg-[#F8FAFC] text-sm">
                        </div>
                        <div>
                            <label class="block text-xs uppercase font-heading font-bold text-[#1F2937] mb-1">PIN Code</label>
                            <input type="text" name="pincode" value="{{ old('pincode', $buyer['pincode'] ?? '') }}" class="w-full px-4 py-2.5 rounded-xl border border-[#252525]/20 bg-[#F8FAFC] text-sm">
                        </div>
                    </div>

                    <div class="pt-3 border-t border-[#252525]/10 grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs uppercase font-heading font-bold text-[#1F2937] mb-1">New Password (optional)</label>
                            <input type="password" name="new_password" minlength="6" placeholder="Leave blank to keep current" class="w-full px-4 py-2.5 rounded-xl border border-[#252525]/20 bg-[#F8FAFC] text-sm">
                        </div>
                        <div>
                            <label class="block text-xs uppercase font-heading font-bold text-[#1F2937] mb-1">Confirm New Password</label>
                            <input type="password" name="new_password_confirmation" minlength="6" placeholder="Confirm new password" class="w-full px-4 py-2.5 rounded-xl border border-[#252525]/20 bg-[#F8FAFC] text-sm">
                        </div>
                    </div>

                    <button type="submit" class="px-6 py-3 rounded-xl bg-[#E4000F] hover:bg-red-700 text-white font-heading text-sm uppercase tracking-wider font-bold cursor-pointer shadow-md transition-all">
                        Save Profile &amp; Address
                    </button>
                </form>
            @else
                <div class="p-6 sm:p-8 rounded-2xl bg-[#FEF9E7] border border-[#FACC15]/60 max-w-2xl space-y-4">
                    <h2 class="font-heading text-xl font-bold text-[#1F2937]">Upgrade Guest Lookup to a Permanent Buyer Account</h2>
                    <p class="text-xs sm:text-sm text-[#4B5563]">
                        You are currently signed in via passwordless verification (<code class="px-1.5 py-0.5 rounded bg-black/10 font-mono text-[11px]">{{ $buyer['email'] }}</code>). Set a password below to save your default shipping address for 1-click checkout and quick logins anytime.
                    </p>
                    <form action="{{ route('buyer.register') }}" method="POST" class="space-y-4">
                        @csrf
                        <input type="hidden" name="address" value="{{ $buyer['address'] ?? '' }}">
                        <input type="hidden" name="city" value="{{ $buyer['city'] ?? '' }}">
                        <input type="hidden" name="state" value="{{ $buyer['state'] ?? '' }}">
                        <input type="hidden" name="pincode" value="{{ $buyer['pincode'] ?? '' }}">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <input type="text" name="first_name" value="{{ $buyer['first_name'] !== 'Valued Customer' ? $buyer['first_name'] : '' }}" required placeholder="First Name *" class="w-full px-3.5 py-2 rounded-xl border border-[#252525]/20 bg-white text-sm">
                            <input type="text" name="last_name" value="{{ $buyer['last_name'] ?? '' }}" placeholder="Last Name" class="w-full px-3.5 py-2 rounded-xl border border-[#252525]/20 bg-white text-sm">
                            <input type="email" name="email" value="{{ $buyer['email'] }}" required readonly class="w-full px-3.5 py-2 rounded-xl border border-[#252525]/10 bg-slate-100 text-sm text-slate-600">
                            <input type="tel" name="phone" value="{{ $buyer['phone'] ?? '' }}" required placeholder="Phone *" class="w-full px-3.5 py-2 rounded-xl border border-[#252525]/20 bg-white text-sm">
                            <input type="password" name="password" required minlength="6" placeholder="Choose Password *" class="w-full px-3.5 py-2 rounded-xl border border-[#252525]/20 bg-white text-sm">
                            <input type="password" name="password_confirmation" required minlength="6" placeholder="Confirm Password *" class="w-full px-3.5 py-2 rounded-xl border border-[#252525]/20 bg-white text-sm">
                        </div>
                        <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#252525] hover:bg-[#E4000F] text-white font-heading text-sm uppercase tracking-wider font-bold cursor-pointer">
                            Create Account with {{ $buyer['email'] }}
                        </button>
                    </form>
                </div>
            @endif
        @endif

    @endif

</div>
@endsection
