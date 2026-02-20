<?php

namespace App\Nova;

use App\Helpers\CurrencyFormatter;
use App\Nova\Traits\HideActionButtonsTrait;
use Carbon\Carbon;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\BelongsTo;
use Laravel\Nova\Fields\HasMany;
use Laravel\Nova\Fields\Number;
use Laravel\Nova\Fields\Select;
use Laravel\Nova\Fields\DateTime;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Http\Requests\NovaRequest;
use Laravel\Nova\Resource;
use App\Models\OrderStatus;
use Illuminate\Http\Request;
use Webdeva\CustomTitle\CustomTitle;
use Vendor\TabsFilter\TabsFilter;
use App\Nova\Traits\HasActionTrait;
use Vendor\CustomButtons\CustomButtons;
use Illuminate\Support\Facades\Storage;
use App\Nova\Traits\RedirectAfterActionTrait;

class Order extends Resource
{
    use HideActionButtonsTrait;
    use HasActionTrait;
    use RedirectAfterActionTrait;

    public static $model = \App\Models\Order::class;

    public static $title = 'id';

    public static $search = [
        'id',
        'status_id',
        'readable_id',
        'customer.first_name',
        'customer.last_name',
        'customer.email',
    ];
    public static $generalSubtitle = 'Search, or modify existing orders.';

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

    public function cards(NovaRequest $request)
    {
//        $tabTitle = OrderStatus::select('display_name', 'id')->get()->toArray();
        $tabsTitle = array_merge([['id' => 0, 'display_name' => 'All Orders']]);

        return [
            (new CustomTitle())->data([
                'title' => 'Orders',
                'subtitle' => self::$generalSubtitle,
            ])->exceptOnForms(),
            (new CustomTitle())->data([
                'title' => "Edit " . 'Order',
                'subtitle' => self::$generalSubtitle,
            ])->onlyOnForms()->showOnCreating(false),
            (new CustomTitle())->data([
                'title' => "Create " . 'Order',
                'subtitle' => self::$generalSubtitle,
            ])->onlyOnForms()->showOnUpdating(false),
            (new TabsFilter())->data([
                'tabsTitle' => $tabsTitle
            ]),
            (new CustomButtons())
        ];
    }

    public function fields(NovaRequest $request)
    {
        return [
            Text::make('Order ID', 'readable_id')
                ->readonly()
                ->withMeta(
                    request()->is('nova-api/orders/*/update-fields*')
                        ? [] // No additional styles on the edit page
                        : ["addClass" => "underline-id font-semibold"]
                )
                ->displayUsing(function () {
                    return "
                    <a href='/admin/manage-order?orderId={$this->id}'>{$this->readable_id}</a>
                    ";
                })->asHtml()
                ->sortable(),
            BelongsTo::make('Customer')
                ->displayUsing(function ($customer) {
                    return $customer->first_name . ' ' . $customer->last_name;
                })
                ->withMeta(
                    request()->is('nova-api/orders/*/update-fields*')
                        ? [] // No additional styles on the edit page
                        : ["addClass" => "customer-name"])
                ->sortable()
                ->readonly(),
            BelongsTo::make('Brand') // Add Brand relationship
            ->displayUsing(function ($brand) {
                return $brand->business_name;
            })->withMeta(
                request()->is('nova-api/orders/*/update-fields*')
                    ? [] // No additional styles on the edit page
                    : ["addClass" => "customer-name"]
            )->sortable()
                ->readonly(),
            Number::make('Amount', 'total_amount')->sortable()
                ->displayUsing(fn($value) => CurrencyFormatter::formatPrice($value, config('app.instance_currency')))
                ->step(0.01)
                ->asHtml()
                ->readonly(),
            DateTime::make('Date', 'ordered_at')
                ->sortable()
                ->displayUsing(function ($value) {
                    return Carbon::parse($value)->format('M j, g:i A');
                })->readonly(),

            Select::make('Status', 'status_id')
                ->options(OrderStatus::pluck('display_name', 'id')) // Corrected field name
                ->displayUsingLabels()
                ->sortable()
                ->rules('required')
                ->withMeta(
                    request()->is('nova-api/orders/*/update-fields*')
                        ? []
                        : ["addClass" => "status-" . optional($this->status)->system_name]
                ),
            Text::make('Payment Method')->displayUsing(function () {
                // If no payment method, return a placeholder
                $paymentMethod = $this->paymentMethod;
                if (!$paymentMethod) {
                    return '<span>No Payment Method</span>';
                }

                // Get the icon URL if it exists
                $iconUrl = $paymentMethod->light_icon
                    ? Storage::disk('public')->url($paymentMethod->light_icon)
                    : null;

                // Create the image tag if there's an icon URL
                $imageTag = $iconUrl
                    ? "<img src='{$iconUrl}' class='w-6 h-6 mr-2 rounded-full' alt='Icon'>"
                    : '';

                // Return the HTML for display
                return "
                        <div class='flex items-center'>
                            {$imageTag}
                            <span>{$paymentMethod->name}</span>
                        </div>
                    ";
            })->asHtml()->sortable()->onlyOnIndex(),
            BelongsTo::make('Payment Method')->onlyOnForms()->readonly(), //To see the payment methods in the edit mode
//            BelongsTo::make('Order Status',)->onlyOnForms()->
            HasMany::make('Order Items', 'orderItems', OrderItem::class),
            HasMany::make('Order Claims', 'orderClaims', OrderClaim::class), // Added Order Claims relationship
            Text::make('')->displayUsing(function () {
                return "
                    <a href='/admin/manage-order?orderId={$this->id}' class='text-left appearance-none cursor-pointer rounded text-sm font-bold relative disabled:cursor-not-allowed inline-flex items-center justify-center bg-transparent border-transparent h-9 w-9 custom-tooltip'>
                        <svg data-v-2c7d0076=' xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke-width='1.5' stroke='currentColor' aria-hidden='true' class='w-6 h-6'><path stroke-linecap='round' stroke-linejoin='round' d='M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z'></path><path stroke-linecap='round' stroke-linejoin='round' d='M15 12a3 3 0 11-6 0 3 3 0 016 0z'></path></svg>
                    </a>";
            })->asHtml()->onlyOnIndex(),
        ];
    }


    //     To hide the create button under the table

    public function filters(NovaRequest $request)
    {
        return [
//            new \App\Nova\Filters\StatusFilter,
            new \App\Nova\Filters\OrderStatus,
        ];
    }
}
