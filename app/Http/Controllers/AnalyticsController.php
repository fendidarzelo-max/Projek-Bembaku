<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AnalyticsController extends Controller
{
    private const TABLE = 'harga_tembakau_jatim';

    private const MADURA_KABUPATEN = [
        'Kabupaten Bangkalan',
        'Kabupaten Sampang',
        'Kabupaten Pamekasan',
        'Kabupaten Sumenep',
    ];

    public function index(Request $request)
    {
        abort_if(auth()->user()?->role === 'petani', 403, 'Fitur Analisis BA tidak tersedia untuk peran Petani.');

        $selectedVarietas = trim((string) $request->query('varietas', ''));
        $selectedKabupaten = trim((string) $request->query('kabupaten', ''));

        if (! Schema::hasTable(self::TABLE)) {
            return view('analytics.index', $this->emptyViewData($selectedVarietas, $selectedKabupaten));
        }

        $allRows = DB::table(self::TABLE)
            ->select([
                'id',
                'tahun',
                'periode',
                'provinsi',
                'kode_kab_kota',
                'kabupaten_kota',
                'varietas_tembakau',
                'harga_rp_kg',
            ])
            ->orderBy('kode_kab_kota')
            ->orderBy('varietas_tembakau')
            ->get();

        if ($allRows->isEmpty()) {
            return view('analytics.index', $this->emptyViewData($selectedVarietas, $selectedKabupaten));
        }

        $varietasList = $allRows->pluck('varietas_tembakau')->unique()->sort()->values()->all();
        $kabupatenList = $allRows->unique('kabupaten_kota')->sortBy('kode_kab_kota')->pluck('kabupaten_kota')->values()->all();

        if ($selectedVarietas !== '' && ! in_array($selectedVarietas, $varietasList, true)) {
            $selectedVarietas = '';
        }
        if ($selectedKabupaten !== '' && ! in_array($selectedKabupaten, $kabupatenList, true)) {
            $selectedKabupaten = '';
        }

        // Daftar periode unik
        $availablePeriods = $allRows->pluck('periode')->unique()->sort()->values()->all();
        $activePeriod = end($availablePeriods) ?: '2026-S1';

        // Ringkasan per varietas (seluruh Provinsi Jawa Timur)
        $varietasSummary = [];
        $varietasBenchmarkMap = [];

        foreach ($varietasList as $varietas) {
            $rows = $allRows->where('varietas_tembakau', $varietas)->values();
            $prices = $rows->pluck('harga_rp_kg')->map(fn ($v) => (int) $v)->all();

            $avgHarga = count($prices) > 0 ? round(array_sum($prices) / count($prices), 0) : 0;
            $minHarga = count($prices) > 0 ? min($prices) : 0;
            $maxHarga = count($prices) > 0 ? max($prices) : 0;
            $disparitas = $maxHarga - $minHarga;
            $disparitasPct = $minHarga > 0 ? round(($disparitas / $minHarga) * 100, 1) : 0.0;
            $modeHarga = $this->calculateMode($prices);

            $maxRegions = $rows->where('harga_rp_kg', $maxHarga)->pluck('kabupaten_kota')->unique()->values()->all();
            $minRegions = $rows->where('harga_rp_kg', $minHarga)->pluck('kabupaten_kota')->unique()->values()->all();

            $summaryItem = [
                'varietas' => $varietas,
                'avg_harga' => (int) $avgHarga,
                'mode_harga' => (int) $modeHarga,
                'min_harga' => (int) $minHarga,
                'max_harga' => (int) $maxHarga,
                'disparitas' => (int) $disparitas,
                'disparitas_pct' => $disparitasPct,
                'kab_tertinggi' => $maxRegions,
                'kab_terendah' => $minRegions,
                'jumlah_wilayah' => $rows->pluck('kabupaten_kota')->unique()->count(),
            ];

            $varietasSummary[] = $summaryItem;
            $varietasBenchmarkMap[$varietas] = $summaryItem;
        }

        // Data terfilter untuk tabel interaktif & KPI kontekstual
        $filteredCollection = $allRows
            ->when($selectedVarietas !== '', fn ($c) => $c->where('varietas_tembakau', $selectedVarietas))
            ->when($selectedKabupaten !== '', fn ($c) => $c->where('kabupaten_kota', $selectedKabupaten))
            ->values();

        // Pilar 1: KPI Deskriptif (berdasarkan cakupan aktif / terfilter)
        $kpiSource = $filteredCollection->isNotEmpty() ? $filteredCollection : $allRows;
        $kpiAvgPrice = (int) round((float) $kpiSource->avg('harga_rp_kg'), 0);
        $highestRow = $kpiSource->sortByDesc('harga_rp_kg')->first();
        $lowestRow = $kpiSource->sortBy('harga_rp_kg')->first();

        $kpi = [
            'avg_price' => $kpiAvgPrice,
            'highest_price' => (int) ($highestRow->harga_rp_kg ?? 0),
            'highest_varietas' => $highestRow->varietas_tembakau ?? '-',
            'highest_kabupaten' => $highestRow->kabupaten_kota ?? '-',
            'lowest_price' => (int) ($lowestRow->harga_rp_kg ?? 0),
            'lowest_varietas' => $lowestRow->varietas_tembakau ?? '-',
            'lowest_kabupaten' => $lowestRow->kabupaten_kota ?? '-',
            'total_kabupaten' => $allRows->pluck('kabupaten_kota')->unique()->count(),
            'total_varietas' => count($varietasList),
            'total_rows' => $allRows->count(),
            'filtered_rows' => $filteredCollection->count(),
            'active_period' => $activePeriod,
            'is_filtered' => $selectedVarietas !== '' || $selectedKabupaten !== '',
        ];

        // Baris tabel terfilter dengan pembanding rata-rata & status terhadap standar provinsi
        $filteredRows = $filteredCollection->map(function ($row) use ($varietasBenchmarkMap) {
            $bench = $varietasBenchmarkMap[$row->varietas_tembakau] ?? null;
            $avgVar = (int) ($bench['avg_harga'] ?? $row->harga_rp_kg);
            $modeVar = (int) ($bench['mode_harga'] ?? $row->harga_rp_kg);
            $harga = (int) $row->harga_rp_kg;
            $selisihAvg = $harga - $avgVar;
            $selisihPct = $avgVar > 0 ? round(($selisihAvg / $avgVar) * 100, 1) : 0.0;

            if ($harga > $modeVar) {
                $status = 'Di Atas Standar';
            } elseif ($harga < $modeVar) {
                $status = 'Di Bawah Standar';
            } else {
                $status = 'Standar Provinsi';
            }

            return [
                'kode_kab_kota' => (int) $row->kode_kab_kota,
                'kabupaten_kota' => $row->kabupaten_kota,
                'varietas_tembakau' => $row->varietas_tembakau,
                'periode' => $row->periode,
                'harga_rp_kg' => $harga,
                'avg_varietas_jatim' => $avgVar,
                'selisih_avg' => $selisihAvg,
                'selisih_pct' => $selisihPct,
                'status_harga' => $status,
                'is_madura' => in_array($row->kabupaten_kota, self::MADURA_KABUPATEN, true),
            ];
        })->all();

        // Pilar 2: Analitik Diagnostik — Deteksi Wilayah Anomali (berbeda dari harga standar/modus provinsi)
        $anomalyGroups = [];
        foreach ($allRows as $row) {
            $bench = $varietasBenchmarkMap[$row->varietas_tembakau] ?? null;
            if (! $bench) {
                continue;
            }
            $modeHarga = $bench['mode_harga'];
            $harga = (int) $row->harga_rp_kg;

            if ($harga !== $modeHarga) {
                $diffRp = $harga - $modeHarga;
                $diffPct = $modeHarga > 0 ? round(($diffRp / $modeHarga) * 100, 1) : 0.0;
                $kab = $row->kabupaten_kota;

                if (! isset($anomalyGroups[$kab])) {
                    $anomalyGroups[$kab] = [
                        'kabupaten_kota' => $kab,
                        'kode_kab_kota' => (int) $row->kode_kab_kota,
                        'is_madura' => in_array($kab, self::MADURA_KABUPATEN, true),
                        'items' => [],
                        'max_abs_pct' => 0.0,
                        'direction' => 'campuran',
                    ];
                }

                $anomalyGroups[$kab]['items'][] = [
                    'varietas' => $row->varietas_tembakau,
                    'harga_rp_kg' => $harga,
                    'standar_rp_kg' => $modeHarga,
                    'diff_rp' => $diffRp,
                    'diff_pct' => $diffPct,
                ];

                if (abs($diffPct) > $anomalyGroups[$kab]['max_abs_pct']) {
                    $anomalyGroups[$kab]['max_abs_pct'] = abs($diffPct);
                }
            }
        }

        foreach ($anomalyGroups as &$group) {
            $positives = count(array_filter($group['items'], fn ($i) => $i['diff_rp'] > 0));
            $negatives = count(array_filter($group['items'], fn ($i) => $i['diff_rp'] < 0));
            if ($positives > 0 && $negatives === 0) {
                $group['direction'] = 'premium';
            } elseif ($negatives > 0 && $positives === 0) {
                $group['direction'] = 'diskon';
            } else {
                $group['direction'] = 'campuran';
            }
        }
        unset($group);

        usort($anomalyGroups, fn ($a, $b) => $b['max_abs_pct'] <=> $a['max_abs_pct']);
        $anomalyRegions = array_values($anomalyGroups);

        // Pilar 2: Perbandingan Khusus Klaster Madura vs Rata-Rata Provinsi Jawa Timur
        $maduraRows = $allRows->whereIn('kabupaten_kota', self::MADURA_KABUPATEN)->values();

        $maduraVsJatim = [];
        foreach ($varietasList as $varietas) {
            $avgMadura = (int) round((float) $maduraRows->where('varietas_tembakau', $varietas)->avg('harga_rp_kg'), 0);
            $avgJatim = (int) ($varietasBenchmarkMap[$varietas]['avg_harga'] ?? 0);
            $diffRp = $avgMadura - $avgJatim;
            $diffPct = $avgJatim > 0 ? round(($diffRp / $avgJatim) * 100, 1) : 0.0;

            $maduraVsJatim[] = [
                'varietas' => $varietas,
                'avg_madura' => $avgMadura,
                'avg_jatim' => $avgJatim,
                'diff_rp' => $diffRp,
                'diff_pct' => $diffPct,
            ];
        }

        $maduraDistricts = [];
        foreach (self::MADURA_KABUPATEN as $kab) {
            $rows = $maduraRows->where('kabupaten_kota', $kab)->values();
            if ($rows->isEmpty()) {
                continue;
            }
            $pricesByVar = $rows->pluck('harga_rp_kg', 'varietas_tembakau')->map(fn ($v) => (int) $v)->all();
            $avgKab = (int) round((float) $rows->avg('harga_rp_kg'), 0);
            $avgJatimAll = (int) round((float) $allRows->avg('harga_rp_kg'), 0);
            $maduraDistricts[] = [
                'kabupaten_kota' => $kab,
                'avg_harga' => $avgKab,
                'diff_vs_jatim' => $avgKab - $avgJatimAll,
                'harga_tembakau_madura' => $pricesByVar['Tembakau Madura'] ?? 0,
                'varietas' => $pricesByVar,
            ];
        }

        $maduraCluster = [
            'avg_madura_all' => (int) round((float) $maduraRows->avg('harga_rp_kg'), 0),
            'avg_jatim_all' => (int) round((float) $allRows->avg('harga_rp_kg'), 0),
            'per_varietas' => $maduraVsJatim,
            'districts' => $maduraDistricts,
        ];

        // Pilar 3: Analitik Prediktif (Dinamis & Aman dari Division by Zero / NaN)
        $periodQuery = DB::table(self::TABLE)
            ->select(
                'periode',
                DB::raw('ROUND(AVG(harga_rp_kg), 0) as avg_harga'),
                DB::raw('MIN(harga_rp_kg) as min_harga'),
                DB::raw('MAX(harga_rp_kg) as max_harga'),
                DB::raw('COUNT(*) as total_rows')
            );

        if ($selectedVarietas !== '') {
            $periodQuery->where('varietas_tembakau', $selectedVarietas);
        }
        if ($selectedKabupaten !== '') {
            $periodQuery->where('kabupaten_kota', $selectedKabupaten);
        }

        $periodRows = $periodQuery
            ->groupBy('periode')
            ->orderBy('periode')
            ->get();

        $periodSeries = $periodRows->map(fn ($r) => [
            'periode' => $r->periode,
            'avg_harga' => (float) $r->avg_harga,
            'min_harga' => (int) $r->min_harga,
            'max_harga' => (int) $r->max_harga,
            'total_rows' => (int) $r->total_rows,
        ])->all();

        $periodCount = count($periodSeries);
        $isPredictiveReady = $periodCount >= 3;

        $predictive = [
            'is_ready' => $isPredictiveReady,
            'periods_available' => $periodCount,
            'periods_required' => 3,
            'available_periods' => array_column($periodSeries, 'periode'),
            'series' => $periodSeries,
            'ma3_forecast' => null,
            'ma3_mape' => null,
            'lr_forecast' => null,
            'lr_slope' => null,
            'lr_mape' => null,
            'trend_label' => 'Menunggu Data Historis',
        ];

        if ($isPredictiveReady) {
            $avgValues = array_column($periodSeries, 'avg_harga');
            $maResult = $this->calculateMovingAverage($avgValues, 3);
            $lrResult = $this->calculateLinearRegression($avgValues);

            $predictive['ma3_forecast'] = $maResult['forecast'];
            $predictive['ma3_mape'] = $this->calculateMape($maResult['actuals'], $maResult['predicted']);
            $predictive['lr_forecast'] = $lrResult['forecast'];
            $predictive['lr_slope'] = $lrResult['slope'];
            $predictive['lr_mape'] = $this->calculateMape($avgValues, $lrResult['fitted']);

            if ($lrResult['slope'] !== null) {
                $predictive['trend_label'] = $lrResult['slope'] > 0
                    ? 'Tren Naik'
                    : ($lrResult['slope'] < 0 ? 'Tren Turun' : 'Stabil');
            }
        }

        // Pilar 4: Analitik Preskriptif (Rekomendasi Solusi Bisnis berbasis data nyata)
        $prescriptive = $this->buildPrescriptiveRecommendations($varietasSummary, $anomalyRegions, $maduraCluster);

        return view('analytics.index', compact(
            'varietasList',
            'kabupatenList',
            'selectedVarietas',
            'selectedKabupaten',
            'kpi',
            'varietasSummary',
            'filteredRows',
            'anomalyRegions',
            'maduraCluster',
            'predictive',
            'prescriptive'
        ));
    }

    /**
     * Menghitung Moving Average (default window 3 periode) secara aman.
     *
     * @param  array<int, float>  $values
     * @return array{forecast: ?float, actuals: array<int, float>, predicted: array<int, float>}
     */
    private function calculateMovingAverage(array $values, int $window = 3): array
    {
        $n = count($values);
        if ($n < $window || $window <= 0) {
            return ['forecast' => null, 'actuals' => [], 'predicted' => []];
        }

        $actuals = [];
        $predicted = [];
        for ($i = $window; $i < $n; $i++) {
            $slice = array_slice($values, $i - $window, $window);
            $actuals[] = $values[$i];
            $predicted[] = array_sum($slice) / $window;
        }

        $lastSlice = array_slice($values, -$window);
        $forecast = round(array_sum($lastSlice) / $window, 0);

        return [
            'forecast' => $forecast,
            'actuals' => $actuals,
            'predicted' => $predicted,
        ];
    }

    /**
     * Menghitung Regresi Linear sederhana y = a + b*x secara aman dari division by zero.
     *
     * @param  array<int, float>  $values
     * @return array{slope: ?float, intercept: ?float, forecast: ?float, fitted: array<int, float>}
     */
    private function calculateLinearRegression(array $values): array
    {
        $n = count($values);
        if ($n < 2) {
            return ['slope' => null, 'intercept' => null, 'forecast' => null, 'fitted' => []];
        }

        $sumX = 0.0;
        $sumY = 0.0;
        $sumXY = 0.0;
        $sumX2 = 0.0;

        for ($i = 0; $i < $n; $i++) {
            $x = (float) ($i + 1);
            $y = (float) $values[$i];
            $sumX += $x;
            $sumY += $y;
            $sumXY += $x * $y;
            $sumX2 += $x * $x;
        }

        $denominator = ($n * $sumX2) - ($sumX * $sumX);
        if (abs($denominator) < 1e-9) {
            return ['slope' => 0.0, 'intercept' => round($sumY / $n, 2), 'forecast' => round($sumY / $n, 0), 'fitted' => array_fill(0, $n, $sumY / $n)];
        }

        $slope = (($n * $sumXY) - ($sumX * $sumY)) / $denominator;
        $intercept = ($sumY - ($slope * $sumX)) / $n;

        $fitted = [];
        for ($i = 0; $i < $n; $i++) {
            $fitted[] = $intercept + ($slope * ($i + 1));
        }

        $nextX = (float) ($n + 1);
        $forecast = max(0.0, round($intercept + ($slope * $nextX), 0));

        return [
            'slope' => round($slope, 2),
            'intercept' => round($intercept, 2),
            'forecast' => $forecast,
            'fitted' => $fitted,
        ];
    }

    /**
     * Menghitung Mean Absolute Percentage Error (MAPE) tanpa risiko division by zero / NaN.
     *
     * @param  array<int, float>  $actuals
     * @param  array<int, float>  $predicted
     */
    private function calculateMape(array $actuals, array $predicted): ?float
    {
        $count = min(count($actuals), count($predicted));
        if ($count === 0) {
            return null;
        }

        $sumPctError = 0.0;
        $validPoints = 0;

        for ($i = 0; $i < $count; $i++) {
            $actual = (float) $actuals[$i];
            if ($actual <= 0.0) {
                continue;
            }
            $sumPctError += abs(($actual - (float) $predicted[$i]) / $actual) * 100.0;
            $validPoints++;
        }

        if ($validPoints === 0) {
            return null;
        }

        return round($sumPctError / $validPoints, 2);
    }

    /**
     * Menghitung nilai modus (harga standar paling banyak muncul di provinsi).
     *
     * @param  array<int, int>  $values
     */
    private function calculateMode(array $values): int
    {
        if (empty($values)) {
            return 0;
        }

        $counts = array_count_values($values);
        arsort($counts);

        return (int) array_key_first($counts);
    }

    /**
     * Menyusun rekomendasi bisnis preskriptif secara otomatis dari statistik tabel resmi.
     *
     * @param  array<int, array<string, mixed>>  $varietasSummary
     * @param  array<int, array<string, mixed>>  $anomalyRegions
     * @param  array<string, mixed>  $maduraCluster
     * @return array<string, mixed>
     */
    private function buildPrescriptiveRecommendations(array $varietasSummary, array $anomalyRegions, array $maduraCluster): array
    {
        $priceBenchmarks = [];
        $premiumTargets = [];

        foreach ($varietasSummary as $item) {
            $priceBenchmarks[] = [
                'varietas' => $item['varietas'],
                'batas_bawah_wajar' => $item['mode_harga'],
                'rata_rata_provinsi' => $item['avg_harga'],
                'potensi_premium' => $item['max_harga'],
                'target_wilayah' => implode(', ', array_slice($item['kab_tertinggi'], 0, 2)),
            ];

            if ($item['max_harga'] > $item['mode_harga'] && ! empty($item['kab_tertinggi'])) {
                $selisih = $item['max_harga'] - $item['mode_harga'];
                $pct = $item['mode_harga'] > 0 ? round(($selisih / $item['mode_harga']) * 100, 1) : 0.0;
                $premiumTargets[] = [
                    'varietas' => $item['varietas'],
                    'wilayah' => $item['kab_tertinggi'][0],
                    'harga_premium' => $item['max_harga'],
                    'selisih_rp' => $selisih,
                    'selisih_pct' => $pct,
                ];
            }
        }

        usort($premiumTargets, fn ($a, $b) => $b['selisih_pct'] <=> $a['selisih_pct']);

        $lowPriceRegions = array_values(array_filter(
            $anomalyRegions,
            fn ($region) => $region['direction'] === 'diskon'
        ));

        $maduraHighlight = collect($maduraCluster['per_varietas'] ?? [])
            ->firstWhere('varietas', 'Tembakau Madura');

        return [
            'benchmarks' => $priceBenchmarks,
            'premium_targets' => $premiumTargets,
            'low_price_regions' => $lowPriceRegions,
            'madura_highlight' => $maduraHighlight,
        ];
    }

    private function emptyViewData(string $selectedVarietas, string $selectedKabupaten): array
    {
        return [
            'varietasList' => [],
            'kabupatenList' => [],
            'selectedVarietas' => $selectedVarietas,
            'selectedKabupaten' => $selectedKabupaten,
            'kpi' => [
                'avg_price' => 0,
                'highest_price' => 0,
                'highest_varietas' => '-',
                'highest_kabupaten' => '-',
                'lowest_price' => 0,
                'lowest_varietas' => '-',
                'lowest_kabupaten' => '-',
                'total_kabupaten' => 0,
                'total_varietas' => 0,
                'total_rows' => 0,
                'filtered_rows' => 0,
                'active_period' => '-',
                'is_filtered' => false,
            ],
            'varietasSummary' => [],
            'filteredRows' => [],
            'anomalyRegions' => [],
            'maduraCluster' => [
                'avg_madura_all' => 0,
                'avg_jatim_all' => 0,
                'per_varietas' => [],
                'districts' => [],
            ],
            'predictive' => [
                'is_ready' => false,
                'periods_available' => 0,
                'periods_required' => 3,
                'available_periods' => [],
                'series' => [],
                'ma3_forecast' => null,
                'ma3_mape' => null,
                'lr_forecast' => null,
                'lr_slope' => null,
                'lr_mape' => null,
                'trend_label' => 'Menunggu Data Historis',
            ],
            'prescriptive' => [
                'benchmarks' => [],
                'premium_targets' => [],
                'low_price_regions' => [],
                'madura_highlight' => null,
            ],
        ];
    }
}
