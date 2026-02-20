<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Country;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Stevebauman\Location\Facades\Location;

class CountryController extends Controller
{
    public function index(Request $request)
    {

        $sortBy = $request->get('sort_by', 'name');
        $sortOrder = $request->get('sort_order', 'asc');
        $search = $request->get('search');
        $perPage = $request->get('per_page', 9);

        $userCountryData = null;

        // get user location
        if ($position = Location::get($request->ip())) {
            $userCountryData = $position;
        }

        $userCountry = $userCountryData?->countryCode ? Country::where('code', $userCountryData->countryCode)->where('is_active', true)->first() : null;

        $query = Country::query();

        if ($search !== null) {
            $query->where('name', 'like', "%$search%");
        }

        $query->orderBy('priority', 'asc');
        $query->orderBy($sortBy, $sortOrder);

        $countries = $query->paginate($perPage);

        // add user country to the beginning
        if ($userCountry) {
            $countriesCollection = $countries->getCollection();


            if ($countriesCollection->contains('id', $userCountry->id)) {
                $countriesCollection = $countriesCollection->filter(function ($country) use ($userCountry) {
                    return $country->id != $userCountry->id;
                });
            }
            
            $countriesCollection->prepend($userCountry);

            $countries->setCollection($countriesCollection);
        }

        return response()->json($countries);
    }

    public function getTaxCountries(Request $request)
    {
        $taxCountries = Country::where('tax', '>', 0)->get();

        return response()->json($taxCountries);
    }
}
