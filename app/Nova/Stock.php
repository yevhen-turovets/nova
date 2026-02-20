<?php

namespace App\Nova;

use App\Nova\Traits\HasActionTrait;
use App\Nova\Traits\HasTitleCard;
use App\Nova\Traits\HideActionButtonsTrait;
use App\Nova\Traits\RedirectAfterActionTrait;
use Carbon\Carbon;
use Laravel\Nova\Fields\DateTime;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Select;
use Laravel\Nova\Fields\BelongsTo;
use Laravel\Nova\Http\Requests\NovaRequest;
use Laravel\Nova\Resource;
use Illuminate\Http\Request;

class Stock extends Resource
{
    use HasTitleCard;
    use HideActionButtonsTrait;
    use HasActionTrait;
    use RedirectAfterActionTrait;

    public static $model = \App\Models\Stock::class;

    public static $title = 'id';

    public static $search = [
        'id', 'login', 'status'
    ];

    public static $clickAction = 'edit';

    public function fields(NovaRequest $request)
    {
        return [
            ID::make()->sortable(),
            BelongsTo::make('Product')->searchable()->rules('required'),
            DateTime::make('Created', 'created_at')
                ->sortable()
                ->displayUsing(function ($value) {
                    return Carbon::parse($value)->format('M j, g:i A');
                })->readonly(),
            Text::make('Login')->rules('required', 'max:255'),
            Text::make('Password')->rules('required', 'max:255'),
            Select::make('Status')->options(function () {
                $options = [
                    'draft' => 'Draft',
                    'paused' => 'Paused',
                    'available' => 'Available',
                ];

                if ($this->resource->status === 'sold') {
                    $options['sold'] = 'Sold';
                }

                return $options;
            })->displayUsingLabels()->rules('required')->readonly(function () {
                return $this->resource->status === 'sold';
            })->default(function () {
                return 'draft';
            }),
            BelongsTo::make('Order', 'order', Order::class)->nullable()->searchable()->readonly()
                ->displayUsing(function ($order) {
                    return $order?->readable_id;
                }),
        ];
    }

    public static function authorizedToViewAny(Request $request)
    {
        return session()->has('selected_brand');
    }

    public static function indexQuery(NovaRequest $request, $query)
    {
        if ($brandId = session('selected_brand')) {
            return $query->whereHas('product', function ($q) use ($brandId) {
                $q->where('brand_id', $brandId);
            });
        }

        return $query;
    }

}
