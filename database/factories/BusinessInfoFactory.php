<?php

namespace Database\Factories;

use App\Models\BusinessInfo;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BusinessInfo>
 */
class BusinessInfoFactory extends Factory
{
    protected $model = BusinessInfo::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'business_name' => 'Tech Company',
            'phone' => '+1 (415) 555-0199',
            'address' => '245 Innovation Drive, San Francisco, CA 94107',
            'opening_hours' => 'Mon-Fri 09:00-18:00',
        ];
    }
}
