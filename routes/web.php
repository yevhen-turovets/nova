<?php

use App\Events\MessageSent;
use App\Events\OrderStatusUpdated;
use App\Http\Controllers\Api\EmailController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\UsersController;
use App\Http\Controllers\Api\InvoiceController;
use App\Http\Controllers\PasswordResetController;
use App\Models\Seller;
use Illuminate\Support\Facades\Auth;
use Sereny\NovaPermissions\Models\Role;
use Illuminate\Http\Request;
use App\Http\Controllers\CustomerController;
use App\Models\SellerPayoutSettings;

Route::get('/', function () {
    if (!Auth::check()) {
        return redirect()->route('login');
    }

    if (auth()->user()->isSeller()) {
        return redirect('admin/dashboards/seller-order-overview');
    }

    return redirect('admin/dashboards/main');
});

Route::get('/admin/set-brand/{brandId}', [BrandController::class, 'setBrand']);
Route::get('/admin/category/delete/{categoryId}', [\App\Http\Controllers\Api\CategoryController::class, 'deleteCategory']);
// Route::get('/custom-login', [UsersController::class, 'login']);

Route::middleware(\App\Http\Middleware\RedirectIfAuthenticated::class)->get('/login', [UsersController::class, 'showLoginForm'])->name('login');
Route::post('/login', [UsersController::class, 'login']);
Route::get('/logout', [UsersController::class, 'logout'])->name('logout');

Route::middleware(\App\Http\Middleware\RedirectIfAuthenticated::class)->get('/seller', [UsersController::class, 'showLoginForm'])->name('seller');
Route::post('/seller', [UsersController::class, 'login']);

Route::get('/forgot-password', [PasswordResetController::class, 'showForgotPasswordForm'])->name('forgot-password');
Route::post('/send-email', [PasswordResetController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('/reset-password', [PasswordResetController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password', [PasswordResetController::class, 'resetPassword'])->name('password.update');

Route::get('/set-new-seller-password', [EmailController::class, 'showSetNewPasswordPage']);

// Define the route for downloading invoices
Route::get('/invoices/{id}/download', [InvoiceController::class, 'downloadInvoice'])->name('invoices.download');
// Route::get('/test-broadcast', function () {
//     broadcast(new \App\Events\MessageSent('Hello from Laravel Echo!'));
//     return 'Event broadcasted!';
// });
Route::get('/test-broadcast', function () {
    // Example data
    $channelName = 'public:community:21';
    $message = 'This is a test message sent via event brad';

//    // Dispatch the event
//    $event = new \App\Events\MessageSent($channelName, $message);
//    $event->broadcast();  // Call the custom broadcast method directly

    broadcast(new \App\Events\MessageSent($channelName, $message));

    $order = \App\Models\Order::find(21);
    broadcast(new OrderStatusUpdated($order, $order->status_id));

    return 'Message broadcasted via event!';
});


Route::get("/tests-customer", [CustomerController::class, "testChat"]);

Route::get('/my-seller-profile', function () {
    $user = Auth::user();
    // echo "<pre>";print_r($user); die;
    // Check if the user has the "Seller" role
    if (!$user->isSeller()) {
        abort(403, 'Unauthorized');
    }

    // Find or create the seller profile associated with the user
    $seller = Seller::firstOrCreate(
        ['user_id' => $user->id], // Check for an existing profile by user_id
        [
            'first_name' => 'Default',
            'last_name' => 'User',
            'country' => 'United Arab Emirates',
            'store_name' => 'Default Store Name',
            'email' => $user->email ?? 'default@example.com', // Use the user's email by default or a placeholder
            'profile_picture' => 'default_profile_picture.png',
            'discord_username' => 'default_discord',
            'telegram_username' => 'default_telegram',
            'created_at' => now(),
            'updated_at' => now()
        ]
    );


    // Redirect to the user's seller profile page in Nova
    return redirect("/admin/resources/sellers/{$seller->id}/edit");
});

Route::get('/payout-settings', function () {
    $user = Auth::user();

    if (!$user->isSeller()) {
        abort(403, 'Unauthorized');
    }
  
    $seller = Seller::where('user_id', $user->id)->firstOrFail();
    $sellerPayoutSettings = SellerPayoutSettings::where('seller_id', $seller->id)->first();

    if (!$sellerPayoutSettings) {
        return redirect("/admin/resources/seller-payout-settings/new");
    }

    return redirect("/admin/resources/seller-payout-settings/{$sellerPayoutSettings->id}/edit");
});

Route::get('/store-information', function () {
    $selectedBrandId = session('selected_brand');

    return redirect("/admin/resources/stores/{$selectedBrandId}/edit");
});

Route::get('/admin-settings', function () {
    $user = Auth::user();

    return redirect("/admin/resources/users/{$user->id}/edit");
});
