<?php

use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('chat.{id}', function ($user) {
    return ['ably-capability' => ["subscribe", "history"]];
});


