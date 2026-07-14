<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Category;
use App\Models\Supplier;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // Mengambil data kategori dan supplier yang sudah ada di database
        $kategoriKatun = Category::where('name', 'Kain Katun')->first();
        $kategoriBenang = Category::where('name', 'Benang')->first();
        
        $supplierMaju = Supplier::where('name', 'PT Maju Tekstil')->first();
        $supplierEmas = Supplier::where('name', 'CV Benang Emas')->first();

        // Membuat produk dan menghubungkannya dengan ID yang didapat di atas
        Product::create([
            'category_id' => $kategoriKatun->id,
            'supplier_id' => $supplierMaju->id,
            'name' => 'Kain Katun Combed 30s Hitam',
            'stock' => 150,
            'price' => 45000,
        ]);

        Product::create([
            'category_id' => $kategoriBenang->id,
            'supplier_id' => $supplierEmas->id,
            'name' => 'Benang Jahit Poliester Putih',
            'stock' => 500,
            'price' => 15000,
        ]);
    }
}