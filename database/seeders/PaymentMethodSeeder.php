<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PaymentMethod;
use App\Models\PaymentProvider;

class PaymentMethodSeeder extends Seeder
{
    public function run()
    {
        $iceNoxProvider = PaymentProvider::where('name', 'IceNox')->first();

        $paymentMethods = [
            ['name' => 'Card', 'is_enabled' => true, 'payment_provider_id' => $iceNoxProvider->id],
            ['name' => 'Apple Pay', 'is_enabled' => true, 'payment_provider_id' => $iceNoxProvider->id],
            ['name' => 'Google Pay', 'is_enabled' => true, 'payment_provider_id' => $iceNoxProvider->id],
            ['name' => 'PayPal', 'is_enabled' => true, 'payment_provider_id' => $iceNoxProvider->id],
        ];

        foreach ($paymentMethods as $method) {
            PaymentMethod::create($method);
        }
    }
}