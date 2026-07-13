<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Supplier;
use Illuminate\Http\Request;

class ProductController extends Controller
{

    public function index()
    {
        
        $products = Product::with(['categoryRelations', 'supplierRelations'])
            ->latest()
            ->paginate(10);

        return view('products.index', compact('products'));
    }

 
    public function create()
    {
        
        $categories = Category::all();
        $suppliers = Supplier::all();

        return view('products.create', compact('categories', 'suppliers'));
    }


    public function store(Request $request)
    {
       
        $request->validate([
            'category_id' => 'required|exists:categories,id', 
            'supplier_id' => 'required|exists:suppliers,id', 
            'name'        => 'required|string|max:255',
            'stock'       => 'required|integer|min:0',
            'price'       => 'required|numeric|min:0',
        ]);

       
        Product::create([
            'category_id' => $request->category_id,
            'supplier_id' => $request->supplier_id,
            'name'        => $request->name,
            'stock'       => $request->stock,
            'price'       => $request->price,
        ]);

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil ditambahkan!');
    }


    public function show(Product $product)
    {
       
        $product->load(['categoryRelations', 'supplierRelations']);
        
        return view('products.show', compact('product'));
    }

    public function edit(Product $product)
    {
        $categories = Category::all();
        $suppliers = Supplier::all();

        return view('products.edit', compact('product', 'categories', 'suppliers'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'supplier_id' => 'required|exists:suppliers,id',
            'name'        => 'required|string|max:255',
            'stock'       => 'required|integer|min:0',
            'price'       => 'required|numeric|min:0',
        ]);

        $product->update([
            'category_id' => $request->category_id,
            'supplier_id' => $request->supplier_id,
            'name'        => $request->name,
            'stock'       => $request->stock,
            'price'       => $request->price,
        ]);

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil diperbarui!');
    }


    public function destroy(Product $product)
    {
        if ($product->stockInRelations()->exists() || $product->stockOutRelations()->exists()) {
            return redirect()->route('products.index')
                ->with('error', 'Produk gagal dihapus karena memiliki riwayat transaksi barang masuk atau keluar!');
        }

        $product->delete();

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil dihapus!');
    }
}
