<?php
namespace App\Console\Commands;

use Ably\AblyRest;
use Illuminate\Console\Command;
use App\Events\MessageSent;
use Illuminate\Support\Facades\Log;

class TestBroadcast extends Command
{
    protected $signature = 'test:broadcast';

    protected $description = 'Test Ably broadcasting';

    public function handle()
    {
        $channelName = 'public:community:12';
        $message = 'This is a test message';
        $ably = new AblyRest(env('ABLY_KEY'));

        // Publish message to the channel
        $ably->channels->get($channelName)->publish('MessageSent', $message);
        Log::info('Broadcasted', ['channel' => $channelName, 'message' => $message]);

        $this->info('Message broadcasted to Ably!');
    }
}
