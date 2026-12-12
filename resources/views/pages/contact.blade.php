@extends('layouts.app')

@section('title', 'Contact Us — ' . ($settings['brand_name'] ?? 'Bright Home Appliances'))
@section('meta_desc', 'Get in touch with Bright Home Appliances head office, customer support, dealer inquiry, and warranty support.')

@section('content')
<div class="w-full max-w-[1600px] mx-auto px-3 sm:px-4 md:px-5 py-4 md:py-6">
    
    <!-- Breadcrumb -->
    <nav class="flex items-center gap-2 text-xs text-slate-500 uppercase font-heading tracking-wider mb-4">
        <a href="{{ route('home') }}" class="hover:text-[#ED1C24]">Home</a>
        <span>/</span>
        <span class="text-slate-900 font-bold">Contact Us</span>
    </nav>

    <!-- Header Banner -->
    <div class="relative rounded-2xl overflow-hidden bg-[#1A1715] text-white p-6 md:p-9 mb-6 border border-white/10 shadow-xl">
        <div class="relative z-10 max-w-2xl space-y-2.5">
            <span class="px-3 py-0.5 rounded-full text-[11px] font-bold uppercase tracking-widest bg-[#ED1C24] text-white inline-block">
                We're Here To Help
            </span>
            <h1 class="font-heading text-2xl md:text-3xl font-extrabold uppercase tracking-tight text-white leading-tight">
                Contact Bright Home Appliances
            </h1>
            <p class="text-slate-300 text-sm md:text-base leading-relaxed font-light">
                Have questions about our cookware, need product assistance, or interested in dealership opportunities? Our team is available Monday to Saturday, 9:30 AM to 6:30 PM.
            </p>
        </div>
    </div>

    @if(session('success'))
        <div class="mb-8 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-semibold flex items-center gap-3">
            <span class="size-6 rounded-full bg-emerald-500 text-white flex items-center justify-center shrink-0">✓</span>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        
        <!-- Contact Information Cards -->
        <div class="lg:col-span-5 space-y-6">
            <div class="p-6 md:p-8 rounded-3xl bg-white border border-slate-200 shadow-md space-y-6">
                <h2 class="font-heading text-2xl uppercase font-bold text-slate-900 border-b border-slate-100 pb-3">Corporate Headquarters</h2>
                
                <div class="flex items-start gap-4">
                    <div class="size-11 rounded-2xl bg-red-50 text-[#ED1C24] flex items-center justify-center shrink-0 text-xl font-bold">
                        📍
                    </div>
                    <div>
                        <span class="text-xs uppercase font-heading font-bold text-slate-400 block mb-0.5">Office & Factory Address</span>
                        <p class="text-sm text-slate-800 leading-relaxed font-medium">
                            {{ $settings['address'] ?? '1/6, Road No. 09, Old Siddharth Nagar, Goregaon (West), Mumbai-400104, Maharashtra, India.' }}
                        </p>
                    </div>
                </div>

                <div class="flex items-start gap-4">
                    <div class="size-11 rounded-2xl bg-red-50 text-[#ED1C24] flex items-center justify-center shrink-0 text-xl font-bold">
                        📞
                    </div>
                    <div>
                        <span class="text-xs uppercase font-heading font-bold text-slate-400 block mb-0.5">Phone & WhatsApp Support</span>
                        <a href="tel:{{ $settings['phone'] ?? '+919322233356' }}" class="text-sm font-bold text-slate-900 hover:text-[#ED1C24] transition-colors block">
                            {{ $settings['phone'] ?? '+91 9322233356' }}
                        </a>
                        <span class="text-[11px] text-slate-500">Mon - Sat (9:30 AM - 6:30 PM IST)</span>
                    </div>
                </div>

                <div class="flex items-start gap-4">
                    <div class="size-11 rounded-2xl bg-red-50 text-[#ED1C24] flex items-center justify-center shrink-0 text-xl font-bold">
                        ✉️
                    </div>
                    <div>
                        <span class="text-xs uppercase font-heading font-bold text-slate-400 block mb-0.5">General & Marketing Email</span>
                        <a href="mailto:{{ $settings['email'] ?? 'marketing.brighthomeappliances@gmail.com' }}" class="text-sm font-bold text-slate-900 hover:text-[#ED1C24] underline transition-colors block">
                            {{ $settings['email'] ?? 'marketing.brighthomeappliances@gmail.com' }}
                        </a>
                    </div>
                </div>
            </div>

            <!-- Quick assurance block -->
            <div class="p-6 rounded-3xl bg-[#1A1715] text-white border border-white/10 space-y-3">
                <h3 class="font-heading text-lg uppercase font-bold text-[#FFB900]">Customer Promise</h3>
                <p class="text-xs text-slate-300 leading-relaxed">
                    All genuine Bright Home Appliances products come with our 5-Year Replacement Warranty and comprehensive doorstep support. For quick warranty claim processing, have your purchase invoice or serial barcode handy.
                </p>
                <div class="pt-1">
                    <a href="{{ route('warranty') }}" class="text-xs font-heading font-bold text-white hover:text-[#FFB900] underline uppercase tracking-wider">
                        Register Warranty Online →
                    </a>
                </div>
            </div>
        </div>

        <!-- Contact Form -->
        <div class="lg:col-span-7">
            <div class="p-6 md:p-8 rounded-3xl bg-white border border-slate-200 shadow-xl space-y-6">
                <div>
                    <h2 class="font-heading text-2xl uppercase font-bold text-slate-900">Send an Inquiry</h2>
                    <p class="text-xs text-slate-500 mt-1">Fill out the details below and a representative will get back to you within 24 hours.</p>
                </div>

                <form action="{{ route('contact.submit') }}" method="POST" class="space-y-4">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Your Full Name *</label>
                            <input type="text" name="name" required placeholder="e.g. Rahul Sharma" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-red-500 outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Phone Number *</label>
                            <input type="tel" name="phone" required placeholder="e.g. +91 98765 43210" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-red-500 outline-none">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Email Address *</label>
                            <input type="email" name="email" required placeholder="e.g. rahul@example.com" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-red-500 outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Subject / Department</label>
                            <select name="subject" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-red-500 outline-none bg-white">
                                <option value="Product Inquiry">Product Inquiry</option>
                                <option value="Warranty & Service">Warranty & Service</option>
                                <option value="Dealership / Distribution">Dealership / Distribution</option>
                                <option value="Bulk Purchase">Bulk Purchase</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Your Message *</label>
                        <textarea name="message" rows="5" required placeholder="Please provide specific details about your query..." class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-red-500 outline-none"></textarea>
                    </div>

                    <button type="submit" class="w-full sm:w-auto px-8 py-3.5 bg-[#ED1C24] hover:bg-red-700 text-white font-heading font-bold uppercase tracking-wider text-sm rounded-xl transition-all shadow-lg active:scale-98">
                        Send Message Now
                    </button>
                </form>
            </div>
        </div>

    </div>

</div>
@endsection
