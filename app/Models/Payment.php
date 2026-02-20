<?php

namespace App\Models;

use App\Events\OrderStatusUpdated;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'order_id',
        'payment_provider_id',
        'payment_method_id',
        'amount',
        'shipping',
        'discount',
        'total',
        'product',
        'customer_email',
        'customer_first_name',
        'customer_last_name',
        'customer_phone',
        'customer_address',
        'shipping_method',
        'status',
        'payment_hash',
        'payment_url',
        'payment_message',
        'order_redirect_link',
        'request_curl',
        'response',
        'initiation_date',
        'confirmation_date',
    ];

    protected $casts = [
        'initiation_date' => 'datetime',
        'confirmation_date' => 'datetime',
    ];

    protected static function boot(): void
    {
        parent::boot();

        static::updated(function ($payment) {
            $payment->order->customer->calculateTotalSpent();
        });
        
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function paymentProvider()
    {
        return $this->belongsTo(PaymentProvider::class);
    }

    public function paymentMethod()
    {
        return $this->belongsTo(PaymentMethod::class);
    }

    public function refunds()
    {
        return $this->hasMany(Refund::class);
    }

    public static function getStatusOptions()
    {
        return [
            'pending' => 'Pending',
            'completed' => 'Completed',
            'failed' => 'Failed',
            'expired' => 'Expired',
            'canceled' => 'Canceled',
            'refunded' => 'Refunded',
            'partially_refunded' => 'Partially Refunded',
        ];
    }
}
