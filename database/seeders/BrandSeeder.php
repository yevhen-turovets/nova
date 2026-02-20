<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Brand;
use App\Models\TaxClass;
use App\Models\User;
use App\Models\PaymentProvider;
use Illuminate\Support\Facades\Storage;

class BrandSeeder extends Seeder
{
    public function run()
    {
        $iceNoxProvider = PaymentProvider::where('name', 'IceNox')->first();
        $manualExternalProvider = PaymentProvider::where('name', 'Manual/External')->first(); // Get Manual/External provider

        $brands = [
            [
                'org_type' => 'C',
                'citizenship' => 'US',
                'tax_id' => 'US123456789',
                'admin_id' => User::first()->id,
                'business_name' => 'ExampleBrand Business',
                'business_description' => 'ExampleBrand is a leading provider of modded accounts and boosting services for popular games. We offer a wide range of services to enhance your gaming experience.',
                'company_name' => 'ExampleBrand Inc.',
                'company_address' => '123 Criminal St',
                'company_tax_id' => 'US987654321',
                'country_id' => 236,
                'city_id' => 10,
                'business_website' => 'https://examplebrand.com',
                'theme_color' => '#000000',
                'email_signature_template' => self::generateEmailSignatureTemplate('ExampleBrand', 'ExampleBrand Business', 'ExampleBrand is a leading provider of modded accounts and boosting services for popular games. We offer a wide range of services to enhance your gaming experience.', 'https://examplebrand.com', '#000000', 'admin@example.com', 'https://examplebrand.com'),
                'tax_class_id' => TaxClass::first()->id,
                'acronym' => 'CMZ',
                'contact_number' => '123-456-7890',
                'admin_email' => 'admin@examplebrand.com',
                'payment_provider_id' => $iceNoxProvider->id,
            ],
            [
                'org_type' => 'C',
                'citizenship' => 'US',
                'tax_id' => 'US223344556',
                'admin_id' => User::first()->id,
                'business_name' => 'ExampleBrand Business',
                'business_description' => 'ExampleBrand specializes in game and software development, offering a variety of assets, tools, and tutorials to help developers create amazing projects.',
                'company_name' => 'ExampleBrand LLC',
                'company_address' => '456 Studio Ave',
                'company_tax_id' => 'US665544332',
                'country_id' => 236,
                'city_id' => 10,
                'business_website' => 'https://examplebrand.com',
                'theme_color' => '#FF5733',
                'email_signature_template' => self::generateEmailSignatureTemplate('ExampleBrand', 'ExampleBrand Business', 'ExampleBrand specializes in game and software development, offering a variety of assets, tools, and tutorials to help developers create amazing projects.', 'https://examplebrand.com', '#FF5733', 'admin@example.com', 'https://examplebrand.com'),
                'tax_class_id' => TaxClass::first()->id,
                'acronym' => 'NST',
                'contact_number' => '987-654-3210',
                'admin_email' => 'admin@examplebrand.com',
                'payment_provider_id' => $iceNoxProvider->id,
            ],
//            [
//                'org_type' => 'P',
//                'citizenship' => 'US',
//                'tax_id' => 'US334455667',
//                'admin_id' => User::first()->id,
//                'business_name' => 'John Doe Consulting',
//                'business_description' => 'John Doe Consulting offers expert advice and solutions for small businesses looking to improve their operations and increase profitability.',
//                'company_name' => null,
//                'company_address' => null,
//                'company_tax_id' => null,
//                'country_of_incorporation' => null,
//                'business_website' => null,
//                'theme_color' => '#33FF57',
//                'email_signature_template' => self::generateEmailSignatureTemplate('PersonalBrand1', 'John Doe Consulting', 'John Doe Consulting offers expert advice and solutions for small businesses looking to improve their operations and increase profitability.', null, '#33FF57', 'admin@example.com', null),
//                'tax_class_id' => TaxClass::first()->id,
//                'acronym' => 'JDC',
//                'contact_number' => '555-555-5555',
//                'admin_email' => 'admin@johndoeconsulting.com',
//                'payment_provider_id' => $iceNoxProvider->id,
//            ],
//            [
//                'org_type' => 'P',
//                'citizenship' => 'CA',
//                'tax_id' => 'CA445566778',
//                'admin_id' => User::first()->id,
//                'business_name' => 'Jane Smith Design',
//                'business_description' => 'Jane Smith Design provides creative design services for businesses, including branding, graphic design, and web development.',
//                'company_name' => null,
//                'company_address' => null,
//                'company_tax_id' => null,
//                'country_of_incorporation' => null,
//                'business_website' => null,
//                'theme_color' => '#3357FF',
//                'email_signature_template' => self::generateEmailSignatureTemplate('PersonalBrand2', 'Jane Smith Design', 'Jane Smith Design provides creative design services for businesses, including branding, graphic design, and web development.', null, '#3357FF', 'admin@example.com', null),
//                'tax_class_id' => TaxClass::first()->id,
//                'acronym' => 'JSD',
//                'contact_number' => '444-444-4444',
//                'admin_email' => 'admin@janesmithdesign.com',
//                'payment_provider_id' => $iceNoxProvider->id,
//            ],
//            [
//                'org_type' => 'P',
//                'citizenship' => 'UK',
//                'tax_id' => 'UK556677889',
//                'admin_id' => User::first()->id,
//                'business_name' => 'Michael Johnson Photography',
//                'business_description' => 'Michael Johnson Photography offers professional photography services for events, portraits, and commercial projects.',
//                'company_name' => null,
//                'company_address' => null,
//                'company_tax_id' => null,
//                'country_of_incorporation' => null,
//                'business_website' => null,
//                'theme_color' => '#FF33A1',
//                'email_signature_template' => self::generateEmailSignatureTemplate('PersonalBrand3', 'Michael Johnson Photography', 'Michael Johnson Photography offers professional photography services for events, portraits, and commercial projects.', null, '#FF33A1', 'admin@example.com', null),
//                'tax_class_id' => TaxClass::first()->id,
//                'acronym' => 'MJP',
//                'contact_number' => '333-333-3333',
//                'admin_email' => 'admin@michaeljohnsonphotography.com',
//                'payment_provider_id' => $iceNoxProvider->id,
//            ],
        ];

        foreach ($brands as $brandData) {
            $brand = Brand::create($brandData);
            $brand->additionalPaymentProviders()->attach($manualExternalProvider->id); // Attach Manual/External provider
        }
    }

    public static function generateEmailSignatureTemplate($name, $businessName, $businessDescription, $businessWebsite, $themeColor, $adminEmail, $logoUrl)
    {
        return <<<HTML
<div style="font-family: Arial, sans-serif; color: #333;">
    <div style="display: flex; align-items: center;">
        <img src="{$logoUrl}" alt="{$name} Logo" style="height: 50px; margin-right: 10px;">
        <div>
            <span style="color: {$themeColor};">{$businessName}</span>
        </div>
    </div>
    <div style="margin-top: 10px;">
        <p>{$businessDescription}</p>
        <p>
            <strong>Contact:</strong><br>
            <a href="mailto:{$adminEmail}" style="color: {$themeColor};">{$adminEmail}</a><br>
            <a href="{$businessWebsite}" style="color: {$themeColor};">{$businessWebsite}</a>
        </p>
    </div>
    <div style="margin-top: 10px; border-top: 1px solid #ccc; padding-top: 10px;">
        <p style="font-size: 0.9em; color: #777;">Best regards,<br>{$businessName} Team</p>
    </div>
</div>
HTML;
    }
}
