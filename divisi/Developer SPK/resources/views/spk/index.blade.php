@extends('layouts.app')
@section('title', 'SPK Pemeringkatan Pemasok (SAW)')
@section('content')

<div class="bg-gradient-to-r from-brand-900 via-brand-800 to-brand-900 rounded-2xl p-6 sm:p-8 text-white shadow-xl relative overflow-hidden">
    <div class="absolute -right-8 -bottom-8 opacity-10 pointer-events-none">
        <img src="{{ asset('img/logo.svg') }}" class="w-72 h-72" alt="">
    </div>
    <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-500/20 text-emerald-300 text-xs font-semibold mb-2 border border-emerald-500/30">
                <i data-lucide="sliders-horizontal" class="w-3.5 h-3.5"></i>
                Sistem Pendukung Keputusan (Metode SAW)
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">SPK Pemeringkatan Pemasok Tembakau</h1>
            <p class="text-emerald-100/85 text-xs sm:text-sm mt-1">
                Evaluasi pemasok berbasis data produk, stok, harga, dan riwayat transaksi di database menggunakan metode <strong>Simple Additive Weighting (SAW)</strong>.
            </p>
        </div>
        <button type="button" onclick="openJsonModal('{{ route('api.spk.suppliers') }}', 'JSON API Pemasok (SAW)')"
                class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-brand-950/70 hover:bg-brand-950 text-emerald-200 text-xs font-semibold border border-brand-700 shrink-0 transition">
            <i data-lucide="code-2" class="w-4 h-4"></i> JSON API Pemasok
        </button>
    </div>
</div>

<!-- Form Pengaturan Bobot Kriteria -->
<div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 space-y-4">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-gray-100 pb-3">
        <div>
            <h2 class="text-base font-extrabold text-brand-900 flex items-center gap-2">
                <i data-lucide="scale" class="w-4 h-4 text-emerald-700"></i>
                Pengaturan Bobot Kriteria
            </h2>
            <p class="text-xs text-gray-500">
                Bobot ternormalisasi: W1 = {{ number_format($weights['c1'], 2) }}, W2 = {{ number_format($weights['c2'], 2) }}, W3 = {{ number_format($weights['c3'], 2) }}, W4 = {{ number_format($weights['c4'], 2) }} (Total input: {{ $totalRaw }})
            </p>
        </div>
    </div>

    <form method="GET" action="{{ route('spk.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-4 items-end text-xs">
        <div class="p-3.5 rounded-xl bg-gray-50 border border-gray-200">
            <label class="block font-bold text-gray-800 mb-1">C1 &bull; Kualitas (Benefit)</label>
            <input type="number" step="1" min="0" name="c1" value="{{ $rawWeights['c1'] }}"
                   class="w-full px-3 py-2 text-sm font-mono font-bold bg-white border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-600">
        </div>
        <div class="p-3.5 rounded-xl bg-gray-50 border border-gray-200">
            <label class="block font-bold text-gray-800 mb-1">C2 &bull; Harga/kg (Cost)</label>
            <input type="number" step="1" min="0" name="c2" value="{{ $rawWeights['c2'] }}"
                   class="w-full px-3 py-2 text-sm font-mono font-bold bg-white border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-600">
        </div>
        <div class="p-3.5 rounded-xl bg-gray-50 border border-gray-200">
            <label class="block font-bold text-gray-800 mb-1">C3 &bull; Stok (Benefit)</label>
            <input type="number" step="1" min="0" name="c3" value="{{ $rawWeights['c3'] }}"
                   class="w-full px-3 py-2 text-sm font-mono font-bold bg-white border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-600">
        </div>
        <div class="p-3.5 rounded-xl bg-gray-50 border border-gray-200">
            <label class="block font-bold text-gray-800 mb-1">C4 &bull; Ketepatan (Benefit)</label>
            <input type="number" step="1" min="0" name="c4" value="{{ $rawWeights['c4'] }}"
                   class="w-full px-3 py-2 text-sm font-mono font-bold bg-white border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-600">
        </div>
        <div class="lg:col-span-2 flex flex-wrap gap-2">
            <button type="submit"
                    class="flex-1 py-2.5 px-4 rounded-xl bg-emerald-700 hover:bg-emerald-600 text-white font-bold text-xs shadow transition">
                Hitung Peringkat SAW
            </button>
            <a href="{{ route('spk.index', ['reset' => 1]) }}"
               class="py-2.5 px-4 rounded-xl border border-gray-200 hover:bg-gray-100 text-gray-700 font-semibold text-xs transition">
                Reset
            </a>
        </div>
    </form>
</div>

<!-- Top 3 Rekomendasi Pemasok -->
@if (count($rankedSuppliers) > 0)
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        @foreach (array_slice($rankedSuppliers, 0, 3) as $idx => $top)
            @php
                $medal = $idx === 0 ? 'bg-amber-400 text-brand-950' : ($idx === 1 ? 'bg-gray-200 text-gray-800' : 'bg-amber-700 text-white');
            @endphp
            <div class="bg-white rounded-2xl p-5 border {{ $idx === 0 ? 'border-emerald-400 ring-2 ring-emerald-100' : 'border-gray-100' }} shadow-sm space-y-2">
                <div class="flex items-center justify-between">
                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-extrabold {{ $medal }}">Peringkat #{{ $top['rank'] }}</span>
                    <span class="font-mono font-black text-lg text-brand-900">{{ number_format($top['score'], 4) }}</span>
                </div>
                <h4 class="font-extrabold text-brand-900 text-base">{{ $top['seller_name'] }}</h4>
                <p class="text-[11px] text-emerald-700 font-semibold uppercase">{{ $top['seller_role'] }} &bull; {{ $top['recommendation'] }}</p>
                <div class="pt-2 border-t border-gray-100 grid grid-cols-2 gap-1 text-[11px] text-gray-600">
                    <span>Kualitas: <strong>{{ number_format($top['c1_grade'], 2) }}</strong></span>
                    <span>Harga: <strong>Rp {{ number_format($top['c2_price'], 0, ',', '.') }}</strong></span>
                    <span>Stok: <strong>{{ number_format($top['c3_stock'], 0, ',', '.') }} kg</strong></span>
                    <span>Ketepatan: <strong>{{ $top['c4_reliability'] }}%</strong></span>
                </div>
            </div>
        @endforeach
    </div>
@endif

<!-- Tabel Hasil Pemeringkatan SAW -->
<div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 space-y-4">
    <h3 class="font-extrabold text-brand-900 text-base flex items-center gap-2">
        <i data-lucide="trophy" class="w-5 h-5 text-amber-500"></i>
        Tabel Pemeringkatan &amp; Normalisasi SAW
    </h3>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs">
            <thead class="bg-gray-50 text-gray-600 font-bold uppercase tracking-wider border-y border-gray-100">
                <tr>
                    <th class="py-3 px-3">Rank</th>
                    <th class="py-3 px-3">Pemasok</th>
                    <th class="py-3 px-3">Komoditas</th>
                    <th class="py-3 px-3 text-right">C1 Grade</th>
                    <th class="py-3 px-3 text-right">C2 Harga/kg</th>
                    <th class="py-3 px-3 text-right">C3 Stok</th>
                    <th class="py-3 px-3 text-right">C4 Ketepatan</th>
                    <th class="py-3 px-3 text-right">Normalisasi (R1–R4)</th>
                    <th class="py-3 px-3 text-right">Skor (V)</th>
                    <th class="py-3 px-3">Rekomendasi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($rankedSuppliers as $row)
                    <tr class="hover:bg-emerald-50/40 transition">
                        <td class="py-3.5 px-3 font-extrabold text-brand-900">#{{ $row['rank'] }}</td>
                        <td class="py-3.5 px-3">
                            <div class="font-bold text-gray-900">{{ $row['seller_name'] }}</div>
                            <span class="px-2 py-0.5 rounded bg-gray-100 text-gray-600 text-[10px] font-bold uppercase">{{ $row['seller_role'] }}</span>
                        </td>
                        <td class="py-3.5 px-3 text-gray-600 max-w-xs">{{ $row['product_list'] }}</td>
                        <td class="py-3.5 px-3 text-right font-mono">{{ number_format($row['c1_grade'], 2) }}</td>
                        <td class="py-3.5 px-3 text-right font-mono">Rp {{ number_format($row['c2_price'], 0, ',', '.') }}</td>
                        <td class="py-3.5 px-3 text-right font-mono">{{ number_format($row['c3_stock'], 0, ',', '.') }} kg</td>
                        <td class="py-3.5 px-3 text-right font-mono">{{ $row['c4_reliability'] }}%</td>
                        <td class="py-3.5 px-3 text-right font-mono text-[11px] text-gray-500">
                            R1: {{ $row['r1'] }} &bull; R2: {{ $row['r2'] }}<br>
                            R3: {{ $row['r3'] }} &bull; R4: {{ $row['r4'] }}
                        </td>
                        <td class="py-3.5 px-3 text-right font-mono font-extrabold text-emerald-700">{{ number_format($row['score'], 4) }}</td>
                        <td class="py-3.5 px-3">
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold {{ $row['rank'] === 1 ? 'bg-emerald-100 text-emerald-800' : 'bg-blue-50 text-blue-700' }}">
                                {{ $row['recommendation'] }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="10" class="py-10 text-center text-gray-400">Belum ada data produk/pemasok untuk dihitung.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
