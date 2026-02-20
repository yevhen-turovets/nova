<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CustomisationForm;
use App\Models\Product;
use Illuminate\Support\Facades\File;

class CustomisationFormSeeder extends Seeder
{
    public function run()
    {
        $eaFormJson = File::get(resource_path('json/eaform.json'));
        $cyberpunkFormJson = File::get(resource_path('json/cyberpunkform.json'));
        $diamondCamoFormJson = File::get(resource_path('json/diamond-camo.json'));
        $mpBotFormJson = File::get(resource_path('json/mpbot.json'));

        $eaForm = CustomisationForm::create([
            'title' => 'EA Account Details',
            'form_category' => 'login_details',
            'form_status' => 'enabled',
            'json' => $eaFormJson,
        ]);

        $cyberpunkForm = CustomisationForm::create([
            'title' => 'Cyberpunk Weapons',
            'form_category' => 'variation',
            'form_status' => 'enabled',
            'json' => $cyberpunkFormJson,
        ]);

        $diamondCamoForm = CustomisationForm::create([
            'title' => 'Diamond Camo',
            'form_category' => 'variation',
            'form_status' => 'enabled',
            'json' => $diamondCamoFormJson,
        ]);

        $mpBotForm = CustomisationForm::create([
            'title' => 'MP BOT Lobbies',
            'form_category' => 'variation',
            'form_status' => 'enabled',
            'json' => $mpBotFormJson,
        ]);

        $this->assignFormsToProducts($eaForm->id, $cyberpunkForm->id);
    }

    private function assignFormsToProducts($eaFormId, $cyberpunkFormId)
    {
        $hogwartsLegacyProducts = Product::whereHas('categories', function ($query) {
            $query->where('full_name', 'like', '%Hogwarts Legacy%');
        })->get();

        foreach ($hogwartsLegacyProducts as $product) {
            $product->update(['login_form_id' => $eaFormId]);
        }

        $falloutProducts = Product::whereHas('categories', function ($query) {
            $query->where('full_name', 'like', '%Fallout 76%');
        })->get();

        foreach ($falloutProducts as $product) {
            $product->update([
                'customisation_form_id' => $cyberpunkFormId,
                'login_form_id' => $eaFormId,
            ]);
        }

        $cyberpunkProducts = Product::whereHas('categories', function ($query) {
            $query->where('full_name', 'like', '%Cyberpunk 2077%');
        })->get();

        foreach ($cyberpunkProducts as $product) {
            $product->update(['customisation_form_id' => $cyberpunkFormId]);
        }
    }
}
