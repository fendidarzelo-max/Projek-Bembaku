<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SPK (SAW) - TEMBAKU</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 py-8 space-y-6">
        {{-- Header --}}
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
            <div>
                <div class="inline-flex items-center gap-2 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200 mb-2">
                    Metode Simple Additive Weighting (SAW)
                </div>
                <h1 class="text-2xl font-bold text-slate-900">Sistem Pendukung Keputusan Tembaku</h1>
                <p class="text-sm text-slate-600 mt-0.5">Analisis normalisasi matriks dan pemeringkatan alternatif berdasarkan bobot kriteria</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                @if (Route::has('dashboard'))
                    <a href="{{ route('dashboard') }}" class="px-4 py-2 text-sm font-medium rounded-xl border border-slate-300 bg-white text-slate-700 hover:bg-slate-100 transition">
                        Dashboard
                    </a>
                @endif
                @if (Route::has('products.index'))
                    <a href="{{ route('products.index') }}" class="px-4 py-2 text-sm font-medium rounded-xl bg-emerald-600 text-white hover:bg-emerald-700 transition">
                        Data Produk
                    </a>
                @endif
            </div>
        </div>

        {{-- Kartu Ringkasan Alternatif Terbaik --}}
        @if (count($ranked) > 0)
            @php $top = $ranked[0]; @endphp
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="md:col-span-2 bg-gradient-to-r from-slate-900 to-emerald-900 text-white rounded-2xl p-5 shadow-sm flex flex-col justify-between">
                    <div>
                        <span class="text-xs uppercase tracking-wider text-emerald-300 font-semibold">Rekomendasi Peringkat #1</span>
                        <h2 class="text-xl font-bold mt-1">{{ $top['nama'] }}</h2>
                        <p class="text-xs text-slate-300 mt-1">
                            Kode: <span class="font-mono text-white">{{ $top['kode'] }}</span> •
                            Kualitas: <span class="font-semibold text-white">{{ $top['kualitas'] }}</span> •
                            Harga: <span class="font-semibold text-white">Rp {{ number_format($top['harga'], 0, ',', '.') }}</span> •
                            Stok: <span class="font-semibold text-white">{{ $top['stok'] }}</span> •
                            Margin: <span class="font-semibold text-white">{{ $top['margin'] }}%</span>
                        </p>
                    </div>
                    <div class="mt-4 pt-3 border-t border-white/15 flex items-center justify-between text-xs text-emerald-200">
                        <span>Total bobot input: {{ $totalRawWeight }} (dinormalisasi ke 1.00)</span>
                        <span class="text-base font-bold text-white">Skor: {{ number_format($top['skor'], 4) }}</span>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm flex flex-col justify-between">
                    <div>
                        <span class="text-xs font-semibold uppercase tracking-wider text-slate-400">Komposisi Bobot Aktif</span>
                        <ul class="mt-3 space-y-2 text-sm">
                            <li class="flex justify-between">
                                <span class="text-slate-600">Kualitas <span class="text-xs text-emerald-600">(Benefit)</span></span>
                                <span class="font-semibold">{{ number_format($weights['kualitas'] * 100, 1) }}%</span>
                            </li>
                            <li class="flex justify-between">
                                <span class="text-slate-600">Harga <span class="text-xs text-amber-600">(Cost)</span></span>
                                <span class="font-semibold">{{ number_format($weights['harga'] * 100, 1) }}%</span>
                            </li>
                            <li class="flex justify-between">
                                <span class="text-slate-600">Stok <span class="text-xs text-emerald-600">(Benefit)</span></span>
                                <span class="font-semibold">{{ number_format($weights['stok'] * 100, 1) }}%</span>
                            </li>
                            <li class="flex justify-between">
                                <span class="text-slate-600">Margin <span class="text-xs text-emerald-600">(Benefit)</span></span>
                                <span class="font-semibold">{{ number_format($weights['margin'] * 100, 1) }}%</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        @endif

        {{-- Form Bobot Kriteria --}}
        <form method="GET" action="{{ route('spk.index') }}" class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-4">
                <h2 class="font-semibold text-slate-800">Simulasi Bobot Kriteria</h2>
                <span class="text-xs text-slate-500">Benefit: nilai makin tinggi makin baik | Cost: nilai makin rendah makin baik</span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">
                        Kualitas (Benefit) — {{ number_format($weights['kualitas'] * 100, 1) }}%
                    </label>
                    <input type="number" step="0.05" min="0" name="w_kualitas"
                           value="{{ request('w_kualitas', $rawWeights['kualitas']) }}"
                           class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">
                        Harga (Cost) — {{ number_format($weights['harga'] * 100, 1) }}%
                    </label>
                    <input type="number" step="0.05" min="0" name="w_harga"
                           value="{{ request('w_harga', $rawWeights['harga']) }}"
                           class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">
                        Stok (Benefit) — {{ number_format($weights['stok'] * 100, 1) }}%
                    </label>
                    <input type="number" step="0.05" min="0" name="w_stok"
                           value="{{ request('w_stok', $rawWeights['stok']) }}"
                           class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">
                        Margin (Benefit) — {{ number_format($weights['margin'] * 100, 1) }}%
                    </label>
                    <input type="number" step="0.05" min="0" name="w_margin"
                           value="{{ request('w_margin', $rawWeights['margin']) }}"
                           class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>
            </div>

            <div class="mt-4 flex justify-end gap-2">
                <a href="{{ route('spk.index') }}" class="px-4 py-2 text-sm rounded-xl border border-slate-300 text-slate-700 hover:bg-slate-50 transition">
                    Reset
                </a>
                <button type="submit" class="px-4 py-2 text-sm font-medium rounded-xl bg-slate-900 text-white hover:bg-slate-800 transition">
                    Hitung Ulang Skor
                </button>
            </div>
        </form>

        {{-- Tabel Hasil Peringkat --}}
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
                <h2 class="font-semibold text-slate-800">Hasil Peringkat Alternatif</h2>
                <span class="text-xs text-slate-500">Total Alternatif: {{ count($ranked) }}</span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-100 text-slate-600 text-xs uppercase tracking-wider">
                            <th class="py-3 px-4">Rank</th>
                            <th class="py-3 px-4">Kode</th>
                            <th class="py-3 px-4">Alternatif</th>
                            <th class="py-3 px-4 text-right">Kualitas</th>
                            <th class="py-3 px-4 text-right">Harga</th>
                            <th class="py-3 px-4 text-right">Stok</th>
                            <th class="py-3 px-4 text-right">Margin (%)</th>
                            <th class="py-3 px-4 text-right">Skor SAW</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 text-sm">
                        @forelse ($ranked as $i => $item)
                            <tr class="{{ $i === 0 ? 'bg-emerald-50/70' : 'hover:bg-slate-50' }}">
                                <td class="py-3 px-4 font-bold whitespace-nowrap">
                                    @if ($i === 0)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-600 text-white">
                                            #1 Terbaik
                                        </span>
                                    @else
                                        #{{ $i + 1 }}
                                    @endif
                                </td>
                                <td class="py-3 px-4 font-mono text-xs text-slate-500">{{ $item['kode'] }}</td>
                                <td class="py-3 px-4 font-medium text-slate-900">{{ $item['nama'] }}</td>
                                <td class="py-3 px-4 text-right">{{ $item['kualitas'] }}</td>
                                <td class="py-3 px-4 text-right whitespace-nowrap">Rp {{ number_format($item['harga'], 0, ',', '.') }}</td>
                                <td class="py-3 px-4 text-right">{{ $item['stok'] }}</td>
                                <td class="py-3 px-4 text-right">{{ $item['margin'] }}%</td>
                                <td class="py-3 px-4 text-right font-bold text-emerald-700">
                                    {{ number_format($item['skor'], 4) }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="py-8 px-4 text-center text-slate-500">
                                    Belum ada data alternatif untuk dihitung.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Tabel Matriks Normalisasi (R) --}}
        @if (count($ranked) > 0)
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-1">
                    <h2 class="font-semibold text-slate-800">Matriks Normalisasi (R)</h2>
                    <span class="text-xs text-slate-500">Nilai ternormalisasi tiap alternatif (rentang 0.0000 – 1.0000)</span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-100 text-slate-600 text-xs uppercase tracking-wider">
                                <th class="py-3 px-4">Kode</th>
                                <th class="py-3 px-4">Alternatif</th>
                                <th class="py-3 px-4 text-right">R Kualitas</th>
                                <th class="py-3 px-4 text-right">R Harga</th>
                                <th class="py-3 px-4 text-right">R Stok</th>
                                <th class="py-3 px-4 text-right">R Margin</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 text-sm">
                            @foreach ($ranked as $item)
                                <tr class="hover:bg-slate-50">
                                    <td class="py-3 px-4 font-mono text-xs text-slate-500">{{ $item['kode'] }}</td>
                                    <td class="py-3 px-4 font-medium text-slate-800">{{ $item['nama'] }}</td>
                                    <td class="py-3 px-4 text-right font-mono text-xs">{{ number_format($item['norm']['kualitas'], 4) }}</td>
                                    <td class="py-3 px-4 text-right font-mono text-xs">{{ number_format($item['norm']['harga'], 4) }}</td>
                                    <td class="py-3 px-4 text-right font-mono text-xs">{{ number_format($item['norm']['stok'], 4) }}</td>
                                    <td class="py-3 px-4 text-right font-mono text-xs">{{ number_format($item['norm']['margin'], 4) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </div>
</body>
</html>