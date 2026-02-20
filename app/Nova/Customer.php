<?php

namespace App\Nova;

use App\Helpers\CurrencyFormatter;
use App\Nova\Traits\HasTitleCard;
use App\Nova\Traits\HideActionButtonsTrait;
use App\Nova\Traits\RedirectAfterActionTrait;
use Laravel\Nova\Fields\BelongsTo;
use Laravel\Nova\Fields\DateTime;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Country;
use Laravel\Nova\Fields\Textarea;
use Laravel\Nova\Fields\Select;
use Laravel\Nova\Fields\Number;
use Laravel\Nova\Http\Requests\NovaRequest;
use Laravel\Nova\Resource;
use App\Models\Customer as CustomerModel;
use App\Nova\Traits\HasActionTrait;
use Carbon\Carbon;

use Illuminate\Http\Request;

class Customer extends Resource
{
    use HasTitleCard, HideActionButtonsTrait, HasActionTrait, RedirectAfterActionTrait;

    public static $model = CustomerModel::class;

    public static $title = 'id';

    public static $search = [
        'id', 'first_name', 'last_name', 'country', 'readable_id', 'email',
    ];

    public static $clickAction = 'edit';

    public static function getIndexSubtitle()
    {
        return 'Search, or modify existing customer information.';
    }

    public static function authorizedToViewAny(Request $request)
    {
        return session()->has('selected_brand');
    }

    public static function indexQuery(NovaRequest $request, $query)
    {
        if ($brandId = session('selected_brand')) {
            return $query->where('brand_id', $brandId);
        }

        return $query;
    }

    public static function authorizedToCreate(Request $request)
    {
        return false;
    }

    public function fields(NovaRequest $request)
    {
        return [
            Text::make('Customer ID', 'readable_id')
                ->sortable()
                ->exceptOnForms()
                ->withMeta(request()->is('nova-api/customers') ? ["addClass" => "underline-id font-semibold"] : []),

            Text::make('Name', 'full_name')->sortable()->onlyOnIndex(),

            Text::make('First Name', 'first_name')->hideFromIndex(),

            Text::make('Last Name', 'last_name')->hideFromIndex(),

            Text::make('Email', 'email')->hideFromIndex(),

            Text::make('Country')->displayUsing(function () {

                $countryName = $this->countryData->name;
                $countryCode = strtolower($this->countryData->code);
                $iconUrl = "https://flagcdn.com/w40/$countryCode.jpg";
                $imageTag = "<img src='$iconUrl' class='index-county-field-img rounded-full' alt='Icon'>";

                $countryField = "<div class='flex items-center'>
                            {$imageTag}
                            <span class='index-county-field-label'>{$countryName}</span>
                        </div>";

                return $countryField;
            })
                ->asHtml()
                ->sortable()
                ->onlyOnIndex(),

            BelongsTo::make('Country')
                ->sortable()
                ->rules('required')->hideFromIndex(),

            DateTime::make('Created', 'created_at')
                ->sortable()
                ->displayUsing(function ($value) {
                    return Carbon::parse($value)->format('M j, g:i A');
                })->readonly(),

            Select::make('Type', 'customer_type')
                ->options([
                    'guest' => 'Guest',
                    'registered' => 'Registered',
                ])
                ->displayUsingLabels()
                ->rules('required')
                ->withMeta(
                    request()->is('nova-api/customers*')
                        ? ["addClass" => "status-" . ($this->customer_type === 'guest' ? 'grey' : 'blue')]
                        : []
                ),

//            Text::make('Type', 'customer_type')->displayUsing(function ($status) {
//                $statusClass = match ($status) {
//                    'registered' => 'status-blue',
//                    'guest' => 'status-grey',
//                    default => '',
//                };
//                $statusName = ucwords($status);
//
//                $badge = "<div class='status-badge $statusClass'>
//                        $statusName
//                    </div>";
//
//                return $badge;
//            })->asHtml()->sortable()->onlyOnIndex(),

            Text::make('Billing Address', 'billing_address_line1')->displayUsing(function () {
                return $this->billing_address;
            })
                ->rules('required', 'max:255'),

            Number::make('Total Spent')->sortable()
                ->displayUsing(fn($value) => CurrencyFormatter::formatPrice($value, config('app.instance_currency')))
                ->exceptOnForms(),
        ];
    }
}
