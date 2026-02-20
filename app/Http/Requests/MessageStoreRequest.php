<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MessageStoreRequest extends ApiRequest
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
            'message' => 'nullable|string',
            'orderId' => 'required|integer',
            'sellerId' => 'nullable|integer',
            'customerId' => 'nullable|integer',
            'type' => 'in:text,file,status',
            'filePath' => 'nullable|string',
            'fileName' => 'nullable|string',
            'fileSize' => 'nullable|string',
            'brandId' => 'nullable|integer',
            'sentFromId' => 'nullable|integer'
        ];
    }
}
