<?php

use Illuminate\Support\Facades\Route;
use Laravel\Nova\Http\Requests\NovaRequest;
use Webdeva\ChatComponent\Http\Controllers\ChatController;

use Inertia\Inertia;



/*
|--------------------------------------------------------------------------
| Tool Routes
|--------------------------------------------------------------------------
|
| Here is where you may register Inertia routes for your tool. These are
| loaded by the ServiceProvider of the tool. The routes are protected
| by your tool's "Authorize" middleware by default. Now - go build!
|
*/

Route::get('/', function () {
    return Inertia::render('ChatComponent', [
        // You can pass any data here if needed for testing, e.g.:
        'message' => 'Welcome to the Chat Component!',
    ]);
});
Route::get('/settings', function () {
    return Inertia::render('Settings', [
        // You can pass any data here if needed for testing, e.g.:
        'message' => 'You are in settings!',
    ]);
});

