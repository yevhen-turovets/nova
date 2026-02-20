<?php

namespace App\Jobs;

use Ably\AblyRest;
use App\Events\MessageSent;
use App\Models\Message;
use App\Models\Order;
use App\Models\OrderClaim;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class UpdateSellerOrdersListJob implements ShouldQueue
{
    use Queueable;

    protected $order;
    protected $type;

    /**
     * Create a new job instance.
     */
    public function __construct($order, string $type)
    {
        $this->order = $order;
        $this->type = $type;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        try {
            $ably = app(AblyRest::class);
            // Publish the message to the specified channel
            $deliveryMethodTime = $this->order->deliveryMethod->time_in_minutes;
            $this->order->dueDate = Order::calculateDueDate("$deliveryMethodTime minutes", $this->order->created_at);
            $this->order->claimStatus = Order::getClaimStatus($this->order->status_id);
            $this->order->productName = $this->order->orderItems->first()?->product->name;
            $this->order->productImage = $this->order->orderItems->first()?->product->icon;
            $this->order->total_products = $this->order->orderItems->count();
            $this->order->commission = $this->order->orderItems->sum('seller_commission');
            $ably->channels->get('seller')->publish(
                'UpdateSellerOrdersList',                        // Event name
                [
                    'order' => $this->order->toArray(),
                    'type' => $this->type
                ],            // Data (message content)
            );

            Log::info('Message sent to Ably UpdateSellerOrdersList event name', [
                'order' => $this->order,
                'type' => $this->type
            ]);
        } catch (\Exception $e) {
            Log::info('Error UpdateSellerOrdersListJob', [
                'message' => $e->getMessage()
            ]);
        }
    }
}
