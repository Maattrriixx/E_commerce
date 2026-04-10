<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    public function run()
    {
        $products = [
            [
                'id' => 1,
                'category_id' => 2,
                'name' => 'برغر',
                'image' => 'assets/img/products/burger.jpg',
                'description' => NULL,
                'price' => 1500,
                'quantity' => 50
            ],
            [
                'id' => 2,
                'category_id' => 3,
                'name' => 'مسكرة',
                'image' => 'assets/img/products/maskra3.jpg',
                'description' => NULL,
                'price' => 500,
                'quantity' => 20
            ],
            [
                'id' => 3,
                'category_id' => 3,
                'name' => 'شادو',
                'image' => 'assets/img/products/maskra1.jpg',
                'description' => NULL,
                'price' => 400,
                'quantity' => 20
            ],
            [
                'id' => 4,
                'category_id' => 2,
                'name' => 'سلطة',
                'image' => 'assets/img/products/salad.jpg',
                'description' => NULL,
                'price' => 200,
                'quantity' => NULL
            ],
            [
                'id' => 5,
                'category_id' => 2,
                'name' => 'بيتزا',
                'image' => 'assets/img/products/pitza.jpg',
                'description' => NULL,
                'price' => 900,
                'quantity' => NULL
            ],
            [
                'id' => 6,
                'category_id' => 2,
                'name' => 'منسف',
                'image' => 'assets/img/products/mansaf.jpg',
                'description' => NULL,
                'price' => 2000,
                'quantity' => NULL
            ],
            [
                'id' => 7,
                'category_id' => 3,
                'name' => 'ايلاينر',
                'image' => 'assets/img/products/maskra2.jpg',
                'description' => NULL,
                'price' => 350,
                'quantity' => 20
            ],
            [
                'id' => 8,
                'category_id' => 3,
                'name' => 'روج',
                'image' => 'assets/img/products/maskra3.jpg',
                'description' => NULL,
                'price' => 600,
                'quantity' => 20
            ],
            [
                'id' => 9,
                'category_id' => 4,
                'name' => 'سامسونج',
                'image' => 'assets/img/products/mob.jpg',
                'description' => NULL,
                'price' => 2200,
                'quantity' => 20
            ],
            [
                'id' => 10,
                'category_id' => 4,
                'name' => 'سامسونج',
                'image' => 'assets/img/products/mob1.jpg',
                'description' => NULL,
                'price' => 2300,
                'quantity' => 20
            ],
            [
                'id' => 11,
                'category_id' => 4,
                'name' => 'سامسونج',
                'image' => 'assets/img/products/mob2.jpg',
                'description' => NULL,
                'price' => 1570,
                'quantity' => 20
            ],
            [
                'id' => 12,
                'category_id' => 4,
                'name' => 'سامسونج',
                'image' => 'assets/img/products/mob3.jpg',
                'description' => NULL,
                'price' => 800,
                'quantity' => 20
            ],
            [
                'id' => 13,
                'category_id' => 5,
                'name' => 'ساعة حائط',
                'image' => 'assets/img/products/watch4.jpg',
                'description' => NULL,
                'price' => 500,
                'quantity' => 20
            ],
            [
                'id' => 14,
                'category_id' => 5,
                'name' => 'ساعة يد',
                'image' => 'assets/img/products/watch3.jpg',
                'description' => NULL,
                'price' => 255,
                'quantity' => 20
            ],
            [
                'id' => 15,
                'category_id' => 5,
                'name' => 'رولكس',
                'image' => 'assets/img/products/watch2.jpg',
                'description' => NULL,
                'price' => 2500,
                'quantity' => 20
            ],
            [
                'id' => 16,
                'category_id' => 5,
                'name' => 'ساعة بنات',
                'image' => 'assets/img/products/watch1.jpg',
                'description' => NULL,
                'price' => 1000,
                'quantity' => 20
            ],
            [
                'id' => 17,
                'category_id' => 6,
                'name' => 'حقيبة رسمية',
                'image' => 'assets/img/products/bag2.jpg',
                'description' => NULL,
                'price' => 500,
                'quantity' => 20
            ],
            [
                'id' => 18,
                'category_id' => 6,
                'name' => 'حقيبة اغراض',
                'image' => 'assets/img/products/bag1.jpg',
                'description' => NULL,
                'price' => 500,
                'quantity' => 20
            ],
            [
                'id' => 19,
                'category_id' => 6,
                'name' => 'حقيبة شبابية',
                'image' => 'assets/img/products/bag3.jpg',
                'description' => NULL,
                'price' => 500,
                'quantity' => 20
            ],
            [
                'id' => 20,
                'category_id' => 1,
                'name' => 'كانون',
                'image' => 'assets/img/products/camera1.jpg',
                'description' => NULL,
                'price' => 3000,
                'quantity' => 20
            ],
            [
                'id' => 21,
                'category_id' => 1,
                'name' => 'سوني',
                'image' => 'assets/img/products/camera2.jpg',
                'description' => NULL,
                'price' => 3500,
                'quantity' => 20
            ],
            [
                'id' => 22,
                'category_id' => 1,
                'name' => 'شاومي',
                'image' => 'assets/img/products/cmra.jpg',
                'description' => NULL,
                'price' => 2000,
                'quantity' => 20
            ]
        ];
        Product::insert( $products);
        
    }
}