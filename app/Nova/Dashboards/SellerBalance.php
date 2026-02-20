<?php

namespace App\Nova\Dashboards;

use App\Nova\Traits\SellerAuthorizedToSeeTrait;
use Laravel\Nova\Dashboard;
use Webdeva\Xcard\Xcard;
use Webdeva\SalesData\SalesData;
use App\Services\StatisticsService;
use Webdeva\CustomTitle\CustomTitle;

class SellerBalance extends Dashboard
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

        return [
            (new CustomTitle())->data([
                'title' => 'Seller Balance',
                'subtitle' => '',
            ])->exceptOnForms(),
            (new SalesData('1/2'))->withData([
                'sales' => $sellerBalance['payoutBalance']['amount'],
                'growth' => null,
                "cardHeading" => "Payout Balance",
                'trend' => null,
                'placeholder_last' => null,
                'placeholder_range' => $sellerBalance['payoutBalance']['placeholder_range'],
                'isSellerClass' => true,
                'sales_second' => $sellerBalance['pendingPayoutBalance']['amount'],
                'sales_second_label' => 'Pending'
            ]),
            (new SalesData('1/2'))->withData([
                'sales' => $sellerBalance['totalPayout']['amount'],
                "cardHeading" => "Total Payout Value",
                'trend' => null,
                'placeholder_last' => null,
                'placeholder_range' => $sellerBalance['totalPayout']['placeholder_range'],
                'sales_second' => '-' . $sellerBalance['totalPayout']['total_transactions_sum'],
                'sales_second_label' => 'Total amount of created payouts'
            ]),
            (new Xcard("full"))->config([
                "component" => "sellerCommissionHistory",
                'cardType' => "card",
                'service' => 'SellerService',
                'data' => array("metricType" => "months-profit")
            ]),
        ];
    }

    /**
     * Get the URI key for the dashboard.
     *
     * @return string
     */
    public function uriKey()
    {
        return 'seller-balance';
    }
}
