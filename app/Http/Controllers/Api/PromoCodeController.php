<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\PromoCodeCheckRequest;
use App\Models\PromoCode;

class PromoCodeController extends Controller
{
    public function checkPromoCode(PromoCodeCheckRequest $request)
    {

        $promoCode = PromoCode::with('categories:id')->where('name', $request->input('code'))
            ->where('status', 'active')
            ->first();

        
        if ($promoCode) {
            return response()->json($promoCode);
        }

        return response()->json(['error' => 'Invalid promo code'], 404);
    }
}
