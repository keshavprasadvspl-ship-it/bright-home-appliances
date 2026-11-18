<!DOCTYPE html>
<html lang="en" class="h-full antialiased">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=5">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Sign In — {{ $settings['brand_name'] ?? 'Bright Home Appliances' }}</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Raleway:wght@600;700;800;900&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --brand-primary: {{ $settings['primary_color'] ?? '#ED1C24' }};
            --brand-accent: {{ $settings['accent_color'] ?? '#FFB900' }};
        }
    </style>
</head>
<body class="min-h-full bg-[#0F0E0D] text-slate-100 flex flex-col justify-between font-sans selection:bg-[#ED1C24] selection:text-white relative overflow-x-hidden">

    <!-- Background Ambient Glow -->
    <div class="fixed inset-0 pointer-events-none z-0">
        <div class="absolute -top-40 -left-40 size-96 rounded-full bg-red-600/15 blur-3xl"></div>
        <div class="absolute -bottom-40 -right-40 size-96 rounded-full bg-amber-500/10 blur-3xl"></div>
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full h-full bg-[radial-gradient(#ffffff08_1px,transparent_1px)] [background-size:24px_24px] opacity-40"></div>
    </div>

    <!-- Top Navigation Bar -->
    <header class="relative z-10 w-full px-6 py-4 flex items-center justify-between border-b border-white/5">
        <a href="{{ route('home') }}" class="flex items-center gap-2 group text-xs text-slate-400 hover:text-white transition-colors">
            <svg class="size-4 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            <span>Return to Storefront</span>
        </a>

        <div class="flex items-center gap-2 text-xs font-mono text-slate-400">
            <span class="size-2 rounded-full bg-emerald-400 animate-pulse"></span>
            <span>Secure Admin Gateway</span>
        </div>
    </header>

    <!-- Main Login Container -->
    <main class="relative z-10 flex-1 flex items-center justify-center p-4 sm:p-6 md:p-8">
        <div class="w-full max-w-md">
            
            <!-- Logo & Brand Header -->
            <div class="text-center mb-8">
                <div class="inline-flex items-center justify-center p-3 rounded-2xl bg-white shadow-xl shadow-red-600/10 mb-4 group hover:scale-105 transition-transform duration-300">
                    <img src="{{ asset($settings['logo_url'] ?? '/images/bright_logo.png') }}" alt="{{ $settings['brand_name'] ?? 'Bright Home' }}" class="h-10 w-auto object-contain">
                </div>
                <h1 class="font-heading text-2xl md:text-3xl font-extrabold uppercase tracking-tight text-white">
                    Admin Control Suite
                </h1>
                <p class="text-xs md:text-sm text-slate-400 mt-1">
                    Sign in to customize theme, 3D models, colors & catalog
                </p>
            </div>

            <!-- Card -->
            <div class="bg-[#181614] border border-white/10 rounded-3xl p-6 sm:p-8 shadow-2xl relative backdrop-blur-xl">
                
                <!-- Notification Flash Messages -->
                @if (session('success'))
                    <div class="mb-5 p-3.5 rounded-xl bg-emerald-950/60 border border-emerald-500/30 text-emerald-300 text-xs flex items-center gap-2.5">
                        <svg class="size-4.5 shrink-0 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if (session('warning'))
                    <div class="mb-5 p-3.5 rounded-xl bg-amber-950/60 border border-amber-500/30 text-amber-300 text-xs flex items-center gap-2.5">
                        <svg class="size-4.5 shrink-0 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                        <span>{{ session('warning') }}</span>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-5 p-3.5 rounded-xl bg-red-950/60 border border-red-500/30 text-red-300 text-xs space-y-1">
                        @foreach ($errors->all() as $error)
                            <div class="flex items-center gap-2">
                                <span class="text-red-400 font-bold">•</span>
                                <span>{{ $error }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif

                <!-- Form -->
                <form action="{{ route('admin.login.submit') }}" method="POST" class="space-y-4">
                    @csrf

                    <!-- Email Field -->
                    <div>
                        <label for="admin-email" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">
                            Administrator Email
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-500">
                                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"/></svg>
                            </div>
                            <input type="email" id="admin-email" name="email" value="{{ old('email', 'admin@brighthome.in') }}" required autofocus placeholder="admin@brighthome.in" class="w-full pl-10 pr-4 py-3 bg-[#24211D] border border-white/10 rounded-xl text-sm text-white placeholder-slate-500 focus:outline-none focus:border-[#ED1C24] focus:ring-1 focus:ring-[#ED1C24] transition-all">
                        </div>
                    </div>

                    <!-- Password Field -->
                    <div>
                        <label for="admin-password" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">
                            Security Password
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-500">
                                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                            </div>
                            <input type="password" id="admin-password" name="password" value="adminpassword" required placeholder="••••••••••••" class="w-full pl-10 pr-11 py-3 bg-[#24211D] border border-white/10 rounded-xl text-sm text-white placeholder-slate-500 focus:outline-none focus:border-[#ED1C24] focus:ring-1 focus:ring-[#ED1C24] transition-all">
                            
                            <!-- Toggle Password Visibility -->
                            <button type="button" onclick="togglePasswordVisibility()" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-white cursor-pointer" aria-label="Toggle password view">
                                <svg id="eye-icon" class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            </button>
                        </div>
                    </div>

                    <!-- Remember & Hint -->
                    <div class="flex items-center justify-between text-xs pt-1">
                        <label class="flex items-center gap-2 cursor-pointer select-none text-slate-300">
                            <input type="checkbox" name="remember" checked class="size-4 rounded bg-[#24211D] border-white/20 text-[#ED1C24] focus:ring-0 cursor-pointer">
                            <span>Keep me signed in</span>
                        </label>

                        <button type="button" onclick="fillDefaultCredentials()" class="text-[#FFB900] hover:underline font-mono text-[11px] cursor-pointer">
                            Auto-Fill Credentials
                        </button>
                    </div>

                    <!-- Submit Button -->
                    <div class="pt-2">
                        <button type="submit" class="w-full py-3.5 rounded-xl font-heading text-base uppercase tracking-wider font-bold bg-[#ED1C24] hover:bg-red-700 text-white transition-all duration-300 shadow-lg shadow-red-600/30 active:scale-98 cursor-pointer flex items-center justify-center gap-2">
                            <span>Sign In to Dashboard</span>
                            <svg class="size-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </button>
                    </div>
                </form>

                <!-- Credentials Info Badge -->
                <div class="mt-6 pt-5 border-t border-white/10 text-xs text-slate-400 space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="font-semibold text-slate-300 uppercase tracking-wider text-[11px]">Default Admin Access</span>
                        <span class="px-2 py-0.5 rounded bg-emerald-950 text-emerald-400 border border-emerald-500/20 text-[10px] font-mono">Ready to Use</span>
                    </div>
                    <div class="p-3 rounded-xl bg-black/40 border border-white/5 font-mono text-[11px] space-y-1 text-slate-300">
                        <div class="flex items-center justify-between">
                            <span class="text-slate-500">Email:</span>
                            <span class="text-white select-all">admin@brighthome.in</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-slate-500">Password:</span>
                            <span class="text-[#FFB900] select-all">adminpassword</span>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </main>

    <!-- Footer -->
    <footer class="relative z-10 py-4 text-center text-xs text-slate-500 border-t border-white/5">
        <span>© {{ date('Y') }} {{ $settings['brand_name'] ?? 'Bright Home Appliances' }} • All Administrative Privileges Reserved</span>
    </footer>

    <!-- Password toggle & fill script -->
    <script>
        function togglePasswordVisibility() {
            const pwdInput = document.getElementById('admin-password');
            if (pwdInput.type === 'password') {
                pwdInput.type = 'text';
            } else {
                pwdInput.type = 'password';
            }
        }

        function fillDefaultCredentials() {
            document.getElementById('admin-email').value = 'admin@brighthome.in';
            document.getElementById('admin-password').value = 'adminpassword';
        }
    </script>
</body>
</html>
