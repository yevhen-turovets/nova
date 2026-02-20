<?php

namespace Webdeva\Xcard;

use App\Models\Product;

class OverviewService
{

    public function getData(){
       return Product::get()->tojson();
    }

}
