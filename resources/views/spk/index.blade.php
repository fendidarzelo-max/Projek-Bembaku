@extends('layouts.app')
@section('title', 'SPK Pemilihan Pemasok')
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
                Evaluasi pemasok (Petani &amp; Pengepul) berbasis data transaksi aktual menggunakan <strong>Simple Additive Weighting (SAW)</strong>.
            </p>
        </div>
        <a href="{{ route('data.pemasok') }}" target="_blank"
           class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-brand-950/70 hover:bg-brand-950 text-emerald-200 text-xs font-semibold border border-brand-700 shrink-0 transition">
            <i data-lucide="code-2" class="w-4 h-4"></i> JSON API Pemasok
        </a>
    </div>
</div>

<!-- Pengaturan Bobot Kriteria -->
<div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 space-y-4">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-gray-100 pb-3">
        <div>
            <h2 class="text-base font-extrabold text-brand-900 flex items-center gap-2">
                <i data-lucide="scale" class="w-4 h-4 text-emerald-700"></i>
                Bobot Kriteria Penilaian
            </h2>
            <p class="text-xs text-gray-500">Bobot otomatis dinormalisasi (total = 100%) saat dihitung.</p>
        </div>
        <div class="flex items-center gap-2">
            <span id="weight-total-badge" class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">Total: 100%</span>
            <button type="button" onclick="resetWeights()"
                    class="px-3 py-1.5 rounded-lg border border-gray-200 hover:bg-gray-100 text-xs font-semibold text-gray-700 transition">
                Reset Default
            </button>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 text-xs">
        <div class="p-4 rounded-xl bg-gray-50 border border-gray-200 space-y-2">
            <div class="flex items-center justify-between">
                <span class="font-bold text-gray-800">C1 &bull; Kualitas Grade</span>
                <span class="px-2 py-0.5 rounded bg-emerald-100 text-emerald-800 font-bold text-[10px]">BENEFIT</span>
            </div>
            <p class="text-[11px] text-gray-500">Rata-rata skor grade (A=5, B=3, C=1)</p>
            <div class="flex items-center gap-2">
                <input type="range" id="w1" min="0" max="100" value="30" oninput="syncWeight()" class="w-full accent-emerald-700">
                <span id="w1-val" class="font-mono font-bold text-brand-900 w-10 text-right">30%</span>
            </div>
        </div>

        <div class="p-4 rounded-xl bg-gray-50 border border-gray-200 space-y-2">
            <div class="flex items-center justify-between">
                <span class="font-bold text-gray-800">C2 &bull; Harga / kg</span>
                <span class="px-2 py-0.5 rounded bg-amber-100 text-amber-800 font-bold text-[10px]">COST</span>
            </div>
            <p class="text-[11px] text-gray-500">Rata-rata harga jual pemasok per kg</p>
            <div class="flex items-center gap-2">
                <input type="range" id="w2" min="0" max="100" value="25" oninput="syncWeight()" class="w-full accent-emerald-700">
                <span id="w2-val" class="font-mono font-bold text-brand-900 w-10 text-right">25%</span>
            </div>
        </div>

        <div class="p-4 rounded-xl bg-gray-50 border border-gray-200 space-y-2">
            <div class="flex items-center justify-between">
                <span class="font-bold text-gray-800">C3 &bull; Kapasitas Stok</span>
                <span class="px-2 py-0.5 rounded bg-emerald-100 text-emerald-800 font-bold text-[10px]">BENEFIT</span>
            </div>
            <p class="text-[11px] text-gray-500">Total stok tersedia (kg)</p>
            <div class="flex items-center gap-2">
                <input type="range" id="w3" min="0" max="100" value="25" oninput="syncWeight()" class="w-full accent-emerald-700">
                <span id="w3-val" class="font-mono font-bold text-brand-900 w-10 text-right">25%</span>
            </div>
        </div>

        <div class="p-4 rounded-xl bg-gray-50 border border-gray-200 space-y-2">
            <div class="flex items-center justify-between">
                <span class="font-bold text-gray-800">C4 &bull; Ketepatan Pesanan</span>
                <span class="px-2 py-0.5 rounded bg-emerald-100 text-emerald-800 font-bold text-[10px]">BENEFIT</span>
            </div>
            <p class="text-[11px] text-gray-500">% pesanan selesai (non-batal)</p>
            <div class="flex items-center gap-2">
                <input type="range" id="w4" min="0" max="100" value="20" oninput="syncWeight()" class="w-full accent-emerald-700">
                <span id="w4-val" class="font-mono font-bold text-brand-900 w-10 text-right">20%</span>
            </div>
        </div>
    </div>
</div>

<!-- Top 3 Rekomendasi Pemasok -->
<div id="spk-podium" class="grid grid-cols-1 md:grid-cols-3 gap-4"></div>

<!-- Grafik Skor + Tabel Peringkat -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <div class="lg:col-span-5 bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
        <h3 class="font-extrabold text-brand-900 text-sm mb-3 flex items-center gap-2">
            <i data-lucide="bar-chart-horizontal" class="w-4 h-4 text-emerald-700"></i>
            Perbandingan Skor Preferensi (V)
        </h3>
        <canvas id="chartSpk" height="220"></canvas>
    </div>

    <div class="lg:col-span-7 bg-white rounded-2xl border border-gray-100 shadow-sm p-5 space-y-4">
        <h3 class="font-extrabold text-brand-900 text-sm flex items-center gap-2">
            <i data-lucide="trophy" class="w-4 h-4 text-amber-500"></i>
            Hasil Pemeringkatan Pemasok (SAW)
        </h3>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-gray-50 text-gray-600 font-bold uppercase tracking-wider border-y border-gray-100">
                    <tr>
                        <th class="py-2.5 px-3">Rank</th>
                        <th class="py-2.5 px-3">Pemasok</th>
                        <th class="py-2.5 px-3 text-right">C1 Kualitas</th>
                        <th class="py-2.5 px-3 text-right">C2 Harga/kg</th>
                        <th class="py-2.5 px-3 text-right">C3 Stok</th>
                        <th class="py-2.5 px-3 text-right">C4 Ketepatan</th>
                        <th class="py-2.5 px-3 text-right">Skor (V)</th>
                    </tr>
                </thead>
                <tbody id="spk-table-body" class="divide-y divide-gray-100">
                    <tr><td colspan="7" class="py-8 text-center text-gray-400">Memuat data pemasok...</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Matriks Normalisasi R -->
<div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 space-y-3">
    <h3 class="font-extrabold text-brand-900 text-sm flex items-center gap-2">
        <i data-lucide="table" class="w-4 h-4 text-emerald-700"></i>
        Matriks Normalisasi SAW (R)
    </h3>
    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs">
            <thead class="bg-gray-50 text-gray-600 font-bold uppercase tracking-wider border-y border-gray-100">
                <tr>
                    <th class="py-2.5 px-3">Pemasok</th>
                    <th class="py-2.5 px-3 text-right">R1 (Kualitas)</th>
                    <th class="py-2.5 px-3 text-right">R2 (Harga Cost)</th>
                    <th class="py-2.5 px-3 text-right">R3 (Kapasitas)</th>
                    <th class="py-2.5 px-3 text-right">R4 (Ketepatan)</th>
                    <th class="py-2.5 px-3 text-right">Nilai Preferensi (V)</th>
                </tr>
            </thead>
            <tbody id="spk-norm-body" class="divide-y divide-gray-100 font-mono"></tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
let rawSuppliers = [];
let spkChart = null;

function esc(str) {
    const d = document.createElement('div');
    d.textContent = str ?? '';
    return d.innerHTML;
}

function resetWeights() {
    document.getElementById('w1').value = 30;
    document.getElementById('w2').value = 25;
    document.getElementById('w3').value = 25;
    document.getElementById('w4').value = 20;
    syncWeight();
}

function syncWeight() {
    const raw = [1, 2, 3, 4].map(i => Number(document.getElementById('w' + i).value));
    const sum = raw.reduce((a, b) => a + b, 0);
    [1, 2, 3, 4].forEach((i, idx) => {
        document.getElementById('w' + i + '-val').textContent = raw[idx] + '%';
    });
    const badge = document.getElementById('weight-total-badge');
    badge.textContent = 'Total: ' + sum + '%' + (sum !== 100 && sum > 0 ? ' (dinormalisasi)' : '');
    badge.className = 'px-3 py-1 rounded-full text-xs font-bold ' + (sum === 100 ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800');
    renderSAW();
}

function renderSAW() {
    if (!rawSuppliers.length) {
        document.getElementById('spk-table-body').innerHTML = '<tr><td colspan="7" class="py-8 text-center text-gray-400">Belum ada data pemasok dengan produk.</td></tr>';
        return;
    }

    const rawW = [1, 2, 3, 4].map(i => Number(document.getElementById('w' + i).value));
    const sumW = rawW.reduce((a, b) => a + b, 0) || 1;
    const weights = rawW.map(w => w / sumW);

    const maxC1 = Math.max(...rawSuppliers.map(s => Number(s.c1_kualitas) || 0)) || 1;
    const positivePrices = rawSuppliers.map(s => Number(s.c2_harga_per_kg) || 0).filter(p => p > 0);
    const minC2 = positivePrices.length ? Math.min(...positivePrices) : 1;
    const maxC3 = Math.max(...rawSuppliers.map(s => Number(s.c3_kapasitas_kg) || 0)) || 1;
    const maxC4 = Math.max(...rawSuppliers.map(s => Number(s.c4_ketepatan_persen) || 0)) || 1;

    const scored = rawSuppliers.map(s => {
        const c1 = Number(s.c1_kualitas) || 0;
        const c2 = Number(s.c2_harga_per_kg) || 0;
        const c3 = Number(s.c3_kapasitas_kg) || 0;
        const c4 = Number(s.c4_ketepatan_persen ?? 0);

        const r1 = c1 / maxC1;
        const r2 = c2 > 0 ? (minC2 / c2) : 0;
        const r3 = c3 / maxC3;
        const r4 = c4 / maxC4;

        const score = (r1 * weights[0]) + (r2 * weights[1]) + (r3 * weights[2]) + (r4 * weights[3]);
        return { ...s, c4Display: s.c4_ketepatan_persen, r1, r2, r3, r4, score };
    }).sort((a, b) => b.score - a.score);

    // Top 3 podium
    const podiumEl = document.getElementById('spk-podium');
    podiumEl.innerHTML = scored.slice(0, 3).map((s, idx) => {
        const medal = idx === 0 ? 'bg-amber-400 text-brand-950' : (idx === 1 ? 'bg-gray-200 text-gray-800' : 'bg-amber-700 text-white');
        return `
            <div class="bg-white rounded-2xl p-5 border ${idx === 0 ? 'border-emerald-400 ring-2 ring-emerald-100' : 'border-gray-100'} shadow-sm space-y-2">
                <div class="flex items-center justify-between">
                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-extrabold ${medal}">Peringkat #${idx + 1}</span>
                    <span class="font-mono font-black text-lg text-brand-900">${s.score.toFixed(4)}</span>
                </div>
                <h4 class="font-extrabold text-brand-900 text-base">${esc(s.nama)}</h4>
                <p class="text-xs text-gray-500">${esc(s.wilayah || '-')}</p>
                <div class="pt-2 border-t border-gray-100 grid grid-cols-2 gap-1 text-[11px] text-gray-600">
                    <span>Kualitas: <strong>${Number(s.c1_kualitas).toFixed(2)}</strong></span>
                    <span>Harga: <strong>Rp ${Math.round(s.c2_harga_per_kg).toLocaleString('id-ID')}</strong></span>
                    <span>Stok: <strong>${Number(s.c3_kapasitas_kg).toLocaleString('id-ID')} kg</strong></span>
                    <span>Ketepatan: <strong>${s.c4Display !== null ? s.c4Display + '%' : 'Belum ada order'}</strong></span>
                </div>
            </div>
        `;
    }).join('');

    // Ranking table
    document.getElementById('spk-table-body').innerHTML = scored.map((s, idx) => `
        <tr class="hover:bg-emerald-50/40">
            <td class="py-3 px-3 font-extrabold text-brand-900">#${idx + 1}</td>
            <td class="py-3 px-3">
                <div class="font-bold text-gray-900">${esc(s.nama)}</div>
                <div class="text-[11px] text-gray-500">${esc(s.wilayah || '-')}</div>
            </td>
            <td class="py-3 px-3 text-right font-mono">${Number(s.c1_kualitas).toFixed(2)}</td>
            <td class="py-3 px-3 text-right font-mono">Rp ${Math.round(s.c2_harga_per_kg).toLocaleString('id-ID')}</td>
            <td class="py-3 px-3 text-right font-mono">${Number(s.c3_kapasitas_kg).toLocaleString('id-ID')} kg</td>
            <td class="py-3 px-3 text-right font-mono">${s.c4Display !== null ? s.c4Display + '%' : '-'}</td>
            <td class="py-3 px-3 text-right font-mono font-extrabold text-emerald-700">${s.score.toFixed(4)}</td>
        </tr>
    `).join('');

    // Normalized matrix
    document.getElementById('spk-norm-body').innerHTML = scored.map(s => `
        <tr class="hover:bg-gray-50">
            <td class="py-2.5 px-3 font-sans font-bold text-gray-800">${esc(s.nama)}</td>
            <td class="py-2.5 px-3 text-right">${s.r1.toFixed(3)}</td>
            <td class="py-2.5 px-3 text-right">${s.r2.toFixed(3)}</td>
            <td class="py-2.5 px-3 text-right">${s.r3.toFixed(3)}</td>
            <td class="py-2.5 px-3 text-right">${s.r4.toFixed(3)}</td>
            <td class="py-2.5 px-3 text-right font-bold text-brand-900">${s.score.toFixed(4)}</td>
        </tr>
    `).join('');

    // Chart
    const ctx = document.getElementById('chartSpk');
    if (spkChart) spkChart.destroy();
    spkChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: scored.map(s => s.nama),
            datasets: [{
                label: 'Skor SAW',
                data: scored.map(s => Number(s.score.toFixed(4))),
                backgroundColor: scored.map((_, i) => i === 0 ? '#16a34a' : '#1B4332'),
                borderRadius: 6,
            }]
        },
        options: {
            indexAxis: 'y',
            plugins: { legend: { display: false } },
            scales: { x: { min: 0, max: 1 } }
        }
    });
}

fetch('{{ route('data.pemasok') }}', { credentials: 'same-origin' })
    .then(r => r.json())
    .then(res => {
        rawSuppliers = res.data || [];
        renderSAW();
    })
    .catch(() => {
        document.getElementById('spk-table-body').innerHTML = '<tr><td colspan="7" class="py-8 text-center text-red-500">Gagal memuat data pemasok.</td></tr>';
    });
</script>
@endpush
