<?php

namespace Database\Factories;

use App\Models\Country;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Customer;

class CustomerFactory extends Factory
{
    protected $model = Customer::class;

    public function definition()
    {
        return [
            'first_name' => $this->faker->firstName,
            'last_name' => $this->faker->lastName,
            'email' => $this->faker->unique()->safeEmail,
            'country' => $this->faker->countryCode,
            'province' => $this->faker->state,
            'city' => $this->faker->city,
            'post_code' => $this->faker->postcode,
            'billing_address_line1' => $this->faker->streetAddress,
            'customer_type' => $this->faker->randomElement(['guest', 'registered']),
            'total_spent' => $this->faker->randomFloat(2, 0, 10000),
            'readable_id' => $this->faker->unique()->numerify('CUST###'),
            'brand_id' => $this->faker->numberBetween(1, 2), // Adjust range based on your `brands` table
            'phone_number' => $this->faker->optional()->phoneNumber,
            'country_id' => Country::inRandomOrder()->first()->id,
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
