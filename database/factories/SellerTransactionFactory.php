<?php

namespace Database\Factories;

use App\Models\SellerTransaction;
use Illuminate\Support\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\SellerTransaction>
 */
class SellerTransactionFactory extends Factory
{
    protected $model = SellerTransaction::class;

    public function definition()
    {
        return [
            'seller_id' => 1,
            'amount' => $this->faker->randomFloat(2, 10, 1000),
            'requested_transaction_date' => Carbon::now()->subDays(rand(1, 30)),
            'actual_transaction_date' => rand(0, 1) ? Carbon::now()->subDays(rand(1, 30)) : null,
            'type_id' => 1,
            'status_id' => 1,
        ];
    }
}
