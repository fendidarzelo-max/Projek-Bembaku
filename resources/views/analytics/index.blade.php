@extends('layouts.app')

@section('title', 'Business Analytics - Harga Tembakau Jawa Timur')

@section('content')
<div class="space-y-8">

    {{-- Header Banner --}}
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-brand-900 via-brand-800 to-brand-900 p-6 sm:p-8 text-white shadow-lg">
        <div class="relative z-10 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">
            <div>
                <div class="inline-flex items-center gap-2 rounded-full bg-white/10 border border-white/15 px-3 py-1 text-xs font-medium text-emerald-100 mb-3">
                    <i data-lucide="database" class="w-3.5 h-3.5 text-amber-300"></i>
                    <span>Open Data Provinsi Jawa Timur (Dinas Perkebunan) • Periode {{ $kpi['active_period'] }}</span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-bold tracking-tight">Business Analytics Harga Tembakau</h1>
                <p class="text-sm text-emerald-100/85 mt-1.5 max-w-2xl">
                    Analisis 4 pilar (Deskriptif, Diagnostik, Prediktif, dan Preskriptif) berbasis 100% data resmi harga tembakau aktif di {{ $kpi['total_kabupaten'] }} kabupaten/kota Provinsi Jawa Timur.
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-2.5">
                <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 rounded-xl bg-white/10 hover:bg-white/20 border border-white/15 px-4 py-2.5 text-sm font-medium transition">
                    <i data-lucide="layout-dashboard" class="w-4 h-4"></i> Dashboard BI
                </a>
                <button type="button"
                    onclick="openJsonModal('{{ route('data.penjualan') }}', 'JSON API Business Analytics — Harga Tembakau Jatim')"
                    class="inline-flex items-center gap-2 rounded-xl bg-amber-400 hover:bg-amber-300 text-brand-950 px-4 py-2.5 text-sm font-semibold shadow-sm transition cursor-pointer">
                    <i data-lucide="code-2" class="w-4 h-4"></i> JSON API BA Jatim
                </button>
            </div>
        </div>
    </div>

    {{-- Filter Bar Interaktif (GET) --}}
    <form method="GET" action="{{ route('analytics.index') }}" class="rounded-2xl bg-white p-5 shadow-sm border border-slate-100">
        <div class="flex flex-col md:flex-row md:items-end gap-4">
            <div class="flex-1">
                <label for="filter-varietas" class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1.5">
                    Filter Varietas Tembakau
                </label>
                <select id="filter-varietas" name="varietas"
                    class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-800 focus:border-brand-700 focus:bg-white focus:outline-none">
                    <option value="">Semua Varietas ({{ $kpi['total_varietas'] }} Varietas)</option>
                    @foreach($varietasList as $varietas)
                        <option value="{{ $varietas }}" @selected($selectedVarietas === $varietas)>{{ $varietas }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex-1">
                <label for="filter-kabupaten" class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1.5">
                    Filter Kabupaten / Kota
                </label>
                <select id="filter-kabupaten" name="kabupaten"
                    class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-800 focus:border-brand-700 focus:bg-white focus:outline-none">
                    <option value="">Semua Wilayah ({{ $kpi['total_kabupaten'] }} Kab/Kota)</option>
                    @foreach($kabupatenList as $kab)
                        <option value="{{ $kab }}" @selected($selectedKabupaten === $kab)>{{ $kab }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-center gap-2.5">
                <button type="submit"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-brand-800 hover:bg-brand-900 px-5 py-2.5 text-sm font-semibold text-white transition cursor-pointer">
                    <i data-lucide="filter" class="w-4 h-4"></i> Terapkan
                </button>
                @if($kpi['is_filtered'])
                    <a href="{{ route('analytics.index') }}"
                        class="inline-flex items-center justify-center gap-1.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 px-4 py-2.5 text-sm font-medium text-slate-600 transition">
                        <i data-lucide="rotate-ccw" class="w-4 h-4"></i> Reset
                    </a>
                @endif
            </div>
        </div>
        @if($kpi['is_filtered'])
            <div class="mt-3 pt-3 border-t border-slate-100 flex flex-wrap items-center gap-2 text-xs text-slate-600">
                <span class="font-semibold text-brand-800">Filter Aktif:</span>
                @if($selectedVarietas !== '')
                    <span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 border border-emerald-200 px-2.5 py-0.5 font-medium text-emerald-800">
                        Varietas: {{ $selectedVarietas }}
                    </span>
                @endif
                @if($selectedKabupaten !== '')
                    <span class="inline-flex items-center gap-1 rounded-full bg-amber-50 border border-amber-200 px-2.5 py-0.5 font-medium text-amber-800">
                        Wilayah: {{ $selectedKabupaten }}
                    </span>
                @endif
                <span class="text-slate-400">({{ $kpi['filtered_rows'] }} dari {{ $kpi['total_rows'] }} baris ditampilkan)</span>
            </div>
        @endif
    </form>

    {{-- ========================================================= --}}
    {{-- PILAR 1: ANALITIK DESKRIPTIF                              --}}
    {{-- ========================================================= --}}
    <section class="space-y-5">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <div class="flex items-center gap-3">
                <span class="inline-flex items-center justify-center w-8 h-8 rounded-xl bg-brand-800 text-white text-sm font-bold">1</span>
                <div>
                    <h2 class="text-lg font-bold text-slate-900">Analitik Deskriptif</h2>
                    <p class="text-xs text-slate-500">Ringkasan kondisi harga aktual tembakau Jawa Timur per varietas dan wilayah.</p>
                </div>
            </div>
            <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 border border-emerald-200 px-3 py-1 text-xs font-semibold text-emerald-800">
                <i data-lucide="check-circle-2" class="w-3.5 h-3.5"></i>
                Sumber: Open Data Provinsi Jawa Timur ({{ $kpi['active_period'] }})
            </span>
        </div>

        {{-- 4 Kartu KPI Ringkasan --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
            <div class="rounded-2xl bg-white p-5 shadow-sm border border-slate-100">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">
                        {{ $kpi['is_filtered'] ? 'Rata-Rata (Terfilter)' : 'Rata-Rata Harga Jatim' }}
                    </span>
                    <span class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center">
                        <i data-lucide="scale" class="w-4 h-4"></i>
                    </span>
                </div>
                <p class="text-2xl font-bold text-slate-900 mt-3">
                    Rp {{ number_format($kpi['avg_price'], 0, ',', '.') }}<span class="text-xs font-medium text-slate-500">/kg</span>
                </p>
                <p class="text-xs text-slate-500 mt-1">
                    Rata-rata tertimbang dari {{ $kpi['is_filtered'] ? $kpi['filtered_rows'] : $kpi['total_rows'] }} entri harga aktif.
                </p>
            </div>

            <div class="rounded-2xl bg-white p-5 shadow-sm border border-slate-100">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Harga Tertinggi</span>
                    <span class="w-9 h-9 rounded-xl bg-amber-50 text-amber-700 flex items-center justify-center">
                        <i data-lucide="trending-up" class="w-4 h-4"></i>
                    </span>
                </div>
                <p class="text-2xl font-bold text-emerald-700 mt-3">
                    Rp {{ number_format($kpi['highest_price'], 0, ',', '.') }}<span class="text-xs font-medium text-slate-500">/kg</span>
                </p>
                <p class="text-xs font-semibold text-slate-700 mt-1">{{ $kpi['highest_varietas'] }}</p>
                <p class="text-xs text-slate-500">{{ $kpi['highest_kabupaten'] }}</p>
            </div>

            <div class="rounded-2xl bg-white p-5 shadow-sm border border-slate-100">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Harga Terendah</span>
                    <span class="w-9 h-9 rounded-xl bg-rose-50 text-rose-700 flex items-center justify-center">
                        <i data-lucide="trending-down" class="w-4 h-4"></i>
                    </span>
                </div>
                <p class="text-2xl font-bold text-rose-700 mt-3">
                    Rp {{ number_format($kpi['lowest_price'], 0, ',', '.') }}<span class="text-xs font-medium text-slate-500">/kg</span>
                </p>
                <p class="text-xs font-semibold text-slate-700 mt-1">{{ $kpi['lowest_varietas'] }}</p>
                <p class="text-xs text-slate-500">{{ $kpi['lowest_kabupaten'] }}</p>
            </div>

            <div class="rounded-2xl bg-white p-5 shadow-sm border border-slate-100">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Cakupan Data Resmi</span>
                    <span class="w-9 h-9 rounded-xl bg-brand-800/10 text-brand-800 flex items-center justify-center">
                        <i data-lucide="map-pin" class="w-4 h-4"></i>
                    </span>
                </div>
                <p class="text-2xl font-bold text-slate-900 mt-3">
                    {{ $kpi['total_kabupaten'] }} <span class="text-sm font-semibold text-slate-600">Kab/Kota</span>
                </p>
                <p class="text-xs font-semibold text-brand-800 mt-1">
                    {{ $kpi['total_varietas'] }} Varietas • Periode {{ $kpi['active_period'] }}
                </p>
                <p class="text-xs text-slate-500">{{ $kpi['total_rows'] }} baris data bersih (tanpa harga 0)</p>
            </div>
        </div>

        {{-- Grafik Batang 5 Varietas --}}
        <div class="rounded-2xl bg-white p-6 shadow-sm border border-slate-100">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-5">
                <div>
                    <h3 class="text-base font-bold text-slate-900">Perbandingan Rata-Rata Harga 5 Varietas Tembakau</h3>
                    <p class="text-xs text-slate-500">Rata-rata harga tingkat provinsi (Rp/kg) beserta rentang minimum dan maksimum antar kabupaten/kota.</p>
                </div>
                <span class="text-xs font-medium text-slate-500">Satuan: Rupiah / kg</span>
            </div>
            <div class="relative h-72 sm:h-80">
                <canvas id="varietasBarChart"></canvas>
            </div>
        </div>

        {{-- Tabel Interaktif / Terfilter Harga per Kabupaten/Kota --}}
        <div class="rounded-2xl bg-white shadow-sm border border-slate-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                <div>
                    <h3 class="text-base font-bold text-slate-900">Tabel Harga Tembakau per Kabupaten/Kota</h3>
                    <p class="text-xs text-slate-500">Menampilkan {{ count($filteredRows) }} baris data resmi dengan pembanding rata-rata provinsi per varietas.</p>
                </div>
                <span class="inline-flex items-center gap-1.5 rounded-lg bg-slate-100 px-3 py-1 text-xs font-medium text-slate-700">
                    <i data-lucide="file-spreadsheet" class="w-3.5 h-3.5 text-brand-800"></i>
                    Open Data Provinsi Jawa Timur ({{ $kpi['active_period'] }})
                </span>
            </div>
            <div class="overflow-x-auto max-h-[420px] overflow-y-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-slate-50 text-slate-500 uppercase text-xs sticky top-0 z-10 border-b border-slate-100">
                        <tr>
                            <th class="px-5 py-3 text-left font-semibold">Kode</th>
                            <th class="px-5 py-3 text-left font-semibold">Kabupaten / Kota</th>
                            <th class="px-5 py-3 text-left font-semibold">Varietas Tembakau</th>
                            <th class="px-5 py-3 text-right font-semibold">Harga (Rp/kg)</th>
                            <th class="px-5 py-3 text-right font-semibold">vs Rata-Rata Jatim</th>
                            <th class="px-5 py-3 text-center font-semibold">Status Harga</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($filteredRows as $row)
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="px-5 py-3 font-mono text-xs text-slate-500">{{ $row['kode_kab_kota'] }}</td>
                                <td class="px-5 py-3 font-medium text-slate-900">
                                    <span>{{ $row['kabupaten_kota'] }}</span>
                                    @if($row['is_madura'])
                                        <span class="ml-1.5 inline-flex items-center rounded-full bg-amber-50 border border-amber-200 px-2 py-0.5 text-[10px] font-semibold text-amber-800">Madura</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3 text-slate-700">{{ $row['varietas_tembakau'] }}</td>
                                <td class="px-5 py-3 text-right font-semibold text-slate-900">
                                    Rp {{ number_format($row['harga_rp_kg'], 0, ',', '.') }}
                                </td>
                                <td class="px-5 py-3 text-right font-medium {{ $row['selisih_avg'] > 0 ? 'text-emerald-700' : ($row['selisih_avg'] < 0 ? 'text-rose-600' : 'text-slate-500') }}">
                                    {{ $row['selisih_avg'] > 0 ? '+' : '' }}Rp {{ number_format($row['selisih_avg'], 0, ',', '.') }}
                                    <span class="text-xs text-slate-400">({{ $row['selisih_pct'] > 0 ? '+' : '' }}{{ number_format($row['selisih_pct'], 1) }}%)</span>
                                </td>
                                <td class="px-5 py-3 text-center">
                                    @if($row['status_harga'] === 'Di Atas Standar')
                                        <span class="inline-flex items-center rounded-full bg-emerald-50 border border-emerald-200 px-2.5 py-0.5 text-xs font-semibold text-emerald-800">Premium</span>
                                    @elseif($row['status_harga'] === 'Di Bawah Standar')
                                        <span class="inline-flex items-center rounded-full bg-rose-50 border border-rose-200 px-2.5 py-0.5 text-xs font-semibold text-rose-700">Di Bawah Standar</span>
                                    @else
                                        <span class="inline-flex items-center rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-medium text-slate-600">Standar Provinsi</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-8 text-center text-slate-400">
                                    Tidak ada data yang sesuai dengan filter yang dipilih.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    {{-- ========================================================= --}}
    {{-- PILAR 2: ANALITIK DIAGNOSTIK                              --}}
    {{-- ========================================================= --}}
    <section class="space-y-5">
        <div class="flex items-center gap-3">
            <span class="inline-flex items-center justify-center w-8 h-8 rounded-xl bg-amber-500 text-white text-sm font-bold">2</span>
            <div>
                <h2 class="text-lg font-bold text-slate-900">Analitik Diagnostik</h2>
                <p class="text-xs text-slate-500">Mengidentifikasi disparitas harga antar wilayah, anomali pasar, dan posisi Klaster Madura terhadap Jawa Timur.</p>
            </div>
        </div>

        {{-- Disparitas Harga per Varietas --}}
        <div class="rounded-2xl bg-white shadow-sm border border-slate-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100">
                <h3 class="text-base font-bold text-slate-900">Disparitas Harga Antar Wilayah per Varietas</h3>
                <p class="text-xs text-slate-500">Selisih antara harga tertinggi dan terendah di seluruh Jawa Timur pada periode {{ $kpi['active_period'] }}.</p>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-slate-50 text-slate-500 uppercase text-xs border-b border-slate-100">
                        <tr>
                            <th class="px-5 py-3 text-left font-semibold">Varietas</th>
                            <th class="px-5 py-3 text-right font-semibold">Terendah</th>
                            <th class="px-5 py-3 text-right font-semibold">Standar Provinsi</th>
                            <th class="px-5 py-3 text-right font-semibold">Tertinggi</th>
                            <th class="px-5 py-3 text-right font-semibold">Disparitas (Selisih)</th>
                            <th class="px-5 py-3 text-left font-semibold">Wilayah Tertinggi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($varietasSummary as $item)
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-5 py-3 font-semibold text-slate-900">{{ $item['varietas'] }}</td>
                                <td class="px-5 py-3 text-right text-rose-700 font-medium">
                                    Rp {{ number_format($item['min_harga'], 0, ',', '.') }}
                                    <div class="text-[11px] text-slate-400">{{ $item['kab_terendah'][0] ?? '-' }}</div>
                                </td>
                                <td class="px-5 py-3 text-right text-slate-700 font-medium">
                                    Rp {{ number_format($item['mode_harga'], 0, ',', '.') }}
                                </td>
                                <td class="px-5 py-3 text-right text-emerald-700 font-semibold">
                                    Rp {{ number_format($item['max_harga'], 0, ',', '.') }}
                                </td>
                                <td class="px-5 py-3 text-right">
                                    <span class="inline-flex items-center rounded-lg bg-amber-50 border border-amber-200 px-2.5 py-1 text-xs font-bold text-amber-800">
                                        Rp {{ number_format($item['disparitas'], 0, ',', '.') }} (+{{ number_format($item['disparitas_pct'], 1) }}%)
                                    </span>
                                </td>
                                <td class="px-5 py-3 text-slate-700 font-medium">
                                    {{ implode(', ', array_slice($item['kab_tertinggi'], 0, 2)) }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Sorotan Wilayah Anomali --}}
        <div class="rounded-2xl bg-white p-6 shadow-sm border border-slate-100">
            <div class="mb-4">
                <h3 class="text-base font-bold text-slate-900">Sorotan Wilayah Anomali (Berbeda dari Harga Standar Provinsi)</h3>
                <p class="text-xs text-slate-500">Terdeteksi {{ count($anomalyRegions) }} kabupaten dengan harga menyimpang dari harga standar provinsi pada satu atau lebih varietas.</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @forelse($anomalyRegions as $region)
                    @php
                        $badgeClass = match($region['direction']) {
                            'premium' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
                            'diskon' => 'bg-rose-50 text-rose-700 border-rose-200',
                            default => 'bg-amber-50 text-amber-800 border-amber-200',
                        };
                        $badgeLabel = match($region['direction']) {
                            'premium' => 'Pasar Premium',
                            'diskon' => 'Di Bawah Standar',
                            default => 'Anomali Campuran',
                        };
                    @endphp
                    <div class="rounded-xl border border-slate-200 bg-slate-50/50 p-4">
                        <div class="flex items-center justify-between gap-2 mb-3">
                            <div class="flex items-center gap-2">
                                <h4 class="font-bold text-slate-900">{{ $region['kabupaten_kota'] }}</h4>
                                @if($region['is_madura'])
                                    <span class="rounded-full bg-amber-100 px-2 py-0.5 text-[10px] font-semibold text-amber-900">Klaster Madura</span>
                                @endif
                            </div>
                            <span class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-semibold {{ $badgeClass }}">
                                {{ $badgeLabel }}
                            </span>
                        </div>
                        <div class="space-y-2">
                            @foreach($region['items'] as $anom)
                                <div class="flex items-center justify-between text-xs bg-white rounded-lg px-3 py-2 border border-slate-100">
                                    <div>
                                        <span class="font-semibold text-slate-800">{{ $anom['varietas'] }}</span>
                                        <span class="text-slate-400 ml-1">(Standar Rp {{ number_format($anom['standar_rp_kg'], 0, ',', '.') }})</span>
                                    </div>
                                    <div class="text-right">
                                        <span class="font-bold text-slate-900">Rp {{ number_format($anom['harga_rp_kg'], 0, ',', '.') }}</span>
                                        <span class="ml-1 font-semibold {{ $anom['diff_rp'] > 0 ? 'text-emerald-700' : 'text-rose-600' }}">
                                            ({{ $anom['diff_rp'] > 0 ? '+' : '' }}{{ number_format($anom['diff_pct'], 1) }}%)
                                        </span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-slate-500 col-span-2">Tidak ditemukan anomali harga terhadap standar provinsi.</p>
                @endforelse
            </div>
        </div>

        {{-- Perbandingan Khusus Klaster Madura vs Rata-Rata Jawa Timur --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
            <div class="lg:col-span-7 rounded-2xl bg-white p-6 shadow-sm border border-slate-100">
                <div class="flex items-center justify-between gap-2 mb-4">
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Klaster Madura vs Rata-Rata Provinsi Jawa Timur</h3>
                        <p class="text-xs text-slate-500">Perbandingan rata-rata harga 4 kabupaten di Madura terhadap rata-rata 38 kab/kota Jawa Timur.</p>
                    </div>
                </div>
                <div class="relative h-72">
                    <canvas id="maduraClusterChart"></canvas>
                </div>
            </div>

            <div class="lg:col-span-5 rounded-2xl bg-white p-6 shadow-sm border border-slate-100 flex flex-col justify-between">
                <div>
                    <h3 class="text-base font-bold text-slate-900">Profil 4 Kabupaten Klaster Madura</h3>
                    <p class="text-xs text-slate-500 mb-4">Ringkasan rata-rata harga seluruh varietas dan harga khusus Tembakau Madura.</p>
                    <div class="space-y-3">
                        @foreach($maduraCluster['districts'] as $dist)
                            <div class="rounded-xl border border-slate-100 bg-slate-50/70 p-3.5 flex items-center justify-between gap-3">
                                <div>
                                    <p class="font-semibold text-sm text-slate-900">{{ $dist['kabupaten_kota'] }}</p>
                                    <p class="text-xs text-slate-500">
                                        Tembakau Madura:
                                        <span class="font-semibold text-brand-800">Rp {{ number_format($dist['harga_tembakau_madura'], 0, ',', '.') }}/kg</span>
                                    </p>
                                </div>
                                <div class="text-right">
                                    <p class="text-sm font-bold text-slate-900">Rp {{ number_format($dist['avg_harga'], 0, ',', '.') }}</p>
                                    <p class="text-[11px] font-medium {{ $dist['diff_vs_jatim'] >= 0 ? 'text-emerald-700' : 'text-rose-600' }}">
                                        {{ $dist['diff_vs_jatim'] >= 0 ? '+' : '' }}Rp {{ number_format($dist['diff_vs_jatim'], 0, ',', '.') }} vs Jatim
                                    </p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-600">
                    <span>Rata-Rata Klaster Madura:</span>
                    <span class="font-bold text-brand-900">
                        Rp {{ number_format($maduraCluster['avg_madura_all'], 0, ',', '.') }}/kg
                        <span class="font-normal text-slate-400">(Jatim: Rp {{ number_format($maduraCluster['avg_jatim_all'], 0, ',', '.') }}/kg)</span>
                    </span>
                </div>
            </div>
        </div>
    </section>

    {{-- ========================================================= --}}
    {{-- PILAR 3: ANALITIK PREDIKTIF (DINAMIS & AMAN DARI ERROR)   --}}
    {{-- ========================================================= --}}
    <section class="space-y-5">
        <div class="flex items-center gap-3">
            <span class="inline-flex items-center justify-center w-8 h-8 rounded-xl bg-sky-600 text-white text-sm font-bold">3</span>
            <div>
                <h2 class="text-lg font-bold text-slate-900">Analitik Prediktif</h2>
                <p class="text-xs text-slate-500">Engine peramalan harga otomatis menggunakan Moving Average (3 periode), Regresi Linear, dan evaluasi akurasi MAPE.</p>
            </div>
        </div>

        @if($predictive['is_ready'])
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="rounded-2xl bg-white p-5 shadow-sm border border-slate-100">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Proyeksi Moving Average (MA-3)</p>
                    <p class="text-2xl font-bold text-brand-900 mt-2">
                        Rp {{ number_format($predictive['ma3_forecast'] ?? 0, 0, ',', '.') }}<span class="text-xs font-medium text-slate-500">/kg</span>
                    </p>
                    <p class="text-xs text-slate-500 mt-1">
                        MAPE MA-3: <span class="font-semibold text-slate-700">{{ $predictive['ma3_mape'] !== null ? number_format($predictive['ma3_mape'], 2) . '%' : 'N/A' }}</span>
                    </p>
                </div>
                <div class="rounded-2xl bg-white p-5 shadow-sm border border-slate-100">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Proyeksi Regresi Linear</p>
                    <p class="text-2xl font-bold text-emerald-700 mt-2">
                        Rp {{ number_format($predictive['lr_forecast'] ?? 0, 0, ',', '.') }}<span class="text-xs font-medium text-slate-500">/kg</span>
                    </p>
                    <p class="text-xs text-slate-500 mt-1">
                        Slope: <span class="font-semibold text-slate-700">{{ $predictive['lr_slope'] > 0 ? '+' : '' }}{{ number_format($predictive['lr_slope'] ?? 0, 2) }}</span>
                        • MAPE: <span class="font-semibold text-slate-700">{{ $predictive['lr_mape'] !== null ? number_format($predictive['lr_mape'], 2) . '%' : 'N/A' }}</span>
                    </p>
                </div>
                <div class="rounded-2xl bg-white p-5 shadow-sm border border-slate-100">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Status Tren & Periode</p>
                    <p class="text-2xl font-bold text-sky-700 mt-2">{{ $predictive['trend_label'] }}</p>
                    <p class="text-xs text-slate-500 mt-1">
                        Berbasis {{ $predictive['periods_available'] }} periode ({{ implode(', ', $predictive['available_periods']) }})
                    </p>
                </div>
            </div>

            <div class="rounded-2xl bg-white p-6 shadow-sm border border-slate-100">
                <h3 class="text-base font-bold text-slate-900 mb-4">Tren Rata-Rata Harga Antar Periode</h3>
                <div class="relative h-72">
                    <canvas id="predictiveTrendChart"></canvas>
                </div>
            </div>
        @else
            <div class="rounded-2xl bg-gradient-to-br from-slate-50 via-white to-sky-50/60 p-6 shadow-sm border border-sky-200/80">
                <div class="flex flex-col md:flex-row md:items-start gap-5">
                    <div class="w-12 h-12 rounded-2xl bg-sky-100 text-sky-700 flex items-center justify-center shrink-0">
                        <i data-lucide="activity" class="w-6 h-6"></i>
                    </div>
                    <div class="flex-1 space-y-3">
                        <div class="flex flex-wrap items-center gap-2">
                            <h3 class="text-base font-bold text-slate-900">Engine Prediksi Siap Aktif Otomatis (MA-3, Regresi Linear & MAPE)</h3>
                            <span class="inline-flex items-center rounded-full bg-sky-100 px-2.5 py-0.5 text-xs font-semibold text-sky-800">
                                {{ $predictive['periods_available'] }} / {{ $predictive['periods_required'] }} Periode Tersedia
                            </span>
                        </div>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Algoritma peramalan <strong>Moving Average (3 periode)</strong>, <strong>Regresi Linear</strong>, dan validasi akurasi <strong>MAPE</strong> telah siap di modul <code>AnalyticsController</code>. Saat ini dataset resmi baru memuat <strong>{{ $predictive['periods_available'] }} periode aktif</strong> (<code>{{ implode(', ', $predictive['available_periods']) ?: '-' }}</code>). Begitu minimal <strong>{{ $predictive['periods_required'] }} periode historis</strong> diimpor ke tabel <code>harga_tembakau_jatim</code>, grafik tren dan proyeksi harga periode berikutnya akan otomatis dihitung dan ditampilkan tanpa konfigurasi ulang.
                        </p>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-1">
                            <div class="rounded-xl bg-white border border-slate-200/80 px-4 py-3">
                                <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Moving Average (MA-3)</p>
                                <p class="text-sm font-semibold text-slate-800 mt-0.5">Siap • Menunggu ≥ 3 Periode</p>
                            </div>
                            <div class="rounded-xl bg-white border border-slate-200/80 px-4 py-3">
                                <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Regresi Linear</p>
                                <p class="text-sm font-semibold text-slate-800 mt-0.5">Siap • Aman dari NaN / Div-0</p>
                            </div>
                            <div class="rounded-xl bg-white border border-slate-200/80 px-4 py-3">
                                <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Evaluasi Akurasi MAPE</p>
                                <p class="text-sm font-semibold text-slate-800 mt-0.5">Siap • Validasi Otomatis</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </section>

    {{-- ========================================================= --}}
    {{-- PILAR 4: ANALITIK PRESKRIPTIF (REKOMENDASI SOLUSI BISNIS) --}}
    {{-- ========================================================= --}}
    <section class="space-y-5">
        <div class="flex items-center gap-3">
            <span class="inline-flex items-center justify-center w-8 h-8 rounded-xl bg-emerald-700 text-white text-sm font-bold">4</span>
            <div>
                <h2 class="text-lg font-bold text-slate-900">Analitik Preskriptif (Rekomendasi Solusi Bisnis)</h2>
                <p class="text-xs text-slate-500">Rekomendasi keputusan strategis yang dihasilkan otomatis dari data harga resmi untuk petani, pengepul, dan industri.</p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
            {{-- Kartu 1: Harga Patokan Jual Wajar (Anti-Tengkulak) --}}
            <div class="rounded-2xl bg-white p-6 shadow-sm border border-slate-100">
                <div class="flex items-center gap-2.5 mb-4">
                    <span class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center">
                        <i data-lucide="shield-check" class="w-5 h-5"></i>
                    </span>
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Patokan Harga Jual Wajar per Varietas</h3>
                        <p class="text-xs text-slate-500">Acuan negosiasi bagi petani agar terhindar dari penekanan harga di bawah standar oleh tengkulak.</p>
                    </div>
                </div>
                <div class="space-y-2.5">
                    @foreach($prescriptive['benchmarks'] as $bench)
                        <div class="rounded-xl border border-slate-100 bg-slate-50/70 px-4 py-3 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                            <div>
                                <p class="font-semibold text-sm text-slate-900">{{ $bench['varietas'] }}</p>
                                <p class="text-xs text-slate-500">Rata-rata Jatim: Rp {{ number_format($bench['rata_rata_provinsi'], 0, ',', '.') }}/kg</p>
                            </div>
                            <div class="text-left sm:text-right">
                                <p class="text-xs font-semibold text-emerald-800">
                                    Rentang Wajar: Rp {{ number_format($bench['batas_bawah_wajar'], 0, ',', '.') }} – Rp {{ number_format($bench['potensi_premium'], 0, ',', '.') }}/kg
                                </p>
                                <p class="text-[11px] text-slate-500">Puncak harga: {{ $bench['target_wilayah'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Kartu 2: Target Pasar Premium & Strategi Wilayah --}}
            <div class="space-y-5">
                <div class="rounded-2xl bg-white p-6 shadow-sm border border-slate-100">
                    <div class="flex items-center gap-2.5 mb-4">
                        <span class="w-9 h-9 rounded-xl bg-amber-50 text-amber-700 flex items-center justify-center">
                            <i data-lucide="target" class="w-5 h-5"></i>
                        </span>
                        <div>
                            <h3 class="text-base font-bold text-slate-900">Rekomendasi Target Wilayah Pasar Premium</h3>
                            <p class="text-xs text-slate-500">Prioritas distribusi komoditas ke wilayah dengan serapan harga tertinggi di Jawa Timur.</p>
                        </div>
                    </div>
                    <div class="space-y-2.5">
                        @foreach($prescriptive['premium_targets'] as $target)
                            <div class="rounded-xl border border-emerald-100 bg-emerald-50/40 px-4 py-3 flex items-center justify-between gap-3">
                                <div>
                                    <p class="text-sm font-semibold text-slate-900">
                                        {{ $target['varietas'] }} → <span class="text-brand-800">{{ $target['wilayah'] }}</span>
                                    </p>
                                    <p class="text-xs text-slate-600">
                                        Harga pasar mencapai <strong>Rp {{ number_format($target['harga_premium'], 0, ',', '.') }}/kg</strong>
                                    </p>
                                </div>
                                <span class="shrink-0 inline-flex items-center rounded-lg bg-emerald-700 px-2.5 py-1 text-xs font-bold text-white">
                                    +{{ number_format($target['selisih_pct'], 1) }}%
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="rounded-2xl bg-brand-900 text-white p-6 shadow-sm">
                    <div class="flex items-start gap-3">
                        <span class="w-9 h-9 rounded-xl bg-white/10 text-amber-300 flex items-center justify-center shrink-0 mt-0.5">
                            <i data-lucide="lightbulb" class="w-5 h-5"></i>
                        </span>
                        <div class="space-y-2 text-xs sm:text-sm text-emerald-100/90 leading-relaxed">
                            <h3 class="text-base font-bold text-white">Aksi Strategis Klaster Madura & Wilayah Defisit</h3>
                            @if(!empty($prescriptive['madura_highlight']))
                                <p>
                                    • <strong>Penguatan Klaster Madura:</strong> Harga rata-rata <em>Tembakau Madura</em> di Klaster Madura mencapai
                                    <strong class="text-amber-300">Rp {{ number_format($prescriptive['madura_highlight']['avg_madura'], 0, ',', '.') }}/kg</strong>
                                    ({{ $prescriptive['madura_highlight']['diff_rp'] >= 0 ? '+' : '' }}Rp {{ number_format($prescriptive['madura_highlight']['diff_rp'], 0, ',', '.') }} terhadap rata-rata Jawa Timur), didorong oleh harga premium di Kabupaten Sumenep. Petani Pamekasan, Sampang, dan Bangkalan disarankan memanfaatkan standar mutu dan saluran distribusi bersama.
                                </p>
                            @endif
                            @if(!empty($prescriptive['low_price_regions']))
                                @php $lowNames = implode(', ', array_column($prescriptive['low_price_regions'], 'kabupaten_kota')); @endphp
                                <p>
                                    • <strong>Mitigasi Wilayah Harga Rendah ({{ $lowNames }}):</strong>
                                    Wilayah ini tercatat memiliki harga di bawah standar provinsi pada beberapa varietas. Direkomendasikan penguatan transparansi harga acuan harian melalui platform TEMBAKU dan konsolidasi pengiriman langsung ke pabrik/pengepul lintas kabupaten.
                                </p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const varietasSummary = @json($varietasSummary);
    const maduraPerVarietas = @json($maduraCluster['per_varietas']);
    const predictiveReady = @json($predictive['is_ready']);
    const predictiveSeries = @json($predictive['series']);

    const formatRp = (val) => 'Rp ' + Number(val || 0).toLocaleString('id-ID');

    // 1. Chart Batang Rata-Rata 5 Varietas (Pilar 1: Deskriptif)
    const varietasCtx = document.getElementById('varietasBarChart');
    if (varietasCtx && varietasSummary.length > 0) {
        new Chart(varietasCtx, {
            type: 'bar',
            data: {
                labels: varietasSummary.map(i => i.varietas),
                datasets: [{
                    label: 'Rata-Rata Harga Jatim (Rp/kg)',
                    data: varietasSummary.map(i => i.avg_harga),
                    backgroundColor: ['#1B4332', '#2D6A4F', '#40916C', '#52B788', '#D97706'],
                    borderRadius: 10,
                    maxBarThickness: 56
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: (ctx) => {
                                const item = varietasSummary[ctx.dataIndex];
                                return [
                                    'Rata-rata: ' + formatRp(item.avg_harga) + '/kg',
                                    'Min: ' + formatRp(item.min_harga) + '/kg',
                                    'Maks: ' + formatRp(item.max_harga) + '/kg',
                                    'Disparitas: ' + formatRp(item.disparitas)
                                ];
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { color: '#F1F5F9' },
                        ticks: { callback: (v) => 'Rp ' + (v / 1000) + 'rb' }
                    },
                    x: { grid: { display: false } }
                }
            }
        });
    }

    // 2. Grouped Bar Chart Klaster Madura vs Provinsi Jawa Timur (Pilar 2: Diagnostik)
    const maduraCtx = document.getElementById('maduraClusterChart');
    if (maduraCtx && maduraPerVarietas.length > 0) {
        new Chart(maduraCtx, {
            type: 'bar',
            data: {
                labels: maduraPerVarietas.map(i => i.varietas.replace('Tembakau ', '')),
                datasets: [
                    {
                        label: 'Klaster Madura',
                        data: maduraPerVarietas.map(i => i.avg_madura),
                        backgroundColor: '#D97706',
                        borderRadius: 8
                    },
                    {
                        label: 'Rata-Rata Jawa Timur',
                        data: maduraPerVarietas.map(i => i.avg_jatim),
                        backgroundColor: '#1B4332',
                        borderRadius: 8
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'top', align: 'end' },
                    tooltip: {
                        callbacks: {
                            label: (ctx) => ctx.dataset.label + ': ' + formatRp(ctx.raw) + '/kg'
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { color: '#F1F5F9' },
                        ticks: { callback: (v) => 'Rp ' + (v / 1000) + 'rb' }
                    },
                    x: { grid: { display: false } }
                }
            }
        });
    }

    // 3. Trend Chart (Pilar 3: Prediktif — otomatis tampil jika >= 3 periode)
    const predCtx = document.getElementById('predictiveTrendChart');
    if (predictiveReady && predCtx && predictiveSeries.length >= 3) {
        new Chart(predCtx, {
            type: 'line',
            data: {
                labels: predictiveSeries.map(i => i.periode),
                datasets: [{
                    label: 'Rata-Rata Harga per Periode (Rp/kg)',
                    data: predictiveSeries.map(i => i.avg_harga),
                    borderColor: '#0284C7',
                    backgroundColor: 'rgba(2, 132, 199, 0.12)',
                    fill: true,
                    tension: 0.3,
                    borderWidth: 2.5,
                    pointRadius: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    tooltip: {
                        callbacks: {
                            label: (ctx) => formatRp(ctx.raw) + '/kg'
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: false,
                        grid: { color: '#F1F5F9' },
                        ticks: { callback: (v) => 'Rp ' + (v / 1000) + 'rb' }
                    },
                    x: { grid: { display: false } }
                }
            }
        });
    }
});
</script>
@endpush
@endsection
