<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ValidationZipCodeRequest;
use App\Services\ZipcodeValidationService;

class ValidationController extends Controller
{

    protected $zipcodeValidationService;

    public function __construct(ZipcodeValidationService $zipcodeValidationService)
    {
        $this->zipcodeValidationService = $zipcodeValidationService;
    }

    public function validateZipCode(ValidationZipCodeRequest $request)
    {
        $validated = $request->validated();

        $validationResponse = $this->zipcodeValidationService->validateZipCode($validated['zip_code'], $validated['country_code']);

        if (count($validationResponse['results']) > 0) {
            return response()->json(['success' => true, 'message' => 'Zip code validation success'], 200);
        }

        return response()->json(['success' => false, 'message' => 'Zip code validation failed'], 400);
    }
}
