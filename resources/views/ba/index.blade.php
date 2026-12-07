@extends('layouts.app')
@section('title', 'Business Analytics (BA)')
@section('content')

<div class="bg-gradient-to-r from-brand-900 via-brand-800 to-brand-900 rounded-2xl p-6 sm:p-8 text-white shadow-xl relative overflow-hidden">
    <div class="absolute -right-8 -bottom-8 opacity-10 pointer-events-none">
        <img src="{{ asset('img/logo.svg') }}" class="w-72 h-72" alt="">
    </div>
    <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-500/20 text-emerald-300 text-xs font-semibold mb-2 border border-emerald-500/30">
                <i data-lucide="trending-up" class="w-3.5 h-3.5"></i>
                Business Analytics &amp; Forecasting
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Analisis Tren &amp; Prediksi Penjualan</h1>
            <p class="text-emerald-100/85 text-xs sm:text-sm mt-1">
                Analisis pertumbuhan bulanan (MoM) dan proyeksi omzet/volume 3 bulan ke depan dengan regresi linear dari transaksi sah.
            </p>
        </div>
        <button type="button" onclick="openJsonModal('{{ route('data.penjualan') }}', 'JSON API Penjualan Bulanan')"
                class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-brand-950/70 hover:bg-brand-950 text-emerald-200 text-xs font-semibold border border-brand-700 shrink-0 transition">
            <i data-lucide="code-2" class="w-4 h-4"></i> JSON API Penjualan
        </button>
    </div>
</div>

<!-- KPI Prediksi -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
    <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm">
        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Pertumbuhan Terakhir (MoM)</p>
        <h3 id="ba-mom" class="text-2xl font-extrabold text-brand-900 mt-1 font-mono">-</h3>
        <p class="text-[11px] text-gray-500 mt-1">Dibanding bulan sebelumnya</p>
    </div>

    <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm">
        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Proyeksi Omzet Bulan Depan</p>
        <h3 id="ba-pred-omzet" class="text-2xl font-extrabold text-emerald-700 mt-1 font-mono">-</h3>
        <p class="text-[11px] text-gray-500 mt-1">Estimasi regresi linear</p>
    </div>

    <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm">
        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Proyeksi Volume Bulan Depan</p>
        <h3 id="ba-pred-vol" class="text-2xl font-extrabold text-brand-900 mt-1 font-mono">-</h3>
        <p class="text-[11px] text-gray-500 mt-1">Estimasi tonase (kg)</p>
    </div>

    <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm">
        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Arah Tren Omzet</p>
        <h3 id="ba-trend-label" class="text-2xl font-extrabold text-brand-900 mt-1">-</h3>
        <p id="ba-trend-sub" class="text-[11px] text-gray-500 mt-1">Slope per bulan</p>
    </div>
</div>

<!-- Chart Tren Aktual vs Prediksi -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <div class="lg:col-span-7 bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
        <h3 class="font-extrabold text-brand-900 text-sm mb-3 flex items-center gap-2">
            <i data-lucide="line-chart" class="w-4 h-4 text-emerald-700"></i>
            Tren Omzet Aktual &amp; Proyeksi 3 Bulan Berikutnya
        </h3>
        <canvas id="chartBaOmzet" height="140"></canvas>
    </div>

    <div class="lg:col-span-5 bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
        <h3 class="font-extrabold text-brand-900 text-sm mb-3 flex items-center gap-2">
            <i data-lucide="bar-chart-3" class="w-4 h-4 text-amber-600"></i>
            Volume Penjualan Bulanan (kg)
        </h3>
        <canvas id="chartBaVolume" height="190"></canvas>
    </div>
</div>

<!-- Tabel Rekap & Proyeksi -->
<div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 space-y-4">
    <h3 class="font-extrabold text-brand-900 text-sm flex items-center gap-2">
        <i data-lucide="calendar-range" class="w-4 h-4 text-emerald-700"></i>
        Rincian Historis &amp; Proyeksi Bulanan
    </h3>
    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs sm:text-sm">
            <thead class="bg-gray-50 text-gray-600 text-xs font-bold uppercase tracking-wider border-y border-gray-100">
                <tr>
                    <th class="py-3 px-4">Bulan</th>
                    <th class="py-3 px-4">Jenis</th>
                    <th class="py-3 px-4 text-right">Pesanan</th>
                    <th class="py-3 px-4 text-right">Volume (kg)</th>
                    <th class="py-3 px-4 text-right">Omzet</th>
                    <th class="py-3 px-4 text-right">Pertumbuhan MoM</th>
                </tr>
            </thead>
            <tbody id="ba-table-body" class="divide-y divide-gray-100">
                <tr><td colspan="6" class="py-8 text-center text-gray-400">Memuat data penjualan...</td></tr>
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
function linearRegression(ys) {
    const n = ys.length;
    if (n === 0) return { slope: 0, intercept: 0 };
    if (n === 1) return { slope: 0, intercept: ys[0] };
    let sumX = 0, sumY = 0, sumXY = 0, sumXX = 0;
    for (let i = 0; i < n; i++) {
        sumX += i;
        sumY += ys[i];
        sumXY += i * ys[i];
        sumXX += i * i;
    }
    const denom = (n * sumXX - sumX * sumX) || 1;
    const slope = (n * sumXY - sumX * sumY) / denom;
    const intercept = (sumY - slope * sumX) / n;
    return { slope, intercept };
}

function nextMonthLabel(ym, offset) {
    const [y, m] = ym.split('-').map(Number);
    const d = new Date(y, (m - 1) + offset, 1);
    return d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0');
}

fetch('{{ route('data.penjualan') }}', { credentials: 'same-origin' })
    .then(r => r.json())
    .then(res => {
        const rows = (res.data || []).map(r => ({
            bulan: r.bulan,
            omzet: Number(r.omzet),
            volume_kg: Number(r.volume_kg),
            jumlah_pesanan: Number(r.jumlah_pesanan),
        }));

        if (!rows.length) {
            document.getElementById('ba-table-body').innerHTML = '<tr><td colspan="6" class="py-8 text-center text-gray-400">Belum ada data transaksi bulanan.</td></tr>';
            return;
        }

        const omzets = rows.map(r => r.omzet);
        const vols = rows.map(r => r.volume_kg);
        const regO = linearRegression(omzets);
        const regV = linearRegression(vols);

        const forecasts = [1, 2, 3].map(step => {
            const idx = rows.length - 1 + step;
            return {
                bulan: nextMonthLabel(rows[rows.length - 1].bulan, step),
                omzet: Math.max(0, Math.round(regO.intercept + regO.slope * idx)),
                volume_kg: Math.max(0, Math.round(regV.intercept + regV.slope * idx)),
                isForecast: true,
            };
        });

        // KPIs
        if (rows.length >= 2) {
            const prev = rows[rows.length - 2].omzet;
            const curr = rows[rows.length - 1].omzet;
            const mom = prev > 0 ? ((curr - prev) / prev * 100) : 0;
            const momEl = document.getElementById('ba-mom');
            momEl.textContent = (mom >= 0 ? '+' : '') + mom.toFixed(1) + '%';
            momEl.className = 'text-2xl font-extrabold mt-1 font-mono ' + (mom >= 0 ? 'text-emerald-700' : 'text-red-600');
        }
        document.getElementById('ba-pred-omzet').textContent = 'Rp ' + forecasts[0].omzet.toLocaleString('id-ID');
        document.getElementById('ba-pred-vol').textContent = forecasts[0].volume_kg.toLocaleString('id-ID') + ' kg';
        document.getElementById('ba-trend-label').textContent = regO.slope >= 0 ? 'Meningkat' : 'Menurun';
        document.getElementById('ba-trend-sub').textContent = (regO.slope >= 0 ? '+' : '') + 'Rp ' + Math.round(regO.slope).toLocaleString('id-ID') + ' / bulan';

        // Charts
        const allLabels = [...rows.map(r => r.bulan), ...forecasts.map(f => f.bulan + ' (Pred)')];
        const actualSeries = [...omzets, null, null, null];
        const forecastSeries = [
            ...Array(Math.max(0, omzets.length - 1)).fill(null),
            omzets[omzets.length - 1],
            ...forecasts.map(f => f.omzet),
        ];

        new Chart(document.getElementById('chartBaOmzet'), {
            type: 'line',
            data: {
                labels: allLabels,
                datasets: [
                    { label: 'Omzet Aktual', data: actualSeries, borderColor: '#1B4332', backgroundColor: 'rgba(27,67,50,0.1)', fill: true, tension: 0.3 },
                    { label: 'Proyeksi Regresi', data: forecastSeries, borderColor: '#d97706', borderDash: [6, 4], tension: 0.3, fill: false }
                ]
            },
            options: {
                plugins: { tooltip: { callbacks: { label: c => c.dataset.label + ': Rp ' + Number(c.parsed.y).toLocaleString('id-ID') } } },
                scales: { y: { ticks: { callback: v => (v / 1e6) + ' jt' } } }
            }
        });

        new Chart(document.getElementById('chartBaVolume'), {
            type: 'bar',
            data: {
                labels: allLabels,
                datasets: [{
                    label: 'Volume (kg)',
                    data: [...vols, ...forecasts.map(f => f.volume_kg)],
                    backgroundColor: [...vols.map(() => '#2D6A4F'), ...forecasts.map(() => '#f59e0b')],
                    borderRadius: 6,
                }]
            },
            options: { plugins: { legend: { display: false } } }
        });

        // Table
        const combined = [...rows.map(r => ({ ...r, isForecast: false })), ...forecasts];
        document.getElementById('ba-table-body').innerHTML = combined.map((r, i) => {
            let momStr = '-';
            if (i > 0 && combined[i - 1].omzet > 0) {
                const g = (r.omzet - combined[i - 1].omzet) / combined[i - 1].omzet * 100;
                momStr = `<span class="font-bold ${g >= 0 ? 'text-emerald-700' : 'text-red-600'}">${g >= 0 ? '+' : ''}${g.toFixed(1)}%</span>`;
            }
            const badge = r.isForecast
                ? '<span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800">Proyeksi</span>'
                : '<span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">Aktual</span>';
            return `
                <tr class="${r.isForecast ? 'bg-amber-50/40' : 'hover:bg-gray-50'}">
                    <td class="py-3 px-4 font-mono font-bold text-brand-900">${r.bulan}</td>
                    <td class="py-3 px-4">${badge}</td>
                    <td class="py-3 px-4 text-right font-mono">${r.isForecast ? '-' : r.jumlah_pesanan}</td>
                    <td class="py-3 px-4 text-right font-mono">${r.volume_kg.toLocaleString('id-ID')} kg</td>
                    <td class="py-3 px-4 text-right font-mono font-bold text-brand-900">Rp ${r.omzet.toLocaleString('id-ID')}</td>
                    <td class="py-3 px-4 text-right font-mono">${momStr}</td>
                </tr>
            `;
        }).join('');
    })
    .catch(() => {
        document.getElementById('ba-table-body').innerHTML = '<tr><td colspan="6" class="py-8 text-center text-red-500">Gagal memuat data penjualan bulanan.</td></tr>';
    });
</script>
@endpush
