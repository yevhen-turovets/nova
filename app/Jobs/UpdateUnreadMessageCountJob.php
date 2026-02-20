<?php

namespace App\Jobs;

use App\Events\UpdateUnreadMessagesCount;
use App\Models\Message;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class UpdateUnreadMessageCountJob implements ShouldQueue
{
    use Queueable;

    protected $userId;
    protected $unreadCount;

    /**
     * Create a new job instance.
     */
    public function __construct(int $userId, int $unreadCount)
    {
        $this->userId = $userId;
        $this->unreadCount = $unreadCount;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $event = new UpdateUnreadMessagesCount($this->userId, $this->unreadCount);
        $event->broadcast();
    }
}
