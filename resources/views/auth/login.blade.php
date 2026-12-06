@extends('layouts.app')
@section('title', 'Masuk')
@section('content')
<div class="min-h-[calc(100vh-12rem)] flex items-center justify-center py-4 sm:py-6">
    <div class="w-full max-w-5xl grid grid-cols-1 lg:grid-cols-12 bg-white rounded-3xl shadow-2xl shadow-brand-950/10 border border-gray-100 overflow-hidden">

        <!-- Left Brand Showcase -->
        <div class="lg:col-span-5 bg-gradient-to-br from-brand-950 via-brand-900 to-brand-800 text-white p-8 sm:p-10 flex flex-col justify-between relative overflow-hidden">
            <!-- Soft radial glow & subtle watermark placed safely in top-right -->
            <div class="absolute -right-16 -top-16 w-64 h-64 rounded-full bg-emerald-500/10 blur-2xl pointer-events-none"></div>
            <div class="absolute -right-10 -bottom-10 opacity-[0.07] pointer-events-none">
                <img src="{{ asset('img/logo.svg') }}" alt="" class="w-64 h-64">
            </div>

            <div class="relative z-10 space-y-6">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('img/logo.svg') }}" alt="TEMBAKU" class="w-11 h-11 rounded-2xl shadow-lg bg-brand-950/40 p-1">
                    <div>
                        <span class="text-lg font-extrabold tracking-wide text-white">TEMBAKU <span class="text-emerald-300">ID</span></span>
                        <p class="text-[11px] text-emerald-200/80">Platform Rantai Pasok Tembakau</p>
                    </div>
                </div>

                <div class="space-y-2.5">
                    <h1 class="text-2xl sm:text-3xl font-extrabold leading-snug tracking-tight">
                        Kelola Perdagangan Tembakau Secara <span class="text-emerald-300">Terintegrasi</span>
                    </h1>
                    <p class="text-emerald-100/80 text-xs sm:text-sm leading-relaxed">
                        Satu sistem untuk petani, pengepul, dan pabrikan: katalog stok batch FIFO, pembayaran, pelacakan pengiriman, SPK pemasok, dan Business Intelligence.
                    </p>
                </div>

                <div class="space-y-3 pt-1 text-xs">
                    <div class="flex items-center gap-3 p-3 rounded-2xl bg-white/5 border border-white/10 backdrop-blur-sm">
                        <div class="w-9 h-9 rounded-xl bg-emerald-500/20 text-emerald-300 flex items-center justify-center shrink-0">
                            <i data-lucide="package-check" class="w-4 h-4"></i>
                        </div>
                        <div>
                            <p class="font-bold text-white">Transaksi &amp; Stok FIFO</p>
                            <p class="text-emerald-100/70 text-[11px]">Grade A, B, C dengan pengurangan stok otomatis</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-3 p-3 rounded-2xl bg-white/5 border border-white/10 backdrop-blur-sm">
                        <div class="w-9 h-9 rounded-xl bg-amber-500/20 text-amber-300 flex items-center justify-center shrink-0">
                            <i data-lucide="sliders-horizontal" class="w-4 h-4"></i>
                        </div>
                        <div>
                            <p class="font-bold text-white">SPK Pemasok &amp; Dashboard BI</p>
                            <p class="text-emerald-100/70 text-[11px]">Pemeringkatan SAW, tren omzet &amp; proyeksi BA</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="relative z-10 mt-8 pt-4 border-t border-white/10 flex items-center justify-between text-[11px] text-emerald-200/75">
                <span>Pamekasan &bull; Temanggung &bull; Bojonegoro</span>
                <span class="font-semibold text-emerald-300">v1.0</span>
            </div>
        </div>

        <!-- Right Login Form -->
        <div class="lg:col-span-7 p-8 sm:p-12 flex flex-col justify-center bg-white">
            <div class="max-w-md w-full mx-auto space-y-6">
                <div>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-800 text-[11px] font-bold border border-emerald-200 mb-3">
                        <i data-lucide="shield-check" class="w-3.5 h-3.5"></i> Akses Pengguna
                    </span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-brand-900 tracking-tight">Masuk ke Akun Anda</h2>
                    <p class="text-xs sm:text-sm text-gray-500 mt-1">Silakan masukkan email dan password yang terdaftar.</p>
                </div>

                @if ($errors->any())
                    <div class="p-3.5 rounded-xl bg-red-50 border border-red-200 text-red-800 text-xs font-semibold flex items-center gap-2.5">
                        <i data-lucide="alert-circle" class="w-4 h-4 text-red-600 shrink-0"></i>
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="space-y-4">
                    @csrf
                    <div>
                        <label for="login-email" class="block text-xs font-bold text-gray-700 mb-1.5">Alamat Email</label>
                        <div class="relative">
                            <i data-lucide="mail" class="w-4 h-4 text-gray-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                            <input id="login-email" type="email" name="email" value="{{ old('email') }}" required autofocus
                                   placeholder="nama@tembaku.test"
                                   class="w-full pl-10 pr-4 py-3 text-sm bg-gray-50 border {{ $errors->has('email') ? 'border-red-400 bg-red-50/40' : 'border-gray-200' }} rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:bg-white focus:border-emerald-600 transition">
                        </div>
                    </div>

                    <div>
                        <label for="login-password" class="block text-xs font-bold text-gray-700 mb-1.5">Password</label>
                        <div class="relative">
                            <i data-lucide="lock" class="w-4 h-4 text-gray-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                            <input id="login-password" type="password" name="password" required
                                   placeholder="Masukkan password"
                                   class="w-full pl-10 pr-11 py-3 text-sm bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:bg-white focus:border-emerald-600 transition">
                            <button type="button" onclick="togglePassword('login-password', this)"
                                    title="Tampilkan / sembunyikan password"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 p-1 text-gray-400 hover:text-gray-700 rounded-lg transition">
                                <i data-lucide="eye" class="w-4 h-4"></i>
                            </button>
                        </div>
                    </div>

                    <button type="submit"
                            class="w-full py-3.5 px-5 bg-gradient-to-r from-brand-900 to-emerald-700 hover:from-brand-800 hover:to-emerald-600 text-white font-bold text-sm rounded-xl shadow-lg shadow-emerald-900/15 hover:shadow-xl transition flex items-center justify-center gap-2 cursor-pointer">
                        <i data-lucide="log-in" class="w-4 h-4"></i>
                        <span>Masuk ke Dashboard</span>
                    </button>
                </form>

                <!-- Quick Demo Account Filler -->
                <div class="pt-4 border-t border-gray-100 space-y-2.5">
                    <div class="flex items-center justify-between text-[11px] text-gray-500">
                        <span class="font-bold text-gray-600">Isi Cepat Akun Demo</span>
                        <span>Password: <code class="px-1.5 py-0.5 rounded bg-gray-100 text-brand-900 font-mono font-bold">password</code></span>
                    </div>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                        <button type="button" onclick="fillDemo('admin@tembaku.test')"
                                class="px-2.5 py-2 rounded-xl border border-gray-200 hover:border-emerald-500 hover:bg-emerald-50 text-gray-700 hover:text-emerald-900 text-xs font-bold transition text-center">
                            Admin
                        </button>
                        <button type="button" onclick="fillDemo('slamet@tembaku.test')"
                                class="px-2.5 py-2 rounded-xl border border-gray-200 hover:border-emerald-500 hover:bg-emerald-50 text-gray-700 hover:text-emerald-900 text-xs font-bold transition text-center">
                            Petani
                        </button>
                        <button type="button" onclick="fillDemo('tanimakmur@tembaku.test')"
                                class="px-2.5 py-2 rounded-xl border border-gray-200 hover:border-emerald-500 hover:bg-emerald-50 text-gray-700 hover:text-emerald-900 text-xs font-bold transition text-center">
                            Pengepul
                        </button>
                        <button type="button" onclick="fillDemo('nusantara@tembaku.test')"
                                class="px-2.5 py-2 rounded-xl border border-gray-200 hover:border-emerald-500 hover:bg-emerald-50 text-gray-700 hover:text-emerald-900 text-xs font-bold transition text-center">
                            Pabrik
                        </button>
                    </div>
                </div>

                <p class="text-center text-xs text-gray-600">
                    Belum punya akun?
                    <a href="{{ route('register') }}" class="font-bold text-emerald-700 hover:text-emerald-800 hover:underline">Daftar sekarang</a>
                </p>
            </div>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
    function fillDemo(email) {
        document.getElementById('login-email').value = email;
        document.getElementById('login-password').value = 'password';
        document.getElementById('login-email').focus();
    }

    function togglePassword(inputId, btn) {
        const input = document.getElementById(inputId);
        const isPass = input.type === 'password';
        input.type = isPass ? 'text' : 'password';
        btn.innerHTML = isPass
            ? '<i data-lucide="eye-off" class="w-4 h-4"></i>'
            : '<i data-lucide="eye" class="w-4 h-4"></i>';
        if (window.lucide) lucide.createIcons();
    }
</script>
@endpush
