@extends('layouts.app')
@section('title', 'Katalog Produk')
@section('content')
@php $role = auth()->user()->role; @endphp
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Katalog Produk Tembakau</h4>
    @if (in_array($role, ['petani', 'pengepul', 'admin']))
        <a href="{{ route('products.create') }}" class="btn btn-success">+ Tambah Produk</a>
    @endif
</div>

<form method="GET" class="row g-2 mb-3">
    <div class="col-md-6">
        <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama produk...">
    </div>
    <div class="col-md-3">
        <select name="grade" class="form-select">
            <option value="">Semua grade</option>
            @foreach (['A', 'B', 'C'] as $g)
                <option value="{{ $g }}" @selected(request('grade') === $g)>Grade {{ $g }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3">
        <button class="btn btn-outline-success w-100">Filter</button>
    </div>
</form>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-success">
                <tr>
                    <th>#</th>
                    <th>Produk</th>
                    <th>Penjual</th>
                    <th>Grade</th>
                    <th class="text-end">Harga / kg</th>
                    <th class="text-end">Stok (kg)</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($products as $p)
                <tr>
                    <td>{{ $p->id }}</td>
                    <td>{{ $p->name }}</td>
                    <td>{{ $p->seller->name }}</td>
                    <td><span class="badge bg-success">{{ $p->grade }}</span></td>
                    <td class="text-end">Rp {{ number_format($p->price_per_kg, 0, ',', '.') }}</td>
                    <td class="text-end">{{ number_format($p->stocks_sum_quantity_kg ?? 0, 0, ',', '.') }}</td>
                    <td class="text-end">
                        @if (in_array($role, ['pengepul', 'pabrik', 'admin']) && $p->seller_id !== auth()->id() && ($p->stocks_sum_quantity_kg ?? 0) > 0)
                            <a href="{{ route('orders.create', $p) }}" class="btn btn-sm btn-success">Pesan</a>
                        @endif
                        @if ($role === 'admin' || $p->seller_id === auth()->id())
                            <a href="{{ route('products.edit', $p) }}" class="btn btn-sm btn-outline-primary">Ubah</a>
                            <form method="POST" action="{{ route('products.destroy', $p) }}" class="d-inline" onsubmit="return confirm('Hapus produk ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted py-4">Belum ada produk.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $products->links('pagination::bootstrap-5') }}</div>
@endsection
