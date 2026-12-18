<?php

namespace Database\Seeders;

use App\Models\Catalog\Product;
use App\Models\Order\Order;
use App\Models\Order\OrderItem;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class OrderItemSeeder extends Seeder
{
    public function run(): void
    {
        $orders = Order::all();
        $products = Product::all();

        if ($orders->isEmpty() || $products->isEmpty()) {
            return;
        }

        foreach ($orders as $index => $order) {
            $product = $products[$index % $products->count()];
            $quantity = 2;

            OrderItem::firstOrCreate(
                ['order_id' => $order->id, 'product_id' => $product->id],
                [
                    
                    'quantity' => $quantity,
                    'total' => $quantity * $product->price,
                ]
            );
        }
    }
}
