<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use SimpleXMLElement;
use ZipArchive;

class SpkController extends Controller
{
    private const EXCEL_RELATIVE_PATH = 'BI/Dashboard_BI_TEMBAKU.xlsx';

    private const VALID_STATUS = ['dibayar', 'dikirim', 'selesai'];

    private array $defaultWeights = [
        'c1' => 30,
        'c2' => 25,
        'c3' => 25,
        'c4' => 20,
    ];

    public function index(Request $request)
    {
        if ($request->has('reset')) {
            $rawWeights = $this->defaultWeights;
            $selectedKlaster = '';
        } else {
            $rawWeights = [
                'c1' => max(0, (float) $request->input('c1', $this->defaultWeights['c1'])),
                'c2' => max(0, (float) $request->input('c2', $this->defaultWeights['c2'])),
                'c3' => max(0, (float) $request->input('c3', $this->defaultWeights['c3'])),
                'c4' => max(0, (float) $request->input('c4', $this->defaultWeights['c4'])),
            ];
            $selectedKlaster = trim((string) $request->input('klaster', ''));
            if (! in_array($selectedKlaster, ['', 'madura', 'non_madura'], true)) {
                $selectedKlaster = '';
            }
        }

        $totalRaw = array_sum($rawWeights);
        if ($totalRaw <= 0) {
            $rawWeights = $this->defaultWeights;
            $totalRaw = array_sum($rawWeights);
        }

        $weights = [
            'c1' => $rawWeights['c1'] / $totalRaw,
            'c2' => $rawWeights['c2'] / $totalRaw,
            'c3' => $rawWeights['c3'] / $totalRaw,
            'c4' => $rawWeights['c4'] / $totalRaw,
        ];

        $result = $this->calculateSaw($weights, $selectedKlaster);
        $rankedSuppliers = $result['suppliers'];
        $dataSource = $result['source'];

        return view('spk.index', compact(
            'rankedSuppliers',
            'rawWeights',
            'weights',
            'totalRaw',
            'selectedKlaster',
            'dataSource'
        ));
    }

    public function apiSuppliers(Request $request)
    {
        $weights = [
            'c1' => 0.30,
            'c2' => 0.25,
            'c3' => 0.25,
            'c4' => 0.20,
        ];

        $selectedKlaster = trim((string) $request->query('klaster', ''));
        if (! in_array($selectedKlaster, ['', 'madura', 'non_madura'], true)) {
            $selectedKlaster = '';
        }

        $result = $this->calculateSaw($weights, $selectedKlaster);

        return response()->json([
            'method'  => 'SAW (Simple Additive Weighting)',
            'source'  => $result['source'],
            'weights' => $weights,
            'data'    => $result['suppliers'],
        ], 200, [], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    }

    public function downloadExcel()
    {
        $path = base_path('SPK/SPK_Pemasok_SAW_TEMBAKU.xlsx');
        abort_unless(is_file($path), 404, 'File Excel SPK tidak ditemukan.');

        return response()->download($path, 'SPK_Pemasok_SAW_TEMBAKU.xlsx');
    }

    /**
     * Menghitung pemeringkatan SAW dari sumber terintegrasi BI (Excel) + BA (harga_tembakau_jatim),
     * dengan fallback ke tabel products/stocks/orders apabila file BI tidak tersedia.
     */
    private function calculateSaw(array $weights, string $selectedKlaster = ''): array
    {
        $baBenchmarks = $this->loadBaVarietyBenchmarks();
        $excelPath = base_path(self::EXCEL_RELATIVE_PATH);

        if (is_file($excelPath) && class_exists(ZipArchive::class)) {
            $alternatives = $this->buildAlternativesFromBiExcel($excelPath, $baBenchmarks, $selectedKlaster);
            if (! empty($alternatives)) {
                return [
                    'source' => [
                        'mode' => 'bi_ba_integrated',
                        'bi_file' => 'BI/Dashboard_BI_TEMBAKU.xlsx',
                        'ba_table' => ! empty($baBenchmarks) ? 'harga_tembakau_jatim (Open Data Jatim 2026-S1)' : null,
                        'total_suppliers' => count($alternatives),
                    ],
                    'suppliers' => $this->applySawRanking($alternatives, $weights),
                ];
            }
        }

        $dbAlternatives = $this->buildAlternativesFromDatabase($baBenchmarks);

        return [
            'source' => [
                'mode' => 'database',
                'bi_file' => null,
                'ba_table' => ! empty($baBenchmarks) ? 'harga_tembakau_jatim (Open Data Jatim 2026-S1)' : null,
                'total_suppliers' => count($dbAlternatives),
            ],
            'suppliers' => $this->applySawRanking($dbAlternatives, $weights),
        ];
    }

    /**
     * Mengambil rata-rata harga resmi Provinsi Jawa Timur per varietas dari tabel BA (`harga_tembakau_jatim`).
     *
     * @return array<string, float>
     */
    private function loadBaVarietyBenchmarks(): array
    {
        if (! Schema::hasTable('harga_tembakau_jatim')) {
            return [];
        }

        return DB::table('harga_tembakau_jatim')
            ->select('varietas_tembakau', DB::raw('ROUND(AVG(harga_rp_kg), 0) as avg_harga'))
            ->groupBy('varietas_tembakau')
            ->pluck('avg_harga', 'varietas_tembakau')
            ->map(fn ($v) => (float) $v)
            ->all();
    }

    /**
     * Membangun daftar alternatif pemasok dari sheet Clean_Transaksi, Kinerja_Pemasok, dan Stok_Gudang
     * pada file Excel BI serta menyandingkannya dengan benchmark harga resmi BA.
     *
     * @param  array<string, float>  $baBenchmarks
     * @return array<int, array<string, mixed>>
     */
    private function buildAlternativesFromBiExcel(string $path, array $baBenchmarks, string $selectedKlaster): array
    {
        $sheets = $this->parseXlsxSheets($path, ['Clean_Transaksi', 'Kinerja_Pemasok', 'Stok_Gudang']);
        $trxRows = $sheets['Clean_Transaksi'] ?? [];
        $supRows = $sheets['Kinerja_Pemasok'] ?? [];
        $stokRows = $sheets['Stok_Gudang'] ?? [];

        if (count($trxRows) < 2) {
            return [];
        }

        // Ambil rating kualitas & klaster dari sheet Kinerja_Pemasok
        $supMeta = [];
        for ($i = 1; $i < count($supRows); $i++) {
            $id = trim((string) ($supRows[$i][1] ?? ''));
            if ($id === '' || ! str_starts_with($id, 'SUP-')) {
                continue;
            }
            $supMeta[$id] = [
                'nama' => trim((string) ($supRows[$i][2] ?? '')),
                'peran' => trim((string) ($supRows[$i][3] ?? 'pemasok')),
                'klaster_madura' => strtolower(trim((string) ($supRows[$i][4] ?? 'tidak'))) === 'ya',
                'rating_bi' => (float) ($supRows[$i][8] ?? 0),
            ];
        }

        // Ambil total stok tersedia (stok_sisa_kg) & kadar air dari sheet Stok_Gudang
        $stokBySup = [];
        for ($i = 1; $i < count($stokRows); $i++) {
            $kodeBatch = trim((string) ($stokRows[$i][0] ?? ''));
            if ($kodeBatch === '' || ! str_starts_with($kodeBatch, 'BCH-')) {
                continue;
            }
            $id = trim((string) ($stokRows[$i][1] ?? ''));
            $stokAwal = (float) ($stokRows[$i][5] ?? 0);
            $stokSisa = (float) ($stokRows[$i][7] ?? 0);
            $kadarAir = (float) ($stokRows[$i][8] ?? 0);

            if (! isset($stokBySup[$id])) {
                $stokBySup[$id] = ['stok_sisa' => 0.0, 'stok_awal' => 0.0, 'kadar_air_list' => []];
            }
            $stokBySup[$id]['stok_sisa'] += $stokSisa;
            $stokBySup[$id]['stok_awal'] += $stokAwal;
            if ($kadarAir > 0) {
                $stokBySup[$id]['kadar_air_list'][] = $kadarAir;
            }
        }

        // Agregasi transaksi dari sheet Clean_Transaksi
        $header = array_map('trim', $trxRows[0]);
        $grouped = [];

        for ($i = 1; $i < count($trxRows); $i++) {
            $r = $trxRows[$i];
            if (empty(array_filter($r, fn ($v) => trim((string) $v) !== ''))) {
                continue;
            }
            $row = [];
            foreach ($header as $idx => $col) {
                $row[$col] = $r[$idx] ?? '';
            }

            $id = trim((string) ($row['id_pemasok'] ?? ''));
            if ($id === '') {
                continue;
            }

            $isMadura = strtolower(trim((string) ($row['klaster_madura'] ?? 'tidak'))) === 'ya';
            if ($selectedKlaster === 'madura' && ! $isMadura) {
                continue;
            }
            if ($selectedKlaster === 'non_madura' && $isMadura) {
                continue;
            }

            $status = strtolower(trim((string) ($row['status_pesanan'] ?? '')));
            $isValid = in_array($status, self::VALID_STATUS, true);
            $varietas = trim((string) ($row['varietas_tembakau'] ?? ''));
            $grade = strtoupper(trim((string) ($row['grade'] ?? '-')));
            $berat = (float) ($row['berat_kg'] ?? 0);
            $harga = (float) ($row['harga_per_kg'] ?? 0);
            $subtotal = ($row['subtotal_rp'] ?? '') !== '' ? (float) $row['subtotal_rp'] : ($berat * $harga);

            if (! isset($grouped[$id])) {
                $meta = $supMeta[$id] ?? null;
                $grouped[$id] = [
                    'seller_id' => $id,
                    'seller_name' => $meta['nama'] ?? trim((string) ($row['nama_pemasok'] ?? $id)),
                    'seller_role' => $meta['peran'] ?? trim((string) ($row['peran'] ?? 'pemasok')),
                    'is_madura' => $isMadura,
                    'rating_bi' => $meta['rating_bi'] ?? 0.0,
                    'products' => [],
                    'varietas_list' => [],
                    'c1_list' => [],
                    'c2_list' => [],
                    'total_orders' => 0,
                    'valid_orders' => 0,
                    'total_omzet' => 0.0,
                    'total_volume' => 0.0,
                ];
            }

            $grouped[$id]['total_orders']++;
            $grouped[$id]['products'][] = $varietas . ' (' . $grade . ')';
            $grouped[$id]['varietas_list'][] = $varietas;

            if ($isValid) {
                $grouped[$id]['valid_orders']++;
                $grouped[$id]['c1_list'][] = $this->gradeToScore($grade);
                $grouped[$id]['c2_list'][] = max($harga, 1.0);
                $grouped[$id]['total_omzet'] += $subtotal;
                $grouped[$id]['total_volume'] += $berat;
            }
        }

        $alternatives = [];
        foreach ($grouped as $id => $item) {
            // C1: Skor Kualitas (rata-rata skor Grade A=5, B=3, C=1)
            $c1 = count($item['c1_list']) > 0
                ? array_sum($item['c1_list']) / count($item['c1_list'])
                : ($item['rating_bi'] > 0 ? $item['rating_bi'] : 3.0);

            // C2: Harga/kg (Cost) — rata-rata harga jual pemasok pada transaksi sah
            $c2 = count($item['c2_list']) > 0
                ? array_sum($item['c2_list']) / count($item['c2_list'])
                : 30000.0;

            // C3: Kapasitas Stok (Benefit) — kapasitas stok gudang (kg) dari sheet Stok_Gudang
            $stokInfo = $stokBySup[$id] ?? ['stok_sisa' => 0.0, 'stok_awal' => 0.0, 'kadar_air_list' => []];
            $c3 = $stokInfo['stok_awal'] > 0 ? $stokInfo['stok_awal'] : max($item['total_volume'], 0.0);
            $kadarAirAvg = count($stokInfo['kadar_air_list']) > 0
                ? round(array_sum($stokInfo['kadar_air_list']) / count($stokInfo['kadar_air_list']), 1)
                : null;

            // C4: Ketepatan / Reliabilitas (Benefit) — rasio pesanan sah terhadap seluruh pesanan pemasok
            $c4 = $item['total_orders'] > 0 ? ($item['valid_orders'] / $item['total_orders']) : 0.80;

            // Benchmark Harga BA (Open Data Jawa Timur) sesuai varietas pemasok
            $baPrices = [];
            foreach (array_unique($item['varietas_list']) as $varName) {
                if (isset($baBenchmarks[$varName])) {
                    $baPrices[] = $baBenchmarks[$varName];
                }
            }
            $baBenchmarkPrice = count($baPrices) > 0 ? round(array_sum($baPrices) / count($baPrices), 0) : null;
            $baDiffRp = $baBenchmarkPrice !== null ? round($c2 - $baBenchmarkPrice, 0) : null;
            $baDiffPct = ($baBenchmarkPrice !== null && $baBenchmarkPrice > 0)
                ? round((($c2 - $baBenchmarkPrice) / $baBenchmarkPrice) * 100, 1)
                : null;

            $alternatives[] = [
                'seller_id' => $item['seller_id'],
                'seller_name' => $item['seller_name'],
                'seller_role' => $item['seller_role'],
                'is_madura' => $item['is_madura'],
                'product_list' => implode(', ', array_unique($item['products'])),
                'c1_grade' => round($c1, 2),
                'rating_bi' => round($item['rating_bi'], 1),
                'c2_price' => round($c2, 0),
                'ba_benchmark_price' => $baBenchmarkPrice,
                'ba_diff_rp' => $baDiffRp,
                'ba_diff_pct' => $baDiffPct,
                'c3_stock' => round($c3, 0),
                'stok_sisa_kg' => round($stokInfo['stok_sisa'], 0),
                'kadar_air_persen' => $kadarAirAvg,
                'c4_reliability' => round($c4 * 100, 1),
                'c4_raw' => $c4,
                'omzet_bi' => round($item['total_omzet'], 0),
                'pesanan_sah' => $item['valid_orders'],
                'total_pesanan' => $item['total_orders'],
            ];
        }

        return $alternatives;
    }

    /**
     * Fallback dari tabel products/stocks/orders apabila file Excel BI tidak tersedia.
     *
     * @param  array<string, float>  $baBenchmarks
     * @return array<int, array<string, mixed>>
     */
    private function buildAlternativesFromDatabase(array $baBenchmarks): array
    {
        if (! Schema::hasTable('products')) {
            return [];
        }

        $products = DB::table('products')
            ->leftJoin('users', 'products.seller_id', '=', 'users.id')
            ->select([
                'products.id as product_id',
                'products.name as product_name',
                'products.grade',
                'products.price_per_kg',
                'products.seller_id',
                'users.name as seller_name',
                'users.role as seller_role',
            ])
            ->whereIn(DB::raw('LOWER(COALESCE(users.role, ""))'), ['petani', 'pengepul', 'supplier', 'pemasok'])
            ->get();

        if ($products->isEmpty()) {
            return [];
        }

        $stockByProduct = Schema::hasTable('stocks')
            ? DB::table('stocks')
                ->select('product_id', DB::raw('COALESCE(SUM(quantity_kg), 0) as total_stock'))
                ->groupBy('product_id')
                ->pluck('total_stock', 'product_id')
            : collect();

        $orderStatsBySeller = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->select(
                'products.seller_id',
                DB::raw("SUM(CASE WHEN LOWER(orders.status) != 'dibatalkan' THEN 1 ELSE 0 END) as active_orders"),
                DB::raw("SUM(CASE WHEN LOWER(orders.status) IN ('dibayar','dikirim','selesai') THEN 1 ELSE 0 END) as valid_orders")
            )
            ->groupBy('products.seller_id')
            ->get()
            ->keyBy('seller_id');

        $grouped = [];
        foreach ($products as $row) {
            $sellerId = $row->seller_id ?? $row->product_id;
            $stat = $orderStatsBySeller[$sellerId] ?? null;
            $activeOrders = (int) ($stat->active_orders ?? 0);
            $validOrders = (int) ($stat->valid_orders ?? 0);
            $reliability = $activeOrders > 0 ? ($validOrders / $activeOrders) : 0.80;

            if (! isset($grouped[$sellerId])) {
                $grouped[$sellerId] = [
                    'seller_id' => $sellerId,
                    'seller_name' => $row->seller_name ?? ('Pemasok #' . $sellerId),
                    'seller_role' => $row->seller_role ?? 'pemasok',
                    'products' => [],
                    'c1_list' => [],
                    'c2_list' => [],
                    'c3_stock_sum' => 0.0,
                    'c4_ratio' => $reliability,
                ];
            }

            $grouped[$sellerId]['products'][] = $row->product_name . ' (' . ($row->grade ?? '-') . ')';
            $grouped[$sellerId]['c1_list'][] = $this->gradeToScore($row->grade);
            $grouped[$sellerId]['c2_list'][] = max((float) ($row->price_per_kg ?? 0), 1.0);
            $grouped[$sellerId]['c3_stock_sum'] += (float) ($stockByProduct[$row->product_id] ?? 0);
        }

        $alternatives = [];
        foreach ($grouped as $item) {
            $c1 = count($item['c1_list']) ? array_sum($item['c1_list']) / count($item['c1_list']) : 1.0;
            $c2 = count($item['c2_list']) ? array_sum($item['c2_list']) / count($item['c2_list']) : 1.0;
            $c3 = max($item['c3_stock_sum'], 0.0);
            $c4 = max(min($item['c4_ratio'], 1.0), 0.0);

            $alternatives[] = [
                'seller_id' => $item['seller_id'],
                'seller_name' => $item['seller_name'],
                'seller_role' => $item['seller_role'],
                'is_madura' => false,
                'product_list' => implode(', ', array_unique($item['products'])),
                'c1_grade' => round($c1, 2),
                'rating_bi' => 0.0,
                'c2_price' => round($c2, 0),
                'ba_benchmark_price' => null,
                'ba_diff_rp' => null,
                'ba_diff_pct' => null,
                'c3_stock' => round($c3, 0),
                'stok_sisa_kg' => round($c3, 0),
                'kadar_air_persen' => null,
                'c4_reliability' => round($c4 * 100, 1),
                'c4_raw' => $c4,
                'omzet_bi' => 0,
                'pesanan_sah' => 0,
                'total_pesanan' => 0,
            ];
        }

        return $alternatives;
    }

    /**
     * Normalisasi matriks SAW (C1 Benefit, C2 Cost, C3 Benefit, C4 Benefit) dan pemeringkatan akhir.
     *
     * @param  array<int, array<string, mixed>>  $alternatives
     * @return array<int, array<string, mixed>>
     */
    private function applySawRanking(array $alternatives, array $weights): array
    {
        if (empty($alternatives)) {
            return [];
        }

        $maxC1 = max(array_column($alternatives, 'c1_grade')) ?: 1;
        $minC2 = min(array_column($alternatives, 'c2_price')) ?: 1;
        $maxC3 = max(array_column($alternatives, 'c3_stock')) ?: 1;
        $maxC4 = max(array_column($alternatives, 'c4_raw')) ?: 1;

        foreach ($alternatives as &$alt) {
            $r1 = $alt['c1_grade'] / $maxC1;
            $r2 = $alt['c2_price'] > 0 ? ($minC2 / $alt['c2_price']) : 0;
            $r3 = $maxC3 > 0 ? ($alt['c3_stock'] / $maxC3) : 0;
            $r4 = $maxC4 > 0 ? ($alt['c4_raw'] / $maxC4) : 0;

            $score = ($weights['c1'] * $r1)
                   + ($weights['c2'] * $r2)
                   + ($weights['c3'] * $r3)
                   + ($weights['c4'] * $r4);

            $alt['r1'] = round($r1, 4);
            $alt['r2'] = round($r2, 4);
            $alt['r3'] = round($r3, 4);
            $alt['r4'] = round($r4, 4);
            $alt['score'] = round($score, 4);
        }
        unset($alt);

        usort($alternatives, fn ($a, $b) => $b['score'] <=> $a['score']);

        foreach ($alternatives as $index => &$alt) {
            $alt['rank'] = $index + 1;
            $alt['recommendation'] = $index === 0
                ? 'Direkomendasikan Utama'
                : ($index <= 2 ? 'Alternatif Layak' : 'Evaluasi Lanjutan');
        }
        unset($alt);

        return $alternatives;
    }

    private function gradeToScore(?string $grade): float
    {
        return match (strtoupper(trim((string) $grade))) {
            'A'     => 5.0,
            'B'     => 3.0,
            'C'     => 1.0,
            default => is_numeric($grade) ? (float) $grade : 2.0,
        };
    }

    /**
     * Parser ringan native PHP untuk membaca sheet tertentu dari workbook Excel BI (.xlsx).
     *
     * @param  array<int, string>  $targetSheets
     * @return array<string, array<int, array<int, string>>>
     */
    private function parseXlsxSheets(string $path, array $targetSheets): array
    {
        $zip = new ZipArchive();
        if ($zip->open($path) !== true) {
            return [];
        }

        $sharedStrings = [];
        $ssXml = $zip->getFromName('xl/sharedStrings.xml');
        if ($ssXml !== false) {
            $ss = @simplexml_load_string($ssXml);
            if ($ss instanceof SimpleXMLElement) {
                $ss->registerXPathNamespace('s', 'http://schemas.openxmlformats.org/spreadsheetml/2006/main');
                foreach ($ss->xpath('//s:si') ?: [] as $si) {
                    $text = '';
                    foreach ($si->xpath('.//s:t') ?: [] as $t) {
                        $text .= (string) $t;
                    }
                    $sharedStrings[] = $text;
                }
            }
        }

        $relsMap = [];
        $relsXml = $zip->getFromName('xl/_rels/workbook.xml.rels');
        if ($relsXml !== false) {
            $rels = @simplexml_load_string($relsXml);
            if ($rels instanceof SimpleXMLElement) {
                foreach ($rels->Relationship as $rel) {
                    $id = (string) $rel['Id'];
                    $target = ltrim((string) $rel['Target'], '/');
                    if (! str_starts_with($target, 'xl/')) {
                        $target = 'xl/' . $target;
                    }
                    $relsMap[$id] = $target;
                }
            }
        }

        $sheetPaths = [];
        $wbXml = $zip->getFromName('xl/workbook.xml');
        if ($wbXml !== false) {
            $wb = @simplexml_load_string($wbXml);
            if ($wb instanceof SimpleXMLElement) {
                $wb->registerXPathNamespace('s', 'http://schemas.openxmlformats.org/spreadsheetml/2006/main');
                $wb->registerXPathNamespace('r', 'http://schemas.openxmlformats.org/officeDocument/2006/relationships');
                foreach ($wb->xpath('//s:sheets/s:sheet') ?: [] as $sheet) {
                    $name = (string) $sheet['name'];
                    $rAttrs = $sheet->attributes('http://schemas.openxmlformats.org/officeDocument/2006/relationships');
                    $rId = (string) ($rAttrs['id'] ?? '');
                    if (in_array($name, $targetSheets, true) && isset($relsMap[$rId])) {
                        $sheetPaths[$name] = $relsMap[$rId];
                    }
                }
            }
        }

        $result = [];
        foreach ($sheetPaths as $sheetName => $xmlPath) {
            $sheetContent = $zip->getFromName($xmlPath);
            if ($sheetContent === false) {
                continue;
            }
            $xml = @simplexml_load_string($sheetContent);
            if (! ($xml instanceof SimpleXMLElement)) {
                continue;
            }

            $rows = [];
            $xml->registerXPathNamespace('s', 'http://schemas.openxmlformats.org/spreadsheetml/2006/main');
            foreach ($xml->xpath('//s:sheetData/s:row') ?: [] as $rowNode) {
                $rowArr = [];
                $maxCol = -1;
                foreach ($rowNode->c as $cell) {
                    $ref = (string) $cell['r'];
                    $colIdx = $this->colRefToIndex($ref);
                    if ($colIdx > $maxCol) {
                        $maxCol = $colIdx;
                    }

                    $type = (string) $cell['t'];
                    $val = '';
                    if ($type === 's') {
                        $idx = (int) ((string) $cell->v);
                        $val = $sharedStrings[$idx] ?? '';
                    } elseif ($type === 'inlineStr') {
                        $val = (string) ($cell->is->t ?? '');
                    } else {
                        $val = (string) ($cell->v ?? '');
                    }

                    $rowArr[$colIdx] = $val;
                }

                if ($maxCol >= 0) {
                    $dense = [];
                    for ($c = 0; $c <= $maxCol; $c++) {
                        $dense[] = $rowArr[$c] ?? '';
                    }
                    $rows[] = $dense;
                }
            }
            $result[$sheetName] = $rows;
        }

        $zip->close();
        return $result;
    }

    private function colRefToIndex(string $cellRef): int
    {
        $letters = preg_replace('/[^A-Z]/', '', strtoupper($cellRef));
        $index = 0;
        $len = strlen($letters);
        for ($i = 0; $i < $len; $i++) {
            $index = ($index * 26) + (ord($letters[$i]) - 64);
        }
        return max(0, $index - 1);
    }
}
