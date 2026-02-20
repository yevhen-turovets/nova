<?php
namespace App\Nova\Metrics;

use Laravel\Nova\Metrics\Value;
use Laravel\Nova\Http\Requests\NovaRequest;
use App\Models\Order;

class SalesOverview extends Value
{
    /**
     * Calculate the value of the metric.
     *
     * @param  \Laravel\Nova\Http\Requests\NovaRequest  $request
     * @return mixed
     */
    public function calculate(NovaRequest $request)
    {
        // Calculate Today Sales
        $todaySales = Order::whereDate('created_at', today())->sum('total_amount');

        // Calculate Week Sales
        $weekSales = Order::whereBetween('created_at', [
            now()->startOfWeek(), now()
        ])->sum('total_amount');

        // Calculate Month Sales
        $monthSales = Order::whereMonth('created_at', now()->month)->sum('total_amount');

        // Calculate Year Sales
        $yearSales = Order::whereYear('created_at', now()->year)->sum('total_amount');

        // Return data as an array of results (customize front-end to show these)
        return $this->result([
            'todaySales' => 12,
            'weekSales' => 25,
            'monthSales' => 1,
            'yearSales' => 1454
        ])->format('0,0[.]00'); // Format the number
    }

    /**
     * Determine for how many minutes the metric should be cached.
     *
     * @return \DateTimeInterface|\DateInterval|float|int
     */
    public function cacheFor()
    {
        return now()->addMinutes(5);
    }

    public function uriKey()
    {
        // This tells Nova to use the custom Vue component
        return 'sales-overview';
    }
}
