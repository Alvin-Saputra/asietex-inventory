<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockIn;
use App\Models\StockOut;
use App\Models\Supplier;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Menghitung total data langsung dari database menggunakan agregasi count()
        $totalProducts = Product::count();
        $totalSuppliers = Supplier::count();
        
        // Menghitung total transaksi berdasarkan jumlah record data
        $totalStockIns = StockIn::count();
        $totalStockOuts = StockOut::count();

        // Mengirimkan seluruh variabel statistik ke view dashboard
        return view('dashboard', compact(
            'totalProducts', 
            'totalSuppliers', 
            'totalStockIns', 
            'totalStockOuts'
        ));
    }
}
