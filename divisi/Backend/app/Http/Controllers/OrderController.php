<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\ProductReview;
use App\Models\Shipment;
use App\Models\Stock;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    private const METODE = ['Transfer Bank', 'E-Wallet', 'QRIS'];

    // ---------- Hak akses ----------
    private function canBuy(): bool
    {
        return in_array(auth()->user()->role, ['pengepul', 'pabrik', 'admin']);
    }

    private function isAdmin(): bool
    {
        return auth()->user()->role === 'admin';
    }

    private function isBuyer(Order $order): bool
    {
        return $order->buyer_id === auth()->id();
    }

    private function isSeller(Order $order): bool
    {
        $order->loadMissing('items.product');
        return $order->items->contains(fn ($i) => $i->product && $i->product->seller_id === auth()->id());
    }

    // ---------- Riwayat pesanan ----------
    public function index(Request $request)
    {
        $user = auth()->user();
        $tab = $request->query('tab');

        $query = Order::with(['buyer', 'items.product.seller', 'payment', 'shipment'])->latest('id');

        if (! $this->isAdmin()) {
            if ($tab === 'pembelian') {
                $query->where('buyer_id', $user->id);
            } elseif ($tab === 'penjualan') {
                $query->whereHas('items.product', fn ($p) => $p->where('seller_id', $user->id));
            } else {
                $query->where(function ($q) use ($user) {
                    $q->where('buyer_id', $user->id)
                      ->orWhereHas('items.product', fn ($p) => $p->where('seller_id', $user->id));
                });
            }
        }

        $orders = $query->paginate(10)->withQueryString();

        return view('orders.index', compact('orders'));
    }

    // ---------- Form pesanan ----------
    public function create(Product $product)
    {
        abort_unless($this->canBuy(), 403, 'Peran Anda tidak dapat membuat pesanan.');
        abort_if($product->seller_id === auth()->id(), 403, 'Anda tidak dapat memesan produk sendiri.');

        $product->load('seller');
        $stok = (float) $product->stocks()->sum('quantity_kg');
        if ($stok < 1) {
            return redirect()->route('products.index')->with('error', 'Stok produk sedang habis.');
        }

        return view('orders.create', compact('product', 'stok'));
    }

    public function store(Request $request, Product $product)
    {
        abort_unless($this->canBuy(), 403, 'Peran Anda tidak dapat membuat pesanan.');
        abort_if($product->seller_id === auth()->id(), 403, 'Anda tidak dapat memesan produk sendiri.');

        $data = $request->validate(['quantity_kg' => ['required', 'numeric', 'min:1']]);
        $qty = (float) $data['quantity_kg'];

        try {
            $order = DB::transaction(function () use ($product, $qty) {
                $stok = (float) $product->stocks()->lockForUpdate()->sum('quantity_kg');
                if ($qty > $stok) {
                    throw new \RuntimeException('Stok tidak cukup. Tersedia ' . number_format($stok, 0, ',', '.') . ' kg.');
                }

                $price = (float) $product->price_per_kg;
                $subtotal = round($qty * $price, 2);
                $prefix = 'TBK-' . now()->format('Ymd') . '-';
                $seq = ((int) Order::max('id')) + 1;
                while (Order::where('order_code', $prefix . str_pad($seq, 3, '0', STR_PAD_LEFT))->exists()) {
                    $seq++;
                }

                $order = Order::create([
                    'buyer_id' => auth()->id(),
                    'order_code' => $prefix . str_pad($seq, 3, '0', STR_PAD_LEFT),
                    'total_price' => $subtotal,
                    'status' => 'menunggu',
                    'ordered_at' => now(),
                ]);

                $order->items()->create([
                    'product_id' => $product->id,
                    'quantity_kg' => $qty,
                    'price_per_kg' => $price,
                    'subtotal' => $subtotal,
                ]);

                return $order;
            });
        } catch (\RuntimeException $e) {
            return back()->withErrors(['quantity_kg' => $e->getMessage()])->withInput();
        }

        return redirect()->route('orders.show', $order)->with('success', 'Pesanan dibuat. Silakan lakukan pembayaran.');
    }

    // ---------- Detail ----------
    public function show(Order $order)
    {
        abort_unless($this->isBuyer($order) || $this->isSeller($order) || $this->isAdmin(), 403);

        $order->load(['buyer', 'items.product.seller', 'payment', 'shipment']);
        if (Schema::hasTable('product_reviews')) {
            $order->load('reviews');
        }

        return view('orders.show', [
            'order' => $order,
            'isBuyer' => $this->isBuyer($order),
            'isSeller' => $this->isSeller($order),
            'isAdmin' => $this->isAdmin(),
            'metode' => self::METODE,
        ]);
    }

    // ---------- Pembayaran (simulasi, tanpa payment gateway) ----------
    public function pay(Request $request, Order $order)
    {
        abort_unless($this->isBuyer($order) || $this->isAdmin(), 403);

        $data = $request->validate(['method' => ['required', Rule::in(self::METODE)]]);

        try {
            DB::transaction(function () use ($order, $data) {
                $o = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();
                if ($o->status !== 'menunggu') {
                    throw new \RuntimeException('Pesanan ini tidak dapat dibayar (status: ' . $o->status . ').');
                }

                $o->load('items');
                foreach ($o->items as $item) {
                    $this->kurangiStok($item->product_id, (float) $item->quantity_kg);
                }

                Payment::create([
                    'order_id' => $o->id,
                    'method' => $data['method'],
                    'amount' => $o->total_price,
                    'status' => 'berhasil',
                    'paid_at' => now(),
                ]);

                $o->update(['status' => 'dibayar']);
            });
        } catch (\RuntimeException $e) {
            return back()->withErrors(['order' => $e->getMessage()]);
        }

        return redirect()->route('orders.show', $order)->with('success', 'Pembayaran berhasil dikonfirmasi.');
    }

    // Stok dikurangi dari batch terlama (FIFO)
    private function kurangiStok(int $productId, float $butuh): void
    {
        $stocks = Stock::where('product_id', $productId)
            ->where('quantity_kg', '>', 0)
            ->orderBy('harvest_date')->orderBy('id')
            ->lockForUpdate()
            ->get();

        if ($stocks->sum(fn ($s) => (float) $s->quantity_kg) < $butuh) {
            throw new \RuntimeException('Stok produk tidak mencukupi saat pembayaran.');
        }

        foreach ($stocks as $s) {
            if ($butuh <= 0) {
                break;
            }
            $ambil = min((float) $s->quantity_kg, $butuh);
            $s->update(['quantity_kg' => round((float) $s->quantity_kg - $ambil, 2)]);
            $butuh = round($butuh - $ambil, 2);
        }
    }

    // ---------- Pengiriman (penjual) ----------
    public function ship(Request $request, Order $order)
    {
        abort_unless($this->isSeller($order) || $this->isAdmin(), 403);

        $data = $request->validate([
            'courier' => ['required', 'string', 'max:100'],
            'tracking_no' => ['nullable', 'string', 'max:100'],
        ]);

        try {
            DB::transaction(function () use ($order, $data) {
                $o = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();
                if ($o->status !== 'dibayar') {
                    throw new \RuntimeException('Pesanan hanya dapat dikirim setelah dibayar.');
                }

                Shipment::create([
                    'order_id' => $o->id,
                    'courier' => $data['courier'],
                    'tracking_no' => $data['tracking_no'] ?? null,
                    'status' => 'dikirim',
                ]);

                $o->update(['status' => 'dikirim']);
            });
        } catch (\RuntimeException $e) {
            return back()->withErrors(['order' => $e->getMessage()]);
        }

        return redirect()->route('orders.show', $order)->with('success', 'Pesanan ditandai sudah dikirim.');
    }

    // ---------- Konfirmasi terima (pembeli) ----------
    public function receive(Order $order)
    {
        abort_unless($this->isBuyer($order) || $this->isAdmin(), 403);

        try {
            DB::transaction(function () use ($order) {
                $o = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();
                if ($o->status !== 'dikirim') {
                    throw new \RuntimeException('Pesanan belum dalam status dikirim.');
                }

                Shipment::where('order_id', $o->id)->update([
                    'status' => 'diterima',
                    'delivered_at' => now(),
                ]);

                $o->update(['status' => 'selesai']);
            });
        } catch (\RuntimeException $e) {
            return back()->withErrors(['order' => $e->getMessage()]);
        }

        return redirect()->route('orders.show', $order)->with('success', 'Pesanan selesai. Terima kasih.');
    }

    // ---------- Pembatalan (sebelum dibayar) ----------
    public function cancel(Order $order)
    {
        abort_unless($this->isBuyer($order) || $this->isAdmin(), 403);

        try {
            DB::transaction(function () use ($order) {
                $o = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();
                if ($o->status !== 'menunggu') {
                    throw new \RuntimeException('Hanya pesanan yang belum dibayar yang dapat dibatalkan.');
                }

                $o->update(['status' => 'dibatalkan']);
            });
        } catch (\RuntimeException $e) {
            return back()->withErrors(['order' => $e->getMessage()]);
        }

        return redirect()->route('orders.show', $order)->with('success', 'Pesanan dibatalkan.');
    }

    // ---------- Penilaian Bintang Produk (setelah selesai) ----------
    public function review(Request $request, Order $order)
    {
        abort_unless($this->isBuyer($order) || $this->isAdmin(), 403);

        if ($order->status !== 'selesai') {
            return back()->withErrors(['order' => 'Penilaian hanya dapat diberikan untuk pesanan yang sudah selesai.']);
        }

        $order->loadMissing('items');
        $productIds = $order->items->pluck('product_id')->all();

        $data = $request->validate([
            'product_id' => ['required', 'integer', Rule::in($productIds)],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string', 'max:500'],
        ]);

        ProductReview::updateOrCreate(
            [
                'order_id' => $order->id,
                'product_id' => $data['product_id'],
            ],
            [
                'buyer_id' => $order->buyer_id,
                'rating' => $data['rating'],
                'comment' => $data['comment'] ?? null,
            ]
        );

        return redirect()->route('orders.show', $order)->with('success', 'Penilaian bintang berhasil disimpan.');
    }
}
