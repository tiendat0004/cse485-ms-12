<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        Category::create([
            'name' => 'Ban phim',
            'description' => 'Danh muc ban phim'
        ]);

        Category::create([
            'name' => 'Chuot',
            'description' => 'Danh muc chuot'
        ]);

        Category::create([
            'name' => 'Man hinh',
            'description' => 'Danh muc man hinh'
        ]);
    }
}