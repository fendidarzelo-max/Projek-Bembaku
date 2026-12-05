@extends('layouts.app')
@section('title', 'Buat Pesanan')
@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h4 class="mb-3">Buat Pesanan Baru</h4>

                <div class="p-3 mb-3 rounded" style="background:#e8f3ec">
                    <div class="fw-bold">{{ $product->name }} <span class="badge bg-success">Grade {{ $product->grade }}</span></div>
                    <div class="small text-muted">Penjual: {{ $product->seller->name }}</div>
                    <div class="mt-1">Harga: <b>Rp {{ number_format($product->price_per_kg, 0, ',', '.') }} / kg</b> &middot; Stok tersedia: <b>{{ number_format($stok, 0, ',', '.') }} kg</b></div>
                </div>

                <form method="POST" action="{{ route('orders.store', $product) }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Jumlah pesanan (kg)</label>
                        <input type="number" step="1" min="1" max="{{ (int) $stok }}" id="qty" name="quantity_kg" value="{{ old('quantity_kg') }}"
                               class="form-control @error('quantity_kg') is-invalid @enderror" required>
                        @error('quantity_kg')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="d-flex justify-content-between align-items-center p-3 mb-3 border rounded">
                        <span>Total pembayaran</span>
                        <span class="fs-5 fw-bold" id="total">Rp 0</span>
                    </div>
                    <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">Batal</a>
                    <button class="btn btn-success">Kirim Pesanan</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const harga = {{ (float) $product->price_per_kg }};
    const qty = document.getElementById('qty');
    const total = document.getElementById('total');
    function hitung() {
        const q = parseFloat(qty.value) || 0;
        total.textContent = 'Rp ' + Math.round(q * harga).toLocaleString('id-ID');
    }
    qty.addEventListener('input', hitung);
    hitung();
</script>
@endpush
