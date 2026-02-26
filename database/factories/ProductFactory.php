<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    protected $model = Product::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $adjectives = ['Smart', 'Autonomous', 'Industrial', 'Compact', 'Advanced', 'Intelligent', 'High-Precision'];
        $nouns = ['Robot Arm', 'Delivery Robot', 'Vision Sensor', 'Control Unit', 'Edge AI Module', 'Inspection Drone', 'Servo Kit'];

        return [
            'product_category_id' => ProductCategory::query()->inRandomOrder()->value('id') ?? ProductCategory::factory(),
            'name' => fake()->randomElement($adjectives).' '.fake()->randomElement($nouns),
            'price' => fake()->randomFloat(2, 49.99, 9999.99),
            'stock' => fake()->numberBetween(0, 500),
            'discount' => fake()->randomElement([0.00, 5.00, 10.00, 15.00, 20.00]),
            'description' => fake()->sentence(14),
        ];
    }
}
