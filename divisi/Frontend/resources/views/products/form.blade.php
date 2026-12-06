@extends('layouts.app')
@section('title', $product->exists ? 'Ubah Produk' : 'Tambah Produk')
@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="bg-gradient-to-r from-brand-900 to-brand-800 px-6 sm:px-8 py-5 text-white flex items-center justify-between">
            <div>
                <h2 class="text-xl font-extrabold flex items-center gap-2">
                    <i data-lucide="{{ $product->exists ? 'pencil' : 'package-plus' }}" class="w-5 h-5 text-emerald-300"></i>
                    {{ $product->exists ? 'Ubah Produk Tembakau' : 'Tambah Produk Tembakau' }}
                </h2>
                <p class="text-xs text-emerald-100/80 mt-0.5">Lengkapi informasi varietas, grade mutu, harga, dan stok.</p>
            </div>
            <a href="{{ route('products.index') }}" class="text-xs font-semibold text-emerald-200 hover:text-white">&larr; Katalog</a>
        </div>

        <form method="POST" action="{{ $product->exists ? route('products.update', $product) : route('products.store') }}" class="p-6 sm:p-8 space-y-5">
            @csrf
            @if ($product->exists) @method('PUT') @endif

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1.5">Nama Produk / Varietas <span class="text-red-500">*</span></label>
                <input type="text" name="name" value="{{ old('name', $product->name) }}" required
                       placeholder="Contoh: Tembakau Rajangan Madura"
                       class="w-full px-3.5 py-2.5 text-sm bg-gray-50 border {{ $errors->has('name') ? 'border-red-500' : 'border-gray-200' }} rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:bg-white">
                @error('name')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1.5">Grade Mutu <span class="text-red-500">*</span></label>
                    <select name="grade" required
                            class="w-full px-3.5 py-2.5 text-sm bg-gray-50 border {{ $errors->has('grade') ? 'border-red-500' : 'border-gray-200' }} rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:bg-white">
                        @foreach (['A', 'B', 'C'] as $g)
                            <option value="{{ $g }}" @selected(old('grade', $product->grade) === $g)>Grade {{ $g }}</option>
                        @endforeach
                    </select>
                    @error('grade')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1.5">Harga per kg (Rp) <span class="text-red-500">*</span></label>
                    <input type="number" step="0.01" min="0" name="price_per_kg" value="{{ old('price_per_kg', $product->price_per_kg) }}" required
                           class="w-full px-3.5 py-2.5 text-sm font-mono bg-gray-50 border {{ $errors->has('price_per_kg') ? 'border-red-500' : 'border-gray-200' }} rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:bg-white">
                    @error('price_per_kg')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1.5">
                    {{ $product->exists ? 'Tambah Stok Baru (kg, opsional)' : 'Stok Awal (kg, opsional)' }}
                </label>
                <input type="number" step="0.01" min="0" name="stock_kg" value="{{ old('stock_kg') }}"
                       placeholder="{{ $product->exists ? 'Kosongkan jika tidak menambah batch stok' : 'Contoh: 500' }}"
                       class="w-full px-3.5 py-2.5 text-sm font-mono bg-gray-50 border {{ $errors->has('stock_kg') ? 'border-red-500' : 'border-gray-200' }} rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:bg-white">
                @error('stock_kg')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1.5">Deskripsi &amp; Keterangan Mutu</label>
                <textarea name="description" rows="3" placeholder="Keterangan kadar air, panen, atau kesiapan kirim..."
                          class="w-full px-3.5 py-2.5 text-sm bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:bg-white">{{ old('description', $product->description) }}</textarea>
            </div>

            <div class="pt-2 flex items-center gap-3">
                <button type="submit"
                        class="px-6 py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-600 text-white text-sm font-bold shadow transition flex items-center gap-2">
                    <i data-lucide="save" class="w-4 h-4"></i>
                    <span>Simpan Produk</span>
                </button>
                <a href="{{ route('products.index') }}"
                   class="px-5 py-2.5 rounded-xl border border-gray-200 hover:bg-gray-100 text-gray-700 text-sm font-semibold transition">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
