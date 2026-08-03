<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;
use Faker\Factory as Faker;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $banphim = Category::where('name', 'Ban phim')->first();
        $chuot = Category::where('name', 'Chuot')->first();
        $manhinh = Category::where('name', 'Man hinh')->first();


        // 8 sản phẩm CORE

        Product::create([
            'category_id' => $banphim->id,
            'sku' => 'KB001',
            'name' => 'Logitech K120',
            'price' => 250000,
            'qty' => 10,
            'description' => 'Ban phim co ban'
        ]);

        Product::create([
            'category_id' => $banphim->id,
            'sku' => 'KB002',
            'name' => 'Rapoo NK1900',
            'price' => 300000,
            'qty' => 8,
            'description' => 'Ban phim van phong'
        ]);

        Product::create([
            'category_id' => $banphim->id,
            'sku' => 'KB003',
            'name' => 'Keychron K2',
            'price' => 2000000,
            'qty' => 5,
            'description' => 'Ban phim co'
        ]);


        Product::create([
            'category_id' => $chuot->id,
            'sku' => 'MS001',
            'name' => 'Logitech B100',
            'price' => 150000,
            'qty' => 20,
            'description' => 'Chuot van phong'
        ]);

        Product::create([
            'category_id' => $chuot->id,
            'sku' => 'MS002',
            'name' => 'Logitech M331',
            'price' => 500000,
            'qty' => 10,
            'description' => 'Chuot khong day'
        ]);


        Product::create([
            'category_id' => $manhinh->id,
            'sku' => 'MN001',
            'name' => 'Dell 24 inch',
            'price' => 3000000,
            'qty' => 7,
            'description' => 'Man hinh Dell'
        ]);

        Product::create([
            'category_id' => $manhinh->id,
            'sku' => 'MN002',
            'name' => 'LG UltraGear',
            'price' => 5000000,
            'qty' => 4,
            'description' => 'Man hinh gaming'
        ]);

        Product::create([
            'category_id' => $manhinh->id,
            'sku' => 'MN003',
            'name' => 'Samsung 27 inch',
            'price' => 6000000,
            'qty' => 6,
            'description' => 'Man hinh Samsung'
        ]);


        // 20 sản phẩm Faker

        $faker = Faker::create();

        $categories = Category::all();

        for ($i = 1; $i <= 20; $i++) {

            Product::create([
                'category_id' => $categories->random()->id,
                'sku' => 'FAKE' . $i,
                'name' => $faker->words(3, true),
                'price' => $faker->numberBetween(100000, 9000000),
                'qty' => $faker->numberBetween(1, 15),
                'description' => $faker->sentence()
            ]);

        }
    }
}