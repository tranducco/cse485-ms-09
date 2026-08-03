<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Faker\Factory;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Factory::create('vi_VN');

        // Lấy category theo tên
        $banPhim = Category::where('name', 'Ban phim')->first()->id;
        $chuot = Category::where('name', 'Chuot')->first()->id;
        $manHinh = Category::where('name', 'Man hinh')->first()->id;

        // ==========================
        // 8 SẢN PHẨM CORE
        // ==========================

        $products = [

            [
                'category_id' => $banPhim,
                'sku' => 'KB-01',
                'name' => 'Bàn phím Logitech K120',
                'price' => 250000,
                'qty' => 20,
                'description' => 'Bàn phím văn phòng'
            ],

            [
                'category_id' => $banPhim,
                'sku' => 'KB-02',
                'name' => 'Bàn phím AKKO 3068',
                'price' => 1500000,
                'qty' => 10,
                'description' => 'Bàn phím cơ'
            ],

            [
                'category_id' => $banPhim,
                'sku' => 'KB-03',
                'name' => 'Bàn phím DareU EK87',
                'price' => 850000,
                'qty' => 15,
                'description' => 'Bàn phím gaming'
            ],

            [
                'category_id' => $chuot,
                'sku' => 'MS-01',
                'name' => 'Chuột Logitech G102',
                'price' => 450000,
                'qty' => 30,
                'description' => 'Chuột gaming'
            ],

            [
                'category_id' => $chuot,
                'sku' => 'MS-02',
                'name' => 'Chuột Logitech M331',
                'price' => 350000,
                'qty' => 25,
                'description' => 'Chuột không dây'
            ],

            [
                'category_id' => $chuot,
                'sku' => 'MS-03',
                'name' => 'Chuột Razer DeathAdder',
                'price' => 990000,
                'qty' => 12,
                'description' => 'Chuột cao cấp'
            ],

            [
                'category_id' => $manHinh,
                'sku' => 'MN-01',
                'name' => 'Màn hình Dell 24"',
                'price' => 4200000,
                'qty' => 8,
                'description' => 'Full HD'
            ],

            [
                'category_id' => $manHinh,
                'sku' => 'MN-02',
                'name' => 'Màn hình LG 27"',
                'price' => 5600000,
                'qty' => 5,
                'description' => '2K IPS'
            ],

        ];

        foreach ($products as $product) {
            Product::create($product);
        }

        // ==========================
        // 20 SẢN PHẨM FAKER
        // ==========================

        $categoryIds = Category::pluck('id')->toArray();

        for ($i = 0; $i < 20; $i++) {

            Product::create([

                'category_id' => $faker->randomElement($categoryIds),

                'sku' => strtoupper($faker->unique()->bothify('SP-##??')),

                'name' => $faker->words(3, true),

                'price' => $faker->numberBetween(100000, 9000000),

                'qty' => $faker->numberBetween(1, 15),

                'description' => $faker->sentence()

            ]);

        }
    }
}