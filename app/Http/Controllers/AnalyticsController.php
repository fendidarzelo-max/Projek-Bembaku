<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AnalyticsController extends Controller
{
    public function index()
    {
        abort_if(auth()->user()?->role === 'petani', 403, 'Fitur Analisis BA tidak tersedia untuk peran Petani.');

        $qtyCol = $this->resolveOrderItemQtyColumn();
        $subtotalExpr = $this->resolveSubtotalExpression($qtyCol);
        $dateExpr = $this->resolveDateExpression();

        $qtyExpr = $qtyCol !== null
            ? "SUM(COALESCE(order_items.`{$qtyCol}`, 0))"
            : 'SUM(0)';

        $monthlyRows = DB::table('orders')
            ->join('order_items', 'orders.id', '=', 'order_items.order_id')
            ->whereIn(DB::raw('LOWER(orders.status)'), ['dibayar', 'dikirim', 'selesai'])
            ->select(
                DB::raw("DATE_FORMAT({$dateExpr}, '%Y-%m') as period"),
                DB::raw("{$subtotalExpr} as revenue"),
                DB::raw("{$qtyExpr} as volume_kg"),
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
                DB::raw("{$subtotalExpr} as omzet")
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

    private function resolveOrderItemQtyColumn(): ?string
    {
        if (!Schema::hasTable('order_items')) {
            return null;
        }

        $candidates = [
            'quantity_kg', 'qty', 'weight_kg', 'berat_kg', 'kg', 'berat',
            'quantity', 'jumlah', 'kuantitas', 'stock_kg', 'volume', 'amount', 'total_kg',
        ];

        foreach ($candidates as $col) {
            if (Schema::hasColumn('order_items', $col)) {
                return $col;
            }
        }

        return null;
    }

    private function resolveSubtotalExpression(?string $qtyCol): string
    {
        if (Schema::hasColumn('order_items', 'subtotal')) {
            return 'SUM(COALESCE(order_items.subtotal, 0))';
        }

        if (Schema::hasColumn('order_items', 'total_price')) {
            return 'SUM(COALESCE(order_items.total_price, 0))';
        }

        if (Schema::hasColumn('order_items', 'total_harga')) {
            return 'SUM(COALESCE(order_items.total_harga, 0))';
        }

        $priceCol = null;
        foreach (['price_per_kg', 'harga_per_kg', 'price', 'harga', 'unit_price'] as $col) {
            if (Schema::hasColumn('order_items', $col)) {
                $priceCol = $col;
                break;
            }
        }

        if ($priceCol !== null && $qtyCol !== null) {
            return "SUM(COALESCE(order_items.`{$priceCol}`, 0) * COALESCE(order_items.`{$qtyCol}`, 0))";
        }

        if ($priceCol !== null) {
            return "SUM(COALESCE(order_items.`{$priceCol}`, 0))";
        }

        return 'SUM(0)';
    }

    private function resolveDateExpression(): string
    {
        $hasOrderedAt = Schema::hasColumn('orders', 'ordered_at');
        $hasCreatedAt = Schema::hasColumn('orders', 'created_at');

        if ($hasOrderedAt && $hasCreatedAt) {
            return 'COALESCE(orders.ordered_at, orders.created_at)';
        }

        if ($hasOrderedAt) {
            return 'orders.ordered_at';
        }

        if ($hasCreatedAt) {
            return 'orders.created_at';
        }

        return 'NOW()';
    }
}