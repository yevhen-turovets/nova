<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductIndexRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'category_id' => 'nullable|integer|exists:categories,id',
            'brand_id' => 'nullable|integer|exists:brands,id',
            'sort_by' => 'nullable|string|in:name,created_at,updated_at',
            'sort_order' => 'nullable|string|in:asc,desc',
            'per_page' => 'nullable|integer|min:1|max:100',
            'name' => 'nullable|string|max:255', // Add name search rule
        ];
    }

    public function messages()
    {
        return [
            'category_id.integer' => 'The category ID must be a valid integer.',
            'category_id.exists' => 'The selected category does not exist.',
            'brand_id.integer' => 'The organization ID must be a valid integer.',
            'brand_id.exists' => 'The selected organization does not exist.',
            'sort_by.in' => 'The sort_by field must be one of the following: name, created_at, updated_at.',
            'sort_order.in' => 'The sort_order field must be either asc or desc.',
            'per_page.integer' => 'The per_page value must be a valid integer.',
            'per_page.min' => 'The per_page value must be at least 1.',
            'per_page.max' => 'The per_page value must not exceed 100.',
            'name.max' => 'The name must not exceed 255 characters.', // Add name search message
        ];
    }
}
