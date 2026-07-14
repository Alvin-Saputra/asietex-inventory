<?php

namespace Database\Seeders;

use App\Models\Supplier;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SupplierSeeder extends Seeder
{
    public function run(): void
    {
        Supplier::create([
            'name' => 'PT Maju Tekstil',
            'phone' => '081112223334',
            'address' => 'Jl. Industri Raya No. 10, Bandung',
        ]);

        Supplier::create([
            'name' => 'CV Benang Emas',
            'phone' => '089998887776',
            'address' => 'Jl. Sudirman No. 45, Jakarta',
        ]);
    }
}