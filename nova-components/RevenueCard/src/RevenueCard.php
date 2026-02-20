<?php

namespace Webdeva\RevenueCard;

use Laravel\Nova\Metrics\Value;
use Laravel\Nova\Http\Requests\NovaRequest;

class RevenueCard extends Value
{
    public $width = 'full';

    public function withData($data)
    {
        // Dummy data, replace this with your actual logic
        $grossRevenue = 156565;
        $netRevenue = 1427054;
        $grossPercentageChange = 1.8;
        $netPercentageChange = -0.2;

        // Example monthly data for the graph
        $grossMonthlyData = [120000, 130000, 140000, 145000, 150000, 160000, 170000, 180000, 190000, 195000, 200000, 210000];
        $netMonthlyData = [110000, 120000, 130000, 135000, 140000, 150000, 160000, 170000, 180000, 185000, 190000, 200000];

        return $this->withMeta(['data' => $data]);
    }


    public function component()
    {
        return 'revenue-card';
    }
}
