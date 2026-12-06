<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TEMBAKU - Analisis BA & Proyeksi</title>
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
            <a class="nav-link" href="/spk">SPK Pemasok</a>
            <a class="nav-link active fw-semibold" href="/analytics">Analisis BA</a>
        </div>
    </div>
</nav>

<div class="container pb-5">
    <div class="mb-4">
        <h3 class="mb-1">Business Analytics (BA) — Tren & Proyeksi (Moving Average)</h3>
        <p class="text-muted mb-0">Analisis pertumbuhan bulanan dan estimasi periode berikutnya berdasarkan transaksi valid.</p>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Proyeksi Omzet Periode Berikutnya (MA-3)</div>
                    <div class="fs-4 fw-bold text-success mt-1">Rp {{ number_format($forecastRevenue, 0, ',', '.') }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Proyeksi Volume Periode Berikutnya (MA-3)</div>
                    <div class="fs-4 fw-bold text-primary mt-1">{{ number_format($forecastVolume, 0, ',', '.') }} kg</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Pemasok Omzet Tertinggi</div>
                    <div class="fs-5 fw-bold mt-1">{{ $topSeller->seller_name ?? '-' }}</div>
                    <div class="small text-muted">
                        {{ isset($topSeller->omzet) ? 'Rp ' . number_format((float) $topSeller->omzet, 0, ',', '.') : '' }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle mb-0">
                <thead class="table-success">
                    <tr>
                        <th>Periode</th>
                        <th class="text-end">Jumlah Pesanan</th>
                        <th class="text-end">Volume (kg)</th>
                        <th class="text-end">Omzet</th>
                        <th class="text-end">Pertumbuhan Omzet (MoM)</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($series as $item)
                        <tr>
                            <td class="fw-semibold">{{ $item['period'] }}</td>
                            <td class="text-end">{{ $item['orders'] }}</td>
                            <td class="text-end">{{ number_format($item['volume_kg'], 0, ',', '.') }} kg</td>
                            <td class="text-end">Rp {{ number_format($item['revenue'], 0, ',', '.') }}</td>
                            <td class="text-end">
                                @if ($item['growth_pct'] === null)
                                    <span class="text-muted">-</span>
                                @elseif ($item['growth_pct'] >= 0)
                                    <span class="text-success fw-semibold">+{{ $item['growth_pct'] }}%</span>
                                @else
                                    <span class="text-danger fw-semibold">{{ $item['growth_pct'] }}%</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">Belum ada data transaksi valid untuk dianalisis.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>
