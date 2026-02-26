<?php

namespace Database\Seeders;

use App\Models\BusinessInfo;
use Illuminate\Database\Seeder;

class BusinessInfoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        BusinessInfo::factory()->create([
            'business_name' => 'Tech Company',
            'phone' => '+1 (415) 555-0199',
            'address' => '245 Innovation Drive, San Francisco, CA 94107',
            'opening_hours' => 'Mon-Fri 09:00-18:00',
        ]);
    }
}
