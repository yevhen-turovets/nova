<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\SellerTransactionStatus;

class SellerTransactionStatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $statuses = [
            ['system_name' => 'transaction_waiting_approval', 'display_name' => 'Waiting for approval', 'description' => ''],
            ['system_name' => 'transaction_done', 'display_name' => 'Done', 'description' => ''],
            ['system_name' => 'transaction_pending', 'display_name' => 'Pending', 'description' => ''],
            ['system_name' => 'transaction_canceled', 'display_name' => 'Canceled', 'description' => '']
        ];

        foreach ($statuses as $status) {
            SellerTransactionStatus::create($status);
        }
    }
}
