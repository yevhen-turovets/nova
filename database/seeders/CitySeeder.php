<?php

namespace Database\Seeders;

use App\Models\City;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class CitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $json = File::get("database/data/cities.json");

        $cities = json_decode($json, true);

        $chunks = array_chunk($cities, 1000);

        foreach ($chunks as $chunk) {
            // Prepare chunk for batch insert
            $insertData = [];
            foreach ($chunk as $city) {
                $insertData[] = [
                    "name" => $city['name'],
                    'country_code' => $city['country_code']
                ];
            }

            City::insert($insertData);
        }

    }
}
