<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\OrderTrackingHashRequest;
use App\Http\Requests\OrderTrackingRequest;
use App\Models\Country;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\JsonResponse;
use App\Services\PaymentServiceFactory;

class OrderTrackingController extends Controller
{
    /**
     * Get order details by unique hash.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getOrderDetailsByHash(OrderTrackingRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $order = Order::with(['orderItems.product', 'customer', 'status', 'brand', 'invoice', 'payments'])
            ->where('access_key_hash', $request->input('hash'))
            ->firstOrFail();

        $country = Country::where('code', $order->customer->country)->first();

        $latestPayment = $order->payments()->latest()->first();

        $canRequestCancellation = !in_array($order->status->superstatus, ['in_progress', 'completed', 'cancelled']);

        $orderDetails = [
            'id' => $order->id,
            'order_id' => $order->readable_id,
            'status' => $order->status->display_name,
            'message' => $order->status->message,
            'can_request_cancellation' => $canRequestCancellation,
            'customer' => $order->customer,
            'country' => $country ?? null,
            'products' => $order->orderItems->map(function ($item) {
                return [
                    'name' => $item->product->name,
                    'quantity' => $item->qty,
                    'price' => (float)$item->product->price,
                    'customization_form_content' => $item->customization_form_content,
                    'login_form_content' => json_decode($item->login_form_content),
                    'product_options' => $item->product_options
                ];
            }),
            'subtotal' => $order->subtotal_price,
            'discount' => $order->discount,
            'discountAmount' => $order->discount_amount,
            'tax' => $order->tax_amount,
            'shippingFee' => $order->deliveryMethod->price,
            'eta' => $order->deliveryMethod->description,
            'paymentMethod' => $latestPayment ? $latestPayment->paymentMethod->name : 'N/A',
            'paymentStatus' => $latestPayment ? $latestPayment->status : 'N/A',
            'payment_id' => $latestPayment ? $latestPayment->id : null,
            'total' => (float)$order->total_amount,
            'countryTax' => $country->tax,
            'invoice_id' => $order->invoice ? $order->invoice->id : null,
            'ordered_at' => $order->ordered_at
        ];

        return response()->json($orderDetails);
    }

    /**
     * Request order cancellation by hash.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function requestOrderCancellation(OrderTrackingRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $order = Order::where('access_key_hash', $request->input('hash'))->firstOrFail();

        if (in_array($order->status->superstatus, ['in_progress', 'completed'])) {
            return response()->json(['error' => 'Order cannot be cancelled'], 403);
        }

        $order->update(['status_id' => \App\Models\OrderStatus::where('system_name', 'canceled_by_customer')->first()->id]);

        // Automatically issue a refund for the order
        $this->issueRefund($order);

        return response()->json(['message' => 'Order cancellation requested successfully']);
    }

    /**
     * Get order tracking hash by email and readable ID.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getOrderTrackingHash(OrderTrackingHashRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $order = Order::whereHas('customer', function ($query) use ($request) {
            $query->where('email', $request->input('email'));
        })->where('readable_id', $request->input('readable_id'))->firstOrFail();

        return response()->json(['hash' => $order->access_key_hash]);
    }

    /**
     * Issue a refund for the given order.
     *
     * @param \App\Models\Order $order
     * @return void
     */
    protected function issueRefund(Order $order): void
    {
        $payment = $order->payments()->where('status', 'completed')->first();

        if ($payment) {
            $paymentService = PaymentServiceFactory::create($payment->paymentProvider);
            $paymentService->processRefund($payment, null, 'Order cancellation');
        }
    }
}
