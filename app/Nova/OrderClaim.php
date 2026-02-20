<?php

namespace App\Nova;

use App\Nova\Traits\HasTitleCard;
use App\Nova\Traits\HideActionButtonsTrait;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\BelongsTo;
use Laravel\Nova\Fields\DateTime;
use Laravel\Nova\Fields\Number;
use Laravel\Nova\Http\Requests\NovaRequest;
use Laravel\Nova\Resource;

class OrderClaim extends Resource
{
    use HasTitleCard;
    use HideActionButtonsTrait;

    public static $model = \App\Models\OrderClaim::class;

    public static $title = 'id';

    public static $search = [
        'id', 'order_id', 'seller_id'
    ];

    public function fields(NovaRequest $request)
    {
        return [
            ID::make()->sortable(),
            BelongsTo::make('Order')->sortable(),
            BelongsTo::make('Seller')->sortable(),
            DateTime::make('Created On UTC', 'created_on_utc')->sortable(),
            Number::make('Seller Commission', 'seller_commission')
                ->sortable()
                ->resolveUsing(function ($value, $resource) {
                    if (is_null($value)) {
                        $resource->calculateCommission();
                        $resource->save();
                        return $resource->seller_commission;
                    }
                    return $value;
                }),
        ];
    }
}
