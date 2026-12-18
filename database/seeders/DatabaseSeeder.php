<?php

namespace Database\Seeders;

use App\Models\Identity\Role;
use App\Models\Identity\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            CategorySeeder::class,
            ProductSeeder::class,
        ]);

        $adminRole = Role::where('name', 'admin')->first();
        $customerRole = Role::where('name', 'customer')->first();

        if ($adminRole) {
            User::firstOrCreate(
                ['email' => 'admin@sushihouse.com'],
                [
                    'id' => (string) Str::uuid(),
                    'name' => 'Admin User',
                    'password' => Hash::make('password'),
                    'role_id' => $adminRole->id,
                    'is_active' => true,
                ]
            );
        }

        if ($customerRole) {
            User::firstOrCreate(
                ['email' => 'customer@sushihouse.com'],
                [
                    'id' => (string) Str::uuid(),
                    'name' => 'Customer User',
                    'password' => Hash::make('password'),
                    'role_id' => $customerRole->id,
                    'is_active' => true,
                ]
            );
        }

        $this->call([
            OrderSeeder::class,
            OrderItemSeeder::class,
            CartSeeder::class,
        ]);
    }
}
