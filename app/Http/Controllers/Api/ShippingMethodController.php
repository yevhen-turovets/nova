<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DeliveryMethod;
use Illuminate\Http\Request;

class ShippingMethodController extends Controller
{
    public function getShippingMethods(Request $request)
    {

        $shippingMethods = DeliveryMethod::where('brand_id', $request->get('brand_id'))->get();

        return response()->json($shippingMethods);
    }
}
