<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Kopi', 'slug' => 'kopi', 'description' => 'Berbagai jenis kopi'],
            ['name' => 'Non-Kopi', 'slug' => 'non-kopi', 'description' => 'Minuman tanpa kopi'],
            ['name' => 'Makanan', 'slug' => 'makanan', 'description' => 'Snack dan makanan ringan'],
            ['name' => 'Dessert', 'slug' => 'dessert', 'description' => 'Pencuci mulut'],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(
                ['slug' => $category['slug']], // Cari berdasarkan slug
                $category // Data yang akan dibuat jika tidak ditemukan
            );
        }
    }
}