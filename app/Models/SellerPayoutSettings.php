<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Auth;

class SellerPayoutSettings extends Model
{
    use HasFactory;

    protected $fillable = [
        'seller_id',
        'swift_code',
        'currency',
    ];

    public function seller()
    {
        return $this->belongsTo(Seller::class);
    }

    public static function boot()
    {
        parent::boot();

        static::saving(function ($model) {
            if (!$model->seller_id) {
                $model->seller_id = Seller::where('user_id', Auth::id())->value('id');
            }
        });
    }
}
