<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class SpkController extends Controller
{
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
        } else {
            $rawWeights = [
                'c1' => max(0, (float) $request->input('c1', $this->defaultWeights['c1'])),
                'c2' => max(0, (float) $request->input('c2', $this->defaultWeights['c2'])),
                'c3' => max(0, (float) $request->input('c3', $this->defaultWeights['c3'])),
                'c4' => max(0, (float) $request->input('c4', $this->defaultWeights['c4'])),
            ];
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

        $rankedSuppliers = $this->calculateSaw($weights);

        return view('spk.index', compact('rankedSuppliers', 'rawWeights', 'weights', 'totalRaw'));
    }

    public function apiSuppliers(Request $request)
    {
        $weights = [
            'c1' => 0.30,
            'c2' => 0.25,
            'c3' => 0.25,
            'c4' => 0.20,
        ];

        return response()->json([
            'method'  => 'SAW (Simple Additive Weighting)',
            'weights' => $weights,
            'data'    => $this->calculateSaw($weights),
        ], 200, [], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    }

    private function calculateSaw(array $weights): array
    {
        $priceCol = $this->resolvePriceColumn();
        $productStockCol = $this->resolveNumericColumn('products', [
            'stock_kg', 'stock', 'stok', 'kg', 'berat', 'berat_kg', 'weight_kg',
            'quantity', 'qty', 'jumlah', 'kuantitas', 'volume', 'sisa_stok',
        ]);

        $priceExpr = $priceCol !== null
            ? "COALESCE(products.`{$priceCol}`, 0)"
            : '0';

        $productStockExpr = $productStockCol !== null
            ? "COALESCE(products.`{$productStockCol}`, 0)"
            : '0';

        $selects = [
            'products.id as product_id',
            'products.name as product_name',
            'products.grade',
            DB::raw("{$priceExpr} as price_per_kg"),
            'products.seller_id',
            'users.name as seller_name',
            'users.role as seller_role',
            DB::raw("{$productStockExpr} as product_stock"),
        ];

        $query = DB::table('products')
            ->leftJoin('users', 'products.seller_id', '=', 'users.id')
            ->select($selects);

        if (Schema::hasTable('users') && Schema::hasColumn('users', 'role')) {
            $query->whereIn(DB::raw('LOWER(COALESCE(users.role, ""))'), ['petani', 'pengepul', 'supplier', 'pemasok']);
        }

        $products = $query->get();

        if ($products->isEmpty()) {
            return [];
        }

        $stockColumn = $this->resolveStockColumn();
        if ($stockColumn !== null) {
            $stockByProduct = DB::table('stocks')
                ->select('product_id', DB::raw("COALESCE(SUM(`{$stockColumn}`), 0) as total_stock"))
                ->groupBy('product_id')
                ->pluck('total_stock', 'product_id');
        } else {
            $stockByProduct = collect();
        }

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
            $gradeScore = $this->gradeToScore($row->grade);
            $price = max((float) ($row->price_per_kg ?? 0), 1);

            $batchStock = (float) ($stockByProduct[$row->product_id] ?? 0);
            $directStock = (float) ($row->product_stock ?? 0);
            $stock = $batchStock > 0 ? $batchStock : $directStock;

            $stat = $orderStatsBySeller[$sellerId] ?? null;
            $activeOrders = (int) ($stat->active_orders ?? 0);
            $validOrders = (int) ($stat->valid_orders ?? 0);
            $reliability = $activeOrders > 0 ? ($validOrders / $activeOrders) : 0.80;

            if (!isset($grouped[$sellerId])) {
                $grouped[$sellerId] = [
                    'seller_id'    => $sellerId,
                    'seller_name'  => $row->seller_name ?? ('Pemasok #' . $sellerId),
                    'seller_role'  => $row->seller_role ?? 'pemasok',
                    'products'     => [],
                    'c1_list'      => [],
                    'c2_list'      => [],
                    'c3_stock_sum' => 0.0,
                    'c4_ratio'     => $reliability,
                ];
            }

            $grouped[$sellerId]['products'][] = $row->product_name . ' (' . ($row->grade ?? '-') . ')';
            $grouped[$sellerId]['c1_list'][] = $gradeScore;
            $grouped[$sellerId]['c2_list'][] = $price;
            $grouped[$sellerId]['c3_stock_sum'] += $stock;
        }

        $alternatives = [];
        foreach ($grouped as $item) {
            $c1 = count($item['c1_list']) ? array_sum($item['c1_list']) / count($item['c1_list']) : 1.0;
            $c2 = count($item['c2_list']) ? array_sum($item['c2_list']) / count($item['c2_list']) : 1.0;
            $c3 = max($item['c3_stock_sum'], 0.0);
            $c4 = max(min($item['c4_ratio'], 1.0), 0.0);

            $alternatives[] = [
                'seller_id'      => $item['seller_id'],
                'seller_name'    => $item['seller_name'],
                'seller_role'    => $item['seller_role'],
                'product_list'   => implode(', ', array_unique($item['products'])),
                'c1_grade'       => round($c1, 2),
                'c2_price'       => round($c2, 0),
                'c3_stock'       => round($c3, 2),
                'c4_reliability' => round($c4 * 100, 1),
                'c4_raw'         => $c4,
            ];
        }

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
            $alt['recommendation'] = $index === 0 ? 'Direkomendasikan Utama' : ($index <= 2 ? 'Alternatif Layak' : 'Evaluasi Lanjutan');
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

    private function resolvePriceColumn(): ?string
    {
        return $this->resolveNumericColumn('products', [
            'price_per_kg', 'harga_per_kg', 'price', 'harga', 'unit_price', 'harga_satuan',
        ]);
    }

    private function resolveStockColumn(): ?string
    {
        return $this->resolveNumericColumn('stocks', [
            'quantity', 'stock_kg', 'qty', 'jumlah', 'kuantitas', 'stok', 'stock',
            'kg', 'berat', 'berat_kg', 'weight_kg', 'amount', 'volume',
            'remaining_quantity', 'remaining_qty', 'remaining_kg', 'sisa_stok',
        ]);
    }

    private function resolveNumericColumn(string $table, array $candidates): ?string
    {
        if (!Schema::hasTable($table)) {
            return null;
        }

        foreach ($candidates as $col) {
            if (Schema::hasColumn($table, $col)) {
                return $col;
            }
        }

        $columns = Schema::getColumnListing($table);
        foreach ($columns as $col) {
            $lower = strtolower($col);
            if (
                in_array($col, ['id', 'product_id', 'order_id', 'user_id', 'seller_id', 'buyer_id'], true)
                || str_ends_with($lower, '_id')
                || str_ends_with($lower, '_at')
            ) {
                continue;
            }
            if (
                str_contains($lower, 'kg')
                || str_contains($lower, 'berat')
                || str_contains($lower, 'weight')
                || str_contains($lower, 'stok')
                || str_contains($lower, 'stock')
                || str_contains($lower, 'qty')
                || str_contains($lower, 'quant')
                || str_contains($lower, 'jumlah')
                || str_contains($lower, 'vol')
            ) {
                return $col;
            }
        }

        return null;
    }
}