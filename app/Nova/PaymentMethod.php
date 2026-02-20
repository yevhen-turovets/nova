<?php

namespace App\Nova;

use App\Nova\Traits\HasTitleCard;
use App\Nova\Traits\HideActionButtonsTrait;
use App\Nova\Traits\RedirectAfterActionTrait;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
use Laravel\Nova\Fields\Avatar;
use Laravel\Nova\Fields\DateTime;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Boolean;
use Laravel\Nova\Fields\Select;
use Laravel\Nova\Http\Requests\NovaRequest;
use Laravel\Nova\Resource;
use App\Models\PaymentProvider;
use App\Nova\Traits\HasActionTrait;
use Illuminate\Http\Request;

class PaymentMethod extends Resource
{
    use HasTitleCard;
    use HideActionButtonsTrait;
    use HasActionTrait;
    use RedirectAfterActionTrait;

    public static $model = \App\Models\PaymentMethod::class;

    public static $title = 'name';

    public static $search = [
        'id', 'name'
    ];

    public static $clickAction = 'edit';

    public function fields(NovaRequest $request)
    {
        return [
            ID::make()->sortable(),
            Text::make('Name')->sortable()->rules('required', 'max:255'),
            DateTime::make('Created', 'created_at')
                ->sortable()
                ->displayUsing(function ($value) {
                    return Carbon::parse($value)->format('M j, g:i A');
                })->readonly(),
            Boolean::make('Enabled', 'is_enabled')->trueValue('1')->falseValue('0')->sortable()->default(true),
            Select::make('Payment Provider', 'payment_provider_id')
                ->options(PaymentProvider::pluck('name', 'id'))
                ->displayUsingLabels()
                ->rules('required'),
            Avatar::make('Dark icon', 'dark_icon')
                ->disk('public')
                ->path('payment-methods/icons')
                ->preview(function ($value) {
                    return $value ? Storage::url($value) : null;
                })
                ->thumbnail(function ($value) {
                    return $value ? Storage::url($value) : null;
                })
                ->rules('nullable', 'image', 'mimes:jpg,jpeg,png,svg', 'max:2048', 'dimensions:max_width=800,max_height=400')
                ->acceptedTypes('.jpg,.jpeg,.png,.svg')
                ->withMeta(["addClass" => "width-800 height-400"]),

            Avatar::make('Light icon', 'light_icon')
                ->disk('public')
                ->path('payment-methods/icons')
                ->preview(function ($value) {
                    return $value ? Storage::url($value) : null;
                })
                ->thumbnail(function ($value) {
                    return $value ? Storage::url($value) : null;
                })
                ->rules('nullable', 'image', 'mimes:jpg,jpeg,png,svg', 'max:2048', 'dimensions:max_width=800,max_height=400')
                ->acceptedTypes('.jpg,.jpeg,.png,.svg')
                ->withMeta(["addClass" => "width-800 height-400"]),

        ];
    }

}
