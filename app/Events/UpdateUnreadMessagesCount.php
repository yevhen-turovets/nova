<?php

namespace App\Events;

use Ably\AblyRest;
use Illuminate\Support\Facades\Log;

class UpdateUnreadMessagesCount
{
    protected $userId;
    protected $unreadCount;

    public function __construct(int $userId, int $unreadCount)
    {
        $this->userId = $userId;
        $this->unreadCount = $unreadCount;

        Log::info('Creating UpdateUnreadMessagesCount event', ['userId' => $this->userId]);
    }

    public function broadcast()
    {
        $ably = app(AblyRest::class);
        // Publish the message to the specified channel
        $ably->channels->get('user.' . $this->userId)->publish('UpdateUnreadMessagesCount', [
            'unread_count' => $this->unreadCount
        ]);

        Log::info('Message sent to Ably', ['message' => 'Update unread count']);
    }
}
