<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Endpoint data (JSON) untuk modul SPK dan BA.
 */
class DataController extends Controller
{
    private const HARGA_TABLE = 'harga_tembakau_jatim';

    private const MADURA_KABUPATEN = [
        'Kabupaten Bangkalan',
        'Kabupaten Sampang',
        'Kabupaten Pamekasan',
        'Kabupaten Sumenep',
    ];

    /**
     * Data pemasok untuk SPK (kriteria C1 sampai C4).
     * C1 kualitas : rata-rata skor grade produk (A=5, B=3, C=1)
     * C2 harga    : rata-rata harga per kg produk
     * C3 kapasitas: total stok (kg)
     * C4 ketepatan: persentase pesanan selesai dari seluruh pesanan tidak dibatalkan
     *               (pendekatan sementara; belum ada data jatuh tempo pengiriman)
     */
    public function pemasok()
    {
        $rows = DB::table('users AS u')
            ->whereIn('u.role', ['petani', 'pengepul'])
            ->select('u.id', 'u.name AS nama', 'u.address AS wilayah')
            ->selectRaw("(SELECT AVG(p.price_per_kg) FROM products p WHERE p.seller_id = u.id) AS c2_harga_per_kg")
            ->selectRaw("(SELECT AVG(CASE p.grade WHEN 'A' THEN 5 WHEN 'B' THEN 3 ELSE 1 END) FROM products p WHERE p.seller_id = u.id) AS c1_kualitas")
            ->selectRaw("(SELECT COALESCE(SUM(s.quantity_kg),0) FROM stocks s JOIN products p ON p.id = s.product_id WHERE p.seller_id = u.id) AS c3_kapasitas_kg")
            ->selectRaw("(SELECT COUNT(DISTINCT o.id) FROM orders o JOIN order_items oi ON oi.order_id = o.id JOIN products p ON p.id = oi.product_id WHERE p.seller_id = u.id AND o.status <> 'dibatalkan') AS total_pesanan")
            ->selectRaw("(SELECT COUNT(DISTINCT o.id) FROM orders o JOIN order_items oi ON oi.order_id = o.id JOIN products p ON p.id = oi.product_id WHERE p.seller_id = u.id AND o.status = 'selesai') AS pesanan_selesai")
            ->get()
            ->filter(fn ($r) => $r->c2_harga_per_kg !== null)
            ->values()
            ->map(function ($r) {
                $r->c1_kualitas = round((float) $r->c1_kualitas, 2);
                $r->c2_harga_per_kg = round((float) $r->c2_harga_per_kg, 0);
                $r->c3_kapasitas_kg = (float) $r->c3_kapasitas_kg;
                $r->c4_ketepatan_persen = $r->total_pesanan > 0
                    ? round($r->pesanan_selesai / $r->total_pesanan * 100, 1)
                    : null;
                return $r;
            });

        return response()->json(['data' => $rows], 200, [], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    }

    /**
     * Endpoint JSON Business Analytics berbasis dataset resmi harga_tembakau_jatim
     * (ringkasan per varietas, perbandingan per kabupaten/kota, dan klaster Madura).
     */
    public function penjualanBulanan()
    {
        abort_if(auth()->user()?->role === 'petani', 403, 'Data BA tidak tersedia untuk peran Petani.');

        if (! Schema::hasTable(self::HARGA_TABLE)) {
            return response()->json([
                'sumber' => 'Open Data Provinsi Jawa Timur (Dinas Perkebunan)',
                'ringkasan_varietas' => [],
                'perbandingan_kabupaten' => [],
                'klaster_madura' => [],
            ], 200, [], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        }

        $rows = DB::table(self::HARGA_TABLE)
            ->select([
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

        $periods = $rows->pluck('periode')->unique()->sort()->values()->all();
        $varietasList = $rows->pluck('varietas_tembakau')->unique()->sort()->values()->all();

        $ringkasanVarietas = [];
        $avgJatimByVarietas = [];

        foreach ($varietasList as $varietas) {
            $subset = $rows->where('varietas_tembakau', $varietas)->values();
            $minHarga = (int) $subset->min('harga_rp_kg');
            $maxHarga = (int) $subset->max('harga_rp_kg');
            $avgHarga = (int) round((float) $subset->avg('harga_rp_kg'), 0);

            $avgJatimByVarietas[$varietas] = $avgHarga;

            $ringkasanVarietas[] = [
                'varietas' => $varietas,
                'rata_rata_rp_kg' => $avgHarga,
                'min_rp_kg' => $minHarga,
                'max_rp_kg' => $maxHarga,
                'disparitas_rp_kg' => $maxHarga - $minHarga,
                'kabupaten_tertinggi' => $subset->where('harga_rp_kg', $maxHarga)->pluck('kabupaten_kota')->unique()->values()->all(),
                'kabupaten_terendah' => $subset->where('harga_rp_kg', $minHarga)->pluck('kabupaten_kota')->unique()->values()->all(),
                'jumlah_wilayah' => $subset->pluck('kabupaten_kota')->unique()->count(),
            ];
        }

        $perbandinganKabupaten = $rows
            ->groupBy('kabupaten_kota')
            ->map(function ($group, $kabupaten) {
                $first = $group->first();

                return [
                    'kode_kab_kota' => (int) ($first->kode_kab_kota ?? 0),
                    'kabupaten_kota' => $kabupaten,
                    'klaster_madura' => in_array($kabupaten, self::MADURA_KABUPATEN, true),
                    'rata_rata_rp_kg' => (int) round((float) $group->avg('harga_rp_kg'), 0),
                    'min_rp_kg' => (int) $group->min('harga_rp_kg'),
                    'max_rp_kg' => (int) $group->max('harga_rp_kg'),
                    'harga_per_varietas' => $group->pluck('harga_rp_kg', 'varietas_tembakau')->map(fn ($v) => (int) $v)->all(),
                ];
            })
            ->sortBy('kode_kab_kota')
            ->values()
            ->all();

        $maduraRows = $rows->whereIn('kabupaten_kota', self::MADURA_KABUPATEN)->values();

        $klasterMaduraPerVarietas = [];
        foreach ($varietasList as $varietas) {
            $avgMadura = (int) round((float) $maduraRows->where('varietas_tembakau', $varietas)->avg('harga_rp_kg'), 0);
            $avgJatim = $avgJatimByVarietas[$varietas] ?? 0;
            $selisih = $avgMadura - $avgJatim;

            $klasterMaduraPerVarietas[] = [
                'varietas' => $varietas,
                'rata_rata_madura_rp_kg' => $avgMadura,
                'rata_rata_jatim_rp_kg' => $avgJatim,
                'selisih_rp_kg' => $selisih,
                'selisih_persen' => $avgJatim > 0 ? round(($selisih / $avgJatim) * 100, 1) : 0.0,
            ];
        }

        $klasterMaduraWilayah = collect(self::MADURA_KABUPATEN)
            ->map(function ($kab) use ($maduraRows) {
                $subset = $maduraRows->where('kabupaten_kota', $kab)->values();
                if ($subset->isEmpty()) {
                    return null;
                }

                return [
                    'kabupaten_kota' => $kab,
                    'rata_rata_rp_kg' => (int) round((float) $subset->avg('harga_rp_kg'), 0),
                    'harga_per_varietas' => $subset->pluck('harga_rp_kg', 'varietas_tembakau')->map(fn ($v) => (int) $v)->all(),
                ];
            })
            ->filter()
            ->values()
            ->all();

        return response()->json([
            'meta' => [
                'sumber' => 'Open Data Provinsi Jawa Timur (Dinas Perkebunan)',
                'provinsi' => 'Jawa Timur',
                'periode' => $periods,
                'total_baris' => $rows->count(),
                'total_kabupaten_kota' => $rows->pluck('kabupaten_kota')->unique()->count(),
                'total_varietas' => count($varietasList),
            ],
            'ringkasan_varietas' => $ringkasanVarietas,
            'perbandingan_kabupaten' => $perbandinganKabupaten,
            'klaster_madura' => [
                'rata_rata_madura_rp_kg' => (int) round((float) $maduraRows->avg('harga_rp_kg'), 0),
                'rata_rata_jatim_rp_kg' => (int) round((float) $rows->avg('harga_rp_kg'), 0),
                'perbandingan_varietas' => $klasterMaduraPerVarietas,
                'detail_wilayah' => $klasterMaduraWilayah,
            ],
        ], 200, [], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    }
}
