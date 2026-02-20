<?php

namespace App\Nova;

use App\Nova\Traits\HasTitleCard;
use App\Nova\Traits\HideActionButtonsTrait;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\BelongsTo;
use Laravel\Nova\Fields\Number;
use Laravel\Nova\Fields\Select;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Textarea;
use Laravel\Nova\Fields\DateTime;
use Laravel\Nova\Http\Requests\NovaRequest;
use Laravel\Nova\Resource;
use Webdeva\Tabs\Tabs;
use Webdeva\Tabs\Tab;
use App\Nova\Actions\AddRefund;
use Illuminate\Http\Request;
use Laravel\Nova\Actions\ExportAsCsv;

// Import AddRefund action

class Payment extends Resource
{
    use HasTitleCard;
    use HideActionButtonsTrait;

    public static $model = \App\Models\Payment::class;

    public static $title = 'payment_hash';

    public static $search = [
        'id', 'status', 'payment_hash'
    ];

    public function fields(NovaRequest $request)
    {
        return [
            ID::make()->sortable(),
            Tabs::make('Payment Details', [
                new Tab('General', [
                    BelongsTo::make('Order', 'order')->sortable()->readonly(),
                    BelongsTo::make('Payment Provider')->sortable(),
                    BelongsTo::make('Payment Method')->sortable(),
                    Number::make('Amount')->sortable()->rules('required', 'numeric', 'min:0')->readonly(),
                    Select::make('Status')->options(\App\Models\Payment::getStatusOptions())->sortable()->rules('required'),
                    Text::make('Payment Hash')->sortable()->readonly()->rules('required', 'max:255'),
                    Text::make('Payment URL')->sortable()->readonly()->rules('nullable', 'url', 'max:255'),
                    Text::make('Payment Message')->sortable()->readonly()->rules('nullable', 'max:255'),
                    DateTime::make('Initiation Date')->readonly()->sortable(),
                    DateTime::make('Confirmation Date')->readonly()->sortable(),
                ]),
                new Tab('Request & Response', [
                    Textarea::make('CURL Request', 'request_curl')->readonly()->alwaysShow(),
                    Textarea::make('Server Response', 'response')->readonly()->alwaysShow(),
                ]),
                new Tab('Refunds', [
                    \Laravel\Nova\Fields\HasMany::make('Refunds', 'refunds', Refund::class),
                ]),
            ])->withToolbar(),
        ];
    }

    public function actions(NovaRequest $request)
    {
        return [
            new AddRefund(), // Add the AddRefund action
            ExportAsCsv::make(),
        ];
    }

    public static function authorizedToCreate(Request $request)
    {
        return false;
    }

}
