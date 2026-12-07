@extends('layouts.app')
@section('title', 'Analisis BA & Proyeksi')
@section('content')

<div class="bg-gradient-to-r from-brand-900 via-brand-800 to-brand-900 rounded-2xl p-6 sm:p-8 text-white shadow-xl relative overflow-hidden">
    <div class="absolute -right-8 -bottom-8 opacity-10 pointer-events-none">
        <img src="{{ asset('img/logo.svg') }}" class="w-72 h-72" alt="">
    </div>
    <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-500/20 text-emerald-300 text-xs font-semibold mb-2 border border-emerald-500/30">
                <i data-lucide="trending-up" class="w-3.5 h-3.5"></i>
                Business Analytics &amp; Forecasting (MA-3)
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Business Analytics (BA) &mdash; Tren &amp; Proyeksi</h1>
            <p class="text-emerald-100/85 text-xs sm:text-sm mt-1">
                Analisis pertumbuhan bulanan (MoM) dan estimasi periode berikutnya menggunakan Moving Average (MA-3) dari transaksi sah.
            </p>
        </div>
        <div class="flex flex-wrap items-center gap-2 shrink-0">
            <button type="button" onclick="openJsonModal('{{ route('data.penjualan') }}', 'JSON API Penjualan Bulanan')"
                    class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-brand-950/70 hover:bg-brand-950 text-emerald-200 text-xs font-semibold border border-brand-700 transition">
                <i data-lucide="code-2" class="w-4 h-4"></i> JSON API Penjualan
            </button>
            <a href="{{ route('ba.index') }}"
               class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold shadow transition">
                <i data-lucide="line-chart" class="w-4 h-4"></i> Mode Proyeksi Regresi
            </a>
        </div>
    </div>
</div>

<!-- 3 KPI Cards -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-4">
    <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm flex items-center justify-between">
        <div>
            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Proyeksi Omzet Berikutnya (MA-3)</p>
            <h3 class="text-2xl font-extrabold text-emerald-700 mt-1 font-mono">
                Rp {{ number_format($forecastRevenue, 0, ',', '.') }}
            </h3>
            <p class="text-[11px] text-gray-500 mt-1">Rata-rata bergerak 3 bulan terakhir</p>
        </div>
        <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0">
            <i data-lucide="wallet" class="w-6 h-6"></i>
        </div>
    </div>

    <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm flex items-center justify-between">
        <div>
            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Proyeksi Volume Berikutnya (MA-3)</p>
            <h3 class="text-2xl font-extrabold text-brand-900 mt-1 font-mono">
                {{ number_format($forecastVolume, 0, ',', '.') }} kg
            </h3>
            <p class="text-[11px] text-gray-500 mt-1">Estimasi tonase periode berikutnya</p>
        </div>
        <div class="w-12 h-12 rounded-xl bg-indigo-50 text-indigo-700 flex items-center justify-center shrink-0">
            <i data-lucide="layers" class="w-6 h-6"></i>
        </div>
    </div>

    <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm flex items-center justify-between">
        <div>
            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Pemasok Omzet Tertinggi</p>
            <h3 class="text-xl font-extrabold text-brand-900 mt-1">{{ $topSeller->seller_name ?? '-' }}</h3>
            <p class="text-xs text-amber-700 font-mono font-bold mt-1">
                {{ isset($topSeller->omzet) ? 'Rp ' . number_format((float) $topSeller->omzet, 0, ',', '.') : '-' }}
            </p>
        </div>
        <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-700 flex items-center justify-center shrink-0">
            <i data-lucide="award" class="w-6 h-6"></i>
        </div>
    </div>
</div>

<!-- Chart Tren Bulanan -->
@if (count($series) > 0)
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
        <h3 class="font-extrabold text-brand-900 text-sm mb-3 flex items-center gap-2">
            <i data-lucide="bar-chart-2" class="w-4 h-4 text-emerald-700"></i>
            Grafik Tren Omzet &amp; Proyeksi MA-3
        </h3>
        <canvas id="chartAnalytics" height="90"></canvas>
    </div>
@endif

<!-- Tabel Rekap -->
<div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 space-y-4">
    <h3 class="font-extrabold text-brand-900 text-base flex items-center gap-2">
        <i data-lucide="calendar-range" class="w-5 h-5 text-emerald-700"></i>
        Data Penjualan Bulanan &amp; Pertumbuhan (MoM)
    </h3>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs sm:text-sm">
            <thead class="bg-gray-50 text-gray-600 text-xs font-bold uppercase tracking-wider border-y border-gray-100">
                <tr>
                    <th class="py-3 px-4">Periode</th>
                    <th class="py-3 px-4 text-right">Jumlah Pesanan</th>
                    <th class="py-3 px-4 text-right">Volume (kg)</th>
                    <th class="py-3 px-4 text-right">Omzet</th>
                    <th class="py-3 px-4 text-right">Pertumbuhan Omzet (MoM)</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($series as $item)
                    <tr class="hover:bg-gray-50">
                        <td class="py-3.5 px-4 font-mono font-bold text-brand-900">{{ $item['period'] }}</td>
                        <td class="py-3.5 px-4 text-right font-mono">{{ $item['orders'] }}</td>
                        <td class="py-3.5 px-4 text-right font-mono">{{ number_format($item['volume_kg'], 0, ',', '.') }} kg</td>
                        <td class="py-3.5 px-4 text-right font-mono font-bold text-brand-900">Rp {{ number_format($item['revenue'], 0, ',', '.') }}</td>
                        <td class="py-3.5 px-4 text-right font-mono">
                            @if ($item['growth_pct'] === null)
                                <span class="text-gray-400">-</span>
                            @elseif ($item['growth_pct'] >= 0)
                                <span class="font-bold text-emerald-700">+{{ $item['growth_pct'] }}%</span>
                            @else
                                <span class="font-bold text-red-600">{{ $item['growth_pct'] }}%</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-10 text-center text-gray-400">Belum ada data transaksi valid untuk dianalisis.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
@if (count($series) > 0)
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
const series = @json($series);
const forecastRev = {{ (float) $forecastRevenue }};
new Chart(document.getElementById('chartAnalytics'), {
    type: 'bar',
    data: {
        labels: [...series.map(s => s.period), 'Proyeksi (MA-3)'],
        datasets: [{
            label: 'Omzet',
            data: [...series.map(s => s.revenue), Math.round(forecastRev)],
            backgroundColor: [...series.map(() => '#1B4332'), '#d97706'],
            borderRadius: 6,
        }]
    },
    options: {
        plugins: {
            legend: { display: false },
            tooltip: { callbacks: { label: c => 'Rp ' + Number(c.parsed.y).toLocaleString('id-ID') } }
        },
        scales: { y: { ticks: { callback: v => (v / 1e6) + ' jt' } } }
    }
});
</script>
@endif
@endpush
