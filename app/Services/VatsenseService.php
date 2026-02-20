<?php

namespace App\Services;


use Illuminate\Support\Facades\Http;

class VatsenseService
{
    protected $apiKey;
    protected $client;
    protected $baseUrl = 'https://api.vatsense.com/1.0';

    public function __construct()
    {
        $this->apiKey = config('services.vatsense.api_key');

        $this->client = Http::withHeaders([
            'Content-Type' => 'application/json',
        ])->withBasicAuth('user', $this->apiKey);
    }


    public function getCountryRates()
    {
        $response = $this->client->timeout(30)->get($this->baseUrl . '/rates');;

        return $response->json();
    }

}
