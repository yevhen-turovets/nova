<?php

namespace App\Nova\Dashboards;

use App\Helpers\CurrencyFormatter;
use App\Models\Customer;
use App\Nova\Traits\AdminAuthorizedToSeeTrait;
use App\Services\StatisticsService;
use Laravel\Nova\Dashboard;
use Webdeva\SalesData\SalesData;
use Webdeva\Xcard\Xcard;
use Carbon\Carbon;

class Statistics extends Dashboard
{
    use AdminAuthorizedToSeeTrait;

    /**
     * Get the cards for the dashboard.
     *
     * @return array
     */
    public function cards()
    {
        $statisticsService = new StatisticsService();
        $ordersData = $statisticsService->getOrdersData();
        $customersCountData = $statisticsService->getMonthCustomersData();
        $ordersAvgData = $statisticsService->getMonthAverageOrderAmount();

        $ordersByStatusData = $statisticsService->getOrdersByStatusPercentData();

        $customersByCountry = $statisticsService->getCustomersByCountryPercentData();
        $ordersByDonutData = $statisticsService->getOrdersByDonutData();

        return [
            (new
            Xcard("full"))->
            config(
                [
                    "component" => "Overview",
                    'cardType' => "plain",
                    'service' => 'OverviewService',
                    'data' => [
                        'revenueIncrease' => $ordersData['current_month']['amount_difference'],
                        'percentageIncrease' => $ordersData['current_month']['percent_change'],
                        'revenueIncreaseCurrency' => CurrencyFormatter::formatPrice($ordersData['current_month']['amount_difference'], config('app.instance_currency')),
                        'title' => 'Statistics',
                    ],
                ]
            ),
            (new SalesData('1/3'))->withData([
                'sales' => $ordersData['today']['amount'],
                'growth' => $ordersData['today']['percent_change'],
                "cardHeading" => "Today Sales",
                'trend' => $ordersData['today']['trend'],
                'placeholder_last' => 'yesterday',
                'placeholder_range' => $ordersData['today']['placeholder_range']

            ]),
            (new SalesData('1/3'))->withData([
                'sales' => $ordersData['current_week']['amount'],
                'growth' => $ordersData['current_week']['percent_change'],
                "cardHeading" => "Week Sales",
                'trend' => $ordersData['current_week']['trend'],
                'placeholder_last' => 'last week',
                'placeholder_range' => $ordersData['current_week']['placeholder_range']
            ]),
            (new SalesData('1/3'))->withData([
                'sales' => $ordersData['current_month']['amount'],
                'growth' => $ordersData['current_month']['percent_change'],
                "cardHeading" => "Month Sales",
                'trend' => $ordersData['current_month']['trend'],
                'placeholder_last' => 'last 30 days',
                'placeholder_range' => $ordersData['current_month']['placeholder_range']
            ]),
            (new SalesData('1/3'))->withData([
                'sales' => $ordersData['current_year']['amount'],
                'growth' => $ordersData['current_year']['percent_change'],
                "cardHeading" => $ordersData['current_year']['card_heading'],
                'trend' => $ordersData['current_year']['trend'],
                'placeholder_last' => $ordersData['current_year']['placeholder_last'],
                'placeholder_range' => $ordersData['current_year']['placeholder_range']
            ]),
            (new SalesData('1/3'))->withData([
                'sales' => $customersCountData['amount'],
                'growth' => $customersCountData['percent_change'],
                "cardHeading" => "Month Customers",
                'trend' => $customersCountData['trend'],
                'placeholder_last' => 'last 30 days',
                'placeholder_range' => $customersCountData['placeholder_range']
            ]),
            (new SalesData('1/3'))->withData([
                'sales' => $ordersAvgData['amount'],
                'growth' => $ordersAvgData['percent_change'],
                "cardHeading" => "Average Order Amount",
                'trend' => $ordersAvgData['trend'],
                'placeholder_last' => $ordersAvgData['placeholder_last'],
                'placeholder_range' => $ordersAvgData['placeholder_range']


            ]),
//            (new SalesData())->withData([
//                'sales' => 1000,
//                'growth' => 13.87,
//                "cardHeading" => "Other Statistics",
//                'trend' => '0',
//                'placeholder_last' => 'last 30 days',
//                'placeholder_range' => 'Dec 1 - Dec 31'
//
//
//            ]),
//            (new SalesData())->withData([
//                'sales' => 1000,
//                'growth' => 33.77,
//                "cardHeading" => "Other Statistics",
//                'trend' => '1',
//                'placeholder_last' => '2023',
//                'placeholder_range' => 'Jan 1 - Dec 31'
//
//
//            ]),
            (new
            Xcard("1/3"))->
            config(
                [
                    "component" => "sellerStatus",
                    'cardType' => "card-with-no-padding-margin",
                    'service' => 'SellerService',
                    'data' => [
                        'list_items_name' => 'Status',
                        'items' => $ordersByStatusData
                    ]
                ]
            ),
            (new
            Xcard("1/3"))->
            config(
                [
                    "component" => "sellerGraph",
                    'cardType' => "card-with-no-padding-margin",
                    'service' => 'SellerService',
                    'data' => [
                        'list_items_name' => 'Country',
                        'items' => $customersByCountry
                    ]
                ]
            ),
            (new
            Xcard("1/3"))->
            config(
                [
                    "component" => "sellerDonut",
                    'cardType' => "card-with-no-padding-margin",
                    'service' => 'SellerService',
                    'data' => $ordersByDonutData
                ]
            )
            //
        ];
    }

    /**
     * Get the URI key for the dashboard.
     *
     * @return string
     */
    public function uriKey()
    {
        return 'statistics';
    }
}
