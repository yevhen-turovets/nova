<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    protected $fillable = ['invoice_number', 'order_id', 'issue_date'];

    protected $casts = [
        'issue_date' => 'date',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}