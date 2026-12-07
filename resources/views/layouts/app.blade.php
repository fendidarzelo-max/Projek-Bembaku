<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TEMBAKU ID - @yield('title', 'Platform Perdagangan & Rantai Pasok Tembakau')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Playfair+Display:ital,wght@0,600;0,700;1,600&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            50: '#f0fdf4',
                            100: '#dcfce7',
                            200: '#bbf7d0',
                            300: '#86efac',
                            400: '#4ade80',
                            500: '#22c55e',
                            600: '#16a34a',
                            700: '#15803d',
                            800: '#2D6A4F',
                            900: '#1B4332',
                            950: '#081c15',
                        },
                        tobacco: {
                            50: '#fdfbf7',
                            100: '#f7f1e5',
                            200: '#eedfcb',
                            300: '#dfc3a4',
                            400: '#c68b59',
                            500: '#b0723c',
                            600: '#94582e',
                            700: '#754124',
                            800: '#5c331f',
                            900: '#3d2013',
                        }
                    },
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                        serif: ['"Playfair Display"', 'serif'],
                    }
                }
            }
        }
    </script>
    <script src="https://unpkg.com/lucide@latest"></script>
    @stack('styles')
    <style>
        body {
            background-color: #F8FAF8;
            color: #111827;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        @media print {
            header, nav, footer, .no-print { display: none !important; }
            body { background: #fff !important; }
        }
    </style>
</head>
<body class="min-h-screen flex flex-col @yield('body_class', 'bg-[#F8FAF8]')">

<header class="bg-brand-950 text-white text-xs border-b border-brand-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-2 flex flex-wrap items-center justify-between gap-2">
        <div class="flex items-center gap-2">
            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-emerald-500/20 text-emerald-300 font-medium">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                Bursa Tembakau Aktif
            </span>
            <span class="text-emerald-100/70 hidden sm:inline">Ekosistem Rantai Pasok Tembakau Nusantara</span>
        </div>
        @auth
            <div class="flex items-center gap-2">
                <div class="w-6 h-6 rounded-full bg-emerald-600 flex items-center justify-center text-white font-bold text-[10px]">
                    {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                </div>
                <span class="font-semibold text-white">{{ auth()->user()->name }}</span>
                <span class="px-2 py-0.5 rounded-full bg-brand-800 text-emerald-200 text-[10px] font-semibold uppercase tracking-wide">
                    {{ auth()->user()->role }}
                </span>
            </div>
        @else
            <span class="text-emerald-200/80 hidden sm:inline">Platform Transaksi Petani, Pengepul &amp; Pabrik</span>
        @endauth
    </div>
</header>

<nav class="bg-brand-900 text-white shadow-md sticky top-0 z-40 border-b border-brand-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16 gap-3">
            <a href="{{ url('/') }}" class="flex items-center gap-3 shrink-0">
                <img src="{{ asset('img/logo.svg') }}" alt="TEMBAKU" class="w-9 h-9 rounded-lg border border-white/15 shadow-sm">
                <div>
                    <span class="text-lg sm:text-xl font-extrabold tracking-wider text-white flex items-center gap-1.5">
                        TEMBAKU
                        <span class="text-[10px] bg-emerald-500/20 text-emerald-300 font-semibold px-2 py-0.5 rounded-full border border-emerald-400/30">ID</span>
                    </span>
                    <p class="text-[10px] text-emerald-200/80 tracking-tight -mt-0.5 hidden sm:block">Tobacco Supply &amp; Trading Ecosystem</p>
                </div>
            </a>

            @auth
                <div class="hidden md:flex items-center space-x-1 lg:space-x-2">
                    <a href="{{ route('products.index') }}"
                       class="px-3.5 py-2 rounded-lg text-sm font-semibold flex items-center gap-2 transition {{ request()->routeIs('products.*') ? 'bg-brand-800 text-white shadow-sm' : 'text-emerald-100 hover:bg-brand-800/60 hover:text-white' }}">
                        <i data-lucide="store" class="w-4 h-4"></i> Katalog
                    </a>
                    <a href="{{ route('orders.index') }}"
                       class="px-3.5 py-2 rounded-lg text-sm font-semibold flex items-center gap-2 transition {{ request()->routeIs('orders.*') ? 'bg-brand-800 text-white shadow-sm' : 'text-emerald-100 hover:bg-brand-800/60 hover:text-white' }}">
                        <i data-lucide="truck" class="w-4 h-4"></i> Pesanan &amp; Lacak
                    </a>
                    @if (auth()->user()->role !== 'petani')
                        <a href="{{ route('dashboard') }}"
                           class="px-3.5 py-2 rounded-lg text-sm font-semibold flex items-center gap-2 transition {{ request()->routeIs('dashboard') ? 'bg-brand-800 text-white shadow-sm' : 'text-emerald-100 hover:bg-brand-800/60 hover:text-white' }}">
                            <i data-lucide="layout-dashboard" class="w-4 h-4"></i> Dashboard BI
                        </a>
                    @endif
                    <a href="{{ route('spk.index') }}"
                       class="px-3.5 py-2 rounded-lg text-sm font-semibold flex items-center gap-2 transition {{ request()->routeIs('spk.*') ? 'bg-brand-800 text-white shadow-sm' : 'text-emerald-100 hover:bg-brand-800/60 hover:text-white' }}">
                        <i data-lucide="sliders-horizontal" class="w-4 h-4"></i> SPK Pemasok
                    </a>
                    @if (auth()->user()->role !== 'petani')
                        <a href="{{ route('analytics.index') }}"
                           class="px-3.5 py-2 rounded-lg text-sm font-semibold flex items-center gap-2 transition {{ request()->routeIs('analytics.*', 'ba.*') ? 'bg-brand-800 text-white shadow-sm' : 'text-emerald-100 hover:bg-brand-800/60 hover:text-white' }}">
                            <i data-lucide="trending-up" class="w-4 h-4"></i> Analisis BA
                        </a>
                    @endif
                </div>

                <div class="flex items-center gap-2">
                    @if (in_array(auth()->user()->role, ['petani', 'pengepul', 'admin']))
                        <a href="{{ route('products.create') }}"
                           class="hidden sm:inline-flex items-center gap-1.5 bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold px-3.5 py-2 rounded-lg shadow-sm transition">
                            <i data-lucide="plus-circle" class="w-4 h-4"></i>
                            <span>Tambah Produk</span>
                        </a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg text-xs font-semibold bg-brand-950/60 hover:bg-red-600/80 text-emerald-100 hover:text-white border border-brand-800 transition">
                            <i data-lucide="log-out" class="w-3.5 h-3.5"></i>
                            <span>Keluar</span>
                        </button>
                    </form>
                </div>
            @else
                @if (! request()->routeIs('login', 'register'))
                    <div class="flex items-center gap-2">
                        <a href="{{ route('login') }}"
                           class="px-3.5 py-2 rounded-lg text-xs font-semibold border border-emerald-400/30 text-emerald-100 hover:bg-brand-800 hover:text-white transition">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}"
                           class="px-3.5 py-2 rounded-lg text-xs font-bold bg-emerald-600 hover:bg-emerald-500 text-white shadow-sm transition">
                            Daftar Akun
                        </a>
                    </div>
                @else
                    <div class="flex items-center gap-2 text-xs">
                        @if (request()->routeIs('login'))
                            <span class="text-emerald-200/80 hidden sm:inline">Belum punya akun?</span>
                            <a href="{{ route('register') }}"
                               class="px-3.5 py-2 rounded-lg font-bold bg-emerald-600 hover:bg-emerald-500 text-white shadow-sm transition">
                                Daftar Akun
                            </a>
                        @else
                            <span class="text-emerald-200/80 hidden sm:inline">Sudah punya akun?</span>
                            <a href="{{ route('login') }}"
                               class="px-3.5 py-2 rounded-lg font-bold bg-emerald-600 hover:bg-emerald-500 text-white shadow-sm transition">
                                Masuk
                            </a>
                        @endif
                    </div>
                @endif
            @endauth
        </div>

        @auth
            <div class="flex md:hidden items-center gap-1 pb-2.5 overflow-x-auto text-xs">
                <a href="{{ route('products.index') }}"
                   class="px-3 py-1.5 rounded-lg font-semibold whitespace-nowrap {{ request()->routeIs('products.*') ? 'bg-brand-800 text-white' : 'text-emerald-100' }}">
                    Katalog
                </a>
                <a href="{{ route('orders.index') }}"
                   class="px-3 py-1.5 rounded-lg font-semibold whitespace-nowrap {{ request()->routeIs('orders.*') ? 'bg-brand-800 text-white' : 'text-emerald-100' }}">
                    Pesanan &amp; Lacak
                </a>
                @if (auth()->user()->role !== 'petani')
                    <a href="{{ route('dashboard') }}"
                       class="px-3 py-1.5 rounded-lg font-semibold whitespace-nowrap {{ request()->routeIs('dashboard') ? 'bg-brand-800 text-white' : 'text-emerald-100' }}">
                        Dashboard BI
                    </a>
                @endif
                <a href="{{ route('spk.index') }}"
                   class="px-3 py-1.5 rounded-lg font-semibold whitespace-nowrap {{ request()->routeIs('spk.*') ? 'bg-brand-800 text-white' : 'text-emerald-100' }}">
                    SPK Pemasok
                </a>
                @if (auth()->user()->role !== 'petani')
                    <a href="{{ route('analytics.index') }}"
                       class="px-3 py-1.5 rounded-lg font-semibold whitespace-nowrap {{ request()->routeIs('analytics.*', 'ba.*') ? 'bg-brand-800 text-white' : 'text-emerald-100' }}">
                        Analisis BA
                    </a>
                @endif
            </div>
        @endauth
    </div>
</nav>

<div class="flex-1 flex flex-col @yield('wrapper_class')">
<main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8 space-y-6">
    @if (session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-sm font-medium flex items-center gap-3 shadow-sm">
            <i data-lucide="check-circle-2" class="w-5 h-5 text-emerald-600 shrink-0"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif
    @if (session('error'))
        <div class="p-4 rounded-2xl bg-red-50 border border-red-200 text-red-900 text-sm font-medium flex items-center gap-3 shadow-sm">
            <i data-lucide="alert-circle" class="w-5 h-5 text-red-600 shrink-0"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif
    @if ($errors->has('order'))
        <div class="p-4 rounded-2xl bg-red-50 border border-red-200 text-red-900 text-sm font-medium flex items-center gap-3 shadow-sm">
            <i data-lucide="alert-triangle" class="w-5 h-5 text-red-600 shrink-0"></i>
            <span>{{ $errors->first('order') }}</span>
        </div>
    @endif

    @yield('content')
</main>

<footer class="mt-auto @yield('footer_class', 'border-t border-gray-200 bg-white')">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs @yield('footer_text_class', 'text-gray-600')">
        <span class="font-semibold @yield('footer_brand_class', 'text-brand-900')">TEMBAKU ID &mdash; Sistem Transaksi &amp; Rantai Pasok Tembakau</span>
        <span>Laravel &bull; MySQL &bull; Business Intelligence</span>
    </div>
</footer>
</div>

@include('partials.json_modal')
<script>
    if (window.lucide) {
        lucide.createIcons();
    }
</script>
@stack('scripts')
</body>
</html>
