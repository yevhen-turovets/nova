<?php

namespace Database\Seeders;

use App\Models\SellerTransactionStatus;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'is_superadmin' => true
        ]);

        $this->call([
            AdminUserSeeder::class,
            TaxClassSeeder::class,
            PaymentProviderSeeder::class, // Moved PaymentProviderSeeder before BrandSeeder
            CountrySeeder::class,
            CitySeeder::class,
            BrandSeeder::class,
            CategorySeeder::class,
            ProductSeeder::class,
            RolesAndPermissionsSeeder::class,
            OrderStatusSeeder::class,
            SmtpAccountSeeder::class,
            DeliveryMethodSeeder::class,
            PaymentMethodSeeder::class,
            PromoCodeSeeder::class,
            EmailTemplateSeeder::class,
            ApiKeySeeder::class,
            CustomisationFormSeeder::class, // Added CustomisationFormSeeder
            UserSeeder::class,
            OrderSeeder::class,
            OrderClaims::class,
            SellerTransactionStatusSeeder::class,
            SellerTransactionTypeSeeder::class,
            SellerTransactionsSeeder::class,
            EmailPlaceholderSeeder::class
        ]);
    }
}
