<?php

namespace App\Notifications;

use Ably\AblyRest;
use Illuminate\Notifications\Notification as LaravelNotification;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Laravel\Nova\Notifications\Notification;

class NovaBroadcastChannel
{
    /**
     * Send channel notification.
     *
     * @param mixed $notifiable
     * @param \Illuminate\Notifications\Notification $notification
     * @return void
     */
    public function send($notifiable, LaravelNotification $notification)
    {
        if (app()->environment('local') ||
            Gate::forUser($notifiable)->check('viewNova')) {
            $notification = Notification::create([
                'id' => Str::orderedUuid(),
                'type' => get_class($notification),
                'notifiable_id' => $notifiable->getKey(),
                'notifiable_type' => $notifiable->getMorphClass(),
                'data' => $notification->toNova($notifiable),
            ]);

            $ably = app(AblyRest::class);
            // Publish the message to the specified channel
            $ably->channels->get('App.Models.User.' . $notification->notifiable_id)->publish(
                'notifications',                        // Event name
                $notification->toArray(),            // Data (message content)
            );
        }
    }
}
