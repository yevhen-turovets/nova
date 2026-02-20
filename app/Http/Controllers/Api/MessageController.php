<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\MessageStoreRequest;
use App\Http\Resources\MessageResource;
use App\Jobs\SaveMessageJob;
use App\Jobs\UpdateUnreadMessageCountJob;
use App\Models\Message;
use App\Models\Order;
use App\Notifications\CustomNovaNotification;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;

class MessageController extends Controller
{
    //

    public function sendMessage(MessageStoreRequest $request)
    {

        $messageData = $request->validated();

        // Create the message record in the database
        try {
            $message = Message::create([
                'type' => $messageData['type'],
                'file_path' => $messageData['filePath'],
                'file_name' => $messageData['fileName'],
                'file_size' => $messageData['fileSize'],
                'order_id' => $messageData['orderId'],  // Set the order_id
                'customer_id' => $messageData['customerId'] ?? null,  // customer_id is null as per your table structure
                'seller_id' => $messageData['sellerId'] ?? null,  // Set the seller_id (logged-in user's ID)
                'content' => $messageData['message'],  // Set the content,
                'read_at' => isset($messageData['customerId']) ? null : now(),
                'brand_id' => $messageData['brandId'] ?? null,
                'sent_from_id' => $messageData['sentFromId'] ?? null
            ]);

            $message->load(['seller.user', 'customer', 'order', 'brand.admin']);

            SaveMessageJob::dispatch((new MessageResource($message))->resolve());

            $userId = $message->seller?->user_id;
            $unreadCount = $message->seller?->unreadMessages()->count() ?? 0;

            $unreadOrderMessagesCount = 0;
            if ($userId) {
                UpdateUnreadMessageCountJob::dispatch($userId, $unreadCount);

                $unreadOrderMessagesCount = Message::where('order_id', $message->order_id)->whereNull('read_at')->where('seller_id', $message->seller_id)->whereNotNull('customer_id')->count();
            }

            if ($message->customer_id !== null && $unreadOrderMessagesCount === 1) {
                $readableId = $message->order->readable_id;
                $orderId = $message->order->id;
                $customerFullName = $message->customer?->full_name;
                Notification::send($message->seller->user, CustomNovaNotification::make()
                    ->message("New messages from $customerFullName. Order ID:$readableId")
                    ->action('View new messages', "/manage-order?orderId=$orderId")
                    ->type('info'));
            }
            // Return a success response
            return response()->json(['message' => $message, 'status' => 'Message Sent!']);
        } catch (\Exception $e) {
            // Handle errors (e.g., database issues)
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }


    public function updateMessageReadAt($messageId)
    {
        $message = Message::find($messageId);
        if (!$message) {
            return response()->json(['error' => 'Failed to update message'], 404);
        }

        $message->update(['read_at' => now()]);

        $userId = $message->seller?->user_id;
        $unreadCount = $message->seller?->unreadMessages()->count();
        if ($userId) {
            UpdateUnreadMessageCountJob::dispatch($userId, $unreadCount);
        }

        return response()->json(['status' => 'Message updated', 'message' => $message]);
    }


}
