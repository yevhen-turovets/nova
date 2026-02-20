<?php

namespace Webdeva\ChatComponent\Http\Controllers;

use Laravel\Nova\Http\Requests\NovaRequest;
use Inertia\Inertia;

class ChatController
{
    /**
     * Display the chat component page.
     *
     * @param NovaRequest $request
     * @return \Inertia\Response
     */
    public function index(NovaRequest $request)
    {
        return Inertia::render('ChatComponent', [
            // pass any data if necessary
        ]);
    }
}
