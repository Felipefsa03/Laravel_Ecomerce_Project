<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // create the ID 1 product
        Product::create([
            'name' => 'Sample Product 1',
            'description' => 'This is a sample product description.',
            'price' => 29.99,
        ]);

        // create the ID 2 product
        Product::create([
            'name' => 'Sample Product 2',
            'description' => 'This is another sample product description.',
            'price' => 49.99,
        ]);
    }
}
