@extends('layouts.app')
@section('title', 'SPK Pemilihan Pemasok')
@section('content')
<h4 class="mb-1">SPK Pemilihan Pemasok (Metode SAW)</h4>
<p class="text-muted">Rekomendasi pemasok tembakau berdasarkan 4 kriteria. Data diambil dari database TEMBAKU.</p>

@if ($error)
    <div class="alert alert-warning">{{ $error }}</div>
@endif

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <h6>Kriteria dan bobot (%)</h6>
        <form method="GET" action="{{ route('spk.index') }}" class="row g-2 align-items-end">
            @foreach ($kriteria as $k => $cfg)
                <div class="col-6 col-md-2">
                    <label class="form-label small mb-0">{{ $cfg['nama'] }}</label>
                    <div class="small text-muted">{{ $cfg['jenis'] }}</div>
                    <input type="number" step="0.01" min="0" max="100" name="{{ $k }}" value="{{ $form[$k] }}" class="form-control form-control-sm" required>
                </div>
            @endforeach
            <div class="col-6 col-md-2">
                <button class="btn btn-success btn-sm w-100">Hitung</button>
            </div>
            <div class="col-6 col-md-2">
                <a href="{{ route('spk.index') }}" class="btn btn-outline-secondary btn-sm w-100">Reset bobot</a>
            </div>
        </form>
        <div class="form-text mt-2">Total bobot harus 100%. Bobot awal: 35 / 30 / 20 / 15 (sesuai prototipe Excel).</div>
    </div>
</div>

@if ($hasil->isEmpty())
    <div class="alert alert-info">Belum ada data pemasok.</div>
@else
    @php $teratas = $hasil->first(); @endphp
    <div class="alert alert-success d-flex justify-content-between align-items-center">
        <div><b>Rekomendasi utama:</b> {{ $teratas['pemasok']['nama'] }} ({{ $teratas['pemasok']['wilayah'] }})</div>
        <div class="fs-5 fw-bold">V = {{ number_format($teratas['skor'], 4, ',', '.') }}</div>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h6>Peringkat</h6>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-success">
                        <tr>
                            <th>Peringkat</th><th>Pemasok</th><th>Wilayah</th>
                            <th class="text-end">Skor (V)</th><th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                    @foreach ($hasil as $row)
                        <tr>
                            <td>{{ $row['peringkat'] }}</td>
                            <td>{{ $row['pemasok']['nama'] }}</td>
                            <td class="small">{{ $row['pemasok']['wilayah'] }}</td>
                            <td class="text-end">{{ number_format($row['skor'], 4, ',', '.') }}</td>
                            <td>
                                @php $cls = $row['peringkat'] === 1 ? 'success' : ($row['peringkat'] <= 3 ? 'primary' : 'secondary'); @endphp
                                <span class="badge bg-{{ $cls }}">{{ $row['status'] }}</span>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h6>Data awal pemasok</h6>
            <div class="table-responsive">
                <table class="table table-sm align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Pemasok</th>
                            @foreach ($kriteria as $cfg)<th class="text-end">{{ $cfg['nama'] }}</th>@endforeach
                        </tr>
                    </thead>
                    <tbody>
                    @foreach ($hasil as $row)
                        <tr>
                            <td>{{ $row['pemasok']['nama'] }}</td>
                            @foreach ($kriteria as $cfg)
                                @php $v = $row['pemasok'][$cfg['key']] ?? null; @endphp
                                <td class="text-end">{{ $v === null ? '-' : number_format($v, $cfg['key'] === 'c1_kualitas' ? 2 : 0, ',', '.') }}</td>
                            @endforeach
                        </tr>
                    @endforeach
                    <tr class="table-light fw-bold">
                        <td>Nilai acuan (MAX benefit / MIN cost)</td>
                        @foreach ($kriteria as $k => $cfg)
                            <td class="text-end">{{ number_format($maxMin[$k] ?? 0, $cfg['key'] === 'c1_kualitas' ? 2 : 0, ',', '.') }}</td>
                        @endforeach
                    </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h6>Matriks normalisasi (R)</h6>
            <div class="table-responsive">
                <table class="table table-sm align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Pemasok</th>
                            @foreach ($kriteria as $k => $cfg)<th class="text-end">{{ strtoupper($k) }} ({{ $bobot[$k] }}%)</th>@endforeach
                        </tr>
                    </thead>
                    <tbody>
                    @foreach ($hasil as $row)
                        <tr>
                            <td>{{ $row['pemasok']['nama'] }}</td>
                            @foreach ($kriteria as $k => $cfg)<td class="text-end">{{ number_format($row['norm'][$k], 4, ',', '.') }}</td>@endforeach
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            <div class="form-text mt-2">
                Benefit: r = nilai / MAX. Cost: r = MIN / nilai. Skor V = jumlah (r x bobot).
                Kualitas: skor rata-rata grade produk (A=5, B=3, C=1). Ketepatan: persentase pesanan selesai dari pesanan yang tidak dibatalkan
                (pendekatan sementara; pemasok tanpa pesanan dihitung 0).
            </div>
        </div>
    </div>
@endif
@endsection
