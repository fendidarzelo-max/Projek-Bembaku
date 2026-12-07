@extends('layouts.app')
@section('title', 'Masuk')
@section('wrapper_class', 'login-bg')
@section('footer_class', 'bg-transparent border-t border-white/15')
@section('footer_text_class', 'text-white/80')
@section('footer_brand_class', 'text-white')

@push('styles')
@include('partials.auth_bg')
@endpush

@section('content')
<div class="min-h-[calc(100vh-12rem)] flex items-center justify-center py-6 sm:py-10">
    <div class="w-full max-w-md bg-black/30 backdrop-blur-sm rounded-2xl border border-white/20 p-7 sm:p-10 space-y-6">
        <div class="flex items-center gap-3">
            <img src="{{ asset('img/logo.svg') }}" alt="TEMBAKU" class="w-10 h-10 rounded-lg border border-white/20 shadow-sm shrink-0">
            <div>
                <p class="text-sm font-extrabold tracking-tight text-white">TEMBAKU</p>
                <p class="text-xs text-white/80">Ekosistem Digital Tembakau Indonesia</p>
            </div>
        </div>

        <div>
            <h1 class="text-2xl sm:text-[1.75rem] font-extrabold text-white tracking-[-0.02em]">Masuk ke Akun Anda</h1>
            <p class="text-sm text-white/80 mt-1">Silakan masukkan email dan password yang terdaftar.</p>
        </div>

        @if ($errors->any())
            <div class="p-3.5 rounded-xl bg-red-950/75 border border-red-400/50 text-red-100 text-xs font-semibold flex items-center gap-2.5">
                <i data-lucide="alert-circle" class="w-4 h-4 text-red-300 shrink-0"></i>
                <span>{{ $errors->first() }}</span>
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf
            <div>
                <label for="login-email" class="block text-xs font-bold text-white/95 mb-1.5">Alamat Email</label>
                <div class="relative">
                    <i data-lucide="mail" class="w-4 h-4 text-white/70 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                    <input id="login-email" type="email" name="email" value="{{ old('email') }}" required autofocus
                           placeholder="nama@tembaku.test"
                           class="w-full pl-10 pr-4 py-3 text-sm text-white placeholder:text-white/55 bg-black/30 border {{ $errors->has('email') ? 'border-red-400' : 'border-white/25' }} rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-400 focus:border-emerald-400 transition">
                </div>
            </div>

            <div>
                <label for="login-password" class="block text-xs font-bold text-white/95 mb-1.5">Password</label>
                <div class="relative">
                    <i data-lucide="lock" class="w-4 h-4 text-white/70 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                    <input id="login-password" type="password" name="password" required
                           placeholder="Masukkan password"
                           class="w-full pl-10 pr-11 py-3 text-sm text-white placeholder:text-white/55 bg-black/30 border border-white/25 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-400 focus:border-emerald-400 transition">
                    <button type="button" onclick="togglePassword('login-password', this)"
                            aria-label="Tampilkan atau sembunyikan password"
                            class="absolute right-3 top-1/2 -translate-y-1/2 p-1 text-white/70 hover:text-white rounded-lg transition focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-400">
                        <i data-lucide="eye" class="w-4 h-4"></i>
                    </button>
                </div>
            </div>

            <button type="submit"
                    class="w-full py-3.5 px-5 bg-[#1F4D2B] hover:bg-[#153728] active:scale-[0.98] text-white font-bold text-sm rounded-xl border border-white/15 transition flex items-center justify-center gap-2 cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-400 focus-visible:ring-offset-2 focus-visible:ring-offset-transparent">
                <i data-lucide="log-in" class="w-4 h-4"></i>
                <span>Masuk</span>
            </button>
        </form>

        <p class="pt-4 border-t border-white/15 text-center text-xs sm:text-sm text-white/80">
            Belum punya akun?
            <a href="{{ route('register') }}" class="font-bold text-emerald-300 hover:text-emerald-200 hover:underline focus:outline-none focus-visible:underline">Daftar sekarang</a>
        </p>
    </div>
</div>
@endsection

@push('scripts')
<script>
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
