<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (ProductCategory::query()->count() === 0) {
            ProductCategory::factory()->count(5)->create();
        }

        Product::factory()->count(50)->create();
    }
}
