<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;


class ZipcodeValidationService
{

    protected $apiKey;
    protected $baseUrl;

    public function __construct()
    {
        $this->apiKey = config('services.zipcodestack.api_key');
        $this->baseUrl = 'https://api.zipcodestack.com/v1/';
    }


    public function validateZipCode($zipCode, $countryCode)
    {
        $response = Http::withHeaders([
            'apikey' => $this->apiKey,
            'Content-Type' => 'application/json',
        ])->get($this->baseUrl . "search", [
            'codes' => $zipCode,
            'country' => $countryCode
        ]);

        return $response->json();
    }


}
