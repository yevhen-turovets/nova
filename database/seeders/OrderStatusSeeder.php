<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\OrderStatus;

class OrderStatusSeeder extends Seeder
{
    public function run()
    {
        $statuses = [
            ['system_name' => 'payment_not_initiated', 'display_name' => 'Payment Not Initiated', 'superstatus' => 'incomplete'],
            ['system_name' => 'payment_in_progress', 'display_name' => 'Payment In Progress', 'superstatus' => 'incomplete'],
            ['system_name' => 'payment_failure', 'display_name' => 'Payment Failure', 'superstatus' => 'incomplete'],
            ['system_name' => 'new', 'display_name' => 'New', 'superstatus' => 'new'],
            ['system_name' => 'processing', 'display_name' => 'Processing', 'superstatus' => 'in_progress'],
            ['system_name' => 'auto_processing', 'display_name' => 'Auto Processing', 'superstatus' => 'in_progress'],
            ['system_name' => 'needs_customer_input', 'display_name' => 'Needs Customer Input', 'superstatus' => 'problematic'],
            ['system_name' => 'canceled_by_customer', 'display_name' => 'Canceled by Customer', 'superstatus' => 'cancelled'],
            ['system_name' => 'canceled_by_store', 'display_name' => 'Canceled by Store', 'superstatus' => 'cancelled'],
            ['system_name' => 'done', 'display_name' => 'Done', 'superstatus' => 'completed'],
        ];

        foreach ($statuses as $status) {
            OrderStatus::create($status);
        }
    }
}