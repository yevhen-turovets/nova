<?php

namespace App\Nova\Dashboards;

use App\Helpers\CurrencyFormatter;
use App\Nova\Traits\SellerAuthorizedToSeeTrait;
use App\Services\StatisticsService;
use Laravel\Nova\Dashboard;
use Webdeva\Xcard\Xcard;
use Webdeva\SalesData\SalesData;
use Webdeva\CustomTitle\CustomTitle;

class SellerOrderOverview extends Dashboard
{

    use SellerAuthorizedToSeeTrait;

    /**
     * Get the cards for the dashboard.
     *
     * @return array
     */
    public function cards()
    {
        $statisticsService = new StatisticsService();
        $sellerBalance = $statisticsService->getSellerBalance();
        $monthProfit = $statisticsService->getSellerMonthProfit();
        $openOrders = $statisticsService->getSellerOpenOrders();
        $delayedOrdersRatio = $statisticsService->getSellerDelayedOrdersRatio();

        return [
            (new
            Xcard("full"))->
            config(
                [
                    "component" => "Overview",
                    'cardType' => "plain",
                    'service' => 'OverviewService',
                    'data' => [
                        'revenueIncrease' => $monthProfit['amount_number'],
                        'percentageIncrease' => $monthProfit['percent_change'],
                        'revenueIncreaseCurrency' => CurrencyFormatter::formatPrice($monthProfit['amount_number'], config('app.instance_currency')),
                        'title' => 'Orders Overview',
                    ],
                ]
            ),
            (new SalesData('1/4'))->withData([
                'sales' => $sellerBalance['payoutBalance']['amount'],
                'growth' => null,
                "cardHeading" => "Payout Balance",
                'trend' => null,
                'placeholder_last' => null,
                'placeholder_range' => $sellerBalance['totalPayout']['placeholder_range'],
                'isSellerClass' => true,
                'sales_second' => $sellerBalance['pendingPayoutBalance']['amount'],
                'sales_second_label' => 'Pending'
            ]),
            (new SalesData('1/4'))->withData([
                'sales' => $openOrders['amount'],
                'growth' => $openOrders['percent_change'],
                "cardHeading" => "Open Orders",
                'trend' => $openOrders['trend'],
                'placeholder_last' => null,
                'placeholder_range' => $openOrders['placeholder_range']
            ]),
            (new SalesData('1/4'))->withData([
                'sales' => $delayedOrdersRatio['amount'],
                'growth' => $delayedOrdersRatio['percent_change'],
                "cardHeading" => "Delayed Orders Ratio",
                'trend' => $delayedOrdersRatio['trend'],
                'placeholder_last' => 'last 30 days',
                'placeholder_range' => $delayedOrdersRatio['placeholder_range']
            ]),
            (new SalesData('1/4'))->withData([
                'sales' => $monthProfit['amount'],
                'growth' => $monthProfit['percent_change'],
                "cardHeading" => "Month’s Profit",
                'trend' => $monthProfit['trend'],
                'placeholder_last' => 'last 30 days',
                'placeholder_range' => $monthProfit['placeholder_range']
            ]),
            (new
            Xcard("full"))->
            config(
                [
                    "component" => "sellerOrdersHome",
                    'cardType' => "card",
                    'service' => 'SellerService',
                    'data' => array("metricType" => "months-profit")
                ]
            )
        ];
    }

    /**
     * Get the URI key for the dashboard.
     *
     * @return string
     */
    public function uriKey()
    {
        return 'seller-order-overview';
    }
}
