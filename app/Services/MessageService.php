<?php

namespace App\Services;


use App\Http\Resources\MessageResource;
use App\Jobs\SaveMessageJob;
use App\Models\Message;
use App\Models\Order;
use App\Models\Seller;

class MessageService
{

    public function sendCancelledOrderMessage(Order $order)
    {
        $message = Message::create([
            'type' => 'text',
            'order_id' => $order->id,
            'content' => "We regret to inform you that your order $order->readable_id
                                has been canceled. Unfortunately, we
                                were unable to complete the order",
            'read_at' => now(),
            'brand_id' => $order->brand_id,
        ]);

        $message->load(['seller.user', 'customer', 'order', 'brand.admin']);

        SaveMessageJob::dispatch((new MessageResource($message))->resolve());
    }

    public function sendOrderPlacedMessage(Order $order)
    {
        $message = Message::create([
            'type' => 'text',
            'order_id' => $order->id,
            'content' => "We're excited to confirm that your order $order->readable_id has been successfully paid and placed.",
            'read_at' => now(),
            'brand_id' => $order->brand_id,
        ]);

        $message->load(['seller.user', 'customer', 'order', 'brand.admin']);

        SaveMessageJob::dispatch((new MessageResource($message))->resolve());
    }

    public function sendOrderCompletedMessage(Order $order, Seller $seller)
    {
        $message = Message::create([
            'type' => 'text',
            'order_id' => $order->id,
            'content' => "Order $order->readable_id has been completed by seller.",
            'read_at' => now(),
            'seller_id' => $seller->id,
            'sent_from_id' => $seller->user_id
        ]);

        $message->load(['seller.user', 'customer', 'order', 'brand.admin']);

        SaveMessageJob::dispatch((new MessageResource($message))->resolve());
    }

    public function sendSellerChangedMessage(Order $order, $previousSellerId, $currentSellerId)
    {

        $previousSeller = Seller::find($previousSellerId);
        $currentSeller = Seller::find($currentSellerId);
        if ($previousSeller && $currentSeller) {
            $message = Message::create([
                'type' => 'text',
                'order_id' => $order->id,
                'content' => "We wanted to let you know that the seller of your order has been changed from $previousSeller->full_name to $currentSeller->full_name",
                'read_at' => now(),
                'brand_id' => $order->brand_id,
            ]);

            $message->load(['seller.user', 'customer', 'order', 'brand.admin']);

            SaveMessageJob::dispatch((new MessageResource($message))->resolve());
        }
    }

    public function sendSellerStartedProcessingMessage(Order $order, $currentSellerId)
    {
        $currentSeller = Seller::find($currentSellerId);
        if ($currentSeller) {
            $message = Message::create([
                'type' => 'text',
                'order_id' => $order->id,
                'content' => "We are excited to let you know that seller $currentSeller->full_name started processing your order! Thank you for choosing us.",
                'read_at' => now(),
                'brand_id' => $order->brand_id,
            ]);

            $message->load(['seller.user', 'customer', 'order', 'brand.admin']);

            SaveMessageJob::dispatch((new MessageResource($message))->resolve());
        }
    }

    public function handleOrderStatusChange(array $messageData)
    {
        $message = Message::create([
            'type' => $messageData['type'],
            'order_id' => $messageData['order_id'],
            'read_at' => now(),
            'content' => $messageData['content'],
        ]);
        SaveMessageJob::dispatch((new MessageResource($message))->resolve());
    }

}
