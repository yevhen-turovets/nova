<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\SellerPayoutSettings;

class SellerPayoutSettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        SellerPayoutSettings::create([
            'seller_id' => '1', 
            'swift_code' => 'ABC123DEF456',
            'currency' => 'USD',
        ]);
    }
}
