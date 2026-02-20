<?php

namespace App\Nova\Traits;


trait SellerAuthorizedToSeeTrait
{
    public function authorizedToSee($request)
    {
        return auth()->user()->isSeller();
    }
}


