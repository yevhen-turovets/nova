<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\LoggingService;
use App\Models\Payment;
use App\Models\Order;
use App\Models\OrderStatus;

class IceNoxCallbackController extends Controller
{
    public function handlePatch(Request $request)
    {
        $data = $request->json()->all();
        LoggingService::log('info', 'IceNoxCallback', 'Received callback', json_encode($data));

        $paymentHash = $data['paymentid'] ?? null;
        $paymentStatus = $data['paymentstatus'] ?? null;

        if ($paymentHash && $paymentStatus) {
            $payment = Payment::where('payment_hash', $paymentHash)->first();

            if ($payment) {
                if ($paymentStatus === 'completed') {
                    $payment->update(['status' => 'completed', 'confirmation_date' => now()]);

                    $order = $payment->order;
                    if ($order->status->system_name === 'payment_in_progress') {
                        $order->update(['status_id' => OrderStatus::where('system_name', 'new')->first()->id]);
                    }
                } else {
                    $payment->update(['status' => 'failed']);
                }
            }
        }
    }
}