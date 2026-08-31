<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seed Categories
        $mobiles = Category::create(['name' => 'Mobiles', 'status' => 'Active']);
        $accessories = Category::create(['name' => 'Accessories', 'status' => 'Active']);
        Category::create(['name' => 'Chargers', 'status' => 'Active']);
        Category::create(['name' => 'Cases', 'status' => 'Active']);

        // Seed Sample Products
        Product::create([
            'name' => 'iPhone 15',
            'category_id' => $mobiles->id,
            'description' => 'Apple smartphone',
            'price' => 60000.00,
            'quantity' => 5,
        ]);

        Product::create([
            'name' => 'USB Cable',
            'category_id' => $accessories->id,
            'description' => 'Fast charging type-C cable',
            'price' => 500.00,
            'quantity' => 20,
        ]);
    }
}
