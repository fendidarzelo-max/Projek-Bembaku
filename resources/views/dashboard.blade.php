@extends('layouts.app')
@section('title', 'Dashboard BI')
@section('content')
<h4 class="mb-1">Dashboard Business Intelligence</h4>
<p class="text-muted">Dihitung dari pesanan berstatus dibayar, dikirim, dan selesai.</p>

<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card shadow-sm h-100"><div class="card-body">
            <div class="text-muted small">Total omzet</div>
            <div class="fs-5 fw-bold">Rp {{ number_format($kpi->omzet, 0, ',', '.') }}</div>
        </div></div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card shadow-sm h-100"><div class="card-body">
            <div class="text-muted small">Jumlah pesanan</div>
            <div class="fs-5 fw-bold">{{ number_format($kpi->jumlah_pesanan, 0, ',', '.') }}</div>
        </div></div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card shadow-sm h-100"><div class="card-body">
            <div class="text-muted small">Volume terjual</div>
            <div class="fs-5 fw-bold">{{ number_format($volume->volume, 0, ',', '.') }} kg</div>
        </div></div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card shadow-sm h-100"><div class="card-body">
            <div class="text-muted small">Harga rata-rata</div>
            <div class="fs-5 fw-bold">Rp {{ number_format($volume->harga_rata, 0, ',', '.') }} / kg</div>
        </div></div>
    </div>
</div>

<div class="row g-3">
    <div class="col-md-8">
        <div class="card shadow-sm"><div class="card-body">
            <h6>Omzet per bulan</h6>
            <canvas id="chartBulanan" height="120"></canvas>
        </div></div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm"><div class="card-body">
            <h6>Status pesanan</h6>
            <canvas id="chartStatus" height="240"></canvas>
        </div></div>
    </div>
    <div class="col-md-6">
        <div class="card shadow-sm"><div class="card-body">
            <h6>5 produk terlaris (kg)</h6>
            <canvas id="chartProduk" height="160"></canvas>
        </div></div>
    </div>
    <div class="col-md-6">
        <div class="card shadow-sm"><div class="card-body">
            <h6>Kinerja pemasok (omzet)</h6>
            <canvas id="chartPemasok" height="160"></canvas>
        </div></div>
    </div>
    <div class="col-12">
        <div class="card shadow-sm"><div class="card-body">
            <h6>Harga rata-rata per kg per bulan</h6>
            <canvas id="chartHarga" height="90"></canvas>
        </div></div>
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
    data: { labels: bulanan.map(r => r.bulan),
            datasets: [{ label: 'Omzet', data: bulanan.map(r => +r.omzet), backgroundColor: '#198754' }] },
    options: { plugins: { legend: { display: false }, tooltip: { callbacks: { label: c => rp(c.parsed.y) } } },
               scales: { y: { ticks: { callback: v => (v / 1e6) + ' jt' } } } }
});

new Chart(document.getElementById('chartStatus'), {
    type: 'doughnut',
    data: { labels: status.map(r => r.status),
            datasets: [{ data: status.map(r => +r.jumlah),
                         backgroundColor: ['#198754', '#0d6efd', '#ffc107', '#6c757d', '#dc3545'] }] }
});

new Chart(document.getElementById('chartProduk'), {
    type: 'bar',
    data: { labels: produk.map(r => r.produk),
            datasets: [{ label: 'Volume (kg)', data: produk.map(r => +r.volume), backgroundColor: '#20c997' }] },
    options: { indexAxis: 'y', plugins: { legend: { display: false } } }
});

new Chart(document.getElementById('chartPemasok'), {
    type: 'bar',
    data: { labels: pemasok.map(r => r.pemasok),
            datasets: [{ label: 'Omzet', data: pemasok.map(r => +r.omzet), backgroundColor: '#fd7e14' }] },
    options: { plugins: { legend: { display: false }, tooltip: { callbacks: { label: c => rp(c.parsed.y) } } },
               scales: { y: { ticks: { callback: v => (v / 1e6) + ' jt' } } } }
});

new Chart(document.getElementById('chartHarga'), {
    type: 'line',
    data: { labels: harga.map(r => r.bulan),
            datasets: [{ label: 'Harga rata-rata / kg', data: harga.map(r => +r.harga_rata),
                         borderColor: '#198754', tension: 0.3, fill: false }] },
    options: { plugins: { tooltip: { callbacks: { label: c => rp(c.parsed.y) } } } }
});
</script>
@endpush
