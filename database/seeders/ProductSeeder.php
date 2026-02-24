<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Disable foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        // Clear products table
        Product::truncate();

        // Enable foreign key checks again
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // Insert products
        Product::create([
            'name' => 'iPhone 15 Pro',
            'price' => 1299,
            'description' => 'Apple latest flagship smartphone',
            'image' => 'products/iphone.jpg',
            'stock' => 50,
        ]);

        Product::create([
            'name' => 'Samsung Galaxy S24',
            'price' => 1099,
            'description' => 'Samsung premium Android phone',
            'image' => 'products/samsung.jpg',
            'stock' => 40,
        ]);

        Product::create([
            'name' => 'MacBook Air M3',
            'price' => 1599,
            'description' => 'Apple lightweight laptop',
            'image' => 'products/macbook.jpg',
            'stock' => 20,
        ]);

        Product::create([
            'name' => 'Sony WH-1000XM5',
            'price' => 399,
            'description' => 'Noise cancelling headphones',
            'image' => 'products/headphone.jpg',
            'stock' => 60,
        ]);

        Product::create([
            'name' => 'Apple Watch Series 9',
            'price' => 499,
            'description' => 'Smartwatch with health tracking',
            'image' => 'products/watch.jpg',
            'stock' => 35,
        ]);
    }
}