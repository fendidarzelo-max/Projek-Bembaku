@extends('layouts.app')
@section('title', 'Pesanan & Pelacakan')
@section('content')
@php $tab = request('tab'); @endphp

<div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 sm:p-8 space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-gray-100 pb-4">
        <div>
            <h2 class="text-2xl font-extrabold text-brand-900 flex items-center gap-2">
                <i data-lucide="history" class="w-6 h-6 text-emerald-700"></i>
                Riwayat &amp; Pelacakan Pesanan
            </h2>
            <p class="text-xs sm:text-sm text-gray-500 mt-1">Pantau status pembayaran, pengiriman ekspedisi, dan penerimaan barang.</p>
        </div>

        @if (auth()->user()->role !== 'admin')
            <div class="inline-flex items-center bg-gray-100 p-1 rounded-xl text-xs font-semibold">
                <a href="{{ route('orders.index') }}"
                   class="px-3.5 py-1.5 rounded-lg transition {{ ! $tab ? 'bg-brand-900 text-white shadow-sm' : 'text-gray-600 hover:text-brand-900' }}">
                    Semua
                </a>
                <a href="{{ route('orders.index', ['tab' => 'pembelian']) }}"
                   class="px-3.5 py-1.5 rounded-lg transition {{ $tab === 'pembelian' ? 'bg-brand-900 text-white shadow-sm' : 'text-gray-600 hover:text-brand-900' }}">
                    Pembelian
                </a>
                <a href="{{ route('orders.index', ['tab' => 'penjualan']) }}"
                   class="px-3.5 py-1.5 rounded-lg transition {{ $tab === 'penjualan' ? 'bg-brand-900 text-white shadow-sm' : 'text-gray-600 hover:text-brand-900' }}">
                    Penjualan
                </a>
            </div>
        @endif
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs sm:text-sm">
            <thead class="bg-gray-50 text-gray-600 text-xs font-bold uppercase tracking-wider border-y border-gray-100">
                <tr>
                    <th class="py-3 px-4">Kode Pesanan</th>
                    <th class="py-3 px-4">Tanggal</th>
                    <th class="py-3 px-4">Produk</th>
                    <th class="py-3 px-4">Pembeli</th>
                    <th class="py-3 px-4">Penjual</th>
                    <th class="py-3 px-4 text-right">Total</th>
                    <th class="py-3 px-4">Status</th>
                    <th class="py-3 px-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
            @forelse ($orders as $o)
                @php
                    $item = $o->items->first();
                    $seller = $item?->product?->seller;
                    $lain = $o->items->count() - 1;
                @endphp
                <tr class="hover:bg-emerald-50/40 transition">
                    <td class="py-3.5 px-4 font-mono font-bold text-brand-900 whitespace-nowrap">{{ $o->order_code }}</td>
                    <td class="py-3.5 px-4 text-gray-500 whitespace-nowrap">{{ $o->ordered_at?->format('d/m/Y') }}</td>
                    <td class="py-3.5 px-4">
                        <div class="font-bold text-gray-900">{{ $item?->product?->name ?? '-' }}</div>
                        <div class="text-xs text-gray-500">
                            {{ number_format($item?->quantity_kg ?? 0, 0, ',', '.') }} kg{{ $lain > 0 ? ' (+' . $lain . ' produk lain)' : '' }}
                        </div>
                    </td>
                    <td class="py-3.5 px-4 text-gray-700">{{ $o->buyer?->name ?? '-' }}</td>
                    <td class="py-3.5 px-4 text-gray-700">{{ $seller?->name ?? '-' }}</td>
                    <td class="py-3.5 px-4 text-right font-mono font-bold text-brand-900 whitespace-nowrap">
                        Rp {{ number_format($o->total_price, 0, ',', '.') }}
                    </td>
                    <td class="py-3.5 px-4 whitespace-nowrap">@include('orders._badge', ['status' => $o->status])</td>
                    <td class="py-3.5 px-4 text-right whitespace-nowrap">
                        <a href="{{ route('orders.show', $o) }}"
                           class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-emerald-50 hover:bg-emerald-600 text-emerald-800 hover:text-white text-xs font-bold border border-emerald-200 transition">
                            <span>Detail</span>
                            <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="py-12 text-center text-gray-400">
                        <i data-lucide="inbox" class="w-8 h-8 mx-auto mb-2 text-gray-300"></i>
                        <p class="font-semibold">Belum ada pesanan.</p>
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    @if ($orders->hasPages())
        <div class="pt-4 border-t border-gray-100">
            {{ $orders->links() }}
        </div>
    @endif
</div>
@endsection
