@extends('layouts.app')
@section('title', 'Katalog Tembakau')
@section('content')
@php $role = auth()->user()->role; @endphp

<!-- Welcome Hero Banner (Figma Screen 1 & 2) -->
<div class="bg-gradient-to-r from-brand-900 via-brand-800 to-brand-900 rounded-2xl p-6 sm:p-8 text-white shadow-xl relative overflow-hidden">
    <div class="absolute -right-8 -bottom-8 opacity-10 pointer-events-none">
        <img src="{{ asset('img/logo.svg') }}" class="w-72 h-72" alt="">
    </div>
    <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div class="max-w-2xl">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-500/20 text-emerald-300 text-xs font-semibold mb-3 border border-emerald-500/30">
                <i data-lucide="badge-check" class="w-3.5 h-3.5"></i>
                Akun Terverifikasi &bull; {{ ucfirst($role) }}
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-white">
                Selamat datang, <span class="text-emerald-300">{{ auth()->user()->name }}</span>
            </h1>
            <p class="text-emerald-100/90 text-xs sm:text-sm mt-1.5 leading-relaxed">
                Komoditas tembakau pilihan langsung dari petani &amp; koperasi pengepul nusantara dengan pelacakan stok batch FIFO dan standar mutu terukur.
            </p>
        </div>
        <div class="flex flex-wrap items-center gap-2 shrink-0">
            @if (in_array($role, ['petani', 'pengepul', 'admin']))
                <a href="{{ route('products.create') }}"
                   class="inline-flex items-center gap-2 bg-emerald-500 hover:bg-emerald-400 text-brand-950 text-xs font-extrabold px-4 py-2.5 rounded-xl shadow transition">
                    <i data-lucide="plus-circle" class="w-4 h-4"></i>
                    <span>+ Tambah Produk</span>
                </a>
            @endif
            <a href="{{ route('orders.index') }}"
               class="inline-flex items-center gap-2 bg-brand-950/70 hover:bg-brand-950 text-white text-xs font-semibold px-4 py-2.5 rounded-xl border border-brand-700 transition">
                <i data-lucide="truck" class="w-4 h-4 text-emerald-300"></i>
                <span>Riwayat Pesanan</span>
            </a>
        </div>
    </div>
</div>

<!-- Search & Grade Filter Bar (Figma Screen 2) -->
<form method="GET" class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 space-y-4">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-extrabold text-brand-900">Katalog Tembakau Pilihan</h2>
            <p class="text-xs text-gray-500">Menampilkan {{ $products->total() }} komoditas tembakau terdaftar</p>
        </div>

        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2 w-full md:w-auto">
            <div class="relative flex-1 sm:w-72">
                <i data-lucide="search" class="w-4 h-4 text-gray-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama varietas tembakau..."
                       class="w-full pl-9 pr-4 py-2 text-xs bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:bg-white transition">
            </div>

            <select name="grade"
                    class="text-xs bg-gray-50 border border-gray-200 rounded-xl px-3 py-2 font-semibold text-gray-700 focus:outline-none focus:ring-2 focus:ring-emerald-600">
                <option value="">Semua Grade</option>
                @foreach (['A', 'B', 'C'] as $g)
                    <option value="{{ $g }}" @selected(request('grade') === $g)>Grade {{ $g }}</option>
                @endforeach
            </select>

            <button type="submit"
                    class="px-4 py-2 rounded-xl bg-brand-900 hover:bg-brand-800 text-white text-xs font-bold transition">
                Filter
            </button>
            @if (request()->filled('q') || request()->filled('grade'))
                <a href="{{ route('products.index') }}"
                   class="px-3 py-2 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-semibold text-center transition">
                    Reset
                </a>
            @endif
        </div>
    </div>
</form>

<!-- Product Cards Grid (Figma Screen 2) -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
    @forelse ($products as $p)
        @php
            $stok = (float) ($p->stocks_sum_quantity_kg ?? 0);
            $canOrder = in_array($role, ['pengepul', 'pabrik', 'admin']) && $p->seller_id !== auth()->id() && $stok > 0;
            $canEdit = $role === 'admin' || $p->seller_id === auth()->id();
        @endphp
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm hover:shadow-xl hover:border-emerald-300 transition flex flex-col overflow-hidden group">
            <!-- Artwork Header -->
            <div class="h-44 bg-gradient-to-br from-brand-950 via-brand-900 to-brand-800 relative overflow-hidden p-4 flex items-center justify-center">
                <img src="@include('products._image', ['product' => $p])" alt="{{ $p->name }}"
                     class="w-full h-full object-contain group-hover:scale-105 transition duration-300">
                <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full text-[11px] font-extrabold shadow
                    {{ $p->grade === 'A' ? 'bg-amber-400 text-brand-950' : ($p->grade === 'B' ? 'bg-emerald-500 text-white' : 'bg-gray-200 text-gray-800') }}">
                    Grade {{ $p->grade }}
                </span>
                <span class="absolute top-3 right-3 px-2.5 py-1 rounded-full text-[10px] font-bold
                    {{ $stok > 0 ? 'bg-brand-950/80 text-emerald-300 border border-emerald-500/30' : 'bg-red-600 text-white' }}">
                    {{ $stok > 0 ? 'Stok: ' . number_format($stok, 0, ',', '.') . ' kg' : 'Stok Habis' }}
                </span>
            </div>

            <!-- Card Body -->
            <div class="p-5 flex-1 flex flex-col justify-between space-y-4">
                <div>
                    <div class="flex items-start justify-between gap-2">
                        <h3 class="font-extrabold text-brand-900 text-base leading-snug">{{ $p->name }}</h3>
                        <span class="text-[11px] font-mono text-gray-400 shrink-0">#{{ $p->id }}</span>
                    </div>

                    <p class="text-xs text-emerald-700 font-semibold mt-1 flex items-center gap-1.5">
                        <i data-lucide="user-check" class="w-3.5 h-3.5"></i>
                        <span>{{ $p->seller?->name ?? '-' }}</span>
                        @if ($p->seller?->address)
                            <span class="text-gray-400">&bull;</span>
                            <span class="text-gray-500 font-normal truncate">{{ $p->seller->address }}</span>
                        @endif
                    </p>

                    @php
                        $reviewCount = (int) ($p->reviews_count ?? 0);
                        $avgRating = $reviewCount > 0 ? round((float) ($p->reviews_avg_rating ?? 0), 1) : 0;
                        $filledStars = (int) round($avgRating);
                    @endphp
                    <div class="mt-2 flex items-center gap-1.5 text-xs">
                        <div class="flex items-center gap-0.5" aria-label="Rating {{ $avgRating }} dari 5">
                            @for ($s = 1; $s <= 5; $s++)
                                <svg class="w-3.5 h-3.5 {{ $s <= $filledStars ? 'text-amber-400 fill-amber-400' : 'text-gray-200 fill-gray-200' }}" viewBox="0 0 20 20" fill="currentColor">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.967a1 1 0 00.95.69h4.172c.969 0 1.371 1.24.588 1.81l-3.375 2.452a1 1 0 00-.364 1.118l1.287 3.967c.3.921-.755 1.688-1.54 1.118l-3.375-2.452a1 1 0 00-1.175 0l-3.375 2.452c-.784.57-1.838-.197-1.539-1.118l1.287-3.967a1 1 0 00-.364-1.118L2.05 9.394c-.783-.57-.38-1.81.588-1.81h4.172a1 1 0 00.95-.69l1.286-3.967z"/>
                                </svg>
                            @endfor
                        </div>
                        @if ($reviewCount > 0)
                            <span class="font-bold text-gray-800">{{ number_format($avgRating, 1) }}</span>
                            <span class="text-gray-400">({{ $reviewCount }} ulasan)</span>
                        @else
                            <span class="text-gray-400 text-[11px]">Belum ada ulasan</span>
                        @endif
                    </div>

                    @if ($p->description)
                        <p class="text-xs text-gray-500 mt-2 line-clamp-2">{{ $p->description }}</p>
                    @endif
                </div>

                <div class="pt-3 border-t border-gray-100 space-y-3">
                    <div class="flex items-baseline justify-between">
                        <span class="text-xs text-gray-500 font-medium">Harga / kg</span>
                        <span class="text-lg font-black text-brand-900 font-mono">
                            Rp {{ number_format($p->price_per_kg, 0, ',', '.') }}
                        </span>
                    </div>

                    <div class="flex items-center gap-2">
                        @if ($canOrder)
                            <a href="{{ route('orders.create', $p) }}"
                               class="flex-1 py-2.5 px-4 rounded-xl bg-emerald-700 hover:bg-emerald-600 text-white text-xs font-bold text-center shadow-sm transition flex items-center justify-center gap-1.5">
                                <i data-lucide="shopping-cart" class="w-3.5 h-3.5"></i>
                                <span>Pesan Sekarang</span>
                            </a>
                        @endif

                        @if ($canEdit)
                            <a href="{{ route('products.edit', $p) }}"
                               class="py-2.5 px-3.5 rounded-xl border border-gray-200 hover:border-brand-700 hover:bg-brand-50 text-brand-900 text-xs font-bold transition flex items-center gap-1">
                                <i data-lucide="pencil" class="w-3.5 h-3.5"></i>
                                <span>Ubah</span>
                            </a>
                            <form method="POST" action="{{ route('products.destroy', $p) }}" onsubmit="return confirm('Hapus produk ini?')">
                                @csrf @method('DELETE')
                                <button type="submit"
                                        class="py-2.5 px-3.5 rounded-xl border border-red-200 hover:bg-red-600 hover:text-white text-red-600 text-xs font-bold transition flex items-center gap-1">
                                    <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                </button>
                            </form>
                        @endif

                        @if (! $canOrder && ! $canEdit)
                            <div class="w-full py-2 px-3 rounded-xl bg-gray-100 text-gray-500 text-xs font-medium text-center">
                                {{ $stok <= 0 ? 'Stok belum tersedia' : 'Mode lihat katalog' }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-span-full bg-white rounded-2xl border border-gray-100 p-12 text-center text-gray-500">
            <i data-lucide="package-x" class="w-10 h-10 mx-auto text-gray-300 mb-2"></i>
            <p class="font-semibold">Belum ada produk tembakau yang cocok.</p>
        </div>
    @endforelse
</div>

@if ($products->hasPages())
    <div class="bg-white rounded-2xl border border-gray-100 p-4 shadow-sm">
        {{ $products->links() }}
    </div>
@endif
@endsection
