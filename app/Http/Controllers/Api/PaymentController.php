<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\PaymentStoreRequest;
use App\Models\Payment;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::with(['order', 'paymentProvider', 'paymentMethod'])->get();
        return response()->json($payments);
    }

    public function store(PaymentStoreRequest $request)
    {

        $validated = $request->validated();

        $validated['payment_hash'] = Str::random(40);

        $payment = Payment::create($validated);
        return response()->json($payment, 201);
    }
}
