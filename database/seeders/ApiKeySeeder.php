<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ApiKey;
use App\Models\Brand;

class ApiKeySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $exampleBrand = Brand::where('business_name', 'ExampleBrand Business')->first();

        ApiKey::create([
            'key' => 'DEVTIME',
            'description' => 'Development time API Key',
            'is_active' => true,
            'brand_id' => $exampleBrand->id,
            'allowed_domains' => [
                ["type" => "allowed-domain", "fields" => ["name" => "http://localhost:5173"]],
                ["type" => "allowed-domain", "fields" => ["name" => "http://localhost:5174"]],
                ["type" => "allowed-domain", "fields" => ["name" => "http://localhost:8000"]],
                ["type" => "allowed-domain", "fields" => ["name" => "https://test.example.com"]],
                ["type" => "allowed-domain", "fields" => ["name" => "https://checkout-dev.example.com"]],
                ["type" => "allowed-domain", "fields" => ["name" => "https://demo-order.example.com"]],
                ["type" => "allowed-domain", "fields" => ["name" => "https://demo-shop.example.com"]],
                ["type" => "allowed-domain", "fields" => ["name" => "https://checkout.example.com"]]
            ],
        ]);
    }
}
