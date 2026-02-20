<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Refund extends Model
{
    protected $fillable = [
        'payment_id',
        'refund_amount',
        'refund_date',
        'refund_status',
        'refund_curl_request',
        'refund_response',
    ];

    public function payment()
    {
        return $this->belongsTo(Payment::class);
    }
}