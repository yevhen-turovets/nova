<?php

namespace App\Nova;

use App\Models\PaymentProvider as PaymentProviderModel;
use App\Nova\Traits\HasActionTrait;
use App\Nova\Traits\HasTitleCard;
use App\Nova\Traits\HideActionButtonsTrait;
use App\Nova\Traits\RedirectAfterActionTrait;
use Laravel\Nova\Fields\DateTime;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Select;
use Laravel\Nova\Fields\Textarea;
use Laravel\Nova\Http\Requests\NovaRequest;
use Laravel\Nova\Nova;
use Laravel\Nova\Resource;
use Carbon\Carbon;
use Illuminate\Http\Request;

use Webdeva\FormIo\FormIo;
use Webdeva\Tabs\Tab;
use Webdeva\Tabs\Tabs;

class CustomisationForm extends Resource
{
    use HasTitleCard;
    use HideActionButtonsTrait;
    use HasActionTrait;
    use RedirectAfterActionTrait;

    public static $model = \App\Models\CustomisationForm::class;

    public static $title = 'title';

    public static $search = [
        'id',
        'title'
    ];

    public static $clickAction = 'edit';

    public static function label()
    {
        return 'Customization Forms';
    }

    public static function getIndexSubtitle()
    {
        return "Forms that can be assigned to Products that require customization in the Checkout";
    }

    public function formFields()
    {
        return [
            FormIo::make('Form Builder')
                ->withMeta([
                    'id' => $this->id,
                    'json' => !empty($this->json) ? json_encode($this->json) : '{}',
                ])
        ];
    }

    public function settingsFields()
    {
        return [
            ID::make('Form ID', 'id'),

            Text::make('Name', 'title')
                ->rules('required', 'max:255'),

            Select::make('Category', 'form_category')
                ->options([
                    'variation' => 'Variation',
                    'login_details' => 'Login Details',
                ])
                ->displayUsingLabels() // Ensure display using labels
                ->rules('required'),

            DateTime::make('Modified', 'updated_at')
                ->displayUsing(function ($value) {
                    return Carbon::parse($value)->format('M j, g:i A');
                })->readonly()
                ->hideWhenUpdating()
                ->hideWhenCreating(),

            DateTime::make('Created', 'created_at')
                ->sortable()
                ->displayUsing(function ($value) {
                    return Carbon::parse($value)->format('M j, g:i A');
                })->readonly()
                ->hideWhenUpdating()
                ->hideWhenCreating(),

            Select::make('Status', 'form_status')
                ->options([
                    'enabled' => 'Enabled',
                    'disabled' => 'Disabled',
                    'draft' => 'Draft'
                ])
                ->displayUsingLabels()
                ->withMeta(['addClass' => 'status-' . ($this->form_status ? 'enabled' : 'disabled')])
                ->rules('required'),

            Select::make('Brand', 'brand_id')
                ->options(\App\Models\Brand::when(auth()->user()->isSuperAdmin(), function ($query) {
                    return $query;
                })->when(auth()->user()->isDefaultAdmin(), function ($query) {
                    return $query->whereIn('id', auth()->user()->brands?->pluck('id') ?? []);
                })->pluck('business_name', 'id'))->displayUsingLabels()->rules('required'),

            // formio doesn't update json because of it
            // Textarea::make('JSON')
            //     ->rules('required', 'json')
            //     ->hideWhenCreating(),
        ];
    }

    public static function indexQuery(NovaRequest $request, $query)
    {
        if ($brandId = session('selected_brand')) {
            return $query->where('brand_id', $brandId);
        }

        return auth()->user()->isSuperAdmin() ? $query : $query->whereIn('id', auth()->user()->brands?->pluck('id') ?? []);
    }

    public function fields(NovaRequest $request)
    {
        return [
            ID::make()->hide(),
            Tabs::make(__(':resource Details: :title', ['resource' => $this->singularLabel(), 'title' => (string)$this->title()]), [
                (new Tab('Form', $this->formFields()))->showIf($request->isUpdateOrUpdateAttachedRequest()),
                new Tab('Settings', $this->settingsFields()),
                Tab::make('Actions', [
                    $this->actionfield(),
                ]),
            ])->withToolbar(),
        ];
    }

    public function fieldsForIndex(NovaRequest $request)
    {
        return [
            ID::make('Form ID', 'id')->sortable(),

            Text::make('Name', 'title')
                ->sortable()
                ->rules('required', 'max:255'),

            Select::make('Category', 'form_category')
                ->sortable()
                ->options([
                    'variation' => 'Variation',
                    'login_details' => 'Login Details',
                ])
                ->displayUsingLabels() // Ensure display using labels
                ->rules('required'),

            DateTime::make('Updated At', 'updated_at')
                ->displayUsing(function ($value) {
                    return Carbon::parse($value)->format('M j, g:i A');
                })->sortable()
                ->onlyOnForms()
                ->readonly(),

            DateTime::make('Created', 'created_at')
                ->sortable()
                ->displayUsing(function ($value) {
                    return Carbon::parse($value)->format('M j, g:i A');
                })->sortable()->readonly(),

            Select::make('Status', 'form_status')
                ->options([
                    'enabled' => 'Enabled',
                    'disabled' => 'Disabled',
                    'draft' => 'Draft'
                ])
                ->displayUsingLabels()
                ->withMeta(['addClass' => 'status-' . $this->form_status])
                ->rules('required'),

            Textarea::make('JSON')
                ->rules('required', 'json'),

            Text::make('Assigned Products', function () {
                return $this->getAssignedProducts();
            }),
        ];
    }

    public function authorizedToDelete(Request $request)
    {
        return auth()->user()->isSuperAdmin() || ($this->brand_id && in_array($this->brand_id, auth()->user()->brands?->pluck('id')->all()));
    }

    public function authorizedToUpdate(Request $request)
    {
        return auth()->user()->isSuperAdmin() || ($this->brand_id && in_array($this->brand_id, auth()->user()->brands?->pluck('id')->all()));
    }

    public static function authorizedToCreate(Request $request)
    {
        return true;
    }

    public static function redirectAfterCreate(NovaRequest $request, $resource)
    {
        return '/resources/' . static::uriKey() . '/' . $resource->getKey() . '/edit';
    }

    public static function redirectAfterUpdate(NovaRequest $request, $resource)
    {
        return '/resources/' . static::uriKey() . '/' . $resource->getKey() . '/edit';
    }
}
