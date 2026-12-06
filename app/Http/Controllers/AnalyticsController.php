<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class AnalyticsController extends Controller
{
    public function index()
    {
        $monthlyRows = DB::table('orders')
            ->join('order_items', 'orders.id', '=', 'order_items.order_id')
            ->whereIn(DB::raw('LOWER(orders.status)'), ['dibayar', 'dikirim', 'selesai'])
            ->select(
                DB::raw("DATE_FORMAT(COALESCE(orders.ordered_at, orders.created_at), '%Y-%m') as period"),
                DB::raw('SUM(order_items.subtotal) as revenue'),
                DB::raw('SUM(order_items.quantity) as volume_kg'),
                DB::raw('COUNT(DISTINCT orders.id) as total_orders')
            )
            ->groupBy('period')
            ->orderBy('period')
            ->get();

        $series = [];
        $prevRevenue = null;

        foreach ($monthlyRows as $row) {
            $rev = (float) $row->revenue;
            $vol = (float) $row->volume_kg;
            $growthPct = null;

            if ($prevRevenue !== null && $prevRevenue > 0) {
                $growthPct = round((($rev - $prevRevenue) / $prevRevenue) * 100, 2);
            }

            $series[] = [
                'period'     => $row->period,
                'revenue'    => $rev,
                'volume_kg'  => $vol,
                'orders'     => (int) $row->total_orders,
                'growth_pct' => $growthPct,
            ];

            $prevRevenue = $rev;
        }

        // Proyeksi periode berikutnya menggunakan Simple Moving Average (MA-3)
        $revenues = array_column($series, 'revenue');
        $volumes  = array_column($series, 'volume_kg');

        $maWindowRevenues = array_slice($revenues, -3);
        $maWindowVolumes  = array_slice($volumes, -3);

        $forecastRevenue = count($maWindowRevenues) ? array_sum($maWindowRevenues) / count($maWindowRevenues) : 0;
        $forecastVolume  = count($maWindowVolumes)  ? array_sum($maWindowVolumes)  / count($maWindowVolumes)  : 0;

        $topSeller = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->leftJoin('users', 'products.seller_id', '=', 'users.id')
            ->whereIn(DB::raw('LOWER(orders.status)'), ['dibayar', 'dikirim', 'selesai'])
            ->select(
                DB::raw("COALESCE(users.name, 'Pemasok') as seller_name"),
                DB::raw('SUM(order_items.subtotal) as omzet')
            )
            ->groupBy('products.seller_id', 'users.name')
            ->orderByDesc('omzet')
            ->first();

        return view('analytics.index', compact(
            'series',
            'forecastRevenue',
            'forecastVolume',
            'topSeller'
        ));
    }
}