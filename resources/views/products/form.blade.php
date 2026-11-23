@extends('layouts.app')
@section('title', $product->exists ? 'Ubah Produk' : 'Tambah Produk')
@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h4 class="mb-3">{{ $product->exists ? 'Ubah Produk' : 'Tambah Produk' }}</h4>
                <form method="POST" action="{{ $product->exists ? route('products.update', $product) : route('products.store') }}">
                    @csrf
                    @if ($product->exists) @method('PUT') @endif
                    <div class="mb-3">
                        <label class="form-label">Nama produk</label>
                        <input type="text" name="name" value="{{ old('name', $product->name) }}" class="form-control @error('name') is-invalid @enderror" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Grade</label>
                            <select name="grade" class="form-select @error('grade') is-invalid @enderror" required>
                                @foreach (['A', 'B', 'C'] as $g)
                                    <option value="{{ $g }}" @selected(old('grade', $product->grade) === $g)>Grade {{ $g }}</option>
                                @endforeach
                            </select>
                            @error('grade')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Harga per kg (Rp)</label>
                            <input type="number" step="0.01" name="price_per_kg" value="{{ old('price_per_kg', $product->price_per_kg) }}" class="form-control @error('price_per_kg') is-invalid @enderror" required>
                            @error('price_per_kg')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="description" rows="3" class="form-control">{{ old('description', $product->description) }}</textarea>
                    </div>
                    <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">Batal</a>
                    <button class="btn btn-success">Simpan</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
