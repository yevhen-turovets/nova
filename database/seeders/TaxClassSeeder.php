<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TaxClass;

class TaxClassSeeder extends Seeder
{
    public function run()
    {
        $taxClasses = [
            'Standard Rate',
            'Reduced Rate',
            'Zero Rate'
        ];

        foreach ($taxClasses as $taxClass) {
            TaxClass::create(['name' => $taxClass]);
        }
    }
}