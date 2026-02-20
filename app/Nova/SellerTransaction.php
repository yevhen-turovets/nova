<?php

namespace App\Nova;

use App\Models\SellerTransactionStatus;
use App\Models\SellerTransactionType;
use App\Models\Seller;
use App\Models\SellerPayoutSettings;
use App\Nova\Traits\HideActionButtonsTrait;
use App\Nova\Traits\RedirectAfterActionTrait;
use App\Services\StatisticsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Nova\Fields\FormData;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Number;
use Laravel\Nova\Fields\DateTime;
use Laravel\Nova\Fields\Select;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Textarea;
use Laravel\Nova\Http\Requests\NovaRequest;

use Webdeva\CustomTitle\CustomTitle;


class SellerTransaction extends Resource
{
    use RedirectAfterActionTrait, HideActionButtonsTrait;

    public static $model = \App\Models\SellerTransaction::class;

    public static $title = 'id';

    public static $search = [
        'id',
    ];

    public function fields(NovaRequest $request)
    {
        $statisticsService = new StatisticsService;
        $sellerBalance = $statisticsService->getSellerBalance();
        $maxAmount = $sellerBalance['payoutBalance']['amount'];
        $totalPayouts = $sellerBalance['totalPayout']['total_transactions_sum'];
        $sellerId = Seller::where('user_id', Auth::user()->id)->value('id');

        $payoutSettings = SellerPayoutSettings::where('seller_id', $sellerId)->first();

        return [
            ID::make(),

            Number::make('Amount')
                ->rules('required', 'numeric', 'min:10', function ($attribute, $value, $fail) use ($maxAmount, $totalPayouts) {
                    if ($value > $maxAmount) {
                        $fail("Total payout amount exceeds the available balance $maxAmount.");
                    }
                })
                ->step(0.01)
                ->readonly(fn(NovaRequest $request) => $request->user()->isAdmin())
                ->help('Amount cannot exceed available payout balance'),

            Select::make('Currency', 'currency')->options([
                'USD' => 'USD',
                'EUR' => 'EUR',
                'GBP' => 'GBP'
            ])->default($payoutSettings?->currency ?? 'USD')
                ->readonly(),

            Select::make('Payout Type')->options([
                'paypal' => 'PayPal',
                'crypto' => 'Crypto',
                'swift' => 'SWIFT',
            ])->default($payoutSettings?->payout_type)
                ->displayUsingLabels()
                ->readonly()
                ->help('This is taken from your Payout Settings'),


            Text::make('Payout Destination', 'payout_destination')
                ->default($payoutSettings?->payout_destination)
                ->dependsOn(['payout_type'], function (Text $field, NovaRequest $request, FormData $formData) {
                    if ($formData->value('payout_type') === 'paypal') {
                        $field->name = 'PayPal Email';
                        $field->placeholder = 'Email';
                    } elseif ($formData->value('payout_type') === 'crypto') {
                        $field->name = 'Crypto Wallet';
                        $field->placeholder = 'Wallet';
                    } elseif ($formData->value('payout_type') === 'swift') {
                        $field->name = 'IBAN';
                        $field->placeholder = 'IBAN';
                    }
                })
                ->readonly()
                ->hideFromIndex()
                ->help('Your payout method details'),

            Text::make('Cryptocurrency name', 'crypto_name')->hideFromIndex()
                ->default($payoutSettings?->crypto_name)
                ->dependsOn(['payout_type'], function (Text $field, NovaRequest $request, FormData $formData) {
                    if ($formData->value('payout_type') === 'crypto') {
                        $field->show();
                    } else {
                        $field->hide();
                    }
                })->readonly(),

            Text::make('SWIFT code', 'swift_code')->hideFromIndex()
                ->default($payoutSettings?->swift_code)
                ->dependsOn(['payout_type'], function (Text $field, NovaRequest $request, FormData $formData) {
                    if ($formData->value('payout_type') === 'swift') {
                        $field->show();
                    } else {
                        $field->hide();
                    }
                })->readonly(),

            DateTime::make('Processed At')->hideWhenCreating()->onlyOnDetail(),

            DateTime::make('Requested Transaction Date', 'requested_transaction_date')->onlyOnDetail(),

            DateTime::make('Actual Transaction Date', 'actual_transaction_date')->onlyOnDetail(),

            DateTime::make('Created On UTC', 'created_on_utc')->onlyOnDetail(),

            Select::make('Type', 'type_id')
                ->options(SellerTransactionType::pluck('display_name', 'id'))
                ->readonly()
                ->displayUsingLabels()
                ->hideWhenCreating(),

            Select::make('Status', 'status_id')
                ->options(SellerTransactionStatus::pluck('display_name', 'id'))
                ->displayUsingLabels()
                ->sortable()
                ->rules('required')
                ->withMeta(
                    ["addClass" => "status-" . optional($this->status)->system_name]
                )
                ->hideWhenCreating(),

            Textarea::make('Admin Notes', 'admin_notes')
                ->help('Required if rejecting a transaction')
                ->rules(function (NovaRequest $request) {
                    return $request->input('status_id') == 4 ? ['required', 'min:3'] : ['nullable'];
                })
                ->hideWhenCreating()
                ->hideFromIndex(),
        ];
    }

    public function cards(NovaRequest $request)
    {
        $isSeller = auth()->user()->isSeller();
        $title = $isSeller ? 'New Payout' : 'Sellers Payout Transactions';

        return [
            (new CustomTitle())->data([
                'title' => $title,
                'subtitle' => '',
                'showBackButton' => false
            ])->showOnCreating(),
        ];
    }

    public static function authorizedToCreate(Request $request)
    {
        return $request->user()->isSeller();
    }

    public static function redirectAfterCreate(NovaRequest $request, $resource)
    {
        return '/dashboards/seller-balance';
    }
}
