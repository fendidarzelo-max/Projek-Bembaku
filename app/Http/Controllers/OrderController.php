<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Shipment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $tab = $request->get('tab', 'semua');

        $query = Order::with(['buyer', 'items.product.seller', 'payment', 'shipment'])->latest();

        if ($user && $user->role !== 'admin') {
            $query->where(function ($q) use ($user, $tab) {
                if ($tab === 'pembelian') {
                    $q->where('buyer_id', $user->id);
                } elseif ($tab === 'penjualan') {
                    $q->whereHas('items.product', fn ($p) => $p->where('seller_id', $user->id));
                } else {
                    $q->where('buyer_id', $user->id)
                      ->orWhereHas('items.product', fn ($p) => $p->where('seller_id', $user->id));
                }
            });
        } elseif ($tab === 'pembelian' && $user) {
            $query->where('buyer_id', $user->id);
        }

        $orders = $query->paginate(10)->withQueryString();

        return view('orders.index', compact('orders', 'tab'));
    }

    public function create(Product $product)
    {
        $user = Auth::user();

        if ((int) $product->seller_id === (int) $user->id) {
            return redirect()->route('products.index')
                ->with('error', 'Anda tidak dapat memesan produk milik Anda sendiri.');
        }

        $availableStock = $this->getAvailableStock($product);

        if ($availableStock <= 0) {
            return redirect()->route('products.index')
                ->with('error', 'Stok produk sedang kosong.');
        }

        return view('orders.create', compact('product', 'availableStock'));
    }

    public function store(Request $request, Product $product)
    {
        $user = Auth::user();

        if ((int) $product->seller_id === (int) $user->id) {
            return back()->withInput()
                ->with('error', 'Anda tidak dapat memesan produk milik Anda sendiri.');
        }

        $availableStock = $this->getAvailableStock($product);

        $validated = $request->validate([
            'quantity' => ['required', 'numeric', 'min:0.1', 'max:' . max($availableStock, 0)],
        ], [
            'quantity.required' => 'Jumlah pesanan wajib diisi.',
            'quantity.min'      => 'Jumlah pesanan minimal 0,1 kg.',
            'quantity.max'      => 'Jumlah pesanan melebihi stok tersedia (' . $availableStock . ' kg).',
        ]);

        $qty = (float) $validated['quantity'];
        $price = (float) ($product->price_per_kg ?? $product->price ?? 0);
        $subtotal = $qty * $price;

        $order = DB::transaction(function () use ($user, $product, $qty, $price, $subtotal) {
            $orderCode = 'TBK-' . now()->format('Ymd') . '-' . str_pad((string) ((Order::max('id') ?? 0) + 1), 3, '0', STR_PAD_LEFT);

            $order = Order::create([
                'buyer_id'    => $user->id,
                'order_code'  => $orderCode,
                'total_price' => $subtotal,
                'status'      => 'menunggu',
                'ordered_at'  => now(),
            ]);

            OrderItem::create([
                'order_id'   => $order->id,
                'product_id' => $product->id,
                'quantity'   => $qty,
                'price'      => $price,
                'subtotal'   => $subtotal,
            ]);

            return $order;
        });

        return redirect()->route('orders.show', $order->id)
            ->with('success', 'Pesanan ' . $order->order_code . ' berhasil dibuat. Silakan lakukan pembayaran.');
    }

    public function show(Order $order)
    {
        $order->load(['buyer', 'items.product.seller', 'payment', 'shipment']);

        return view('orders.show', compact('order'));
    }

    public function pay(Request $request, Order $order)
    {
        $currentStatus = strtolower((string) $order->status);

        if ($currentStatus !== 'menunggu') {
            return redirect()->route('orders.show', $order->id)
                ->with('error', 'Pembayaran hanya dapat dikonfirmasi untuk pesanan berstatus menunggu.');
        }

        $validated = $request->validate([
            'method' => ['required', 'in:Transfer Bank,E-Wallet,QRIS'],
        ]);

        DB::transaction(function () use ($order, $validated) {
            // Potong stok FIFO dari batch stok produk jika relasi stocks tersedia
            foreach ($order->items as $item) {
                $remaining = (float) $item->quantity;
                $batches = DB::table('stocks')
                    ->where('product_id', $item->product_id)
                    ->where('quantity', '>', 0)
                    ->orderBy('created_at')
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get();

                foreach ($batches as $batch) {
                    if ($remaining <= 0) {
                        break;
                    }
                    $deduct = min((float) $batch->quantity, $remaining);
                    DB::table('stocks')
                        ->where('id', $batch->id)
                        ->update([
                            'quantity'   => (float) $batch->quantity - $deduct,
                            'updated_at' => now(),
                        ]);
                    $remaining -= $deduct;
                }
            }

            Payment::create([
                'order_id' => $order->id,
                'method'   => $validated['method'],
                'amount'   => $order->total_price,
                'status'   => 'berhasil',
                'paid_at'  => now(),
            ]);

            $order->update([
                'status' => 'dibayar',
            ]);
        });

        return redirect()->route('orders.show', $order->id)
            ->with('success', 'Pembayaran berhasil dikonfirmasi. Status pesanan kini dibayar.');
    }

    public function ship(Request $request, Order $order)
    {
        $currentStatus = strtolower((string) $order->status);

        if ($currentStatus !== 'dibayar') {
            return redirect()->route('orders.show', $order->id)
                ->with('error', 'Pengiriman hanya dapat diproses untuk pesanan berstatus dibayar.');
        }

        $validated = $request->validate([
            'courier'         => ['required', 'string', 'max:100'],
            'tracking_number' => ['required', 'string', 'max:100'],
        ], [
            'courier.required'         => 'Nama ekspedisi wajib diisi.',
            'tracking_number.required' => 'Nomor resi wajib diisi.',
        ]);

        DB::transaction(function () use ($order, $validated) {
            Shipment::updateOrCreate(
                ['order_id' => $order->id],
                [
                    'courier'         => $validated['courier'],
                    'tracking_number' => $validated['tracking_number'],
                    'status'          => 'dikirim',
                    'shipped_at'      => now(),
                ]
            );

            $order->update([
                'status' => 'dikirim',
            ]);
        });

        return redirect()->route('orders.show', $order->id)
            ->with('success', 'Pesanan ditandai sudah dikirim dengan resi ' . $validated['tracking_number'] . '.');
    }

    public function complete(Order $order)
    {
        $currentStatus = strtolower((string) $order->status);

        // Cek status SEBELUM mengubah status menjadi selesai
        if ($currentStatus !== 'dikirim') {
            return redirect()->route('orders.show', $order->id)
                ->with('error', 'Pesanan belum dalam status dikirim.');
        }

        DB::transaction(function () use ($order) {
            $order->update([
                'status' => 'selesai',
            ]);

            Shipment::where('order_id', $order->id)->update([
                'status'       => 'diterima',
                'delivered_at' => now(),
            ]);
        });

        return redirect()->route('orders.show', $order->id)
            ->with('success', 'Pesanan berhasil dikonfirmasi diterima dan berstatus selesai.');
    }

    public function cancel(Order $order)
    {
        $currentStatus = strtolower((string) $order->status);

        if ($currentStatus !== 'menunggu') {
            return redirect()->route('orders.show', $order->id)
                ->with('error', 'Hanya pesanan berstatus menunggu yang dapat dibatalkan.');
        }

        $order->update([
            'status' => 'dibatalkan',
        ]);

        return redirect()->route('orders.show', $order->id)
            ->with('success', 'Pesanan berhasil dibatalkan.');
    }

    private function getAvailableStock(Product $product): float
    {
        $stockSum = (float) DB::table('stocks')->where('product_id', $product->id)->sum('quantity');
        if ($stockSum > 0) {
            return $stockSum;
        }

        return (float) ($product->stock ?? 0);
    }
}