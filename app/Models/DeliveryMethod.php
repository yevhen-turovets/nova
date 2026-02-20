<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeliveryMethod extends Model
{
    protected $fillable = ['title', 'description', 'price'];

    protected $casts = [
        'price' => 'float'
    ];


    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }
}
