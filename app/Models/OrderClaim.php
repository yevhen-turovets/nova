<?php

namespace App\Models;

use App\Notifications\CustomNovaNotification;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;

class OrderClaim extends Model
{

    public $timestamps = false;

    protected $fillable = [
        'order_id',
        'seller_id',
        'created_on_utc',
        'seller_commission',
    ];

    protected $appends = ['status'];


    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function seller()
    {
        return $this->belongsTo(Seller::class);
    }

    public function calculateCommission()
    {
        $this->seller_commission = $this->order->orderItems->sum('seller_commission');
    }

    public function getStatusAttribute()
    {
        $orderStatusId = $this->order->status_id;

        $statusIds = OrderStatus::whereIn('display_name', ['Needs Customer Input', 'Done'])
            ->pluck('id', 'display_name');

        $baseStatus = match ($orderStatusId) {
                $statusIds['Needs Customer Input'] ?? null => 'Awaiting Input',
                $statusIds['Done'] ?? null => 'Completed',
            default => 'Claimed',
        };

        return $baseStatus;
    }

    public static function checkOrderStatus($orderId, $sellerId, $isSuperSeller)
    {
        $statusIds = OrderStatus::whereIn('display_name', ['Needs Customer Input', 'Done'])
            ->pluck('id', 'display_name');

        $orderStatusId = Order::where('id', $orderId)->value('status_id');

        $claimedOrder = OrderClaim::where('order_id', $orderId)
            ->join('sellers as s', 's.id', '=', 'order_claims.seller_id')
            ->select('s.id as seller_id', 's.first_name', 's.last_name', 's.works_for_supplier_id')
            ->first();

        if ($orderStatusId === ($statusIds['Done'] ?? null)) {
            return 'Completed';
        }

        if (!$claimedOrder) {
            return 'Unclaimed';
        }

        if (!$isSuperSeller && $claimedOrder->seller_id !== $sellerId) {
            return '';
        }

        if ($isSuperSeller) {
            if ($claimedOrder->works_for_supplier_id === $sellerId) {
                return 'Claimed by ' . $claimedOrder->first_name . ' ' . $claimedOrder->last_name;
            }

            return 'Claimed';
        }

        return match ($orderStatusId) {
                $statusIds['Needs Customer Input'] ?? null => 'Awaiting Input',
            default => 'Claimed',
        };
    }
}
