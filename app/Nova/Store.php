<?php

namespace App\Nova;

use App\Nova\Traits\RedirectAfterActionTrait;
use Illuminate\Contracts\Database\Query\Builder;
use Illuminate\Http\Request;
use Laravel\Nova\Fields\Avatar;
use Laravel\Nova\Fields\ID;
use Illuminate\Support\Facades\Storage;
use Laravel\Nova\Fields\BelongsTo;
use Laravel\Nova\Fields\FormData;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Textarea;
use Laravel\Nova\Http\Requests\NovaRequest;
use Webdeva\CustomTitle\CustomTitle;

class Store extends Resource
{
    use RedirectAfterActionTrait;

    public static $model = \App\Models\Brand::class;

    public static $title = 'id';

    public static $search = [
        'id',
    ];

    public static $clickAction = 'edit';

    public function fields(NovaRequest $request)
    {
        return [
            ID::make()->sortable(),
            Avatar::make('Store Logo', 'business_logo')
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

            BelongsTo::make('Admin Name', 'admin', User::class)
                ->nullable()
                ->relatableQueryUsing(function (NovaRequest $request, Builder $query) {
                    $query->where('is_admin', true);
                }),

            Text::make('Website', 'business_website')
                ->hideFromIndex()
                ->hideFromDetail(function (NovaRequest $request, $resource) {
                    return $resource->org_type !== 'C';
                })
                ->dependsOn('org_type', function (Text $field, NovaRequest $request, FormData $formData) {
                    if ($formData->value('org_type') === 'C') {
                        $field->showOnUpdate()->show()->rules('required', function ($attribute, $value, $fail) {
                            if ($value && !preg_match('/^(https?:\/\/)?([a-z0-9\-]+\.)+[a-z]{2,6}(\/\S*)?$/', $value)) {
                                $fail('Invalid URL.');
                            }
                        });
                    }
                })
                ->displayUsing(function ($value) {
                    return $value;
                }),

            Textarea::make('Store Description', 'business_description')->alwaysShow(),
        ];
    }

    public function cards(NovaRequest $request)
    {
        return [
            (new CustomTitle())->data([
                'title' => 'Store Settings',
                'subtitle' => '',
                'showBackButton' => true
            ])->onlyOnForms()
        ];
    }
}
