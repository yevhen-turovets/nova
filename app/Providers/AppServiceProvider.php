<?php

namespace App\Providers;

use Ably\AblyRest;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Log;
use App\Models\Category;
use App\Models\EmailTemplate;
use App\Models\User;
use App\Observers\UserObserver;
use Laravel\Nova\Nova;
use Laravel\Nova\Events\ServingNova;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->register(BroadcastServiceProvider::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        User::observe(UserObserver::class);

        Nova::serving(function (ServingNova $event) {
            Nova::provideToScript([
                'categories' => Category::all(),
                'emailTemplates' => EmailTemplate::all(),
                'sToken' => request()->session()->get('sToken') ?? request()->cookie('sToken')
            ]);
        });

    }
}
