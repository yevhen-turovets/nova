<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\{Order,
    OrderItem,
    Customer,
    Brand,
    OrderStatus,
    DeliveryMethod,
    Product,
    Seller,
    OrderClaim,
    PaymentMethod
};
use Faker\Factory as Faker;

class OrderSeeder extends Seeder
{
    public function run()
    {
        $faker = Faker::create();

        $customerIds = Customer::factory()->count(10)->create()->pluck('id')->all();
        $brandIds = Brand::pluck('id')->all();
        $statusIds = OrderStatus::pluck('id')->all();
        $deliveryMethodIds = DeliveryMethod::pluck('id')->all();
        $paymentMethodIds = PaymentMethod::pluck('id')->all();

        foreach (range(1, 10) as $index) {
            $brandId = $faker->randomElement($brandIds);

            // Create an order
            $order = Order::create([
                'readable_id' => $faker->unique()->numerify('ORD###'),
                'access_key_hash' => $faker->sha256,
                'referrer' => $faker->url,
                'customer_id' => $faker->randomElement($customerIds),
                'total_amount' => 0,
                'brand_id' => $brandId,
                'discount' => $faker->randomFloat(2, 0, 50),
                'tax' => $faker->randomFloat(2, 0, 50),
                'ordered_at' => $faker->dateTimeThisYear,
                'status_id' => $faker->randomElement($statusIds),
                'delivery_method_id' => $faker->randomElement($deliveryMethodIds),
                'payment_method_id' => $faker->randomElement($paymentMethodIds),
                'created_at' => $faker->dateTimeBetween($startDate = '-3 month', $endDate = 'now')
            ]);

            // Fetch products related to the same brand
            $products = Product::where('brand_id', $brandId)->get();

            if ($products->isNotEmpty()) {
                // Add random order items for this order
                foreach (range(1, $faker->numberBetween(1, 5)) as $itemIndex) {
                    $product = $products->random();
                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $product->id,
                        'qty' => $faker->numberBetween(1, 10),
                        'customization_form_content' => json_decode('{}'),
                        'product_price' => $product->price
                    ]);
                }
            }

            $order->update([
                'total_amount' => $order->calculateTotalAmount()
            ]);

        }
        
    }
}
