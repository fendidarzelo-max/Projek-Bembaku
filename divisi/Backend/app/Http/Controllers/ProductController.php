<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ProductController extends Controller
{
    private function canSell(): bool
    {
        return in_array(auth()->user()->role, ['petani', 'pengepul', 'admin']);
    }

    private function canManage(Product $product): bool
    {
        $user = auth()->user();
        return $user->role === 'admin' || $product->seller_id === $user->id;
    }

    private function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'grade' => ['required', 'in:A,B,C'],
            'price_per_kg' => ['required', 'numeric', 'min:0'],
            'description' => ['nullable', 'string'],
            'stock_kg' => ['nullable', 'numeric', 'min:0'],
        ];
    }

    public function index(Request $request)
    {
        $query = Product::with('seller')->withSum('stocks', 'quantity_kg');
        if (Schema::hasTable('product_reviews')) {
            $query->withAvg('reviews', 'rating')->withCount('reviews');
        }

        if ($request->filled('q')) {
            $query->where('name', 'like', '%' . $request->q . '%');
        }
        if ($request->filled('grade')) {
            $query->where('grade', $request->grade);
        }

        $products = $query->orderBy('id')->paginate(10)->withQueryString();

        return view('products.index', compact('products'));
    }

    public function create()
    {
        abort_unless($this->canSell(), 403, 'Peran Anda tidak dapat menjual produk.');
        return view('products.form', ['product' => new Product()]);
    }

    public function store(Request $request)
    {
        abort_unless($this->canSell(), 403, 'Peran Anda tidak dapat menjual produk.');
        $data = $request->validate($this->rules());
        $stockKg = (float) ($data['stock_kg'] ?? 0);
        unset($data['stock_kg']);
        $data['seller_id'] = auth()->id();

        DB::transaction(function () use ($data, $stockKg) {
            $product = Product::create($data);
            if ($stockKg > 0) {
                $product->stocks()->create([
                    'quantity_kg' => $stockKg,
                    'harvest_date' => now()->toDateString(),
                    'location' => auth()->user()->address,
                ]);
            }
        });

        return redirect()->route('products.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Product $product)
    {
        abort_unless($this->canManage($product), 403);
        return view('products.form', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        abort_unless($this->canManage($product), 403);
        $data = $request->validate($this->rules());
        $stockKg = (float) ($data['stock_kg'] ?? 0);
        unset($data['stock_kg']);

        DB::transaction(function () use ($product, $data, $stockKg) {
            $product->update($data);
            if ($stockKg > 0) {
                $product->stocks()->create([
                    'quantity_kg' => $stockKg,
                    'harvest_date' => now()->toDateString(),
                    'location' => $product->seller?->address,
                ]);
            }
        });

        return redirect()->route('products.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product)
    {
        abort_unless($this->canManage($product), 403);

        if ($product->orderItems()->exists()) {
            return back()->with('error', 'Produk tidak dapat dihapus karena sudah memiliki riwayat pesanan.');
        }

        try {
            $product->delete();
        } catch (QueryException) {
            return back()->with('error', 'Produk tidak dapat dihapus karena masih terkait dengan data pesanan.');
        }

        return redirect()->route('products.index')->with('success', 'Produk berhasil dihapus.');
    }
}
