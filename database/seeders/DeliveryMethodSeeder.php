<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\DeliveryMethod;

class DeliveryMethodSeeder extends Seeder
{
    public function run()
    {
        $deliveryMethods = [
            [
                'title' => 'Standard Shipping',
                'description' => '1-2 hours',
                'price' => 9.00,
                'time_in_minutes' => 120
            ],
            [
                'title' => 'Express Shipping',
                'description' => '10 minutes',
                'price' => 20.00,
                'time_in_minutes' => 10
            ],
        ];

        foreach ($deliveryMethods as $method) {
            DeliveryMethod::create($method);
        }
    }
}
