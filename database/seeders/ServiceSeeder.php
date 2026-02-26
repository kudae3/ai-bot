<?php

namespace Database\Seeders;

use App\Models\Service;
use App\Models\ServiceCategory;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (ServiceCategory::query()->count() === 0) {
            ServiceCategory::factory()->count(5)->create();
        }

        Service::factory()->count(20)->create();
    }
}
