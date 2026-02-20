<?php

namespace App\Nova\Dashboards;

use App\Nova\Traits\SellerAuthorizedToSeeTrait;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Laravel\Nova\Dashboard;
use Webdeva\Xcard\Xcard;

class SellerOrderMessages extends Dashboard
{
    use SellerAuthorizedToSeeTrait;

    /**
     * Get the cards for the dashboard.
     *
     * @return array
     */
    public function cards()
    {
        return [
            (new
            Xcard("full"))->
            config(
                [
                    "component" => "Messages",
                    'cardType' => "plain",
                    'service' => 'MessageService',
                    'session' => Session::all(),
                    'user_id' => Auth::id(),
                    'seller_id' => Auth::user()->seller?->id ?? null,
                    'seller_data' => Auth::user()->seller ?? null
                ]
            )
            //
        ];
    }

    /**
     * Get the URI key for the dashboard.
     *
     * @return string
     */
    public function uriKey()
    {
        return 'seller-order-messages';
    }
}
