<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\ValidationException;

class Stock extends Model
{
    protected $fillable = [
        'product_id',
        'login',
        'password',
        'status',
        'order_id',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    protected static function boot()
    {
        parent::boot();

        static::saving(function ($stock) {
            if ($stock->status === 'sold' && is_null($stock->order_id)) {
                throw ValidationException::withMessages(['order_id' => 'Order is required when status is sold.']);
            }

            if (!is_null($stock->order_id) && $stock->status !== 'sold') {
                throw ValidationException::withMessages(['status' => 'Status must be sold when an order is set.']);
            }
        });
    }
}