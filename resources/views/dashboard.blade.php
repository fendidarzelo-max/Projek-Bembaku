@extends('layouts.app')
@section('title', 'Dashboard BI')
@section('content')

<div class="bg-gradient-to-r from-brand-900 via-brand-800 to-brand-900 rounded-2xl p-6 sm:p-8 text-white shadow-xl relative overflow-hidden">
    <div class="absolute -right-8 -bottom-8 opacity-10 pointer-events-none">
        <img src="{{ asset('img/logo.svg') }}" class="w-72 h-72" alt="">
    </div>
    <div class="relative z-10">
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-500/20 text-emerald-300 text-xs font-semibold mb-2 border border-emerald-500/30">
            <i data-lucide="bar-chart-3" class="w-3.5 h-3.5"></i>
            Business Intelligence &amp; Analytics
        </div>
        <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Dashboard Business Intelligence</h1>
        <p class="text-emerald-100/85 text-xs sm:text-sm mt-1">
            Dihitung dari pesanan sah berstatus <span class="font-semibold text-white">dibayar</span>, <span class="font-semibold text-white">dikirim</span>, dan <span class="font-semibold text-white">selesai</span>.
        </p>
    </div>
</div>

<!-- 4 KPI Cards (Figma Screen 1 Style) -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
    <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm flex items-center justify-between">
        <div>
            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Total Omzet</p>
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
            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Jumlah Pesanan</p>
            <h3 class="text-xl sm:text-2xl font-extrabold text-brand-900 mt-1 font-mono">
                {{ number_format($kpi->jumlah_pesanan, 0, ',', '.') }}
            </h3>
            <p class="text-[11px] text-emerald-600 font-medium mt-1">Pesanan sah</p>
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
            <p class="text-[11px] text-gray-500 font-medium mt-1">Per kg transaksi</p>
        </div>
        <div class="w-12 h-12 rounded-xl bg-brand-50 text-brand-800 flex items-center justify-center shrink-0">
            <i data-lucide="trending-up" class="w-6 h-6"></i>
        </div>
    </div>
</div>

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
            Kinerja Pemasok (Omzet)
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
        datasets: [{ data: status.map(r => +r.jumlah), backgroundColor: ['#16a34a', '#2563eb', '#f59e0b', '#6366f1', '#dc2626'] }]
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
