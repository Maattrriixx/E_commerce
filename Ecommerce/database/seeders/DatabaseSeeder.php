<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $categories=[
            ['id'=>1 , 'name'=>'كاميرات' , 'description'=>'' , 'image'=>'assets\img\camera.jpg'],
            ['id'=>2 , 'name'=>'مأكولات' , 'description'=>'' , 'image'=>'assets\img\food1.jpg'],
           ['id'=>3 , 'name'=>'مكياج' , 'description'=>'' , 'image'=>'assets\img\mekiage.jfif'],
           ['id'=>4 , 'name'=>'الكترونيات' , 'description'=>'' , 'image'=>'assets\img\elec1.jpg'],
           ['id'=>5 , 'name'=>'ساعات' , 'description'=>'' , 'image'=>'assets\img\watch.jpg'],
           ['id'=>6, 'name'=>'حقائب' , 'description'=>'' , 'image'=>'assets\img\bag.jpg'], 
        ];

        Category::insert($categories);
         $this->call([
            ProductSeeder::class,
        ]);
        
    }
}
