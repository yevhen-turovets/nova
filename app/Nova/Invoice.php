<?php

namespace App\Nova;

use App\Helpers\CurrencyFormatter;
use App\Nova\Traits\HasTitleCard;
use App\Nova\Traits\HideActionButtonsTrait;
use App\Nova\Traits\RedirectAfterActionTrait;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Date;
use Laravel\Nova\Fields\BelongsTo;
use Laravel\Nova\Http\Requests\NovaRequest;
use Laravel\Nova\Resource;
use App\Models\Order;
use App\Nova\Traits\HasActionTrait;
use Laravel\Nova\Fields\Number;
use Laravel\Nova\Fields\URL;
use Illuminate\Http\Request;

class Invoice extends Resource
{
    use HasTitleCard;
    use HideActionButtonsTrait;
    use HasActionTrait;
    use RedirectAfterActionTrait;

    public static $model = \App\Models\Invoice::class;

    public static $title = 'invoice_number';

    public static $search = [
        'id', 'invoice_number'
    ];

    public static $clickAction = 'edit';

    public static function authorizedToViewAny(Request $request)
    {
        return session()->has('selected_brand');
    }

    public static function authorizedToCreate(Request $request)
    {
        return false;
    }

    public function fields(NovaRequest $request)
    {
        return [
            ID::make()->sortable(),
            Text::make('Invoice Number')
                ->sortable()
                ->rules('required', 'max:255')
                ->default(function () {
                    return 1000054500 + \App\Models\Invoice::count();
                }),
            BelongsTo::make('Order')
                ->searchable()
                ->displayUsing(function ($order) {
                    return $order->id;
                }),
            Date::make('Issue Date')
                ->rules('required', 'date')->readonly(),


        ];
    }

    public function fieldsForIndex(NovaRequest $request)
    {
        return [
            Text::make('Invoice Number', 'invoice_number'),
            Text::make('Customer', function () {
                return $this->order->customer->first_name . ' ' . $this->order->customer->last_name;
            }),
            Text::make('Country', function () {
                return $this->order->customer->country;
            }),
            Date::make('Issue Date', 'issue_date'),

            Text::make('Net Price', function () {
                return CurrencyFormatter::formatPrice($this->order->total_amount, config('app.instance_currency'));
            }),
            Text::make('Gross Price', function () {
                return CurrencyFormatter::formatPrice($this->order->total_amount * 1.2, config('app.instance_currency'));
            }),

            URL::make('PDF', fn() => route('invoices.download', ['id' => $this->id]))
                ->onlyOnIndex()
        ];
    }

}
