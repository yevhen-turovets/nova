<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PaymentProvider;

class PaymentProviderSeeder extends Seeder
{
    public function run()
    {
        PaymentProvider::create(['name' => 'IceNox', 'hooks_on' => false, 'callback_url' => 'https://dev.example.com/api/icenox-callback']);
        PaymentProvider::create(['name' => 'Manual/External', 'hooks_on' => false]); // Added Manual/External provider
    }
}