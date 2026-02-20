<?php

namespace App\Http\Requests;

class OrderPlaceRequest extends ApiRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'customer.first_name' => 'required|string|max:255',
            'customer.last_name' => 'required|string|max:255',
            'customer.email' => 'required|email|max:255',
            'customer.country' => 'required|string|max:255',
            'customer.city' => 'required|string|max:255',
            'customer.post_code' => 'required|string|max:20',
            'customer.billing_address' => 'nullable|string',
            'customer.billing_address_line1' => 'nullable|string',
            'customer.billing_address_line2' => 'nullable|string',
            'customer.phone_number' => 'nullable|string|max:20',
            'customer.country_id' => 'required|integer|exists:countries,id',
            'products' => 'required|array|min:1',
            'products.*.product_id' => 'required|integer|exists:products,id',
            'products.*.qty' => 'required|integer|min:1',
            'products.*.customization_form_content' => 'nullable',
            'products.*.login_form_content' => 'nullable',
            'products.*.productOption' => 'nullable',
            'delivery_method_id' => 'required|integer|exists:delivery_methods,id', // Added delivery method validation
            'promo_code' => 'nullable|string|exists:promo_codes,name', // Added promo code validation
            'tax_country' => 'nullable|string|exists:countries,code',
            'payment_method_id' => 'required|integer|exists:payment_methods,id'
        ];
    }
}
