<?php

namespace App\Nova;

use App\Nova\Traits\HasActionTrait;
use App\Nova\Traits\HasTitleCard;
use App\Nova\Traits\HideActionButtonsTrait;
use App\Nova\Traits\RedirectAfterActionTrait;
use App\Policies\AdminPolicy;
use App\Policies\SellerPolicy;
use Illuminate\Support\Facades\Gate;
use Laravel\Nova\Fields\DateTime;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Number;
use Laravel\Nova\Fields\Select;
use Laravel\Nova\Fields\Tag;
use Laravel\Nova\Http\Requests\NovaRequest;
use Laravel\Nova\Nova;
use Laravel\Nova\Resource;
use Carbon\Carbon;
use Vendor\CustomButtons\CustomButtons;
use Webdeva\Xcard\Xcard;
use Illuminate\Http\Request;


class PromoCode extends Resource
{
    use HasTitleCard {
        cards as protected defaultTitleCard;
    }
    use HideActionButtonsTrait;
    use HasActionTrait;
    use RedirectAfterActionTrait;

    public static $model = \App\Models\PromoCode::class;

    public static $title = 'name';

    public static $search = [
        'id',
        'name',
        'influencer_name'
    ];

    public static $clickAction = 'edit';

    public function cards(NovaRequest $request)
    {
        $defaultTitleCard = $this->defaultTitleCard($request);

        return array_merge($defaultTitleCard, [
            new CustomButtons()
        ]);
    }


    public function fields(NovaRequest $request)
    {
        return [
            Text::make('Code', 'name')->sortable()->rules('required', 'max:255'),
            Text::make('Influencer', 'influencer_name')->sortable()->rules('required', 'max:255'),
            Number::make('Cut', 'influencer_cut')->min(0)->max(100)->step(0.01)->rules('required', 'numeric')->sortable(),
            Number::make('Disc', 'product_discount')->min(0)->max(100)->step(0.01)->rules('required', 'numeric')->sortable(),
            DateTime::make('Created', 'created_at')
                ->sortable()
                ->displayUsing(function ($value) {
                    return Carbon::parse($value)->format('M j, g:i A');
                })->readonly(),
            Select::make('Status', 'status')
                ->options([
                    'active' => 'Active',
                    'inactive' => 'Inactive',
                    'draft' => 'Draft',
                ])
                ->displayUsingLabels()
                ->withMeta(['addClass' => 'status-' . $this->status])
                ->sortable()
                ->rules('required'),
            Tag::make('Applicable Categories', 'categories', Category::class)->sortable()->withPreview()->rules('required'),
        ];
    }
}
