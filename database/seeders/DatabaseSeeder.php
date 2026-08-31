<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Product::create([
            'name' => 'iPhone 15',
            'description' => 'Apple smartphone',
            'price' => 60000.00,
            'quantity' => 5,
        ]);
    }
}
