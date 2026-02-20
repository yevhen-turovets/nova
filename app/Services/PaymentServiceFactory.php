<?php

namespace App\Services;

use App\Models\PaymentProvider;

class PaymentServiceFactory
{
    public static function create(PaymentProvider $provider)
    {
        switch ($provider->name) {
            case 'IceNox':
                return new IceNoxProviderService();
            case 'Manual/External':
                return new ManualExternalProviderService(); // Added Manual/External provider service
            default:
                throw new \Exception("Payment provider service not implemented for: " . $provider->name);
        }
    }
}