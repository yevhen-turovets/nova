<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentProvider extends Model
{
    protected $fillable = ['name', 'hooks_on', 'callback_url'];

    public function paymentMethods()
    {
        return $this->hasMany(PaymentMethod::class);
    }

    public function brands()
    {
        return $this->hasMany(Brand::class, 'payment_provider_id');
    }
}
