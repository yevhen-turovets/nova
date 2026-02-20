<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Session;
use Inertia\Inertia;

class BrandController extends Controller
{
    public function setBrand(int $brandId)
    {
        $brandIdValue = $brandId === 0 ? null : $brandId;
        Session::put('selected_brand', $brandIdValue);

        $novaPath = Config::get('nova.path', 'admin');

        return Inertia::location(env('APP_URL') . $novaPath . '/dashboards/main');
    }
}
