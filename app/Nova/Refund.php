<?php

namespace App\Nova;

use App\Nova\Traits\HasTitleCard;
use App\Nova\Traits\HideActionButtonsTrait;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\BelongsTo;
use Laravel\Nova\Fields\Number;
use Laravel\Nova\Fields\Select;
use Laravel\Nova\Fields\Textarea;
use Laravel\Nova\Fields\DateTime;
use Laravel\Nova\Http\Requests\NovaRequest;
use Laravel\Nova\Resource;
use Illuminate\Http\Request;

class Refund extends Resource
{
    use HasTitleCard;
    use HideActionButtonsTrait;

    public static $model = \App\Models\Refund::class;

    public static $title = 'id';

    public static $search = [
        'id', 'refund_status'
    ];

    public function fields(NovaRequest $request)
    {
        return [
            ID::make()->sortable(),
            BelongsTo::make('Payment')->readonly(),
            Number::make('Refund Amount')->nullable(),
            DateTime::make('Refund Date')->sortable(),
            Select::make('Refund Status')->options([
                'pending' => 'Pending',
                'completed' => 'Completed',
                'failed' => 'Failed',
            ])->rules('required'),
            Textarea::make('Refund CURL Request', 'refund_curl_request')->readonly()->alwaysShow(),
            Textarea::make('Refund Response', 'refund_response')->readonly()->alwaysShow(),
        ];
    }
    
}
