<?php

namespace App\Providers;

use Ably\AblyRest;
use Illuminate\Support\ServiceProvider;

class AblyServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->singleton(AblyRest::class, function () {
            return new AblyRest([
                'key' => config('broadcasting.connections.ably.key'),
            ]);
        });
    }

}
