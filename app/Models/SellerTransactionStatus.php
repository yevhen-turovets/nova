<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SellerTransactionStatus extends Model
{
    protected $fillable = ['system_name', 'display_name', 'description'];

    public function sellerTransactions()
    {
        return $this->hasMany(SellerTransaction::class);
    }
}
