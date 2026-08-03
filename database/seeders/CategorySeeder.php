<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Ban phim',
                'description' => 'Ban phim co va membrane'
            ],
            [
                'name' => 'Chuot',
                'description' => 'Chuot may tinh'
            ],
            [
                'name' => 'Man hinh',
                'description' => 'Man hinh LCD, LED'
            ]
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}