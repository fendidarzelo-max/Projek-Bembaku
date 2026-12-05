@extends('layouts.app')
@section('title', 'Pesanan')
@section('content')
@php $tab = request('tab'); @endphp
<h4 class="mb-3">Riwayat Pesanan</h4>

@if (auth()->user()->role !== 'admin')
<ul class="nav nav-pills mb-3">
    <li class="nav-item"><a class="nav-link {{ ! $tab ? 'active bg-success' : 'text-success' }}" href="{{ route('orders.index') }}">Semua</a></li>
    <li class="nav-item"><a class="nav-link {{ $tab === 'pembelian' ? 'active bg-success' : 'text-success' }}" href="{{ route('orders.index', ['tab' => 'pembelian']) }}">Pembelian</a></li>
    <li class="nav-item"><a class="nav-link {{ $tab === 'penjualan' ? 'active bg-success' : 'text-success' }}" href="{{ route('orders.index', ['tab' => 'penjualan']) }}">Penjualan</a></li>
</ul>
@endif

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-success">
                <tr>
                    <th>Kode</th>
                    <th>Tanggal</th>
                    <th>Produk</th>
                    <th>Pembeli</th>
                    <th>Penjual</th>
                    <th class="text-end">Total</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
            @forelse ($orders as $o)
                @php
                    $item = $o->items->first();
                    $seller = $item?->product?->seller;
                    $lain = $o->items->count() - 1;
                @endphp
                <tr>
                    <td>{{ $o->order_code }}</td>
                    <td>{{ $o->ordered_at?->format('d/m/Y') }}</td>
                    <td>
                        {{ $item?->product?->name }}
                        <div class="text-muted small">{{ number_format($item?->quantity_kg ?? 0, 0, ',', '.') }} kg{{ $lain > 0 ? ' (+' . $lain . ' produk lain)' : '' }}</div>
                    </td>
                    <td>{{ $o->buyer->name }}</td>
                    <td>{{ $seller?->name }}</td>
                    <td class="text-end">Rp {{ number_format($o->total_price, 0, ',', '.') }}</td>
                    <td>@include('orders._badge', ['status' => $o->status])</td>
                    <td class="text-end"><a href="{{ route('orders.show', $o) }}" class="btn btn-sm btn-outline-success">Detail</a></td>
                </tr>
            @empty
                <tr><td colspan="8" class="text-center text-muted py-4">Belum ada pesanan.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $orders->links('pagination::bootstrap-5') }}</div>
@endsection
