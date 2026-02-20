<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PromoCode;
use App\Models\Category;

class PromoCodeSeeder extends Seeder
{
    public function run()
    {
        $promoCodes = [
            [
                'name' => 'SUMMER21',
                'influencer_name' => 'John Doe',
                'influencer_cut' => 10.00,
                'product_discount' => 15.00,
                'status' => 'active',
            ],
            [
                'name' => 'WINTER21',
                'influencer_name' => 'Jane Smith',
                'influencer_cut' => 12.50,
                'product_discount' => 20.00,
                'status' => 'draft',
            ],
            // Add more promo codes as needed
        ];

        foreach ($promoCodes as $promoCodeData) {
            $promoCode = PromoCode::create($promoCodeData);
            $categories = Category::inRandomOrder()->take(3)->pluck('id');
            $promoCode->categories()->attach($categories);
        }
    }
}