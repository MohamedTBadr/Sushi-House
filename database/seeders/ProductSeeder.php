<?php

namespace Database\Seeders;

use App\Models\Catalog\Category;
use App\Models\Catalog\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $nigiri = Category::where('name', 'Nigiri')->first();
        $maki = Category::where('name', 'Maki Rolls')->first();
        $sashimi = Category::where('name', 'Sashimi')->first();
        $platters = Category::where('name', 'Platters')->first();
        $sides = Category::where('name', 'Drinks & Sides')->first();

        $products = [
            ['category_id' => $nigiri?->id, 'name' => 'Salmon Nigiri (2 pcs)', 'description' => 'Fresh Norwegian salmon over seasoned sushi rice.', 'price' => 140.00, 'is_available' => true, 'is_featured' => true],
            ['category_id' => $nigiri?->id, 'name' => 'Tuna Nigiri (2 pcs)', 'description' => 'Lean bluefin tuna over seasoned sushi rice.', 'price' => 165.00, 'is_available' => true, 'is_featured' => false],
            ['category_id' => $maki?->id, 'name' => 'California Roll (8 pcs)', 'description' => 'Crab stick, avocado, cucumber, and tobiko.', 'price' => 210.00, 'is_available' => true, 'is_featured' => true],
            ['category_id' => $maki?->id, 'name' => 'Spicy Salmon Roll (8 pcs)', 'description' => 'Fresh salmon, spicy mayo, and scallions.', 'price' => 245.00, 'is_available' => true, 'is_featured' => true],
            ['category_id' => $sashimi?->id, 'name' => 'Salmon Sashimi (5 pcs)', 'description' => 'Thick-cut fresh Norwegian salmon.', 'price' => 260.00, 'is_available' => true, 'is_featured' => false],
            ['category_id' => $platters?->id, 'name' => 'Sushi House Classic Box (24 pcs)', 'description' => 'Assorted nigiri and signature maki rolls.', 'price' => 680.00, 'is_available' => true, 'is_featured' => true],
            ['category_id' => $sides?->id, 'name' => 'Miso Soup', 'description' => 'Traditional dashi broth with tofu, wakame, and scallions.', 'price' => 75.00, 'is_available' => true, 'is_featured' => false],
        ];

        foreach ($products as $product) {
            if (!$product['category_id']) {
                continue;
            }

            Product::firstOrCreate(
                ['name' => $product['name']],
                array_merge($product, ['id' => (string) Str::uuid()])
            );
        }
    }
}
