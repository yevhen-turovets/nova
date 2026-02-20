<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\{Order, Seller, OrderClaim};
use Faker\Factory as Faker;

class OrderClaims extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create();
        

        $orderIds = Order::pluck('id')->all();

        foreach (range(1, 10) as $index) {
            $orderId = $index;
            $commission = Order::where('id', $orderId)->value('total_amount') * 0.10;

            OrderClaim::insert([
                'id' => $index,
                'order_id' => $orderId,
                'seller_id' => 1,
                'seller_commission' => $commission
            ]);
        }
    }
}
