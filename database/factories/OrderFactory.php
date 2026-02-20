<?php

namespace Database\Factories;

use App\Models\Order;
use Illuminate\Database\Eloquent\Factories\Factory;

class OrderFactory extends Factory
{
    protected $model = Order::class;

    public function definition()
    {
        return [
            'user_id'=>13,
            'order_number' => $this->faker->unique()->numberBetween(1000, 9999),
            'ordered_at' => $this->faker->dateTimeThisYear(),
            'status_id ' => $this->faker->randomElement(['1', '2', '3','4','5']),
            'total_amount' => $this->faker->randomFloat(2, 20, 500),
        ];
    }
}
