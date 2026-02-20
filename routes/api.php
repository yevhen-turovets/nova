<?php

use App\Http\Controllers\Api\BrandController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\CityController;
use App\Http\Controllers\Api\CountryController;
use App\Http\Controllers\Api\CustomizationFormController;
use App\Http\Controllers\Api\EmailController;
use App\Http\Controllers\Api\IceNoxCallbackController;
use App\Http\Controllers\Api\InvoiceController;
use App\Http\Controllers\Api\MessageController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\OrderMessageController;
use App\Http\Controllers\Api\OrderTrackingController;
use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\Api\PaymentMethodController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\PromoCodeController;
use App\Http\Controllers\Api\SellerTransactionController;
use App\Http\Controllers\Api\ShippingMethodController;
use App\Http\Controllers\Api\ValidationController;
use App\Http\Controllers\Api\CurrencyController;
use App\Http\Controllers\BroadcastController;
use App\Http\Controllers\FileController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Added IceNoxCallbackController

// Added IceNoxCallbackController

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::group(['middleware' => ['web']], function () {
    Route::get('/orders', [OrderController::class, 'OrderIndex']);
    Route::get('/order-info', [OrderController::class, 'getOrderInfo']);
    Route::post('/claim-order', [OrderController::class, 'claimOrder']);
    Route::post('/complete-order', [OrderController::class, 'completeOrder']);
    Route::get('/sub-sellers', [OrderController::class, 'getSubSellers']);
    Route::get('/seller-transaction', [SellerTransactionController::class, 'getSellerTransaction']);
    Route::get('/order-messages', [OrderMessageController::class, 'index']);
    Route::post('/change-order-status', [OrderController::class, 'changeOrderStatus']);
    Route::post('/order-issue/{orderId}', [OrderController::class, 'sendOrderIssue']);
});

Route::get('/email-templates/{id}/placeholders', [EmailController::class, 'getPlaceholders']);

Route::get('/seller/unlink-user/{id}', [SellerTransactionController::class, 'unlinkUSer']);

Route::group(['middleware' => ['web']], function () {
    Route::get('/check', function (Request $request) {
        if (Auth::check()) {
            // User is logged in
            $user = Auth::user(); // Retrieve the authenticated user
            return response()->json([
                'message' => 'User is logged in',
                'user' => $user
            ]);
        } else {
            // User is not logged in
            return response()->json([
                'message' => 'User is not logged in'
            ]);
        }
    });
});


Route::middleware(['web'])->get('/get-current-company-logo', function () {
    $selectedBrandId = session('selected_brand');

    if ($selectedBrandId) {
        $brand = \App\Models\Brand::find($selectedBrandId);

        if ($brand) {
            $logo = $brand->business_logo ? '/storage/' . $brand->business_logo : null;
            $response = [
                'logo' => $logo,
                'name' => $brand->business_name
            ];
        } else {
            $response = [
                'logo' => null,
                'name' => null
            ];
        }
    } else {
        $response = [
            'logo' => null,
            'name' => null
        ];
    }

    return response()->json($response);
});

Route::middleware(\App\Http\Middleware\CheckApiKey::class)->get('/products', [ProductController::class, 'index']);
Route::middleware(\App\Http\Middleware\CheckApiKey::class)->get('/categories', [CategoryController::class, 'index']);
Route::middleware(\App\Http\Middleware\CheckApiKey::class)->post('/orders', [OrderController::class, 'placeOrder']);
Route::middleware(\App\Http\Middleware\CheckApiKey::class)->get('/products/{id}', [ProductController::class, 'show']);
Route::middleware(['web', 'auth'])->get('/customization-form/{id}', [CustomizationFormController::class, 'getFormJson']);
Route::middleware(['web', 'auth'])->post('/customization-form-update/{id}', [CustomizationFormController::class, 'updateJsonForm']);

Route::middleware(\App\Http\Middleware\CheckApiKey::class)->get('/countries', [CountryController::class, 'index']);
Route::middleware(\App\Http\Middleware\CheckApiKey::class)->get('/tax-countries', [CountryController::class, 'getTaxCountries']);
Route::middleware(\App\Http\Middleware\CheckApiKey::class)->get('/cities', [CityController::class, 'index']);

Route::middleware(\App\Http\Middleware\CheckApiKey::class)->post('/validate/zip-code', [ValidationController::class, 'validateZipCode']);


Route::post('/send-email', [EmailController::class, 'sendEmail']);
Route::post('/dispatch-email', [EmailController::class, 'dispatchEmail']);

Route::get('/invoices/{id}/download', [InvoiceController::class, 'downloadInvoice']);

// New endpoint for order tracking by hash
Route::get('/order-tracking', [OrderTrackingController::class, 'getOrderDetailsByHash']);

// New endpoint for getting order tracking hash by email and readable ID
Route::post('/order-tracking-hash', [OrderTrackingController::class, 'getOrderTrackingHash']);

// Endpoint for requesting order cancellation
Route::post('/order-cancellation', [OrderTrackingController::class, 'requestOrderCancellation']);


Route::post('/send-message', [MessageController::class, 'sendMessage']);
Route::patch('/messages/{id}', [MessageController::class, 'updateMessageReadAt']);

Route::middleware('auth:sanctum')->post('/broadcasting/auth', [BroadcastController::class, 'authenticate']);
Route::get('/broadcasting/auth', [BroadcastController::class, 'authenticate']);

Route::middleware(\App\Http\Middleware\CheckApiKey::class)->get('/current-brand', [BrandController::class, 'getCurrentBrand']);

// Payment routes
Route::middleware(\App\Http\Middleware\CheckApiKey::class)->get('/payments', [PaymentController::class, 'index']);
Route::middleware(\App\Http\Middleware\CheckApiKey::class)->post('/payments', [PaymentController::class, 'store']);
Route::post('/initiate-payment', [OrderController::class, 'initiatePayment']); // Add initiate payment route

// New endpoints for shipping methods, payment methods, and promo code validation
Route::middleware(\App\Http\Middleware\CheckApiKey::class)->get('/shipping-methods', [ShippingMethodController::class, 'getShippingMethods']);
Route::middleware(\App\Http\Middleware\CheckApiKey::class)->get('/payment-methods', [PaymentMethodController::class, 'getPaymentMethods']);
Route::middleware(\App\Http\Middleware\CheckApiKey::class)->post('/check-promo-code', [PromoCodeController::class, 'checkPromoCode']);

Route::get('/currency', [CurrencyController::class, 'getCurrency']);
 
// New endpoint for confirming order payment
Route::post('/confirm-order-payment', [OrderController::class, 'confirmOrderPayment']);

// New endpoint for IceNox callback
Route::patch('/icenox-callback', [IceNoxCallbackController::class, 'handlePatch']);

//Messages End Points

Route::get('/order-messages/{orderId}', [OrderMessageController::class, 'show']);
Route::post('order-messages/{orderId}', [OrderMessageController::class, 'store']);
//Route::post('/message/send-message', [OrderMessageController::class, 'sendMessage']);
Route::post('/upload-file', [FileController::class, 'uploadFile']);


Route::post('/export-excel', [SellerTransactionController::class, 'exportToExcel']);


