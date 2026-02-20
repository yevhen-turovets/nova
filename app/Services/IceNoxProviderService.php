<?php

namespace App\Services;

use App\Models\Payment;
use App\Models\Refund;
use Illuminate\Support\Facades\Http;
use App\Services\LoggingService;
use Exception;

class IceNoxProviderService
{
    private static array $paymentMethodNames = [
        1 => 'cards',
        2 => 'stripe-apple-pay',
        3 => 'stripe-google-pay',
        4 => 's-paypal',
    ];

    public function processPayment(Payment $payment)
    {
        $requestData = [
            'paymentmethod' => self::$paymentMethodNames[$payment->paymentMethod->id] ?? 'cards',
            'orderid' => $payment->order->readable_id,
            'amount' => $payment->amount,
            'shipping' => $payment->shipping,
            'discount' => $payment->discount,
            'total' => $payment->total,
            'currency' => config('app.instance_currency'),
            'product' => $payment->product,
            'customer_email' => $payment->customer_email,
            'customer_first_name' => $payment->customer_first_name,
            'customer_last_name' => $payment->customer_last_name,
            'customer_phone' => $payment->customer_phone,
            'customer_address' => $payment->customer_address,
            'customerid' => $payment->order->customer->readable_id,
            'notification_url' => $payment->paymentProvider->hooks_on && $payment->paymentProvider->callback_url ? $payment->paymentProvider->callback_url : null,
            'notification_mode' => $payment->paymentProvider->hooks_on && $payment->paymentProvider->callback_url ? 'default' : 'off',
            'shippingmethod' => $payment->shipping_method,
            'redirect_url' => $payment->order->referrer . '/order-tracking/' . $payment->order->access_key_hash . '?justPlaced=true',
            'express_redirect' => true,
        ];

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . config('services.icenox.api_key'),
            'Content-Type' => 'application/json',
        ])->post('https://imp.icenox.com/api/payment/create/', $requestData);


        $curlCommand = $this->generateCurlCommand($requestData);

        if ($response->successful()) {
            $data = $response->json();
            $payment->update([
                'payment_hash' => $data['paymentid'],
                'payment_url' => $data['url'],
                'status' => 'pending',
                'request_curl' => $curlCommand,
                'response' => json_encode($data),
            ]);
            LoggingService::log('info', 'IceNoxProviderService', 'Payment processed successfully', json_encode($data));
            return $data;
        } else {
            $data = $response->json();
            if ($data) {
                $payment->update([
                    'status' => 'failed',
                    'payment_message' => $data['message'] ?? 'Unknown error',
                    'request_curl' => $curlCommand,
                    'response' => json_encode($data),
                ]);
                LoggingService::log('error', 'IceNoxProviderService', 'Payment creation failed', json_encode($data));
                throw new \Exception('Payment creation failed: ' . $data['message']);
            } else {
                LoggingService::log('error', 'IceNoxProviderService', 'Payment creation failed, no server response');
                throw new \Exception('Payment creation failed, no server response');
            }
        }
    }

    private function generateCurlCommand(array $requestData): string
    {
        $curl = "curl -X POST 'https://imp.icenox.com/api/payment/create/' ";
        $curl .= "-H 'Authorization: Bearer " . config('services.icenox.api_key') . "' ";
        $curl .= "-H 'Content-Type: application/json' ";
        $curl .= "-d '" . json_encode($requestData) . "'";

        return $curl;
    }

    public function processRefund(Payment $payment, ?float $refundAmount, string $refundReason)
    {
        if (is_null($refundAmount)) {
            $totalRefunded = $payment->refunds()->where('refund_status', 'completed')->sum('refund_amount');
            $refundAmount = $payment->amount - $totalRefunded;
        }

        $requestData = [
            'payment_id' => $payment->payment_hash,
            'refund_amount' => $refundAmount,
            'refund_currency' => 'USD',
            'refund_reason' => $refundReason,
        ];

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . config('services.icenox.api_key'),
            'Content-Type' => 'application/json',
        ])->post('https://imp.icenox.com/api/refund/create/', $requestData);

        $curlCommand = $this->generateCurlCommand($requestData);

        $refund = new Refund([
            'payment_id' => $payment->id,
            'refund_amount' => $refundAmount,
            'refund_curl_request' => $curlCommand,
            'refund_response' => $response->body(),
        ]);

        $data = $response->json();
        if ($response->successful() && $data['success']) {
            $refund->refund_status = 'completed';
            $refund->save();

            $totalRefunded = $payment->refunds()->sum('refund_amount');
            if ($totalRefunded >= $payment->amount) {
                $payment->status = 'refunded';
            } else {
                $payment->status = 'partially_refunded';
            }
            LoggingService::log('info', 'IceNoxProviderService', 'Refund processed successfully', json_encode($data));
            $payment->save();
        } else {
            $refund->refund_status = 'failed';
            $refund->save();
            LoggingService::log('error', 'IceNoxProviderService', 'Refund failed', json_encode($data));
            throw new \Exception('Refund failed: ' . $data['message']);
        }

        if ($payment->paymentProvider->hooks_on) {
            $this->triggerRefundHook($payment, $refund);
        }
    }

    private function triggerRefundHook(Payment $payment, Refund $refund)
    {
        // Implement the logic to trigger the refund hook
        // This could involve sending a notification, calling an external API, etc.
    }
}
