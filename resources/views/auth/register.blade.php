@extends('layouts.app')
@section('title', 'Daftar')
@section('wrapper_class', 'login-bg')
@section('footer_class', 'bg-transparent border-t border-white/15')
@section('footer_text_class', 'text-white/80')
@section('footer_brand_class', 'text-white')

@push('styles')
@include('partials.auth_bg')
@endpush

@section('content')
<div class="min-h-[calc(100vh-12rem)] flex items-center justify-center py-6 sm:py-10">
    <div class="w-full max-w-2xl bg-black/30 backdrop-blur-sm rounded-2xl border border-white/20 p-7 sm:p-10 space-y-6">
        <div class="flex items-center gap-3">
            <img src="{{ asset('img/logo.svg') }}" alt="TEMBAKU" class="w-10 h-10 rounded-lg border border-white/20 shadow-sm shrink-0">
            <div>
                <h1 class="text-xl sm:text-2xl font-extrabold text-white tracking-[-0.02em]">Daftar Akun TEMBAKU</h1>
                <p class="text-xs sm:text-sm text-white/80">Bergabung sebagai Petani, Pengepul, atau Pabrik / Pembeli.</p>
            </div>
        </div>

        <form method="POST" action="{{ route('register') }}" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-white/95 mb-1.5">Nama Lengkap / Usaha <span class="text-red-300">*</span></label>
                    <input type="text" name="name" value="{{ old('name') }}" required placeholder="Contoh: UD Tani Jaya"
                           class="w-full px-3.5 py-2.5 text-sm text-white placeholder:text-white/55 bg-black/30 border {{ $errors->has('name') ? 'border-red-400' : 'border-white/25' }} rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-400 focus:border-emerald-400 transition">
                    @error('name')<p class="text-xs text-red-300 mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-white/95 mb-1.5">Email <span class="text-red-300">*</span></label>
                    <input type="email" name="email" value="{{ old('email') }}" required placeholder="nama@tembaku.test"
                           class="w-full px-3.5 py-2.5 text-sm text-white placeholder:text-white/55 bg-black/30 border {{ $errors->has('email') ? 'border-red-400' : 'border-white/25' }} rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-400 focus:border-emerald-400 transition">
                    @error('email')<p class="text-xs text-red-300 mt-1">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-white/95 mb-1.5">Peran <span class="text-red-300">*</span></label>
                    <select name="role" required
                            class="w-full px-3.5 py-2.5 text-sm text-white bg-black/30 border {{ $errors->has('role') ? 'border-red-400' : 'border-white/25' }} rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-400 focus:border-emerald-400 transition">
                        <option value="" class="bg-[#141C16] text-white">-- Pilih peran --</option>
                        @foreach (['petani' => 'Petani', 'pengepul' => 'Pengepul', 'pabrik' => 'Pabrik / Pembeli'] as $v => $l)
                            <option value="{{ $v }}" class="bg-[#141C16] text-white" @selected(old('role') === $v)>{{ $l }}</option>
                        @endforeach
                    </select>
                    @error('role')<p class="text-xs text-red-300 mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-white/95 mb-1.5">No. Telepon</label>
                    <input type="text" name="phone" value="{{ old('phone') }}" placeholder="0812xxxxxxxx"
                           class="w-full px-3.5 py-2.5 text-sm text-white placeholder:text-white/55 bg-black/30 border border-white/25 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-400 focus:border-emerald-400 transition">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-white/95 mb-1.5">Password <span class="text-red-300">*</span></label>
                    <div class="relative">
                        <input id="reg-pass" type="password" name="password" required placeholder="Min. 6 karakter"
                               class="w-full pl-3.5 pr-10 py-2.5 text-sm text-white placeholder:text-white/55 bg-black/30 border {{ $errors->has('password') ? 'border-red-400' : 'border-white/25' }} rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-400 focus:border-emerald-400 transition">
                        <button type="button" onclick="toggleRegPass('reg-pass', this)"
                                aria-label="Tampilkan atau sembunyikan password"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-white/70 hover:text-white">
                            <i data-lucide="eye" class="w-4 h-4"></i>
                        </button>
                    </div>
                    @error('password')<p class="text-xs text-red-300 mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-white/95 mb-1.5">Ulangi Password <span class="text-red-300">*</span></label>
                    <div class="relative">
                        <input id="reg-pass-conf" type="password" name="password_confirmation" required placeholder="Ulangi password"
                               class="w-full pl-3.5 pr-10 py-2.5 text-sm text-white placeholder:text-white/55 bg-black/30 border border-white/25 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-400 focus:border-emerald-400 transition">
                        <button type="button" onclick="toggleRegPass('reg-pass-conf', this)"
                                aria-label="Tampilkan atau sembunyikan password"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-white/70 hover:text-white">
                            <i data-lucide="eye" class="w-4 h-4"></i>
                        </button>
                    </div>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-white/95 mb-1.5">Alamat / Wilayah Sentra</label>
                <textarea name="address" rows="2" placeholder="Contoh: Pamekasan, Madura"
                          class="w-full px-3.5 py-2.5 text-sm text-white placeholder:text-white/55 bg-black/30 border border-white/25 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-400 focus:border-emerald-400 transition">{{ old('address') }}</textarea>
            </div>

            <button type="submit"
                    class="w-full py-3.5 px-6 bg-[#1F4D2B] hover:bg-[#153728] active:scale-[0.98] text-white font-bold text-sm rounded-xl border border-white/15 transition flex items-center justify-center gap-2 cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-400">
                <i data-lucide="check-circle" class="w-4 h-4"></i>
                <span>Daftar Sekarang</span>
            </button>

            <p class="pt-4 border-t border-white/15 text-center text-xs sm:text-sm text-white/80">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="font-bold text-emerald-300 hover:text-emerald-200 hover:underline">Masuk di sini</a>
            </p>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function toggleRegPass(id, btn) {
        const input = document.getElementById(id);
        const isPass = input.type === 'password';
        input.type = isPass ? 'text' : 'password';
        btn.innerHTML = isPass
            ? '<i data-lucide="eye-off" class="w-4 h-4"></i>'
            : '<i data-lucide="eye" class="w-4 h-4"></i>';
        if (window.lucide) lucide.createIcons();
    }
</script>
@endpush
