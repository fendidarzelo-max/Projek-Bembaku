@extends('layouts.app')
@section('title', 'Daftar')
@section('content')
<div class="min-h-[calc(100vh-12rem)] flex items-center justify-center py-4">
    <div class="w-full max-w-2xl bg-white rounded-3xl shadow-2xl shadow-brand-950/10 border border-gray-100 overflow-hidden">
        <div class="bg-gradient-to-r from-brand-950 via-brand-900 to-brand-800 px-8 py-6 text-white relative overflow-hidden">
            <div class="absolute -right-8 -top-8 opacity-10 pointer-events-none">
                <img src="{{ asset('img/logo.svg') }}" class="w-36 h-36" alt="">
            </div>
            <div class="relative z-10">
                <h2 class="text-xl sm:text-2xl font-extrabold flex items-center gap-2">
                    <i data-lucide="user-plus" class="w-6 h-6 text-emerald-300"></i>
                    Daftar Akun TEMBAKU ID
                </h2>
                <p class="text-xs sm:text-sm text-emerald-100/80 mt-1">Bergabung sebagai Petani, Pengepul, atau Pabrik / Pembeli.</p>
            </div>
        </div>

        <form method="POST" action="{{ route('register') }}" class="p-8 space-y-4">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1.5">Nama Lengkap / Usaha <span class="text-red-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name') }}" required placeholder="Contoh: UD Tani Jaya"
                           class="w-full px-3.5 py-2.5 text-sm bg-gray-50 border {{ $errors->has('name') ? 'border-red-500' : 'border-gray-200' }} rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:bg-white">
                    @error('name')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1.5">Email <span class="text-red-500">*</span></label>
                    <input type="email" name="email" value="{{ old('email') }}" required placeholder="nama@tembaku.test"
                           class="w-full px-3.5 py-2.5 text-sm bg-gray-50 border {{ $errors->has('email') ? 'border-red-500' : 'border-gray-200' }} rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:bg-white">
                    @error('email')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1.5">Peran <span class="text-red-500">*</span></label>
                    <select name="role" required
                            class="w-full px-3.5 py-2.5 text-sm bg-gray-50 border {{ $errors->has('role') ? 'border-red-500' : 'border-gray-200' }} rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:bg-white">
                        <option value="">-- Pilih peran --</option>
                        @foreach (['petani' => 'Petani', 'pengepul' => 'Pengepul', 'pabrik' => 'Pabrik / Pembeli'] as $v => $l)
                            <option value="{{ $v }}" @selected(old('role') === $v)>{{ $l }}</option>
                        @endforeach
                    </select>
                    @error('role')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1.5">No. Telepon</label>
                    <input type="text" name="phone" value="{{ old('phone') }}" placeholder="0812xxxxxxxx"
                           class="w-full px-3.5 py-2.5 text-sm bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:bg-white">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1.5">Password <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <input id="reg-pass" type="password" name="password" required placeholder="Min. 6 karakter"
                               class="w-full pl-3.5 pr-10 py-2.5 text-sm bg-gray-50 border {{ $errors->has('password') ? 'border-red-500' : 'border-gray-200' }} rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:bg-white">
                        <button type="button" onclick="toggleRegPass('reg-pass', this)"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-700">
                            <i data-lucide="eye" class="w-4 h-4"></i>
                        </button>
                    </div>
                    @error('password')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1.5">Ulangi Password <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <input id="reg-pass-conf" type="password" name="password_confirmation" required placeholder="Ulangi password"
                               class="w-full pl-3.5 pr-10 py-2.5 text-sm bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:bg-white">
                        <button type="button" onclick="toggleRegPass('reg-pass-conf', this)"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-700">
                            <i data-lucide="eye" class="w-4 h-4"></i>
                        </button>
                    </div>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1.5">Alamat / Wilayah Sentra</label>
                <textarea name="address" rows="2" placeholder="Contoh: Pamekasan, Madura"
                          class="w-full px-3.5 py-2.5 text-sm bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:bg-white">{{ old('address') }}</textarea>
            </div>

            <button type="submit"
                    class="w-full py-3.5 px-6 bg-gradient-to-r from-brand-900 to-emerald-700 hover:from-brand-800 hover:to-emerald-600 text-white font-bold text-sm rounded-xl shadow-lg shadow-emerald-900/15 transition flex items-center justify-center gap-2">
                <i data-lucide="check-circle" class="w-4 h-4"></i>
                <span>Daftar Sekarang</span>
            </button>

            <p class="pt-2 text-center text-xs text-gray-600">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="font-bold text-emerald-700 hover:underline">Masuk di sini</a>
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
