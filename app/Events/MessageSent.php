<?php

namespace App\Events;

use Ably\AblyRest;
use App\Models\Message;
use Illuminate\Support\Facades\Log;

class MessageSent
{
    public $message;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct(array $message)
    {
        $this->message = $message;

        Log::info('Creating MessageSent event', ['message' => $this->message]);
    }


    /**
     * Use Ably's REST API to broadcast the message.
     */
    public function broadcast()
    {
        try {
            $ably = app(AblyRest::class);
            // Publish the message to the specified channel

            switch (true) {
                case $this->message['type'] === 'status':
                    $clientId = 'status';
                    break;

                case !empty($this->message['customer_id']):
                    $clientId = 'anonymous';
                    break;

                case isset($this->message['seller']['user_id']):
                    $clientId = (string)$this->message['seller']['user_id'];
                    break;

                default:
                    $clientId = 'admin';
            }

            $ably->channels->get('chat.' . $this->message['order_id'])->publish(
                'MessageSent',                        // Event name
                $this->message,            // Data (message content)
                $clientId
            );

            Log::info('Message sent to Ably', ['message' => $this->message]);
        } catch (\Exception $error) {
            Log::error('Failed to send message to Ably', [
                'error' => $error->getMessage(),
            ]);
        }
    }
}
