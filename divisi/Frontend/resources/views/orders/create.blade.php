@extends('layouts.app')
@section('title', 'Buat Pesanan')
@section('content')
<div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 sm:p-8">
    <div class="border-b border-gray-100 pb-4 mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
        <div>
            <h2 class="text-2xl font-extrabold text-brand-900 flex items-center gap-2">
                <i data-lucide="shopping-cart" class="w-6 h-6 text-emerald-700"></i>
                Buat Pesanan Baru
            </h2>
            <p class="text-xs sm:text-sm text-gray-500 mt-1">Tentukan kuantitas pemesanan (kg) sesuai kebutuhan pabrik/pengepul.</p>
        </div>
        <a href="{{ route('products.index') }}" class="text-xs font-semibold text-gray-500 hover:text-brand-900">&larr; Kembali ke Katalog</a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        <!-- Left 4 Cols: Selected Tobacco Preview Card (Figma Screen 3) -->
        <div class="lg:col-span-4 space-y-4">
            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Tembakau Yang Dipilih</label>

            <div class="bg-brand-950 text-white rounded-2xl p-5 shadow-lg border border-brand-800 space-y-4">
                <div class="w-full h-36 rounded-xl overflow-hidden bg-brand-900 flex items-center justify-center relative p-2">
                    <img src="@include('products._image', ['product' => $product])" alt="{{ $product->name }}" class="w-full h-full object-contain">
                    <span class="absolute top-2 right-2 bg-emerald-500 text-white font-bold text-[10px] px-2.5 py-0.5 rounded-full shadow">
                        Grade {{ $product->grade }}
                    </span>
                </div>
                <div>
                    <h3 class="font-extrabold text-lg text-white">{{ $product->name }}</h3>
                    <p class="text-xs text-emerald-300 font-semibold mt-0.5">{{ $product->seller?->name ?? '-' }}</p>
                    @if ($product->seller?->address)
                        <p class="text-xs text-gray-300 mt-1 flex items-center gap-1">
                            <i data-lucide="map-pin" class="w-3.5 h-3.5 text-amber-400"></i>
                            {{ $product->seller->address }}
                        </p>
                    @endif
                </div>
                <div class="pt-3 border-t border-brand-800 flex items-center justify-between">
                    <div>
                        <span class="text-[10px] text-gray-400">Harga Satuan</span>
                        <p class="text-lg font-black text-amber-400">
                            Rp {{ number_format($product->price_per_kg, 0, ',', '.') }}
                            <span class="text-xs font-normal text-gray-300">/kg</span>
                        </p>
                    </div>
                    <div class="text-right">
                        <span class="text-[10px] text-gray-400">Stok Tersedia</span>
                        <p class="text-sm font-bold text-emerald-400">{{ number_format($stok, 0, ',', '.') }} kg</p>
                    </div>
                </div>
            </div>

            <div class="p-4 rounded-xl bg-gray-50 border border-gray-100 text-xs space-y-1">
                <p class="font-bold text-gray-800 flex items-center gap-1.5">
                    <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-600"></i>
                    Pengurangan Stok FIFO Otomatis
                </p>
                <p class="text-gray-500">Stok diambil dari batch panen terlama saat pembayaran dikonfirmasi.</p>
            </div>
        </div>

        <!-- Right 8 Cols: Quantity Input & Total Summary -->
        <div class="lg:col-span-8">
            <form method="POST" action="{{ route('orders.store', $product) }}" class="space-y-6">
                @csrf

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1.5">
                        Jumlah Pesanan (kg) <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <input type="number" step="1" min="1" max="{{ (int) $stok }}" id="qty" name="quantity_kg"
                               value="{{ old('quantity_kg', min(100, (int) $stok)) }}" required
                               class="w-full px-4 py-3 text-base font-bold text-gray-900 bg-gray-50 border {{ $errors->has('quantity_kg') ? 'border-red-500' : 'border-gray-200' }} rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:bg-white transition">
                        <span class="absolute right-4 top-1/2 -translate-y-1/2 text-xs font-bold text-gray-400">KG</span>
                    </div>
                    @error('quantity_kg')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror

                    <div class="flex flex-wrap items-center gap-2 mt-2.5">
                        <span class="text-[11px] text-gray-500 font-medium">Pilih cepat:</span>
                        @foreach ([50, 100, 300, 500] as $preset)
                            @if ($preset <= (int) $stok)
                                <button type="button" onclick="setQty({{ $preset }})"
                                        class="px-2.5 py-1 text-xs rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-800 font-bold transition">
                                    {{ number_format($preset, 0, ',', '.') }} kg
                                </button>
                            @endif
                        @endforeach
                        <button type="button" onclick="setQty({{ (int) $stok }})"
                                class="px-2.5 py-1 text-xs rounded-lg bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold transition">
                            Maks ({{ number_format((int) $stok, 0, ',', '.') }} kg)
                        </button>
                    </div>
                </div>

                <div class="bg-gray-50 rounded-2xl p-5 border border-gray-200 space-y-2.5 text-xs">
                    <div class="flex justify-between text-gray-600">
                        <span>Harga Satuan</span>
                        <span class="font-mono font-semibold text-gray-900">Rp {{ number_format($product->price_per_kg, 0, ',', '.') }} / kg</span>
                    </div>
                    <div class="flex justify-between text-gray-600">
                        <span>Kuantitas</span>
                        <span class="font-mono font-semibold text-gray-900" id="qty-preview">0 kg</span>
                    </div>
                    <div class="pt-3 border-t border-gray-200 flex justify-between items-baseline">
                        <span class="text-sm font-extrabold text-brand-900">Total Pembayaran</span>
                        <span class="text-2xl font-black text-brand-900 font-mono" id="total">Rp 0</span>
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row items-center gap-3">
                    <button type="submit"
                            class="w-full sm:flex-1 py-3 px-6 bg-emerald-700 hover:bg-emerald-600 text-white font-extrabold text-sm rounded-xl shadow-md transition flex items-center justify-center gap-2">
                        <i data-lucide="credit-card" class="w-4 h-4"></i>
                        <span>Buat Pesanan &amp; Lanjut Bayar</span>
                    </button>
                    <a href="{{ route('products.index') }}"
                       class="w-full sm:w-auto py-3 px-5 bg-white border border-gray-200 text-gray-700 hover:bg-gray-100 font-semibold text-xs rounded-xl text-center transition">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const harga = {{ (float) $product->price_per_kg }};
    const qty = document.getElementById('qty');
    const total = document.getElementById('total');
    const qtyPreview = document.getElementById('qty-preview');

    function setQty(val) {
        qty.value = val;
        hitung();
    }

    function hitung() {
        const q = parseFloat(qty.value) || 0;
        qtyPreview.textContent = q.toLocaleString('id-ID') + ' kg';
        total.textContent = 'Rp ' + Math.round(q * harga).toLocaleString('id-ID');
    }
    qty.addEventListener('input', hitung);
    hitung();
</script>
@endpush
