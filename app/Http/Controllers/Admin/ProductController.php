<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::orderBy('id')->get();
        return view('admin.products', compact('products'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'flavor' => ['required', 'in:chicken,beef'],
            'price_per_pack' => ['required', 'integer', 'min:1000'],
            'stock_packs' => ['required', 'integer', 'min:0'],
            'description' => ['nullable', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $slugBase = Str::slug($data['name']);
        $slug = $slugBase . '-' . Str::lower(Str::random(4));

        Product::create([
            'name' => $data['name'],
            'slug' => $slug,
            'flavor' => $data['flavor'],
            'pcs_per_pack' => 10,
            'price_per_pack' => $data['price_per_pack'],
            'stock_packs' => $data['stock_packs'],
            'description' => $data['description'] ?? null,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return back()->with('success', 'Produk cilok berhasil ditambahkan.');
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'flavor' => ['required', 'in:chicken,beef'],
            'price_per_pack' => ['required', 'integer', 'min:1000'],
            'stock_packs' => ['required', 'integer', 'min:0'],
            'description' => ['nullable', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $product->update([
            'name' => $data['name'],
            'flavor' => $data['flavor'],
            'price_per_pack' => $data['price_per_pack'],
            'stock_packs' => $data['stock_packs'],
            'description' => $data['description'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ]);

        return back()->with('success', 'Data & stok produk berhasil diperbarui.');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return back()->with('success', 'Produk berhasil dihapus.');
    }
}