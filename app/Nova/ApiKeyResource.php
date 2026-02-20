<?php

namespace App\Nova;

use App\Models\ApiKey;
use App\Nova\Traits\HasTitleCard;
use App\Nova\Traits\HideActionButtonsTrait;
use App\Nova\Traits\RedirectAfterActionTrait;
use Carbon\Carbon;
use Laravel\Nova\Fields\DateTime;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Boolean;
use Laravel\Nova\Fields\Textarea;
use Laravel\Nova\Fields\Select;
use Laravel\Nova\Fields\Repeater;

// Added Repeater field
use Laravel\Nova\Http\Requests\NovaRequest;
use App\Models\Brand;
use App\Nova\Repeater\AllowedDomain;
use Illuminate\Http\Request;
use Laravel\Nova\Actions\ExportAsCsv;

class ApiKeyResource extends Resource
{
    use HasTitleCard, HideActionButtonsTrait, RedirectAfterActionTrait;


    public static $model = ApiKey::class;

    public static $title = 'key';

    public static $search = [
        'id', 'key', 'description'
    ];

    public static $clickAction = 'edit';
 
    public function fields(NovaRequest $request)
    {
        return [
            ID::make()->sortable(),

            Text::make('Key')
                ->sortable()
                ->readonly()
                ->creationRules('unique:api_keys,key'),

            DateTime::make('Created', 'created_at')
                ->displayUsing(function ($value) {
                    return Carbon::parse($value)->format('M j, g:i A');
                })->readonly()->hideFromIndex(),
            Textarea::make('Description'),

            Boolean::make('Is Active', 'is_active'),

            Select::make('Organization', 'brand_id')
                ->options(Brand::pluck('business_name', 'id'))
                ->displayUsingLabels()
                ->nullable()
                ->rules('nullable', 'exists:brands,id'),

            Repeater::make('Allowed Domains', 'allowed_domains')
                ->repeatables([
                    AllowedDomain::make(),
                ])->asJson()
        ];
    }

    public static function indexQuery(NovaRequest $request, $query)
    {
        if ($brandId = session('selected_brand')) {
            return $query->where('brand_id', $brandId);
        }

        return $query;
    }

    public function actions(NovaRequest $request)
    {
        return [
            ExportAsCsv::make(),
        ];
    }

}
