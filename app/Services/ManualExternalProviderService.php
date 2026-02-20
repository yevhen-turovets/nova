<?php

namespace App\Services;

use App\Models\Payment;
use App\Models\Refund;

class ManualExternalProviderService
{
    public function processPayment(Payment $payment)
    {
        // Dummy implementation for manual/external payment
        $payment->update([
            'status' => 'pending',
            'payment_message' => 'Manual/External payment initiated',
        ]);

        return [
            'payment_hash' => $payment->payment_hash,
            'payment_url' => null,
        ];
    }

    public function processRefund(Payment $payment, float $refundAmount, string $refundReason)
    {
        $refund = new Refund([
            'payment_id' => $payment->id,
            'refund_amount' => $refundAmount,
            'refund_status' => 'completed',
            'refund_curl_request' => null,
            'refund_response' => null,
        ]);

        $refund->save();

        $totalRefunded = $payment->refunds()->sum('refund_amount');
        if ($totalRefunded >= $payment->amount) {
            $payment->status = 'refunded';
        } else {
            $payment->status = 'partially_refunded';
        }

        $payment->save();
    }
}