<?php

namespace App\Http\Requests;

class PaymentStoreRequest extends ApiRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'order_id' => 'required|exists:orders,id',
            'payment_provider_id' => 'required|exists:payment_providers,id',
            'payment_method_id' => 'required|exists:payment_methods,id',
            'amount' => 'required|numeric|min:0',
            'status' => 'required|in:pending,completed,failed',
            'payment_url' => 'nullable|url|max:255',
            'payment_message' => 'nullable|max:255',
        ];
    }
}
