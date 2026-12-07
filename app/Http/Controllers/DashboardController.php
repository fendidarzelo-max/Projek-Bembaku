<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    // Pesanan yang dihitung sebagai transaksi sah (sudah dibayar ke atas)
    private const VALID = ['dibayar', 'dikirim', 'selesai'];

    public function index()
    {
        abort_if(auth()->user()?->role === 'petani', 403, 'Fitur Dashboard BI tidak tersedia untuk peran Petani.');

        // 1. Ringkasan (KPI)
        $kpi = DB::table('orders')
            ->whereIn('status', self::VALID)
            ->selectRaw('COALESCE(SUM(total_price),0) AS omzet, COUNT(*) AS jumlah_pesanan')
            ->first();

        $volume = DB::table('order_items AS oi')
            ->join('orders AS o', 'o.id', '=', 'oi.order_id')
            ->whereIn('o.status', self::VALID)
            ->selectRaw('COALESCE(SUM(oi.quantity_kg),0) AS volume, COALESCE(SUM(oi.subtotal)/NULLIF(SUM(oi.quantity_kg),0),0) AS harga_rata')
            ->first();

        // 2. Omzet per bulan
        $bulanan = DB::table('orders')
            ->whereIn('status', self::VALID)
            ->selectRaw("DATE_FORMAT(ordered_at,'%Y-%m') AS bulan, SUM(total_price) AS omzet, COUNT(*) AS jumlah")
            ->groupByRaw("DATE_FORMAT(ordered_at,'%Y-%m')")
            ->orderBy('bulan')
            ->get();

        // 3. Produk terlaris (berdasarkan volume kg)
        $produk = DB::table('order_items AS oi')
            ->join('orders AS o', 'o.id', '=', 'oi.order_id')
            ->join('products AS p', 'p.id', '=', 'oi.product_id')
            ->whereIn('o.status', self::VALID)
            ->selectRaw("CONCAT(p.name,' (',p.grade,')') AS produk, SUM(oi.quantity_kg) AS volume")
            ->groupBy('p.id', 'p.name', 'p.grade')
            ->orderByDesc('volume')
            ->limit(5)
            ->get();

        // 4. Komposisi status pesanan
        $status = DB::table('orders')
            ->selectRaw('status, COUNT(*) AS jumlah')
            ->groupBy('status')
            ->get();

        // 5. Kinerja pemasok (omzet per penjual)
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

        // 6. Harga rata-rata per kg per bulan
        $harga = DB::table('order_items AS oi')
            ->join('orders AS o', 'o.id', '=', 'oi.order_id')
            ->whereIn('o.status', self::VALID)
            ->selectRaw("DATE_FORMAT(o.ordered_at,'%Y-%m') AS bulan, COALESCE(SUM(oi.subtotal)/NULLIF(SUM(oi.quantity_kg),0),0) AS harga_rata")
            ->groupByRaw("DATE_FORMAT(o.ordered_at,'%Y-%m')")
            ->orderBy('bulan')
            ->get();

        return view('dashboard', compact('kpi', 'volume', 'bulanan', 'produk', 'status', 'pemasok', 'harga'));
    }
}
