<?php

namespace Database\Factories;

use App\Models\Service;
use App\Models\ServiceCategory;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Service>
 */
class ServiceFactory extends Factory
{
    protected $model = Service::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $serviceNames = [
            'AI Chatbot Integration',
            'Computer Vision Setup',
            'Custom Web Platform Development',
            'API Development & Integration',
            'Mobile App Development',
            'Cross-Platform App Maintenance',
            'Cloud Infrastructure Automation',
            'CI/CD Pipeline Implementation',
            'Data Pipeline Engineering',
            'Business Intelligence Dashboard Setup',
        ];

        return [
            'service_category_id' => ServiceCategory::query()->inRandomOrder()->value('id') ?? ServiceCategory::factory(),
            'name' => fake()->randomElement($serviceNames),
            'price' => fake()->randomFloat(2, 199.00, 15000.00),
            'duration_minutes' => fake()->randomElement([30, 60, 90, 120, 180, 240, 360, 480]),
            'discount' => fake()->randomElement([0.00, 5.00, 10.00, 15.00]),
            'description' => fake()->sentence(15),
        ];
    }
}
