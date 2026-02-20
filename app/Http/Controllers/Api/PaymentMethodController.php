<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PaymentMethod;
use Illuminate\Http\Request;

class PaymentMethodController extends Controller
{
    public function getPaymentMethods(Request $request)
    {
        $brandId = $request->attributes->get('brand_id');
        $paymentMethods = PaymentMethod::whereHas('paymentProvider.brands', function ($query) use ($brandId) {
            $query->where('brands.id', $brandId);
        })->get();

        return response()->json($paymentMethods);
    }
}
