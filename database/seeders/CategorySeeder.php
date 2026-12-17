<?php

namespace Database\Seeders;

use App\Models\Catalog\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Nigiri', 'description' => 'Hand-pressed sushi rice topped with fresh fish.', 'is_active' => true],
            ['name' => 'Maki Rolls', 'description' => 'Classic and signature rolled sushi.', 'is_active' => true],
            ['name' => 'Sashimi', 'description' => 'Freshly sliced raw fish served without rice.', 'is_active' => true],
            ['name' => 'Platters', 'description' => 'Curated sushi boxes for sharing.', 'is_active' => true],
            ['name' => 'Drinks & Sides', 'description' => 'Miso soup, edamame, and Japanese beverages.', 'is_active' => true],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(
                ['name' => $category['name']],
                array_merge($category, ['id' => (string) Str::uuid()])
            );
        }
    }
}
