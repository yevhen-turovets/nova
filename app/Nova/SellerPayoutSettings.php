<?php

namespace App\Nova;

use App\Models\Seller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Nova\Fields\BelongsTo;
use Laravel\Nova\Fields\FormData;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Select;
use Laravel\Nova\Http\Requests\NovaRequest;

use Webdeva\CustomTitle\CustomTitle;

class SellerPayoutSettings extends Resource
{
    public static $model = \App\Models\SellerPayoutSettings::class;

    public static $title = 'id';

    public static $search = [
        'id',
    ];

    public function fields(NovaRequest $request)
    {
        return [

            BelongsTo::make('Seller', 'seller', \App\Nova\Seller::class)
                ->sortable()
                ->rules('required')
                ->hideFromDetail()
                ->hideWhenCreating()
                ->hideWhenUpdating()
                ->default(fn() => Seller::where('user_id', Auth::id())->value('id')),

            Select::make('Payout Type', 'payout_type')
                ->options([
                    'paypal' => 'PayPal',
                    'crypto' => 'Crypto',
                    'swift' => 'SWIFT',
                ])
                ->displayUsingLabels()
                ->rules('required')
                ->sortable(),

            Text::make('Payout Destination', 'payout_destination')
                ->dependsOn(['payout_type'], function (Text $field, NovaRequest $request, FormData $formData) {
                    if ($formData->value('payout_type') === 'paypal') {
                        $field->name = 'PayPal Email';
                        $field->placeholder = 'Email';
                        $field->rules('email', 'required');
                    } elseif ($formData->value('payout_type') === 'crypto') {
                        $field->name = 'Crypto Wallet';
                        $field->placeholder = 'Wallet';
                        $field->rules('required');
                    } elseif ($formData->value('payout_type') === 'swift') {
                        $field->name = 'IBAN';
                        $field->placeholder = 'IBAN';
                        $field->rules('required');
                    }
                }),

            Text::make('Cryptocurrency name', 'crypto_name')
                ->dependsOn(['payout_type'], function (Text $field, NovaRequest $request, FormData $formData) {
                    if ($formData->value('payout_type') === 'crypto') {
                        $field->show()->rules('required');
                    } else {
                        $field->hide();
                    }
                }),

            Text::make('SWIFT code', 'swift_code')
                ->dependsOn(['payout_type'], function (Text $field, NovaRequest $request, FormData $formData) {
                    if ($formData->value('payout_type') === 'swift') {
                        $field->show()->rules('required');
                    } else {
                        $field->hide();
                    }
                }),


            Select::make('Currency', 'currency')
                ->options([
                    'USD' => 'USD',
                    'EUR' => 'EUR',
                    'GBP' => 'GBP',
                ])
                ->rules('required')
                ->sortable(),
        ];
    }

    public function cards(NovaRequest $request)
    {
        return [
            (new CustomTitle())->data([
                'title' => 'Payout Settings',
                'subtitle' => '',
                'showBackButton' => false
            ])->showOnCreating(),
        ];
    }

    public static function redirectAfterUpdate(NovaRequest $request, $resource)
    {
        return '/dashboards/seller-balance';
    }

    public static function availableForNavigation(Request $request)
    {
        return false;
    }
}
