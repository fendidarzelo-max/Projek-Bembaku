<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

/**
 * Endpoint data (JSON) untuk modul SPK dan BA.
 */
class DataController extends Controller
{
    private const VALID = ['dibayar', 'dikirim', 'selesai'];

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

    /** Omzet dan volume per bulan (untuk BA: tren dan prediksi). */
    public function penjualanBulanan()
    {
        abort_if(auth()->user()?->role === 'petani', 403, 'Data BA tidak tersedia untuk peran Petani.');

        $rows = DB::table('orders AS o')
            ->join('order_items AS oi', 'oi.order_id', '=', 'o.id')
            ->whereIn('o.status', self::VALID)
            ->selectRaw("DATE_FORMAT(o.ordered_at,'%Y-%m') AS bulan, SUM(oi.subtotal) AS omzet, SUM(oi.quantity_kg) AS volume_kg, COUNT(DISTINCT o.id) AS jumlah_pesanan")
            ->groupByRaw("DATE_FORMAT(o.ordered_at,'%Y-%m')")
            ->orderBy('bulan')
            ->get();

        return response()->json(['data' => $rows], 200, [], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    }
}
