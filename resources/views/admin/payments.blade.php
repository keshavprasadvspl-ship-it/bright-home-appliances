@extends('admin.layout')

@section('title', 'Payment Gateways Manager')
@section('page_title', 'Payment Gateways & Credentials')

@section('content')
<form action="{{ route('admin.payments.update') }}" method="POST" class="space-y-6">
    @csrf

    <div class="p-5 rounded-2xl bg-[#1E293B] border border-slate-800 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h3 class="text-base font-bold text-white">Choose &amp; Configure Storefront Payment Gateways</h3>
            <p class="text-xs text-slate-400 mt-0.5">Enable one or more gateways, select the default option for checkout, choose Dummy / Sandbox / Live mode, and enter gateway-specific credentials.</p>
        </div>
        <button type="submit" class="px-5 py-2.5 rounded-xl bg-red-600 hover:bg-red-500 text-white text-xs font-bold shadow-lg shadow-red-600/25 cursor-pointer">
            Save Payment Gateways
        </button>
    </div>

    <div data-admin-filter-group class="space-y-4">
        <div class="p-4 rounded-2xl bg-[#1E293B] border border-slate-800 flex flex-wrap items-center gap-2.5">
            <input type="search" data-filter-search placeholder="Search gateway name, label, credentials..." class="flex-1 min-w-[200px] px-3 py-1.5 rounded-lg bg-slate-900 border border-slate-700 text-xs text-white placeholder-slate-400">
            <select data-filter-select="enabled" class="px-2.5 py-1.5 rounded-lg bg-slate-900 border border-slate-700 text-xs text-white">
                <option value="all">All Status</option>
                <option value="enabled">Enabled</option>
                <option value="disabled">Disabled</option>
            </select>
            <select data-filter-select="mode" class="px-2.5 py-1.5 rounded-lg bg-slate-900 border border-slate-700 text-xs text-white">
                <option value="all">All Modes</option>
                <option value="dummy">Dummy / Simulator</option>
                <option value="sandbox">Sandbox / Test</option>
                <option value="live">Live Production</option>
            </select>
            <span data-filter-count class="text-[11px] font-mono px-2 py-1 rounded bg-slate-800 text-slate-300 border border-slate-700"></span>
            <button type="button" data-filter-reset class="px-2.5 py-1.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-xs text-slate-300 border border-slate-700 cursor-pointer">Reset</button>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            @foreach($gateways as $key => $gw)
                <div data-filter-item data-search="{{ $key . ' ' . ($gw['name'] ?? '') . ' ' . ($gw['label'] ?? '') . ' ' . ($gw['description'] ?? '') }}" data-filter-enabled="{{ !empty($gw['is_enabled']) ? 'enabled' : 'disabled' }}" data-filter-mode="{{ strtolower($gw['mode'] ?? 'live') }}" class="p-6 rounded-2xl bg-[#1E293B] border {{ !empty($gw['is_enabled']) ? 'border-emerald-500/40' : 'border-slate-800' }} space-y-4">
                <div class="flex items-start justify-between gap-3 pb-3 border-b border-slate-800">
                    <div class="flex items-center gap-3">
                        <span class="size-10 rounded-xl text-white font-bold text-sm flex items-center justify-center shrink-0 shadow" style="background-color: {{ $gw['brand_color'] ?? '#334155' }};">
                            {{ strtoupper(substr($gw['name'], 0, 1)) }}
                        </span>
                        <div>
                            <h4 class="text-sm font-bold text-white">{{ $gw['name'] }}</h4>
                            <span class="text-[11px] text-slate-400">{{ $gw['is_online'] ? 'Online Gateway Integration' : 'Offline Cash/QR Collection' }}</span>
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <label class="inline-flex items-center gap-1.5 text-xs text-slate-300 cursor-pointer">
                            <input type="radio" name="default_gateway" value="{{ $key }}" {{ !empty($gw['is_default']) ? 'checked' : '' }} class="accent-amber-500">
                            <span>Default</span>
                        </label>

                        <label class="inline-flex items-center gap-1.5 text-xs font-semibold {{ !empty($gw['is_enabled']) ? 'text-emerald-400' : 'text-slate-400' }} cursor-pointer">
                            <input type="hidden" name="gateways[{{ $key }}][is_enabled]" value="0">
                            <input type="checkbox" name="gateways[{{ $key }}][is_enabled]" value="1" {{ !empty($gw['is_enabled']) ? 'checked' : '' }} class="rounded bg-slate-900 border-slate-700 text-emerald-500">
                            <span>Enabled</span>
                        </label>
                    </div>
                </div>

                <!-- Display Label & Environment Mode -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div class="sm:col-span-2">
                        <label class="block text-[11px] text-slate-400 mb-1">Checkout Display Name</label>
                        <input type="text" name="gateways[{{ $key }}][label]" value="{{ $gw['label'] }}" class="w-full px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white">
                    </div>
                    <div>
                        <label class="block text-[11px] text-slate-400 mb-1">Mode</label>
                        <select name="gateways[{{ $key }}][mode]" class="w-full px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white">
                            @if(!empty($gw['is_online']))
                                <option value="dummy" {{ ($gw['mode'] ?? '') === 'dummy' ? 'selected' : '' }}>Dummy / Simulator</option>
                                <option value="sandbox" {{ ($gw['mode'] ?? '') === 'sandbox' ? 'selected' : '' }}>Sandbox / Test</option>
                                <option value="live" {{ ($gw['mode'] ?? '') === 'live' ? 'selected' : '' }}>Live Production</option>
                            @else
                                <option value="live" selected>Active Offline</option>
                            @endif
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-[11px] text-slate-400 mb-1">Customer Description</label>
                    <input type="text" name="gateways[{{ $key }}][description]" value="{{ $gw['description'] ?? '' }}" class="w-full px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white">
                </div>

                <!-- Gateway-Specific Credentials & Parameters -->
                <div class="pt-2 border-t border-slate-800/80 space-y-2.5">
                    <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">
                        {{ $gw['name'] }} Details &amp; Keys
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        @foreach(($gw['field_schema'] ?? []) as $field)
                            @php
                                $fKey = $field['key'];
                                $fVal = $gw['fields'][$fKey] ?? '';
                            @endphp
                            <div>
                                <label class="block text-[11px] text-slate-300 mb-1">{{ $field['label'] }}</label>
                                <input
                                    type="{{ $field['type'] === 'number' ? 'number' : 'text' }}"
                                    name="gateways[{{ $key }}][fields][{{ $fKey }}]"
                                    value="{{ $fVal }}"
                                    placeholder="{{ $field['placeholder'] ?? '' }}"
                                    class="w-full px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-xs font-mono text-white"
                                >
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        <div data-filter-empty class="hidden p-8 rounded-2xl bg-[#1E293B] border border-slate-800 text-center text-xs text-slate-400">No payment gateways match your search or filter.</div>
    </div>
</form>
@endsection
