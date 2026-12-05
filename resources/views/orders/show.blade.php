@extends('layouts.app')
@section('title', 'Detail Pesanan')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Pesanan {{ $order->order_code }} @include('orders._badge', ['status' => $order->status])</h4>
    <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary btn-sm">&larr; Riwayat</a>
</div>

<div class="row g-3">
    <div class="col-md-8">
        <div class="card shadow-sm mb-3">
            <div class="card-body">
                <div class="row mb-2">
                    <div class="col-sm-6"><div class="text-muted small">Pembeli</div>{{ $order->buyer->name }}</div>
                    <div class="col-sm-6"><div class="text-muted small">Tanggal pesan</div>{{ $order->ordered_at?->format('d/m/Y H:i') }}</div>
                </div>
                <table class="table align-middle mb-0">
                    <thead class="table-success">
                        <tr><th>Produk</th><th>Penjual</th><th class="text-end">Jumlah (kg)</th><th class="text-end">Harga / kg</th><th class="text-end">Subtotal</th></tr>
                    </thead>
                    <tbody>
                    @foreach ($order->items as $i)
                        <tr>
                            <td>{{ $i->product->name }} <span class="badge bg-success">{{ $i->product->grade }}</span></td>
                            <td>{{ $i->product->seller->name }}</td>
                            <td class="text-end">{{ number_format($i->quantity_kg, 0, ',', '.') }}</td>
                            <td class="text-end">Rp {{ number_format($i->price_per_kg, 0, ',', '.') }}</td>
                            <td class="text-end">Rp {{ number_format($i->subtotal, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                    <tfoot>
                        <tr><th colspan="4" class="text-end">Total</th><th class="text-end">Rp {{ number_format($order->total_price, 0, ',', '.') }}</th></tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-body">
                <h6>Linimasa</h6>
                <ul class="mb-0">
                    <li>Pesanan dibuat: {{ $order->ordered_at?->format('d/m/Y H:i') }}</li>
                    @if ($order->payment && $order->payment->status === 'berhasil')
                        <li>Dibayar ({{ $order->payment->method }}): {{ $order->payment->paid_at?->format('d/m/Y H:i') }}</li>
                    @endif
                    @if ($order->shipment)
                        <li>Dikirim ({{ $order->shipment->courier }}{{ $order->shipment->tracking_no ? ', resi ' . $order->shipment->tracking_no : '' }})</li>
                        @if ($order->shipment->delivered_at)
                            <li>Diterima: {{ $order->shipment->delivered_at->format('d/m/Y H:i') }}</li>
                        @endif
                    @endif
                    @if ($order->status === 'dibatalkan')
                        <li class="text-danger">Pesanan dibatalkan</li>
                    @endif
                </ul>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        {{-- Pembeli: bayar atau batalkan --}}
        @if (($isBuyer || $isAdmin) && $order->status === 'menunggu')
            <div class="card shadow-sm mb-3">
                <div class="card-body">
                    <h6>Pembayaran</h6>
                    <form method="POST" action="{{ route('orders.pay', $order) }}">
                        @csrf
                        @foreach ($metode as $m)
                            <div class="form-check mb-1">
                                <input class="form-check-input" type="radio" name="method" id="m{{ $loop->index }}" value="{{ $m }}" @checked($loop->first) required>
                                <label class="form-check-label" for="m{{ $loop->index }}">{{ $m }}</label>
                            </div>
                        @endforeach
                        <button class="btn btn-success w-100 mt-2">Konfirmasi Pembayaran</button>
                        <div class="form-text">Simulasi pembayaran (belum terhubung payment gateway).</div>
                    </form>
                    <form method="POST" action="{{ route('orders.cancel', $order) }}" class="mt-2" onsubmit="return confirm('Batalkan pesanan ini?')">
                        @csrf
                        <button class="btn btn-outline-danger w-100">Batalkan Pesanan</button>
                    </form>
                </div>
            </div>
        @endif

        {{-- Penjual: kirim --}}
        @if (($isSeller || $isAdmin) && $order->status === 'dibayar')
            <div class="card shadow-sm mb-3">
                <div class="card-body">
                    <h6>Kirim Pesanan</h6>
                    <form method="POST" action="{{ route('orders.ship', $order) }}">
                        @csrf
                        <div class="mb-2">
                            <label class="form-label">Ekspedisi</label>
                            <input type="text" name="courier" value="{{ old('courier') }}" class="form-control @error('courier') is-invalid @enderror" required>
                            @error('courier')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-2">
                            <label class="form-label">No. resi (opsional)</label>
                            <input type="text" name="tracking_no" value="{{ old('tracking_no') }}" class="form-control">
                        </div>
                        <button class="btn btn-success w-100">Tandai Dikirim</button>
                    </form>
                </div>
            </div>
        @endif

        {{-- Pembeli: terima --}}
        @if (($isBuyer || $isAdmin) && $order->status === 'dikirim')
            <div class="card shadow-sm mb-3">
                <div class="card-body">
                    <h6>Penerimaan</h6>
                    <form method="POST" action="{{ route('orders.receive', $order) }}" onsubmit="return confirm('Konfirmasi barang sudah diterima?')">
                        @csrf
                        <button class="btn btn-success w-100">Barang Sudah Diterima</button>
                    </form>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
