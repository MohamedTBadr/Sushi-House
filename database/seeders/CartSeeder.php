<?php

namespace Database\Seeders;

use App\Models\Catalog\Product;
use App\Models\Identity\User;
use App\Models\Shopping\Cart;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CartSeeder extends Seeder
{
    public function run(): void
    {
        $customer = User::where('email', 'customer@sushihouse.com')->first();
        $product = Product::where('is_available', true)->first();

        if (!$customer || !$product) {
            return;
        }

        Cart::firstOrCreate(
            ['user_id' => $customer->id, 'product_id' => $product->id],
            [
                'id' => (string) Str::uuid(),
                'quantity' => 1,
            ]
        );
    }
}
