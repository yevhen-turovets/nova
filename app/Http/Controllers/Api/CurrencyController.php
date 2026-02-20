<?php

namespace App\Http\Controllers\Api;

use App\Helpers\CurrencyFormatter;
use App\Http\Controllers\Controller;

class CurrencyController extends Controller
{
    public function getCurrency()
    {
        $currencyData = CurrencyFormatter::getCurrencyData(config('app.instance_currency'));
        return response()->json($currencyData);
    }
}
