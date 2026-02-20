<?php

namespace App\Nova;

use App\Helpers\CountryHelper;
use App\Nova\Traits\HasTitleCard;
use App\Nova\Traits\HideActionButtonsTrait;
use App\Nova\Traits\HasActionTrait;
use App\Nova\Traits\RedirectAfterActionTrait;
use Carbon\Carbon;
use Laravel\Nova\Fields\DateTime;
use Webdeva\Tabs\Tab;
use Webdeva\Tabs\Tabs;
use Webdeva\Tabs\Traits\HasActionsInTabs;
use Webdeva\Tabs\Traits\HasTabs;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Laravel\Nova\Fields\Avatar;
use Laravel\Nova\Fields\BelongsTo;
use Laravel\Nova\Fields\Color;
use Laravel\Nova\Fields\Country;
use Laravel\Nova\Fields\FormData;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Select;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Textarea;
use Laravel\Nova\Fields\Trix;
use Laravel\Nova\Fields\URL;
use Laravel\Nova\Fields\Tag;

// Added Tag field
use Laravel\Nova\Http\Requests\NovaRequest;
use Laravel\Nova\Resource;
use App\Nova\PaymentProvider as PaymentProviderResource;
use App\Models\PaymentProvider as PaymentProviderModel;
use Illuminate\Contracts\Database\Query\Builder;
use Illuminate\Http\Request;

class Brand extends Resource
{
    use HasTabs;
    use HasActionsInTabs;
    use HasTitleCard;
    use HideActionButtonsTrait;
    use HasActionTrait;
    use RedirectAfterActionTrait;

    public static $model = \App\Models\Brand::class;

    public static $title = 'business_name';

    public static $search = [
        'id', 'business_name'
    ];

    public static function singularLabel()
    {
        return 'Organization';
    }

    public static function label()
    {
        return 'Organizations';
    }

    public static $clickAction = 'edit';

    public function fields(NovaRequest $request): array
    {
        return [
            ID::make()->sortable()->hidefromIndex()->hideFromDetail(),

            Tabs::make(__(':resource Details: :title', ['resource' => $this->singularLabel(), 'title' => (string)$this->title()]), [
                new Tab('Business Information', $this->businessInformationFields($request)),
                new Tab('Branding', $this->brandingFields($request)),
                Tab::make('Actions', [
                    $this->actionfield(),
                ])
            ])->withToolbar(),
        ];
    }

    protected function businessInformationFields(NovaRequest $request): array
    {
        return [
            Select::make('Organization Type', 'org_type')->options([
                'P' => 'Personal',
                'C' => 'Corporate'
            ])->displayUsingLabels(),

            Text::make('Full Name', 'full_name')
                ->hideFromIndex()
                ->hideFromDetail(function (NovaRequest $request, $resource) {
                    return $resource->org_type !== 'P';
                })
                ->hide()
                ->rules('sometimes')
                ->dependsOn('org_type', function (Text $field, NovaRequest $request, FormData $formData) {
                    if ($formData->value('org_type') === 'P') {
                        $field->showOnDetail()->show();
                    }
                }),

            Country::make('Citizenship', 'citizenship')
                ->hideFromIndex()
                ->hideFromDetail(function (NovaRequest $request, $resource) {
                    return $resource->org_type !== 'P';
                })
                ->hide()
                ->rules('sometimes')
                ->displayUsing(function ($value) {
                    return CountryHelper::getCountryFlag($value) . ' ' . CountryHelper::getCountryName($value);
                })
                ->dependsOn('org_type', function (Country $field, NovaRequest $request, FormData $formData) {
                    if ($formData->value('org_type') === 'P') {
                        $field->showOnDetail()->show();
                    }
                }),

            Text::make('Business Name', 'business_name')->rules('required', 'string', 'max:255'),

            Textarea::make('Business Description', 'business_description')->alwaysShow(),

            Text::make('Company Name', 'company_name')
                ->hideFromIndex()
                ->hideFromDetail(function (NovaRequest $request, $resource) {
                    return $resource->org_type !== 'C';
                })
                ->hide()
                ->rules('sometimes')
                ->dependsOn('org_type', function (Text $field, NovaRequest $request, FormData $formData) {
                    if ($formData->value('org_type') === 'C') {
                        $field->showOnDetail()->show();
                    }
                }),

            Text::make('Company Address', 'company_address')
                ->hideFromIndex()
                ->hideFromDetail(function (NovaRequest $request, $resource) {
                    return $resource->org_type !== 'C';
                })
                ->hide()
                ->rules('sometimes')
                ->dependsOn('org_type', function (Text $field, NovaRequest $request, FormData $formData) {
                    if ($formData->value('org_type') === 'C') {
                        $field->showOnDetail()->show();
                    }
                }),


            Select::make('Country', 'country_id')
                ->hideFromIndex()
                ->hideFromDetail(function (NovaRequest $request, $resource) {
                    return $resource->org_type !== 'C';
                })->dependsOn('org_type', function ($field, NovaRequest $request, FormData $formData) {
                    if ($formData->value('org_type') === 'C') {
                        $field->showOnDetail()->show();
                    }
                })
                ->options(\App\Models\Country::pluck('name', 'id'))
                ->nullable()
                ->displayUsingLabels()
                ->rules('nullable'),


            Select::make('City', 'city_id')
                ->hideFromIndex()
                ->options(
                    function () {
                        if ($this->resource->country?->code) {
                            return \App\Models\City::where('country_code', $this->resource->country->code)->take(1000)->pluck('name', 'id');
                        }

                        return [];
                    })
                ->nullable()
                ->displayUsingLabels()
                ->rules('nullable')
                ->dependsOn('country_id', function (Select $field, NovaRequest $request, FormData $formData) {
                    $countryCode = $formData->value('country_id') ? \App\Models\Country::find($formData->value('country_id'))->code : null;

                    if ($countryCode) {
                        $field->show();
                        $field->options(function () use ($countryCode) {
                            return \App\Models\City::where('country_code', $countryCode)->take(1000)->pluck('name', 'id');
                        });
                    } else {
                        $field->hide();
                    }
                }),


            Text::make('Business Website', 'business_website')
                ->hideFromIndex()
                ->hideFromDetail(function (NovaRequest $request, $resource) {
                    return $resource->org_type !== 'C';
                })
                ->hide()
                ->dependsOn('org_type', function (Text $field, NovaRequest $request, FormData $formData) {
                    if ($formData->value('org_type') === 'C') {
                        $field->showOnDetail()->show()->rules('required', function ($attribute, $value, $fail) {
                            if ($value && !preg_match('/^(https?:\/\/)?([a-z0-9\-]+\.)+[a-z]{2,6}(\/\S*)?$/', $value)) {
                                $fail('Invalid URL.');
                            }
                        });
                    }
                })
                ->displayUsing(function ($value) {
                    return $value;
                }),

            BelongsTo::make('Admin Name', 'admin', User::class)
                ->nullable()
                ->relatableQueryUsing(function (NovaRequest $request, Builder $query) {
                    $query->where('is_admin', true);
                }),
                
            Text::make('Tax ID', 'tax_id')
                ->hideWhenCreating()
                ->hideWhenUpdating()
                ->resolveUsing(function ($value) {
                    $countryCode = substr($value, 0, 2);
                    $countryFlag = \App\Helpers\CountryHelper::getCountryFlag($countryCode);
                    return $countryFlag . ' ' . $value;
                })
                ->hideFromIndex(),

            Text::make('Tax ID', 'tax_id')
                ->hideFromDetail()
                ->hideFromIndex()
                ->rules('nullable', 'string', 'max:255')
                ->rules('', function ($attribute, $value, $fail) {
                    $countryCode = \App\Models\Country::find(request()->input('country_id'))->code;

                    if ($value && !preg_match('/^' . $countryCode . '\d+$/', $value)) {
                        $fail("The tax ID must start with the country code ({$countryCode}) followed by a sequence of numbers.");
                    }
                }),

            Select::make('Tax Class', 'tax_class_id')
                ->hideFromIndex()
                ->options(\App\Models\TaxClass::pluck('name', 'id'))
                ->searchable()
                ->nullable()
                ->displayUsingLabels()
                ->rules('nullable'),

            Text::make('Acronym', 'acronym')
                ->rules('required', 'string', 'max:10')
                ->help('Enter a unique acronym for the organization.'),

            Text::make('Contact Number', 'contact_number')
                ->rules('nullable', 'string', 'max:20')
                ->help('Enter the contact number for the organization.'),

            Text::make('Admin Email', 'admin_email')
                ->rules('nullable', 'email', 'max:255')
                ->help('Enter the admin email for the organization.'),

            Select::make('Primary Payment Provider', 'payment_provider_id')
                ->options(PaymentProviderModel::pluck('name', 'id'))
                ->displayUsingLabels()
                ->rules('required'),

            Tag::make('Additional Payment Providers', 'additionalPaymentProviders', PaymentProviderResource::class)
                ->searchable()
                ->rules('nullable'),
        ];
    }

    protected function brandingFields(NovaRequest $request): array
    {
        return [
            Avatar::make('Business Logo', 'business_logo')
                ->disk('public')
                ->path('brands/logos')
                ->preview(function ($value) {
                    return $value ? Storage::url($value) : null;
                })
                ->thumbnail(function ($value) {
                    return $value ? Storage::url($value) : null;
                })
                ->rules('nullable', 'image', 'mimes:png,jpg', 'max:2048', 'dimensions:max_width=800,max_height=400')
                ->acceptedTypes('.png,.jpg')
                ->withMeta(["addClass" => "width-800 height-400"]),


            Avatar::make('Business Logo small', 'business_logo_small')
                ->disk('public')
                ->path('brands/logos')
                ->preview(function ($value) {
                    return $value ? Storage::url($value) : null;
                })
                ->thumbnail(function ($value) {
                    return $value ? Storage::url($value) : null;
                })
                ->rules('nullable', 'image', 'mimes:svg,png,jpg', 'max:2048', 'dimensions:max_width=32,max_height=32')
                ->acceptedTypes('.svg,.png,.jpg')
                ->withMeta(["addClass" => "width-32 height-32"]),

            Color::make('Theme Color', 'theme_color'),

            Trix::make('HTML E-Mail Signature Template', 'email_signature_template'),

            Text::make('Policy', 'policy')
                ->rules('nullable')
                ->help('Enter the policy url for the organization.'),
        ];
    }

    public static function indexQuery(NovaRequest $request, $query)
    {
        $user = auth()->user();

        if ($user->isSuperadmin()) {
            return $query;
        }

        return $query->where('admin_id', $request->user()->id);
    }
}
