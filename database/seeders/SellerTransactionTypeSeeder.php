<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\SellerTransactionType;

class SellerTransactionTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $types = [
            ['system_name' => 'transaction_type_credit', 'display_name' => 'Credit', 'description' => ''],
            ['system_name' => 'transaction_type_payout', 'display_name' => 'Payout', 'description' => ''],
            ['system_name' => 'transaction_type_fine', 'display_name' => 'Fine', 'description' => ''],
            ['system_name' => 'transaction_type_bonus', 'display_name' => 'Bonus', 'description' => ''],
            ['system_name' => 'transaction_type_difference', 'display_name' => 'Exchange rate difference', 'description' => ''],
            ['system_name' => 'transaction_type_other', 'display_name' => 'Other', 'description' => ''],
        ];

        foreach ($types as $type) {
            SellerTransactionType::create($type);
        }
    }
}
