<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TEMBAKU - SPK Pemeringkatan Pemasok (SAW)</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-success mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/products">TEMBAKU</a>
        <div class="navbar-nav gap-2">
            <a class="nav-link" href="/products">Produk</a>
            <a class="nav-link" href="/orders">Pesanan</a>
            <a class="nav-link" href="/dashboard">Dashboard BI</a>
            <a class="nav-link active fw-semibold" href="/spk">SPK Pemasok</a>
            <a class="nav-link" href="/analytics">Analisis BA</a>
        </div>
    </div>
</nav>

<div class="container pb-5">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <div>
            <h3 class="mb-1">SPK Pemeringkatan Pemasok (Metode SAW)</h3>
            <p class="text-muted mb-0">Evaluasi pemasok berbasis data produk, stok, harga, dan riwayat transaksi di database.</p>
        </div>
        <a href="/data/spk-suppliers" target="_blank" class="btn btn-outline-success btn-sm">JSON API Pemasok</a>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="/spk" class="row g-3 align-items-end">
                <div class="col-md-2">
                    <label class="form-label small fw-semibold">C1: Kualitas Grade (Benefit)</label>
                    <input type="number" step="1" min="0" name="c1" class="form-control" value="{{ $rawWeights['c1'] }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold">C2: Harga/kg (Cost)</label>
                    <input type="number" step="1" min="0" name="c2" class="form-control" value="{{ $rawWeights['c2'] }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold">C3: Kapasitas Stok (Benefit)</label>
                    <input type="number" step="1" min="0" name="c3" class="form-control" value="{{ $rawWeights['c3'] }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold">C4: Ketepatan Pesanan (Benefit)</label>
                    <input type="number" step="1" min="0" name="c4" class="form-control" value="{{ $rawWeights['c4'] }}">
                </div>
                <div class="col-md-4 d-flex gap-2">
                    <button type="submit" class="btn btn-success">Hitung Peringkat SAW</button>
                    <a href="/spk?reset=1" class="btn btn-outline-secondary">Reset Default</a>
                </div>
            </form>
            <div class="small text-muted mt-2">
                Bobot ternormalisasi:
                W1 = {{ number_format($weights['c1'], 2) }},
                W2 = {{ number_format($weights['c2'], 2) }},
                W3 = {{ number_format($weights['c3'], 2) }},
                W4 = {{ number_format($weights['c4'], 2) }}
                (Total input: {{ $totalRaw }})
            </div>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle mb-0">
                <thead class="table-success">
                    <tr>
                        <th>Peringkat</th>
                        <th>Pemasok</th>
                        <th>Komoditas</th>
                        <th class="text-end">Skor Grade (C1)</th>
                        <th class="text-end">Rata-rata Harga (C2)</th>
                        <th class="text-end">Stok (kg) (C3)</th>
                        <th class="text-end">Ketepatan (C4)</th>
                        <th class="text-end">Normalisasi (R1–R4)</th>
                        <th class="text-end">Skor SAW (V)</th>
                        <th>Rekomendasi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($rankedSuppliers as $row)
                        <tr>
                            <td class="fw-bold">#{{ $row['rank'] }}</td>
                            <td>
                                <div class="fw-semibold">{{ $row['seller_name'] }}</div>
                                <span class="badge bg-secondary text-uppercase">{{ $row['seller_role'] }}</span>
                            </td>
                            <td class="small">{{ $row['product_list'] }}</td>
                            <td class="text-end">{{ number_format($row['c1_grade'], 2) }}</td>
                            <td class="text-end">Rp {{ number_format($row['c2_price'], 0, ',', '.') }}</td>
                            <td class="text-end">{{ number_format($row['c3_stock'], 0, ',', '.') }}</td>
                            <td class="text-end">{{ $row['c4_reliability'] }}%</td>
                            <td class="text-end small text-muted">
                                R1: {{ $row['r1'] }}<br>
                                R2: {{ $row['r2'] }}<br>
                                R3: {{ $row['r3'] }}<br>
                                R4: {{ $row['r4'] }}
                            </td>
                            <td class="text-end fw-bold text-success">{{ number_format($row['score'], 4) }}</td>
                            <td>
                                <span class="badge {{ $row['rank'] === 1 ? 'bg-success' : 'bg-info text-dark' }}">
                                    {{ $row['recommendation'] }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="text-center py-4 text-muted">Belum ada data produk/pemasok untuk dihitung.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>