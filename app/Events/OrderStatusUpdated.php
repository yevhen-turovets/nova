<?php

namespace App\Events;

use App\Models\Order;
use App\Models\OrderStatus;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class OrderStatusUpdated implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $order;

    /**
     * Create a new event instance.
     */
    public function __construct(Order $order, int $newStatusId)
    {
        $this->order = $order;
        $this->newStatusId = $newStatusId;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new Channel('order-status.' . $this->order->readable_id),
        ];
    }

    /**
     * The event's broadcast name.
     */
    public function broadcastAs(): string
    {
        return 'order-status.updated';
    }

    public function broadcastWith(): array
    {
        $order = $this->order;
        $newStatus = OrderStatus::find($this->newStatusId);
        $canRequestCancellation = !in_array($newStatus->superstatus, ['in_progress', 'completed', 'cancelled']);
        $latestPayment = $order->payments()->latest()->first();
        return [
            'id' => $this->order->id,
            'status' => $newStatus?->display_name,
            'can_request_cancellation' => $canRequestCancellation,
            'payment' => $latestPayment ? [
                'id' => $latestPayment->id,
                'status' => $latestPayment->status,
            ] : null,
        ];
    }
}
