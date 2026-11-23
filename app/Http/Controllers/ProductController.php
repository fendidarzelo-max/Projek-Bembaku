<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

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
        ];
    }

    public function index(Request $request)
    {
        $query = Product::with('seller')->withSum('stocks', 'quantity_kg');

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
        $data['seller_id'] = auth()->id();
        Product::create($data);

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
        $product->update($request->validate($this->rules()));

        return redirect()->route('products.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product)
    {
        abort_unless($this->canManage($product), 403);
        $product->delete();

        return redirect()->route('products.index')->with('success', 'Produk berhasil dihapus.');
    }
}
