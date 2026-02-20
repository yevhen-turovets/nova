<?php

namespace App\Nova;

use App\Nova\Traits\HasTitleCard;
use App\Nova\Traits\HideActionButtonsTrait;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Number;
use Laravel\Nova\Fields\Select;
use Laravel\Nova\Fields\Textarea;
use Laravel\Nova\Http\Requests\NovaRequest;
use Laravel\Nova\Resource;
use App\Models\Product;

class OrderItem extends Resource
{
    use HasTitleCard;
    use HideActionButtonsTrait;

    public static $model = \App\Models\OrderItem::class;

    public static $title = 'id';

    public static $search = [
        'id',
    ];

    public function fields(NovaRequest $request)
    {
        return [
            ID::make()->sortable(),

            Select::make('Product', 'product_id')
                ->options(Product::pluck('name', 'id'))
                ->searchable()
                ->displayUsingLabels()
                ->rules('required'),

            Number::make('Quantity', 'qty')
                ->rules('required', 'integer', 'min:1'),

            Textarea::make('Customization Form Content', 'customization_form_content_json')
                ->rules('required', 'json'),

            Textarea::make('Login Form Content', 'login_form_content') // Added for login form data
            ->rules('required', 'json'),
        ];
    }
}
