<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\SellerTransaction;
use App\Models\SellerTransactionType;
use App\Models\Seller;
use App\Models\SellerPayoutSettings;
use App\Models\SellerTransactionStatus;
use Carbon\Carbon;

class SellerTransactionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $sellerIds = Seller::pluck('id')->toArray();
        $currencies = ['USD', 'EUR', 'GBP']; 
    
        if (empty($sellerIds)) {
            $this->command->error('Error: Missing required data.');
            return;
        }
    
        foreach ($sellerIds as $sellerId) {
            $payoutType = ['paypal', 'crypto', 'swift'][array_rand(['paypal', 'crypto', 'swift'])];
    
            switch ($payoutType) {
                case 'paypal':
                    $payoutDestination = 'seller' . rand(1, 100) . '@example.com';
                    break;
                case 'crypto':
                    $payoutDestination = '0x' . bin2hex(random_bytes(20));
                    break;
                case 'swift':
                    $payoutDestination = 'IBAN' . rand(10000000, 99999999) . 'SWIFT' . rand(1000, 9999);
                    break;
                default:
                    $payoutDestination = 'unknown';
            }
    
            SellerPayoutSettings::updateOrCreate(
                ['seller_id' => $sellerId],
                [
                    'payout_type' => $payoutType,
                    'payout_destination' => $payoutDestination,
                    'currency' => $currencies[array_rand($currencies)],
                ]
            );
        }

        for ($i = 0; $i < rand(5, 10); $i++) {
            SellerTransaction::insertTransaction(
                $sellerId,
                random_int(1000, 100000) / 100,
                'Payout',
                'Waiting for approval'
            );
        }

        $this->command->info('The SellerPayoutSetting and SellerTransaction tables have been successfully updated.');
    }
    
}
