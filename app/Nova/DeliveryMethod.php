<?php

namespace App\Nova;

use App\Helpers\CurrencyFormatter;
use App\Nova\Traits\HasActionTrait;
use App\Nova\Traits\HasTitleCard;
use App\Nova\Traits\HideActionButtonsTrait;
use App\Nova\Traits\RedirectAfterActionTrait;
use Carbon\Carbon;
use Laravel\Nova\Fields\BelongsTo;
use Laravel\Nova\Fields\DateTime;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Number;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Currency;
use Laravel\Nova\Http\Requests\NovaRequest;
use Laravel\Nova\Resource;
use Illuminate\Http\Request;

class DeliveryMethod extends Resource
{
    use HasTitleCard;
    use HideActionButtonsTrait;
    use HasActionTrait;
    use RedirectAfterActionTrait;

    public static $model = \App\Models\DeliveryMethod::class;

    public static $title = 'title';

    public static $search = [
        'id', 'title', 'description'
    ];

    public static $clickAction = 'edit';

    public static function indexQuery(NovaRequest $request, $query)
    {
        if ($brandId = session('selected_brand')) {
            return $query->where('brand_id', $brandId);
        }

        return $query;
    }

    public function fields(NovaRequest $request)
    {
        return [
            ID::make()->sortable(),
            Text::make('Title')->sortable()->rules('required', 'max:255'),
            DateTime::make('Created', 'created_at')
                ->sortable()
                ->displayUsing(function ($value) {
                    return Carbon::parse($value)->format('M j, g:i A');
                })->readonly(),
            Text::make('Description')->rules('required', 'max:255'),
            Number::make('Time in minutes', 'time_in_minutes')->rules('required', 'numeric', 'min:1')->onlyOnForms(),
            Currency::make('Price')->rules('required', 'numeric', 'min:0'),
            BelongsTo::make('Brand'),
            Number::make('Price')->rules('required', 'numeric', 'min:0')->displayUsing(fn($value) => CurrencyFormatter::formatPrice($value, config('app.instance_currency'))),
        ];
    }

}
