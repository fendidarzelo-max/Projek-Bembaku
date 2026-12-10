@extends('layouts.app')
@section('title', 'Dashboard BI')
@section('content')

<div class="bg-gradient-to-r from-brand-900 via-brand-800 to-brand-900 rounded-2xl p-6 sm:p-8 text-white shadow-xl relative overflow-hidden">
    <div class="absolute -right-8 -bottom-8 opacity-10 pointer-events-none">
        <img src="{{ asset('img/logo.svg') }}" class="w-72 h-72" alt="">
    </div>
    <div class="relative z-10 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div>
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-500/20 text-emerald-300 text-xs font-semibold mb-2 border border-emerald-500/30">
                <i data-lucide="bar-chart-3" class="w-3.5 h-3.5"></i>
                @if(!empty($excelMeta['is_excel']))
                    Business Intelligence • Sumber Excel: {{ $excelMeta['file_name'] }}
                @else
                    Business Intelligence &amp; Analytics
                @endif
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Dashboard Business Intelligence</h1>
            <p class="text-emerald-100/85 text-xs sm:text-sm mt-1">
                Dihitung dari pesanan sah berstatus <span class="font-semibold text-white">dibayar</span>, <span class="font-semibold text-white">dikirim</span>, dan <span class="font-semibold text-white">selesai</span>
                @if(!empty($excelMeta['is_excel']))
                    ({{ $excelMeta['total_clean_rows'] }} transaksi bersih Jan–Jun 2026).
                @endif
            </p>
        </div>

        @if(!empty($excelMeta['is_excel']))
            <div class="flex flex-wrap items-center gap-2.5">
                <a href="{{ route('dashboard.excel') }}"
                    class="inline-flex items-center gap-2 rounded-xl bg-amber-400 hover:bg-amber-300 text-brand-950 px-4 py-2.5 text-sm font-semibold shadow-sm transition">
                    <i data-lucide="file-spreadsheet" class="w-4 h-4"></i>
                    Unduh Excel BI (.xlsx)
                </a>
                <a href="{{ route('analytics.index') }}"
                    class="inline-flex items-center gap-2 rounded-xl bg-white/10 hover:bg-white/20 border border-white/15 px-4 py-2.5 text-sm font-medium text-white transition">
                    <i data-lucide="trending-up" class="w-4 h-4"></i>
                    Analisis BA
                </a>
            </div>
        @endif
    </div>
</div>

<!-- 4 KPI Cards -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
    <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm flex items-center justify-between">
        <div>
            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Total Omzet Sah</p>
            <h3 class="text-xl sm:text-2xl font-extrabold text-brand-900 mt-1 font-mono">
                Rp {{ number_format($kpi->omzet, 0, ',', '.') }}
            </h3>
            <p class="text-[11px] text-emerald-600 font-medium mt-1">Transaksi terverifikasi</p>
        </div>
        <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-700 flex items-center justify-center shrink-0">
            <i data-lucide="wallet" class="w-6 h-6"></i>
        </div>
    </div>

    <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm flex items-center justify-between">
        <div>
            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Jumlah Pesanan Sah</p>
            <h3 class="text-xl sm:text-2xl font-extrabold text-brand-900 mt-1 font-mono">
                {{ number_format($kpi->jumlah_pesanan, 0, ',', '.') }}
            </h3>
            <p class="text-[11px] text-emerald-600 font-medium mt-1">
                @if(!empty($excelMeta['is_excel']))
                    {{ number_format($excelMeta['persen_selesai'], 1) }}% pesanan selesai
                @else
                    Pesanan sah
                @endif
            </p>
        </div>
        <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0">
            <i data-lucide="shopping-bag" class="w-6 h-6"></i>
        </div>
    </div>

    <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm flex items-center justify-between">
        <div>
            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Volume Terjual</p>
            <h3 class="text-xl sm:text-2xl font-extrabold text-brand-900 mt-1 font-mono">
                {{ number_format($volume->volume, 0, ',', '.') }} kg
            </h3>
            <p class="text-[11px] text-indigo-600 font-medium mt-1">Total tonase rantai pasok</p>
        </div>
        <div class="w-12 h-12 rounded-xl bg-indigo-50 text-indigo-700 flex items-center justify-center shrink-0">
            <i data-lucide="layers" class="w-6 h-6"></i>
        </div>
    </div>

    <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm flex items-center justify-between">
        <div>
            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Harga Rata-rata</p>
            <h3 class="text-xl sm:text-2xl font-extrabold text-brand-900 mt-1 font-mono">
                Rp {{ number_format($volume->harga_rata, 0, ',', '.') }}
            </h3>
            <p class="text-[11px] text-gray-500 font-medium mt-1">Per kg transaksi tertimbang</p>
        </div>
        <div class="w-12 h-12 rounded-xl bg-brand-50 text-brand-800 flex items-center justify-center shrink-0">
            <i data-lucide="trending-up" class="w-6 h-6"></i>
        </div>
    </div>
</div>

@if(!empty($excelMeta['is_excel']))
<!-- Ringkasan Tambahan dari Sheet Ringkasan_KPI & Klaster -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-4">
    <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm">
        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Rata-rata Omzet / Pesanan</p>
        <p class="text-lg font-extrabold text-brand-900 mt-1 font-mono">
            Rp {{ number_format($excelMeta['rata_omzet_pesanan'], 0, ',', '.') }}
        </p>
        <p class="text-xs text-gray-500 mt-1">Rasio selesai: <span class="font-semibold text-emerald-700">{{ number_format($excelMeta['persen_selesai'], 1) }}%</span> dari {{ $excelMeta['total_clean_rows'] }} transaksi bersih.</p>
    </div>

    <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm">
        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Omzet Tertunda / Dibatalkan</p>
        <p class="text-lg font-extrabold text-rose-700 mt-1 font-mono">
            Rp {{ number_format($excelMeta['omzet_tertunda_batal'], 0, ',', '.') }}
        </p>
        <p class="text-xs text-gray-500 mt-1">Status <em>menunggu_bayar</em> + <em>dibatalkan</em> (tidak masuk omzet sah).</p>
    </div>

    <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm">
        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Omzet Klaster Madura vs Non-Madura</p>
        <div class="mt-1.5 flex items-center justify-between text-xs">
            <span class="font-semibold text-amber-700">Madura ({{ number_format($excelMeta['klaster']['madura_volume'], 0, ',', '.') }} kg)</span>
            <span class="font-bold font-mono text-gray-900">Rp {{ number_format($excelMeta['klaster']['madura_omzet'], 0, ',', '.') }}</span>
        </div>
        <div class="mt-1 flex items-center justify-between text-xs">
            <span class="font-semibold text-brand-800">Non-Madura ({{ number_format($excelMeta['klaster']['non_madura_volume'], 0, ',', '.') }} kg)</span>
            <span class="font-bold font-mono text-gray-900">Rp {{ number_format($excelMeta['klaster']['non_madura_omzet'], 0, ',', '.') }}</span>
        </div>
    </div>
</div>
@endif

<!-- Charts Grid -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <div class="lg:col-span-8 bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
        <h3 class="font-extrabold text-brand-900 text-sm mb-3 flex items-center gap-2">
            <i data-lucide="bar-chart-2" class="w-4 h-4 text-emerald-700"></i>
            Omzet Per Bulan
        </h3>
        <canvas id="chartBulanan" height="120"></canvas>
    </div>

    <div class="lg:col-span-4 bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
        <h3 class="font-extrabold text-brand-900 text-sm mb-3 flex items-center gap-2">
            <i data-lucide="pie-chart" class="w-4 h-4 text-emerald-700"></i>
            Komposisi Status Pesanan
        </h3>
        <canvas id="chartStatus" height="220"></canvas>
    </div>

    <div class="lg:col-span-6 bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
        <h3 class="font-extrabold text-brand-900 text-sm mb-3 flex items-center gap-2">
            <i data-lucide="award" class="w-4 h-4 text-emerald-700"></i>
            5 Produk Terlaris (kg)
        </h3>
        <canvas id="chartProduk" height="160"></canvas>
    </div>

    <div class="lg:col-span-6 bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
        <h3 class="font-extrabold text-brand-900 text-sm mb-3 flex items-center gap-2">
            <i data-lucide="users" class="w-4 h-4 text-amber-600"></i>
            Top 5 Kinerja Pemasok (Omzet)
        </h3>
        <canvas id="chartPemasok" height="160"></canvas>
    </div>

    <div class="lg:col-span-12 bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
        <h3 class="font-extrabold text-brand-900 text-sm mb-3 flex items-center gap-2">
            <i data-lucide="line-chart" class="w-4 h-4 text-emerald-700"></i>
            Tren Harga Rata-rata per kg per Bulan
        </h3>
        <canvas id="chartHarga" height="85"></canvas>
    </div>
</div>

@if(!empty($pemasokAll))
<!-- Tabel Kinerja Pemasok Lengkap (Sheet: Kinerja_Pemasok) -->
<div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
    <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
        <div>
            <h3 class="font-extrabold text-brand-900 text-sm flex items-center gap-2">
                <i data-lucide="trophy" class="w-4 h-4 text-amber-600"></i>
                Peringkat Kinerja Pemasok Lengkap
            </h3>
            <p class="text-xs text-gray-500 mt-0.5">Sumber sheet <code>Kinerja_Pemasok</code> — {{ count($pemasokAll) }} pemasok aktif.</p>
        </div>
    </div>
    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-slate-50 text-slate-500 uppercase text-xs border-b border-gray-100">
                <tr>
                    <th class="px-4 py-3 text-center">#</th>
                    <th class="px-4 py-3 text-left">Pemasok</th>
                    <th class="px-4 py-3 text-left">Peran</th>
                    <th class="px-4 py-3 text-center">Klaster Madura</th>
                    <th class="px-4 py-3 text-right">Pesanan</th>
                    <th class="px-4 py-3 text-right">Volume (kg)</th>
                    <th class="px-4 py-3 text-right">Omzet (Rp)</th>
                    <th class="px-4 py-3 text-center">Rating</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($pemasokAll as $idx => $sup)
                    <tr class="hover:bg-slate-50/70">
                        <td class="px-4 py-2.5 text-center font-bold text-brand-900">{{ $idx + 1 }}</td>
                        <td class="px-4 py-2.5 font-semibold text-gray-900">
                            {{ $sup['pemasok'] }}
                            <span class="text-xs font-mono text-gray-400 ml-1">{{ $sup['id_pemasok'] }}</span>
                        </td>
                        <td class="px-4 py-2.5 capitalize text-gray-600">{{ $sup['peran'] }}</td>
                        <td class="px-4 py-2.5 text-center">
                            @if(strtolower($sup['klaster_madura']) === 'ya')
                                <span class="inline-flex rounded-full bg-amber-50 border border-amber-200 px-2.5 py-0.5 text-xs font-semibold text-amber-800">Madura</span>
                            @else
                                <span class="inline-flex rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-medium text-slate-600">Non-Madura</span>
                            @endif
                        </td>
                        <td class="px-4 py-2.5 text-right font-mono">{{ $sup['pesanan'] }}</td>
                        <td class="px-4 py-2.5 text-right font-mono">{{ number_format($sup['volume'], 0, ',', '.') }}</td>
                        <td class="px-4 py-2.5 text-right font-mono font-semibold text-brand-900">Rp {{ number_format($sup['omzet'], 0, ',', '.') }}</td>
                        <td class="px-4 py-2.5 text-center font-semibold text-amber-600">{{ $sup['rating'] > 0 ? number_format($sup['rating'], 1) : '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif

@if(!empty($stokGudang))
<!-- Tabel Monitoring Stok Gudang & Kadar Air (Sheet: Stok_Gudang) -->
<div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
    <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
        <div>
            <h3 class="font-extrabold text-brand-900 text-sm flex items-center gap-2">
                <i data-lucide="warehouse" class="w-4 h-4 text-emerald-700"></i>
                Monitoring Stok Gudang &amp; Kadar Air
            </h3>
            <p class="text-xs text-gray-500 mt-0.5">Sumber sheet <code>Stok_Gudang</code> — {{ count($stokGudang) }} batch aktif (ambang kadar air normal ≤ 13%).</p>
        </div>
    </div>
    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-slate-50 text-slate-500 uppercase text-xs border-b border-gray-100">
                <tr>
                    <th class="px-4 py-3 text-left">Batch</th>
                    <th class="px-4 py-3 text-left">Varietas &amp; Grade</th>
                    <th class="px-4 py-3 text-left">Lokasi Gudang</th>
                    <th class="px-4 py-3 text-right">Awal (kg)</th>
                    <th class="px-4 py-3 text-right">Terjual (kg)</th>
                    <th class="px-4 py-3 text-right">Sisa (kg)</th>
                    <th class="px-4 py-3 text-right">% Terjual</th>
                    <th class="px-4 py-3 text-center">Kadar Air</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($stokGudang as $b)
                    <tr class="hover:bg-slate-50/70">
                        <td class="px-4 py-2.5 font-mono text-xs font-semibold text-brand-900">{{ $b['kode_batch'] }}</td>
                        <td class="px-4 py-2.5 font-medium text-gray-900">{{ $b['varietas'] }} <span class="text-xs text-gray-500">(Grade {{ $b['grade'] }})</span></td>
                        <td class="px-4 py-2.5 text-gray-600">{{ $b['lokasi_gudang'] }}</td>
                        <td class="px-4 py-2.5 text-right font-mono">{{ number_format($b['stok_awal_kg'], 0, ',', '.') }}</td>
                        <td class="px-4 py-2.5 text-right font-mono text-emerald-700">{{ number_format($b['stok_terjual_kg'], 0, ',', '.') }}</td>
                        <td class="px-4 py-2.5 text-right font-mono font-semibold">{{ number_format($b['stok_sisa_kg'], 0, ',', '.') }}</td>
                        <td class="px-4 py-2.5 text-right font-semibold">{{ number_format($b['persen_terjual'], 1) }}%</td>
                        <td class="px-4 py-2.5 text-center">
                            @if($b['kadar_air_persen'] > 13.0)
                                <span class="inline-flex rounded-full bg-rose-50 border border-rose-200 px-2.5 py-0.5 text-xs font-semibold text-rose-700">
                                    {{ number_format($b['kadar_air_persen'], 1) }}% (Tinggi)
                                </span>
                            @else
                                <span class="inline-flex rounded-full bg-emerald-50 border border-emerald-200 px-2.5 py-0.5 text-xs font-semibold text-emerald-800">
                                    {{ number_format($b['kadar_air_persen'], 1) }}% (Normal)
                                </span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
const rp = v => 'Rp ' + Number(v).toLocaleString('id-ID');
const bulanan = @json($bulanan);
const produk  = @json($produk);
const status  = @json($status);
const pemasok = @json($pemasok);
const harga   = @json($harga);

new Chart(document.getElementById('chartBulanan'), {
    type: 'bar',
    data: {
        labels: bulanan.map(r => r.bulan),
        datasets: [{ label: 'Omzet', data: bulanan.map(r => +r.omzet), backgroundColor: '#1B4332', borderRadius: 6 }]
    },
    options: {
        plugins: { legend: { display: false }, tooltip: { callbacks: { label: c => rp(c.parsed.y) } } },
        scales: { y: { ticks: { callback: v => (v / 1e6) + ' jt' } } }
    }
});

new Chart(document.getElementById('chartStatus'), {
    type: 'doughnut',
    data: {
        labels: status.map(r => r.status),
        datasets: [{ data: status.map(r => +r.jumlah), backgroundColor: ['#16a34a', '#2563eb', '#f59e0b', '#dc2626', '#6366f1'] }]
    }
});

new Chart(document.getElementById('chartProduk'), {
    type: 'bar',
    data: {
        labels: produk.map(r => r.produk),
        datasets: [{ label: 'Volume (kg)', data: produk.map(r => +r.volume), backgroundColor: '#2D6A4F', borderRadius: 6 }]
    },
    options: { indexAxis: 'y', plugins: { legend: { display: false } } }
});

new Chart(document.getElementById('chartPemasok'), {
    type: 'bar',
    data: {
        labels: pemasok.map(r => r.pemasok),
        datasets: [{ label: 'Omzet', data: pemasok.map(r => +r.omzet), backgroundColor: '#d97706', borderRadius: 6 }]
    },
    options: {
        plugins: { legend: { display: false }, tooltip: { callbacks: { label: c => rp(c.parsed.y) } } },
        scales: { y: { ticks: { callback: v => (v / 1e6) + ' jt' } } }
    }
});

new Chart(document.getElementById('chartHarga'), {
    type: 'line',
    data: {
        labels: harga.map(r => r.bulan),
        datasets: [{ label: 'Harga rata-rata / kg', data: harga.map(r => +r.harga_rata), borderColor: '#1B4332', backgroundColor: 'rgba(27, 67, 50, 0.1)', tension: 0.3, fill: true }]
    },
    options: { plugins: { tooltip: { callbacks: { label: c => rp(c.parsed.y) } } } }
});
</script>
@endpush
