<?php

namespace Database\Seeders;

use App\Models\Identity\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'customer'] as $name) {
            Role::firstOrCreate(
                ['name' => $name],
                ['id' => (string) Str::uuid()]
            );
        }
    }
}
