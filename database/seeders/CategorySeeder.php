<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        // Menggunakan array untuk membuat beberapa data sekaligus
        $categories = [
            [
                'name' => 'Kain Katun',
                'description' => 'Bahan dasar kain katun berbagai warna',
            ],
            [
                'name' => 'Benang',
                'description' => 'Benang jahit dan benang obras',
            ],
            [
                'name' => 'Aksesoris',
                'description' => 'Kancing, resleting, dan pita',
            ]
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}