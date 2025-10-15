<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category');

        if ($request->has('search') && $request->search != '') {
            $query->where('nama_barang', 'LIKE', '%' . $request->search . '%')
                  ->orWhereHas('category', function($q) use ($request) {
                      $q->where('nama_kategori', 'LIKE', '%' . $request->search . '%');
                  });
        }

        $products = $query->paginate(10)->appends($request->only('search'));

        return view('products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::all(); // ✅ ambil semua kategori
        return view('products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'harga' => 'required|numeric',
            'stok' => 'required|integer',
            'category_id' => 'required|exists:categories,id', // ✅ tabel harus plural kalau di DB-mu namanya categories
        ]);

        Product::create($request->only(['nama_barang', 'harga', 'stok', 'category_id']));
        return redirect()->route('products.index')->with('success', 'Barang berhasil ditambahkan');
    }

    public function show(Product $product)
    {
        return view('products.show', compact('product'));
    }

    public function edit(Product $product)
    {
        $categories = Category::all(); // ✅
        return view('products.edit', compact('product', 'categories')); // ✅ konsisten
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'harga' => 'required|numeric',
            'stok' => 'required|integer',
            'category_id' => 'required|exists:categories,id',
        ]);

        $product->update($request->only(['nama_barang', 'harga', 'stok', 'category_id']));
        return redirect()->route('products.index')->with('success', 'Barang berhasil diupdate');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('products.index')->with('success', 'Barang berhasil dihapus');
    }
}
