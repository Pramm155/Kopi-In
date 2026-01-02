<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $menus = [
            [
                'name' => 'Kopi Susu Gula Aren',
                'slug' => 'kopi-susu-gula-aren',
                'category_id' => 1,
                'description' => 'Kopi dengan susu dan gula aren asli',
                'price' => 25000,
                'is_available' => true,
            ],
            [
                'name' => 'Americano',
                'slug' => 'americano',
                'category_id' => 1,
                'description' => 'Kopi hitam klasik',
                'price' => 18000,
                'is_available' => true,
            ],
            [
                'name' => 'Cappuccino',
                'slug' => 'cappuccino',
                'category_id' => 1,
                'description' => 'Kopi dengan busa susu tebal',
                'price' => 22000,
                'is_available' => true,
            ],
            [
                'name' => 'Matcha Latte',
                'slug' => 'matcha-latte',
                'category_id' => 2,
                'description' => 'Matcha asli dengan susu',
                'price' => 28000,
                'is_available' => true,
            ],
            [
                'name' => 'Chocolate Hazelnut',
                'slug' => 'chocolate-hazelnut',
                'category_id' => 2,
                'description' => 'Coklat dengan kacang hazelnut',
                'price' => 23000,
                'is_available' => true,
            ],
            [
                'name' => 'Croissant',
                'slug' => 'croissant',
                'category_id' => 3,
                'description' => 'Croissant mentega asli',
                'price' => 15000,
                'is_available' => true,
            ],
            [
                'name' => 'Tiramisu',
                'slug' => 'tiramisu',
                'category_id' => 4,
                'description' => 'Dessert Italia klasik',
                'price' => 35000,
                'is_available' => true,
            ],
        ];

        foreach ($menus as $menu) {
            Menu::create($menu);
        }
    }
}