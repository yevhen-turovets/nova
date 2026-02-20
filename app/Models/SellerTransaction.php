<?php

namespace App\Models;

use App\Notifications\CustomNovaNotification;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;

class SellerTransaction extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'seller_id',
        'amount',
        'requested_transaction_date',
        'actual_transaction_date',
        'type_id',
        'status_id',
        'admin_notes',
        'created_on_utc',
    ];

    protected $casts = [
        'requested_transaction_date' => 'datetime',
        'actual_transaction_date' => 'datetime',
        'created_on_utc' => 'datetime',
        'processed_at' => 'datetime'
    ];

    public function sellerStatus()
    {
        return $this->belongsTo(SellerTransactionType::class);
    }

    public function status()
    {
        return $this->belongsTo(SellerTransactionStatus::class, 'status_id', 'id');
    }

    public function type()
    {
        return $this->belongsTo(SellerTransactionType::class);
    }

    public function seller()
    {
        return $this->belongsTo(Seller::class, 'seller_id');
    }


    protected static function booted()
    {
        static::creating(function ($payout) {
            $payoutSettings = SellerPayoutSettings::where('seller_id', $payout->seller_id)->first();

            if (!$payoutSettings || !$payoutSettings->payout_destination) {
                throw new \Exception('You need to set up your Payout Settings before requesting a payout.');
            }

            $payout->payout_type = $payoutSettings->payout_type;
            $payout->payout_destination = $payoutSettings->payout_destination;
            $payout->currency = $payoutSettings->currency ?? 'USD';
            $payout->swift_code = $payoutSettings->swift_code;
            $payout->crypto_name = $payoutSettings->crypto_name;
        });

        static::updated(function ($payout) {
            if ($payout->wasChanged('status_id') && $payout->getOriginal('status_id') !== $payout->status_id) {
                $payoutStatus = SellerTransactionStatus::find($payout->status_id);
                $payoutType = SellerTransactionType::find($payout->type_id);
                $amount = $payout->amount;
                $currency = $payout->currency;
                if ($payoutStatus && $payoutType) {
                    $message = "$payoutType->display_name transaction for the amount of $amount $currency has changed status to $payoutStatus->display_name.";
                    $message = $payout->admin_notes ? $message . " $payout->admin_notes" : $message;
                    Notification::send($payout->seller->user, CustomNovaNotification::make()
                        ->message($message)
                        ->type('info'));
                }
            }
        });

        static::saving(function ($model) {
            $userId = Auth::id();
            $sellerId = Seller::where('user_id', $userId)->value('id');

            if (!$model->exists) {
                $model->requested_transaction_date = now()->format('Y-m-d H:i:s');
                $model->actual_transaction_date = null;

                if (!$model->type_id) {
                    $model->type_id = 2;
                }
                if (!$model->status_id) {
                    $model->status_id = 1;
                }
            }

            if (!$model->seller_id) {
                $model->seller_id = $sellerId;
            }

            if (!$model->created_on_utc) {
                $model->created_on_utc = now()->format('Y-m-d H:i:s');
            }

            if ($model->isDirty('status_id')) {
                if ($model->status_id == 2) { // Done
                    $model->processed_at = now();
                    $model->actual_transaction_date = now();
                } elseif ($model->status_id == 4) { // Canceled
                    $model->processed_at = now();
                }
            }
        });
    }

    public static function insertTransaction($sellerId, $amount, $type, $status)
    {
        $typeId = SellerTransactionType::where('display_name', $type)->value('id');
        $statusId = SellerTransactionStatus::where('display_name', $status)->value('id');

        if (empty($typeId) || empty($sellerId) || empty($statusId)) {
            return;
        }

        $payoutSettings = SellerPayoutSettings::where('seller_id', $sellerId)->first();

        if (!$payoutSettings) {
            throw new \Exception('Payout settings are empty. Please fill in your payout settings to make a payment.');
        }

        SellerTransaction::create([
            'seller_id' => $sellerId,
            'amount' => $amount,
            'currency' => $payoutSettings->currency,
            'requested_transaction_date' => now()->subDays(rand(1, 30)),
            'actual_transaction_date' => rand(0, 1) ? now()->subDays(rand(0, 30)) : null,
            'type_id' => $typeId,
            'status_id' => $statusId,
            'payout_destination' => $payoutSettings->payout_destination,
        ]);
    }
}
