<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (Role::query()->count() === 0) {
            $this->call(RoleSeeder::class);
        }

        $adminRoleId = Role::query()->where('name', 'admin')->value('id');
        $userRoleId = Role::query()->where('name', 'user')->value('id');

        User::query()->updateOrCreate(
            ['email' => 'admin@techcompany.com'],
            [
                'name' => 'Admin User',
                'role_id' => $adminRoleId,
                'password' => 'password',
                'email_verified_at' => now(),
            ]
        );

        User::query()->updateOrCreate(
            ['email' => 'user@techcompany.com'],
            [
                'name' => 'Sample User',
                'role_id' => $userRoleId,
                'password' => 'password',
                'email_verified_at' => now(),
            ]
        );
    }
}
