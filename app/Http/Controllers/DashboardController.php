<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use SimpleXMLElement;
use ZipArchive;

class DashboardController extends Controller
{
    // Pesanan yang dihitung sebagai transaksi sah (sudah dibayar ke atas)
    private const VALID = ['dibayar', 'dikirim', 'selesai'];

    private const EXCEL_RELATIVE_PATH = 'BI/Dashboard_BI_TEMBAKU.xlsx';

    public function index()
    {
        abort_if(auth()->user()?->role === 'petani', 403, 'Fitur Dashboard BI tidak tersedia untuk peran Petani.');

        $excelPath = base_path(self::EXCEL_RELATIVE_PATH);

        if (is_file($excelPath) && class_exists(ZipArchive::class)) {
            $data = $this->buildFromExcel($excelPath);
            if ($data !== null) {
                return view('dashboard', $data);
            }
        }

        // Fallback ke database jika file Excel belum tersedia
        return view('dashboard', $this->buildFromDatabase());
    }

    public function downloadExcel()
    {
        abort_if(auth()->user()?->role === 'petani', 403, 'Fitur Dashboard BI tidak tersedia untuk peran Petani.');

        $excelPath = base_path(self::EXCEL_RELATIVE_PATH);
        abort_unless(is_file($excelPath), 404, 'File Excel Dashboard BI tidak ditemukan.');

        return response()->download($excelPath, 'Dashboard_BI_TEMBAKU.xlsx');
    }

    /**
     * Membaca dan mengolah workbook Excel BI (Clean_Transaksi, Kinerja_Pemasok, Stok_Gudang).
     */
    private function buildFromExcel(string $path): ?array
    {
        $sheets = $this->parseXlsxSheets($path, ['Clean_Transaksi', 'Kinerja_Pemasok', 'Stok_Gudang']);
        $trxRows = $sheets['Clean_Transaksi'] ?? [];

        if (count($trxRows) < 2) {
            return null;
        }

        $trxHeader = array_map('trim', $trxRows[0]);
        $transactions = [];
        for ($i = 1; $i < count($trxRows); $i++) {
            $row = $trxRows[$i];
            if (empty(array_filter($row, fn ($v) => trim((string) $v) !== ''))) {
                continue;
            }
            $assoc = [];
            foreach ($trxHeader as $idx => $colName) {
                $assoc[$colName] = $row[$idx] ?? '';
            }
            if (trim((string) ($assoc['kode_transaksi'] ?? '')) === '') {
                continue;
            }
            $berat = (float) ($assoc['berat_kg'] ?? 0);
            $harga = (float) ($assoc['harga_per_kg'] ?? 0);
            $subtotal = ($assoc['subtotal_rp'] ?? '') !== '' ? (float) $assoc['subtotal_rp'] : ($berat * $harga);
            $status = strtolower(trim((string) ($assoc['status_pesanan'] ?? '')));

            $transactions[] = [
                'kode_transaksi' => trim((string) $assoc['kode_transaksi']),
                'tanggal_transaksi' => trim((string) ($assoc['tanggal_transaksi'] ?? '')),
                'bulan' => trim((string) ($assoc['bulan'] ?? '')),
                'id_pemasok' => trim((string) ($assoc['id_pemasok'] ?? '')),
                'nama_pemasok' => trim((string) ($assoc['nama_pemasok'] ?? '')),
                'peran' => trim((string) ($assoc['peran'] ?? '')),
                'klaster_madura' => trim((string) ($assoc['klaster_madura'] ?? 'Tidak')),
                'nama_pembeli' => trim((string) ($assoc['nama_pembeli'] ?? '')),
                'varietas_tembakau' => trim((string) ($assoc['varietas_tembakau'] ?? '')),
                'grade' => strtoupper(trim((string) ($assoc['grade'] ?? ''))),
                'berat_kg' => $berat,
                'harga_per_kg' => $harga,
                'subtotal_rp' => $subtotal,
                'status_pesanan' => $status,
                'is_valid' => in_array($status, self::VALID, true),
            ];
        }

        $validTrx = array_values(array_filter($transactions, fn ($t) => $t['is_valid']));
        $invalidTrx = array_values(array_filter($transactions, fn ($t) => ! $t['is_valid']));

        $totalOmzet = array_sum(array_column($validTrx, 'subtotal_rp'));
        $jumlahPesanan = count($validTrx);
        $totalVolume = array_sum(array_column($validTrx, 'berat_kg'));
        $hargaRata = $totalVolume > 0 ? round($totalOmzet / $totalVolume, 0) : 0;
        $omzetTertundaBatal = array_sum(array_column($invalidTrx, 'subtotal_rp'));
        $jumlahSelesai = count(array_filter($transactions, fn ($t) => $t['status_pesanan'] === 'selesai'));
        $persenSelesai = count($transactions) > 0 ? round(($jumlahSelesai / count($transactions)) * 100, 1) : 0.0;
        $rataOmzetPesanan = $jumlahPesanan > 0 ? round($totalOmzet / $jumlahPesanan, 0) : 0;

        $kpi = (object) [
            'omzet' => $totalOmzet,
            'jumlah_pesanan' => $jumlahPesanan,
        ];

        $volume = (object) [
            'volume' => $totalVolume,
            'harga_rata' => $hargaRata,
        ];

        // 2. Tren Bulanan & Harga Rata-Rata per Bulan
        $monthlyMap = [];
        foreach ($validTrx as $t) {
            $b = $t['bulan'];
            if (! isset($monthlyMap[$b])) {
                $monthlyMap[$b] = ['bulan' => $b, 'omzet' => 0.0, 'volume' => 0.0, 'jumlah' => 0];
            }
            $monthlyMap[$b]['omzet'] += $t['subtotal_rp'];
            $monthlyMap[$b]['volume'] += $t['berat_kg'];
            $monthlyMap[$b]['jumlah']++;
        }
        ksort($monthlyMap);

        $bulanan = collect(array_values($monthlyMap))->map(fn ($m) => (object) [
            'bulan' => $m['bulan'],
            'omzet' => $m['omzet'],
            'volume' => $m['volume'],
            'jumlah' => $m['jumlah'],
        ]);

        $harga = collect(array_values($monthlyMap))->map(fn ($m) => (object) [
            'bulan' => $m['bulan'],
            'harga_rata' => $m['volume'] > 0 ? round($m['omzet'] / $m['volume'], 0) : 0,
        ]);

        // 3. Top 5 Produk Terlaris (kg)
        $produkMap = [];
        foreach ($validTrx as $t) {
            $key = $t['varietas_tembakau'] . ' (' . $t['grade'] . ')';
            if (! isset($produkMap[$key])) {
                $produkMap[$key] = ['produk' => $key, 'volume' => 0.0, 'omzet' => 0.0];
            }
            $produkMap[$key]['volume'] += $t['berat_kg'];
            $produkMap[$key]['omzet'] += $t['subtotal_rp'];
        }
        uasort($produkMap, fn ($a, $b) => $b['volume'] <=> $a['volume']);
        $produk = collect(array_slice(array_values($produkMap), 0, 5))->map(fn ($p) => (object) $p);

        // 4. Komposisi Status Pesanan
        $statusMap = [];
        foreach ($transactions as $t) {
            $s = $t['status_pesanan'];
            if (! isset($statusMap[$s])) {
                $statusMap[$s] = ['status' => $s, 'jumlah' => 0, 'nilai' => 0.0];
            }
            $statusMap[$s]['jumlah']++;
            $statusMap[$s]['nilai'] += $t['subtotal_rp'];
        }
        uasort($statusMap, fn ($a, $b) => $b['jumlah'] <=> $a['jumlah']);
        $status = collect(array_values($statusMap))->map(fn ($s) => (object) $s);

        // Rating pemasok dari sheet Kinerja_Pemasok (jika ada)
        $ratingMap = [];
        $supRows = $sheets['Kinerja_Pemasok'] ?? [];
        for ($i = 1; $i < count($supRows); $i++) {
            $idSup = trim((string) ($supRows[$i][1] ?? ''));
            if ($idSup !== '' && str_starts_with($idSup, 'SUP-')) {
                $ratingMap[$idSup] = (float) ($supRows[$i][8] ?? 0);
            }
        }

        // 5. Kinerja Pemasok (Top 5 untuk chart + daftar lengkap 10 pemasok)
        $pemasokMap = [];
        foreach ($validTrx as $t) {
            $id = $t['id_pemasok'];
            if (! isset($pemasokMap[$id])) {
                $pemasokMap[$id] = [
                    'id_pemasok' => $id,
                    'pemasok' => $t['nama_pemasok'],
                    'peran' => $t['peran'],
                    'klaster_madura' => $t['klaster_madura'],
                    'omzet' => 0.0,
                    'volume' => 0.0,
                    'pesanan' => 0,
                    'rating' => $ratingMap[$id] ?? 0.0,
                ];
            }
            $pemasokMap[$id]['omzet'] += $t['subtotal_rp'];
            $pemasokMap[$id]['volume'] += $t['berat_kg'];
            $pemasokMap[$id]['pesanan']++;
        }
        uasort($pemasokMap, fn ($a, $b) => $b['omzet'] <=> $a['omzet']);
        $pemasokAll = array_values($pemasokMap);
        $pemasok = collect(array_slice($pemasokAll, 0, 5))->map(fn ($p) => (object) $p);

        // Ringkasan Klaster Madura vs Non-Madura
        $klasterSummary = [
            'madura_omzet' => 0.0,
            'madura_volume' => 0.0,
            'non_madura_omzet' => 0.0,
            'non_madura_volume' => 0.0,
        ];
        foreach ($validTrx as $t) {
            if (strtolower($t['klaster_madura']) === 'ya') {
                $klasterSummary['madura_omzet'] += $t['subtotal_rp'];
                $klasterSummary['madura_volume'] += $t['berat_kg'];
            } else {
                $klasterSummary['non_madura_omzet'] += $t['subtotal_rp'];
                $klasterSummary['non_madura_volume'] += $t['berat_kg'];
            }
        }

        // 6. Monitoring Stok Gudang (dari sheet Stok_Gudang)
        $stokGudang = [];
        $stokRows = $sheets['Stok_Gudang'] ?? [];
        for ($i = 1; $i < count($stokRows); $i++) {
            $r = $stokRows[$i];
            $kode = trim((string) ($r[0] ?? ''));
            if ($kode === '' || ! str_starts_with($kode, 'BCH-')) {
                continue;
            }
            $awal = (float) ($r[5] ?? 0);
            $terjual = (float) ($r[6] ?? 0);
            $sisa = (float) ($r[7] ?? 0);
            $kadarAir = (float) ($r[8] ?? 0);
            $persenTerjual = $awal > 0 ? round(($terjual / $awal) * 100, 1) : 0.0;

            $stokGudang[] = [
                'kode_batch' => $kode,
                'id_pemasok' => trim((string) ($r[1] ?? '')),
                'varietas' => trim((string) ($r[2] ?? '')),
                'grade' => trim((string) ($r[3] ?? '')),
                'tanggal_panen' => trim((string) ($r[4] ?? '')),
                'stok_awal_kg' => $awal,
                'stok_terjual_kg' => $terjual,
                'stok_sisa_kg' => $sisa,
                'kadar_air_persen' => $kadarAir,
                'lokasi_gudang' => trim((string) ($r[9] ?? '')),
                'persen_terjual' => $persenTerjual,
                'status_kadar_air' => $kadarAir > 13.0 ? 'Tinggi (>13%)' : 'Normal',
            ];
        }

        $excelMeta = [
            'is_excel' => true,
            'file_name' => 'Dashboard_BI_TEMBAKU.xlsx',
            'total_clean_rows' => count($transactions),
            'omzet_tertunda_batal' => $omzetTertundaBatal,
            'persen_selesai' => $persenSelesai,
            'rata_omzet_pesanan' => $rataOmzetPesanan,
            'klaster' => $klasterSummary,
        ];

        return compact(
            'kpi',
            'volume',
            'bulanan',
            'produk',
            'status',
            'pemasok',
            'harga',
            'pemasokAll',
            'stokGudang',
            'excelMeta'
        );
    }

    /**
     * Fallback pembacaan dari database MySQL jika file Excel tidak tersedia.
     */
    private function buildFromDatabase(): array
    {
        $kpi = DB::table('orders')
            ->whereIn('status', self::VALID)
            ->selectRaw('COALESCE(SUM(total_price),0) AS omzet, COUNT(*) AS jumlah_pesanan')
            ->first();

        $volume = DB::table('order_items AS oi')
            ->join('orders AS o', 'o.id', '=', 'oi.order_id')
            ->whereIn('o.status', self::VALID)
            ->selectRaw('COALESCE(SUM(oi.quantity_kg),0) AS volume, COALESCE(SUM(oi.subtotal)/NULLIF(SUM(oi.quantity_kg),0),0) AS harga_rata')
            ->first();

        $bulanan = DB::table('orders')
            ->whereIn('status', self::VALID)
            ->selectRaw("DATE_FORMAT(ordered_at,'%Y-%m') AS bulan, SUM(total_price) AS omzet, COUNT(*) AS jumlah")
            ->groupByRaw("DATE_FORMAT(ordered_at,'%Y-%m')")
            ->orderBy('bulan')
            ->get();

        $produk = DB::table('order_items AS oi')
            ->join('orders AS o', 'o.id', '=', 'oi.order_id')
            ->join('products AS p', 'p.id', '=', 'oi.product_id')
            ->whereIn('o.status', self::VALID)
            ->selectRaw("CONCAT(p.name,' (',p.grade,')') AS produk, SUM(oi.quantity_kg) AS volume")
            ->groupBy('p.id', 'p.name', 'p.grade')
            ->orderByDesc('volume')
            ->limit(5)
            ->get();

        $status = DB::table('orders')
            ->selectRaw('status, COUNT(*) AS jumlah')
            ->groupBy('status')
            ->get();

        $pemasok = DB::table('order_items AS oi')
            ->join('orders AS o', 'o.id', '=', 'oi.order_id')
            ->join('products AS p', 'p.id', '=', 'oi.product_id')
            ->join('users AS u', 'u.id', '=', 'p.seller_id')
            ->whereIn('o.status', self::VALID)
            ->selectRaw('u.name AS pemasok, SUM(oi.subtotal) AS omzet, COUNT(DISTINCT o.id) AS pesanan')
            ->groupBy('u.id', 'u.name')
            ->orderByDesc('omzet')
            ->limit(5)
            ->get();

        $harga = DB::table('order_items AS oi')
            ->join('orders AS o', 'o.id', '=', 'oi.order_id')
            ->whereIn('o.status', self::VALID)
            ->selectRaw("DATE_FORMAT(o.ordered_at,'%Y-%m') AS bulan, COALESCE(SUM(oi.subtotal)/NULLIF(SUM(oi.quantity_kg),0),0) AS harga_rata")
            ->groupByRaw("DATE_FORMAT(o.ordered_at,'%Y-%m')")
            ->orderBy('bulan')
            ->get();

        $pemasokAll = [];
        $stokGudang = [];
        $excelMeta = [
            'is_excel' => false,
            'file_name' => null,
            'total_clean_rows' => 0,
            'omzet_tertunda_batal' => 0,
            'persen_selesai' => 0,
            'rata_omzet_pesanan' => 0,
            'klaster' => null,
        ];

        return compact(
            'kpi',
            'volume',
            'bulanan',
            'produk',
            'status',
            'pemasok',
            'harga',
            'pemasokAll',
            'stokGudang',
            'excelMeta'
        );
    }

    /**
     * Parser ringan native PHP untuk membaca sheet tertentu dari file .xlsx.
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

        // Baca sharedStrings.xml jika ada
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

        // Petakan relasi rId -> target worksheet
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

        // Petakan nama sheet -> path file XML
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
