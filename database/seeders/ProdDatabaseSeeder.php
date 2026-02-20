<?php

namespace Database\Seeders;

use App\Models\SellerTransactionStatus;
use App\Models\User;
use Illuminate\Database\Seeder;

class ProdDatabaseSeeder extends Seeder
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
            RolesAndPermissionsSeeder::class,
            OrderStatusSeeder::class,
            SmtpAccountSeeder::class,
            DeliveryMethodSeeder::class,
            PaymentMethodSeeder::class,
            EmailTemplateSeeder::class,
            UserSeeder::class,
            SellerTransactionStatusSeeder::class,
            SellerTransactionTypeSeeder::class,
            EmailPlaceholderSeeder::class
        ]);
    }
}
