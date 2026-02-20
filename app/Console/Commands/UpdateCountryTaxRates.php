<?php

namespace App\Console\Commands;

use App\Models\Country;
use App\Services\VatsenseService;
use Illuminate\Console\Command;

class UpdateCountryTaxRates extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'countries:update-tax-rates';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Get and update country tax rates';

    /**
     * Execute the console command.
     */
    public function handle(VatsenseService $vatsenseService)
    {
        $countryRates = $vatsenseService->getCountryRates();
        if ($countryRates['success']) {
            foreach ($countryRates['data'] as $countryRate) {

                $countryCode = $countryRate['country_code'] ?? null;
                $taxRate = $countryRate['standard']['rate'] ?? null;

                if ($countryCode && $taxRate != null) {
                    $country = Country::where('code', $countryCode)->first();

                    if ($country) {
                        $country->tax = $taxRate;
                        $country->save();

                        $this->info("Updated tax for {$countryCode} to {$taxRate}%");
                    } else {
                        $this->error("Country with code {$countryCode} not found.");
                    }
                }
            }
        } else {
            $this->error('Get country tax rates error ' . $countryRates["code"]);
        }
    }
}
