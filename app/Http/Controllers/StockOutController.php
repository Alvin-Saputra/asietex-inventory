<?php

namespace App\Http\Controllers;

use App\Models\StockOut;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockOutController extends Controller
{

    public function index()
    {
    
        $stockOuts = StockOut::with('productRelations')
            ->latest()
            ->paginate(10);

        return view('stock-outs.index', compact('stockOuts'));
    }

    
    public function create()
    {
        // Ambil semua produk untuk pilihan dropdown di form
        $products = Product::all();
        return view('stock-outs.create', compact('products'));
    }

   
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity'   => 'required|integer|min:1',
            'date'       => 'required|date',
            'note'       => 'nullable|string',
        ]);

       
        $product = Product::findOrFail($request->product_id);

     
        if ($product->stock < $request->quantity) {
            return redirect()->back()
                ->withInput()
                ->with('error', "Stok tidak mencukupi! Stok saat ini untuk {$product->name} adalah {$product->stock}.");
        }

    
        DB::transaction(function () use ($request, $product) {
            StockOut::create([
                'product_id' => $request->product_id,
                'quantity'   => $request->quantity,
                'date'       => $request->date,
                'note'       => $request->note,
            ]);

        
            $product->decrement('stock', $request->quantity);
        });

        return redirect()->route('stock-outs.index')
            ->with('success', 'Transaksi barang keluar berhasil dicatat dan stok produk telah berkurang!');
    }

  
    public function show(StockOut $stockOut)
    {
        $stockOut->load('productRelations');
        return view('stock-outs.show', compact('stockOut'));
    }

   
    public function destroy(StockOut $stockOut)
    {
    
        DB::transaction(function () use ($stockOut) {
            $product = Product::findOrFail($stockOut->product_id);

           
            $product->increment('stock', $stockOut->quantity);

           
            $stockOut->delete();
        });

        return redirect()->route('stock-outs.index')
            ->with('success', 'Transaksi barang keluar berhasil dihapus dan stok produk telah dikembalikan!');
    }
}