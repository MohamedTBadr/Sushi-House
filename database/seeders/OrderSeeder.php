<?php

namespace Database\Seeders;

use App\Models\Identity\User;
use App\Models\Order\Order;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $customer = User::where('email', 'customer@sushihouse.com')->first();

        if (!$customer) {
            return;
        }

        $orders = [
            [
                'user_id' => $customer->id,
                'address' => '15 Zamalek St, Cairo',
                'status' => 'delivered',
                'payment_method' => 'cash_on_delivery',
                'payment_status' => 'paid',
                'total' => 420.00,
            ],
            [
                'user_id' => $customer->id,
                'address' => '8 Maadi Degla, Cairo',
                'status' => 'preparing',
                'payment_method' => 'cash_on_delivery',
                'payment_status' => 'pending',
                'total' => 680.00,
            ],
        ];

        foreach ($orders as $order) {
            Order::firstOrCreate(
                ['user_id' => $order['user_id'], 'address' => $order['address']],
                array_merge($order, ['id' => (string) Str::uuid()])
            );
        }
    }
}
