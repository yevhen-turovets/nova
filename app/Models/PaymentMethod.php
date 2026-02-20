<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class PaymentMethod extends Model
{
    protected $fillable = ['name', 'is_enabled', 'payment_provider_id'];

    protected $appends = ['dark_image_path', 'light_image_path'];

    protected $hidden = ['dark_icon', 'light_icon'];

    public function paymentProvider()
    {
        return $this->belongsTo(PaymentProvider::class);
    }


    public function getDarkImagePathAttribute()
    {
        return $this->dark_icon ? asset("/storage/$this->dark_icon") : null;
    }

    public function getLightImagePathAttribute()
    {
        return $this->light_icon ? asset("/storage/$this->light_icon") : null;
    }

}
