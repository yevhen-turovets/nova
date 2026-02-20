<?php

namespace App\Nova\Dashboards;

use App\Helpers\CurrencyFormatter;
use App\Nova\Metrics\NewUsers;
use App\Nova\Metrics\OrdersPerDay;
use App\Nova\Metrics\ProductsPerCategory;
use App\Nova\Metrics\RevenuePerDay;
use App\Nova\Traits\AdminAuthorizedToSeeTrait;
use App\Services\StatisticsService;
use Carbon\Carbon;
use Laravel\Nova\Dashboards\Main as Dashboard;
use Webdeva\RecentOrders\RecentOrders;
use Webdeva\RevenueCard\RevenueCard;
use Webdeva\SalesData\SalesData;
use Webdeva\Xcard\Xcard;
use App\Models\Order;


class Main extends Dashboard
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
        $ordersRevenueData = $statisticsService->getOrdersRevenueData();
        $recentOrdersData = $statisticsService->getRecentOrdersData();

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
                        'revenueIncreaseCurrency' => CurrencyFormatter::formatPrice($ordersData['current_month']['amount_difference'], config('app.instance_currency'))
                    ]
                ]
            ),
            // new NewUsers,
            // new OrdersPerDay,
            // // new RevenuePerDay,
            // new ProductsPerCategory,

            (new SalesData())->withData([
                'sales' => $ordersData['today']['amount'],
                'growth' => $ordersData['today']['percent_change'],
                "cardHeading" => "Today Sales",
                'trend' => $ordersData['today']['trend'],
                'placeholder_last' => 'yesterday',
                'placeholder_range' => $ordersData['today']['placeholder_range']

            ]),
            (new SalesData())->withData([
                'sales' => $ordersData['current_week']['amount'],
                'growth' => $ordersData['current_week']['percent_change'],
                "cardHeading" => "Week Sales",
                'trend' => $ordersData['current_week']['trend'],
                'placeholder_last' => 'last week',
                'placeholder_range' => $ordersData['current_week']['placeholder_range']
            ]),
            (new SalesData())->withData([
                'sales' => $ordersData['current_month']['amount'],
                'growth' => $ordersData['current_month']['percent_change'],
                "cardHeading" => "Month Sales",
                'trend' => $ordersData['current_month']['trend'],
                'placeholder_last' => 'last 30 days',
                'placeholder_range' => $ordersData['current_month']['placeholder_range']
            ]),
            (new SalesData())->withData([
                'sales' => $ordersData['current_year']['amount'],
                'growth' => $ordersData['current_year']['percent_change'],
                "cardHeading" => $ordersData['current_year']['card_heading'],
                'trend' => $ordersData['current_year']['trend'],
                'placeholder_last' => $ordersData['current_year']['placeholder_last'],
                'placeholder_range' => $ordersData['current_year']['placeholder_range']
            ]),
//            (new RevenueCard())->withMeta([
//                'grossRevenue' => $ordersRevenueData['year']['gross_amount'],
//                'netRevenue' => $ordersRevenueData['year']['net_amount'],
//                'grossPercentageChange' => $ordersRevenueData['year']['gross_percent_change'],
//                'netPercentageChange' => $ordersRevenueData['year']['net_percent_change'],
//                'grossMonthlyData' => $ordersRevenueData['year']['gross_monthly_data'],
//                'netMonthlyData' => $ordersRevenueData['year']['net_monthly_data']
//            ]),
            (new RevenueCard())->withMeta([
                'options' => $ordersRevenueData
            ]),
            (new RecentOrders())->withOrders(
                $recentOrdersData
//                [
//                    'amount' => '$54.99 USD',
//                    'orderId' => '301-20011-784852',
//                    'date' => 'Oct 1, 2:54 PM',
//                    'status' => 'Complete',
//                    'paymentMethod' => 'Visa ending in 1234'
//                ],
//                [
//                    'amount' => '$34.75 USD',
//                    'orderId' => '301-20012-784853',
//                    'date' => 'Oct 2, 11:23 AM',
//                    'status' => 'In Progress',
//                    'paymentMethod' => 'iDeal'
//                ],
//                [
//                    'amount' => '$120.00 USD',
//                    'orderId' => '301-20013-784854',
//                    'date' => 'Oct 3, 5:20 PM',
//                    'status' => 'Open',
//                    'paymentMethod' => 'Google_Pay'
//                ],
//                [
//                    'amount' => '$99.50 USD',
//                    'orderId' => '301-20014-784855',
//                    'date' => 'Oct 4, 9:15 AM',
//                    'status' => 'Invalid',
//                    'paymentMethod' => 'Amazon_Pay'
//                ],
//                [
//                    'amount' => '$75.00 USD',
//                    'orderId' => '301-20015-784856',
//                    'date' => 'Oct 5, 8:10 PM',
//                    'status' => 'Complete',
//                    'paymentMethod' => 'Giro_Pay'
//                ],
//                [
//                    'amount' => '$43.89 USD',
//                    'orderId' => '301-20016-784857',
//                    'date' => 'Oct 6, 3:44 PM',
//                    'status' => 'Complete',
//                    'paymentMethod' => 'Apple_Pay'
//                ],
//                [
//                    'amount' => '$59.99 USD',
//                    'orderId' => '301-20017-784858',
//                    'date' => 'Oct 7, 12:30 PM',
//                    'status' => 'Shipped',
//                    'paymentMethod' => 'Visa ending in 4321'
//                ],
//                [
//                    'amount' => '$78.49 USD',
//                    'orderId' => '301-20018-784859',
//                    'date' => 'Oct 8, 4:56 PM',
//                    'status' => 'Complete',
//                    'paymentMethod' => 'MasterCard ending in 9876'
//                ],
//                [
//                    'amount' => '$120.00 USD',
//                    'orderId' => '301-20019-784860',
//                    'date' => 'Oct 9, 2:20 PM',
//                    'status' => 'Pending',
//                    'paymentMethod' => 'PayPal'
//                ],
//                [
//                    'amount' => '$25.50 USD',
//                    'orderId' => '301-20020-784861',
//                    'date' => 'Oct 10, 7:50 AM',
//                    'status' => 'Cancelled',
//                    'paymentMethod' => 'Google_Pay'
//                ],
//                [
//                    'amount' => '$65.25 USD',
//                    'orderId' => '301-20021-784862',
//                    'date' => 'Oct 11, 6:00 PM',
//                    'status' => 'Complete',
//                    'paymentMethod' => 'Visa ending in 1234'
//                ],
//                [
//                    'amount' => '$105.99 USD',
//                    'orderId' => '301-20022-784863',
//                    'date' => 'Oct 12, 9:15 AM',
//                    'status' => 'Complete',
//                    'paymentMethod' => 'Apple_Pay'
//                ],
//                [
//                    'amount' => '$95.00 USD',
//                    'orderId' => '301-20023-784864',
//                    'date' => 'Oct 13, 3:22 PM',
//                    'status' => 'In Progress',
//                    'paymentMethod' => 'iDeal'
//                ],
            )

        ];

    }


}
