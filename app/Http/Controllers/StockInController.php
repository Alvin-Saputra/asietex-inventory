<?php

namespace App\Http\Controllers;

use App\Models\StockIn;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockInController extends Controller
{

    public function index()
    {

        $stockIns = StockIn::with('productRelations')
            ->latest()
            ->paginate(10);

        return view('stock-ins.index', compact('stockIns'));
    }


    public function create()
    {

        $products = Product::all();
        return view('stock-ins.create', compact('products'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity'   => 'required|integer|min:1',
            'date'       => 'required|date',
            'note'       => 'nullable|string',
        ]);


        DB::transaction(function () use ($request) {
            StockIn::create([
                'product_id' => $request->product_id,
                'quantity'   => $request->quantity,
                'date'       => $request->date,
                'note'       => $request->note,
            ]);


            $product = Product::findOrFail($request->product_id);
            $product->increment('stock', $request->quantity);
        });

        return redirect()->route('stock-ins.index')
            ->with('success', 'Transaksi barang masuk berhasil dicatat dan stok produk telah bertambah!');
    }


    public function show(StockIn $stockIn)
    {
        $stockIn->load('productRelations');
        return view('stock-ins.show', compact('stockIn'));
    }

    public function edit(StockIn $stockIn)
    {
        $products = Product::all();

        return view('stock-ins.edit', compact('stockIn', 'products'));
    }


   public function update(Request $request, StockIn $stockIn)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity'   => 'required|integer|min:1',
            'date'       => 'required|date',
            'note'       => 'nullable|string',
        ]);

        try {
           
            DB::transaction(function () use ($request, $stockIn) {
              
                if ($request->product_id == $stockIn->product_id) {
                    $product = Product::findOrFail($request->product_id);
                  
                    $quantityDifference = $request->quantity - $stockIn->quantity;
                  
                    if (($product->stock + $quantityDifference) < 0) {
                        throw new \Exception('Perubahan digagalkan karena akan menyebabkan stok produk menjadi minus!');
                    }
                
                    if ($quantityDifference > 0) {
                        $product->increment('stock', $quantityDifference);
                    } elseif ($quantityDifference < 0) {
                        $product->decrement('stock', abs($quantityDifference));
                    }
                } 
            
                else {
                    $oldProduct = Product::findOrFail($stockIn->product_id);
                    $newProduct = Product::findOrFail($request->product_id);

                    if (($oldProduct->stock - $stockIn->quantity) < 0) {
                        throw new \Exception("Perubahan digagalkan! Pembatalan stok pada produk {$oldProduct->name} akan menyebabkannya minus.");
                    }

                    $oldProduct->decrement('stock', $stockIn->quantity);

                    $newProduct->increment('stock', $request->quantity);
                }

                $stockIn->update([
                    'product_id' => $request->product_id,
                    'quantity'   => $request->quantity,
                    'date'       => $request->date,
                    'note'       => $request->note,
                ]);
            });

            return redirect()->route('stock-ins.index')
                ->with('success', 'Transaksi barang masuk berhasil diperbarui dan stok produk telah disesuaikan!');

        } catch (\Exception $e) {
            return redirect()->route('stock-ins.index')
                ->with('error', $e->getMessage());
        }
    }

    public function destroy(StockIn $stockIn)
    {
        try {
            DB::transaction(function () use ($stockIn) {
                $product = Product::findOrFail($stockIn->product_id);

                if (($product->stock - $stockIn->quantity) < 0) {
                    throw new \Exception('Transaksi tidak dapat dihapus karena akan menyebabkan stok produk menjadi minus!');
                }

                $product->decrement('stock', $stockIn->quantity);

                $stockIn->delete();
            });

            return redirect()->route('stock-ins.index')
                ->with('success', 'Transaksi barang masuk berhasil dihapus dan stok produk telah disesuaikan!');

        } catch (\Exception $e) {
            return redirect()->route('stock-ins.index')
                ->with('error', $e->getMessage());
        }
    }
}
