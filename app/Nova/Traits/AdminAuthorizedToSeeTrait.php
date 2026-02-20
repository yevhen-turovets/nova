<?php

namespace App\Nova\Traits;


trait AdminAuthorizedToSeeTrait
{
    public function authorizedToSee($request)
    {
        return auth()->user()->isAdmin();
    }
}

