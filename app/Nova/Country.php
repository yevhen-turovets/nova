<?php

namespace App\Nova;

use App\Models\Brand;
use App\Nova\Repeater\AllowedDomain;
use App\Nova\Traits\HasTitleCard;
use App\Nova\Traits\HideActionButtonsTrait;
use App\Nova\Traits\HasActionTrait;
use App\Nova\Traits\RedirectAfterActionTrait;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Laravel\Nova\Fields\Boolean;
use Laravel\Nova\Fields\DateTime;
use Laravel\Nova\Fields\FormData;
use Laravel\Nova\Fields\Hidden;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Number;
use Laravel\Nova\Fields\Repeater;
use Laravel\Nova\Fields\Select;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Textarea;
use Laravel\Nova\Http\Requests\NovaRequest;

class Country extends Resource
{
    use HasTitleCard;
    use HideActionButtonsTrait;
    use HasActionTrait;
    use RedirectAfterActionTrait;

    /**
     * The model the resource corresponds to.
     *
     * @var class-string<\App\Models\Country>
     */
    public static $model = \App\Models\Country::class;

    /**
     * The single value that should be used to represent the resource when being displayed.
     *
     * @var string
     */
    public static $title = 'name';

    public static $clickAction = 'edit';

    /**
     * The columns that should be searched.
     *
     * @var array
     */
    public static $search = [
        'name',
        'code'
    ];

    /**
     * Get the fields displayed by the resource.
     *
     * @param \Laravel\Nova\Http\Requests\NovaRequest $request
     * @return array
     */
    public function fields(NovaRequest $request)
    {
        return [
            ID::make()->sortable(),

            Text::make('Name', 'name')
                ->sortable()->rules('required'),

            DateTime::make('Created', 'created_at')
                ->sortable()
                ->displayUsing(function ($value) {
                    return Carbon::parse($value)->format('M j, g:i A');
                })->readonly(),

            Text::make('Code', 'code')->readonly(function ($request) {
                return $request->isUpdateOrUpdateAttachedRequest();
            })->creationRules('required', 'uppercase', 'size:2', 'alpha:ascii', 'unique:countries,code')->updateRules('required', 'uppercase', 'size:2', 'alpha:ascii', 'unique:countries,code,{{resourceId}}'),

            Hidden::make('Flag', 'flag')->dependsOn(['code'], function (Text $field, NovaRequest $request, FormData $formData) {
                $field->setValue($formData->value('code'));
            }),


            Number::make('Tax', 'tax')->sortable()->min(0)->step(0.01)->default(function () {
                return 0;
            })->rules('required'),

            Number::make('Priority', 'priority')->sortable()->min(1)->step(1)->default(function () {
                return 7;
            })->rules('required'),

            Boolean::make('Is Active', 'is_active'),
        ];
    }


    /**
     * Get the filters available for the resource.
     *
     * @param \Laravel\Nova\Http\Requests\NovaRequest $request
     * @return array
     */
    public function filters(NovaRequest $request)
    {
        return [];
    }

    /**
     * Get the lenses available for the resource.
     *
     * @param \Laravel\Nova\Http\Requests\NovaRequest $request
     * @return array
     */
    public function lenses(NovaRequest $request)
    {
        return [];
    }

    public function authorizedToDelete(Request $request)
    {
        return true;
    }

}
