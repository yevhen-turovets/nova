<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ApiKey;
use App\Models\Brand;
use Illuminate\Http\Request;

class BrandController extends Controller
{
    public function getCurrentBrand(Request $request)
    {
        $brandId = $request->attributes->get('brand_id');

        $brand = Brand::find($brandId);

        return response()->json($brand);
    }
}
