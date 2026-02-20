<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\City;
use Illuminate\Http\Request;

class CityController extends Controller
{
    public function index(Request $request)
    {

        $sortBy = $request->get('sort_by', 'id');
        $sortOrder = $request->get('sort_order', 'asc');
        $search = $request->get('search');
        $countryCode = $request->get('country_code');

        $query = City::with(['country']);

        if ($countryCode !== null) {
            $query->whereHas('country', function ($q) use ($countryCode) {
                $q->where('code', $countryCode);
            });
        }

        if ($search !== null) {
            $query->where('name', 'like', "%$search%");
        }

        $query->orderBy($sortBy, $sortOrder);

        $countries = $query->paginate($request->get('per_page', 10));

        return response()->json($countries);
    }

}
