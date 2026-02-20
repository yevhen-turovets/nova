<?php

namespace App\Nova\Traits;

use Illuminate\Http\Request;

trait HideActionButtonsTrait
{
    // To hide the delete button from row
    public function authorizedToDelete(Request $request)
    {
        return false;
    }

    // To hide the view button from row
    public function authorizedToView(Request $request)
    {
        return false;
    }

    public function authorizedToReplicate(Request $request)
    {
        return false;
    }

}
