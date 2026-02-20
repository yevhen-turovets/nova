<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;

class OrderStatus extends Model
{
    use SoftDeletes;

    protected $fillable = ['system_name', 'display_name', 'description', 'superstatus', 'message'];

    protected $casts = [
        'superstatus' => 'string',
    ];

    const PAYMENT_NOT_INITIATED = 'payment_not_initiated';
    const PAYMENT_IN_PROGRESS = 'payment_in_progress';
    const PAYMENT_FAILURE = 'payment_failure';
    const NEW_STATUS = 'new';
    const PROCESSING = 'processing';
    const AUTO_PROCESSING = 'auto_processing';
    const NEEDS_CUSTOMER_INPUT = 'needs_customer_input';
    const CANCELED_BY_CUSTOMER = 'canceled_by_customer';
    const CANCELED_BY_STORE = 'canceled_by_store';
    const DONE = 'done';


    public static function getSuperstatusOptions()
    {
        return [
            'incomplete' => 'Incomplete',
            'new' => 'New',
            'in_progress' => 'In Progress',
            'problematic' => 'Problematic',
            'cancelled' => 'Cancelled',
            'completed' => 'Completed',
        ];
    }

    public function orders()
    {
        return $this->hasMany(Order::class, 'status_id');
    }

    public function admins()
    {
        return $this->hasMany(User::class, 'admin_id', 'id');
    }

    public static function boot()
    {
        parent::boot();

        static::creating(function ($orderStatus) {
            $orderStatus->admin_id = Auth::id();
        });

        static::deleted(function ($orderStatus) {
            if (!$orderStatus->orders()->exists()) {
                $orderStatus->forceDelete();
            }
        });
    }
}
