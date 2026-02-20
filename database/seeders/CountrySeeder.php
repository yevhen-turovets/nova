<?php

namespace Database\Seeders;

use App\Models\Country;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;


class CountrySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {


        $json = File::get("database/data/countries.json");

        $countries = json_decode($json);
        
        $priorityCountryCodes = [
            'US', 'CN', 'AE',
            ['FR', 'GB', 'DE', 'JP', 'IT', 'CA'],
            [
                'AT', 'BE', 'BG', 'HR', 'CY', 'CZ', 'DK',
                'EE', 'FI', 'GR', 'HU', 'IE', 'LV', 'LT', 'LU', 'MT', 'NL', 'PL', 'PT', 'RO', 'SK', 'SI', 'ES',
                'SE', 'IS', 'LI', 'NO',
            ],
            ['AU', 'NZ', 'KR']
        ];

        $countryPriorities = [];

        $currentPriority = 1;

        foreach ($priorityCountryCodes as $item) {
            if (is_array($item)) {
                foreach ($item as $country) {
                    $countryPriorities[$country] = $currentPriority;
                }
            } else {
                $countryPriorities[$item] = $currentPriority;
            }
            $currentPriority++;
        }


        foreach ($countries as $key => $value) {
            Country::create([
                "name" => $value->name,
                "code" => $value->iso2,
                "flag" => $value->emoji,
                'tax' => $taxes[$value->iso2] ?? 0,
                'priority' => $countryPriorities[$value->iso2] ?? $currentPriority
            ]);
        }
    }
}
