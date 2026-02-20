<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PromoCode extends Model
{
    protected $fillable = [
        'name',
        'influencer_name',
        'influencer_cut',
        'product_discount',
        'status',
    ];

    public function categories()
    {
        return $this->belongsToMany(Category::class, 'promo_code_category');
    }
}